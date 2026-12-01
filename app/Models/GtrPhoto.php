<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class GtrPhoto extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'bibs' => 'array',
        'ocr_bibs' => 'array',
        'is_published' => 'boolean',
    ];

    /** Gambar ukuran tampil. Foto dari Google Drive diambil langsung dari Drive (folder publik). */
    public function getUrlAttribute(): string
    {
        return $this->drive_id
            ? 'https://drive.google.com/thumbnail?id='.$this->drive_id.'&sz=w2000'
            : Storage::disk('public')->url($this->path);
    }

    /** Thumbnail untuk grid. */
    public function getThumbUrlAttribute(): string
    {
        return $this->drive_id ? 'https://drive.google.com/thumbnail?id='.$this->drive_id.'&sz=w600' : $this->url;
    }

    /** Download resolusi asli. */
    public function getDownloadUrlAttribute(): string
    {
        return $this->drive_id
            ? 'https://drive.usercontent.google.com/download?id='.$this->drive_id.'&export=download'
            : $this->url;
    }

    /** Teks BIB dipisah koma (untuk input cepat di admin). */
    public function getBibTextAttribute(): string
    {
        return implode(', ', $this->bibs ?? []);
    }

    /** Normalisasi input BIB "5004, 5010 7001" → ["5004","5010","7001"]. */
    public static function parseBibs(?string $text): array
    {
        return collect(preg_split('/[\s,;]+/', (string) $text))
            ->map(fn ($b) => trim($b))
            ->filter(fn ($b) => $b !== '' && preg_match('/^[A-Za-z0-9-]+$/', $b))
            ->unique()->values()->all();
    }
}
