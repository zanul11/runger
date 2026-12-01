<?php

namespace App\Filament\Resources\GtrFeedback\Pages;

use App\Filament\Resources\GtrFeedback\GtrFeedbackResource;
use App\Models\GtrFeedback;
use Filament\Resources\Pages\ListRecords;

class ListGtrFeedback extends ListRecords
{
    protected static string $resource = GtrFeedbackResource::class;

    /** Ringkasan: jumlah responden, rata-rata tiap aspek, dan NPS (% promotor 9–10 − % detraktor 0–6). */
    public function getSubheading(): ?string
    {
        $all = GtrFeedback::all(['ratings', 'nps', 'again']);
        if ($all->isEmpty()) {
            return 'Belum ada yang mengisi survei.';
        }

        $avg = collect(GtrFeedback::ASPECTS)->map(function ($label, $k) use ($all) {
            $v = $all->pluck("ratings.$k")->filter();

            return $v->isNotEmpty() ? $label . ' ' . number_format($v->avg(), 1) . '★' : null;
        })->filter()->implode(' · ');
        $nps = $all->pluck('nps')->filter(fn ($v) => $v !== null);
        $npsText = $nps->isNotEmpty()
            ? ' · NPS ' . round(($nps->filter(fn ($v) => $v >= 9)->count() - $nps->filter(fn ($v) => $v <= 6)->count()) / $nps->count() * 100)
            : '';
        $yes = $all->where('again', 'yes')->count();

        return $all->count() . ' responden' . $npsText . " · {$yes} pasti ikut lagi — " . $avg;
    }
}
