<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Pengajuan koreksi hasil dari peserta lewat Runger App. */
class GtrResultRequest extends Model
{
    public const TYPES = [
        'time' => 'Waktu finish / split salah',
        'status' => 'Status salah (mis. DNF padahal finish)',
        'name' => 'Nama / klub salah',
        'other' => 'Lainnya',
    ];

    public const STATUSES = ['pending' => 'Menunggu', 'resolved' => 'Selesai', 'rejected' => 'Ditolak'];

    protected $guarded = ['id'];

    protected $casts = ['resolved_at' => 'datetime'];

    public function registration(): BelongsTo
    {
        return $this->belongsTo(GtrRegistration::class, 'gtr_registration_id');
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
