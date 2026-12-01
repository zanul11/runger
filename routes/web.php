<?php

use App\Http\Controllers\CrewMapController;
use App\Http\Controllers\GtrBibCheckController;
use App\Http\Controllers\GtrBibController;
use App\Http\Controllers\GtrPhotoController;
use App\Http\Controllers\GtrDocumentController;
use App\Http\Controllers\GtrPrepPublicController;
use App\Http\Controllers\GtrRaceGuideController;
use App\Http\Controllers\GtrResultCheckController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RoadToGtrController;
use App\Http\Controllers\RosterPublicController;
use App\Http\Controllers\RunnerAuthController;
use App\Http\Controllers\RunnerDashboardController;
use App\Http\Controllers\RunnerPasswordController;
use Illuminate\Support\Facades\Route;

// ===== GTR Crew — aplikasi panitia (PWA Vue + Dexie, kode di resources/js/scanner) =====
// URL kanonik /crew/app: .htaccess membuang slash di akhir (/crew/ → /crew), padahal
// scope service worker harus /crew/.
Route::get('/crew/sw.js', function () {
    $path = public_path('build/scanner-sw.js');
    abort_unless(is_file($path), 404);

    return response()->file($path, [
        'Content-Type' => 'application/javascript; charset=utf-8',
        'Cache-Control' => 'no-cache, no-store, must-revalidate',
        'Service-Worker-Allowed' => '/crew/',
    ]);
})->name('crew.sw');
// Manifest PWA di dalam scope (juga di-precache SW dengan path relatif ini).
Route::get('/crew/app.webmanifest', function () {
    $path = public_path('build/scanner.webmanifest');
    abort_unless(is_file($path), 404);

    return response()->file($path, ['Content-Type' => 'application/manifest+json', 'Cache-Control' => 'no-cache']);
})->name('crew.manifest');
Route::redirect('/crew', '/crew/app');
// Checklist persiapan panitia — halaman publik baca-saja tanpa login (noindex); ubah hanya dari
// aplikasi dengan akun panitia. HARUS sebelum catch-all di bawah, dan dikecualikan dari
// navigateFallback service worker (vite.config.js) supaya tidak tertangkap sebagai app shell.
Route::get('/crew/persiapan', [GtrPrepPublicController::class, 'index'])->name('crew.prep');
// Roster panitia hari H — publik baca-saja (rapat / proyektor), no. HP disamarkan. Sama seperti
// /crew/persiapan: sebelum catch-all & dikecualikan dari navigateFallback service worker.
Route::get('/crew/roster', [RosterPublicController::class, 'index'])->name('crew.roster');
Route::get('/crew/roster/data', [RosterPublicController::class, 'data'])->middleware('throttle:60,1')->name('crew.roster.data');
// Peta sign arah & marshal (baca-saja, tanpa login). Sebelum catch-all & dikecualikan dari navigateFallback SW.
Route::get('/crew/peta', [CrewMapController::class, 'index'])->name('crew.map');
Route::view('/crew/{any}', 'scanner.app')->where('any', '.*')->name('crew');

// URL lama /scanner (sebelum 15 Nov 2026). HP yang sudah memasang aplikasi lama masih punya
// service worker di scope /scanner/: sw.js di sini menggantinya dengan SW "pindah" yang
// menghapus cache lama, melepas dirinya, lalu membuka /crew/app. Data di HP (IndexedDB) per
// domain, jadi antrean scan & login ikut pindah.
Route::get('/scanner/sw.js', fn () => response(<<<'JS'
    self.addEventListener('install', () => self.skipWaiting());
    self.addEventListener('activate', (event) => {
        event.waitUntil((async () => {
            for (const key of await caches.keys()) {
                if (key.includes('/scanner/')) await caches.delete(key);
            }
            await self.registration.unregister();
            for (const client of await self.clients.matchAll({ type: 'window' })) {
                client.navigate('/crew/app');
            }
        })());
    });
    JS, 200, [
    'Content-Type' => 'application/javascript; charset=utf-8',
    'Cache-Control' => 'no-cache, no-store, must-revalidate',
    'Service-Worker-Allowed' => '/scanner/',
]))->name('scanner.legacy-sw');
Route::redirect('/scanner', '/crew/app', 301);
Route::redirect('/scanner/{any}', '/crew/app', 301)->where('any', '.*');

