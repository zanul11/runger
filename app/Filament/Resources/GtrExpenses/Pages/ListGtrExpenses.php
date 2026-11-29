<?php

namespace App\Filament\Resources\GtrExpenses\Pages;

use App\Filament\Resources\GtrExpenses\GtrExpenseResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGtrExpenses extends ListRecords
{
    protected static string $resource = GtrExpenseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
