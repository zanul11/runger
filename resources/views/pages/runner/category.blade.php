@extends('layouts.runner-app')
@section('title', $cat->distance . ' — ' . __('Detail Kategori') . ' — Runger')
@section('app-title', __('Detail :d', ['d' => $cat->distance]))

@php
  $awards = collect(preg_split('/\r?\n/', (string) $cat->award_prize))
    ->map(fn ($l) => trim(ltrim(trim($l), '-•*· ')))
    ->filter()->values();
  $cpCount = $cat->coursePoints()->where('type', 'cp')->count();
  $copCount = $cat->coursePoints()->where('type', 'cop')->count();
@endphp

@push('styles')
@verbatim
<style>
  .cd-back{display:inline-flex;align-items:center;gap:6px;min-height:44px;margin:-8px 0 6px;font-weight:700;font-size:13px;color:var(--link)}
  /* hero: kartu gelap bersama + foto header redup */
  .cd-hero{padding:0;margin-bottom:12px}
  .cd-hero .ph{position:absolute;inset:0;z-index:-2;background-size:cover;background-position:center;opacity:.55}
  .cd-hero .ph::after{content:'';position:absolute;inset:0;background:linear-gradient(180deg,rgba(10,10,10,.15) 0%,rgba(10,10,10,.6) 45%,rgba(10,10,10,.95) 100%)}
  .cd-hero .in{padding:96px 18px 18px}
  .cd-tag{display:inline-flex;align-items:center;gap:7px;padding:5px 11px;border-radius:999px;background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.22);backdrop-filter:blur(8px);font-weight:800;font-size:11px;letter-spacing:.08em;text-transform:uppercase}
  .cd-tag i{width:8px;height:8px;border-radius:50%;background:var(--cc)}
  .cd-dist{font-size:64px;text-transform:uppercase;margin-top:12px;overflow-wrap:anywhere}
  .cd-name{font-weight:800;font-style:italic;font-size:13px;letter-spacing:.06em;text-transform:uppercase;color:rgba(255,255,255,.85);margin-top:6px}
  .cd-metrics{display:grid;grid-template-columns:1fr 1fr;gap:6px;margin-top:16px}
  .cd-metrics div{padding:10px 12px;border-radius:12px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.14);min-width:0;backdrop-filter:blur(6px)}
  .cd-metrics b{display:block;font-size:20px;overflow-wrap:anywhere}
  .cd-metrics small{display:block;font-weight:700;font-size:11px;letter-spacing:.08em;text-transform:uppercase;color:rgba(255,255,255,.72);margin-top:4px}

  /* harga / CTA */
  .cd-buy{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:12px}
  .cd-buy .val{font-size:28px;color:var(--text);margin-top:4px}
  .cd-buy .val s{font-family:var(--font);font-style:normal;font-size:13px;color:var(--mute);font-weight:600;margin-left:6px;letter-spacing:0}
  .cd-buy .btn,.cd-buy .cd-done{flex-shrink:0}
  .cd-done{display:inline-flex;align-items:center;justify-content:center;min-height:48px;padding:12px 16px;border-radius:var(--r-sm);font-weight:800;font-style:italic;font-size:13px;text-transform:uppercase;letter-spacing:.02em}
  .cd-done.ok{background:var(--ok-bg);color:var(--ok-fg);border:1px solid var(--ok-bd)}
  .cd-done.off{background:var(--surface-2);color:var(--mute);border:1px solid var(--line)}

  /* award */
  .cd-award li{list-style:none;display:flex;gap:10px;font-size:14px;font-weight:600;color:var(--text);line-height:1.5;padding:3px 0}
  .cd-award li::before{content:'';width:8px;height:8px;border-radius:2px;background:var(--red);transform:skewX(-14deg);margin-top:7px;flex-shrink:0}
</style>
@endverbatim
@endpush

@section('content')
<a class="cd-back" href="{{ route('gtr.dashboard') }}">← {{ __('Kembali') }}</a>

<section class="card-hero cd-hero" style="--cc:{{ $cat->color ?: '#D32F2F' }}">
  <div class="ph" style="background-image:url('{{ $cat->header_url }}')"></div>
  <div class="in">
    <span class="cd-tag"><i></i>{{ $cat->tag }}</span>
    <div class="cd-dist num">{{ $cat->distance }}</div>
    @if(strtoupper(preg_replace('/\s+/', '', $cat->name)) !== strtoupper(preg_replace('/\s+/', '', $cat->distance)))
      <div class="cd-name">{{ $cat->name }}</div>
    @endif
    <div class="cd-metrics">
      <div><b class="num">{{ trim(preg_replace('/\s*WITA\s*/i', '', (string) $cat->start_time)) ?: '-' }}</b><small>Start WITA</small></div>
      <div><b class="num">{{ $cat->elevation_gain ?: '-' }}</b><small>{{ __('Elevasi') }}</small></div>
      <div><b class="num">{{ $cat->cut_off_time ?: '-' }}</b><small>COT</small></div>
      @if($cpCount || $copCount)
        <div><b class="num">{{ $cat->water_station_count }} / {{ $cpCount }}{{ $copCount ? ' / ' . $copCount : '' }}</b><small>WS / CP{{ $copCount ? ' / COP' : '' }}</small></div>
      @else
        <div><b class="num">{{ $cat->water_station_count }}</b><small>Water St.</small></div>
      @endif
    </div>
  </div>
</section>

<div class="card cd-buy">
  <div>
    <div class="eyebrow">{{ $cat->currentPriceLabel() }}</div>
    <div class="val num">
      @if($cat->earlyBirdActive())
        {{ $cat->early_bird_formatted }}<s>{{ $cat->normal_formatted }}</s>
      @else
        {{ $cat->current_price_formatted }}
      @endif
    </div>
  </div>
  @if($registration)
    <a class="cd-done ok" href="{{ route('gtr.account.race.detail', $registration) }}">✓ {{ __('Terdaftar') }}</a>
  @elseif(\App\Models\GtrSetting::registrationClosed())
    <span class="cd-done off">{{ __('Pendaftaran ditutup') }}</span>
  @else
    <a class="btn" href="{{ route('gtr.register.form', $cat) }}">{{ __('Daftar') }} →</a>
  @endif
</div>

@if($awards->count())
<div class="card cd-award">
  <div class="card-h">Award &amp; Prize</div>
  <ul>@foreach($awards as $a)<li>{{ $a }}</li>@endforeach</ul>
</div>
@endif

<div style="margin-top:18px">
  @include('pages.runner.partials.course-tabs', ['cat' => $cat, 'registration' => $registration])
</div>

<div style="margin-top:16px">
  @include('pages.partials.gtr-weather', ['style' => 'card', 'theme' => 'dark'])
</div>
@endsection
