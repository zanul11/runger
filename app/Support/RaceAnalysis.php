<?php

namespace App\Support;

use App\Models\GtrRegistration;
use App\Models\GtrResult;
use App\Services\LiveTracker;
use Illuminate\Support\Facades\Cache;

/**
 * Analisis race per peserta untuk halaman hasil: posisi di tiap pos (naik/turun, berapa pelari disalip),
 * persentil, dan waktu tiap segmen dibanding median finisher kategori.
 *
 * Data waktu semua pelari satu kategori dibangun dari LiveTracker lalu di-cache (kunci ikut
 * computed_at hasil terbaru, jadi otomatis dibangun ulang setelah hasil dihitung ulang).
 */
final class RaceAnalysis
{
    public static function for(GtrRegistration $reg): ?array
    {
        $result = $reg->result;
        if (! $result || $result->status !== GtrResult::STATUS_FINISHER) {
            return null;
        }
        $field = self::field($reg->gtr_category_id);
        $mine = $field['runners'][$reg->id] ?? null;
        if (! $mine || count($mine['pts']) < 2) {
            return null;
        }

        $rows = [];
        $prevKey = null;
        $prevPos = null;
        foreach ($mine['pts'] as $key => $p) {
            // posisi di pos = urutan tiba (jam) di antara semua pelari kategori yang tercatat di pos itu
            $arrivals = array_filter(array_map(fn ($r) => $r['pts'][$key]['arr'] ?? null, $field['runners']), fn ($a) => $a !== null);
            $pos = 1 + count(array_filter($arrivals, fn ($a) => $a < $p['arr']));

            $row = ['code' => $field['points'][$key]['code'], 'name' => $field['points'][$key]['name'], 'km' => $field['points'][$key]['km'],
                'pos' => $pos, 'of' => count($arrivals), 'move' => $prevPos !== null ? $prevPos - $pos : null];

            // segmen dari pos sebelumnya (atau dari start) → pos ini, dibanding median finisher kategori
            $row['seg'] = $p['el'] - ($prevKey !== null ? $mine['pts'][$prevKey]['el'] : 0);
            $segs = [];
            foreach ($field['runners'] as $r) {
                if ($r['fin'] && isset($r['pts'][$key]) && ($prevKey === null || isset($r['pts'][$prevKey]))) {
                    $segs[] = $r['pts'][$key]['el'] - ($prevKey !== null ? $r['pts'][$prevKey]['el'] : 0);
                }
            }
            $row['median'] = count($segs) >= 5 ? self::median($segs) : null;
            $rows[] = $row;
            [$prevKey, $prevPos] = [$key, $pos];
        }

        $finishers = count(array_filter($field['runners'], fn ($r) => $r['fin']));

        return [
            'rows' => $rows,
            'finishers' => $finishers,
            // "lebih cepat dari X% finisher kategori"
            'beat_pct' => $finishers > 1 && $result->rank_category ? (int) round(($finishers - $result->rank_category) / ($finishers - 1) * 100) : null,
            'gained' => array_sum(array_map(fn ($r) => max(0, (int) $r['move']), $rows)),
            'lost' => array_sum(array_map(fn ($r) => max(0, -(int) $r['move']), $rows)),
        ];
    }

    /** Waktu dari start di tiap pos untuk head-to-head: [key => [code, name, km, el]], urut waktu. */
    public static function splits(GtrRegistration $reg): array
    {
        $field = self::field($reg->gtr_category_id);

        return collect($field['runners'][$reg->id]['pts'] ?? [])
            ->map(fn ($p, $key) => $field['points'][$key] + ['el' => $p['el']])->all();
    }

    /** Waktu tiba & elapsed semua pelari kategori di tiap pos (key "id.visit"), urut KM, scan janggal dibuang. */
    private static function field(int $categoryId): array
    {
        $stamp = GtrResult::where('gtr_category_id', $categoryId)->max('computed_at') ?? 'none';

        return Cache::remember("gtr-analysis:{$categoryId}:{$stamp}", now()->addHours(12), function () use ($categoryId) {
            $tracker = app(LiveTracker::class);
            $points = [];
            $runners = [];
            $regs = GtrRegistration::with(['category', 'result'])->where('gtr_category_id', $categoryId)->where('payment_status', 'paid')
                ->whereHas('result', fn ($q) => $q->whereIn('status', [GtrResult::STATUS_FINISHER, GtrResult::STATUS_DNF]))->get();

            foreach ($regs as $reg) {
                $t = $tracker->build($reg);
                if (! $t['start_ts']) {
                    continue;
                }
                $pts = [];
                $minAfter = PHP_INT_MAX;
                // dari belakang: buang pos yang elapsed-nya melebihi pos sesudahnya (lewat WS salah tercatat)
                foreach (collect($t['passes'])->filter(fn ($p) => $p['passed'] && $p['elapsed'] !== null && $p['km'] !== null && $p['type'] !== 'start')->sortByDesc('km') as $p) {
                    if ($p['elapsed'] > $minAfter) {
                        continue;
                    }
                    $minAfter = $p['elapsed'];
                    $key = $p['id'] . '.' . $p['visit'];
                    $points[$key] = ['code' => $p['code'], 'name' => $p['name'], 'km' => $p['km']];
                    $pts[$key] = ['el' => $p['elapsed'], 'arr' => intdiv($t['start_ts'], 1000) + $p['elapsed']];
                }
                uasort($pts, fn ($a, $b) => $a['el'] <=> $b['el']);
                $runners[$reg->id] = ['fin' => $reg->result->status === GtrResult::STATUS_FINISHER, 'pts' => $pts];
            }

            return ['points' => $points, 'runners' => $runners];
        });
    }

    private static function median(array $v): float
    {
        sort($v);
        $n = count($v);

        return $n % 2 ? $v[intdiv($n, 2)] : ($v[$n / 2 - 1] + $v[$n / 2]) / 2;
    }
}
