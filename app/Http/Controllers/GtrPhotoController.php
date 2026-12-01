<?php

namespace App\Http\Controllers;

use App\Models\GtrPhoto;
use App\Models\GtrPhotoReport;
use App\Models\GtrRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

/** Interaksi peserta dengan foto race: lapor "Ini saya" / "Bukan saya" dan download semua foto (zip). */
class GtrPhotoController extends Controller
{
    /** Laporan foto → antre di panel admin (Foto Race → Laporan Foto). */
    public function report(Request $request)
    {
        $data = $request->validate([
            'photo' => ['required', 'integer'],
            'bib' => ['required', 'digits_between:3,6'],
            'type' => ['required', 'in:' . GtrPhotoReport::CLAIM . ',' . GtrPhotoReport::NOT_ME],
        ]);
        $photo = GtrPhoto::where('is_published', true)->find($data['photo']);
        if (! $photo) {
            return response()->json(['message' => 'Photo not found.'], 404);
        }
        if (! GtrRegistration::where('payment_status', 'paid')->where('bib_number', $data['bib'])->exists()) {
            return response()->json(['message' => "BIB {$data['bib']} is not registered."], 422);
        }

        $tagged = in_array($data['bib'], array_map('strval', $photo->bibs ?? []), true);
        if ($data['type'] === GtrPhotoReport::CLAIM && $tagged) {
            return response()->json(['message' => "This photo is already tagged with BIB {$data['bib']}."]);
        }
        if ($data['type'] === GtrPhotoReport::NOT_ME && ! $tagged) {
            return response()->json(['message' => "This photo is not tagged with BIB {$data['bib']}."], 422);
        }

        // dari Runger App (login) bila BIB memang milik peserta yang login
        $mine = Auth::guard('runner')->user()?->registrations()->where('bib_number', $data['bib'])->exists();
        $report = GtrPhotoReport::firstOrNew(['gtr_photo_id' => $photo->id, 'bib' => $data['bib'], 'type' => $data['type']]);
        if ($report->exists && $report->status !== 'pending') {
            return response()->json(['message' => 'This photo was already reviewed by the committee.']);
        }
        $report->fill(['source' => $mine ? 'app' : 'web', 'status' => 'pending'])->save();

        return response()->json(['message' => $data['type'] === GtrPhotoReport::CLAIM
            ? 'Thanks! The committee will check it and add this photo to your BIB.'
            : 'Thanks! The committee will check it and remove this photo from your BIB.']);
    }

    /** Semua foto satu BIB dalam satu zip (gambar 2000px dari Drive, di-cache per set foto). */
    public function zip(string $bib)
    {
        $reg = GtrRegistration::where('payment_status', 'paid')->where('bib_number', $bib)->firstOrFail();
        $photos = $reg->photos()->whereNotNull('drive_id')->get(['id', 'drive_id', 'name']);
        abort_if($photos->isEmpty(), 404);

        $dir = storage_path('app/private/gtr-zips');
        is_dir($dir) || mkdir($dir, 0775, true);
        foreach (glob($dir . '/*.zip') as $old) {
            if (filemtime($old) < time() - 86400) {
                @unlink($old); // cache zip cukup 1 hari agar disk tidak penuh
            }
        }
        $file = $dir . '/' . $bib . '-' . md5($photos->pluck('drive_id')->implode(',')) . '.zip';

        if (! is_file($file)) {
            foreach (glob($dir . '/' . $bib . '-*.zip') as $old) {
                @unlink($old); // set foto berubah → zip lama dibuang
            }
            $tmp = $file . '.' . getmypid() . '.tmp';
            $zip = new \ZipArchive;
            $zip->open($tmp, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
            $n = 0;
            foreach ($photos->chunk(6) as $chunk) {
                $res = Http::pool(fn ($pool) => $chunk->map(fn ($p) => $pool->as((string) $p->id)->timeout(60)
                    ->get('https://drive.google.com/thumbnail', ['id' => $p->drive_id, 'sz' => 'w2000']))->all());
                foreach ($chunk as $p) {
                    $r = $res[(string) $p->id] ?? null;
                    if ($r instanceof \Illuminate\Http\Client\Response && $r->successful() && str_starts_with((string) $r->header('Content-Type'), 'image/')) {
                        $name = sprintf('GTR2026-%s-%02d.jpg', $bib, ++$n);
                        $zip->addFromString($name, $r->body());
                        $zip->setCompressionName($name, \ZipArchive::CM_STORE); // JPEG sudah terkompres
                    }
                }
            }
            $zip->close();
            abort_if($n === 0 || ! is_file($tmp), 502, 'Photos could not be fetched. Please try again later.');
            if ($n < $photos->count()) { // sebagian gagal diambil → kirim apa adanya, jangan di-cache
                return response()->download($tmp, "GTR2026-BIB-{$bib}-photos.zip", ['Content-Type' => 'application/zip'])->deleteFileAfterSend();
            }
            rename($tmp, $file);
        }

        return response()->download($file, "GTR2026-BIB-{$bib}-photos.zip", ['Content-Type' => 'application/zip']);
    }
}
