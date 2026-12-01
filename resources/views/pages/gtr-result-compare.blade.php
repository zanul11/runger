@extends('layouts.gtr')

@section('title', 'Head-to-Head: ' . $a->resultName() . ' vs ' . $b->resultName() . ' — Gerung Trail Run 2026')
@section('bodyClass', 'gtr-sub')

@php
  $hms = fn ($s) => $s === null ? '—' : intdiv((int) $s, 3600) . ':' . str_pad((string) intdiv((int) $s % 3600, 60), 2, '0', STR_PAD_LEFT) . ':' . str_pad((string) ((int) $s % 60), 2, '0', STR_PAD_LEFT);
  $gapFmt = fn ($s) => (abs($s) >= 3600 ? $hms(abs($s)) : intdiv((int) abs($s), 60) . ':' . str_pad((string) ((int) abs($s) % 60), 2, '0', STR_PAD_LEFT));
  $ra = $a->result;
  $rb = $b->result;
  $bothFin = $ra->status === 'finisher' && $rb->status === 'finisher' && $ra->gun_time_seconds !== null && $rb->gun_time_seconds !== null;
  $finGap = $bothFin && $a->gtr_category_id === $b->gtr_category_id ? $ra->gun_time_seconds - $rb->gun_time_seconds : null; // negatif = A lebih cepat
  // nama pendek untuk kolom: kata pertama, kecuali terlalu pendek ("I Nyoman" → "I Nyoman")
  $first = function ($r) {
      $w = explode(' ', trim($r->resultName()));
      return mb_strlen($w[0]) <= 2 && isset($w[1]) ? $w[0] . ' ' . $w[1] : $w[0];
  };
  $sameCat = $a->gtr_category_id === $b->gtr_category_id;
  $side = fn ($reg, $res) => [
      'Official Time' => $res->status === 'finisher' ? $res->gun_time_formatted : strtoupper($res->status),
      'Category' => $reg->category?->distance,
      'Category Rank' => $res->status === 'finisher' ? $res->rank_category : '—',
      ($reg->genderCode() === 'F' ? 'Female' : 'Male') . ' Rank' => $res->status === 'finisher' ? ($res->rank_gender ?? '—') : '—',
  ];
  $sa = $side($a, $ra);
  $sb = $side($b, $rb);
@endphp

