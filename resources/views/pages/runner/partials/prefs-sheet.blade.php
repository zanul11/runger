{{-- Lembar Pengaturan: tema (terang/gelap/otomatis) & bahasa (ID/EN). Dibuka oleh tombol [data-open-prefs]. --}}
@php $lang = app()->getLocale(); @endphp
<div class="sheet" id="prefs-sheet" hidden>
  <div class="sheet-bg" data-close-prefs></div>
  <div class="sheet-card" role="dialog" aria-modal="true" aria-labelledby="prefs-t">
    <span class="sheet-grab"></span>
    <h3 id="prefs-t">{{ __('Pengaturan') }}</h3>

    <div class="seg-l" id="prefs-theme-l">{{ __('Tampilan') }}</div>
    <div class="seg" role="group" aria-labelledby="prefs-theme-l">
      <button type="button" data-set-theme="light"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>{{ __('Terang') }}</button>
      <button type="button" data-set-theme="dark"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>{{ __('Gelap') }}</button>
      <button type="button" data-set-theme="system"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2"/><path d="M12 18h.01"/></svg>{{ __('Otomatis') }}</button>
    </div>

    <div class="seg-l" id="prefs-lang-l">{{ __('Bahasa') }}</div>
    <div class="seg" role="group" aria-labelledby="prefs-lang-l">
      <button type="button" data-set-lang="id" aria-pressed="{{ $lang === 'id' ? 'true' : 'false' }}">🇮🇩 Indonesia</button>
      <button type="button" data-set-lang="en" aria-pressed="{{ $lang === 'en' ? 'true' : 'false' }}">🇬🇧 English</button>
    </div>

    <button type="button" class="btn-2 block" data-close-prefs>{{ __('Tutup') }}</button>
  </div>
</div>
<script>
  (function () {
    var root = document.documentElement, sheet = document.getElementById('prefs-sheet');
    document.body.appendChild(sheet); // lepas dari container ber-transform
    var mq = window.matchMedia('(prefers-color-scheme: dark)');
    var meta = document.querySelector('meta[name="theme-color"]');
    var apply = function (pref) {
      var dark = pref === 'dark' || (pref === 'system' && mq.matches);
      root.dataset.theme = dark ? 'dark' : 'light';
      root.dataset.themePref = pref;
      if (meta) meta.content = dark ? '#0C0E13' : '#0E1016';
      sheet.querySelectorAll('[data-set-theme]').forEach(function (b) { b.setAttribute('aria-pressed', b.dataset.setTheme === pref ? 'true' : 'false'); });
    };
    apply(root.dataset.themePref || 'system');
    mq.addEventListener && mq.addEventListener('change', function () { if (root.dataset.themePref === 'system') apply('system'); });

    var open = function () { sheet.hidden = false; document.body.style.overflow = 'hidden'; };
    var close = function () { sheet.hidden = true; document.body.style.overflow = ''; };
    document.addEventListener('click', function (e) {
      var t;
      if (e.target.closest('[data-open-prefs]')) { e.preventDefault(); open(); }
      else if (e.target.closest('[data-close-prefs]')) close();
      else if ((t = e.target.closest('[data-set-theme]'))) {
        var p = t.dataset.setTheme;
        try { p === 'system' ? localStorage.removeItem('runger-theme') : localStorage.setItem('runger-theme', p); } catch (err) {}
        apply(p);
      } else if ((t = e.target.closest('[data-set-lang]'))) {
        if (t.getAttribute('aria-pressed') === 'true') return;
        document.cookie = 'runger_lang=' + t.dataset.setLang + ';path=/;max-age=31536000;samesite=lax';
        location.reload();
      }
    });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !sheet.hidden) close(); });
  })();
</script>
