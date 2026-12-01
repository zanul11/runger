@extends('layouts.runner-app')
@section('title', 'My Photo — Runger')
@section('app-title', 'My Photo')

@push('styles')
@verbatim
<style>
  .ph-back{display:inline-flex;align-items:center;gap:6px;margin-bottom:12px;font-weight:700;font-size:12px;color:var(--soft)}
  .ph-head{margin-bottom:14px}
  .ph-head b{display:block;font-weight:900;font-size:20px;color:var(--text)}
  .ph-head small{font-size:12.5px;color:var(--soft)}
  .ph-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:8px}
  .ph-grid button{position:relative;padding:0;border:none;border-radius:14px;overflow:hidden;aspect-ratio:3/4;background:#ddd;cursor:pointer}
  .ph-grid img{width:100%;height:100%;object-fit:cover;display:block}
  .ph-grid span{position:absolute;left:6px;bottom:6px;padding:3px 8px;border-radius:999px;background:rgba(0,0,0,.55);color:#fff;font-size:10px;font-weight:700}
  .ph-empty{padding:30px 18px;text-align:center;background:#fff;border:1px solid var(--line);border-radius:18px;color:var(--soft);font-size:13.5px;line-height:1.5}
  .ph-acts{display:flex;gap:8px;margin-bottom:14px}
  .ph-acts a{flex:1;display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:11px 10px;border-radius:12px;background:#101010;color:#fff;font-weight:800;font-size:11.5px;letter-spacing:.03em;text-transform:uppercase;text-align:center}
  .ph-acts a.ghost{background:#F1F3F8;color:var(--text)}
  .lb-msg{min-height:18px;padding:0 14px 4px;text-align:center;color:#fff;font-size:13px}
  .lb-msg.err{color:#fca5a5}
  .lb-nav{align-items:center}
  .lb-nav .act{width:auto;height:auto;padding:11px 16px;border-radius:999px;border:1px solid rgba(255,255,255,.25);background:transparent;font-size:12px;font-weight:800}
  .lb{position:fixed;inset:0;z-index:100;background:rgba(0,0,0,.94);display:none;flex-direction:column}
  .lb.on{display:flex}
  .lb-top{display:flex;justify-content:space-between;align-items:center;padding:calc(12px + env(safe-area-inset-top)) 14px 12px;color:#fff;font-size:13px;font-weight:700}
  .lb-top button,.lb-top a{padding:9px 14px;border-radius:999px;border:none;background:rgba(255,255,255,.14);color:#fff;font-weight:800;font-size:12px}
  .lb-img{flex:1;display:flex;align-items:center;justify-content:center;padding:0 8px;touch-action:pan-y}
  .lb-img img{max-width:100%;max-height:100%;object-fit:contain}
  .lb-nav{display:flex;justify-content:space-between;padding:12px 14px calc(16px + env(safe-area-inset-bottom))}
  .lb-nav button{width:48px;height:48px;border-radius:50%;border:none;background:rgba(255,255,255,.14);color:#fff;font-size:22px}
</style>
@endverbatim
@endpush

@section('content')
<a class="ph-back" href="{{ route('gtr.account.race.detail', $reg) }}">← Detail Race</a>
<div class="ph-head">
  <b>Foto kamu di GTR 2026</b>
  <small>BIB {{ $reg->bib_number ?: '-' }} · {{ $photos->count() }} foto · ketuk untuk memperbesar & download</small>
</div>

<div class="ph-acts">
  @if($photos->count())<a href="{{ route('gtr.photos.zip', $reg->bib_number) }}" data-zip>↓ Download semua</a>@endif
  <a class="ghost" href="{{ route('gtr.photos') }}">Cari pakai selfie</a>
</div>

@if($photos->count())
  <div class="ph-grid">
    @foreach($photos as $i => $p)
      <button type="button" data-i="{{ $i }}"><img src="{{ $p->thumb_url }}" alt="Foto {{ $i + 1 }}" loading="lazy" referrerpolicy="no-referrer">@if($p->spot)<span>{{ $p->spot }}</span>@endif</button>
    @endforeach
  </div>
@else
  <div class="ph-empty">Belum ada foto yang ditandai dengan BIB kamu. Coba cari pakai selfie di galeri, lalu ketuk "This is me" pada foto kamu agar panitia menambahkannya.</div>
@endif

<div class="lb" id="lb">
  <div class="lb-top"><span data-lb-count></span><span style="display:flex;gap:8px"><a data-lb-dl download>Download</a><button type="button" data-lb-close>Tutup</button></span></div>
  <div class="lb-img"><img data-lb-img alt="" referrerpolicy="no-referrer"></div>
  <div class="lb-msg" data-lb-msg aria-live="polite"></div>
  <div class="lb-nav"><button type="button" data-lb-prev>‹</button><button type="button" class="act" data-lb-notme>✋ Bukan saya</button><button type="button" data-lb-next>›</button></div>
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
      if (!confirm('Laporkan bahwa foto ini bukan kamu? Panitia akan mengecek lalu melepasnya dari BIB kamu.')) return;
      msg.classList.remove('err'); msg.textContent = 'Mengirim…';
      var fd = new FormData(); fd.append('photo', ids[i]); fd.append('bib', @json((string) $reg->bib_number)); fd.append('type', 'not_me'); fd.append('_token', @json(csrf_token()));
      fetch(@json(route('gtr.photos.report')), { method: 'POST', body: fd, headers: { Accept: 'application/json' } })
        .then(function (r) { msg.classList.toggle('err', !r.ok); msg.textContent = r.ok ? '✓ Terkirim. Terima kasih, panitia akan mengecek foto ini.' : 'Gagal mengirim. Coba lagi nanti.'; })
        .catch(function () { msg.classList.add('err'); msg.textContent = 'Koneksi bermasalah. Coba lagi.'; });
    });
    var zip = document.querySelector('[data-zip]');
    if (zip) zip.addEventListener('click', function () { zip.textContent = 'Menyiapkan zip… (±1 menit)'; });
    lb.querySelector('[data-lb-close]').addEventListener('click', function () { lb.classList.remove('on'); });
    lb.querySelector('[data-lb-prev]').addEventListener('click', function () { show(i - 1); });
    lb.querySelector('[data-lb-next]').addEventListener('click', function () { show(i + 1); });
    var sx = null;
    lb.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; }, { passive: true });
    lb.addEventListener('touchend', function (e) { if (sx === null) return; var dx = e.changedTouches[0].clientX - sx; if (Math.abs(dx) > 50) show(i + (dx < 0 ? 1 : -1)); sx = null; });
  })();
</script>
@endpush
