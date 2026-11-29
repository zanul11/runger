<?php

namespace App\Http\Controllers;

use App\Casts\DateTimeMs;
use App\Models\GtrCategory;
use App\Models\GtrRegistration;
use App\Models\GtrResult;
use App\Models\GtrSetting;
use App\Support\Bib;
use Illuminate\Support\Collection;

/**
 * Kiosk "Cek Hasil" (publik, tanpa login): sama dengan Cek BIB — layar + mesin QR scanner yang
 * membaca QR di BIB — ditambah hasil lomba peserta (status, waktu resmi, net time, pace, peringkat).
 *
 * Mesin kiosk (scanner HID, suara, overlay fokus, offline/service worker) dipakai bersama
 * GtrBibCheckController; view yang sama dengan mode 'result'.
 *
 * Isi hasil = data yang memang publik di halaman Results / Live Tracking:
 *  - results_published = true → hasil resmi: FINISHER (waktu + peringkat), DNF, DQ.
 *  - belum dipublikasikan     → HASIL SEMENTARA: semua pelari yang sudah punya waktu finish, dihitung
 *    dari start & finish saja (CP wajib / cut-off tidak dicek), peringkat sementara dari gun time.
 *    Pelari yang masih di lintasan (DNF selama lomba) disembunyikan.
 *  - DNS / belum ada hasil    → result = null ("Hasil belum tersedia").
 */
class GtrResultCheckController extends GtrBibCheckController
{
    /** Lebih pendek dari Cek BIB: hasil berubah terus selama pelari masuk finish. */
    public const CACHE_SECONDS = 20;

    public const SCOPE = '/gerung-trail-run/cek-hasil';

    public const MODE = 'result';

    public const ROUTE = 'gtr.result-check';

    public const CACHE_KEY = 'gtr:result-check:v1';

    public const SW_CACHE_PREFIX = 'gtr-resultcheck-';

    /**
     * Roster Cek BIB + `published` dan `runners.<bib>.result`:
     * { status, gun, net, pace, rank, rank_total, rank_gender, gender_total } atau null.
     */
    public static function roster(): array
    {
        $payload = parent::roster();
        $published = (bool) GtrSetting::first()?->results_published;
        $km = GtrCategory::pluck('total_km', 'id')->map(fn ($v) => (float) $v);
        $query = $published
            ? GtrResult::query()->whereIn('status', [GtrResult::STATUS_FINISHER, GtrResult::STATUS_DNF, GtrResult::STATUS_DQ])
            : GtrResult::query()->whereNotNull('gun_time_ms');

        $results = $query
            ->with('registration:id,gtr_category_id,bib_number,gender')
            ->get(['id', 'gtr_registration_id', 'status', 'gun_time_ms', 'net_time_ms', 'finish_time', 'rank_overall', 'rank_gender'])
            ->filter(fn (GtrResult $r) => $r->registration && isset($payload['runners'][Bib::normalize($r->registration->bib_number)]));
        if (! $published) {
            self::provisional($results);
        }

        // Pembagi peringkat: jumlah finisher berperingkat per kategori & per kategori+gender.
        $ranked = $results->filter(fn (GtrResult $r) => $r->status === GtrResult::STATUS_FINISHER && $r->rank_overall !== null);
        $catTotal = $ranked->countBy(fn (GtrResult $r) => $r->registration->gtr_category_id);
        $genderTotal = $ranked->filter(fn (GtrResult $r) => $r->rank_gender !== null)
            ->countBy(fn (GtrResult $r) => $r->registration->gtr_category_id.'-'.$r->registration->genderCode());

        foreach ($payload['runners'] as &$runner) {
            $runner['result'] = null;
        }
        unset($runner);

        foreach ($results as $r) {
            $reg = $r->registration;
            $bib = Bib::normalize($reg->bib_number);
            $finisher = $r->status === GtrResult::STATUS_FINISHER && $r->gun_time_ms !== null;
            $runMs = $r->net_time_ms ?? $r->gun_time_ms;
            $catKm = $km[$reg->gtr_category_id] ?? 0;

            $payload['runners'][$bib]['result'] = [
                'status' => $r->status,
                'gun' => $finisher ? GtrResult::formatMs($r->gun_time_ms, false) : null,
                'net' => $finisher ? GtrResult::formatMs($r->net_time_ms, false) : null,
                'pace' => $finisher && $catKm > 0 ? self::pace($runMs / 1000 / $catKm) : null,
                'rank' => $finisher ? $r->rank_overall : null,
                'rank_total' => $finisher ? ($catTotal[$reg->gtr_category_id] ?? 0) : null,
                'rank_gender' => $finisher ? $r->rank_gender : null,
                'gender_total' => $finisher ? ($genderTotal[$reg->gtr_category_id.'-'.$reg->genderCode()] ?? 0) : null,
            ];
        }

        // Gambar rute ala Strava di kartu hasil: path SVG siap pakai per kategori.
        $routes = GtrCategory::whereIn('id', array_keys($payload['categories']))->get(['id', 'route_points']);
        foreach ($routes as $c) {
            $payload['categories'][$c->id]['route'] = self::routeSvg($c->route_points ?? []);
        }

        // Kode registrasi (QR e-ticket, "GTR2026…") → BIB, supaya peserta bisa cek hasil tanpa BIB.
        $payload['regs'] = GtrRegistration::query()->raceEligible()->whereNotNull('nomor_registrasi')
            ->pluck('bib_number', 'nomor_registrasi')
            ->map(fn ($bib) => Bib::normalize($bib))
            ->filter(fn ($bib) => $bib !== null && isset($payload['runners'][$bib]))
            ->all();

        $payload['published'] = $published;
        $payload['results'] = $results->count();

        return $payload;
    }

