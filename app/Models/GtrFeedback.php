<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Survei pengalaman peserta setelah race. */
class GtrFeedback extends Model
{
    protected $table = 'gtr_feedback';

    /** Aspek yang dinilai 1–5. "overall" wajib, sisanya boleh dilewati. */
    public const ASPECTS = [
        'overall' => 'Pengalaman keseluruhan',
        'registration' => 'Pendaftaran & Runger App',
        'racepack' => 'Pengambilan race pack',
        'route' => 'Rute & penanda jalur',
        'stations' => 'Water station & checkpoint',
        'marshal' => 'Marshal, medis & keamanan',
        'merch' => 'Jersey, medali & race pack',
        'results' => 'Timing, hasil & foto',
    ];

    public const AGAIN = ['yes' => 'Ya, pasti ikut', 'maybe' => 'Mungkin', 'no' => 'Tidak'];

    protected $guarded = ['id'];

    protected $casts = ['ratings' => 'array', 'nps' => 'integer'];

    public function registration(): BelongsTo
    {
        return $this->belongsTo(GtrRegistration::class, 'gtr_registration_id');
    }
}
