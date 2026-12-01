<?php

namespace App\Http\Controllers;

use App\Mail\RegistrationConfirmation;
use App\Models\GtrCategory;
use App\Models\GtrRegistration;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class RunnerDashboardController extends Controller
{
    protected function runner()
    {
        return Auth::guard('runner')->user();
    }

    public function index()
    {
        $runner = $this->runner();
        $categories = GtrCategory::where('is_active', true)->orderBy('sort_order')->get();
        $registeredIds = $runner->registrations()->pluck('gtr_category_id')->all();
        $setting = \App\Models\GtrSetting::first();

        $myRegs = $runner->registrations()->with(['category', 'result'])->oldest('id')->get();
        // Kartu Race Recap per registrasi lunas (setelah hasil diumumkan).
        $recaps = $myRegs->mapWithKeys(fn ($reg) => [$reg->id => \App\Support\RaceRecap::for($reg, $setting)])->filter();

        // Kartu Race Day: registrasi lunas pertama yang sedang punya mode (racepack / race).
        $dayReg = null;
        $dayCard = null;
        foreach ($myRegs->where('payment_status', 'paid') as $reg) {
            if ($card = \App\Support\RaceDayCard::for($reg, $setting)) {
                [$dayReg, $dayCard] = [$reg, $card];
                break;
            }
        }

        // Countdown ke jam start kategori peserta (lunas) — selain itu start paling awal.
        $startCat = $myRegs->firstWhere('payment_status', 'paid')?->category;

        return view('pages.runner.home', [
            'tab' => 'home',
            'runner' => $runner,
            'categories' => $categories,
            'registeredIds' => $registeredIds,
            'gtrSetting' => $setting,
            'dayReg' => $dayReg,
            'dayCard' => $dayCard,
            'myRegs' => $myRegs,
            'recaps' => $recaps,
            // kartu ajakan survei: registrasi lunas pertama yang belum mengisi
            'surveyReg' => $myRegs->first(fn ($r) => self::surveyOpen($r) && ! \App\Models\GtrFeedback::where('gtr_registration_id', $r->id)->exists()),
            'badges' => $recaps->isNotEmpty() ? collect(\App\Support\RunnerBadges::for($runner, $setting)['badges'])->where('earned', true)->values() : collect(),
            'closed' => \App\Models\GtrSetting::registrationClosed(),
            'raceStartMs' => GtrCategory::raceStartAt($startCat)->getTimestampMs(),
        ]);
    }

    /** Tab Race: Runner Information untuk registrasi utama (lunas lebih dulu). */
    public function race()
    {
        $runner = $this->runner();
        $regs = $runner->registrations()->with('category')->oldest('id')->get();
        $reg = $regs->firstWhere('payment_status', 'paid') ?? $regs->first();

        if (! $reg) {
            return view('pages.runner.race', [
                'tab' => 'race',
                'runner' => $runner,
                'closed' => \App\Models\GtrSetting::registrationClosed(),
            ]);
        }

        return $this->renderRace($reg, $regs);
    }

    public function raceDetail(GtrRegistration $registration)
    {
        $runner = $this->runner();
        abort_unless($registration->runner_id === $runner->id, 403);

        return $this->renderRace($registration->load('category'), $runner->registrations()->with('category')->oldest('id')->get());
    }

    private function renderRace(GtrRegistration $registration, \Illuminate\Support\Collection $all)
    {
        $target = $registration->target_finish_minutes ?: self::defaultTarget($registration->category);
        $plan = $target && $registration->category ? $registration->category->racePlan($target) : [];
        $setting = \App\Models\GtrSetting::first();

        return view('pages.runner.race-detail', [
            'tab' => 'race',
            'runner' => $this->runner(),
            'reg' => $registration,
            'allRegs' => $all,
            'plan' => $plan,
            'planTarget' => $target,
            'setting' => $setting,
            'dayCard' => \App\Support\RaceDayCard::for($registration, $setting),
        ]);
    }

    /** Tab Jadwal: rundown event gabungan semua kategori (sama dengan Event Timeline race guide). */
    public function schedule()
    {
        $runner = $this->runner();
        $data = \App\Support\GtrRaceGuide::eventTimeline();
        $myCatIds = $runner->registrations()->where('payment_status', 'paid')->pluck('gtr_category_id')->all();

        return view('pages.runner.schedule', [
            'tab' => 'schedule',
            'runner' => $runner,
            'timeline' => $data['timeline'],
            'cats' => $data['categories'],
            'myCatIds' => $myCatIds,
            'today' => now('Asia/Makassar')->translatedFormat('l, j F Y'),
        ]);
    }

    /** Simpan target finish peserta (race plan). */
    public function saveRacePlan(\Illuminate\Http\Request $request, GtrRegistration $registration)
    {
        abort_unless($registration->runner_id === $this->runner()->id, 403);

        $data = $request->validate([
            'target_finish_minutes' => ['required', 'integer', 'min:20', 'max:720'],
            'race_plan_mode' => ['nullable', 'in:pos,km'],
        ]);
        $registration->update($data);

        $t = $data['target_finish_minutes'];

        return back()->with('success', __('Race plan disimpan — target finish :time.', ['time' => intdiv($t, 60) . ':' . str_pad((string) ($t % 60), 2, '0', STR_PAD_LEFT)]));
    }

    /** Pace band (gambar/print) dari race plan peserta. */
    public function paceBand(\Illuminate\Http\Request $request, GtrRegistration $registration)
    {
        abort_unless($registration->runner_id === $this->runner()->id, 403);
        $registration->load('category');

        $cat = $registration->category;
        $target = $registration->target_finish_minutes ?: self::defaultTarget($cat);
        $plan = $target ? $cat->racePlan($target) : [];
        abort_if(empty($plan), 404);

        // mode mengikuti pilihan saat menyimpan race plan; bisa diganti lewat ?mode=
        $mode = in_array($request->query('mode'), ['pos', 'km'], true)
            ? $request->query('mode')
            : ($registration->race_plan_mode ?: 'pos');

        return view('pages.runner.pace-band', [
            'tab' => 'race',
            'reg' => $registration,
            'cat' => $cat,
            'target' => $target,
            'plan' => $plan,
            'splits' => $mode === 'km' ? $cat->racePlanSplits($target) : [],
            'mode' => $mode,
            'isDefault' => ! $registration->target_finish_minutes,
        ]);
    }

    /** Galeri foto race peserta (ditandai BIB oleh panitia). */
    public function photos(GtrRegistration $registration)
    {
        abort_unless($registration->runner_id === $this->runner()->id, 403);

        return view('pages.runner.photos', [
            'tab' => 'race',
            'reg' => $registration,
            'photos' => $registration->bib_number ? $registration->photos()->get() : collect(),
        ]);
    }

    /** Ajukan koreksi hasil: form + riwayat pengajuan beserta jawaban panitia. */
    public function correction(GtrRegistration $registration)
    {
        abort_unless($registration->runner_id === $this->runner()->id, 403);
        abort_unless($registration->payment_status === 'paid' && $registration->bib_number && \App\Models\GtrSetting::first()?->results_published, 404);

        return view('pages.runner.correction', [
            'tab' => 'race',
            'reg' => $registration->load(['category', 'result']),
            'requests' => \App\Models\GtrResultRequest::where('gtr_registration_id', $registration->id)->latest()->get(),
        ]);
    }

    public function storeCorrection(\Illuminate\Http\Request $request, GtrRegistration $registration)
    {
        abort_unless($registration->runner_id === $this->runner()->id, 403);
        abort_unless($registration->payment_status === 'paid' && $registration->bib_number && \App\Models\GtrSetting::first()?->results_published, 404);

        $data = $request->validate([
            'type' => ['required', 'in:' . implode(',', array_keys(\App\Models\GtrResultRequest::TYPES))],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
            'evidence_url' => ['nullable', 'url', 'max:255'],
            'attachment' => ['nullable', 'image', 'max:8192'],
        ], [
            'message.min' => __('Jelaskan sedikit lebih detail (minimal 10 karakter).'),
            'evidence_url.url' => __('Link bukti harus berupa URL lengkap, mis. https://strava.app.link/...'),
        ]);

        if (\App\Models\GtrResultRequest::where('gtr_registration_id', $registration->id)->where('status', 'pending')->count() >= 3) {
            return back()->withInput()->withErrors(['message' => __('Masih ada 3 pengajuan yang menunggu. Tunggu jawaban panitia dulu ya.')]);
        }

        \App\Models\GtrResultRequest::create([
            'gtr_registration_id' => $registration->id,
            'type' => $data['type'],
            'message' => $data['message'],
            'evidence_url' => $data['evidence_url'] ?? null,
            'attachment' => $request->file('attachment')?->store('gtr/corrections', 'public'),
        ]);

        return back()->with('success', __('Pengajuan terkirim. Panitia akan mengecek dan jawabannya muncul di halaman ini.'));
    }

    /** Survei pengalaman setelah race (sekali per registrasi; bisa diubah selama survei dibuka). */
    public function feedback(GtrRegistration $registration)
    {
        abort_unless($registration->runner_id === $this->runner()->id && self::surveyOpen($registration), 404);

        return view('pages.runner.feedback', [
            'tab' => 'home',
            'reg' => $registration->load('category'),
            'fb' => \App\Models\GtrFeedback::firstWhere('gtr_registration_id', $registration->id),
        ]);
    }

    public function storeFeedback(\Illuminate\Http\Request $request, GtrRegistration $registration)
    {
        abort_unless($registration->runner_id === $this->runner()->id && self::surveyOpen($registration), 404);

        $rules = ['nps' => ['nullable', 'integer', 'between:0,10'], 'again' => ['nullable', 'in:' . implode(',', array_keys(\App\Models\GtrFeedback::AGAIN))],
            'liked' => ['nullable', 'string', 'max:2000'], 'suggestion' => ['nullable', 'string', 'max:2000']];
        foreach (array_keys(\App\Models\GtrFeedback::ASPECTS) as $k) {
            $rules["ratings.$k"] = [$k === 'overall' ? 'required' : 'nullable', 'integer', 'between:1,5'];
        }
        $data = $request->validate($rules, ['ratings.overall.required' => __('Beri nilai pengalaman keseluruhan dulu ya.')]);

        \App\Models\GtrFeedback::updateOrCreate(['gtr_registration_id' => $registration->id], [
            'ratings' => array_map('intval', array_filter($data['ratings'] ?? [], fn ($v) => $v !== null && $v !== '')),
            'nps' => $data['nps'] ?? null,
            'again' => $data['again'] ?? null,
            'liked' => $data['liked'] ?? null,
            'suggestion' => $data['suggestion'] ?? null,
        ]);

        return redirect()->route('gtr.dashboard')->with('success', __('Terima kasih atas masukanmu! 🙏 Sampai jumpa di Gerung Trail Run berikutnya.'));
    }

    /** Survei dibuka untuk peserta lunas mulai hari race. */
    public static function surveyOpen(GtrRegistration $reg): bool
    {
        return $reg->payment_status === 'paid'
            && now('Asia/Makassar')->startOfDay()->gte(\Illuminate\Support\Carbon::parse(config('services.gtr.race_date'), 'Asia/Makassar')->startOfDay());
    }

    /** Menu Guide: kartu ringkas Race Guide + daftar dokumen peserta (viewer dibuka terpisah). */
    public function guide()
    {
        $s = \App\Models\GtrSetting::current();
        $slides = $this->guideSlides($s);

        return view('pages.runner.guide', [
            'tab' => 'guide',
            'published' => $slides->isNotEmpty(),
            'pageCount' => $slides->count(),
            'updatedAt' => $s->race_guide_published_at,
            'docs' => rescue(fn () => \App\Models\GtrDocument::published()->get(), collect(), false),
            'village' => \App\Support\RaceVillage::url(),
        ]);
    }

    /** Peta 3D race village (halaman statis di public/), ditampilkan dalam app lewat iframe. */
    public function guideVillage()
    {
        $url = \App\Support\RaceVillage::url();
        if (! $url) {
            return redirect()->route('gtr.account.guide');
        }

        return view('pages.runner.guide-village', ['tab' => 'guide', 'village' => $url, 'village2d' => \App\Support\RaceVillage::url2d()]);
    }

    /** Baca Race Guide di dalam app (viewer PDF, cadangan gambar slide). */
    public function guideView()
    {
        $s = \App\Models\GtrSetting::current();
        $slides = $this->guideSlides($s);
        if (! $s->raceGuidePublished() || $slides->isEmpty()) {
            return redirect()->route('gtr.account.guide');
        }

        $disk = \Illuminate\Support\Facades\Storage::disk('public');
        $pdf = GtrRaceGuideController::pdfPath($s);

        return view('pages.runner.guide-view', [
            'tab' => 'guide',
            'slides' => $slides->map(fn ($p) => $disk->url($p))->values(),
            'updatedAt' => $s->race_guide_published_at,
            // Path relatif agar PDF.js memuat dari origin yang sama (lihat GtrRaceGuideController::index).
            'pdfUrl' => $pdf ? parse_url($disk->url($pdf), PHP_URL_PATH) . '?v=' . $s->race_guide_published_at?->timestamp : null,
            'hasZip' => $s->race_guide_zip && $disk->exists($s->race_guide_zip),
        ]);
    }

    /** Slide race guide yang tayang & filenya masih ada. */
    private function guideSlides(\App\Models\GtrSetting $s): \Illuminate\Support\Collection
    {
        $disk = \Illuminate\Support\Facades\Storage::disk('public');

        return collect($s->raceGuidePublished() ? $s->race_guide_slides : [])->filter(fn ($p) => $disk->exists($p))->values();
    }

        /** Target bawaan bila peserta belum menyimpan: ~72% COT (sama dengan estimator). */
    public static function defaultTarget(?GtrCategory $cat): ?int
    {
        if (! $cat) {
            return null;
        }
        $cot = $cat->cutOffMinutes();
        if ($cot) {
            return (int) (round($cot * 0.72 / 5) * 5);
        }
        $effort = array_sum(array_column($cat->courseSegments()['segments'] ?? [], 'effort'));

        return $effort ? (int) (round($effort * 7.5 / 5) * 5) : null;
    }

        public function transaction()
    {
        $runner = $this->runner();
        $registrations = $runner->registrations()->with('category')->latest()->get();

        return view('pages.runner.transaction', [
            'tab' => 'profile',
            'runner' => $runner,
            'registrations' => $registrations,
        ]);
    }

    public function profile()
    {
        $runner = $this->runner();

        return view('pages.runner.profile', [
            'tab' => 'profile',
            'runner' => $runner,
            'trxCount' => $runner->registrations()->count(),
            'trxPending' => $runner->registrations()->where('payment_status', 'pending')->count(),
            'stats' => \App\Support\RunnerBadges::for($runner, \App\Models\GtrSetting::first()),
        ]);
    }

    /** Detail kategori di app: course map, pos, segmen & estimasi, rundown, gear, GPX. */
    public function category(GtrCategory $category)
    {
        abort_unless($category->is_active, 404);

        $runner = $this->runner();

        return view('pages.runner.category', [
            'tab' => 'home',
            'runner' => $runner,
            'cat' => $category,
            'registration' => $runner->registrations()->where('gtr_category_id', $category->id)->first(),
        ]);
    }

        public function registrationForm(GtrCategory $category)
    {
        $runner = $this->runner();

        $existing = $runner->registrations()->where('gtr_category_id', $category->id)->first();
        if ($existing) {
            return redirect()->route('gtr.account.race')->with('success', __('Kamu sudah terdaftar di kategori :distance.', ['distance' => $category->distance]));
        }

        if (\App\Models\GtrSetting::registrationClosed()) {
            return redirect()->route('gtr.dashboard')->with('success', __('Maaf, pendaftaran GTR 2026 sudah ditutup.'));
        }

        return view('pages.runner.register-race', [
            'tab' => 'home',
            'runner' => $runner,
            'category' => $category,
        ]);
    }

    public function storeRegistration(\Illuminate\Http\Request $request, GtrCategory $category)
    {
        $runner = $this->runner();

        if ($runner->registrations()->where('gtr_category_id', $category->id)->exists()) {
            return redirect()->route('gtr.account.race')->with('success', __('Kamu sudah terdaftar di kategori :distance.', ['distance' => $category->distance]));
        }

        if (\App\Models\GtrSetting::registrationClosed()) {
            return redirect()->route('gtr.dashboard')->with('success', __('Maaf, pendaftaran GTR 2026 sudah ditutup.'));
        }

        $validated = $request->validate([
            'size' => ['required', 'in:' . implode(',', GtrRegistration::SIZES)],
            'full_name' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'digits:16'],
            'email' => ['required', 'email', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'birth_date' => ['required', 'date'],
            'gender' => ['required', 'in:' . implode(',', GtrRegistration::GENDERS)],
            'address' => ['required', 'string', 'max:255'],
            'club' => ['nullable', 'string', 'max:255'],
            'blood_type' => ['required', 'in:' . implode(',', GtrRegistration::BLOOD_TYPES)],
            'emergency_name' => ['required', 'string', 'max:255'],
            'emergency_contact' => ['required', 'string', 'max:30', function ($attribute, $value, $fail) use ($request) {
                if (\App\Support\Phone::normalize($value) === \App\Support\Phone::normalize($request->input('whatsapp'))) {
                    $fail('Kontak darurat tidak boleh sama dengan nomor WhatsApp kamu.');
                }
            }],
            'pay' => ['required', 'string', 'max:50'],
            'discount_code' => ['nullable', 'string', 'max:50'],
            'agree_terms' => ['accepted'],
        ], [
            'nik.digits' => __('NIK harus 16 digit angka.'),
            'agree_terms.accepted' => __('Kamu harus menyetujui syarat & ketentuan.'),
        ]);

        // Validasi kode voucher (bila diisi) sebelum membuat pendaftaran.
        $discount = null;
        if (! empty($request->input('discount_code'))) {
            $discount = \App\Models\GtrDiscount::findUsable($request->input('discount_code'));
            if (! $discount) {
                return back()->withInput()->withErrors([
                    'discount_code' => __('Kode voucher tidak valid, tidak aktif, atau kuotanya sudah habis.'),
                ]);
            }
        }

        unset($validated['discount_code']);

        $registration = GtrRegistration::create(array_merge($validated, [
            'runner_id' => $runner->id,
            'gtr_category_id' => $category->id,
            'club' => $validated['club'] ?? '-',
            'payment_status' => 'pending',
            'agree_terms' => true,
            'registered_at' => now(),
        ]));

        $registration->update([
            'nomor_registrasi' => 'GTR2026' . str_pad($registration->id, 5, '0', STR_PAD_LEFT),
        ]);

        // Terapkan voucher: kunci baris diskon, cek ulang kuota, catat potongan &
        // pemakai, lalu tambah used_count (atomik) — supaya kuota akurat & tertrack.
        if ($discount) {
            \Illuminate\Support\Facades\DB::transaction(function () use ($discount, $registration, $category) {
                $locked = \App\Models\GtrDiscount::whereKey($discount->id)->lockForUpdate()->first();
                if (! $locked || ! $locked->isUsable()) {
                    return; // keburu habis oleh orang lain → lanjut tanpa diskon
                }

                $potongan = $locked->amountFor((int) ($category->currentPrice() ?? 0));

                $registration->forceFill([
                    'gtr_discount_id' => $locked->id,
                    'discount_code' => $locked->code,
                    'discount_amount' => $potongan,
                    'discount_consumed' => true, // sedang memakai slot kuota
                ])->save();

                $locked->increment('used_count');
            });
        }

        // Kirim email konfirmasi pendaftaran (jangan gagalkan pendaftaran bila email error).
        try {
            Mail::to($registration->email)->send(new RegistrationConfirmation($registration->fresh('category')));
        } catch (\Throwable $e) {
            Log::warning('Gagal kirim email konfirmasi pendaftaran: ' . $e->getMessage());
        }

        return redirect()->route('gtr.account.transaction')->with('success', __('Pendaftaran :distance berhasil! No. registrasi: :no. Cek email kamu untuk konfirmasi, lalu lanjutkan pembayaran.', ['distance' => $category->distance, 'no' => $registration->nomor_registrasi]));
    }
}