// Formulir pendaftaran offline (blank, untuk dicetak) — admin only.
Route::get('/gtr/formulir-pendaftaran', [PageController::class, 'gtrRegistrationForm'])
    ->middleware('auth')
    ->name('gtr.registration-form');

// Laporan pembayaran versi cetak — admin only.
Route::get('/gtr/laporan-pembayaran', [PageController::class, 'gtrPaymentReport'])
    ->middleware('auth')
    ->name('gtr.payment-report');

// Pratinjau format email (pendaftaran / pembayaran) — admin only.
Route::get('/gtr/email-preview', [PageController::class, 'gtrEmailPreview'])
    ->middleware('auth')
    ->name('gtr.email-preview');

// Preview course map kategori GTR + export gambar resolusi tinggi — admin only.
Route::get('/gtr/course-preview/{category}', [PageController::class, 'gtrCoursePreview'])
    ->middleware('auth')
    ->name('gtr.course-preview');

// Generator Race Guide (slide carousel 1080×1350) dari konten admin + export & publikasi — admin only.
Route::middleware('auth')->prefix('gtr/race-guide')->name('gtr.race-guide')->group(function () {
    Route::get('/', [GtrRaceGuideController::class, 'generator']);
    Route::post('/upload', [GtrRaceGuideController::class, 'upload'])->name('.upload');
    Route::post('/publish', [GtrRaceGuideController::class, 'publish'])->name('.publish');
    Route::post('/unpublish', [GtrRaceGuideController::class, 'unpublish'])->name('.unpublish');
});

// Pratinjau PDF dokumen peserta GTR (Waiver, PAR-Q, Surat Kuasa) — admin only.
Route::middleware('auth')->get('/gtr/documents/{document}/preview/{lang}', [GtrDocumentController::class, 'preview'])
    ->whereIn('lang', ['id', 'en'])->name('gtr.docs.preview');

// Cetak BIB peserta (PDF A5 landscape) — admin only.
Route::middleware('auth')->get('/gtr/bib/pdf', [GtrBibController::class, 'pdf'])->name('gtr.bib.pdf');

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/agenda', [PageController::class, 'agenda'])->name('agenda');
Route::get('/agenda/{slug}', [PageController::class, 'eventDetail'])->name('event.detail');
Route::get('/galeri', [PageController::class, 'gallery'])->name('gallery');
Route::get('/gerung-trail-run', [PageController::class, 'gtr'])->name('gtr');
Route::get('/gerung-trail-run/entry-list', [PageController::class, 'gtrEntryList'])->name('gtr.entry');
Route::get('/gerung-trail-run/results', [PageController::class, 'gtrResults'])->name('gtr.results');
Route::redirect('/results', '/gerung-trail-run/results');
Route::get('/gerung-trail-run/results/{bib}', [PageController::class, 'gtrResult'])->name('gtr.result');
Route::get('/gerung-trail-run/results/{bib}/vs/{other}', [PageController::class, 'gtrResultCompare'])->name('gtr.result.compare');
Route::get('/gerung-trail-run/photos', [PageController::class, 'gtrPhotos'])->name('gtr.photos');
Route::post('/gerung-trail-run/photos/face', [PageController::class, 'gtrPhotoFace'])->middleware('throttle:6,1')->name('gtr.photos.face');
Route::post('/gerung-trail-run/photos/report', [GtrPhotoController::class, 'report'])->middleware('throttle:20,1')->name('gtr.photos.report');
Route::get('/gerung-trail-run/photos/bib/{bib}/download', [GtrPhotoController::class, 'zip'])->middleware('throttle:4,1')->where('bib', '[0-9]+')->name('gtr.photos.zip');
Route::redirect('/photos', '/gerung-trail-run/photos');
Route::get('/gerung-trail-run/rules', [PageController::class, 'gtrRules'])->name('gtr.rules');
Route::get('/gerung-trail-run/race-guide', [GtrRaceGuideController::class, 'index'])->name('gtr.guide');
Route::get('/gerung-trail-run/race-village', [PageController::class, 'gtrRaceVillage'])->name('gtr.village');
Route::get('/gerung-trail-run/race-guide/download', [GtrRaceGuideController::class, 'download'])->name('gtr.guide.zip');
Route::get('/gerung-trail-run/race-guide/pdf', [GtrRaceGuideController::class, 'downloadPdf'])->name('gtr.guide.pdf');
Route::get('/gerung-trail-run/dokumen/{slug}/{lang}', [GtrDocumentController::class, 'download'])
    ->whereIn('lang', ['id', 'en'])->name('gtr.doc');