@push('styles')
<style>
  .h2h{padding:40px 0 64px}
  .h2h-back{display:inline-flex;gap:6px;font-family:'Archivo',sans-serif;font-weight:700;font-size:12px;letter-spacing:.08em;text-transform:uppercase;color:var(--text-soft);margin-bottom:16px}
  .h2h-hero{padding:20px;border-radius:22px;background:radial-gradient(400px 220px at 0% 0%,rgba(229,57,53,.25),transparent 70%),radial-gradient(400px 220px at 100% 100%,rgba(76,125,242,.25),transparent 70%),var(--bg-soft);border:1px solid var(--line)}
  .h2h-k{font-family:'Archivo',sans-serif;font-weight:800;font-size:10px;letter-spacing:.18em;text-transform:uppercase;color:var(--text-mute);text-align:center}
  .h2h-vs{display:grid;grid-template-columns:1fr auto 1fr;gap:10px;align-items:center;margin-top:14px}
  .h2h-p{text-align:center;min-width:0}
  .h2h-p .bib{display:inline-block;padding:6px 10px;border-radius:10px;background:#fff;color:#101010;font-family:'Archivo',sans-serif;font-weight:900;font-size:16px}
  .h2h-p .nm{margin-top:8px;font-family:'Archivo',sans-serif;font-weight:900;font-size:15px;text-transform:uppercase;line-height:1.1;word-break:break-word}
  .h2h-p .t{margin-top:6px;font-family:'Archivo',sans-serif;font-weight:900;font-size:22px;font-variant-numeric:tabular-nums}
  .h2h-p.a .t{color:#FF6B66}
  .h2h-p.b .t{color:#7FA3FF}
  .h2h-mid{font-family:'Archivo',sans-serif;font-weight:900;font-size:22px;color:var(--text-mute)}
  .h2h-res{margin-top:16px;padding:12px 14px;border-radius:14px;background:rgba(255,255,255,.06);text-align:center;font-size:14px;line-height:1.5}
  .h2h-res b{font-family:'Archivo',sans-serif;font-weight:900}
  .h2h-h{scroll-margin-top:90px;font-family:'Archivo',sans-serif;font-weight:900;font-size:17px;text-transform:uppercase;margin:28px 0 12px}
  .h2h-t{border:1px solid var(--line);border-radius:16px;overflow:hidden}
  .h2h-r{display:grid;grid-template-columns:1fr 1.2fr 1fr;gap:8px;align-items:center;padding:11px 14px;border-top:1px solid var(--line);font-size:13.5px;font-variant-numeric:tabular-nums}
  .h2h-r:first-child{border-top:none;background:var(--bg-soft);font-family:'Archivo',sans-serif;font-weight:800;font-size:10px;letter-spacing:.12em;text-transform:uppercase;color:var(--text-mute)}
  .h2h-r > :first-child{text-align:left}
  .h2h-r > :nth-child(2){text-align:center}
  .h2h-r > :last-child{text-align:right}
  .h2h-r b{font-family:'Archivo',sans-serif;font-weight:800}
  .h2h-r small{display:block;color:var(--text-mute);font-size:11px}
  .h2h-r .win{font-family:'Archivo',sans-serif;font-weight:900}
  .h2h-r .win.a{color:#FF6B66}
  .h2h-r .win.b{color:#7FA3FF}
  .h2h-note{margin-top:10px;font-size:12px;color:var(--text-mute)}
  .h2h-acts{display:flex;flex-wrap:wrap;gap:8px;margin-top:22px}
  .h2h-acts a,.h2h-acts button{flex:1 1 140px;justify-content:center}
</style>
@endpush

@section('content')
<section class="h2h">
  <div class="wrap">
    <a class="h2h-back" href="{{ route('gtr.result', $a->bib_number) }}">← {{ $a->resultName() }}</a>

    <div class="h2h-hero">
      <div class="h2h-k">Head-to-Head · Gerung Trail Run 2026</div>
      <div class="h2h-vs">
        <div class="h2h-p a">
          <span class="bib">{{ $a->bib_number }}</span>
          <div class="nm">{{ $a->resultName() }}</div>
          <div class="t">{{ $sa['Official Time'] }}</div>
        </div>
        <div class="h2h-mid">VS</div>
        <div class="h2h-p b">
          <span class="bib">{{ $b->bib_number }}</span>
          <div class="nm">{{ $b->resultName() }}</div>
          <div class="t">{{ $sb['Official Time'] }}</div>
        </div>
      </div>
      <div class="h2h-res">
        @if($finGap === 0)
          Dead heat — exactly the same official time!
        @elseif($finGap !== null)
          <b>{{ $finGap < 0 ? $a->resultName() : $b->resultName() }}</b> finished <b>{{ $gapFmt($finGap) }}</b> ahead.
        @elseif(! $sameCat)
          Different categories: {{ $a->category?->distance }} vs {{ $b->category?->distance }}.
        @elseif($ra->status === 'finisher' || $rb->status === 'finisher')
          Only <b>{{ $ra->status === 'finisher' ? $a->resultName() : $b->resultName() }}</b> reached the finish line.
        @else
          Neither runner reached the finish line.
        @endif
      </div>
    </div>

    <div class="h2h-h">Summary</div>
    <div class="h2h-t">
      <div class="h2h-r"><span>{{ $first($a) }}</span><span></span><span>{{ $first($b) }}</span></div>
      @foreach(array_keys($sa) as $i => $k)
        <div class="h2h-r"><b>{{ $sa[$k] }}</b><small>{{ $k === array_keys($sb)[$i] ? $k : $k . ' / ' . array_keys($sb)[$i] }}</small><b>{{ array_values($sb)[$i] }}</b></div>
      @endforeach
    </div>

    @if($rows)
      <div class="h2h-h">Checkpoint by Checkpoint</div>
      <div class="h2h-t">
        <div class="h2h-r"><span>{{ $first($a) }}</span><span>Checkpoint · Gap</span><span>{{ $first($b) }}</span></div>
        @foreach($rows as $r)
          <div class="h2h-r">
            <b>{{ $hms($r['el']) }}</b>
            <span><b>{{ $r['code'] }}</b> · KM {{ rtrim(rtrim(number_format($r['km'], 1), '0'), '.') }}
              <small>
                @if($r['gap'] === 0)
                  level
                @else
                  <span class="win {{ $r['gap'] < 0 ? 'a' : 'b' }}">{{ $first($r['gap'] < 0 ? $a : $b) }} +{{ $gapFmt($r['gap']) }}</span>
                @endif
              </small></span>
            <b>{{ $hms($r['el_b']) }}</b>
          </div>
        @endforeach
      </div>
      <p class="h2h-note">Times are measured from each runner's own start. The gap shows who was ahead at that checkpoint and by how much.</p>
    @elseif(! $sameCat)
      <p class="h2h-note">These runners raced different categories, so only the summary is compared.</p>
    @endif

    <div class="h2h-acts">
      <button type="button" class="btn-primary" data-share>Share <span class="arr">↗</span></button>
      <a class="btn-ghost" href="{{ route('gtr.result.compare', [$b->bib_number, $a->bib_number]) }}">Swap sides ⇄</a>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
  document.querySelector('[data-share]')?.addEventListener('click', function () {
    var data = { title: document.title, url: location.href };
    if (navigator.share) { navigator.share(data).catch(function () {}); return; }
    navigator.clipboard && navigator.clipboard.writeText(location.href);
    this.textContent = '✓ Link copied';
  });
</script>
@endpush
