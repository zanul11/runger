<?php

namespace App\Filament\Resources\GtrFinishControls\Pages;

use App\Filament\Resources\GtrFinishControls\GtrFinishControlResource;
use App\Models\GtrCategory;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListGtrFinishControls extends ListRecords
{
    protected static string $resource = GtrFinishControlResource::class;

    /** Satu tab per kategori (+ Semua). */
    public function getTabs(): array
    {
        $tabs = ['all' => Tab::make('Semua')];
        foreach (GtrCategory::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get() as $c) {
            $tabs['cat-'.$c->id] = Tab::make($c->name)
                ->modifyQueryUsing(fn (Builder $query) => $query->whereHas('registration', fn ($r) => $r->where('gtr_category_id', $c->id)));
        }

        return $tabs;
    }
}