Route::get('/gerung-trail-run/category/{slug}', [PageController::class, 'gtrCategory'])->name('gtr.category');
Route::get('/gerung-trail-run/category/{slug}/gpx', [PageController::class, 'gtrCategoryGpx'])->name('gtr.category.gpx');
// Kiosk Cek BIB (publik): layar + mesin QR scanner yang membaca QR di BIB.
Route::get('/gerung-trail-run/cek-bib', [GtrBibCheckController::class, 'index'])->name('gtr.bib-check');
Route::get('/gerung-trail-run/cek-bib/data', [GtrBibCheckController::class, 'data'])->middleware('throttle:30,1')->name('gtr.bib-check.data');
Route::get('/gerung-trail-run/cek-bib/sw.js', [GtrBibCheckController::class, 'sw'])->name('gtr.bib-check.sw');
// Checklist persiapan panitia: dulu di sini, sekarang /crew/persiapan.
Route::redirect('/gerung-trail-run/persiapan', '/crew/persiapan', 301);
// Road to GTR fun trail — form pendaftaran publik.
Route::get('/gerung-trail-run/road-to-gtr', [RoadToGtrController::class, 'index'])->name('gtr.road');
Route::post('/gerung-trail-run/road-to-gtr', [RoadToGtrController::class, 'store'])->middleware('throttle:10,1')->name('gtr.road.store');
// Kiosk Cek Hasil (publik): sama dengan Cek BIB + hasil lomba (waktu, pace, peringkat).
Route::get('/gerung-trail-run/cek-hasil', [GtrResultCheckController::class, 'index'])->name('gtr.result-check');
Route::get('/gerung-trail-run/cek-hasil/data', [GtrResultCheckController::class, 'data'])->middleware('throttle:30,1')->name('gtr.result-check.data');
Route::get('/gerung-trail-run/cek-hasil/sw.js', [GtrResultCheckController::class, 'sw'])->name('gtr.result-check.sw');
Route::get('/gerung-trail-run/lacak', [PageController::class, 'gtrTrackSearch'])->name('gtr.track.search');
Route::get('/gerung-trail-run/lacak/{bib}', [PageController::class, 'gtrTrack'])->name('gtr.track');
Route::get('/gerung-trail-run/lacak/{bib}/data', [PageController::class, 'gtrTrackData'])->middleware('throttle:60,1')->name('gtr.track.data');

