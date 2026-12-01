@extends('layouts.runner-app')
@section('title', 'My Photo — Runger')
@section('app-title', 'My Photo')

@push('styles')
@verbatim
<style>
  .ph-back{display:inline-flex;align-items:center;gap:6px;min-height:44px;margin:-8px 0 4px;font-weight:700;font-size:13px;color:var(--soft)}
  .ph-head{margin-bottom:14px}
  .ph-head .sec-sub{margin-bottom:0}
  .ph-head .ph-n{display:inline-flex;align-items:center;gap:6px;margin-bottom:8px}
  .ph-head .ph-n b{font-family:var(--display);font-weight:900;font-stretch:115%;font-style:italic;font-size:15px;padding:3px 9px 2px;border-radius:6px;background:var(--red);color:#fff;transform:skewX(-14deg)}
  .ph-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:8px}
  .ph-grid button{position:relative;padding:0;border:none;border-radius:var(--r-sm);overflow:hidden;aspect-ratio:3/4;background:var(--surface-3);cursor:pointer;box-shadow:var(--shadow)}
  .ph-grid img{width:100%;height:100%;object-fit:cover;display:block}
  .ph-grid span{position:absolute;left:6px;bottom:6px;padding:3px 8px;border-radius:999px;background:rgba(0,0,0,.6);color:#fff;font-size:11px;font-weight:700}
  .ph-acts{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:14px}
  .ph-acts a:only-child{grid-column:1 / -1}
  .ph-acts a{padding:12px 10px;font-size:13px;text-align:center}
  /* lightbox: selalu gelap (latar foto) */
  .lb-msg{min-height:18px;padding:0 14px 4px;text-align:center;color:#fff;font-size:13px}
  .lb-msg.err{color:#FCA5A5}
  .lb-nav{align-items:center}
  .lb-nav .act{width:auto;height:auto;min-height:48px;padding:11px 16px;border-radius:999px;border:1px solid rgba(255,255,255,.25);background:transparent;font-size:13px;font-weight:800}
  .lb{position:fixed;inset:0;z-index:100;background:rgba(0,0,0,.94);display:none;flex-direction:column}
  .lb.on{display:flex}
  .lb-top{display:flex;justify-content:space-between;align-items:center;padding:calc(12px + env(safe-area-inset-top)) 14px 12px;color:#fff;font-size:13px;font-weight:700}
  .lb-top button,.lb-top a{display:inline-flex;align-items:center;min-height:44px;padding:0 16px;border-radius:999px;border:none;background:rgba(255,255,255,.14);color:#fff;font-weight:800;font-size:13px;cursor:pointer}
  .lb-top a{background:var(--red)}
  .lb-img{flex:1;display:flex;align-items:center;justify-content:center;padding:0 8px;touch-action:pan-y;min-height:0}
  .lb-img img{max-width:100%;max-height:100%;object-fit:contain}
  .lb-nav{display:flex;justify-content:space-between;padding:12px 14px calc(16px + env(safe-area-inset-bottom))}
  .lb-nav button{width:48px;height:48px;border-radius:50%;border:none;background:rgba(255,255,255,.14);color:#fff;font-size:22px;cursor:pointer}
</style>
@endverbatim
@endpush

@section('content')
<a class="ph-back" href="{{ route('gtr.account.race.detail', $reg) }}">← {{ __('Detail Race') }}</a>
<div class="ph-head">
  <div class="sec-title">{{ __('Foto kamu di GTR 2026') }}</div>
  <div class="ph-n"><b>BIB {{ $reg->bib_number ?: '-' }}</b><span class="chip">{{ __(':n foto', ['n' => $photos->count()]) }}</span></div>
  <div class="sec-sub">{{ __('Ketuk untuk memperbesar & download') }}</div>
</div>

<div class="ph-acts">
  @if($photos->count())<a href="{{ route('gtr.photos.zip', $reg->bib_number) }}" class="btn" data-zip>↓ {{ __('Download semua') }}</a>@endif
  <a class="btn-2" href="{{ route('gtr.photos', ['app' => 1]) }}">{{ __('Cari pakai selfie') }}</a>
</div>

@if($photos->count())
  <div class="ph-grid">
    @foreach($photos as $i => $p)
      <button type="button" data-i="{{ $i }}"><img src="{{ $p->thumb_url }}" alt="{{ __('Foto :n', ['n' => $i + 1]) }}" loading="lazy" referrerpolicy="no-referrer">@if($p->spot)<span>{{ $p->spot }}</span>@endif</button>
    @endforeach
  </div>
@else
  <div class="card empty">{{ __('Belum ada foto yang ditandai dengan BIB kamu. Coba cari pakai selfie di galeri, lalu ketuk "This is me" pada foto kamu agar panitia menambahkannya.') }}</div>
@endif

<div class="lb" id="lb" role="dialog" aria-modal="true" aria-label="{{ __('Foto race') }}">
  <div class="lb-top"><span data-lb-count></span><span style="display:flex;gap:8px"><a data-lb-dl download>Download</a><button type="button" data-lb-close>{{ __('Tutup') }}</button></span></div>
  <div class="lb-img"><img data-lb-img alt="" referrerpolicy="no-referrer"></div>
  <div class="lb-msg" data-lb-msg aria-live="polite"></div>
  <div class="lb-nav"><button type="button" data-lb-prev aria-label="{{ __('Sebelumnya') }}">‹</button><button type="button" class="act" data-lb-notme>✋ {{ __('Bukan saya') }}</button><button type="button" data-lb-next aria-label="{{ __('Berikutnya') }}">›</button></div>
</div>
@endsection

@push('scripts')
<script>
  (function () {
    var urls = @json($photos->pluck('url')->values()), dls = @json($photos->pluck('download_url')->values()), ids = @json($photos->pluck('id')->values());
    var lb = document.getElementById('lb'), img = lb.querySelector('[data-lb-img]'), dl = lb.querySelector('[data-lb-dl]'), cnt = lb.querySelector('[data-lb-count]'), i = 0;
    function show(n) { i = (n + urls.length) % urls.length; img.src = urls[i]; dl.href = dls[i]; dl.setAttribute('download', 'gtr2026-foto-' + (i + 1) + '.webp'); cnt.textContent = (i + 1) + ' / ' + urls.length; msg.textContent = ''; }
    document.querySelectorAll('[data-i]').forEach(function (b) { b.addEventListener('click', function () { show(Number(b.dataset.i)); lb.classList.add('on'); }); });
    // "Bukan saya": lapor ke panitia agar foto dilepas dari BIB ini
    var msg = lb.querySelector('[data-lb-msg]');
    lb.querySelector('[data-lb-notme]').addEventListener('click', function () {
      if (!confirm(@json(__('Laporkan bahwa foto ini bukan kamu? Panitia akan mengecek lalu melepasnya dari BIB kamu.')))) return;
      msg.classList.remove('err'); msg.textContent = @json(__('Mengirim…'));
      var fd = new FormData(); fd.append('photo', ids[i]); fd.append('bib', @json((string) $reg->bib_number)); fd.append('type', 'not_me'); fd.append('_token', @json(csrf_token()));
      fetch(@json(route('gtr.photos.report')), { method: 'POST', body: fd, headers: { Accept: 'application/json' } })
        .then(function (r) { msg.classList.toggle('err', !r.ok); msg.textContent = r.ok ? @json('✓ ' . __('Terkirim. Terima kasih, panitia akan mengecek foto ini.')) : @json(__('Gagal mengirim. Coba lagi nanti.')); })
        .catch(function () { msg.classList.add('err'); msg.textContent = @json(__('Koneksi bermasalah. Coba lagi.')); });
    });
    var zip = document.querySelector('[data-zip]');
    if (zip) zip.addEventListener('click', function () { zip.textContent = @json(__('Menyiapkan zip… (±1 menit)')); });
    lb.querySelector('[data-lb-close]').addEventListener('click', function () { lb.classList.remove('on'); });
    lb.querySelector('[data-lb-prev]').addEventListener('click', function () { show(i - 1); });
    lb.querySelector('[data-lb-next]').addEventListener('click', function () { show(i + 1); });
    var sx = null;
    lb.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; }, { passive: true });
    lb.addEventListener('touchend', function (e) { if (sx === null) return; var dx = e.changedTouches[0].clientX - sx; if (Math.abs(dx) > 50) show(i + (dx < 0 ? 1 : -1)); sx = null; });
  })();
</script>
@endpush