    /**
     * Hasil sementara: setiap pelari dengan waktu finish = FINISHER, peringkat ulang per kategori
     * (overall & gender) dari gun time → finish → BIB, tanpa melihat CP wajib / cut-off.
     * Hanya mengubah model di memori, tidak disimpan.
     */
    private static function provisional(Collection $results): void
    {
        $sorted = $results->sortBy([
            fn (GtrResult $a, GtrResult $b) => $a->gun_time_ms <=> $b->gun_time_ms,
            fn (GtrResult $a, GtrResult $b) => DateTimeMs::toMs($a->finish_time) <=> DateTimeMs::toMs($b->finish_time),
            fn (GtrResult $a, GtrResult $b) => (int) $a->registration->bib_number <=> (int) $b->registration->bib_number,
        ]);
        $overall = [];
        $gender = [];
        foreach ($sorted as $r) {
            $cat = $r->registration->gtr_category_id;
            $g = $r->registration->genderCode();
            $r->status = GtrResult::STATUS_FINISHER;
            $r->rank_overall = $overall[$cat] = ($overall[$cat] ?? 0) + 1;
            $r->rank_gender = $g ? ($gender[$cat.'-'.$g] = ($gender[$cat.'-'.$g] ?? 0) + 1) : null;
        }
    }

    /**
     * Titik rute [[lat, lng], …] → { vb: "0 0 W H", d: "M… L…" } (sisi terpanjang = 1000), atau null.
     * Proyeksi equirectangular (lng × cos lat) — cukup akurat untuk rute beberapa km.
     */
    public static function routeSvg(array $points): ?array
    {
        $pts = array_values(array_filter($points, fn ($p) => is_array($p) && is_numeric($p[0] ?? null) && is_numeric($p[1] ?? null)));
        if (count($pts) < 2) {
            return null;
        }

        $cos = cos(deg2rad(array_sum(array_column($pts, 0)) / count($pts)));
        $xy = array_map(fn ($p) => [(float) $p[1] * $cos, -(float) $p[0]], $pts);
        $xs = array_column($xy, 0);
        $ys = array_column($xy, 1);
        $minX = min($xs);
        $minY = min($ys);
        $span = max(max($xs) - $minX, max($ys) - $minY);
        if ($span <= 0) {
            return null;
        }

        $scale = 1000 / $span;
        $d = '';
        foreach ($xy as $i => [$x, $y]) {
            $d .= ($i ? 'L' : 'M').round(($x - $minX) * $scale, 1).' '.round(($y - $minY) * $scale, 1);
        }

        return [
            'vb' => '0 0 '.round((max($xs) - $minX) * $scale, 1).' '.round((max($ys) - $minY) * $scale, 1),
            'd' => $d,
        ];
    }

    /** Detik per km → "m:ss". */
    private static function pace(float $secPerKm): string
    {
        $s = (int) round($secPerKm);

        return intdiv($s, 60).':'.str_pad((string) ($s % 60), 2, '0', STR_PAD_LEFT);
    }
}
