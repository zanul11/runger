<?php

namespace App\Filament\Resources\GtrPhotoReports;

use App\Filament\Resources\GtrPhotoReports\Pages\ListGtrPhotoReports;
use App\Models\GtrPhotoReport;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Collection;

/**
 * Laporan foto dari peserta: "Ini saya" (tambah BIB ke foto) & "Bukan saya" (lepas BIB dari foto).
 * Setujui → tag BIB foto langsung diperbarui.
 */
class GtrPhotoReportResource extends Resource
{
    protected static ?string $model = GtrPhotoReport::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFlag;

    protected static ?string $navigationLabel = 'Laporan Foto';

    protected static ?string $modelLabel = 'Laporan Foto';

    protected static ?string $pluralModelLabel = 'Laporan Foto';

    protected static string|\UnitEnum|null $navigationGroup = 'GTR';

    protected static ?int $navigationSort = 7;

    public static function getNavigationBadge(): ?string
    {
        $n = GtrPhotoReport::where('status', 'pending')->count();

        return $n ? (string) $n : null;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with(['photo', 'registration']))
            ->defaultSort('created_at', 'desc')
            ->columns([
                ImageColumn::make('thumb')
                    ->label('Foto')
                    ->getStateUsing(fn (GtrPhotoReport $r) => $r->photo?->thumb_url)
                    ->imageHeight(110)
                    ->url(fn (GtrPhotoReport $r) => $r->photo?->url, shouldOpenInNewTab: true),
                TextColumn::make('type')->label('Laporan')->badge()
                    ->formatStateUsing(fn ($state) => $state === GtrPhotoReport::CLAIM ? 'Ini saya' : 'Bukan saya')
                    ->color(fn ($state) => $state === GtrPhotoReport::CLAIM ? 'success' : 'warning'),
                TextColumn::make('bib')->label('BIB')->searchable()
                    ->description(fn (GtrPhotoReport $r) => $r->registration?->full_name),
                TextColumn::make('photo.bibs')->label('BIB di foto saat ini')->placeholder('-')
                    ->formatStateUsing(fn ($state) => is_array($state) ? implode(', ', $state) : $state),
                TextColumn::make('source')->label('Dari')
                    ->formatStateUsing(fn ($state) => $state === 'app' ? 'Runger App (login)' : 'Web'),
                TextColumn::make('status')->label('Status')->badge()
                    ->formatStateUsing(fn ($state) => ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'][$state] ?? $state)
                    ->color(fn ($state) => ['pending' => 'gray', 'approved' => 'success', 'rejected' => 'danger'][$state] ?? 'gray'),
                TextColumn::make('created_at')->label('Masuk')->since(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Status')->default('pending')
                    ->options(['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak']),
                SelectFilter::make('type')->label('Jenis')
                    ->options([GtrPhotoReport::CLAIM => 'Ini saya', GtrPhotoReport::NOT_ME => 'Bukan saya']),
            ])
            ->recordActions([
                Action::make('approve')->label('Setujui')->icon('heroicon-o-check')->color('success')
                    ->visible(fn (GtrPhotoReport $r) => $r->status === 'pending')
                    ->action(fn (GtrPhotoReport $r) => $r->approve()),
                Action::make('reject')->label('Tolak')->icon('heroicon-o-x-mark')->color('danger')
                    ->visible(fn (GtrPhotoReport $r) => $r->status === 'pending')
                    ->action(fn (GtrPhotoReport $r) => $r->reject()),
            ])
            ->toolbarActions([
                BulkAction::make('approveAll')->label('Setujui terpilih')->icon('heroicon-o-check')->color('success')
                    ->requiresConfirmation()
                    ->action(fn (Collection $records) => $records->where('status', 'pending')->each->approve()),
                BulkAction::make('rejectAll')->label('Tolak terpilih')->icon('heroicon-o-x-mark')->color('danger')
                    ->requiresConfirmation()
                    ->action(fn (Collection $records) => $records->where('status', 'pending')->each->reject()),
            ]);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListGtrPhotoReports::route('/'),
        ];
    }
}
