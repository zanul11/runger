<?php

namespace App\Http\Controllers\Api\Timing;

use App\Casts\DateTimeMs;
use App\Http\Controllers\Controller;
use App\Models\GtrRegistration;
use App\Services\GtrRacepackCheckin;
use App\Support\Bib;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Drop bag race day (role dropbag / admin). Alur scanner: scan BIB → lookup →
 * belum ada: input nomor drop bag → simpan · sudah ada: tampilkan info (nomor, jam, petugas),
 * lalu setelah finish "Serahkan kembali". Wajib online (data dipakai bersama antar-meja).
 */
class DropbagController extends Controller
{
    public const EMPTY = 'empty';

    public const STORED = 'stored';

    public const RETURNED = 'returned';

    /** GET /api/timing/dropbag/lookup?code=… — 200 empty|stored|returned · 404 not_found · 422 not_paid. */
    public function lookup(Request $request, GtrRacepackCheckin $resolver): JsonResponse
    {
        $data = $request->validate(['code' => ['required', 'string', 'max:40']]);
        $reg = $resolver->resolve($data['code']);

        return $this->respond($reg);
    }

    /**
     * POST /api/timing/dropbag/store — Body: { code, number }. Simpan / ubah nomor drop bag.
     * 409 status=duplicate bila nomor sedang dipakai peserta lain (belum diambil kembali).
     */
    public function store(Request $request, GtrRacepackCheckin $resolver): JsonResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:40'],
            'number' => ['required', 'string', 'max:20', 'regex:/^\s*\d+\s*$/'],
        ], [
            'number.regex' => 'Nomor drop bag hanya boleh angka.',
        ]);
        $number = trim($data['number']);
        $reg = $resolver->resolve($data['code']);
        if (! $reg || $reg->payment_status !== 'paid') {
            return $this->respond($reg);
        }

        $other = GtrRegistration::with('category')->where('dropbag_number', $number)->whereNull('dropbag_returned_at')
            ->whereKeyNot($reg->getKey())->first();
        if ($other) {
            return response()->json([
                'status' => 'duplicate',
                'message' => "Nomor drop bag {$number} sudah dipakai BIB ".(Bib::normalize($other->bib_number) ?? $other->bib_number).' · '.$other->displayName().'.',
                'participant' => self::participant($reg),
            ], 409);
        }

        $reg->forceFill([
            'dropbag_number' => $number,
            // Jam & petugas titip pertama dipertahankan saat hanya mengubah nomor.
            'dropbag_at' => $reg->dropbag_at && ! $reg->dropbag_returned_at ? $reg->dropbag_at : now(),
            'dropbag_by' => $reg->dropbag_at && ! $reg->dropbag_returned_at ? $reg->dropbag_by : $request->user()->id,
            'dropbag_returned_at' => null,
            'dropbag_returned_by' => null,
        ])->saveQuietly();

        return $this->respond($reg->fresh());
    }

    /** POST /api/timing/dropbag/return — Body: { code }. Drop bag diserahkan kembali ke peserta. */
    public function returnBag(Request $request, GtrRacepackCheckin $resolver): JsonResponse
    {
        $data = $request->validate(['code' => ['required', 'string', 'max:40']]);
        $reg = $resolver->resolve($data['code']);
        if (! $reg || ! $reg->dropbag_number || $reg->dropbag_returned_at) {
            return $this->respond($reg);
        }

        $reg->forceFill(['dropbag_returned_at' => now(), 'dropbag_returned_by' => $request->user()->id])->saveQuietly();

        return $this->respond($reg->fresh());
    }

    /** GET /api/timing/dropbag/history — semua drop bag, terbaru dulu, + jumlah dititip / dikembalikan. */
    public function history(): JsonResponse
    {
        $rows = GtrRegistration::with(['category', 'runner', 'dropbagReceiver', 'dropbagReturner'])
            ->whereNotNull('dropbag_number')->latest('dropbag_at')->get();

        return response()->json([
            'stored' => $rows->whereNull('dropbag_returned_at')->count(),
            'returned' => $rows->whereNotNull('dropbag_returned_at')->count(),
            'items' => $rows->map(fn (GtrRegistration $r) => self::participant($r))->values(),
        ]);
    }

    private function respond(?GtrRegistration $reg): JsonResponse
    {
        if (! $reg) {
            return response()->json(['status' => 'not_found', 'participant' => null], 404);
        }
        if ($reg->payment_status !== 'paid') {
            return response()->json(['status' => 'not_paid', 'participant' => self::participant($reg)], 422);
        }

        $status = ! $reg->dropbag_number ? self::EMPTY : ($reg->dropbag_returned_at ? self::RETURNED : self::STORED);

        return response()->json(['status' => $status, 'participant' => self::participant($reg)]);
    }

    public static function participant(GtrRegistration $reg): array
    {
        $reg->loadMissing(['category', 'dropbagReceiver', 'dropbagReturner']);

        return [
            'bib' => Bib::normalize($reg->bib_number) ?? $reg->bib_number,
            'registration_number' => $reg->nomor_registrasi,
            'name' => $reg->displayName(),
            'category' => $reg->category?->name,
            'category_id' => $reg->gtr_category_id,
            'gender' => $reg->genderCode(),
            'club' => $reg->club,
            'dropbag_number' => $reg->dropbag_number,
            'dropbag_at_ms' => DateTimeMs::toMs($reg->dropbag_at),
            'dropbag_by' => $reg->dropbagReceiver?->name,
            'dropbag_returned_at_ms' => DateTimeMs::toMs($reg->dropbag_returned_at),
            'dropbag_returned_by' => $reg->dropbagReturner?->name,
        ];
    }
}
