<?php

namespace App\Filament\Resources\GtrExpenses;

use App\Filament\Resources\GtrExpenses\Pages\CreateGtrExpense;
use App\Filament\Resources\GtrExpenses\Pages\EditGtrExpense;
use App\Filament\Resources\GtrExpenses\Pages\ListGtrExpenses;
use App\Models\GtrExpense;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

/**
 * Pengeluaran panitia GTR di panel admin — data sama dengan GTR Crew → Pengeluaran (bendahara).
 * Kwitansi di disk "local" (privat); kolom receipt_mime & hapus file lama diurus di halaman Create/Edit.
 */
class GtrExpenseResource extends Resource
{
    protected static ?string $model = GtrExpense::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static ?string $navigationLabel = 'Pengeluaran';

    protected static ?string $modelLabel = 'Pengeluaran';

    protected static ?string $pluralModelLabel = 'Pengeluaran';

    protected static string|\UnitEnum|null $navigationGroup = 'Roster Panitia';

    protected static ?int $navigationSort = 5;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Pengeluaran Panitia')
                ->description('Sama dengan menu Pengeluaran bendahara di GTR Crew.')
                ->columns(2)
                ->components([
                    DatePicker::make('spent_on')
                        ->label('Tanggal')
                        ->native(false)
                        ->displayFormat('d/m/Y')
                        ->default(now())
                        ->required(),
                    TextInput::make('amount')
                        ->label('Nominal')
                        ->prefix('Rp')
                        ->integer()
                        ->minValue(1)
                        ->maxValue(1000000000000)
                        ->required(),
                    TextInput::make('pic')
                        ->label('PIC')
                        ->datalist(fn () => GtrExpense::query()->distinct()->orderBy('pic')->pluck('pic')->all())
                        ->maxLength(120)
                        ->required(),
                    Textarea::make('description')
                        ->label('Keterangan')
                        ->rows(3)
                        ->maxLength(2000)
                        ->required()
                        ->columnSpanFull(),
                    FileUpload::make('receipt_path')
                        ->label('Kwitansi')
                        ->disk(GtrExpense::DISK)
                        ->directory(GtrExpense::DIR)
                        ->visibility('private')
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/heic', 'image/heif', 'application/pdf'])
                        ->maxSize(10240)
                        ->openable()
                        ->downloadable()
                        ->helperText('Foto (JPG/PNG/WEBP) atau PDF, maks. 10 MB. Opsional.')
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('spent_on', 'desc')
            ->columns([
                TextColumn::make('spent_on')
                    ->label('Tanggal')
                    ->date('d/m/Y')
                    ->sortable(),
                TextColumn::make('description')
                    ->label('Keterangan')
                    ->limit(60)
                    ->wrap()
                    ->searchable(),
                TextColumn::make('pic')
                    ->label('PIC')
                    ->badge()
                    ->color('gray')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('amount')
                    ->label('Nominal')
                    ->money('IDR', locale: 'id')
                    ->alignEnd()
                    ->sortable()
                    ->summarize(Sum::make()->label('Total')->money('IDR', locale: 'id')),
                IconColumn::make('receipt_path')
                    ->label('Kwitansi')
                    ->boolean()
                    ->state(fn (GtrExpense $r) => $r->receipt_path !== null),
                TextColumn::make('creator.name')
                    ->label('Diinput')
                    ->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                Action::make('receipt')
                    ->label('Kwitansi')
                    ->icon(Heroicon::OutlinedPaperClip)
                    ->color('gray')
                    ->visible(fn (GtrExpense $r) => $r->hasReceipt())
                    ->url(fn (GtrExpense $r) => Storage::disk(GtrExpense::DISK)->temporaryUrl($r->receipt_path, now()->addMinutes(30)), true),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListGtrExpenses::route('/'),
            'create' => CreateGtrExpense::route('/create'),
            'edit' => EditGtrExpense::route('/{record}/edit'),
        ];
    }
}
