<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
<meta name="theme-color" content="#0E1016">
@include('pages.runner.partials.pwa-head')
<title>@yield('title', __('Akun Peserta') . ' — Gerung Trail Run')</title>
@include('pages.runner.partials.theme-head')
@verbatim
<style>
  /* ===== Kerangka app ===== */
  .app{max-width:480px;margin:0 auto;min-height:100vh;display:flex;flex-direction:column;position:relative;background:var(--ink)}
  .app-top{
    position:sticky;top:0;z-index:20;overflow:hidden;isolation:isolate;
    display:flex;align-items:center;justify-content:space-between;gap:12px;
    padding:calc(14px + env(safe-area-inset-top)) 16px 14px;
    background:linear-gradient(120deg,var(--bar-2) 0%,var(--bar) 70%);
    transition:padding .25s ease;
  }
  /* aksen garis miring merah khas jersey */
  .app-top::before{content:'';position:absolute;z-index:-1;right:96px;top:-10px;bottom:-10px;width:46px;background:var(--red);transform:skewX(-20deg);opacity:.9}
  .app-top::after{content:'';position:absolute;z-index:-1;right:150px;top:-10px;bottom:-10px;width:10px;background:var(--red);transform:skewX(-20deg);opacity:.5}
  .app-logo{display:flex;align-items:center;gap:10px;line-height:0;min-width:0}
  .app-logo img{height:36px;width:auto;transition:height .25s ease}
  .app-logo .gtr{border-radius:7px;box-shadow:0 4px 12px rgba(0,0,0,.45)}
  .app-logo .sep{width:1px;align-self:stretch;margin:4px 0;background:rgba(255,255,255,.22)}
  .app-logo .rg{height:22px}
  @media (max-width:360px){.app-logo img{height:30px}.app-logo .rg{height:18px}}
  .app-top.compact{padding-top:calc(8px + env(safe-area-inset-top));padding-bottom:8px}
  .app-top.compact .app-logo img{height:28px}
  .app-top.compact .app-logo .rg{height:18px}
  .app-acts{display:flex;align-items:center;gap:8px;flex-shrink:0}
  .app-ico{width:44px;height:44px;border-radius:14px;display:grid;place-items:center;cursor:pointer;color:#fff;border:1px solid rgba(255,255,255,.16);
    background:rgba(255,255,255,.1);backdrop-filter:blur(6px)}
  .app-ico svg{width:20px;height:20px}
  .app-main{flex:1;padding:18px 16px calc(100px + env(safe-area-inset-bottom))}

  /* ===== Tab bar ===== */
  .app-tabs{
    position:fixed;left:50%;transform:translateX(-50%);bottom:calc(10px + env(safe-area-inset-bottom));z-index:30;
    width:calc(100% - 24px);max-width:456px;display:grid;grid-template-columns:repeat(5,1fr);padding:6px;border-radius:24px;
    background:color-mix(in srgb,var(--card) 92%,transparent);backdrop-filter:blur(16px) saturate(160%);-webkit-backdrop-filter:blur(16px) saturate(160%);
    border:1px solid var(--line);box-shadow:var(--shadow-lg);
  }
  .app-tab{display:flex;flex-direction:column;align-items:center;gap:2px;min-height:52px;justify-content:center;color:var(--mute);transition:color .2s}
  .app-tab svg{width:22px;height:22px;box-sizing:content-box;padding:6px 14px;border-radius:14px;transition:background .2s,color .2s}
  .app-tab span{font-size:11px;font-weight:600}
  .app-tab.active{color:var(--text)}
  .app-tab.active svg{background:var(--red);color:#fff;transform:skewX(-8deg)}
  .app-tab.active span{font-weight:800;color:var(--red-fg)}

  /* ===== Lembar My QR ===== */
  .qr-sheet{position:fixed;inset:0;z-index:60;display:flex;align-items:flex-end;justify-content:center}
  .qr-sheet[hidden]{display:none}
  .qr-sheet-bg{position:absolute;inset:0;background:rgba(4,6,10,.6);backdrop-filter:blur(3px);animation:sh-fade .2s ease}
  /* QR selalu di kartu putih agar mudah dipindai, termasuk mode gelap */
  .qr-sheet-card{position:relative;width:100%;max-width:480px;background:#fff;color:#0F1830;border-radius:26px 26px 0 0;
    padding:10px 22px calc(22px + env(safe-area-inset-bottom));text-align:center;animation:sh-up .25s ease}
  .qr-sheet-grab{display:block;width:44px;height:5px;border-radius:5px;background:#E1E5EE;margin:0 auto 14px}
  .qr-sheet-k{font-weight:800;font-size:11.5px;letter-spacing:.1em;font-style:italic;text-transform:uppercase;color:#C62828}
  .qr-sheet-n{font-family:var(--display);font-weight:900;font-stretch:112%;font-style:italic;text-transform:uppercase;font-size:22px;margin-top:4px}
  .qr-sheet-card img{display:block;width:240px;max-width:72%;height:auto;aspect-ratio:1;margin:16px auto 6px}
  .qr-sheet-meta{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:10px}
  .qr-sheet-meta div{padding:10px;border-radius:14px;background:#F2F4F8}
  .qr-sheet-meta small{display:block;font-weight:700;font-size:11px;letter-spacing:.08em;text-transform:uppercase;color:#4B5468}
  .qr-sheet-meta b{display:block;font-family:var(--display);font-weight:900;font-stretch:118%;font-style:italic;font-size:20px;margin-top:2px;font-variant-numeric:tabular-nums}
  .qr-sheet-hint{font-size:12.5px;color:#4B5468;margin-top:12px;line-height:1.5}
  .qr-sheet-x{width:100%;margin-top:14px;min-height:48px;border-radius:14px;border:none;background:#0E1016;color:#fff;cursor:pointer;
    font-family:var(--display);font-weight:800;font-stretch:110%;font-style:italic;text-transform:uppercase;font-size:14px}

  /* ===== Ikon info (klik → keterangan) ===== */
  .info-i{position:relative;display:inline-flex;align-items:center;justify-content:center;width:16px;height:16px;border-radius:50%;
    background:var(--blue);color:#fff !important;font-weight:800;font-size:11px;line-height:1;cursor:pointer;vertical-align:middle;flex-shrink:0;user-select:none;font-style:normal}
  .info-i::before{content:'';position:absolute;inset:-14px}
  .info-i .bubble{position:absolute;bottom:calc(100% + 9px);left:50%;z-index:50;width:max-content;max-width:210px;
    background:#0F1830;color:#fff !important;font-weight:500;font-size:12px;letter-spacing:0;text-transform:none;font-style:normal;
    line-height:1.45;padding:9px 11px;border-radius:10px;box-shadow:var(--shadow-lg);
    opacity:0;visibility:hidden;transform:translate(-50%,4px);transition:opacity .15s,transform .15s,visibility .15s;text-align:center;white-space:normal}
  .info-i .bubble::after{content:'';position:absolute;top:100%;left:50%;transform:translateX(-50%);border:6px solid transparent;border-top-color:#0F1830}
  .info-i.open .bubble{opacity:1;visibility:visible;transform:translate(-50%,0)}
</style>
@endverbatim
@stack('styles')
</head>
<body>
@php
  $t = $tab ?? 'home';
  $me = auth('runner')->user();
  // E-ticket untuk lembar "My QR" (header & Home): registrasi lunas pertama.
  $qrReg = $me?->registrations()->with('category')->where('payment_status', 'paid')->whereNotNull('nomor_registrasi')->oldest('id')->first();
@endphp
<div class="app">
  <header class="app-top">
    <a class="app-logo" href="{{ route('gtr.dashboard') }}" aria-label="Runger App — {{ __('Beranda') }}">
      <picture>
        <source srcset="{{ asset('assets/gtr/logo.webp') }}" type="image/webp">
        <img class="gtr" src="{{ asset('assets/gtr/logo.jpeg') }}" alt="Gerung Trail Run" width="240" height="181">
      </picture>
      <span class="sep"></span>
      <picture>
        <source srcset="{{ asset('assets/runger-logo-white.webp') }}" type="image/webp">
        <img class="rg" src="{{ asset('assets/runger-logo-white.png') }}" alt="Runger — Runners Gerung" width="1000" height="245">
      </picture>
    </a>
    <div class="app-acts">
      @if($qrReg)
        <button type="button" class="app-ico" data-open-qr aria-label="{{ __('Tampilkan QR e-ticket') }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM20 14v.01M14 20h.01M17 20h4v-3"/></svg>
        </button>
      @endif
      <button type="button" class="app-ico" data-open-prefs aria-label="{{ __('Pengaturan tampilan & bahasa') }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M1 14h6M9 8h6M17 16h6"/></svg>
      </button>
    </div>
  </header>

  <main class="app-main">
    @if(session('success'))
      <div class="app-ok">{{ session('success') }}</div>
    @endif
    @yield('content')
  </main>

  <nav class="app-tabs" aria-label="{{ __('Menu utama') }}">
    <a href="{{ route('gtr.dashboard') }}" @class(['app-tab', 'active' => $t === 'home']) @if($t === 'home') aria-current="page" @endif>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11l9-8 9 8"/><path d="M5 10v10h5v-6h4v6h5V10"/></svg>
      <span>{{ __('Beranda') }}</span>
    </a>
    <a href="{{ route('gtr.account.race') }}" @class(['app-tab', 'active' => $t === 'race']) @if($t === 'race') aria-current="page" @endif>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"/><line x1="8" y1="2" x2="8" y2="18"/><line x1="16" y1="6" x2="16" y2="22"/></svg>
      <span>Race</span>
    </a>
    <a href="{{ route('gtr.account.schedule') }}" @class(['app-tab', 'active' => $t === 'schedule']) @if($t === 'schedule') aria-current="page" @endif>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
      <span>{{ __('Jadwal') }}</span>
    </a>
    <a href="{{ route('gtr.account.guide') }}" @class(['app-tab', 'active' => $t === 'guide']) @if($t === 'guide') aria-current="page" @endif>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5V5a2 2 0 0 1 2-2h13v15H6.5a2.5 2.5 0 0 0 0 5H19"/><path d="M9 7h6M9 11h4"/></svg>
      <span>Guide</span>
    </a>
    <a href="{{ route('gtr.account.profile') }}" @class(['app-tab', 'active' => $t === 'profile']) @if($t === 'profile') aria-current="page" @endif>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
      <span>{{ __('Profil') }}</span>
    </a>
  </nav>

  @if($qrReg)
    {{-- Lembar "My QR": e-ticket (SVG dari server → tetap tampil offline dari cache halaman). --}}
    <div class="qr-sheet" id="qr-sheet" hidden>
      <div class="qr-sheet-bg" data-close-qr></div>
      <div class="qr-sheet-card" role="dialog" aria-modal="true" aria-labelledby="qr-sheet-t">
        <span class="qr-sheet-grab"></span>
        <div class="qr-sheet-k" id="qr-sheet-t">E-Ticket · {{ $qrReg->category->distance ?? 'GTR 2026' }}</div>
        <div class="qr-sheet-n">{{ $qrReg->full_name }}</div>
        <img src="{{ $qrReg->qrDataUri() }}" alt="QR e-ticket {{ $qrReg->nomor_registrasi }}" width="240" height="240">
        <div class="qr-sheet-meta">
          <div><small>{{ __('No. Registrasi') }}</small><b>{{ $qrReg->nomor_registrasi }}</b></div>
          <div><small>BIB</small><b>{{ $qrReg->bib_number ?: '—' }}</b></div>
        </div>
        <p class="qr-sheet-hint">{{ __('Tunjukkan ke petugas race pack. Naikkan kecerahan layar agar mudah dipindai.') }}</p>
        <button type="button" class="qr-sheet-x" data-close-qr>{{ __('Tutup') }}</button>
      </div>
    </div>
  @endif
</div>
@include('pages.runner.partials.prefs-sheet')
<script>
  (function () {
    var top = document.querySelector('.app-top');
    var onScroll = function () { top.classList.toggle('compact', window.scrollY > 24); };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  })();
  // Lembar My QR: tombol [data-open-qr] di header / Home.
  (function () {
    var sheet = document.getElementById('qr-sheet');
    if (!sheet) { document.querySelectorAll('[data-open-qr]').forEach(function (b) { b.hidden = true; }); return; }
    var close = function () { sheet.hidden = true; document.body.style.overflow = ''; };
    document.addEventListener('click', function (e) {
      if (e.target.closest('[data-open-qr]')) { e.preventDefault(); sheet.hidden = false; document.body.style.overflow = 'hidden'; }
      else if (e.target.closest('[data-close-qr]')) close();
    });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !sheet.hidden) close(); });
  })();
  document.addEventListener('click', function (e) {
    const icon = e.target.closest('.info-i');
    document.querySelectorAll('.info-i.open').forEach(function (el) { if (el !== icon) el.classList.remove('open'); });
    if (icon) { e.preventDefault(); icon.classList.toggle('open'); }
  });
</script>
<script>
  // PWA: simpan app untuk mode offline saat race day
  if ('serviceWorker' in navigator) {
    window.addEventListener('load', function () { navigator.serviceWorker.register('/sw.js').catch(function () {}); });
    document.addEventListener('submit', function (e) {
      if (e.target.action && /\/runger-app\/keluar/.test(e.target.action) && navigator.serviceWorker.controller) {
        navigator.serviceWorker.controller.postMessage('clear-pages');
      }
    });
  }
</script>
@stack('scripts')
</body>
</html>
