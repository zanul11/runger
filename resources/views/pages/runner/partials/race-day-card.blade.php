{{--
  Kartu "Race Day" (App\Support\RaceDayCard). Param: $reg, $card (['mode','when']), $setting (GtrSetting|null),
  $compact (true = versi Home: ringkas + tombol ke detail; false = versi Detail Event: lengkap + QR).
--}}
@php
  $compact = $compact ?? false;
  $isPack = $card['mode'] === \App\Support\RaceDayCard::RACEPACK;
  $title = $isPack
    ? match ($card['when']) {
        'tomorrow' => __('Besok mulai ambil race pack'),
        'last' => __('Hari terakhir ambil race pack!'),
        default => __('Hari ini ambil race pack'),
      }
    : ($card['when'] === 'tomorrow' ? __('Besok race day!') : __('Hari ini race day!'));
  $eyebrow = $isPack ? 'Race Pack Collection' : 'Race Day · ' . ($reg->category->distance ?? 'GTR');
  $contact = $setting?->race_contact;
  $kuasa = $isPack && ! $compact
    && \App\Models\GtrDocument::where('slug', 'surat-kuasa')->where('is_published', true)->whereNotNull('pdf_id')->exists();
@endphp

@once
@push('styles')
<style>
  /* kartu hero gelap (selalu gelap di kedua tema); varian race pack beraksen biru */
  .rdc{margin-bottom:16px;container-type:inline-size}
  .rdc.pack{background:linear-gradient(135deg,color-mix(in srgb,var(--blue) 55%,var(--bar)),var(--bar))}
  .rdc.pack::before{background:linear-gradient(180deg,var(--blue),var(--blue-bright))}
  .rdc.pack::after{background:var(--blue)}
  .rdc-k{display:inline-flex;align-items:center;gap:8px;font-weight:800;font-size:11px;letter-spacing:.1em;font-style:italic;text-transform:uppercase;color:color-mix(in srgb,var(--red) 40%,#fff)}
  .rdc.pack .rdc-k{color:color-mix(in srgb,var(--blue) 30%,#fff)}
  .rdc-k::before{content:'';width:8px;height:8px;border-radius:50%;background:currentColor;box-shadow:0 0 0 3px rgba(255,255,255,.14);animation:rdc-pulse 1.6s ease-in-out infinite}
  @keyframes rdc-pulse{50%{opacity:.35}}
  @media (prefers-reduced-motion:reduce){.rdc-k::before{animation:none}}
  .rdc-t{font-family:var(--display);font-weight:900;font-stretch:115%;font-style:italic;text-transform:uppercase;font-size:clamp(21px,8cqi,26px);line-height:1;letter-spacing:-.015em;margin-top:8px;max-width:88%}
  .rdc-bib{display:flex;align-items:baseline;gap:10px;margin-top:14px}
  .rdc-bib small{font-weight:800;font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:rgba(255,255,255,.85)}
  .rdc-bib b{font-size:48px}
  .rdc-grid{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:14px}
  .rdc-grid div{padding:10px 12px;border-radius:var(--r-sm);background:color-mix(in srgb,var(--bar) 45%,transparent);border:1px solid rgba(255,255,255,.14);backdrop-filter:blur(4px);min-width:0}
  .rdc-grid div.wide{grid-column:1 / -1}
  .rdc-grid small{display:block;font-weight:700;font-size:11px;letter-spacing:.08em;text-transform:uppercase;color:rgba(255,255,255,.85)}
  .rdc-grid b{display:block;font-weight:800;font-size:14px;margin-top:3px;line-height:1.35;overflow-wrap:anywhere}
  .rdc-grid b span{display:block;font-weight:500;font-size:12px;color:rgba(255,255,255,.8);margin-top:2px}
  .rdc .alert{margin:12px 0 0;font-size:13px}
  .rdc-note{margin-top:12px;font-size:13px;line-height:1.5;color:rgba(255,255,255,.85)}
  /* QR selalu di kotak putih agar mudah dipindai */
  .rdc-qr{margin-top:14px;background:#fff;border-radius:var(--r);padding:18px;display:flex;flex-direction:column;align-items:center;gap:10px}
  .rdc-qr img{width:230px;max-width:78%;height:auto;aspect-ratio:1}
  .rdc-qr .qcap{font-family:var(--display);font-weight:900;font-style:italic;font-size:17px;color:var(--bar);letter-spacing:.02em}
  .rdc-qr .qhint{font-size:12px;color:color-mix(in srgb,var(--bar) 72%,#fff);text-align:center;line-height:1.45}
  .rdc-acts{display:flex;flex-wrap:wrap;gap:8px;margin-top:14px}
  .rdc-acts a{flex:1 1 auto;backdrop-filter:blur(4px);display:inline-flex;align-items:center;justify-content:center;gap:6px;min-height:44px;padding:10px 14px;border-radius:12px;
    font-family:var(--display);font-weight:800;font-stretch:108%;font-style:italic;font-size:13px;text-transform:uppercase;background:rgba(255,255,255,.12);color:#fff;white-space:nowrap}
  .rdc-acts a.pri{background:var(--red);box-shadow:0 8px 18px rgba(0,0,0,.3)}
  .rdc.pack .rdc-acts a.pri{background:var(--blue)}
  .rdc-wxw{margin-top:12px}
  .rdc-wxw:empty{display:none}
  .rdc-wx{background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.14)}
</style>
@endpush
@endonce

<section class="rdc card-hero {{ $isPack ? 'pack' : '' }}" aria-label="{{ $title }}">
  <div class="rdc-k">{{ $eyebrow }}</div>
  <div class="rdc-t">{{ $title }}</div>

  @if($isPack)
    <div class="rdc-grid">
      @if($setting?->racepack_schedule)<div class="wide"><small>{{ __('Jadwal') }}</small><b>{{ $setting->racepack_schedule }}</b></div>@endif
      @if($setting?->racepack_location)
        <div class="wide"><small>{{ __('Lokasi') }}</small><b>{{ $setting->racepack_location }}@if(! $compact && $setting->racepack_address)<span>{{ $setting->racepack_address }}</span>@endif</b></div>
      @endif
    </div>
    @if(! $compact && $setting?->racepack_note)<div class="rdc-note">{{ $setting->racepack_note }}</div>@endif

    @unless($compact)
      <div class="rdc-qr">
        <img src="{{ $reg->qrDataUri() }}" alt="QR e-ticket {{ $reg->nomor_registrasi }}" width="230" height="230">
        <div class="qcap">{{ $reg->nomor_registrasi }}</div>
        <div class="qhint">{{ __('Tunjukkan QR ini ke petugas race pack. Tetap tampil walau tanpa sinyal.') }}</div>
      </div>
    @endunless
  @else
    @if($reg->bib_number)
      <div class="rdc-bib"><small>BIB</small><b class="num">{{ $reg->bib_number }}</b></div>
    @endif
    <div class="rdc-grid">
      @if($setting?->assembly_time)<div><small>{{ __('Jam kumpul') }}</small><b class="num" style="font-size:20px">{{ $setting->assembly_time }}</b></div>@endif
      @if($reg->category?->start_time)<div><small>Start {{ $reg->category->distance }}</small><b class="num" style="font-size:20px">{{ $reg->category->start_time }}</b></div>@endif
      @if($setting?->location_text)<div class="wide"><small>{{ __('Lokasi start') }}</small><b>{{ $setting->location_text }}</b></div>@endif
    </div>
    @unless($reg->racepack_collected_at)
      <div class="alert warn">{{ $contact ? __('Race pack kamu belum tercatat diambil. Segera hubungi panitia di :contact sebelum start.', ['contact' => $contact]) : __('Race pack kamu belum tercatat diambil. Segera hubungi panitia sebelum start.') }}</div>
    @endunless
    @unless($compact)
      <div class="rdc-wxw">@include('pages.partials.gtr-weather', ['style' => 'chip', 'class' => 'rdc-wx'])</div>
    @endunless
  @endif

  <div class="rdc-acts">
    @if($compact)
      <a class="pri" href="{{ route('gtr.account.race.detail', $reg) }}">{{ $isPack ? __('Buka e-ticket') : __('Detail race') }} →</a>
    @endif
    @if($isPack && $setting?->racepack_maps_url)
      <a href="{{ $setting->racepack_maps_url }}" target="_blank" rel="noopener">📍 Maps</a>
    @endif
    @if($kuasa)
      <a href="{{ route('gtr.doc', ['surat-kuasa', 'id']) }}">{{ __('Surat kuasa') }}</a>
    @endif
    @if(! $isPack && ! $compact)
      @if(! empty($plan ?? null))
        <a class="pri" href="{{ route('gtr.account.race.paceband', $reg) }}">Pace band</a>
      @endif
      @if($reg->bib_number && config('services.gtr.app_live_tracking'))
        <a href="{{ route('gtr.track', [$reg->bib_number, 'app' => 1]) }}">Live tracking</a>
      @endif
    @endif
    @if(! $isPack && $contact)
      <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contact) }}">📞 {{ __('Panitia') }}</a>
    @endif
  </div>
</section>
