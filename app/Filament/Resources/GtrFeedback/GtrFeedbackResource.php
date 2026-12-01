<?php

namespace App\Filament\Resources\GtrFeedback;

use App\Filament\Resources\GtrFeedback\Pages\ListGtrFeedback;
use App\Models\GtrFeedback;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/** Hasil survei pengalaman peserta (diisi di Runger App setelah race). Hanya baca. */
class GtrFeedbackResource extends Resource
{
    protected static ?string $model = GtrFeedback::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedStar;

    protected static string|\UnitEnum|null $navigationGroup = 'GTR';

    protected static ?string $navigationLabel = 'Survei Peserta';

    protected static ?string $modelLabel = 'Survei Peserta';

    protected static ?string $pluralModelLabel = 'Survei Peserta';

    protected static ?int $navigationSort = 8;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        $stars = fn ($v) => $v ? str_repeat('★', (int) $v) . str_repeat('☆', 5 - (int) $v) : '-';
        $aspectCols = collect(GtrFeedback::ASPECTS)->except('overall')->map(fn ($label, $k) => TextColumn::make("ratings.$k")->label($label)
            ->formatStateUsing($stars)->placeholder('-')->toggleable(isToggledHiddenByDefault: true))->values()->all();

        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('registration.category'))
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('registration.bib_number')->label('BIB')->weight('bold')->searchable()
                    ->description(fn (GtrFeedback $r) => $r->registration?->full_name),
                TextColumn::make('registration.category.distance')->label('Kategori'),
                TextColumn::make('ratings.overall')->label('Keseluruhan')->formatStateUsing($stars)->color('warning'),
                TextColumn::make('nps')->label('Rekomendasi (0–10)')->placeholder('-')->sortable(),
                TextColumn::make('again')->label('Ikut lagi')->formatStateUsing(fn ($state) => GtrFeedback::AGAIN[$state] ?? $state)->placeholder('-'),
                TextColumn::make('liked')->label('Paling disukai')->wrap()->limit(250)->placeholder('-'),
                TextColumn::make('suggestion')->label('Saran')->wrap()->limit(250)->placeholder('-'),
                ...$aspectCols,
                TextColumn::make('created_at')->label('Diisi')->since()->toggleable(),
            ])
            ->filters([
                SelectFilter::make('again')->label('Ikut lagi')->options(GtrFeedback::AGAIN),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListGtrFeedback::route('/'),
        ];
    }
}
