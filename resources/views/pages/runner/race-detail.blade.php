@extends('layouts.runner-app')
@section('title', 'Race — Runger')

@php
  $cat = $reg->category;
  $paid = $reg->payment_status === 'paid';
  $isPackMode = ($dayCard['mode'] ?? null) === \App\Support\RaceDayCard::RACEPACK;
  // QR di lembar "My QR" layout = registrasi lunas pertama; registrasi lain ditampilkan inline.
  $sheetRegId = $allRegs->where('payment_status', 'paid')->whereNotNull('nomor_registrasi')->first()?->id;
  $guideReady = $setting?->raceGuidePublished();
  $rpcReq = \App\Models\GtrSetting::lines($setting?->rpc_requirements);
@endphp

@push('styles')
@verbatim
<style>
  /* pilih registrasi (bila > 1) */
  .rn-switch{display:flex;gap:8px;overflow-x:auto;margin:0 -2px 14px;padding:2px;scrollbar-width:none}
  .rn-switch::-webkit-scrollbar{display:none}
  .rn-switch a{flex:0 0 auto;display:inline-flex;align-items:center;min-height:44px;padding:0 18px;border-radius:999px;background:var(--card);border:1px solid var(--line);
    font-family:var(--display);font-weight:900;font-stretch:112%;font-style:italic;text-transform:uppercase;font-size:15px;color:var(--soft)}
  .rn-switch a.on{background:var(--red);border-color:var(--red);color:#fff;box-shadow:0 6px 16px color-mix(in srgb,var(--red) 35%,transparent)}

  /* kepala: kartu hero gelap ala nomor dada */
  .rn-head{padding:20px 20px 18px}
  .rn-k{font-weight:800;font-size:11.5px;letter-spacing:.1em;text-transform:uppercase;font-style:italic;color:#FF8A80}
  .rn-bib{display:flex;align-items:flex-end;gap:10px;margin-top:10px;font-size:64px;color:#fff}
  .rn-bib small{font-size:16px;font-stretch:112%;padding:4px 9px 3px;margin-bottom:8px;border-radius:6px;background:var(--red);transform:skewX(-14deg);letter-spacing:.04em}
  .rn-bib.none{font-size:30px;line-height:1.05;text-transform:uppercase;color:rgba(255,255,255,.88)}
  .rn-name{margin-top:10px;font-weight:800;font-size:16px;line-height:1.3;word-break:break-word}
  .rn-stats{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:14px}
  .rn-stat{padding:10px 12px;border-radius:var(--r-sm);background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.12);min-width:0}
  .rn-stat small{display:block;font-weight:700;font-size:11px;letter-spacing:.08em;text-transform:uppercase;color:rgba(255,255,255,.72)}
  .rn-stat b{display:block;margin-top:4px;font-size:24px;text-transform:uppercase;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
  .rn-stat span{display:block;margin-top:3px;font-size:12px;font-weight:600;color:rgba(255,255,255,.72);word-break:break-word}
  .rn-meta{display:flex;flex-direction:column;gap:6px;margin-top:14px;font-size:13px;line-height:1.4;color:rgba(255,255,255,.85)}
  .rn-meta div{display:flex;gap:8px}
  .rn-meta svg{width:16px;height:16px;flex-shrink:0;margin-top:1px;color:#FF8A80}

  /* kotak info (baris ikon + label + nilai) */
  .rn-box{padding:6px 16px}
  .rn-row{display:flex;gap:12px;align-items:flex-start;padding:12px 0;border-bottom:1px solid var(--line)}
  .rn-row:last-child{border-bottom:none}
  .rn-row svg{width:18px;height:18px;flex-shrink:0;color:var(--red-fg);margin-top:1px}
  .rn-row .k{width:92px;flex-shrink:0;font-size:13px;color:var(--soft)}
  .rn-row .v{flex:1;min-width:0;text-align:right;font-weight:700;font-size:13.5px;color:var(--text);line-height:1.4;word-break:break-word}
  .rn-row .v small{display:block;font-weight:500;font-size:12px;color:var(--soft);margin-top:2px}
  .rn-list{list-style:none;padding:12px 0 6px;font-size:13px;color:var(--soft);line-height:1.5}
  .rn-list li{position:relative;padding-left:16px;margin-bottom:5px}
  .rn-list li::before{content:'';position:absolute;left:0;top:7px;width:7px;height:7px;border-radius:1px;background:var(--red);transform:skewX(-14deg)}
  .rn-note{font-size:13px;color:var(--soft);line-height:1.5;padding:10px 0 8px}
  .rn-note b{color:var(--text)}
  .rn-acts{display:flex;flex-wrap:wrap;gap:8px;padding:6px 0 12px}
  .rn-acts > *{flex:1 1 auto}
  .rn-status{display:flex;align-items:center;gap:10px;margin:10px 0 6px;padding:12px 14px;border-radius:var(--r-sm);font-size:13px;font-weight:700;line-height:1.4;border:1px solid}
  .rn-status.ok{background:var(--ok-bg);color:var(--ok-fg);border-color:var(--ok-bd)}
  .rn-status.wait{background:var(--warn-bg);color:var(--warn-fg);border-color:var(--warn-bd)}
  /* QR tetap di latar putih agar mudah dipindai */
  .rn-qr{display:flex;flex-direction:column;align-items:center;gap:8px;margin:10px 0;padding:16px;border-radius:var(--r-sm);background:#fff;color:#0F1830}
  .rn-qr img{width:210px;max-width:70%;height:auto;aspect-ratio:1}
  .rn-qr b{font-size:13px}

  /* data peserta (lipat) */
  .rn-data{padding:0 16px}
  .rn-data summary{list-style:none;cursor:pointer;display:flex;justify-content:space-between;align-items:center;gap:10px;min-height:52px;padding:12px 0;font-weight:800;font-size:14px;word-break:break-word}
  .rn-data summary::-webkit-details-marker{display:none}
  .rn-data summary::after{content:'+';flex-shrink:0;width:30px;height:30px;display:grid;place-items:center;border-radius:9px;background:var(--surface-2);font-size:18px;color:var(--soft)}
  .rn-data[open] summary::after{content:'−'}
  .rn-data .rn-row{padding:10px 0;align-items:center}
  .rn-data .copy{background:none;border:none;cursor:pointer;color:var(--link);min-width:44px;min-height:44px;margin:-12px -10px -12px 0;font-size:16px}

  /* live tracking: kartu gelap di kedua tema */
  .trk-share-card{display:flex;flex-direction:column;gap:12px}
  .trk-share-card .tt{font-size:13.5px;line-height:1.5;color:rgba(255,255,255,.88);max-width:30ch}
  .trk-share-card .tb{display:grid;grid-template-columns:1fr 1fr;gap:8px}
  .tb-open{background:rgba(255,255,255,.12);color:#fff;border:1px solid rgba(255,255,255,.2)}
  .tb-share{background:var(--red);color:#fff}

  /* hasil & foto: tile besar */
  .rn-two{display:grid;grid-template-columns:1fr 1fr;gap:10px}
  .rn-tile{position:relative;overflow:hidden;display:flex;flex-direction:column;justify-content:flex-end;gap:2px;min-height:96px;padding:14px;border-radius:var(--r);border:1px solid var(--line);background:var(--card);color:var(--text);box-shadow:var(--shadow);cursor:pointer;text-align:left;font-family:inherit}
  .rn-tile::before{content:'';position:absolute;right:-14px;top:-10px;width:44px;height:140%;background:var(--red);transform:skewX(-18deg);opacity:.9}
  .rn-tile b{font-family:var(--display);font-weight:900;font-stretch:115%;font-style:italic;text-transform:uppercase;font-size:20px;line-height:1}
  .rn-tile small{font-size:12px;font-weight:600;color:var(--soft)}
  .rn-tile[disabled]{cursor:not-allowed;box-shadow:none;background:var(--surface-2)}
  .rn-tile[disabled]::before{background:var(--surface-3)}
  .rn-tile[disabled] b{color:var(--mute)}
  .rn-fix{display:flex;align-items:center;justify-content:center;min-height:44px;margin-top:8px;text-align:center;font-size:13px}

  /* pembayaran */
  .pay-cta{text-align:center;padding:22px 20px}
  .pay-cta-h{font-family:var(--display);font-weight:900;font-stretch:112%;font-style:italic;text-transform:uppercase;font-size:22px;color:var(--text)}
  .pay-cta p{font-size:13.5px;color:var(--soft);margin:8px auto 14px;max-width:34ch;line-height:1.5}
  .pay-cta-amt{font-size:30px;color:var(--link);margin-bottom:16px;display:flex;align-items:center;justify-content:center;gap:8px;flex-wrap:wrap}
  .pay-cta-closed{display:flex;align-items:center;justify-content:center;min-height:48px;padding:12px;border-radius:var(--r-sm);background:var(--surface-2);color:var(--mute);font-weight:700;font-size:13.5px}

  /* cuaca: ikuti token tema */
  .wx.light{--wx-bg:var(--card);--wx-fg:var(--text);--wx-mute:var(--mute);--wx-line:var(--line);--wx-soft:var(--surface-2);box-shadow:var(--shadow)}
</style>
@endverbatim
@endpush

@section('content')
@if($allRegs->count() > 1)
  <nav class="rn-switch" aria-label="{{ __('Pilih race') }}">
    @foreach($allRegs as $r)
      <a href="{{ route('gtr.account.race.detail', $r) }}" @class(['on' => $r->id === $reg->id])>{{ $r->category->distance ?? 'Race' }}</a>
    @endforeach
  </nav>
@endif

<div class="card-hero rn-head">
  <div class="rn-k">Gerung Trail Run 2026</div>
  @if($paid && $reg->bib_number)
    <div class="rn-bib num"><small>BIB</small>{{ $reg->bib_number }}</div>
  @else
    <div class="rn-bib num none">{{ $paid ? __('BIB segera terbit') : __('Belum lunas') }}</div>
  @endif
  <div class="rn-name">{{ $reg->full_name }}</div>
  <div class="rn-stats">
    <div class="rn-stat"><small>{{ __('Kategori') }}</small><b class="num">{{ $cat->distance ?? '-' }}</b>@if(($cat->name ?? null) && $cat->name !== $cat->distance)<span>{{ $cat->name }}</span>@endif</div>
    <div class="rn-stat"><small>Start</small><b class="num">{{ $cat?->start_time ? trim(str_ireplace('WITA', '', $cat->start_time)) : '-' }}</b>@if($cat?->start_time)<span>WITA</span>@endif</div>
  </div>
  <div class="rn-meta">
    <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg><span>{{ $setting?->date_text ?: __('Minggu, 29 November 2026') }}</span></div>
    <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg><span>{{ $setting?->location_text ?: 'Bukit Keteri, Gerung — Lombok Barat' }}</span></div>
  </div>
</div>

@if(! $paid)
  @php
    $base = $reg->baseAmount();
    $fee = $reg->serviceFee();
    $total = $base + $fee;
  @endphp
  <div class="card pay-cta">
    <div class="pay-cta-h">{{ __('Selesaikan Pembayaran') }}</div>
    <p>{{ __('E-ticket (QR code) & BIB terbit setelah pembayaran kamu lunas.') }}</p>
    <div class="pay-cta-amt num">IDR {{ number_format($total, 0, ',', '.') }}@if($fee > 0) <span class="info-i">?<span class="bubble">{{ __('Sudah termasuk biaya layanan IDR :fee — biaya untuk pengelolaan sistem pendaftaran, e-ticket, dan dukungan peserta.', ['fee' => number_format($fee, 0, ',', '.')]) }}</span></span>@endif</div>
    @if(\App\Models\GtrSetting::registrationClosed())
      <div class="pay-cta-closed">{{ __('Pendaftaran & pembayaran sudah ditutup') }}</div>
    @else
      <form method="POST" action="{{ route('gtr.payment.pay', $reg) }}">
        @csrf
        <button type="submit" class="btn-blue block">{{ $reg->payment_status === 'cancelled' ? __('Bayar Lagi') : __('Bayar Sekarang') }}</button>
      </form>
    @endif
  </div>
@endif

@if($dayCard)
  <div style="margin-top:14px">
    @include('pages.runner.partials.race-day-card', ['card' => $dayCard, 'compact' => false])
  </div>
@endif

@if($cat)
  <div class="ttl">
    <h2>Race Guide</h2>
    @if($guideReady)<a href="{{ route('gtr.account.guide.view') }}">↗ Race guide</a>@endif
  </div>
  @include('pages.runner.partials.course-tabs', ['cat' => $cat, 'registration' => $reg, 'tabs' => ['map', 'gear', 'gpx']])
@endif

@if($paid)
  {{-- ===== Race Pack Collection ===== --}}
  <div class="ttl" id="racepack"><h2>Race Pack Collection</h2></div>
  <div class="card rn-box">
    <div class="rn-status {{ $reg->racepack_collected_at ? 'ok' : 'wait' }}">
      @if($reg->racepack_collected_at)
        ✓ {{ __('Sudah diambil') }} · {{ $reg->racepack_collected_at->translatedFormat('d M Y, H:i') }} WITA{{ $reg->racepack_picked_by ? ' · ' . __('diwakilkan :name', ['name' => $reg->racepack_picked_by]) : '' }}
      @else
        {{ __('Race pack belum diambil') }}
      @endif
    </div>
    @if($setting?->racepack_schedule)
      <div class="rn-row"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg><span class="k">{{ __('Jadwal') }}</span><span class="v">{{ $setting->racepack_schedule }}</span></div>
    @endif
    @if($setting?->racepack_location)
      <div class="rn-row"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg><span class="k">{{ __('Lokasi') }}</span><span class="v">{{ $setting->racepack_location }}@if($setting->racepack_address)<small>{{ $setting->racepack_address }}</small>@endif</span></div>
    @endif
    @if($setting?->rpc_contact)
      <div class="rn-row"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg><span class="k">{{ __('Kontak') }}</span><span class="v">{{ $setting->rpc_contact }}</span></div>
    @endif
    @if($rpcReq)
      <ul class="rn-list">@foreach($rpcReq as $line)<li>{{ $line }}</li>@endforeach</ul>
    @elseif($setting?->racepack_note)
      <div class="rn-note">{{ $setting->racepack_note }}</div>
    @endif
    @if($setting?->rpc_proxy_note && ! $reg->racepack_collected_at)
      <div class="rn-note"><b>{{ __('Diwakilkan?') }}</b> {{ $setting->rpc_proxy_note }}</div>
    @endif

    @if(! $reg->racepack_collected_at && ! $isPackMode && $reg->id !== $sheetRegId)
      <div class="rn-qr"><img src="{{ $reg->qrDataUri() }}" alt="QR e-ticket {{ $reg->nomor_registrasi }}" width="210" height="210"><b>{{ $reg->nomor_registrasi }}</b></div>
    @endif
    <div class="rn-acts">
      @if(! $reg->racepack_collected_at && ! $isPackMode && $reg->id === $sheetRegId)
        <button type="button" class="btn" data-open-qr>{{ __('Tampilkan QR e-ticket') }}</button>
      @endif
      @if($setting?->racepack_maps_url)
        <a class="btn-2" href="{{ $setting->racepack_maps_url }}" target="_blank" rel="noopener">📍 {{ __('Buka Maps') }}</a>
      @endif
    </div>
  </div>

  {{-- ===== Race day & setelahnya ===== --}}
  @if($reg->bib_number && config('services.gtr.app_live_tracking'))
    <div class="ttl"><h2>Live Tracking</h2></div>
    <div class="card-hero trk-share-card">
      <div class="tt">{{ __('Bagikan link agar keluarga bisa memantau posisimu saat race day.') }}</div>
      <div class="tb">
        <a href="{{ route('gtr.track', [$reg->bib_number, 'app' => 1]) }}" class="btn tb-open">{{ __('Buka') }}</a>
        <button type="button" class="btn tb-share" data-share-url="{{ route('gtr.track', $reg->bib_number) }}" data-share-title="{{ __('Lacak :name di Gerung Trail Run 2026', ['name' => $reg->full_name]) }}">{{ __('Bagikan') }}</button>
      </div>
    </div>
  @endif

  @php
    $resultReady = $setting?->results_published && $reg->bib_number
      && $reg->result && in_array($reg->result->status, ['finisher', 'dnf', 'dq'], true);
    $photoCount = $reg->bib_number ? $reg->photos()->count() : 0;
  @endphp
  <div class="ttl"><h2>{{ __('Hasil & Foto') }}</h2></div>
  <div class="rn-two">
    @if($resultReady)
      <a class="rn-tile" href="{{ route('gtr.result', [$reg->bib_number, 'app' => 1]) }}"><b>Result</b><small>{{ __('Waktu & peringkat') }}</small></a>
    @else
      <button type="button" class="rn-tile" disabled title="{{ __('Tersedia setelah hasil resmi diumumkan') }}"><b>Result</b><small>{{ __('Setelah hasil resmi') }}</small></button>
    @endif
    <a class="rn-tile" href="{{ route('gtr.account.race.photos', $reg) }}"><b>My Photo</b><small>{{ $photoCount ? __(':n foto', ['n' => $photoCount]) : __('Foto race kamu') }}</small></a>
  </div>
  @if($setting?->results_published && $reg->bib_number)
    <a href="{{ route('gtr.account.race.correction', $reg) }}" class="link rn-fix">{{ __('Ada yang salah dengan hasilmu? Ajukan koreksi →') }}</a>
  @endif
@endif

{{-- ===== Data peserta ===== --}}
<div class="ttl"><h2>{{ __('Data Peserta') }}</h2></div>
<details class="card rn-data">
  <summary>{{ $reg->full_name }} · {{ $reg->nomor_registrasi }}</summary>
  <div class="rn-row"><span class="k">{{ __('No. Registrasi') }}</span><span class="v">{{ $reg->nomor_registrasi }} <button type="button" class="copy" data-copy="{{ $reg->nomor_registrasi }}" aria-label="{{ __('Salin') }}">⧉</button></span></div>
  <div class="rn-row"><span class="k">Status</span><span class="v"><span class="badge {{ $reg->payment_status }}">{{ ucfirst($reg->payment_status) }}</span></span></div>
  <div class="rn-row"><span class="k">{{ __('Kategori') }}</span><span class="v">{{ $cat->distance ?? '-' }} · {{ $cat->name ?? '-' }}</span></div>
  <div class="rn-row"><span class="k">Gender</span><span class="v">{{ $reg->gender ? __($reg->gender) : '-' }}</span></div>
  <div class="rn-row"><span class="k">Jersey</span><span class="v">{{ $reg->size ?: '-' }}</span></div>
  <div class="rn-row"><span class="k">{{ __('Klub') }}</span><span class="v">{{ $reg->club ?: '-' }}</span></div>
  <div class="rn-row"><span class="k">{{ __('Gol. Darah') }}</span><span class="v">{{ $reg->blood_type ?: '-' }}</span></div>
  <div class="rn-row"><span class="k">{{ __('Kontak Darurat') }}</span><span class="v">{{ trim(($reg->emergency_name ?? '') . ' ' . ($reg->emergency_contact ?? '')) ?: '-' }}</span></div>
</details>

<div style="margin-top:16px">
  @include('pages.partials.gtr-weather', ['style' => 'card', 'theme' => 'light'])
</div>

@push('scripts')
<script>
  document.querySelectorAll('[data-share-url]').forEach(b => b.addEventListener('click', () => {
    const url = b.dataset.shareUrl, title = b.dataset.shareTitle;
    if (navigator.share) { navigator.share({ title, url }).catch(() => {}); return; }
    navigator.clipboard?.writeText(url);
    b.textContent = @json('✓ ' . __('Disalin'));
  }));
  document.querySelectorAll('.copy').forEach(b => b.addEventListener('click', () => {
    navigator.clipboard?.writeText(b.dataset.copy);
    const o = b.textContent; b.textContent = '✓'; setTimeout(() => b.textContent = o, 1200);
  }));
</script>
@endpush
@endsection
