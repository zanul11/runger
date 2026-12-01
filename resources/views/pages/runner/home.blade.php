@extends('layouts.runner-app')
@section('title', __('Beranda') . ' — Runger')

@php
  $hour = (int) now('Asia/Makassar')->format('G');
  $greet = __($hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam')));
  $paidRegs = $myRegs->where('payment_status', 'paid')->values();
  $unpaidRegs = $myRegs->where('payment_status', '!=', 'paid')->values();
  $main = $paidRegs->first();
  $raceUrl = route('gtr.account.race');
  $resultsOn = $gtrSetting?->results_published && $main?->bib_number;
  $quick = $main ? array_values(array_filter([
    [__('Rute'), $raceUrl . '#map', '<polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"/><line x1="8" y1="2" x2="8" y2="18"/><line x1="16" y1="6" x2="16" y2="22"/>'],
    [__('Jadwal'), route('gtr.account.schedule'), '<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>'],
    $resultsOn // setelah race: race pack sudah tidak relevan → galeri foto
      ? [__('Galeri Foto'), route('gtr.photos', ['app' => 1]), '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/>']
      : ['Race Pack', $raceUrl . '#racepack', '<path d="M20 12v9H4v-9"/><rect x="2" y="7" width="20" height="5" rx="1"/><path d="M12 22V7"/><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7zM12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/>'],
    ['Gear', $raceUrl . '#gear', '<path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>'],
    ['Race Guide', route('gtr.account.guide'), '<path d="M4 19.5V5a2 2 0 0 1 2-2h13v15H6.5a2.5 2.5 0 0 0 0 5H19"/><path d="M9 7h6M9 11h4"/>'],
    $resultsOn
      ? [__('Hasil'), route('gtr.result', [$main->bib_number, 'app' => 1]), '<path d="M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0V4z"/><path d="M17 5h3v2a3 3 0 0 1-3 3M7 5H4v2a3 3 0 0 0 3 3"/>']
      : (($main->bib_number && config('services.gtr.app_live_tracking'))
        ? ['Live Tracking', route('gtr.track', [$main->bib_number, 'app' => 1]), '<circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3"/><circle cx="12" cy="12" r="8"/>']
        : ['GPX', $raceUrl . '#gpx', '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>']),
  ])) : [];
@endphp

@push('styles')
@verbatim
<style>
  /* sapaan + countdown (kartu hero gelap) */
  .hm-hello{padding:20px 20px 18px;margin-bottom:0}
  .hm-top{display:flex;justify-content:space-between;align-items:flex-start;gap:12px}
  .hm-hi{min-width:0}
  .hm-hi small{display:block;font-size:13px;font-weight:600;color:rgba(255,255,255,.75)}
  .hm-hi b{display:block;font-family:var(--display);font-weight:900;font-stretch:115%;font-style:italic;text-transform:uppercase;font-size:28px;line-height:1;letter-spacing:-.015em;margin-top:4px;overflow-wrap:anywhere}
  .hm-qr{display:inline-flex;align-items:center;gap:7px;flex-shrink:0;min-height:44px;padding:0 16px;border-radius:999px;border:none;cursor:pointer;
    background:#fff;color:var(--bar);font-family:var(--display);font-weight:800;font-stretch:110%;font-style:italic;text-transform:uppercase;font-size:13px;box-shadow:0 8px 20px rgba(0,0,0,.3)}
  .hm-qr svg{width:17px;height:17px}
  .hm-cd-k{display:flex;align-items:center;gap:8px;margin-top:18px;font-weight:800;font-size:11px;letter-spacing:.1em;font-style:italic;text-transform:uppercase;color:color-mix(in srgb,var(--red) 40%,#fff)}
  .hm-cd-k::before{content:'';flex-shrink:0;width:14px;height:4px;border-radius:1px;background:var(--red);transform:skewX(-20deg)}
  .hm-cd{display:grid;grid-template-columns:repeat(4,1fr);gap:6px;margin-top:10px}
  .hm-cd div{text-align:center;padding:11px 0 9px;border-radius:var(--r-sm);background:color-mix(in srgb,var(--bar) 45%,transparent);border:1px solid rgba(255,255,255,.14);backdrop-filter:blur(4px);min-width:0}
  .hm-cd b{display:block;font-size:26px}
  .hm-cd small{display:block;margin-top:5px;font-weight:700;font-size:11px;letter-spacing:.06em;text-transform:uppercase;color:rgba(255,255,255,.85)}

  /* kartu runner */
  .hm-runner{display:block;margin:14px 0 0;padding:18px;transition:transform .15s}
  .hm-runner:active{transform:scale(.99)}
  .hm-runner .nm{font-family:var(--display);font-weight:900;font-stretch:112%;font-style:italic;text-transform:uppercase;font-size:20px;line-height:1.05;color:var(--text);overflow-wrap:anywhere}
  .hm-runner .ev{font-size:13px;color:var(--soft);margin-top:4px}
  .hm-runner .grid{display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;margin-top:14px;container-type:inline-size}
  .hm-runner .grid div{min-width:0;padding:10px 8px 11px 10px;border-radius:var(--r-sm);background:var(--surface-2);border:1px solid var(--line)}
  .hm-runner .grid div.bib{background:var(--red);border-color:var(--red);color:#fff}
  .hm-runner .grid small{display:block;font-weight:800;font-size:11px;letter-spacing:.08em;text-transform:uppercase;color:var(--mute)}
  .hm-runner .grid div.bib small{color:rgba(255,255,255,.85)}
  .hm-runner .grid b{display:block;font-size:clamp(16px,6.6cqi,21px);margin-top:5px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
  .hm-runner .pk{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-top:14px;padding-top:12px;border-top:1px solid var(--line);font-size:13px;font-weight:700}
  .hm-runner .pk .ok{color:var(--ok-fg)}
  .hm-runner .pk .wait{color:var(--warn-fg)}
  .hm-runner .pk .go{flex-shrink:0;color:var(--link)}

  /* race recap (setelah hasil diumumkan) — kartu hero */
  .hm-recap{margin:14px 0 0}
  .hm-recap .k{display:flex;justify-content:space-between;flex-wrap:wrap;gap:4px 10px;font-weight:800;font-size:11px;letter-spacing:.1em;font-style:italic;text-transform:uppercase;color:color-mix(in srgb,var(--red) 40%,#fff)}
  .hm-recap .k span{color:rgba(255,255,255,.75)}
  .hm-recap .t{margin-top:12px;font-size:46px}
  .hm-recap .t small{display:block;font-family:var(--font);font-style:normal;font-size:11px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:rgba(255,255,255,.72);margin-bottom:8px}
  .hm-recap .st{display:inline-block;margin-top:12px;padding:6px 14px;border-radius:8px;background:rgba(255,255,255,.12);font-family:var(--display);font-weight:900;font-style:italic;font-size:22px;letter-spacing:.04em}
  .hm-recap .msg{margin-top:10px;font-size:13px;line-height:1.5;color:rgba(255,255,255,.8)}
  .hm-recap .g{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:5px;margin-top:14px;container-type:inline-size}
  .hm-recap .g div{min-width:0;padding:10px 6px 10px 9px;border-radius:var(--r-sm);background:color-mix(in srgb,var(--bar) 45%,transparent);border:1px solid rgba(255,255,255,.14);backdrop-filter:blur(4px)}
  .hm-recap .g small{display:block;font-weight:700;font-size:11px;letter-spacing:-.01em;text-transform:uppercase;color:rgba(255,255,255,.85);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
  .hm-recap .g b{display:block;margin-top:4px;font-size:clamp(15px,6cqi,19px);white-space:nowrap}
  .hm-recap .g b span{font-family:var(--font);font-style:normal;font-size:11px;font-weight:700;color:rgba(255,255,255,.85)}
  .hm-recap .vs{display:block;margin-top:12px;padding:10px 12px;border-radius:12px;border:1px solid;font-size:13px;font-weight:700;line-height:1.45}
  .hm-recap .vs.up{background:var(--ok-bg);color:var(--ok-fg);border-color:var(--ok-bd)}
  .hm-recap .vs.down{background:var(--err-bg);color:var(--err-fg);border-color:var(--err-bd)}
  .hm-recap .acts{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:14px;container-type:inline-size}
  .hm-recap .acts a{display:flex;align-items:center;justify-content:center;gap:6px;min-height:44px;padding:10px 8px;border-radius:12px;background:rgba(255,255,255,.12);color:#fff;
    font-family:var(--display);font-weight:800;font-stretch:108%;font-style:italic;font-size:clamp(11px,4.6cqi,12.5px);text-transform:uppercase;text-align:center;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
  .hm-recap .acts a.main{background:var(--red);box-shadow:0 8px 18px rgba(0,0,0,.3)}
  .hm-recap .bdg{display:flex;flex-wrap:wrap;gap:6px;margin-top:12px}
  .hm-recap .bdg span{padding:6px 10px;border-radius:999px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.18);color:#fff;font-size:11.5px;font-weight:700}
  .hm-recap .fix{display:flex;align-items:center;justify-content:center;min-height:44px;margin-top:6px;text-align:center;font-size:12.5px;font-weight:600;color:rgba(255,255,255,.85)}

  /* banner status (survei / belum lunas) */
  .hm-note{display:flex;align-items:center;gap:12px;margin-top:14px;padding:14px 16px;border-radius:var(--r);border:1px solid;min-height:64px}
  .hm-note div{flex:1;min-width:0}
  .hm-note b{display:block;font-size:14px;font-weight:800}
  .hm-note div span{display:block;font-size:12.5px;line-height:1.45;color:var(--soft);margin-top:2px}
  .hm-note .go{flex-shrink:0;font-family:var(--display);font-weight:800;font-style:italic;text-transform:uppercase;font-size:13px}
  .hm-note .e{font-size:26px;flex-shrink:0}
  .hm-survey{background:var(--info-bg);border-color:var(--info-bd);color:var(--info-fg)}
  .hm-pay{background:var(--warn-bg);border-color:var(--warn-bd);color:var(--warn-fg)}
  .hm-pay div span{color:var(--warn-fg)}

  /* quick access */
  .hm-quick{display:grid;grid-template-columns:repeat(3,1fr);gap:10px}
  .hm-quick a{display:flex;flex-direction:column;align-items:center;gap:10px;min-width:0;padding:16px 6px 14px;border-radius:var(--r);background:var(--card);border:1px solid var(--line);
    box-shadow:var(--shadow);font-weight:700;font-size:12px;line-height:1.25;color:var(--text);text-align:center;transition:transform .15s}
  .hm-quick a:active{transform:scale(.97)}
  .hm-quick .ic{display:grid;place-items:center;width:44px;height:40px;border-radius:12px;background:color-mix(in srgb,var(--red) 12%,transparent);color:var(--red-fg);transform:skewX(-10deg)}
  .hm-quick svg{width:22px;height:22px;transform:skewX(10deg)}

  /* daftar race (belum terdaftar & pendaftaran buka) */
  .hm-cat{display:flex;flex-wrap:wrap;align-items:center;gap:10px 12px;padding:14px 14px 14px 16px;margin-bottom:10px;border-left:5px solid var(--cc)}
  .hm-cat .d{font-size:24px;flex-shrink:0}
  .hm-cat .i{flex:1 1 130px;min-width:0}
  .hm-cat .i b{display:block;font-size:14px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
  .hm-cat .i span{display:block;font-size:12.5px;color:var(--soft);margin-top:2px}
  .hm-cat .btn{flex-shrink:0;margin-left:auto;min-height:44px;padding:0 16px;font-size:13px;border-radius:12px}

  .hm-empty{margin-top:14px;font-size:13.5px;color:var(--soft);line-height:1.55}
  .hm-empty b{display:block;font-family:var(--display);font-weight:900;font-style:italic;text-transform:uppercase;font-size:17px;line-height:1.15;color:var(--text);margin-bottom:6px}
</style>
@endverbatim
@endpush

@section('content')
<section class="hm-hello card-hero">
  <div class="hm-top">
    <div class="hm-hi"><small>{{ $greet }},</small><b>{{ $runner->first_name ?: 'Runner' }}</b></div>
    @if($main)
      <button type="button" class="hm-qr" data-open-qr><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM20 14v.01M14 20h.01M17 20h4v-3"/></svg>My QR</button>
    @endif
  </div>
  <div id="hm-cd-wrap">
    <div class="hm-cd-k">{{ __('Menuju start :event', ['event' => $gtrSetting?->title ?: 'Gerung Trail Run 2026']) }}</div>
    <div class="hm-cd" id="ev-cd">
      <div><b class="num" data-u="d">--</b><small>{{ __('Hari') }}</small></div>
      <div><b class="num" data-u="h">--</b><small>{{ __('Jam') }}</small></div>
      <div><b class="num" data-u="m">--</b><small>{{ __('Menit') }}</small></div>
      <div><b class="num" data-u="s">--</b><small>{{ __('Detik') }}</small></div>
    </div>
  </div>
</section>

@foreach($paidRegs as $r)
  @if($rc = $recaps[$r->id] ?? null)
    @php
      $resUrl = route('gtr.result', [$r->bib_number, 'app' => 1]);
      $clock = fn ($s) => intdiv((int) abs($s), 3600) ? intdiv((int) abs($s), 3600) . ':' . sprintf('%02d:%02d', intdiv((int) abs($s) % 3600, 60), (int) abs($s) % 60) : sprintf('%d:%02d', intdiv((int) abs($s), 60), (int) abs($s) % 60);
    @endphp
    <section class="hm-recap card-hero">
      <div class="k">Race Recap <span>{{ $r->category->distance ?? '' }} · BIB {{ $r->bib_number }}</span></div>
      @if($rc['finisher'])
        <div class="t num"><small>{{ __('Waktu resmi') }} · Finisher 🏅</small>{{ $rc['time'] }}</div>
        <div class="g">
          <div><small>{{ __('Kategori') }}</small><b class="num">{{ $rc['rank_cat'] ?? '—' }} <span>/{{ $rc['cat_total'] }}</span></b></div>
          <div><small>{{ $r->genderCode() === 'F' ? __('Putri') : __('Putra') }}</small><b class="num">{{ $rc['rank_gender'] ?? '—' }} <span>/{{ $rc['gender_total'] }}</span></b></div>
          <div><small>Pace</small><b class="num">{{ $rc['pace'] ? $clock($rc['pace']) : '—' }} <span>/km</span></b></div>
        </div>
        @if($rc['vs_target'] !== null)
          @php $plan = intdiv($rc['target'], 60) . ':' . sprintf('%02d', $rc['target'] % 60); @endphp
          <a href="{{ $resUrl }}#plan" @class(['vs', 'up' => $rc['vs_target'] <= 0, 'down' => $rc['vs_target'] > 0])>
            {{ $rc['vs_target'] <= 0
              ? '⚡ ' . __(':t lebih cepat dari target race plan :plan', ['t' => $clock($rc['vs_target']), 'plan' => $plan])
              : '⏱ ' . __(':t lebih lambat dari target race plan :plan', ['t' => $clock($rc['vs_target']), 'plan' => $plan]) }}
            · {{ __('lihat per pos') }} →
          </a>
        @endif
      @else
        <div class="st">{{ strtoupper($rc['status']) }}</div>
        <div class="msg">{{ $rc['status'] === 'dnf' ? __('Terima kasih sudah berjuang di trail Gerung. Sampai jumpa di edisi berikutnya!') : __('Lihat detail hasilmu di halaman result.') }}</div>
      @endif
      <div class="acts">
        <a class="main" href="{{ $resUrl }}">{{ __('Hasil Lengkap') }}</a>
        @if($rc['finisher'])
          <a href="{{ $resUrl }}#cards">{{ __('E-Sertifikat') }}</a>
          <a href="{{ $resUrl }}#cards">Story Card</a>
        @endif
        <a href="{{ $rc['photos'] ? route('gtr.account.race.photos', $r) : route('gtr.photos', ['app' => 1]) }}">{{ $rc['photos'] ? __('Foto (:n)', ['n' => $rc['photos']]) : __('Cari Foto') }}</a>
      </div>
      @if($badges->isNotEmpty())
        <a class="bdg" href="{{ route('gtr.account.profile') }}">@foreach($badges as $b)<span title="{{ $b['title'] }}">{{ $b['icon'] }} {{ $b['title'] }}</span>@endforeach</a>
      @endif
      <a class="fix" href="{{ route('gtr.account.race.correction', $r) }}">{{ __('Hasil tidak sesuai? Ajukan koreksi') }} →</a>
    </section>
    @continue
  @endif
  <a class="hm-runner card" href="{{ route('gtr.account.race.detail', $r) }}">
    <div class="nm">{{ $r->full_name }}</div>
    <div class="ev">{{ $gtrSetting?->title ?: 'Gerung Trail Run 2026' }} · {{ $r->category->name ?? '' }}</div>
    <div class="grid">
      <div class="bib"><small>BIB</small><b class="num">{{ $r->bib_number ?: '—' }}</b></div>
      <div><small>{{ __('Kategori') }}</small><b class="num">{{ $r->category->distance ?? '-' }}</b></div>
      <div><small>Start</small><b class="num">{{ trim(preg_replace('/\s*WITA\s*/i', '', (string) $r->category?->start_time)) ?: '-' }}</b></div>
    </div>
    <div class="pk">
      @if($r->racepack_collected_at)
        <span class="ok">✓ {{ __('Race pack sudah diambil') }}</span>
      @else
        <span class="wait">{{ __('Race pack belum diambil') }}</span>
      @endif
      <span class="go">Detail →</span>
    </div>
  </a>
@endforeach

@foreach($unpaidRegs as $r)
  <a class="hm-note hm-pay" href="{{ route('gtr.account.race.detail', $r) }}">
    <div>
      <b>{{ __(':d · belum lunas', ['d' => $r->category->distance ?? '']) }}</b>
      <span>{{ $closed ? __('Pendaftaran & pembayaran sudah ditutup.') : __('Selesaikan pembayaran untuk mendapat e-ticket & BIB.') }}</span>
    </div>
    @unless($closed)<span class="go">{{ __('Bayar') }} →</span>@endunless
  </a>
@endforeach

@if($surveyReg)
  <a class="hm-note hm-survey" href="{{ route('gtr.account.feedback', $surveyReg) }}">
    <span class="e" aria-hidden="true">📝</span>
    <div><b>{{ __('Bagaimana pengalamanmu di GTR 2026?') }}</b><span>{{ __('Isi survei singkat (±2 menit) untuk edisi berikutnya') }}</span></div>
    <span class="go">{{ __('Isi') }} →</span>
  </a>
@endif

@include('pages.runner.partials.install-card', ['variant' => 'popup'])

@if($dayCard)
  <div style="margin-top:14px">
    @include('pages.runner.partials.race-day-card', ['reg' => $dayReg, 'card' => $dayCard, 'setting' => $gtrSetting, 'compact' => true])
  </div>
@endif

@if($quick)
  <div class="ttl"><h2>Quick Access</h2></div>
  <div class="hm-quick">
    @foreach($quick as $q)
      <a href="{{ $q[1] }}"><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $q[2] !!}</svg></span>{{ $q[0] }}</a>
    @endforeach
  </div>
@endif

@if($myRegs->isEmpty())
  @if($closed)
    <div class="hm-empty card">
      <b>{{ __('Pendaftaran GTR 2026 sudah ditutup.') }}</b>
      {{ __('Kamu belum terdaftar di race mana pun. Sampai jumpa di edisi berikutnya!') }}
    </div>
  @else
    <div class="ttl"><h2>{{ __('Daftar Race') }}</h2></div>
    @foreach($categories as $c)
      <div class="hm-cat card" style="--cc:{{ $c->color ?: 'var(--blue)' }}">
        <span class="d num">{{ $c->distance }}</span>
        <span class="i"><b>{{ $c->name }}</b><span>{{ $c->current_price_formatted }} · Start {{ $c->start_time ?: '-' }}</span></span>
        <a class="btn" href="{{ route('gtr.register.form', $c) }}">{{ __('Daftar') }}</a>
      </div>
    @endforeach
  @endif
@endif

@endsection

@push('scripts')
<script>
  (function () {
    var box = document.getElementById('ev-cd');
    if (!box) return;
    // jam start kategori peserta (atau start paling awal) — GtrCategory::raceStartAt
    var target = {{ $raceStartMs }};
    if (target - Date.now() <= 0) { document.getElementById('hm-cd-wrap').hidden = true; return; }
    var el = {};
    box.querySelectorAll('[data-u]').forEach(function (b) { el[b.dataset.u] = b; });
    var pad = function (n) { return String(n).padStart(2, '0'); };
    function tick() {
      var diff = Math.max(0, target - Date.now());
      el.d.textContent = pad(Math.floor(diff / 86400000));
      el.h.textContent = pad(Math.floor(diff / 3600000) % 24);
      el.m.textContent = pad(Math.floor(diff / 60000) % 60);
      el.s.textContent = pad(Math.floor(diff / 1000) % 60);
    }
    tick();
    setInterval(tick, 1000);
  })();
</script>
@endpush
