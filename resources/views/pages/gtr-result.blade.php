@extends('layouts.gtr')

@section('title', 'Result: ' . $reg->resultName() . ' (BIB ' . $reg->bib_number . ') — Gerung Trail Run 2026')
@section('bodyClass', 'gtr-sub')

@php
  $hms = fn ($s) => $s === null ? '—' : intdiv((int) $s, 3600) . ':' . str_pad((string) intdiv((int) $s % 3600, 60), 2, '0', STR_PAD_LEFT) . ':' . str_pad((string) ((int) $s % 60), 2, '0', STR_PAD_LEFT);
  // Waktu resmi = gun time (dasar peringkat). Pace & race plan memakai net time bila ada scan START.
  $finisher = $result->status === 'finisher' && $result->gun_time_seconds !== null;
  $runSec = $result->net_time_seconds ?? $result->gun_time_seconds;
  $km = (float) ($track['total_km'] ?: $cat->total_km ?: 0);
  $pace = $finisher && $km > 0 ? $runSec / $km : null; // detik per km
  $mmss = fn ($s) => $s === null ? '—' : intdiv((int) round($s), 60) . ':' . str_pad((string) ((int) round($s) % 60), 2, '0', STR_PAD_LEFT);
  $target = $reg->target_finish_minutes;
  $vsTarget = $finisher && $target ? $runSec - $target * 60 : null;
  $setting = \App\Models\GtrSetting::first();
  // Halaman ini berbahasa Inggris: nama hari/bulan dari setting (Indonesia) diterjemahkan.
  $eventDate = strtr($setting->date_text ?? 'Minggu, 29 November 2026', [
      'Senin' => 'Monday', 'Selasa' => 'Tuesday', 'Rabu' => 'Wednesday', 'Kamis' => 'Thursday', 'Jumat' => 'Friday', "Jum'at" => 'Friday', 'Sabtu' => 'Saturday', 'Minggu' => 'Sunday',
      'Januari' => 'January', 'Februari' => 'February', 'Maret' => 'March', 'Mei' => 'May', 'Juni' => 'June', 'Juli' => 'July', 'Agustus' => 'August', 'Oktober' => 'October', 'Desember' => 'December',
  ]);

  // split per pos dari scan
  $passes = collect($track['passes'])->filter(fn ($p) => $p['passed'] && $p['km'] !== null)->sortBy('km')->values();
  $prev = ['elapsed' => 0, 'km' => 0.0];
  $splits = $passes->filter(fn ($p) => $p['type'] !== 'start')->map(function ($p) use (&$prev) {
      $seg = $p['elapsed'] - $prev['elapsed'];
      $dist = max(0.01, $p['km'] - $prev['km']);
      $row = $p + ['seg' => $seg, 'seg_pace' => $seg / $dist, 'seg_km' => $dist];
      $prev = $p;
      return $row;
  })->values();

  // Plan vs Actual: target race plan yang disimpan peserta vs waktu tempuh per pos (LiveTracker).
  $pva = collect();
  if ($track['target_is_own'] ?? false) {
      $prevDelta = 0;
      // buang scan yang lebih lambat dari pos sesudahnya (mis. lewat ke-2 WS tercatat sebagai lewat ke-1)
      $minAfter = PHP_INT_MAX;
      $pva = collect($track['passes'])->filter(fn ($p) => $p['passed'] && $p['delta'] !== null)->sortByDesc('km')
          ->filter(function ($p) use (&$minAfter) {
              $ok = $p['elapsed'] <= $minAfter;
              $minAfter = min($minAfter, $p['elapsed']);
              return $ok;
          })->sortBy('km')->values()
          ->map(function ($p) use (&$prevDelta) {
              $row = $p + ['gain' => $p['delta'] - $prevDelta]; // + = waktu hilang di segmen ini
              $prevDelta = $p['delta'];
              return $row;
          });
  }
  $pvaWorst = $pva->sortByDesc('gain')->first();
  $pvaBest = $pva->sortBy('gain')->first();
  $pvaMax = max(60, (int) $pva->max(fn ($p) => abs($p['delta'])));
  $signed = fn ($s) => ($s <= 0 ? '−' : '+') . (abs($s) >= 3600 ? $hms(abs($s)) : $mmss(abs($s)));

  $ana = $finisher ? \App\Support\RaceAnalysis::for($reg) : null;

  // Data kartu finisher (e-certificate & story) — digambar di <canvas> oleh public/js/gtr-cards.js.
  $catNo = preg_replace('/\D+/', '', (string) $cat->name);
  $card = [
      'theme' => $catNo === '7' ? 'green' : 'red', // 7K hijau, kategori lain merah (sesuai desain)
      'name' => $reg->resultName(),
      'bib' => (string) $reg->bib_number,
      'gender' => match ($reg->genderCode()) { 'M' => 'MALE', 'F' => 'FEMALE', default => '' },
      'cat' => $cat->name,
      'tag' => \Illuminate\Support\Str::upper((string) $cat->tag),
      'tagTitle' => \Illuminate\Support\Str::title((string) $cat->tag),
      'distance' => $catNo !== '' ? $catNo . ' KM' : $cat->distance,
      'gain' => preg_replace('/\D+/', '', (string) $cat->elevation_gain),
      'time' => $result->gun_time_formatted,
      'provisional' => false, // true = label "UNOFFICIAL RESULT" di story card (hasil belum final)

      // Peringkat di kartu = peringkat gender dalam kategori (kolom di sebelahnya "15K / MALE").
      'rank' => (string) ($genderRank ?? $result->rank_category),
      'certNo' => 'GTR26/' . $cat->name . '/' . $reg->bib_number,
      'date' => $eventDate,
      'ele' => array_values(array_map(fn ($p) => (float) ($p[1] ?? 0), $cat->elevation_profile ?? [])), // siluet bukit di latar
      'route' => array_values(array_map(fn ($p) => [round((float) $p[0], 5), round((float) $p[1], 5)], $cat->route_points ?? [])),
      'assets' => [
          'gtr' => asset('assets/gtr/bib-check/gtr-logo.webp'),
          'rungerBadge' => asset('assets/runger-logo.png'),
          'rungerWhite' => asset('assets/runger-logo-white.png'),
          // Logo sponsor yang sama dengan kiosk Cek BIB / Cek Hasil.
          'sponsors' => [
              ['src' => asset('assets/gtr/bib-check/sponsor-alti.webp')],
              ['src' => asset('assets/gtr/bib-check/sponsor-lobar.webp')],
              ['src' => asset('assets/gtr/bib-check/sponsor-dispar.webp'), 'wide' => true],
              ['src' => asset('assets/gtr/bib-check/bank-ntb-syariah.webp'), 'wide' => true],
              ['src' => asset('assets/gtr/bib-check/pam.webp')],
          ],
      ],
  ];
