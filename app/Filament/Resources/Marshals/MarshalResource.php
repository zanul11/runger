<?php

namespace App\Filament\Resources\Marshals;

use App\Filament\Resources\Marshals\Pages\CreateMarshal;
use App\Filament\Resources\Marshals\Pages\EditMarshal;
use App\Filament\Resources\Marshals\Pages\ListMarshals;
use App\Models\Event;
use App\Models\GtrTimingPoint;
use App\Models\User;
use App\Services\MarshalService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/**
 * Akun panitia di GTR Crew (/crew): marshal (scan timing di pos) dan panitia biasa (hanya
 * checklist Persiapan — tanpa scan & tanpa data peserta).
 */
class MarshalResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|\UnitEnum|null $navigationGroup = 'Race Timing';

    protected static ?string $navigationLabel = 'Marshal & Panitia';

    protected static ?string $modelLabel = 'Marshal / Panitia';

    protected static ?string $pluralModelLabel = 'Marshal & Panitia';

    public const ROLES = [
        User::ROLE_MARSHAL => 'Marshal — scan timing di pos',
        User::ROLE_PANITIA => 'Panitia — Persiapan & isi Roster (koordinator)',
        User::ROLE_BENDAHARA => 'Bendahara — input Pengeluaran & kwitansi',
        User::ROLE_DROPBAG => 'Drop Bag — scan BIB, catat nomor drop bag',
    ];

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    /** Hanya tampilkan user dengan role marshal / panitia. */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereIn('role', array_keys(self::ROLES));
    }

    /** Opsi pilihan pos: "KODE · Nama". */
    private static function timingPointOptions(): array
    {
        // Hanya pos yang dipakai kategori (otomatis dari "Titik di Rute").
        return GtrTimingPoint::whereHas('categories')->orderBy('sort_order')->get()
            ->mapWithKeys(fn (GtrTimingPoint $tp) => [$tp->id => "{$tp->code} · {$tp->name}"])
            ->all();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nama')->required()->maxLength(191),
            TextInput::make('username')->label('Username')->required()
                ->alphaDash()
                ->unique(ignoreRecord: true)->maxLength(191)
                ->helperText('Dipakai untuk login di aplikasi GTR Crew (/crew).'),
            Select::make('role')
                ->label('Peran')
                ->options(self::ROLES)
                ->default(User::ROLE_MARSHAL)
                ->required()
                ->live()
                ->helperText('Panitia biasa hanya bisa membuka & mencentang checklist Persiapan. Bendahara hanya menu Pengeluaran. Drop Bag hanya meja drop bag.'),
            TextInput::make('password')->label('Password')->password()
                ->revealable()
                ->required(fn (string $operation) => $operation === 'create')
                ->dehydrated(fn ($state) => filled($state))
                ->helperText('Kosongkan saat edit bila tak ingin mengganti.'),

            // Pos hanya saat membuat marshal baru; pindah pos lewat aksi "Pindahkan pos".
            Select::make('timing_point_id')
                ->label('Tugaskan ke Pos')
                ->options(fn () => self::timingPointOptions())
                ->searchable()
                ->required(fn ($get) => $get('role') === User::ROLE_MARSHAL)
                ->visible(fn (string $operation, $get) => $operation === 'create' && $get('role') === User::ROLE_MARSHAL),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama')->searchable(),
                TextColumn::make('username')->label('Username')->searchable()->copyable(),
                TextColumn::make('role')
                    ->label('Peran')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        User::ROLE_PANITIA => 'Panitia',
                        User::ROLE_BENDAHARA => 'Bendahara',
                        User::ROLE_DROPBAG => 'Drop Bag',
                        default => 'Marshal',
                    })
                    ->color(fn (string $state) => match ($state) {
                        User::ROLE_PANITIA => 'gray',
                        User::ROLE_BENDAHARA => 'warning',
                        User::ROLE_DROPBAG => 'info',
                        default => 'success',
                    }),
                TextColumn::make('active_pos')
                    ->label('Pos Aktif')
                    ->state(function (User $record): string {
                        if ($record->isPanitia()) {
                            return '— (Persiapan saja)';
                        }
                        if ($record->isBendahara()) {
                            return '— (Pengeluaran saja)';
                        }
                        if ($record->isDropbag()) {
                            return '— (Meja Drop Bag)';
                        }
                        $a = $record->activeAssignment();

                        return $a?->timingPoint
                            ? "{$a->timingPoint->code} · {$a->timingPoint->name}"
                            : '— belum ditugaskan';
                    })
                    ->badge()
                    ->color(fn (User $record) => $record->activeAssignment() ? 'success' : 'gray'),
                IconColumn::make('has_active')
                    ->label('Aktif')
                    ->state(fn (User $record) => (bool) $record->activeAssignment())
                    ->boolean(),
                // Device scanner terakhir yang login dengan penugasan aktif (lihat SessionController).
                TextColumn::make('device')
                    ->label('Device scanner')
                    ->state(fn (User $record) => ($id = $record->activeAssignment()?->device_id) ? substr($id, 0, 8) : null)
                    ->description(fn (User $record) => $record->activeAssignment()?->device_seen_at?->diffForHumans())
                    ->placeholder('— belum login')
                    ->fontFamily('mono'),
            ])
            ->recordActions([
                // Pindahkan pos: nonaktifkan lama, aktifkan baru (via MarshalService).
                Action::make('reassign')
                    ->visible(fn (User $record) => $record->isMarshal())
                    ->label('Pindahkan pos')
                    ->icon(Heroicon::OutlinedArrowsRightLeft)
                    ->color('info')
                    ->schema([
                        Select::make('timing_point_id')
                            ->label('Pos baru')
                            ->options(fn () => self::timingPointOptions())
                            ->searchable()
                            ->required(),
                    ])
                    ->action(function (User $record, array $data) {
                        $tp = GtrTimingPoint::findOrFail($data['timing_point_id']);
                        app(MarshalService::class)->reassign($record, (int) Event::gtrId(), $tp->id);
                        Notification::make()->title('Pos dipindahkan')->body("Ke {$tp->code}")->success()->send();
                    }),

                // Toggle aktif/nonaktif penugasan saat ini.
                Action::make('toggleActive')
                    ->visible(fn (User $record) => $record->isMarshal())
                    ->label(fn (User $record) => $record->activeAssignment() ? 'Nonaktifkan' : 'Aktifkan')
                    ->icon(Heroicon::OutlinedPower)
                    ->color(fn (User $record) => $record->activeAssignment() ? 'danger' : 'success')
                    ->requiresConfirmation()
                    ->action(function (User $record) {
                        $active = $record->activeAssignment();
                        if ($active) {
                            $active->update(['is_active' => false]);
                            Notification::make()->title('Penugasan dinonaktifkan')->warning()->send();

                            return;
                        }
                        // Aktifkan kembali assignment terakhir bila ada.
                        $last = $record->timingPointAssignments()->latest('assigned_at')->first();
                        if ($last) {
                            app(MarshalService::class)->assign($last->user, $last->event_id, $last->gtr_timing_point_id);
                            Notification::make()->title('Penugasan diaktifkan')->success()->send();
                        } else {
                            Notification::make()->title('Belum ada pos. Pakai "Pindahkan pos".')->danger()->send();
                        }
                    }),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMarshals::route('/'),
            'create' => CreateMarshal::route('/create'),
            'edit' => EditMarshal::route('/{record}/edit'),
        ];
    }
}
