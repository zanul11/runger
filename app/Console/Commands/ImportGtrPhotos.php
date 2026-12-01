<?php

namespace App\Console\Commands;

use App\Models\GtrPhoto;
use Illuminate\Console\Command;

/**
 * Impor foto race dari folder Google Drive publik (hasil OCR BIB, satu JSON per baris:
 * {id, name, folder, bibs[]}). File tidak disalin — gambar tampil langsung dari Drive.
 * Aman dijalankan ulang: BIB yang sudah dikoreksi admin tidak ditimpa hasil OCR.
 */
class ImportGtrPhotos extends Command
{
    protected $signature = 'gtr:photos-import {file : JSONL hasil ocr_batch.py} {--photographer= : Nama fotografer untuk semua foto}';

    protected $description = 'Impor foto race GTR dari Google Drive + BIB hasil OCR';

    public function handle(): int
    {
        $path = $this->argument('file');
        if (! is_readable($path)) {
            $this->error("File {$path} tidak bisa dibaca.");

            return self::FAILURE;
        }

        $new = $updated = $tagged = 0;
        foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $row = json_decode($line, true);
            if (! is_array($row) || empty($row['id']) || isset($row['error'])) {
                continue;
            }
            $ocr = array_values(array_unique(array_map('strval', $row['bibs'] ?? [])));
            $photo = GtrPhoto::firstWhere('drive_id', $row['id']);

            if (! $photo) {
                GtrPhoto::create([
                    'drive_id' => $row['id'],
                    'name' => $row['name'] ?? null,
                    'photographer' => $this->option('photographer'),
                    'bibs' => $ocr ?: null,
                    'ocr_bibs' => $ocr ?: null,
                    'is_published' => true,
                ]);
                $new++;
            } elseif (array_key_exists('bibs', $row)) { // baris tanpa hasil OCR (daftar file saja) tidak mengubah tag
                // bibs belum disentuh admin (masih sama dengan OCR lama) → ikut hasil OCR terbaru
                $untouched = ($photo->bibs ?? []) == ($photo->ocr_bibs ?? []);
                $photo->update(['ocr_bibs' => $ocr ?: null] + ($untouched ? ['bibs' => $ocr ?: null] : []));
                $updated++;
            }
            $tagged += $ocr ? 1 : 0;
        }

        $this->info("Foto baru: {$new}, diperbarui: {$updated}, berisi BIB terbaca: {$tagged}.");

        return self::SUCCESS;
    }
}
