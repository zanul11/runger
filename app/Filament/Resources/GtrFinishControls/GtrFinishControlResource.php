<?php

namespace App\Filament\Resources\GtrFinishControls;

use App\Filament\Resources\GtrFinishControls\Pages\ListGtrFinishControls;
use App\Models\GtrResult;
use App\Models\GtrScanLog;
use App\Models\GtrTimingPoint;
use App\Services\GtrTimingAdmin;
use App\Support\GtrScanColumns;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/**
 * Kontrol FINISH: semua scan di pos FINISH per kategori (tab) & gender, urut waktu finish,
 * dengan peringkat sementara. Admin bisa menghapus (mengabaikan) scan finish yang tidak sah
 * dan memulihkannya lagi; hasil kategori dihitung ulang otomatis (GtrTimingAdmin).
 */
class GtrFinishControlResource extends Resource
{
    protected static ?string $model = GtrScanLog::class;

    protected static ?string $slug = 'kontrol-finish';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFlag;

    protected static string|\UnitEnum|null $navigationGroup = 'Race Timing';

    protected static ?string $navigationLabel = 'Kontrol Finish';

    protected static ?string $modelLabel = 'Scan Finish';

    protected static ?string $pluralModelLabel = 'Kontrol Finish';

    protected static ?int $navigationSort = 2;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereIn('gtr_timing_point_id', GtrTimingPoint::where('type', GtrTimingPoint::TYPE_FINISH)->select('id'))
            ->whereNotNull('gtr_registration_id');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['registration.category', 'registration.result', 'scanner']))
            ->defaultSort('scanned_at', 'asc')
            ->poll('15s')
            ->paginated([50, 100, 'all'])
            ->defaultPaginationPageOption(100)
            ->columns([
                TextColumn::make('rank')
                    ->label('#')
                    ->state(fn (GtrScanLog $r) => $r->is_ignored ? null : $r->registration?->result?->rank_overall)
                    ->placeholder('—')
                    ->weight('bold'),
                TextColumn::make('rank_gender')
                    ->label('# Gender')
                    ->state(fn (GtrScanLog $r) => $r->is_ignored ? null : $r->registration?->result?->rank_gender)
                    ->placeholder('—'),
                TextColumn::make('registration.bib_number')
                    ->label('BIB')
                    ->weight('bold')
                    ->searchable(query: fn (Builder $query, string $search) => $query->whereHas('registration', fn ($r) => $r
                        ->where('bib_number', 'like', "%{$search}%")->orWhere('full_name', 'like', "%{$search}%"))),
                TextColumn::make('registration.full_name')
                    ->label('Peserta')
                    ->description(fn (GtrScanLog $r) => $r->registration?->club ?: null),
                TextColumn::make('registration.category.name')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn (?string $state) => str_contains((string) $state, '15') ? 'danger' : 'success'),
                TextColumn::make('gender')
                    ->label('Gender')
                    ->state(fn (GtrScanLog $r) => match ($r->registration?->genderCode()) { 'M' => 'Laki-laki', 'F' => 'Perempuan', default => '—' }),
                TextColumn::make('scanned_at')
                    ->label('Jam finish')
                    ->dateTime('H:i:s')
                    ->sortable(),
                TextColumn::make('gun_time')
                    ->label('Waktu')
                    ->state(fn (GtrScanLog $r) => $r->is_ignored ? null : GtrResult::formatMs($r->registration?->result?->gun_time_ms, false))
                    ->placeholder('—')
                    ->weight('bold'),
                GtrScanColumns::officer(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->state(fn (GtrScanLog $r) => $r->is_ignored ? (GtrScanLog::REASONS[$r->ignore_reason ?? GtrScanLog::REASON_ADMIN] ?? 'Diabaikan') : 'Dihitung')
                    ->color(fn (string $state) => $state === 'Dihitung' ? 'success' : 'gray'),
            ])
            ->recordActions([
                Action::make('ignore')
                    ->label('Hapus scan')
                    ->icon(Heroicon::OutlinedTrash)
                    ->color('danger')
                    ->visible(fn (GtrScanLog $r) => ! $r->is_ignored)
                    ->requiresConfirmation()
                    ->modalHeading(fn (GtrScanLog $r) => "Hapus scan finish BIB {$r->registration?->bib_number}?")
                    ->modalDescription(fn (GtrScanLog $r) => ($r->registration?->full_name ?? '').' tidak lagi dihitung finish. Scan tetap tercatat di log dan bisa dipulihkan.')
                    ->action(function (GtrScanLog $record) {
                        app(GtrTimingAdmin::class)->ignoreScan($record, auth()->user());
                        Notification::make()->title('Scan finish dihapus — hasil dihitung ulang')->success()->send();
                    }),
                Action::make('restore')
                    ->label('Pulihkan')
                    ->icon(Heroicon::OutlinedArrowUturnLeft)
                    ->color('success')
                    ->visible(fn (GtrScanLog $r) => $r->is_ignored && $r->ignore_reason !== GtrScanLog::REASON_DUPLICATE)
                    ->requiresConfirmation()
                    ->action(function (GtrScanLog $record) {
                        app(GtrTimingAdmin::class)->restoreScan($record);
                        $record->refresh();
                        Notification::make()
                            ->title($record->is_ignored ? 'Dipulihkan, tapi tetap duplikat (< 60 dtk dari scan lain)' : 'Scan finish dihitung kembali')
                            ->success()->send();
                    }),
            ])
            ->filters([
                SelectFilter::make('gender')
                    ->label('Gender')
                    ->options(['M' => 'Laki-laki', 'F' => 'Perempuan'])
                    ->query(fn (Builder $query, array $data) => match ($data['value'] ?? null) {
                        'M' => $query->whereHas('registration', fn ($r) => $r->where('gender', 'like', 'L%')),
                        'F' => $query->whereHas('registration', fn ($r) => $r->where('gender', 'like', 'P%')),
                        default => $query,
                    }),
                TernaryFilter::make('is_ignored')
                    ->label('Status scan')
                    ->placeholder('Semua')
                    ->trueLabel('Hanya yang dihapus')
                    ->falseLabel('Hanya yang dihitung')
                    ->default(false)
                    ->queries(
                        true: fn (Builder $query) => $query->where('is_ignored', true),
                        false: fn (Builder $query) => $query->where('is_ignored', false),
                        blank: fn (Builder $query) => $query,
                    ),
            ], layout: FiltersLayout::AboveContent);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListGtrFinishControls::route('/'),
        ];
    }
}
