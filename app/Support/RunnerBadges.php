<?php

namespace App\Support;

use App\Models\GtrRegistration;
use App\Models\GtrResult;
use App\Models\GtrSetting;
use App\Models\Runner;

/**
 * Riwayat race + badge peserta untuk Profil Runger App. Badge dihitung dari data hasil
 * (tidak disimpan), jadi otomatis ikut koreksi hasil. Badge yang belum didapat tetap
 * ditampilkan (terkunci) sebagai tantangan untuk edisi berikutnya.
 */
final class RunnerBadges
{
    /** key => [ikon, judul, syarat] — urutan tampil. */
    public const BADGES = [
        'finisher' => ['🏅', 'Finisher', 'Finish di GTR'],
        'warrior' => ['🥾', 'Trail Warrior', 'Start di GTR, apa pun hasilnya'],
        'podium' => ['🏆', 'Podium', 'Peringkat 1–3 kategori atau gender'],
        'top10' => ['🔟', 'Top 10', 'Peringkat 10 besar gender'],
        'plan' => ['🎯', 'Plan Master', 'Finish dalam ±5% dari target race plan'],
        'beat' => ['⚡', 'Beat the Plan', 'Finish lebih cepat dari target race plan'],
        'overtaker' => ['📈', 'Overtaker', 'Menyalip 20+ pelari antar pos'],
        'camera' => ['📸', 'Camera Ready', '10+ foto race dengan BIB kamu'],
        'early' => ['🐦', 'Early Bird', 'Daftar di periode early bird'],
    ];

    public static function for(Runner $runner, ?GtrSetting $setting): array
    {
        $earned = [];
        $history = [];
        $pbs = [];
        $published = (bool) $setting?->results_published;
        $event = $setting?->title ?: 'Gerung Trail Run 2026';

        $regs = $runner->registrations()->with(['category', 'result'])->where('payment_status', 'paid')->oldest('id')->get();
        foreach ($regs as $reg) {
            $cat = $reg->category;
            if ($reg->amount > 0 && $cat?->early_bird_until && $reg->registered_at && $reg->registered_at->lte($cat->early_bird_until->copy()->endOfDay())) {
                $earned['early'] ??= $event;
            }

            $res = $published ? $reg->result : null;
            if (! $res || ! in_array($res->status, [GtrResult::STATUS_FINISHER, GtrResult::STATUS_DNF, GtrResult::STATUS_DQ], true)) {
                continue;
            }
            $fin = $res->status === GtrResult::STATUS_FINISHER && $res->gun_time_seconds !== null;
            $history[] = ['reg' => $reg, 'event' => $event, 'result' => $res, 'finisher' => $fin];

            if ($res->status !== GtrResult::STATUS_DQ) {
                $earned['warrior'] ??= $event;
            }
            if (! $fin) {
                continue;
            }
            $earned['finisher'] ??= $event;
            $dist = $cat?->distance ?? '?';
            if (! isset($pbs[$dist]) || $res->gun_time_seconds < $pbs[$dist]['sec']) {
                $pbs[$dist] = ['sec' => $res->gun_time_seconds, 'time' => $res->gun_time_formatted, 'event' => $event];
            }
            if (($res->rank_category && $res->rank_category <= 3) || ($res->rank_gender && $res->rank_gender <= 3)) {
                $earned['podium'] ??= $event;
            } elseif ($res->rank_gender && $res->rank_gender <= 10) {
                $earned['top10'] ??= $event;
            }
            if ($reg->target_finish_minutes) {
                $diff = ($res->net_time_seconds ?? $res->gun_time_seconds) - $reg->target_finish_minutes * 60;
                if (abs($diff) <= $reg->target_finish_minutes * 60 * 0.05) {
                    $earned['plan'] ??= $event;
                }
                if ($diff < 0) {
                    $earned['beat'] ??= $event;
                }
            }
            if ((RaceAnalysis::for($reg)['gained'] ?? 0) >= 20) {
                $earned['overtaker'] ??= $event;
            }
            if ($reg->bib_number && $reg->photos()->count() >= 10) {
                $earned['camera'] ??= $event;
            }
        }

        $badges = [];
        foreach (self::BADGES as $key => [$icon, $title, $rule]) {
            $badges[] = ['key' => $key, 'icon' => $icon, 'title' => $title, 'rule' => $rule, 'earned' => isset($earned[$key]), 'from' => $earned[$key] ?? null];
        }
        usort($badges, fn ($a, $b) => $b['earned'] <=> $a['earned']); // yang didapat di depan (urutan asli tetap)

        return ['badges' => $badges, 'earned' => count($earned), 'history' => $history, 'pbs' => $pbs];
    }
}
