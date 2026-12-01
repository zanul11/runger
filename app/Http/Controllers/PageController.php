<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\GalleryItem;
use App\Models\Volunteer;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $featuredGallery = GalleryItem::orderBy('is_featured', 'desc')
            ->orderBy('sort_order')
            ->take(8)
            ->get();

        return view('pages.home', compact('featuredGallery'));
    }

    public function agenda()
    {
        // Bucket ordering: upcoming (0) → coming_soon (1) → completed (2)
        $today = now('Asia/Makassar')->toDateString();
        $events = Event::where('is_published', true)
            ->orderByRaw("
                CASE
                  WHEN is_coming_soon = 1 THEN 1
                  WHEN date >= ? THEN 0
                  ELSE 2
                END ASC
            ", [$today])
            ->orderBy('date')
            ->get();

        $upcomingCount = $events->where('status', 'upcoming')->count();
        $soonCount = $events->where('status', 'coming_soon')->count();

        return view('pages.agenda', compact('events', 'upcomingCount', 'soonCount'));
    }

    public function gallery()
    {
        $items = GalleryItem::orderBy('sort_order')->get();
        return view('pages.gallery', compact('items'));
    }

    public function gtr()
    {
        $gtrCategories = \App\Models\GtrCategory::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $gtrSetting = \App\Models\GtrSetting::first();

        $gtrScenics = \App\Models\GtrScenic::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $gtrOverview = \App\Models\GtrOverview::first();

        $gtrSponsors = \App\Models\GtrSponsor::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('pages.gtr', compact('gtrCategories', 'gtrSetting', 'gtrScenics', 'gtrOverview', 'gtrSponsors'));
    }

    /** Render HTML email (pendaftaran/pembayaran) untuk pratinjau di admin. */
    public function gtrEmailPreview(\Illuminate\Http\Request $request)
    {
        $type = in_array($request->query('type'), ['registration', 'reminder', 'payment', 'racepack', 'briefing'], true)
            ? $request->query('type')
            : 'payment';

        $reg = $request->filled('registration')
            ? \App\Models\GtrRegistration::with('category')->find($request->query('registration'))
            : null;

        // Tanpa data → contoh dummy agar format tetap bisa dilihat.
        if (! $reg) {
            $reg = new \App\Models\GtrRegistration([
                'nomor_registrasi' => 'GTR202600001',
                'full_name' => 'Budi Santoso (Contoh)',
                'email' => 'peserta@example.com',
                'bib_number' => '7001',
                'pay' => 'QRIS',
                'payment_status' => 'paid',
                'amount' => 150000,
                'discount_code' => 'RUNGER25',
                'discount_amount' => 25000,
            ]);
            $reg->paid_at = now();
            $reg->setRelation('category', \App\Models\GtrCategory::first()
                ?? new \App\Models\GtrCategory(['name' => 'Keteri Trail Run', 'distance' => '7 KM', 'price_normal' => 175000]));
        }

        $mailable = match ($type) {
            'registration' => new \App\Mail\RegistrationConfirmation($reg),
            'reminder' => new \App\Mail\PaymentReminder($reg),
            'racepack' => new \App\Mail\RacepackReminder($reg),
            'briefing' => new \App\Mail\RaceBriefing($reg),
            default => new \App\Mail\PaymentConfirmation($reg),
        };

        return response($mailable->render());
    }

    /** Laporan pembayaran GTR versi cetak. */
    public function gtrPaymentReport()
    {
        return view('gtr.payment-report', [
            'setting' => \App\Models\GtrSetting::first(),
            'report' => \App\Models\GtrRegistration::paymentReport(),
        ]);
    }

    /** Formulir pendaftaran kosong untuk dicetak (pendaftaran offline). */
    public function gtrRegistrationForm()
    {
        $setting = \App\Models\GtrSetting::first();
        $categories = \App\Models\GtrCategory::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('gtr.registration-form', compact('setting', 'categories'));
    }

    public function gtrEntryList()
    {
        $categories = \App\Models\GtrCategory::where('is_active', true)
            ->orderBy('sort_order')
            ->with(['registrations' => fn ($q) => $q
                // Slot cadangan panitia ("Runners 1", ...) & slot sponsor ("Bank NTB Syariah 1", ...) tidak ditampilkan.
                ->whereRaw("COALESCE(full_name, '') NOT REGEXP '^(Runners|Bank NTB Syariah) [0-9]+$'")
                // Hanya peserta yang sudah lunas.
                ->where('payment_status', 'paid')
                // Urut: nomor BIB (numerik, 4 digit >999) → nama.
                ->orderByRaw('bib_number IS NULL')      // yang punya BIB dulu
                ->orderByRaw('LENGTH(bib_number)')       // 3 digit sebelum 4 digit
                ->orderBy('bib_number')
                ->orderByRaw('LOWER(full_name)')])
            ->get();

        return view('pages.gtr-entry-list', ['active' => 'entry', 'categories' => $categories]);
    }

    /** Cache data hasil publik (detik). Halaman juga auto-refresh di browser dengan interval yang sama. */
    public const RESULTS_CACHE_SECONDS = 30;

    public function gtrResults()
    {
        $published = (bool) \App\Models\GtrSetting::first()?->results_published;

        // Array polos (bukan model) supaya ringan di cache. Peringkat resmi = gun time.
        $categories = $published
            ? \Illuminate\Support\Facades\Cache::remember('gtr:results:public', self::RESULTS_CACHE_SECONDS, fn () => self::publicResults())
            : [];

        return response()
            ->view('pages.gtr-results', ['active' => 'results', 'published' => $published, 'categories' => $categories])
            ->header('Cache-Control', 'public, max-age='.self::RESULTS_CACHE_SECONDS);
    }

    /** @return list<array{id:int,name:string,distance:?string,rows:list<array>}> */
    public static function publicResults(): array
    {
        return \App\Models\GtrCategory::where('is_active', true)->orderBy('sort_order')->get()
            ->map(function ($cat) {
                $rows = \App\Models\GtrResult::with('registration')
                    ->whereHas('registration', fn ($q) => $q->where('gtr_category_id', $cat->id)->where('payment_status', 'paid'))
                    ->whereIn('status', ['finisher', 'dnf', 'dq'])
                    ->get()
                    ->sortBy(fn ($r) => [$r->status === 'finisher' ? 0 : ($r->status === 'dq' ? 1 : 2), $r->rank_overall ?? PHP_INT_MAX, $r->registration->full_name])
                    ->map(fn ($r) => [
                        'bib' => $r->registration->bib_number,
                        'name' => $r->registration->resultName(),
                        'club' => $r->registration->resultClub(),
                        'gender' => $r->registration->genderCode(),
                        'status' => $r->status,
                        'rank' => $r->rank_overall,
                        'rank_gender' => $r->rank_gender,
                        'gun' => \App\Models\GtrResult::formatMs($r->gun_time_ms, false),
                        'net' => \App\Models\GtrResult::formatMs($r->net_time_ms, false),
                    ])
                    ->values()->all();

                return ['id' => $cat->id, 'name' => $cat->name, 'distance' => $cat->distance ?: $cat->name, 'rows' => $rows];
            })
            ->filter(fn ($c) => count($c['rows']))
            ->values()->all();
    }

    /** Hasil personal: waktu, ranking, split per pos, perbandingan race plan, e-sertifikat & kartu story. */
    /** Official Photos: galeri foto race (dari Google Drive) + cari berdasarkan BIB. */
    public function gtrPhotos(\Illuminate\Http\Request $request)
    {
        $bib = preg_replace('/\D+/', '', (string) $request->query('bib'));
        $photos = \App\Models\GtrPhoto::query()->where('is_published', true)
            ->when($bib !== '', fn ($q) => $q->whereJsonContains('bibs', $bib))
            ->orderBy('name')->orderBy('id')
            ->paginate(48)->withQueryString()->fragment('pg-info');
        $runner = $bib !== ''
            ? \App\Models\GtrRegistration::where('payment_status', 'paid')->where('bib_number', $bib)->first()
            : null;

        return view('pages.gtr-photos', [
            'active' => 'photos',
            'photos' => $photos,
            'bib' => $bib,
            'runner' => $runner,
            'total' => \App\Models\GtrPhoto::where('is_published', true)->count(),
            // BIB peserta yang sedang login di Runger App → isi otomatis "This is me"
            'myBib' => \Illuminate\Support\Facades\Auth::guard('runner')->user()?->registrations()
                ->where('payment_status', 'paid')->whereNotNull('bib_number')->value('bib_number'),
        ]);
    }

    /**
     * Cari foto race dari selfie: embedding wajah dicocokkan ke indeks (scripts/gtr_faces.py).
     * Selfie hanya disimpan sementara selama pencarian lalu dihapus.
     */
    public function gtrPhotoFace(\Illuminate\Http\Request $request)
    {
        $request->validate(['selfie' => ['required', 'image', 'max:8192']]);

        $index = storage_path('app/gtr-faces/index.npz');
        if (! is_file($index)) {
            return response()->json(['message' => 'Face search is being prepared. Please try again later.'], 503);
        }

        $tmp = $request->file('selfie')->store('gtr-faces/tmp', 'local');
        $path = \Illuminate\Support\Facades\Storage::disk('local')->path($tmp);
        try {
            $run = \Illuminate\Support\Facades\Process::timeout(45)->env(['OMP_NUM_THREADS' => '1'])
                ->run(['/usr/bin/python3', base_path('scripts/gtr_faces.py'), 'search', $index, $path]);
        } finally {
            @unlink($path);
        }

        $out = json_decode(trim(collect(explode("\n", trim($run->output())))->last() ?? ''), true);
        if (! is_array($out)) {
            report(new \RuntimeException('gtr_faces search failed: ' . $run->errorOutput()));

            return response()->json(['message' => 'Something went wrong. Please try again.'], 500);
        }
        if (! $out['ok']) {
            return response()->json(['message' => ($out['error'] ?? '') === 'noface'
                ? 'No face found in your photo. Use a clear selfie facing the camera, without sunglasses.'
                : 'Could not read that image. Try another photo.'], 422);
        }

        $rank = array_flip(array_column($out['photos'], 'id'));
        $photos = \App\Models\GtrPhoto::where('is_published', true)->whereIn('drive_id', array_keys($rank))->get()
            ->sortBy(fn ($p) => $rank[$p->drive_id])->values();

        return response()->json([
            'items' => $photos->map(fn ($p) => ['id' => $p->id, 'thumb' => $p->thumb_url, 'url' => $p->url, 'dl' => $p->download_url]),
        ]);
    }

    public function gtrResult(string $bib)
    {
        abort_unless(\App\Models\GtrSetting::first()?->results_published, 404);

        $reg = \App\Models\GtrRegistration::with(['category', 'result'])
            ->where('payment_status', 'paid')->where('bib_number', $bib)->firstOrFail();
        $result = $reg->result;
        abort_unless($result && in_array($result->status, ['finisher', 'dnf', 'dq'], true), 404);

        // Peringkat resmi dihitung ResultCalculator (gun time) — tinggal dibaca.
        $finishers = \App\Models\GtrResult::where('status', 'finisher')->whereNotNull('rank_overall')
            ->whereHas('registration', fn ($q) => $q->where('gtr_category_id', $reg->gtr_category_id));
        $genderRank = $result->status === 'finisher' ? $result->rank_gender : null;
        $genderTotal = $genderRank
            ? (clone $finishers)->whereNotNull('rank_gender')->whereHas('registration', fn ($q) => $q->where('gender', $reg->gender))->count()
            : 0;

        return view('pages.gtr-result', [
            'active' => 'results',
            'reg' => $reg,
            'cat' => $reg->category,
            'result' => $result,
            'catTotal' => (clone $finishers)->count(),
            'genderRank' => $genderRank,
            'genderTotal' => $genderTotal,
            'track' => app(\App\Services\LiveTracker::class)->build($reg),
        ]);
    }

    /** Head-to-head dua pelari: waktu, peringkat, dan selisih di tiap pos yang sama. */
    public function gtrResultCompare(string $bib, string $other)
    {
        abort_unless(\App\Models\GtrSetting::first()?->results_published, 404);

        $find = function (string $b) {
            $reg = \App\Models\GtrRegistration::with(['category', 'result'])
                ->where('payment_status', 'paid')->where('bib_number', $b)->first();

            return $reg && $reg->result && in_array($reg->result->status, ['finisher', 'dnf', 'dq'], true) ? $reg : null;
        };
        $a = $find($bib);
        abort_unless($a, 404);
        $b = $find($other);
        if (! $b || $b->id === $a->id) {
            return redirect()->route('gtr.result', $bib)->with('compare_error', "BIB {$other} not found in the results.")->withFragment('h2h');
        }

        // pos yang sama-sama dilewati (hanya bila satu kategori)
        $rows = [];
        if ($a->gtr_category_id === $b->gtr_category_id) {
            $sb = \App\Support\RaceAnalysis::splits($b);
            foreach (\App\Support\RaceAnalysis::splits($a) as $key => $p) {
                if (isset($sb[$key])) {
                    $rows[] = $p + ['el_b' => $sb[$key]['el'], 'gap' => $p['el'] - $sb[$key]['el']];
                }
            }
        }

        return view('pages.gtr-result-compare', ['active' => 'results', 'a' => $a, 'b' => $b, 'rows' => $rows]);
    }

    public function gtrRules()
    {
        $rules = \App\Models\GtrRule::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('pages.gtr-rules', ['active' => 'rules', 'rules' => $rules]);
    }

    /** Peta 3D race village (Race Info → Race Village). */
    public function gtrRaceVillage()
    {
        $url = \App\Support\RaceVillage::url();
        abort_unless($url, 404);

        return view('pages.gtr-race-village', ['active' => 'guide', 'village' => $url, 'village2d' => \App\Support\RaceVillage::url2d()]);
    }

    public function gtrCategory(string $slug)
    {
        $cat = \App\Models\GtrCategory::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('pages.gtr-category', [
            'active' => 'category',
            'cat' => $cat,
        ]);
    }

    /** Preview course map (sama dengan halaman detail kategori) + export gambar — admin only. */
    public function gtrCoursePreview(\App\Models\GtrCategory $category)
    {
        $ep = $category->elevation_profile ?? [];

        return view('admin.gtr-course-preview', [
            'cat' => $category,
            'categories' => \App\Models\GtrCategory::orderBy('sort_order')->get(['id', 'name', 'distance']),
            'export' => [
                'route' => $category->route_points ?? [],
                'ep' => $ep,
                'points' => $category->coursePoints()->values(),
                'pois' => $category->coursePois()->values(),
                'color' => $category->color ?: '#E53935',
                'distance' => $category->distance,
                'name' => $category->name,
                'tag' => $category->tag,
                'gain' => $category->elevation_gain,
                'start' => $category->start_time,
                'cot' => $category->cut_off_time,
                'slug' => $category->slug,
                'url' => route('gtr.category', $category->slug),
            ],
        ]);
    }

        /** Unduh GPX kategori — hanya bila diizinkan admin. */
    public function gtrCategoryGpx(string $slug)
    {
        $cat = \App\Models\GtrCategory::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        abort_unless($cat->canDownloadGpx(), 404);

        $filename = 'GTR2026-' . strtoupper(preg_replace('/[^A-Za-z0-9]+/', '', $cat->distance ?: $cat->slug)) . '.gpx';

        return \Illuminate\Support\Facades\Storage::disk('public')
            ->download($cat->gpx_file, $filename, ['Content-Type' => 'application/gpx+xml']);
    }

    /** Live tracking: cari peserta (BIB / nama). */
    public function gtrTrackSearch(\Illuminate\Http\Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $results = collect();

        if ($q !== '') {
            $exact = \App\Models\GtrRegistration::where('payment_status', 'paid')->where('bib_number', $q)->first();
            if ($exact) {
                return redirect()->route('gtr.track', $exact->bib_number);
            }
            if (mb_strlen($q) >= 3) {
                $results = \App\Models\GtrRegistration::with('category')
                    ->where('payment_status', 'paid')
                    ->whereNotNull('bib_number')
                    ->where('full_name', 'like', '%' . $q . '%')
                    ->orderBy('full_name')
                    ->limit(20)
                    ->get();
            }
        }

        return view('pages.gtr-track-search', ['active' => 'track', 'q' => $q, 'results' => $results]);
    }

    /** Live tracking satu peserta. */
    public function gtrTrack(string $bib)
    {
        $reg = $this->trackedRegistration($bib);

        return view('pages.gtr-track', [
            'active' => 'track',
            'reg' => $reg,
            'cat' => $reg->category,
            'data' => app(\App\Services\LiveTracker::class)->build($reg),
        ]);
    }

    /** Data live tracking (JSON) untuk refresh otomatis. */
    public function gtrTrackData(string $bib)
    {
        return response()->json(app(\App\Services\LiveTracker::class)->build($this->trackedRegistration($bib)))
            ->header('Cache-Control', 'no-store');
    }

    private function trackedRegistration(string $bib): \App\Models\GtrRegistration
    {
        return \App\Models\GtrRegistration::with('category')
            ->where('payment_status', 'paid')
            ->where('bib_number', $bib)
            ->firstOrFail();
    }

        public function volunteer()
    {
        return view('pages.volunteer');
    }

    public function volunteerStore(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:1000'],
            'interests' => ['required', 'array', 'min:1', 'max:2'],
            'interests.*' => ['in:' . implode(',', array_keys(Volunteer::INTERESTS))],
            'reason' => ['required', 'string', 'max:2000'],
            'experience' => ['nullable', 'string', 'max:2000'],
            'skills' => ['nullable', 'string', 'max:1000'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'phone.required' => 'No. HP wajib diisi.',
            'address.required' => 'Alamat wajib diisi.',
            'interests.required' => 'Pilih minimal 1 minat kepanitiaan.',
            'interests.max' => 'Maksimal pilih 2 minat kepanitiaan.',
            'reason.required' => 'Alasan wajib diisi.',
        ]);

        Volunteer::create($validated);

        return redirect()->route('volunteer')->with('success', 'Terima kasih! Pendaftaran volunteer GTR kamu sudah kami terima. 🙌');
    }

    public function eventDetail(string $slug)
    {
        $event = Event::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();
        $sponsors = $event->sponsors;
        $route = $event->routes()->where('is_active', true)->orderBy('sort_order')->first();
        return view('pages.event-detail', compact('event', 'sponsors', 'route'));
    }
}
