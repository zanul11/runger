{{--
  Ajakan memasang Runger App (PWA). Param $variant:
    'card'  — kartu di halaman (Profil): selalu tampil selama belum terpasang, termasuk petunjuk manual.
    'popup' — pop-up bawah (Home / Masuk) yang muncul otomatis bila dialog pasang browser siap atau di
              iPhone/iPad. "Nanti saja" menunda pop-up 3 hari. Dialog asli browser hanya boleh dipanggil
              dari ketukan pengguna, jadi pop-up ini yang muncul dulu, lalu tombol "Pasang sekarang".
  Mode dipilih lewat class di <html> dari partial pwa-head: pwa-can → tombol Pasang, pwa-ios → langkah
  Bagikan, selain itu → menu browser.
--}}
@php $variant = $variant ?? 'card'; @endphp

@once
@push('styles')
@verbatim
<style>
  /* kartu (Profil) */
  .pwa{position:relative;display:flex;gap:14px;align-items:flex-start;margin:12px 0;text-align:left}
  .pwa-ic{width:52px;height:52px;flex-shrink:0;border-radius:14px;border:1px solid var(--line);background:#fff;object-fit:contain;transform:rotate(-4deg)}
  .pwa-b{flex:1;min-width:0}
  .pwa-b > b{display:block;font-family:var(--display);font-weight:900;font-stretch:112%;font-style:italic;text-transform:uppercase;font-size:17px;line-height:1.1}
  .pwa-b p{font-size:13px;color:var(--soft);line-height:1.5;margin-top:4px}
  .pwa ol{margin:6px 0 0 18px;font-size:13px;color:var(--soft);line-height:1.6;text-align:left}
  .pwa ol b,.pwa-b p b{color:var(--text)}
  .pwa ol svg,.pwa-pop ol svg{width:15px;height:15px;vertical-align:-3px}
  .pwa .btn{margin-top:12px;min-height:44px;padding:10px 18px}

  /* pop-up: kartu gelap melayang ringkas di atas tab bar (gelap di kedua tema) */
  .pwa-pop{position:fixed;left:0;right:0;bottom:calc(92px + env(safe-area-inset-bottom));z-index:70;display:flex;justify-content:center;padding:0 12px;pointer-events:none}
  .pwa-pop[hidden]{display:none}
  .pwa-pop-card{pointer-events:auto;position:relative;width:100%;max-width:456px;display:flex;align-items:center;gap:12px;padding:12px 12px 12px 14px;border-radius:22px;
    background:color-mix(in srgb,var(--bar) 92%,transparent);backdrop-filter:blur(18px) saturate(160%);-webkit-backdrop-filter:blur(18px) saturate(160%);color:#fff;
    border:1px solid rgba(255,255,255,.1);box-shadow:var(--shadow-lg);animation:pwa-up .35s cubic-bezier(.2,.9,.3,1.2)}
  .pwa-pop-ic{width:46px;height:46px;flex-shrink:0;border-radius:13px;background:#fff;object-fit:contain}
  .pwa-pop-t{flex:1;min-width:0}
  .pwa-pop-t b{display:block;font-weight:700;font-size:14.5px;line-height:1.3}
  .pwa-pop-t p{font-size:12.5px;color:rgba(255,255,255,.75);line-height:1.4;margin-top:2px}
  .pwa-pop-t p svg{width:14px;height:14px;vertical-align:-2px}
  .pwa-pop-t p b{display:inline;font-size:inherit}
  .pwa-go{display:inline-flex;align-items:center;justify-content:center;min-height:44px;padding:0 18px;border-radius:999px;border:none;cursor:pointer;flex-shrink:0;
    background:var(--red);color:#fff;font-family:var(--font);font-weight:700;font-size:13px}
  .pwa-pop .pwa-x{position:absolute;top:-8px;right:-6px;width:28px;height:28px;border-radius:50%;border:2px solid #fff;background:var(--bar-2);color:#fff;
    display:grid;place-items:center;cursor:pointer;padding:0}
  .pwa-pop .pwa-x::before{content:'';position:absolute;inset:-8px}
  .pwa-pop .pwa-x svg{width:12px;height:12px}
  .pwa-pop [data-m]{flex-shrink:0}
  @keyframes pwa-up{from{transform:translateY(24px) scale(.96);opacity:0}}
  @media (prefers-reduced-motion:reduce){.pwa-pop-card{animation:none}}
  /* halaman Masuk tidak punya tab bar */
  .pwa-pop.no-tabs{bottom:calc(16px + env(safe-area-inset-bottom))}

  /* visibilitas per mode (class di <html> dari pwa-head) */
  [data-m]{display:none}
  html.pwa-can [data-m="prompt"]{display:block}
  html.pwa-ios:not(.pwa-can) .pwa-pop-t [data-m="ios"]{display:inline}
  html.pwa-ios:not(.pwa-can) [data-m="ios"]{display:block}
  html:not(.pwa-can):not(.pwa-ios) [data-m="manual"]{display:block}
  html.pwa-installed .pwa,html.pwa-installed .pwa-pop{display:none}
</style>
@endverbatim
@endpush
@push('scripts')
<script>
  (function () {
    var cl = document.documentElement.classList;
    var pop = document.getElementById('pwa-pop');
    var snooze = function () {
      cl.add('pwa-dismissed');
      try { localStorage.setItem('runger-install-snooze', String(Date.now() + 3 * 864e5)); } catch (err) {}
    };
    var close = function () { if (pop) pop.hidden = true; };

    // Pop-up otomatis: hanya bila bisa dipasang (dialog siap / iOS), belum terpasang, dan tidak sedang ditunda.
    if (pop) {
      // Pindah ke <body>: panel login punya transform/z-index sendiri yang bisa mengurung position:fixed.
      document.body.appendChild(pop);
      var shown = false;
      var eligible = function () {
        return !cl.contains('pwa-installed') && !cl.contains('pwa-dismissed') && (cl.contains('pwa-can') || cl.contains('pwa-ios'));
      };
      var open = function () {
        if (shown || !eligible() || document.querySelector('#qr-sheet:not([hidden])')) return;
        shown = true;
        pop.hidden = false;
        if (!document.querySelector('.app-tabs')) pop.classList.add('no-tabs');
      };
      setTimeout(open, 1500);
      // Chrome mengirim beforeinstallprompt beberapa saat setelah halaman dimuat.
      window.addEventListener('pwa:change', function () {
        if (cl.contains('pwa-installed')) close(); else setTimeout(open, 800);
      });
    }

    document.addEventListener('click', async function (e) {
      if (e.target.closest('[data-pwa-install]')) {
        var ev = window.__pwaPrompt;
        if (!ev) return;
        window.__pwaPrompt = null;
        cl.remove('pwa-can'); // satu event hanya bisa dipakai sekali
        close();
        ev.prompt();
        try { if ((await ev.userChoice).outcome !== 'accepted') snooze(); } catch (err) {}
      } else if (e.target.closest('[data-pwa-later]')) {
        snooze();
        close();
      }
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && pop && !pop.hidden) { snooze(); close(); }
    });
  })();
</script>
@endpush
@endonce

@if($variant === 'popup')
  <div class="pwa-pop" id="pwa-pop" hidden>
    <div class="pwa-pop-card" role="dialog" aria-labelledby="pwa-pop-t">
      <img class="pwa-pop-ic" src="/pwa/runger-app-192.png" alt="" width="46" height="46">
      <div class="pwa-pop-t">
        <b id="pwa-pop-t">{{ __('Pasang Runger App') }}</b>
        <p data-m="prompt">{{ __('E-ticket tetap bisa dibuka tanpa sinyal.') }}</p>
        <p data-m="ios">{{ __('Ketuk') }} <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><polyline points="16 6 12 2 8 6"/><line x1="12" y1="2" x2="12" y2="15"/></svg> {{ __('lalu') }} <b>{{ __('Tambah ke Layar Utama') }}</b></p>
      </div>
      <div data-m="prompt"><button type="button" class="pwa-go" data-pwa-install>{{ __('Pasang') }}</button></div>
      <button type="button" class="pwa-x" data-pwa-later aria-label="{{ __('Nanti saja') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg></button>
    </div>
  </div>
@else
  <section class="pwa card" aria-label="{{ __('Pasang Runger App') }}">
    <img class="pwa-ic" src="/pwa/runger-app-192.png" alt="" width="48" height="48">
    <div class="pwa-b">
      <b>{{ __('Pasang Runger App di HP') }}</b>
      <div data-m="prompt">
        <p>{{ __('Buka langsung dari layar utama, layar penuh, dan e-ticket tetap bisa dibuka tanpa sinyal.') }}</p>
        <button type="button" class="btn" data-pwa-install><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>{{ __('Pasang aplikasi') }}</button>
      </div>
      <div data-m="ios">
        <p>{{ __('Di iPhone/iPad, pasang lewat Safari:') }}</p>
        <ol>
          <li>{{ __('Ketuk') }} <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><polyline points="16 6 12 2 8 6"/><line x1="12" y1="2" x2="12" y2="15"/></svg> <b>{{ __('Bagikan') }}</b></li>
          <li>{{ __('Pilih') }} <b>{{ __('Tambah ke Layar Utama') }}</b></li>
          <li>{{ __('Ketuk') }} <b>{{ __('Tambah') }}</b></li>
        </ol>
      </div>
      <div data-m="manual">
        <p>{{ __('Pasang lewat menu browser (⋮), lalu pilih') }} <b>{{ __('Pasang aplikasi') }}</b> / <b>{{ __('Tambahkan ke layar utama') }}</b>.</p>
      </div>
    </div>
  </section>
@endif
