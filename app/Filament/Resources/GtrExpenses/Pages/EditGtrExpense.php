<?php

namespace App\Filament\Resources\GtrExpenses\Pages;

use App\Filament\Resources\GtrExpenses\GtrExpenseResource;
use App\Models\GtrExpense;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Storage;

class EditGtrExpense extends EditRecord
{
    protected static string $resource = GtrExpenseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = auth()->id();
        $new = $data['receipt_path'] ?? null;
        if ($new !== $this->record->receipt_path) {
            // Kwitansi diganti / dihapus → file lama ikut dibuang (sama dengan API GTR Crew).
            $this->record->deleteReceipt();
            $data['receipt_mime'] = $new ? Storage::disk(GtrExpense::DISK)->mimeType($new) : null;
        }

        return $data;
    }
}
