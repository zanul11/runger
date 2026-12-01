<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Laporan foto dari peserta: claim ("Ini saya") atau not_me ("Bukan saya"). */
class GtrPhotoReport extends Model
{
    public const CLAIM = 'claim';

    public const NOT_ME = 'not_me';

    protected $guarded = ['id'];

    protected $casts = ['reviewed_at' => 'datetime'];

    public function photo(): BelongsTo
    {
        return $this->belongsTo(GtrPhoto::class, 'gtr_photo_id');
    }

    /** Peserta lunas pemilik BIB laporan (untuk nama di panel admin). */
    public function registration(): BelongsTo
    {
        return $this->belongsTo(GtrRegistration::class, 'bib', 'bib_number')->where('payment_status', 'paid');
    }

    /** Setujui: claim → BIB ditambahkan ke foto, not_me → BIB dihapus dari foto. */
    public function approve(): void
    {
        $bibs = collect($this->photo->bibs ?? [])->map(fn ($b) => (string) $b);
        $bibs = $this->type === self::CLAIM ? $bibs->push($this->bib)->unique() : $bibs->reject(fn ($b) => $b === $this->bib);
        $this->photo->update(['bibs' => $bibs->values()->all() ?: null]);
        $this->update(['status' => 'approved', 'reviewed_at' => now()]);
    }

    public function reject(): void
    {
        $this->update(['status' => 'rejected', 'reviewed_at' => now()]);
    }
}