@endphp

@push('styles')
<style>
  .res{padding:40px 0 64px}
  .res-back{display:inline-flex;gap:6px;font-family:'Archivo',sans-serif;font-weight:700;font-size:12px;letter-spacing:.08em;text-transform:uppercase;color:var(--text-soft);margin-bottom:16px}
  .res-hero{position:relative;overflow:hidden;padding:22px;border-radius:22px;background:radial-gradient(500px 260px at 100% 0%,rgba(229,57,53,.28),transparent 70%),var(--bg-soft);border:1px solid var(--line)}
  .res-top{display:flex;gap:14px;align-items:center}
  .res-bib{padding:10px 13px;border-radius:13px;background:#fff;color:#101010;text-align:center;font-family:'Archivo',sans-serif;line-height:1}
  .res-bib small{display:block;font-weight:800;font-size:9px;letter-spacing:.16em;color:#8A8A8A}
  .res-bib b{display:block;font-weight:900;font-size:24px;margin-top:4px}
  .res-name{font-family:'Archivo',sans-serif;font-weight:900;font-size:clamp(20px,4vw,30px);text-transform:uppercase;line-height:1.05}
  .res-meta{color:var(--text-mute);font-size:13px;margin-top:4px}
  .res-time{font-family:'Archivo',sans-serif;font-weight:900;font-size:clamp(48px,11vw,84px);line-height:1;margin-top:20px;letter-spacing:-.02em;font-variant-numeric:tabular-nums}
  .res-time small{display:block;font-size:11px;letter-spacing:.18em;color:var(--text-mute);font-weight:800;margin-bottom:6px}
  .res-status{display:inline-block;margin-top:18px;padding:8px 14px;border-radius:999px;background:rgba(255,255,255,.08);font-family:'Archivo',sans-serif;font-weight:800;letter-spacing:.08em}
  .res-stats{display:grid;grid-template-columns:repeat(2,1fr);gap:8px;margin-top:18px}
  .res-stats div{padding:12px 14px;border-radius:14px;background:rgba(255,255,255,.05);border:1px solid var(--line)}
  .res-stats small{display:block;font-family:'Archivo',sans-serif;font-weight:700;font-size:9.5px;letter-spacing:.14em;text-transform:uppercase;color:var(--text-mute)}
  .res-stats b{display:block;font-family:'Archivo',sans-serif;font-weight:900;font-size:20px;margin-top:4px}
  .res-stats b span{font-size:12px;color:var(--text-mute);font-weight:700}
  .res-h{scroll-margin-top:90px;font-family:'Archivo',sans-serif;font-weight:900;font-size:17px;text-transform:uppercase;margin:28px 0 12px}
  .sp-t{border:1px solid var(--line);border-radius:16px;overflow:hidden}
  .sp-r{display:grid;grid-template-columns:1.3fr .7fr .9fr .9fr;gap:10px;align-items:center;padding:12px 16px;border-top:1px solid var(--line);font-size:13.5px}
  .sp-r:first-child{border-top:none;background:var(--bg-soft);font-family:'Archivo',sans-serif;font-weight:800;font-size:10px;letter-spacing:.12em;text-transform:uppercase;color:var(--text-mute)}
  .sp-r b{font-family:'Archivo',sans-serif;font-weight:800}
  .sp-r .r{text-align:right}
  .sp-r small{display:block;color:var(--text-mute);font-size:11.5px}
  .pva{border:1px solid var(--line);border-radius:16px;overflow:hidden}
  .pva-r{display:grid;grid-template-columns:1.25fr .8fr .8fr .95fr;gap:8px;align-items:center;padding:11px 14px;border-top:1px solid var(--line);font-size:13px}
  .pva-r:first-child{border-top:none;background:var(--bg-soft);font-family:'Archivo',sans-serif;font-weight:800;font-size:10px;letter-spacing:.12em;text-transform:uppercase;color:var(--text-mute)}
  .pva-r b{font-family:'Archivo',sans-serif;font-weight:800}
  .pva-r small{display:block;color:var(--text-mute);font-size:11px}
  .pva-r .r{text-align:right;font-variant-numeric:tabular-nums}
  .pva-d{font-family:'Archivo',sans-serif;font-weight:900}
  .pva-d.ahead{color:#4ADE80}
  .pva-d.behind{color:#F87171}
  .pva-bar{display:block;position:relative;height:5px;margin-top:5px;border-radius:3px;background:rgba(255,255,255,.08)}
  .pva-bar i{position:absolute;top:0;bottom:0;border-radius:3px}
  .pva-sum{margin:0 0 12px;font-size:13.5px;line-height:1.55;color:var(--text-soft)}
  .pva-sum b{color:var(--text)}
  .ana-k{display:grid;grid-template-columns:repeat(2,1fr);gap:8px;margin-bottom:12px}
  .ana-k div{padding:12px 14px;border-radius:14px;background:var(--bg-soft);border:1px solid var(--line)}
  .ana-k small{display:block;font-family:'Archivo',sans-serif;font-weight:700;font-size:9.5px;letter-spacing:.14em;text-transform:uppercase;color:var(--text-mute)}
  .ana-k b{display:block;font-family:'Archivo',sans-serif;font-weight:900;font-size:20px;margin-top:4px}
  .ana-k b span{font-size:12px;color:var(--text-mute);font-weight:700}
  .mv{font-family:'Archivo',sans-serif;font-weight:800;font-size:11px;margin-left:4px}
  .mv.up{color:#4ADE80}
  .mv.dn{color:#F87171}
  .h2h-f{display:flex;gap:8px;padding:14px;border-radius:16px;background:var(--bg-soft);border:1px solid var(--line)}
  .h2h-f input{flex:1;min-width:0;padding:12px 14px;border-radius:12px;border:1px solid var(--line);background:rgba(255,255,255,.06);color:inherit;font:inherit;font-size:15px}
  .h2h-f button{flex-shrink:0}
  .h2h-err{margin-top:8px;font-size:13px;color:#F87171}
  .dl{display:grid;grid-template-columns:1fr;gap:14px}
  .dl-card{padding:14px;border-radius:18px;background:var(--bg-soft);border:1px solid var(--line);display:flex;flex-direction:column}
  .dl-card small{display:block;font-family:'Archivo',sans-serif;font-weight:700;font-size:9.5px;letter-spacing:.14em;text-transform:uppercase;color:var(--text-mute);margin-bottom:10px}
  .dl-card canvas{display:block;width:100%;height:auto;border-radius:10px;background:rgba(255,255,255,.05)}
  .dl-card .tall{max-width:300px;margin:0 auto}
  .dl-card button{width:100%;margin-top:auto;justify-content:center}
  .dl-card canvas + button{margin-top:12px}
  .ph-g{display:grid;grid-template-columns:repeat(2,1fr);gap:8px}
  .ph-g a{display:block;aspect-ratio:3/4;border-radius:14px;overflow:hidden;background:var(--bg-soft);border:1px solid var(--line)}
  .ph-g img{width:100%;height:100%;object-fit:cover;display:block}
  .ph-note{margin-top:10px;font-size:12px;color:var(--text-mute)}
  @media (min-width:620px){ .ph-g{grid-template-columns:repeat(4,1fr)} }
  @media (min-width:820px){
    .res-stats{grid-template-columns:repeat(4,1fr)}
    .dl{grid-template-columns:1.6fr 1fr;align-items:start}
  }
</style>
@endpush

@section('content')
<section class="res">
  <div class="wrap">
    <a class="res-back" href="{{ route('gtr.results') }}">← All results</a>

    <div class="res-hero">
      <div class="res-top">
        <div class="res-bib"><small>BIB</small><b>{{ $reg->bib_number }}</b></div>
        <div>
          <div class="res-name">{{ $reg->resultName() }}</div>
          <div class="res-meta">{{ $cat->distance }} · {{ $cat->name }}{{ $reg->resultClub() ? ' · ' . $reg->resultClub() : '' }}</div>
        </div>
      </div>

      @if($finisher)
        <div class="res-time"><small>OFFICIAL TIME</small>{{ $result->gun_time_formatted }}</div>
        <div class="res-stats">
          <div><small>Category Rank</small><b>{{ $result->rank_category }} <span>/ {{ $catTotal }}</span></b></div>
          <div><small>{{ $reg->genderCode() === 'F' ? 'Female' : 'Male' }} Rank</small><b>{{ $genderRank }} <span>/ {{ $genderTotal }}</span></b></div>
          <div><small>Average Pace</small><b>{{ $mmss($pace) }} <span>/km</span></b></div>
          <div><small>{{ $vsTarget !== null ? 'Vs Target ' . intdiv($target, 60) . ':' . str_pad((string) ($target % 60), 2, '0', STR_PAD_LEFT) : ($result->net_time_formatted ? 'Net Time' : 'Finish Time') }}</small>
            <b>@if($vsTarget !== null){{ $vsTarget <= 0 ? '−' : '+' }}{{ $hms(abs($vsTarget)) }}@else{{ $result->net_time_formatted ?? ($result->finish_time ? $result->finish_time->format('H:i:s') : '—') }}@endif</b></div>
        </div>
      @else
        <div class="res-status">{{ strtoupper($result->status) }}</div>
      @endif
    </div>

    @if($splits->count())
      <div class="res-h">Checkpoint Splits</div>
      <div class="sp-t">
        <div class="sp-r"><span>Checkpoint</span><span>KM</span><span class="r">Time</span><span class="r">Split · Pace</span></div>
        @foreach($splits as $p)
          <div class="sp-r">
            <span><b>{{ $p['code'] }}</b><small>{{ $p['name'] }}</small></span>
            <span>{{ rtrim(rtrim(number_format($p['km'], 1), '0'), '.') }}</span>
            <span class="r"><b>{{ $hms($p['elapsed']) }}</b><small>{{ $p['at'] }}</small></span>
            <span class="r"><b>{{ $hms($p['seg']) }}</b><small>{{ $mmss($p['seg_pace']) }} /km</small></span>
          </div>
        @endforeach
      </div>
    @endif

    @if($pva->count())
      <div class="res-h" id="plan">Plan vs Actual</div>
      <p class="pva-sum">
        Your race plan target was <b>{{ intdiv($target, 60) }}:{{ str_pad((string) ($target % 60), 2, '0', STR_PAD_LEFT) }}</b>.
        @if($pva->count() > 1 && $pvaWorst['gain'] > 0)Most time lost on the way to <b>{{ $pvaWorst['name'] }}</b> ({{ $signed($pvaWorst['gain']) }}).@endif
        @if($pva->count() > 1 && $pvaBest['gain'] < 0)Best segment: to <b>{{ $pvaBest['name'] }}</b> ({{ $signed($pvaBest['gain']) }}).@endif
      </p>
      <div class="pva">
        <div class="pva-r"><span>Checkpoint</span><span class="r">Plan</span><span class="r">Actual</span><span class="r">Vs Plan</span></div>
        @foreach($pva as $p)
          @php $w = min(50, abs($p['delta']) / $pvaMax * 50); @endphp
          <div class="pva-r">
            <span><b>{{ $p['code'] }}</b><small>{{ $p['name'] }} · KM {{ rtrim(rtrim(number_format($p['km'], 1), '0'), '.') }}</small></span>
            <span class="r">{{ $hms($p['plan_elapsed']) }}</span>
            <span class="r"><b>{{ $hms($p['elapsed']) }}</b></span>
            <span class="r"><span class="pva-d {{ $p['delta'] <= 0 ? 'ahead' : 'behind' }}">{{ $signed($p['delta']) }}</span>
              <span class="pva-bar"><i style="{{ $p['delta'] <= 0 ? 'right:50%' : 'left:50%' }};width:{{ $w }}%;background:{{ $p['delta'] <= 0 ? '#4ADE80' : '#F87171' }}"></i></span></span>
          </div>
        @endforeach
      </div>
      <p class="ph-note">Green = ahead of plan, red = behind plan. Update your target next year in the Runger App race plan.</p>
    @endif

    @if($ana)
      <div class="res-h" id="analysis">Race Analysis</div>
      <div class="ana-k">
        <div><small>Faster than</small><b>{{ $ana['beat_pct'] ?? '—' }}% <span>of {{ $cat->distance }} finishers</span></b></div>
        <div><small>Places gained / lost</small><b><span class="mv up" style="font-size:20px;margin:0">▲{{ $ana['gained'] }}</span> <span class="mv dn" style="font-size:20px">▼{{ $ana['lost'] }}</span></b></div>
      </div>
      <div class="pva">
        <div class="pva-r"><span>Checkpoint</span><span class="r">Position</span><span class="r">Segment</span><span class="r">Vs Median</span></div>
        @foreach($ana['rows'] as $a)
          @php $vm = $a['median'] ? ($a['seg'] - $a['median']) / $a['median'] * 100 : null; @endphp
          <div class="pva-r">
            <span><b>{{ $a['code'] }}</b><small>{{ $a['name'] }} · KM {{ rtrim(rtrim(number_format($a['km'], 1), '0'), '.') }}</small></span>
            <span class="r"><b>{{ $a['pos'] }}</b>@if($a['move'])<span class="mv {{ $a['move'] > 0 ? 'up' : 'dn' }}">{{ $a['move'] > 0 ? '▲' : '▼' }}{{ abs($a['move']) }}</span>@endif<small>of {{ $a['of'] }}</small></span>
            <span class="r">{{ $hms($a['seg']) }}</span>
            <span class="r">@if($vm !== null)<span class="pva-d {{ $vm <= 0 ? 'ahead' : 'behind' }}">{{ $vm <= 0 ? '−' : '+' }}{{ abs(round($vm)) }}%</span><small>{{ $hms((int) round($a['median'])) }}</small>@else — @endif</span>
          </div>
        @endforeach
      </div>
      <p class="ph-note">Position = order of arrival at each checkpoint among {{ $cat->distance }} runners scanned there. Vs median compares your time on each segment with the median {{ $cat->distance }} finisher (green = faster).</p>
    @endif

    <div class="res-h" id="h2h">Head-to-Head</div>
    <form class="h2h-f" data-h2h>
      <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="6" placeholder="Friend's BIB, e.g. 5043" aria-label="Friend's BIB number" required>
      <button type="submit" class="btn-primary">Compare <span class="arr">→</span></button>
    </form>
    @if(session('compare_error'))<div class="h2h-err">{{ session('compare_error') }}</div>@endif
    <p class="ph-note">Compare your race with a friend checkpoint by checkpoint, then share the link.</p>

    @php $photos = $reg->photos()->get(); @endphp
    @if($photos->count())
      <div class="res-h" id="photos">Your Photos <span style="color:var(--text-mute);font-size:13px">· {{ $photos->count() }}</span></div>
      <div class="ph-g">
        @foreach($photos as $ph)
          <a href="{{ $ph->url }}" target="_blank" rel="noopener"><img src="{{ $ph->thumb_url }}" alt="Photo of {{ $reg->resultName() }}" loading="lazy" referrerpolicy="no-referrer"></a>
        @endforeach
      </div>
      <a class="btn-ghost" href="{{ route('gtr.photos.zip', $reg->bib_number) }}" style="margin-top:12px;width:100%;justify-content:center" onclick="this.textContent='Preparing zip… this can take up to a minute'">↓ Download all photos (zip)</a>
      <p class="ph-note">Tap a photo to view it full size. Photos are matched automatically by BIB number, so some may be missing — <a href="{{ route('gtr.photos', ['bib' => $reg->bib_number]) }}" style="text-decoration:underline">open in the photo gallery</a> or browse all photos.</p>
    @endif

    @if($finisher)
      <div class="res-h" id="cards">E-Certificate &amp; Story Card</div>
      <div class="dl">
        <div class="dl-card">
          <small>E-Certificate · A4 landscape</small>
          <canvas data-card="cert" width="1123" height="794" role="img" aria-label="Finisher e-certificate for {{ $reg->resultName() }}"></canvas>
          <button type="button" class="btn-primary" data-dl="cert" data-name="certificate-gtr2026-{{ $reg->bib_number }}.png">Download E-Certificate <span class="arr">↓</span></button>
        </div>

        <div class="dl-card">
          <small>Instagram Story · 9:16</small>
          <canvas class="tall" data-card="story" width="1080" height="1920" role="img" aria-label="Finisher story card for {{ $reg->resultName() }}"></canvas>
          <button type="button" class="btn-primary" data-dl="story" data-name="story-gtr2026-{{ $reg->bib_number }}.png">Download Story Card <span class="arr">↓</span></button>
        </div>
      </div>
    @endif
  </div>
</section>
@endsection

@if($finisher)
@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Barlow:wght@500;600;700&family=Barlow+Condensed:ital,wght@0,700;0,800;1,900&display=swap" rel="stylesheet">
@endpush
@push('scripts')
<script>window.GTR_CARD = {{ \Illuminate\Support\Js::from($card) }};</script>
<script src="{{ asset('js/gtr-cards.js') }}?v={{ filemtime(public_path('js/gtr-cards.js')) }}"></script>
@endpush
@endif

@push('scripts')
<script>
  document.querySelector('[data-h2h]')?.addEventListener('submit', function (e) {
    e.preventDefault();
    var other = this.querySelector('input').value.replace(/\D+/g, '');
    if (other) location.href = @json(route('gtr.result.compare', [$reg->bib_number, '__B__'])).replace('__B__', other);
  });
</script>
@endpush
