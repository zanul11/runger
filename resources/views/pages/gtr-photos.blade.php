@extends('layouts.gtr')

@section('title', ($bib !== '' ? 'Photos BIB ' . $bib . ' — ' : 'Official Photos — ') . 'Gerung Trail Run 2026')
@section('bodyClass', 'gtr-sub')

@push('styles')
<style>
  .pg-search{display:flex;gap:8px;max-width:420px;margin:0 auto 10px}
  .pg-search input{flex:1;min-width:0;padding:13px 18px;border-radius:999px;border:1px solid var(--line-strong);background:var(--bg-soft);color:#fff;font:inherit;font-size:16px;font-variant-numeric:tabular-nums}
  .pg-search button{padding:0 22px;border-radius:999px;border:none;background:#E53935;color:#fff;font-family:'Archivo',sans-serif;font-weight:800;font-size:13px;letter-spacing:.06em;text-transform:uppercase;cursor:pointer}
  .pg-or{text-align:center;font-size:12px;color:var(--text-mute);margin:0 0 10px;text-transform:uppercase;letter-spacing:.12em}
  .pg-face{display:flex;justify-content:center;margin:0 auto 6px}
  .pg-face label{display:inline-flex;align-items:center;gap:10px;padding:13px 22px;border-radius:999px;border:1px solid var(--line-strong);background:var(--bg-soft);color:#fff;font-family:'Archivo',sans-serif;font-weight:800;font-size:13px;letter-spacing:.06em;text-transform:uppercase;cursor:pointer}
  .pg-face label svg{width:18px;height:18px}
  .pg-face input{position:absolute;width:1px;height:1px;opacity:0}
  .pg-face-hint{text-align:center;font-size:12px;color:var(--text-mute);margin:0 auto 18px;max-width:420px;line-height:1.5}
  .pg-info{scroll-margin-top:90px;text-align:center;font-size:13.5px;color:var(--text-soft);margin-bottom:18px}
  .pg-info b{color:#fff}
  .pg-info a{color:var(--text-soft);text-decoration:underline}
  .pg-info.err{color:#fca5a5}
  .pg-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:8px}
  .pg-grid button{display:block;padding:0;border:1px solid var(--line);border-radius:14px;overflow:hidden;aspect-ratio:3/4;background:var(--bg-soft);cursor:pointer}
  .pg-grid img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .3s}
  .pg-grid button:hover img{transform:scale(1.03)}
  .pg-empty{padding:36px 18px;text-align:center;border:1px dashed var(--line);border-radius:18px;color:var(--text-soft);font-size:14px;line-height:1.6}
  .pg-note{margin-top:14px;text-align:center;font-size:12px;color:var(--text-mute)}
  .pg-pages{display:flex;flex-wrap:wrap;justify-content:center;align-items:center;gap:5px;margin-top:22px;font-size:14px}
  .pg-pages a,.pg-pages span{min-width:36px;height:38px;padding:0 8px;display:inline-flex;align-items:center;justify-content:center;border-radius:12px;font-weight:700;font-variant-numeric:tabular-nums}
  .pg-pages a{border:1px solid var(--line-strong);color:#fff}
  .pg-pages a:hover{border-color:#E53935}
  .pg-pages .on{background:#E53935;color:#fff}
  .pg-pages .off{color:var(--text-mute);border:1px solid var(--line)}
  .pg-pages .gap{min-width:20px;padding:0;color:var(--text-mute)}
  .pg-range{text-align:center;margin-top:10px;font-size:12px;color:var(--text-mute)}
  .lb{position:fixed;inset:0;z-index:200;background:rgba(0,0,0,.94);display:none;flex-direction:column}
  .lb.on{display:flex}
  .lb-top{display:flex;justify-content:space-between;align-items:center;padding:calc(12px + env(safe-area-inset-top)) 14px 12px;color:#fff;font-size:13px;font-weight:700}
  .lb-top a,.lb-top button{padding:9px 14px;border-radius:999px;border:none;background:rgba(255,255,255,.14);color:#fff;font-weight:800;font-size:12px;cursor:pointer}
  .lb-img{flex:1;display:flex;align-items:center;justify-content:center;padding:0 8px;min-height:0;touch-action:pan-y}
  .lb-img img{max-width:100%;max-height:100%;object-fit:contain}
  .lb-nav{display:flex;justify-content:space-between;align-items:center;gap:10px;padding:12px 14px calc(16px + env(safe-area-inset-bottom))}
  .lb-nav .lb-act{width:auto;height:auto;padding:11px 16px;border-radius:999px;border:1px solid rgba(255,255,255,.25);background:transparent;color:#fff;font-family:'Archivo',sans-serif;font-weight:800;font-size:12px;letter-spacing:.05em;text-transform:uppercase;cursor:pointer}
  .lb-claim{display:none;gap:8px;align-items:center;justify-content:center;flex-wrap:wrap;padding:0 14px 12px;color:#fff;font-size:13px}
  .lb-claim.on{display:flex}
  .lb-claim input{width:120px;padding:10px 14px;border-radius:999px;border:1px solid rgba(255,255,255,.3);background:rgba(255,255,255,.08);color:#fff;font:inherit;font-size:16px;font-variant-numeric:tabular-nums}
  .lb-claim button{padding:10px 16px;border-radius:999px;border:none;background:#E53935;color:#fff;font-weight:800;font-size:12px;cursor:pointer}
  .lb-claim button[data-claim-cancel]{background:rgba(255,255,255,.14)}
  .lb-msg{min-height:18px;padding:0 14px 6px;text-align:center;color:#fff;font-size:13px}
  .lb-msg.err{color:#fca5a5}
  .pg-zip{display:inline-flex;margin-top:10px;padding:9px 16px;border-radius:999px;border:1px solid var(--line-strong);color:#fff;font-family:'Archivo',sans-serif;font-weight:800;font-size:12px;letter-spacing:.05em;text-transform:uppercase}
  .lb-nav button{width:48px;height:48px;border-radius:50%;border:none;background:rgba(255,255,255,.14);color:#fff;font-size:22px;cursor:pointer}
  @media (min-width:620px){ .pg-grid{grid-template-columns:repeat(3,1fr)} }
  @media (min-width:960px){ .pg-grid{grid-template-columns:repeat(4,1fr)} }
</style>
@endpush

@section('content')
<section class="block" style="padding-top:48px">
  <div class="wrap">
    <div class="block-head">
      <div class="eye">Official Photos</div>
      <h2>Race Photos</h2>
      <p>Find your photos from Gerung Trail Run 2026 — enter your BIB number or search with a selfie.</p>
    </div>

    <form class="pg-search" method="get" action="{{ route('gtr.photos') }}">
      <input type="search" name="bib" value="{{ $bib }}" inputmode="numeric" placeholder="BIB number, e.g. 5012" aria-label="BIB number" autocomplete="off">
      <button type="submit">Search</button>
    </form>
    <div class="pg-or">or</div>
    <div class="pg-face">
      <label>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/><circle cx="12" cy="10" r="3"/><path d="M7 18c.8-2.3 2.7-3.5 5-3.5s4.2 1.2 5 3.5"/></svg>
        <span data-face-label>Find me with a selfie</span>
        <input type="file" accept="image/*" data-face-input>
      </label>
    </div>
    <p class="pg-face-hint">Use a clear photo of your face (no sunglasses). Your selfie is only used for this search and is not stored.</p>

    <div class="pg-info" id="pg-info">
      @if($bib !== '')
        <b>{{ $photos->total() }}</b> photo{{ $photos->total() === 1 ? '' : 's' }} for BIB <b>{{ $bib }}</b>@if($runner) · {{ $runner->resultName() }}@endif
        · <a href="{{ route('gtr.photos') }}">show all photos</a>
        @if($runner && $photos->total())<br><a class="pg-zip" href="{{ route('gtr.photos.zip', $bib) }}" data-zip>↓ Download all ({{ $photos->total() }}) · zip</a>@endif
      @else
        <b>{{ $total }}</b> photos
      @endif
    </div>

    <div class="pg-grid" id="pg-grid">
      @foreach($photos as $i => $p)
        <button type="button" data-i="{{ $i }}" aria-label="Open photo {{ $photos->firstItem() + $i }}"><img src="{{ $p->thumb_url }}" alt="Gerung Trail Run 2026 photo {{ $photos->firstItem() + $i }}" loading="lazy" referrerpolicy="no-referrer"></button>
      @endforeach
    </div>
    @if($photos->hasPages())
      @php
        $cur = $photos->currentPage(); $last = $photos->lastPage();
        // Nomor halaman ala data table: 1 … (cur-1 .. cur+1) … last
        $nums = collect([1, $last])->merge(range(max(1, $cur - 1), min($last, $cur + 1)))->unique()->sort()->values();
      @endphp
      <nav class="pg-pages" id="pg-pages" aria-label="Photo pages">
        @if($photos->previousPageUrl())<a href="{{ $photos->previousPageUrl() }}" aria-label="Previous page">‹</a>@else<span class="off">‹</span>@endif
        @foreach($nums as $k => $n)
          @if($k > 0 && $n - $nums[$k - 1] > 1)<span class="gap">…</span>@endif
          @if($n === $cur)<span class="on" aria-current="page">{{ $n }}</span>@else<a href="{{ $photos->url($n) }}">{{ $n }}</a>@endif
        @endforeach
        @if($photos->nextPageUrl())<a href="{{ $photos->nextPageUrl() }}" aria-label="Next page">›</a>@else<span class="off">›</span>@endif
      </nav>
      <div class="pg-range" id="pg-range">Showing {{ $photos->firstItem() }}–{{ $photos->lastItem() }} of {{ $photos->total() }}</div>
    @endif
    @if($photos->count())
      <p class="pg-note" id="pg-note">Photos are matched automatically by BIB number, so some of your photos may not be tagged yet — try the selfie search or browse all photos.</p>
    @else
      <div class="pg-empty" id="pg-empty">
        @if($bib !== '')
          No photos tagged with BIB {{ $bib }} yet. Your BIB may be hidden in some photos — try the selfie search or <a href="{{ route('gtr.photos') }}" style="text-decoration:underline">browse all photos</a>.
        @else
          Photos will be available here soon.
        @endif
      </div>
    @endif
  </div>
</section>

<div class="lb" id="lb" role="dialog" aria-modal="true" aria-label="Photo viewer">
  <div class="lb-top"><span data-lb-count></span><span style="display:flex;gap:8px"><a data-lb-dl target="_blank" rel="noopener">Download</a><button type="button" data-lb-close>Close</button></span></div>
  <div class="lb-img"><img data-lb-img alt="" referrerpolicy="no-referrer"></div>
  <div class="lb-msg" data-lb-msg aria-live="polite"></div>
  <form class="lb-claim" data-claim>
    <span data-claim-q>Your BIB:</span>
    <input type="text" inputmode="numeric" maxlength="6" placeholder="BIB" aria-label="Your BIB number" data-claim-bib required>
    <button type="submit">Send</button><button type="button" data-claim-cancel>Cancel</button>
  </form>
  <div class="lb-nav"><button type="button" data-lb-prev aria-label="Previous">‹</button><button type="button" class="lb-act" data-lb-act></button><button type="button" data-lb-next aria-label="Next">›</button></div>
</div>
@endsection

@push('scripts')
<script>
  (function () {
    var urls = @json($photos->getCollection()->pluck('url')->values()), dls = @json($photos->getCollection()->pluck('download_url')->values()), ids = @json($photos->getCollection()->pluck('id')->values());
    var lb = document.getElementById('lb'), img = lb.querySelector('[data-lb-img]'), dl = lb.querySelector('[data-lb-dl]'), cnt = lb.querySelector('[data-lb-count]'), i = 0;
    var grid = document.getElementById('pg-grid'), info = document.getElementById('pg-info');
    var offset = {{ max(0, ($photos->firstItem() ?? 1) - 1) }}, total = {{ $photos->total() }};

    function show(n) {
      if (!urls.length) return;
      i = (n + urls.length) % urls.length; img.src = urls[i]; dl.href = dls[i]; cnt.textContent = (offset + i + 1) + ' / ' + total;
      claimForm.classList.remove('on'); msg.textContent = '';
    }

    // Lapor foto: "This is me" (tambahkan ke BIB saya) atau, saat melihat hasil satu BIB, "Not me" (bukan BIB ini).
    var filterBib = @json($bib), myBib = @json((string) $myBib);
    try { myBib = myBib || localStorage.getItem('gtr-bib') || ''; } catch (e) {}
    var mode = filterBib ? 'not_me' : 'claim';
    var act = lb.querySelector('[data-lb-act]'), claimForm = lb.querySelector('[data-claim]'), bibIn = lb.querySelector('[data-claim-bib]'), msg = lb.querySelector('[data-lb-msg]');
    function setMode(m) { mode = m; act.textContent = m === 'claim' ? '🙋 This is me' : '✋ Not me'; }
    setMode(mode);
    function report(bib) {
      msg.classList.remove('err'); msg.textContent = 'Sending…';
      var fd = new FormData(); fd.append('photo', ids[i]); fd.append('bib', bib); fd.append('type', mode); fd.append('_token', @json(csrf_token()));
      fetch(@json(route('gtr.photos.report')), { method: 'POST', body: fd, headers: { Accept: 'application/json' } })
        .then(function (r) { return r.json().catch(function () { return {}; }).then(function (d) { return { ok: r.ok, status: r.status, d: d }; }); })
        .then(function (res) {
          msg.classList.toggle('err', !res.ok);
          msg.textContent = res.status === 429 ? 'Too many reports. Please wait a minute.' : (res.d.message || (res.d.errors ? 'Please enter a valid BIB number.' : 'Something went wrong.'));
          if (res.ok && mode === 'claim') { try { localStorage.setItem('gtr-bib', bib); } catch (e) {} myBib = bib; }
        })
        .catch(function () { msg.classList.add('err'); msg.textContent = 'Connection problem. Please try again.'; });
    }
    act.addEventListener('click', function () {
      if (mode === 'not_me') { if (confirm('Report that this photo is not BIB ' + filterBib + '?')) report(filterBib); return; }
      bibIn.value = myBib; claimForm.classList.add('on'); msg.textContent = 'Is this you? Enter your BIB and the committee will add this photo to it.';
      if (!myBib) bibIn.focus();
    });
    claimForm.addEventListener('submit', function (e) {
      e.preventDefault(); var bib = bibIn.value.replace(/\D+/g, ''); if (!bib) return;
      claimForm.classList.remove('on'); report(bib);
    });
    lb.querySelector('[data-claim-cancel]').addEventListener('click', function () { claimForm.classList.remove('on'); msg.textContent = ''; });

    // Zip dibuat di server (bisa ±1 menit untuk banyak foto) — beri tahu pengguna.
    var zip = document.querySelector('[data-zip]');
    if (zip) zip.addEventListener('click', function () { zip.textContent = 'Preparing zip… this can take up to a minute'; });
    function close() { lb.classList.remove('on'); img.removeAttribute('src'); }
    function bind(b) { b.addEventListener('click', function () { show(Number(b.dataset.i)); lb.classList.add('on'); }); }
    function add(p) {
      var n = urls.length, b = document.createElement('button'), im = document.createElement('img');
      b.type = 'button'; b.dataset.i = n; b.setAttribute('aria-label', 'Open photo ' + (offset + n + 1));
      im.src = p.thumb; im.alt = 'Gerung Trail Run 2026 photo ' + (offset + n + 1); im.loading = 'lazy'; im.referrerPolicy = 'no-referrer';
      b.appendChild(im); grid.appendChild(b); bind(b);
      urls.push(p.url); dls.push(p.dl); ids.push(p.id);
    }
    grid.querySelectorAll('[data-i]').forEach(bind);

    // Cari pakai selfie: kecilkan gambar di browser (maks 1280px), kirim, tampilkan foto yang cocok.
    var faceInput = document.querySelector('[data-face-input]'), faceLabel = document.querySelector('[data-face-label]'), busy = false;
    function shrink(file) {
      return new Promise(function (res) {
        var im = new Image(), u = URL.createObjectURL(file);
        im.onload = function () {
          var s = Math.min(1, 1280 / Math.max(im.naturalWidth, im.naturalHeight)), c = document.createElement('canvas');
          c.width = Math.round(im.naturalWidth * s); c.height = Math.round(im.naturalHeight * s);
          c.getContext('2d').drawImage(im, 0, 0, c.width, c.height); URL.revokeObjectURL(u);
          c.toBlob(function (b) { res(b || file); }, 'image/jpeg', 0.9);
        };
        im.onerror = function () { URL.revokeObjectURL(u); res(file); };
        im.src = u;
      });
    }
    function say(html, err) { info.innerHTML = html; info.classList.toggle('err', !!err); }
    faceInput.addEventListener('change', function () {
      var file = faceInput.files[0]; faceInput.value = '';
      if (!file || busy) return;
      busy = true; faceLabel.textContent = 'Searching…'; say('Looking for your face in all photos…');
      shrink(file).then(function (blob) {
        var fd = new FormData(); fd.append('selfie', blob, 'selfie.jpg'); fd.append('_token', @json(csrf_token()));
        return fetch(@json(route('gtr.photos.face')), { method: 'POST', body: fd, headers: { Accept: 'application/json' } })
          .then(function (r) { return r.json().catch(function () { return {}; }).then(function (d) { return { ok: r.ok, status: r.status, d: d }; }); });
      }).then(function (res) {
        if (!res.ok) {
          say(res.status === 429 ? 'Too many searches. Please wait a minute and try again.' : (res.d.message || 'Something went wrong. Please try again.'), true);
          return;
        }
        var items = res.d.items || [];
        grid.innerHTML = ''; urls = []; dls = []; ids = []; offset = 0; total = items.length; setMode('claim');
        ['pg-empty', 'pg-note', 'pg-pages', 'pg-range'].forEach(function (id) { var e = document.getElementById(id); if (e) e.remove(); });
        items.forEach(add);
        var all = ' · <a href="' + @json(route('gtr.photos')) + '">show all photos</a>';
        say(items.length
          ? '<b>' + items.length + '</b> photo' + (items.length === 1 ? '' : 's') + ' that look like you' + all
          : 'No matching photos found. Try another selfie with your face clearly visible, or search by BIB.' + all, !items.length);
        window.scrollTo({ top: info.getBoundingClientRect().top + window.scrollY - 90, behavior: 'smooth' });
      }).catch(function () {
        say('Something went wrong. Please check your connection and try again.', true);
      }).finally(function () { busy = false; faceLabel.textContent = 'Find me with a selfie'; });
    });

    lb.querySelector('[data-lb-close]').addEventListener('click', close);
    lb.querySelector('[data-lb-prev]').addEventListener('click', function () { show(i - 1); });
    lb.querySelector('[data-lb-next]').addEventListener('click', function () { show(i + 1); });
    document.addEventListener('keydown', function (e) {
      if (!lb.classList.contains('on')) return;
      if (e.key === 'Escape') close(); else if (e.key === 'ArrowLeft') show(i - 1); else if (e.key === 'ArrowRight') show(i + 1);
    });
    var sx = null;
    lb.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; }, { passive: true });
    lb.addEventListener('touchend', function (e) { if (sx === null) return; var dx = e.changedTouches[0].clientX - sx; if (Math.abs(dx) > 50) show(i + (dx < 0 ? 1 : -1)); sx = null; });
  })();
</script>
@endpush