// Runger participant portal app (runner account system)
Route::middleware(['guest:runner', 'runner.locale'])->group(function () {
    Route::get('/runger-app/masuk', [RunnerAuthController::class, 'showLogin'])->name('gtr.login');
    Route::post('/runger-app/masuk', [RunnerAuthController::class, 'login'])->name('gtr.login.store');
    Route::get('/runger-app/daftar', [RunnerAuthController::class, 'showRegister'])->name('gtr.register');
    Route::post('/runger-app/daftar', [RunnerAuthController::class, 'register'])->name('gtr.register.store');
    Route::get('/runger-app/lupa-password', [RunnerPasswordController::class, 'showForgot'])->name('gtr.password.request');
    Route::post('/runger-app/lupa-password', [RunnerPasswordController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('gtr.password.email');
    Route::get('/runger-app/reset-password/{token}', [RunnerPasswordController::class, 'showReset'])->name('gtr.password.reset');
    Route::post('/runger-app/reset-password', [RunnerPasswordController::class, 'reset'])->middleware('throttle:5,1')->name('gtr.password.update');
});
Route::middleware(['auth:runner', 'runner.locale'])->group(function () {
    Route::get('/runger-app', [RunnerDashboardController::class, 'index'])->name('gtr.dashboard');
    Route::get('/runger-app/race', [RunnerDashboardController::class, 'race'])->name('gtr.account.race');
    Route::get('/runger-app/race/{registration}', [RunnerDashboardController::class, 'raceDetail'])->name('gtr.account.race.detail');
    Route::post('/runger-app/race/{registration}/plan', [RunnerDashboardController::class, 'saveRacePlan'])->name('gtr.account.race.plan');
    Route::get('/runger-app/race/{registration}/pace-band', [RunnerDashboardController::class, 'paceBand'])->name('gtr.account.race.paceband');
    Route::get('/runger-app/race/{registration}/foto', [RunnerDashboardController::class, 'photos'])->name('gtr.account.race.photos');
    Route::get('/runger-app/race/{registration}/koreksi', [RunnerDashboardController::class, 'correction'])->name('gtr.account.race.correction');
    Route::post('/runger-app/race/{registration}/koreksi', [RunnerDashboardController::class, 'storeCorrection'])->middleware('throttle:5,1')->name('gtr.account.race.correction.store');
    Route::get('/runger-app/race/{registration}/survei', [RunnerDashboardController::class, 'feedback'])->name('gtr.account.feedback');
    Route::post('/runger-app/race/{registration}/survei', [RunnerDashboardController::class, 'storeFeedback'])->middleware('throttle:10,1')->name('gtr.account.feedback.store');
    Route::get('/runger-app/jadwal', [RunnerDashboardController::class, 'schedule'])->name('gtr.account.schedule');
    Route::get('/runger-app/guide', [RunnerDashboardController::class, 'guide'])->name('gtr.account.guide');
    Route::get('/runger-app/guide/race-guide', [RunnerDashboardController::class, 'guideView'])->name('gtr.account.guide.view');
    Route::get('/runger-app/guide/race-village', [RunnerDashboardController::class, 'guideVillage'])->name('gtr.account.guide.village');
    Route::get('/runger-app/transaksi', [RunnerDashboardController::class, 'transaction'])->name('gtr.account.transaction');
    Route::get('/runger-app/transaksi/selesai', [PaymentController::class, 'finish'])->name('gtr.payment.finish');
    Route::post('/runger-app/transaksi/{registration}/bayar', [PaymentController::class, 'pay'])->name('gtr.payment.pay');
    Route::get('/runger-app/profil', [RunnerDashboardController::class, 'profile'])->name('gtr.account.profile');
    Route::put('/runger-app/profil/password', [RunnerPasswordController::class, 'update'])->middleware('throttle:5,1')->name('gtr.account.password');
    Route::get('/runger-app/kategori/{category}', [RunnerDashboardController::class, 'category'])->name('gtr.account.category');
    Route::get('/runger-app/daftar/{category}', [RunnerDashboardController::class, 'registrationForm'])->name('gtr.register.form');
    Route::post('/runger-app/daftar/{category}', [RunnerDashboardController::class, 'storeRegistration'])->name('gtr.register.submit');
    Route::post('/runger-app/keluar', [RunnerAuthController::class, 'logout'])->name('gtr.logout');
});

// Midtrans payment notification / callback listener (webhook — no auth, no CSRF)
Route::post('/api/midtrans/notification', [PaymentController::class, 'notification'])->name('midtrans.notification');
Route::get('/volunteer-gtr', [PageController::class, 'volunteer'])->name('volunteer');
Route::post('/volunteer-gtr', [PageController::class, 'volunteerStore'])->name('volunteer.store');
