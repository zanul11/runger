<?php

namespace App\Filament\Resources\GtrExpenses\Pages;

use App\Filament\Resources\GtrExpenses\GtrExpenseResource;
use App\Models\GtrExpense;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Storage;

class CreateGtrExpense extends CreateRecord
{
    protected static string $resource = GtrExpenseResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();
        $data['receipt_mime'] = empty($data['receipt_path']) ? null : Storage::disk(GtrExpense::DISK)->mimeType($data['receipt_path']);

        return $data;
    }
}
