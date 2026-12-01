@extends('layouts.runner-app')
@section('title', __('Jadwal') . ' — Runger')

@php
  // Tanggal dari rundown selalu berbahasa Indonesia ("Jumat, 27 November 2026") → parse lalu tampilkan sesuai locale.
  $todayKey = now('Asia/Makassar')->toDateString();
  $days = collect($timeline)->map(function ($d, $i) {
      $c = rescue(fn () => preg_match('/(\d{1,2}\s+\p{L}+\s+\d{4})/u', $d['date'], $m)
        ? \Carbon\Carbon::createFromLocaleFormat('j F Y', 'id', $m[1]) : null, null, false);
      $chip = $c
        ? ['dow' => mb_strtoupper($c->translatedFormat('D')), 'num' => $c->day, 'month' => $c->translatedFormat('F Y')]
        : ['dow' => __('Hari'), 'num' => $i + 1, 'month' => null];

      return $d + ['chip' => $chip, 'key' => 'd' . $i, 'ymd' => $c?->toDateString(), 'label' => $c ? $c->translatedFormat('l, j F Y') : $d['date']];
  });
  $active = $days->firstWhere('ymd', $todayKey) ?? $days->first();
@endphp

@push('styles')
@verbatim
<style>
  .sc-head{display:flex;align-items:flex-end;justify-content:space-between;gap:10px;margin-bottom:14px}
  .sc-head .sec-title{margin:4px 0 0}
  .sc-days{display:flex;gap:8px;overflow-x:auto;padding:4px 2px 8px;margin:0 -2px 10px;scrollbar-width:none}
  .sc-days::-webkit-scrollbar{display:none}
  .sc-day{position:relative;flex:0 0 auto;width:66px;min-height:76px;padding:9px 0 10px;border-radius:var(--r-sm);border:1px solid var(--line);cursor:pointer;text-align:center;
    font-family:var(--font);background:var(--card);color:var(--text);transition:background .2s,transform .15s,box-shadow .2s}
  .sc-day small{display:block;font-weight:800;font-size:11px;letter-spacing:.1em;color:var(--mute)}
  .sc-day b{display:block;font-size:28px;margin-top:3px}
  .sc-day.on{background:var(--red);border-color:var(--red);color:#fff;box-shadow:0 8px 18px color-mix(in srgb,var(--red) 35%,transparent);transform:skewX(-6deg)}
  .sc-day.on small{color:rgba(255,255,255,.85)}
  .sc-day .flag{position:absolute;top:-6px;right:-4px;padding:2px 6px;border-radius:4px;background:var(--bar);color:#fff;font-weight:800;font-style:italic;font-size:11px;letter-spacing:.04em;line-height:1.2;transform:skewX(-12deg)}
  .sc-date{font-family:var(--display);font-weight:800;font-stretch:112%;font-style:italic;text-transform:uppercase;font-size:15px;color:var(--text);margin:4px 2px 14px;display:flex;align-items:center;gap:10px}
  .sc-date::before{content:'';width:5px;height:16px;border-radius:2px;background:var(--red);transform:skewX(-14deg)}
  .sc-panel{display:none}
  .sc-panel.on{display:block}

  /* timeline */
  .sc-list{position:relative;padding-left:22px}
  .sc-list::before{content:'';position:absolute;left:6px;top:10px;bottom:10px;width:2px;border-radius:2px;background:var(--line)}
  .sc-item{position:relative;padding:14px 16px;margin-bottom:10px;border-radius:var(--r-sm);background:var(--card);border:1px solid var(--line);box-shadow:var(--shadow)}
  .sc-item::before{content:'';position:absolute;left:-21px;top:19px;width:12px;height:12px;border-radius:50%;background:var(--card);border:3px solid var(--mute)}
  .sc-item.mine{border-color:color-mix(in srgb,var(--red) 45%,var(--line))}
  .sc-item.mine::before{border-color:var(--red);background:var(--red)}
  .sc-time{font-size:20px;color:var(--red-fg)}
  .sc-item b{display:block;font-weight:800;font-size:14.5px;line-height:1.35;color:var(--text);margin-top:5px}
  .sc-loc{display:block;font-size:12.5px;color:var(--soft);margin-top:3px}
  .sc-tags{display:flex;flex-wrap:wrap;gap:5px;margin-top:9px}
  .sc-tags i{display:inline-flex;align-items:center;gap:6px;font-style:italic;font-weight:800;font-size:11px;padding:4px 10px;border-radius:999px;background:var(--surface-2);border:1px solid var(--line);color:var(--text)}
  .sc-tags i::before{content:'';width:8px;height:8px;border-radius:50%;background:var(--cc)}
</style>
@endverbatim
@endpush

@section('content')
@if($days->isEmpty())
  <div class="sec-title">{{ __('Jadwal') }}</div>
  <div class="card"><div class="empty">{{ __('Jadwal acara akan diumumkan panitia menjelang race day.') }}</div></div>
@else
  <div class="sc-head">
    <div>
      <div class="eyebrow" data-sc-month>{{ $active['chip']['month'] ?? __('Jadwal Acara') }}</div>
      <h1 class="sec-title">{{ __('Jadwal') }}</h1>
    </div>
  </div>

  <div class="sc-days" role="tablist" aria-label="{{ __('Pilih hari') }}">
    @foreach($days as $d)
      <button type="button" role="tab" aria-selected="{{ $d['key'] === $active['key'] ? 'true' : 'false' }}" @class(['sc-day', 'on' => $d['key'] === $active['key']]) data-sc="{{ $d['key'] }}" data-month="{{ $d['chip']['month'] }}" aria-label="{{ $d['label'] }}">
        <small>{{ $d['chip']['dow'] }}</small><b class="num">{{ $d['chip']['num'] }}</b>@if($d['race'])<span class="flag">RACE</span>@endif
      </button>
    @endforeach
  </div>

  @foreach($days as $d)
    <div @class(['sc-panel', 'on' => $d['key'] === $active['key']]) data-sc-panel="{{ $d['key'] }}" role="tabpanel">
      <div class="sc-date">{{ $d['label'] }}</div>
      <div class="sc-list">
        @foreach($d['items'] as $it)
          @php $mine = ! empty($myCatIds) && ($it['cats'] === [] || array_intersect($it['cats'], $myCatIds)); @endphp
          <div @class(['sc-item', 'mine' => $mine && $it['cats'] !== []])>
            <div class="sc-time num">{{ $it['time'] ?: '—' }}</div>
            <b>{{ $it['activity'] ?: '-' }}</b>
            @if($it['location'])<span class="sc-loc">📍 {{ $it['location'] }}</span>@endif
            @if($it['cats'])
              <div class="sc-tags">
                @foreach($it['cats'] as $cid)
                  @if(isset($cats[$cid]))<i style="--cc:{{ $cats[$cid]['color'] }}">{{ $cats[$cid]['distance'] }}</i>@endif
                @endforeach
              </div>
            @endif
          </div>
        @endforeach
      </div>
    </div>
  @endforeach
@endif
@endsection

@push('scripts')
<script>
  (function () {
    var month = document.querySelector('[data-sc-month]');
    document.querySelectorAll('[data-sc]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        document.querySelectorAll('[data-sc]').forEach(function (b) { b.classList.toggle('on', b === btn); b.setAttribute('aria-selected', String(b === btn)); });
        document.querySelectorAll('[data-sc-panel]').forEach(function (p) { p.classList.toggle('on', p.dataset.scPanel === btn.dataset.sc); });
        if (month && btn.dataset.month) month.textContent = btn.dataset.month;
      });
    });
  })();
</script>
@endpush
