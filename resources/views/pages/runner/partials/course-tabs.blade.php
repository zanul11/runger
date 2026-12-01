{{--
  Tab rute kategori: Course Map (+ pos & race plan), Rundown, Gear, GPX. Dipakai halaman kategori & tab Race.
  Param: $cat (GtrCategory), $registration (GtrRegistration|null), $tabs (subset/urutan: map, rundown, gear, gpx).
--}}
@php
  $tabs = $tabs ?? ['map', 'rundown', 'gear', 'gpx'];
  $tabIcons = [
    'map' => [__('Rute'), '<polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"/><line x1="8" y1="2" x2="8" y2="18"/><line x1="16" y1="6" x2="16" y2="22"/>'],
    'rundown' => ['Rundown', '<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>'],
    'gear' => ['Gear', '<path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>'],
    'gpx' => ['GPX', '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>'],
  ];
@endphp

@once
@push('styles')
@verbatim
<style>
  .cd-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:48px;padding:12px 20px;border-radius:var(--r-sm);background:var(--red);color:#fff;
    font-family:var(--display);font-weight:800;font-stretch:110%;font-style:italic;font-size:14px;letter-spacing:.02em;text-transform:uppercase;white-space:nowrap;box-shadow:0 8px 18px color-mix(in srgb,var(--red) 30%,transparent)}
  .cd-btn.done{background:var(--ok-bg);color:var(--ok-fg);box-shadow:none;border:1px solid var(--ok-bd)}

  /* tabs */
  .cd-tabs{display:grid;grid-template-columns:repeat(var(--n,4),1fr);gap:4px;padding:4px;margin:0 0 12px;border-radius:18px;background:var(--card);border:1px solid var(--line);box-shadow:var(--shadow)}
  .cd-tab{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:4px;min-height:56px;padding:8px 4px;border-radius:14px;border:none;background:none;
    font-family:var(--display);font-weight:800;font-stretch:110%;font-style:italic;text-transform:uppercase;font-size:12px;letter-spacing:.02em;color:var(--soft);cursor:pointer;white-space:nowrap;transition:background .2s,color .2s}
  .cd-tab svg{width:19px;height:19px}
  .cd-tab.active{background:var(--bar);color:#fff}
  .cd-tab.active svg{color:#FF8A80}
  .cd-panel{display:none;background:var(--card);border:1px solid var(--line);border-radius:var(--r);padding:14px;color:var(--text);box-shadow:var(--shadow);overflow:hidden}
  .cd-panel.active{display:block}

  /* dipakai partial course map */
  .tab-note{display:flex;align-items:center;gap:8px;font-size:12px;color:var(--mute);margin-top:14px}
  .tab-note::before{content:'';width:6px;height:6px;border-radius:1px;background:var(--red);transform:skewX(-14deg);flex-shrink:0}
  .tab-img{width:100%;max-height:240px;object-fit:cover;border-radius:var(--r-sm);display:block}
  .cd-panel .sec-head h3{font-size:15px}

  /* course map (partial gtr-course) — permukaan terang diikat ke token tema. Panel gelap (peta, elevasi, plan) tetap gelap. */
  .cd-panel .sec-head h3{font-family:var(--display);font-stretch:112%;font-style:italic;color:var(--text)}
  .cd-panel .sec-head span,.cd-panel .pt-km,.cd-panel .poi-tx small,.cd-panel .pl-sub,.cd-panel .pl-el,.cd-panel .sp-time small{color:var(--mute)}
  .cd-panel .gpx-lock{background:var(--surface-2);border-color:var(--line);color:var(--mute)}
  .cd-panel .pt-card,.cd-panel .poi-item,.cd-panel .pl-stop{background:var(--surface-2);border-color:var(--line);color:var(--text)}
  .cd-panel .pt-card{border-left-color:var(--pc)}
  .cd-panel .pt-card:hover,.cd-panel .pt-card.on,.cd-panel .poi-item:hover{background:var(--card);border-color:var(--line);box-shadow:var(--shadow)}
  .cd-panel .pt-card:hover,.cd-panel .pt-card.on{border-left-color:var(--pc)}
  .cd-panel .pt-code{color:color-mix(in srgb,var(--pc) 55%,var(--text))}
  .cd-panel .pt-row,.cd-panel .poi-note,.cd-panel .pl-seg-in{color:var(--soft)}
  .cd-panel .pt-row svg{color:var(--mute)}
  .cd-panel .pt-row.cut{color:var(--err-fg)}
  .cd-panel .pt-row.cut svg{color:var(--red-fg)}
  .cd-panel .pt-fac span{background:var(--card);border-color:var(--line);color:var(--text)}
  .cd-panel .pt-note{background:var(--card);border-color:var(--line);color:var(--soft)}
  .cd-panel .poi-item.hz{background:var(--warn-bg);border-color:var(--warn-bd)}
  .cd-panel .poi-ic{background:var(--card)}
  .cd-panel .sp-hz span{background:var(--warn-bg);border-color:var(--warn-bd);color:var(--warn-fg)}
  .cd-panel .pl-name,.cd-panel .pl-eta,.cd-panel .pl-dur,.cd-panel .pl-seg-in b,.cd-panel .sp-km,.cd-panel .sp-pace b,.cd-panel .sp-time b{color:var(--text)}
  .cd-panel .pl-eta{font-stretch:115%;font-style:italic}
  .cd-panel .pl-cot.ok{background:var(--ok-bg);color:var(--ok-fg)}
  .cd-panel .pl-cot.warn{background:var(--warn-bg);color:var(--warn-fg)}
  .cd-panel .pl-cot.bad{background:var(--err-bg);color:var(--err-fg)}
  .cd-panel .pl-seg{border-left-color:var(--line)}
  .cd-panel .pl-seg .up,.cd-panel .sp-ele .up{color:var(--red-fg)}
  .cd-panel .pl-seg .dn,.cd-panel .sp-ele .dn{color:var(--link)}
  .cd-panel .pl-tag{background:var(--surface-3);color:var(--soft)}
  .cd-panel .pl-tag.hard{background:var(--err-bg);color:var(--err-fg)}
  .cd-panel .pl-tag.mid{background:var(--warn-bg);color:var(--warn-fg)}
  .cd-panel .pl-tag.down{background:var(--info-bg);color:var(--info-fg)}
  .cd-panel .plan-tabs{background:var(--surface-2)}
  .cd-panel .plan-tabs button{min-height:44px;color:var(--soft)}
  .cd-panel .plan-tabs button.on{background:var(--bar);color:#fff}
  .cd-panel .split{border-color:var(--line)}
  .cd-panel .sp-row{border-top-color:var(--line);color:var(--soft)}
  .cd-panel .sp-head,.cd-panel .sp-row.has-pt{background:var(--surface-2)}
  .cd-panel .sp-head{color:var(--mute)}
  .cd-panel .sp-bar{background:var(--surface-3)}
  .cd-panel .ws-chip{background:var(--surface-2);border-color:var(--line);color:var(--text)}

  /* rundown */
  .rd{position:relative;display:flex;flex-direction:column;gap:8px;padding-left:20px}
  .rd::before{content:'';position:absolute;left:5px;top:10px;bottom:10px;width:2px;background:linear-gradient(180deg,var(--red),var(--line))}
  .rd-row{position:relative;padding:11px 13px;border-radius:var(--r-sm);background:var(--surface-2);border:1px solid var(--line)}
  .rd-row::before{content:'';position:absolute;left:-20px;top:15px;width:11px;height:11px;border-radius:50%;background:var(--card);border:3px solid var(--red)}
  .rd-t{display:flex;gap:8px;align-items:baseline;flex-wrap:wrap}
  .rd-t b{font-family:var(--display);font-weight:900;font-stretch:115%;font-style:italic;font-size:18px;color:var(--red-fg)}
  .rd-t span{font-weight:700;font-size:11px;letter-spacing:.06em;text-transform:uppercase;color:var(--mute)}
  .rd-a{font-size:13.5px;font-weight:600;margin-top:2px}
  .rd-l{font-size:12px;color:var(--mute);margin-top:2px}

  /* gear */
  .gr{display:flex;flex-direction:column;gap:8px}
  .gr-head{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:10px;font-size:12.5px;color:var(--soft);font-weight:600}
  .gr-head b{font-family:var(--display);font-weight:900;font-stretch:112%;font-style:italic;font-size:15px;color:var(--text);white-space:nowrap}
  .gr label{display:flex;gap:11px;align-items:center;min-height:48px;padding:10px 13px;border-radius:var(--r-sm);background:var(--surface-2);border:1px solid var(--line);font-size:13.5px;font-weight:600;cursor:pointer}
  .gr input{position:absolute;opacity:0;pointer-events:none}
  .gr-box{width:26px;height:26px;border-radius:9px;border:2px solid var(--mute);background:var(--card);display:grid;place-items:center;flex-shrink:0;color:transparent}
  .gr-box svg{width:15px;height:15px}
  .gr input:checked + .gr-box{background:var(--ok-fg);border-color:var(--ok-fg);color:var(--card)}
  .gr input:focus-visible + .gr-box{outline:3px solid var(--blue-bright);outline-offset:2px}
  .gr-sub{margin:20px 0 8px;font-size:12px;font-weight:800;letter-spacing:.06em;font-style:italic;text-transform:uppercase;color:var(--soft)}
  .gr-sub small{font-weight:600;font-style:normal;text-transform:none;letter-spacing:0;color:var(--mute);margin-left:4px}
  .gr-opt{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:6px}
  .gr-opt li{padding:10px 13px 10px 30px;border-radius:var(--r-sm);border:1px dashed var(--line);font-size:13.5px;font-weight:600;color:var(--soft);position:relative}
  .gr-opt li::before{content:'+';position:absolute;left:13px;color:var(--mute);font-weight:800}
  .gr label:has(input:checked){background:var(--ok-bg);border-color:var(--ok-bd)}

  /* gpx */
  .gx{display:flex;flex-direction:column;gap:14px;align-items:flex-start}
  .gx-file{display:flex;align-items:center;gap:12px;min-width:0}
  .gx-ic{position:relative;overflow:hidden;width:48px;height:56px;flex-shrink:0;border-radius:12px;display:grid;place-items:center;background:var(--bar);color:#fff;font-family:var(--display);font-weight:900;font-stretch:112%;font-style:italic;font-size:12px}
  .gx-ic::after{content:'';position:absolute;right:-8px;top:-6px;width:14px;height:130%;background:var(--red);transform:skewX(-18deg)}
  .gx-file b{display:block;font-weight:800;font-size:14.5px}
  .gx-file small{font-size:12px;color:var(--mute)}
  .gx-lock{display:inline-flex;align-items:center;gap:7px;min-height:44px;padding:10px 16px;border-radius:999px;background:var(--surface-2);border:1px solid var(--line);font-weight:700;font-size:12px;color:var(--soft)}
  .gx-lock svg{width:15px;height:15px;flex-shrink:0}
  .cd-panel .empty{font-size:13px;color:var(--mute);text-align:left;padding:4px 0}
</style>
@endverbatim
@endpush
@endonce

<div class="cd-tabs" id="cd-tabs" role="tablist" style="--n:{{ count($tabs) }}">
  @foreach($tabs as $i => $key)
    <button type="button" @class(['cd-tab', 'active' => $i === 0]) data-tab="{{ $key }}" role="tab" aria-selected="{{ $i === 0 ? 'true' : 'false' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">{!! $tabIcons[$key][1] !!}</svg>{{ $tabIcons[$key][0] }}</button>
  @endforeach
</div>

@foreach($tabs as $i => $key)
  <div @class(['cd-panel', 'active' => $i === 0]) data-panel="{{ $key }}">
    @if($key === 'map')
      @include('pages.partials.gtr-course', ['cat' => $cat, 'variant' => 'app', 'registration' => $registration ?? null])
    @elseif($key === 'rundown')
      @if(!empty($cat->rundown))
        <div class="rd">
          @foreach($cat->rundown as $row)
            <div class="rd-row">
              <div class="rd-t"><b>{{ $row['time'] ?? '' }}</b>@if(!empty($row['date']))<span>{{ $row['date'] }}</span>@endif</div>
              <div class="rd-a">{{ $row['activity'] ?? '' }}</div>
              @if(!empty($row['location']))<div class="rd-l">📍 {{ $row['location'] }}</div>@endif
            </div>
          @endforeach
        </div>
      @else
        <p class="empty">{{ __('Rundown acara akan diumumkan menjelang race day.') }}</p>
      @endif
    @elseif($key === 'gear')
      @if(!empty($cat->mandatory_gear))
        <div class="gr-head"><span>{{ __('Centang yang sudah siap') }}</span><b data-gear-count></b></div>
        <div class="gr" data-gear="gtr-gear-{{ $cat->id }}">
          @foreach($cat->mandatory_gear as $gi => $item)
            <label><input type="checkbox" value="{{ $gi }}"><span class="gr-box"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>{{ $item }}</label>
          @endforeach
        </div>
        @if(!empty($cat->recommended_gear))
          <div class="gr-sub">{{ __('Opsional / Recommended') }} <small>{{ __('disarankan, tidak wajib') }}</small></div>
          <ul class="gr-opt">
            @foreach($cat->recommended_gear as $item)
              <li>{{ $item }}</li>
            @endforeach
          </ul>
        @endif
      @else
        <p class="empty">{{ __('Daftar mandatory gear akan diumumkan menjelang race day.') }}</p>
      @endif
    @elseif($key === 'gpx')
      <div class="gx">
        <div class="gx-file">
          <span class="gx-ic">GPX</span>
          <div>
            <b>{{ $cat->name }} · {{ $cat->distance }}</b>
            <small>{{ $cat->canDownloadGpx() ? __('Untuk GPS / smartwatch kamu.') : __('Akan bisa diunduh setelah dibuka panitia.') }}</small>
          </div>
        </div>
        @if($cat->canDownloadGpx())
          <a class="cd-btn" href="{{ route('gtr.category.gpx', $cat->slug) }}">{{ __('Download GPX') }} ↓</a>
        @elseif($cat->gpx_file)
          <span class="gx-lock"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>{{ __('Download GPX belum dibuka panitia') }}</span>
        @else
          <p class="empty">{{ __('File GPX belum tersedia — segera diunggah panitia.') }}</p>
        @endif
      </div>
    @endif
  </div>
@endforeach

@once
@push('scripts')
<script>
  (function () {
    var tabs = document.querySelectorAll('#cd-tabs .cd-tab');
    var panels = document.querySelectorAll('.cd-panel');
    var show = function (key) {
      tabs.forEach(function (b) { b.classList.toggle('active', b.dataset.tab === key); b.setAttribute('aria-selected', b.dataset.tab === key); });
      panels.forEach(function (p) { p.classList.toggle('active', p.dataset.panel === key); });
      if (key === 'map' && window._gtrMap) setTimeout(function () { window._gtrMap.invalidateSize(); }, 80);
    };
    tabs.forEach(function (btn) { btn.addEventListener('click', function () { show(btn.dataset.tab); }); });
    // Quick access Home: /race#gear dst. membuka tab yang sesuai.
    var hash = (location.hash || '').slice(1);
    if (hash && document.querySelector('#cd-tabs [data-tab="' + hash + '"]')) {
      show(hash);
      document.getElementById('cd-tabs').scrollIntoView({ block: 'start' });
    }

    // checklist gear — tersimpan di HP (localStorage)
    var gear = document.querySelector('[data-gear]');
    if (gear) {
      var key = gear.dataset.gear, saved = [];
      try { saved = JSON.parse(localStorage.getItem(key) || '[]'); } catch (e) {}
      var boxes = gear.querySelectorAll('input'), count = document.querySelector('[data-gear-count]');
      var sync = function () {
        var on = [].filter.call(boxes, function (b) { return b.checked; }).map(function (b) { return b.value; });
        count.textContent = on.length + ' / ' + boxes.length + (on.length === boxes.length ? ' ✓ ' + @json(__('siap')) : '');
        try { localStorage.setItem(key, JSON.stringify(on)); } catch (e) {}
      };
      boxes.forEach(function (b) { b.checked = saved.indexOf(b.value) !== -1; b.addEventListener('change', sync); });
      sync();
    }
  })();
</script>
@endpush
@endonce
