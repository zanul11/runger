@extends('layouts.runner-app')
@section('title', __('Peta Race Village') . ' — Runger')
@section('app-title', 'Race Village')

@push('styles')
@verbatim
<style>
  .back{display:inline-flex;align-items:center;gap:6px;min-height:44px;margin:-8px 0 6px;font-weight:700;font-size:13px;color:var(--link)}
  .rv-mode{display:grid;grid-template-columns:1fr 1fr;gap:4px;padding:4px;margin-bottom:10px;border-radius:16px;background:var(--surface-2);border:1px solid var(--line)}
  .rv-mode button{min-height:44px;padding:8px;border:0;border-radius:12px;cursor:pointer;background:transparent;color:var(--soft);
    font-family:var(--display);font-weight:800;font-stretch:110%;font-style:italic;font-size:13px;letter-spacing:.02em;text-transform:uppercase}
  /* lime & hutan mengikuti warna peta 3D (sama di kedua tema) */
  .rv-mode button[aria-selected="true"]{background:#D9F27A;color:#0E2217}
  .rv-acts{display:flex;gap:8px;margin-bottom:14px}
  .rv-acts .btn{flex:1;background:#0E2217;color:#fff;box-shadow:none;border:1px solid color-mix(in srgb,#D9F27A 35%,transparent)}

  /* Peta: iframe di dalam halaman; mode layar penuh = overlay tetap dengan bar tutup di atas. */
  .rv-wrap{position:relative;display:flex;flex-direction:column;border-radius:var(--r);overflow:hidden;background:#0E2217;
    border:1px solid var(--line);box-shadow:var(--shadow-lg);height:max(440px, calc(100dvh - 330px))}
  .rv-bar{display:none}
  .rv-wrap iframe{flex:1;display:block;width:100%;min-height:0;border:0}
  .rv-ld{position:absolute;inset:0;display:grid;place-items:center;pointer-events:none;color:rgba(244,246,239,.72);
    font-weight:800;font-size:11px;letter-spacing:.08em;text-transform:uppercase}
  .rv-wrap.ready .rv-ld{display:none}

  .rv-wrap.full{position:fixed;inset:0;z-index:80;height:auto;border-radius:0;border:0}
  .rv-wrap.full .rv-bar{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-shrink:0;
    padding:calc(8px + env(safe-area-inset-top)) 14px 8px;background:#0E2217;color:#F4F6EF;border-bottom:1px solid rgba(217,242,122,.25)}
  .rv-bar b{font-family:var(--display);font-weight:900;font-style:italic;font-size:13px;letter-spacing:.06em;text-transform:uppercase}
  .rv-bar button{display:inline-flex;align-items:center;gap:6px;min-height:44px;padding:0 16px;border-radius:999px;border:0;cursor:pointer;
    background:#D9F27A;color:#0E2217;font-family:var(--font);font-weight:800;font-size:12px;letter-spacing:.04em;text-transform:uppercase}
  .rv-bar svg{width:14px;height:14px}
  body.rv-lock{overflow:hidden}
  body.rv-lock .app-tabs{display:none}

  .rv-note{display:flex;gap:10px;align-items:flex-start;margin:14px 0 0;font-size:13px}
  .rv-note svg{width:18px;height:18px;flex-shrink:0;margin-top:1px}
</style>
@endverbatim
@endpush

@section('content')
<a class="back" href="{{ route('gtr.account.guide') }}">← {{ __('Race Guide & Dokumen') }}</a>
<h1 class="sec-title">{{ __('Peta Race Village') }}</h1>
<div class="sec-sub">{{ __('Lihat posisi stage, tenda medali, refreshment, toilet & gate start sebelum datang ke venue.') }}</div>

@if($village2d)
  <div class="rv-mode" role="tablist" aria-label="{{ __('Tampilan peta') }}">
    <button type="button" role="tab" aria-selected="true" data-rv-mode="{{ $village }}">{{ __('Peta 3D') }}</button>
    <button type="button" role="tab" aria-selected="false" data-rv-mode="{{ $village2d }}">{{ __('Denah 2D') }}</button>
  </div>
@endif
<div class="rv-acts">
  <button type="button" class="btn" data-rv-full>
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/></svg>
    {{ __('Layar penuh') }}
  </button>
</div>

<div class="rv-wrap" id="rv-wrap">
  <div class="rv-bar">
    <b>Race Village · GTR 2026</b>
    <button type="button" data-rv-close>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
      {{ __('Tutup') }}
    </button>
  </div>
  <iframe src="{{ $village }}" title="{{ __('Peta 3D Race Village Gerung Trail Run 2026') }}" allowfullscreen></iframe>
  <span class="rv-ld">{{ __('Memuat peta 3D…') }}</span>
</div>

<div class="alert info rv-note">
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
  <span>{!! __('Seret untuk memutar, cubit untuk zoom. Ketuk tombol <b>Cari Fasilitas</b> di peta untuk langsung menuju lokasinya. Buka sekali saat ada sinyal agar peta tersimpan di HP.') !!}</span>
</div>
@endsection

@push('scripts')
<script>
(function () {
  var wrap = document.getElementById('rv-wrap');
  var frame = wrap.querySelector('iframe');
  frame.addEventListener('load', function () { wrap.classList.add('ready'); });
  // 3D ↔ Denah 2D: ganti isi iframe.
  document.querySelectorAll('[data-rv-mode]').forEach(function (b) {
    b.addEventListener('click', function () {
      if (b.getAttribute('aria-selected') === 'true') return;
      document.querySelectorAll('[data-rv-mode]').forEach(function (x) { x.setAttribute('aria-selected', String(x === b)); });
      wrap.classList.remove('ready');
      frame.src = b.dataset.rvMode;
    });
  });
  var setFull = function (on) {
    wrap.classList.toggle('full', on);
    document.body.classList.toggle('rv-lock', on);
  };
  document.querySelector('[data-rv-full]').addEventListener('click', function () { setFull(true); });
  wrap.querySelector('[data-rv-close]').addEventListener('click', function () { setFull(false); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setFull(false); });
})();
</script>
@endpush
