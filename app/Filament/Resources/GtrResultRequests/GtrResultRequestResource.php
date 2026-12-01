<?php

namespace App\Filament\Resources\GtrResultRequests;

use App\Filament\Resources\GtrResultRequests\Pages\ListGtrResultRequests;
use App\Models\GtrResultRequest;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

/**
 * Pengajuan koreksi hasil dari peserta (Runger App). Admin memeriksa, memperbaiki hasil lewat
 * Hasil (Results) / Koreksi Hasil bila perlu, lalu menandai Selesai/Ditolak dengan jawaban
 * yang tampil di app peserta.
 */
class GtrResultRequestResource extends Resource
{
    protected static ?string $model = GtrResultRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftEllipsis;

    protected static string|\UnitEnum|null $navigationGroup = 'Race Timing';

    protected static ?string $navigationLabel = 'Pengajuan Peserta';

    protected static ?string $modelLabel = 'Pengajuan Koreksi';

    protected static ?string $pluralModelLabel = 'Pengajuan Koreksi';

    protected static ?int $navigationSort = 6;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        $n = GtrResultRequest::where('status', 'pending')->count();

        return $n ? (string) $n : null;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['registration.category', 'registration.result']))
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')->label('Masuk')->dateTime('d M H:i')->sortable(),
                TextColumn::make('registration.bib_number')->label('BIB')->weight('bold')->searchable()
                    ->description(fn (GtrResultRequest $r) => $r->registration?->full_name),
                TextColumn::make('result')->label('Hasil tercatat')
                    ->getStateUsing(function (GtrResultRequest $r) {
                        $res = $r->registration?->result;

                        return $res ? ($res->status === 'finisher' ? $res->gun_time_formatted : strtoupper($res->status)) : '-';
                    })
                    ->url(fn (GtrResultRequest $r) => $r->registration?->bib_number ? route('gtr.result', $r->registration->bib_number) : null, shouldOpenInNewTab: true),
                TextColumn::make('type')->label('Jenis')->formatStateUsing(fn ($state) => GtrResultRequest::TYPES[$state] ?? $state)->wrap(),
                TextColumn::make('message')->label('Penjelasan')->wrap()->limit(300),
                TextColumn::make('evidence')->label('Bukti')
                    ->getStateUsing(fn (GtrResultRequest $r) => collect([$r->evidence_url ? 'Link' : null, $r->attachment ? 'Screenshot' : null])->filter()->implode(' · ') ?: '-')
                    ->url(fn (GtrResultRequest $r) => $r->evidence_url ?: ($r->attachment ? Storage::disk('public')->url($r->attachment) : null), shouldOpenInNewTab: true),
                TextColumn::make('status')->label('Status')->badge()
                    ->formatStateUsing(fn ($state) => GtrResultRequest::STATUSES[$state] ?? $state)
                    ->color(fn ($state) => ['pending' => 'warning', 'resolved' => 'success', 'rejected' => 'danger'][$state] ?? 'gray'),
                TextColumn::make('admin_note')->label('Jawaban')->wrap()->limit(200)->placeholder('-')->toggleable(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Status')->default('pending')->options(GtrResultRequest::STATUSES),
            ])
            ->recordActions([
                Action::make('screenshot')->label('Screenshot')->icon('heroicon-o-photo')
                    ->visible(fn (GtrResultRequest $r) => (bool) $r->attachment)
                    ->url(fn (GtrResultRequest $r) => Storage::disk('public')->url($r->attachment), shouldOpenInNewTab: true),
                Action::make('resolve')->label('Selesai')->icon('heroicon-o-check')->color('success')
                    ->visible(fn (GtrResultRequest $r) => $r->status === 'pending')
                    ->modalDescription('Perbaiki hasil dulu di Hasil (Results) / Koreksi Hasil bila perlu. Jawaban ini tampil di Runger App peserta.')
                    ->schema([Textarea::make('admin_note')->label('Jawaban untuk peserta')->required()->default('Terima kasih, hasilmu sudah kami perbaiki.')])
                    ->action(fn (GtrResultRequest $r, array $data) => $r->update(['status' => 'resolved', 'admin_note' => $data['admin_note'], 'resolved_at' => now()])),
                Action::make('reject')->label('Tolak')->icon('heroicon-o-x-mark')->color('danger')
                    ->visible(fn (GtrResultRequest $r) => $r->status === 'pending')
                    ->modalDescription('Jawaban ini tampil di Runger App peserta.')
                    ->schema([Textarea::make('admin_note')->label('Alasan untuk peserta')->required()])
                    ->action(fn (GtrResultRequest $r, array $data) => $r->update(['status' => 'rejected', 'admin_note' => $data['admin_note'], 'resolved_at' => now()])),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListGtrResultRequests::route('/'),
        ];
    }
}
