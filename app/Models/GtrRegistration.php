<?php

namespace App\Models;

use App\Support\Phone;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class GtrRegistration extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'birth_date' => 'date',
        'registered_at' => 'datetime',
        'paid_at' => 'datetime',
        'agree_terms' => 'boolean',
        'discount_consumed' => 'boolean',
        'discount_amount' => 'integer',
        'racepack_collected_at' => 'datetime',
        'h7_reminder_sent_at' => 'datetime',
        'briefing_sent_at' => 'datetime',
        'dropbag_at' => 'datetime',
        'dropbag_returned_at' => 'datetime',
    ];

    public const SIZES = ['XS', 'S', 'M', 'L', 'XL', '2XL', '3XL', '4XL', '5XL'];
    public const BLOOD_TYPES = ['A', 'B', 'AB', 'O'];
    public const GENDERS = ['Laki-laki', 'Perempuan'];

    /** Status lomba (kolom race_status). */
    public const RACE_REGISTERED = 'registered';
    public const RACE_DNS = 'dns';
    public const RACE_DNF = 'dnf';
    public const RACE_DQ = 'dq';
    public const RACE_FINISHER = 'finisher';

    protected static function booted(): void
    {
        // Lunas tanpa tanggal bayar (mis. status diubah manual di admin) → isi sekarang.
        static::saving(function (GtrRegistration $reg) {
            if ($reg->payment_status === 'paid' && $reg->isDirty('payment_status') && ! $reg->paid_at) {
                $reg->paid_at = now();
            }
        });

        static::created(function (GtrRegistration $reg) {
            // Nomor registrasi (identitas QR) untuk semua jalur pembuatan.
            if (empty($reg->nomor_registrasi)) {
                $reg->forceFill([
                    'nomor_registrasi' => 'GTR2026' . str_pad((string) $reg->id, 5, '0', STR_PAD_LEFT),
                ])->saveQuietly();
            }
            // BIB + email konfirmasi bayar bila dibuat sudah lunas (mis. via admin).
            if ($reg->payment_status === 'paid') {
                self::assignBib($reg);
                $reg->fresh()->sendPaymentConfirmation();
            }
        });

        // Saat pembayaran berubah menjadi LUNAS (webhook / admin): BIB + email.
        static::updated(function (GtrRegistration $reg) {
            if ($reg->wasChanged('payment_status')) {
                if ($reg->payment_status === 'paid') {
                    self::assignBib($reg);
                    $reg->fresh()->sendPaymentConfirmation();
                }
                self::reconcileDiscount($reg);
            }
        });

        // Registrasi dihapus → kembalikan slot kuota voucher bila sedang dipakai.
        static::deleted(function (GtrRegistration $reg) {
            if ($reg->gtr_discount_id && $reg->discount_consumed) {
                optional($reg->discount)->markReleased();
            }
        });
    }

    /**
     * Sinkronkan pemakaian kuota voucher dengan status pembayaran:
     *  - status cancelled  → kembalikan slot (jika sedang dipakai)
     *  - status aktif lagi → pakai slot kembali (jika sebelumnya dikembalikan)
     * Flag discount_consumed menjaga agar tidak dobel kurang/tambah (idempoten).
     */
    protected static function reconcileDiscount(GtrRegistration $reg): void
    {
        if (! $reg->gtr_discount_id) {
            return;
        }

        $shouldConsume = $reg->payment_status !== 'cancelled';

        if ($shouldConsume && ! $reg->discount_consumed) {
            optional($reg->discount)->markUsed();
            $reg->forceFill(['discount_consumed' => true])->saveQuietly();
        } elseif (! $shouldConsume && $reg->discount_consumed) {
            optional($reg->discount)->markReleased();
            $reg->forceFill(['discount_consumed' => false])->saveQuietly();
        }
    }

    /** Beri nomor BIB bila belum ada (prefix kategori + urutan per kategori). */
    protected static function assignBib(GtrRegistration $reg): void
    {
        if (empty($reg->bib_number)) {
            app(\App\Services\BibNumberService::class)->assignFor($reg);
        }
    }

    /** Peserta yang ikut timing: sudah lunas & punya BIB. */
    public function scopeRaceEligible(\Illuminate\Database\Eloquent\Builder $query): \Illuminate\Database\Eloquent\Builder
    {
        return $query->where('payment_status', 'paid')->whereNotNull('bib_number')->where('bib_number', '!=', '');
    }

    /** Nama untuk timing / roster scanner. */
    public function displayName(): string
    {
        return $this->full_name ?: trim(($this->runner?->first_name ?? '') . ' ' . ($this->runner?->last_name ?? ''));
    }

    /**
     * Peta BIB kanonik (App\Support\Bib::normalize) → id registrasi, untuk peserta race-eligible.
     * Kunci dinormalisasi dari sisi database juga, jadi cocok walau ada BIB lama berawalan nol.
     *
     * @return array<string,int>
     */
    public static function bibMap(): array
    {
        $map = [];
        foreach (static::query()->raceEligible()->pluck('bib_number', 'id') as $id => $bib) {
            $key = \App\Support\Bib::normalize($bib);
            if ($key !== null) {
                $map[$key] = (int) $id;
            }
        }

        return $map;
    }

    /** Cari peserta race-eligible berdasarkan input BIB (dinormalisasi). */
    public static function findByBib(mixed $input): ?self
    {
        $bib = \App\Support\Bib::normalize($input);
        if ($bib === null) {
            return null;
        }

        $exact = static::query()->raceEligible()->where('bib_number', $bib)->first();
        if ($exact) {
            return $exact;
        }

        $id = static::bibMap()[$bib] ?? null;

        return $id ? static::find($id) : null;
    }

    /** Normalisasi gender ke "M"/"F" untuk roster & ranking. */
    public function genderCode(): ?string
    {
        return match (true) {
            str_starts_with(mb_strtolower((string) $this->gender), 'l') => 'M',
            str_starts_with(mb_strtolower((string) $this->gender), 'p') => 'F',
            default => null,
        };
    }

    /** Nama untuk halaman hasil — akhiran slot spare "(Runners N)" disembunyikan bila ada nama di depannya. */
    public function resultName(): string
    {
        $name = (string) $this->full_name;

        return preg_replace('/^(.*\S)\s*\(Runners\s*\d+\)\s*$/i', '$1', $name) ?? $name;
    }

    /** Komunitas untuk halaman hasil — label slot spare / cadangan tidak ditampilkan. */
    public function resultClub(): ?string
    {
        $club = trim((string) $this->club);

        return $club === '' || preg_match('/spare|cadangan/i', $club) ? null : $club;
    }

    /** Biaya admin / platform aplikasi (Rupiah) — hanya berlaku untuk pembayaran QRIS. */
    public const ADMIN_FEE = 2500;

    /** Metode pembayaran. Pendaftaran via sistem selalu QRIS; sisanya hanya via admin. */
    public const PAY_QRIS = 'QRIS';

    public const PAY_METHODS = [
        'QRIS' => 'QRIS (online)',
        'Cash' => 'Tunai (Cash)',
        'Transfer Bank' => 'Transfer Bank',
        'Free' => 'Gratis / Undangan',
    ];

    /** Apakah metode pembayarannya QRIS? */
    public function isQris(): bool
    {
        return str_contains(mb_strtolower((string) $this->pay), 'qris');
    }

    /** Biaya layanan: hanya dikenakan untuk QRIS; metode lain = 0. */
    public function serviceFee(): int
    {
        return $this->isQris() ? self::ADMIN_FEE : 0;
    }

    /**
     * Data laporan pembayaran: pendaftar lunas, total uang masuk, dan rincian
     * per metode + per kategori. Dipakai halaman admin & versi cetak.
     */
    public static function paymentReport(): array
    {
        $paid = static::with('category')->where('payment_status', 'paid')->get();

        $byMethod = $paid
            ->groupBy(fn (self $r) => $r->pay ?: 'Lainnya')
            ->map(fn ($g, $method) => [
                'method' => $method,
                'count' => $g->count(),
                'total' => (int) $g->sum(fn (self $r) => $r->totalAmount()),
            ])
            ->sortByDesc('total')->values()->all();

        $byCategory = $paid
            ->groupBy(fn (self $r) => $r->category?->name ?: '—')
            ->map(fn ($g, $cat) => [
                'category' => $cat,
                'count' => $g->count(),
                'total' => (int) $g->sum(fn (self $r) => $r->totalAmount()),
            ])
            ->sortByDesc('total')->values()->all();

        return [
            'count' => $paid->count(),
            'total' => (int) $paid->sum(fn (self $r) => $r->totalAmount()),
            'pending' => static::where('payment_status', 'pending')->count(),
            'cancelled' => static::where('payment_status', 'cancelled')->count(),
            'by_method' => $byMethod,
            'by_category' => $byCategory,
        ];
    }

    public function discount(): BelongsTo
    {
        return $this->belongsTo(GtrDiscount::class, 'gtr_discount_id');
    }

    /**
     * Biaya pendaftaran NETO (setelah diskon, tanpa admin fee). Bila sudah lunas
     * (amount terkunci saat dibayar) pakai itu; kalau belum, harga kategori berlaku
     * SEKARANG dikurangi potongan voucher.
     */
    public function baseAmount(): int
    {
        // Hanya terkunci bila sudah lunas; percobaan bayar yang gagal/expired
        // tidak boleh menahan harga lama (mis. early bird).
        if ($this->amount && $this->payment_status === 'paid') {
            return (int) $this->amount;
        }

        $price = (int) ($this->category?->currentPrice() ?? 0);

        return max(0, $price - (int) $this->discount_amount);
    }

    /** Total tagihan = biaya pendaftaran + biaya layanan (0 bila non-QRIS). */
    public function totalAmount(): int
    {
        return $this->baseAmount() + $this->serviceFee();
    }

    /** Isi QR e-ticket = nomor registrasi (dipindai marshal via scanner). */
    public function qrData(): string
    {
        return (string) $this->nomor_registrasi;
    }

    /**
     * QR e-ticket sebagai data URI SVG, dibuat di server. Dulu memakai api.qrserver.com: gambar dari
     * domain luar itu tidak ikut di-cache service worker, jadi QR kosong saat sinyal di lokasi RPC /
     * race day hilang — dan nomor registrasi bocor ke pihak ketiga.
     */
    public function qrDataUri(): string
    {
        return (new \chillerlan\QRCode\QRCode(new \chillerlan\QRCode\QROptions([
            'outputType' => \chillerlan\QRCode\Output\QROutputInterface::MARKUP_SVG,
            'outputBase64' => true,
            'eccLevel' => \chillerlan\QRCode\Common\EccLevel::M,
            'addQuietzone' => true,
            'quietzoneSize' => 1,
        ])))->render($this->qrData());
    }

    /** QR e-ticket sebagai PNG mentah — untuk email (Gmail tidak menampilkan SVG / data URI, jadi di-embed inline). */
    public function qrPng(int $scale = 10): string
    {
        return (new \chillerlan\QRCode\QRCode(new \chillerlan\QRCode\QROptions([
            'outputType' => \chillerlan\QRCode\Output\QROutputInterface::GDIMAGE_PNG,
            'outputBase64' => false,
            'eccLevel' => \chillerlan\QRCode\Common\EccLevel::M,
            'scale' => $scale,
            'addQuietzone' => true,
            'quietzoneSize' => 1,
            'imageTransparent' => false,
        ])))->render($this->qrData());
    }

    /** Kirim email KONFIRMASI PENDAFTARAN (aman: tak menggagalkan proses bila error). */
    public function sendConfirmationEmail(): bool
    {
        return $this->sendMailSafe(new \App\Mail\RegistrationConfirmation($this->fresh('category')));
    }

    /** Kirim email KONFIRMASI PEMBAYARAN / e-ticket (dipanggil otomatis saat lunas). */
    public function sendPaymentConfirmation(): bool
    {
        return $this->sendMailSafe(new \App\Mail\PaymentConfirmation($this->fresh('category')));
    }

    /** Kirim email PENGINGAT PEMBAYARAN (untuk yang belum lunas); $deadline = tanggal tutup pendaftaran bila ingin ditonjolkan. */
    public function sendPaymentReminder(?\Carbon\CarbonInterface $deadline = null): bool
    {
        return $this->sendMailSafe(new \App\Mail\PaymentReminder($this->fresh('category'), $deadline));
    }

    /** Kirim email PEMBERITAHUAN PERUBAHAN UKURAN JERSEY. */
    public function sendJerseySizeChanged(?string $oldSize = null): bool
    {
        return $this->sendMailSafe(new \App\Mail\JerseySizeChanged($this->fresh('category'), $oldSize));
    }

    /** Kirim email PEMBERITAHUAN PERUBAHAN NAMA PESERTA. */
    public function sendNameChanged(?string $oldName = null): bool
    {
        return $this->sendMailSafe(new \App\Mail\NameChanged($this->fresh('category'), $oldName));
    }

    /** Email pengingat pengambilan race pack (H-7). */
    public function sendRacepackReminder(): bool
    {
        return $this->sendMailSafe(new \App\Mail\RacepackReminder($this->fresh('category')));
    }

    /** Email briefing race day (H-1): race plan, cuaca, gear, jam kumpul. */
    public function sendRaceBriefing(): bool
    {
        return $this->sendMailSafe(new \App\Mail\RaceBriefing($this->fresh('category')));
    }

    /** Email hasil lomba (setelah hasil dipublikasikan). */
    public function sendRaceResult(): bool
    {
        return $this->sendMailSafe(new \App\Mail\RaceResult($this->fresh(['category', 'result'])));
    }

        private function sendMailSafe(\Illuminate\Mail\Mailable $mailable): bool
    {
        if (! $this->email) {
            return false;
        }

        try {
            \Illuminate\Support\Facades\Mail::to($this->email)->send($mailable);

            return true;
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Gagal kirim email GTR: ' . $e->getMessage());

            return false;
        }
    }

    /** Simpan nomor HP peserta dalam format kanonik (62…). */
    public function setWhatsappAttribute($value): void
    {
        $this->attributes['whatsapp'] = $value ? Phone::normalize($value) : $value;
    }

    /** Simpan kontak darurat dalam format kanonik (62…). */
    public function setEmergencyContactAttribute($value): void
    {
        $this->attributes['emergency_contact'] = $value ? Phone::normalize($value) : $value;
    }

    public function runner(): BelongsTo
    {
        return $this->belongsTo(Runner::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(GtrCategory::class, 'gtr_category_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(GtrPayment::class, 'gtr_registration_id');
    }

    public function racepackCollector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'racepack_collected_by');
    }

    /** Petugas yang menerima drop bag (GTR Crew → Drop Bag). */
    public function dropbagReceiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dropbag_by');
    }

    /** Petugas yang menyerahkan kembali drop bag setelah finish. */
    public function dropbagReturner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dropbag_returned_by');
    }

    /** Foto race yang ditandai dengan BIB peserta ini. */
    public function photos()
    {
        return GtrPhoto::query()->where('is_published', true)->whereJsonContains('bibs', (string) $this->bib_number)->latest();
    }

        public function scanLogs(): HasMany
    {
        return $this->hasMany(GtrScanLog::class, 'gtr_registration_id');
    }

    public function result(): HasOne
    {
        return $this->hasOne(GtrResult::class, 'gtr_registration_id');
    }
}
