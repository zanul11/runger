@extends('layouts.runner-app')
@section('title', __('Race Guide & Dokumen') . ' — Runger')
@section('app-title', 'Guide')

@push('styles')
@verbatim
<style>
  .g-n{font-weight:700;font-size:12px;color:var(--mute);white-space:nowrap}

  /* kartu ringkas race guide — viewer dibuka di halaman tersendiri */
  .rg-card{display:flex;align-items:center;gap:14px;margin-bottom:6px;padding:18px 16px;transition:transform .15s}
  .rg-card:active{transform:scale(.98)}
  .rg-ic{width:48px;height:48px;flex-shrink:0;border-radius:var(--r-sm);display:grid;place-items:center;background:var(--red);color:#fff;transform:skewX(-8deg)}
  .rg-ic svg{width:24px;height:24px;transform:skewX(8deg)}
  .rg-txt{flex:1;min-width:0}
  .rg-txt .t{display:block;font-family:var(--display);font-weight:900;font-stretch:112%;font-style:italic;text-transform:uppercase;font-size:19px;line-height:1.05}
  .rg-txt .d{display:block;font-size:12.5px;margin-top:5px;line-height:1.4}
  .rg-go{flex-shrink:0;display:inline-flex;align-items:center;min-height:44px;padding:0 14px;border-radius:999px;background:#fff;color:var(--bar);
    font-weight:800;font-style:italic;font-size:12px;letter-spacing:.04em;text-transform:uppercase}
  /* race village: warna hutan & lime mengikuti peta 3D-nya (selalu gelap) */
  .rg-card.rv{background:linear-gradient(135deg,#16301F 0%,#0E2217 100%)}
  .rg-card.rv::before,.rg-card.rv::after{background:#D9F27A;opacity:.85}
  .rg-card.rv::after{opacity:.4}
  .rg-card.rv .rg-ic{background:#D9F27A;color:#0E2217}
  .rg-card.off{display:flex;align-items:flex-start;gap:14px}
  @media (max-width:360px){.rg-card:not(.off){flex-wrap:wrap}.rg-card .rg-txt{flex-basis:calc(100% - 62px)}.rg-go{margin-left:62px}}
  .rg-card.off .rg-ic{background:var(--info-bg);color:var(--info-fg);border:1px solid var(--info-bd)}
  .rg-card.off .t{color:var(--text)}

  /* dokumen peserta */
  .doc{display:flex;align-items:center;gap:13px}
  .doc-ic{width:46px;height:54px;flex-shrink:0;border-radius:10px;display:grid;place-items:center;position:relative;
    background:var(--err-bg);color:var(--err-fg);border:1px solid var(--err-bd)}
  .doc-ic svg{width:22px;height:22px;margin-top:-8px}
  .doc-ic b{position:absolute;bottom:5px;font-size:11px;font-weight:800;font-style:italic;letter-spacing:.04em}
  .doc-txt{flex:1;min-width:0}
  .doc-txt .nm{font-weight:800;font-size:15px;line-height:1.25;color:var(--text)}
  .doc-txt .sb{font-size:12.5px;color:var(--mute);margin-top:3px;line-height:1.35}
  .doc-dl{display:flex;gap:8px;margin-top:14px}
  .doc-dl .btn-blue{flex:1;font-size:13px;padding:10px 14px}
  .doc-dl .btn-2{color:var(--link);font-size:13px;padding:10px 16px}
  .g-note{display:flex;gap:10px;align-items:flex-start;font-size:13px}
  .g-note svg{width:18px;height:18px;flex-shrink:0;margin-top:1px}
</style>
@endverbatim
@endpush

@php
  $dlIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v12M6 11l6 6 6-6M4 20h16"/></svg>';
  $mapIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7-6.1-7-11.5a7 7 0 0 1 14 0C19 14.9 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>';
  $bookIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5V5a2 2 0 0 1 2-2h13v15H6.5a2.5 2.5 0 0 0 0 5H19"/><path d="M9 7h6M9 11h4"/></svg>';
@endphp

@section('content')
<h1 class="sec-title">{{ __('Race Guide & Dokumen') }}</h1>
<div class="sec-sub">{{ __('Panduan resmi race day dan dokumen yang perlu kamu siapkan sebelum lomba.') }}</div>

{{-- ===== Race Guide (ringkas) ===== --}}
<div class="ttl" style="margin-top:8px"><h2>Race Guide</h2></div>
@if($published)
  <a class="rg-card card-hero" href="{{ route('gtr.account.guide.view') }}">
    <span class="rg-ic">{!! $bookIcon !!}</span>
    <span class="rg-txt">
      <span class="t">Official Race Guide</span>
      <span class="d soft">{{ __(':n halaman', ['n' => $pageCount]) }}{{ $updatedAt ? ' · ' . __('diperbarui :d', ['d' => $updatedAt->timezone('Asia/Makassar')->translatedFormat('d M Y')]) : '' }}</span>
    </span>
    <span class="rg-go">{{ __('Baca') }} →</span>
  </a>
@else
  <div class="rg-card card off">
    <span class="rg-ic">{!! $bookIcon !!}</span>
    <span class="rg-txt">
      <span class="t">{{ __('Segera Hadir') }}</span>
      <span class="d soft">{{ __('Race guide resmi sedang disiapkan panitia. Sementara itu, baca') }} <a class="link" href="{{ route('gtr.rules', ['app' => 1]) }}">Rules &amp; Regulations</a>.</span>
    </span>
  </div>
@endif

{{-- ===== Race Village (peta 3D venue) ===== --}}
@if($village)
  <div class="ttl"><h2>Race Village</h2></div>
  <a class="rg-card card-hero rv" href="{{ route('gtr.account.guide.village') }}">
    <span class="rg-ic">{!! $mapIcon !!}</span>
    <span class="rg-txt">
      <span class="t">{{ __('Peta Race Village') }}</span>
      <span class="d soft">{{ __('Peta 3D venue · cari toilet, medali, refreshment & gate start') }}</span>
    </span>
    <span class="rg-go">{{ __('Lihat') }} →</span>
  </a>
@endif

{{-- ===== Dokumen Peserta ===== --}}
<div class="ttl"><h2>{{ __('Dokumen Peserta') }}</h2>@if($docs->isNotEmpty())<span class="g-n">{{ __(':n dokumen', ['n' => $docs->count()]) }}</span>@endif</div>

@if($docs->isNotEmpty())
  @foreach($docs as $d)
    <div class="card">
      <div class="doc">
        <div class="doc-ic" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><path d="M14 3v6h6"/></svg>
          <b>PDF</b>
        </div>
        <div class="doc-txt">
          <div class="nm">{{ $d->nav_label }}</div>
          @if($d->title_id !== $d->nav_label)<div class="sb">{{ $d->title_id }}</div>@endif
        </div>
      </div>
      <div class="doc-dl">
        <a class="btn-blue" href="{{ route('gtr.doc', [$d->slug, 'id']) }}">{!! $dlIcon !!} {{ __('Unduh · Indonesia') }}</a>
        @if($d->has_en && $d->pdf_en)
          <a class="btn-2" href="{{ route('gtr.doc', [$d->slug, 'en']) }}" title="{{ $d->title('en') }} (English)" aria-label="{{ __('Unduh') }} English">{!! $dlIcon !!} EN</a>
        @endif
      </div>
    </div>
  @endforeach
  <div class="alert info g-note">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
    <span>{{ __('Unduh, cetak, lalu isi & tanda tangani dokumen yang diperlukan. Cek Race Guide untuk dokumen apa saja yang wajib dibawa saat pengambilan race pack.') }}</span>
  </div>
@else
  <div class="card"><div class="empty">{{ __('Belum ada dokumen peserta yang dipublikasikan panitia.') }}</div></div>
@endif
@endsection
