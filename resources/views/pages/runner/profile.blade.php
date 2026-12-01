@extends('layouts.runner-app')
@section('title', __('Profil') . ' — ' . __('Akun Peserta') . ' GTR')
@section('app-title', __('Profil'))

@push('styles')
@verbatim
<style>
  /* header profil: kartu hero gelap */
  .prof-hero{padding:20px 18px 18px}
  .prof-id{display:flex;align-items:center;gap:14px;min-width:0;padding-right:56px}
  .prof-av{flex-shrink:0;width:64px;height:64px;border-radius:18px;background:var(--red);display:grid;place-items:center;transform:skewX(-8deg);box-shadow:0 10px 24px rgba(0,0,0,.35)}
  .prof-av span{transform:skewX(8deg);font-family:var(--display);font-weight:900;font-stretch:118%;font-style:italic;font-size:32px;color:#fff;line-height:1}
  .prof-id > div{min-width:0}
  .prof-hero .eyebrow{color:rgba(255,255,255,.75)}
  .prof-name{font-family:var(--display);font-weight:900;font-stretch:112%;font-style:italic;text-transform:uppercase;font-size:24px;line-height:1.02;letter-spacing:-.01em;margin-top:4px;overflow-wrap:anywhere}
  .prof-email{font-size:13px;margin-top:5px;overflow-wrap:anywhere}
  .prof-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-top:18px}
  .prof-stats div{padding:11px 8px 9px;border-radius:var(--r-sm);background:rgba(14,16,22,.55);border:1px solid rgba(255,255,255,.14);backdrop-filter:blur(4px);text-align:center;min-width:0}
  .prof-stats .num{display:block;font-size:26px;color:#fff}
  .prof-stats .num small{font-size:14px;color:rgba(255,255,255,.72)}
  .prof-stats span{display:block;margin-top:4px;font-size:11px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:rgba(255,255,255,.75);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}

  /* baris menu (transaksi, pengaturan) */
  .rl{display:flex;align-items:center;gap:14px;width:100%;min-height:64px;text-align:left;font:inherit;color:var(--text);cursor:pointer}
  .rl-ic{flex-shrink:0;width:44px;height:44px;border-radius:13px;display:grid;place-items:center;background:color-mix(in srgb,var(--red) 13%,transparent);color:var(--red-fg)}
  .rl-ic svg{width:21px;height:21px}
  .rl-b{flex:1;min-width:0}
  .rl-b > b{display:block;font-family:var(--display);font-weight:800;font-stretch:110%;font-style:italic;text-transform:uppercase;font-size:15px}
  .rl-b .s{display:block;font-size:12.5px;color:var(--soft);margin-top:3px}
  .rl-b .s em{font-style:normal;color:var(--warn-fg);font-weight:700}
  .rl-b .pr{display:flex;justify-content:space-between;gap:10px;font-size:13px;color:var(--soft);margin-top:5px}
  .rl-b .pr em{font-style:normal;font-weight:700;color:var(--text)}
  .rl .arr{flex-shrink:0;width:32px;height:32px;border-radius:50%;display:grid;place-items:center;background:var(--surface-2);color:var(--text);font-weight:800}

  /* riwayat race */
  .pbs{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:6px}
  .pb{display:flex;flex-direction:column;padding:9px 13px;border-radius:var(--r-sm);background:color-mix(in srgb,var(--link) 11%,transparent);border:1px solid color-mix(in srgb,var(--link) 25%,transparent)}
  .pb small{font-weight:800;font-size:11px;letter-spacing:.08em;text-transform:uppercase;color:var(--link)}
  .pb .num{font-size:22px;color:var(--text);margin-top:3px}
  .hs{display:flex;justify-content:space-between;align-items:center;gap:10px;min-height:56px;padding:12px 0;border-bottom:1px solid var(--line)}
  .hs:last-child{border-bottom:none}
  .hs b{display:block;font-size:14px;font-weight:800}
  .hs span.s{display:block;font-size:12px;color:var(--soft);margin-top:2px}
  .hs .t{flex-shrink:0;text-align:right}
  .hs .t .num{font-size:20px}
  .hs .t small{display:block;font-size:11px;font-weight:700;color:var(--mute);margin-top:3px}

  /* badge */
  .bd-sum{display:flex;align-items:baseline;gap:8px;flex-wrap:wrap;font-size:13px;color:var(--soft);margin:-4px 0 12px}
  .bd-sum .num{font-size:30px;color:var(--text)}
  .bd-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:8px}
  .bd{padding:12px 6px 10px;border-radius:var(--r-sm);text-align:center;background:var(--surface-2);border:1px solid var(--line);min-width:0}
  .bd .i{font-size:26px;line-height:1}
  .bd b{display:block;margin-top:7px;font-family:var(--display);font-weight:800;font-stretch:108%;font-style:italic;text-transform:uppercase;font-size:12px;color:var(--text);line-height:1.15;overflow-wrap:break-word}
  .bd small{display:block;margin-top:4px;font-size:11px;color:var(--mute);line-height:1.3;overflow-wrap:anywhere}
  .bd.on{background:color-mix(in srgb,var(--warn-fg) 13%,var(--card));border-color:var(--warn-bd)}
  .bd.on small{color:var(--soft)}
  .bd.off .i{filter:grayscale(1);opacity:.35}
  .bd.off b{color:var(--mute)}
  @media (max-width:370px){.bd-grid{grid-template-columns:repeat(2,1fr)}.prof-stats span{white-space:normal;letter-spacing:.02em}.prof-stats .num{font-size:22px}}

  /* ganti password */
  .fld{margin-bottom:14px}
  .fld > label{display:block;font-weight:700;font-size:13px;margin-bottom:7px;color:var(--soft)}
  .pwd-wrap{position:relative}
  .pwd-wrap .inp{padding-right:52px}
  .pwd-toggle{position:absolute;right:2px;top:50%;transform:translateY(-50%);width:44px;height:44px;background:none;border:none;color:var(--mute);cursor:pointer;display:grid;place-items:center}
  .pwd-toggle:hover{color:var(--link)}
  .pwd-toggle svg{width:19px;height:19px}
  .pwd-toggle .eye-off{display:none}
  .pwd-toggle.show .eye-on{display:none}
  .pwd-toggle.show .eye-off{display:block}
  .err{color:var(--err-fg);font-size:12.5px;font-weight:600;margin-top:6px}
  .pw-hint{color:var(--mute);font-size:12.5px;margin:0 0 14px}
  .btn-logout{width:100%;min-height:50px;margin-top:6px;background:transparent;border:1.5px solid color-mix(in srgb,var(--red-fg) 45%,transparent);color:var(--red-fg);font-family:var(--display);font-weight:800;font-stretch:110%;font-style:italic;text-transform:uppercase;font-size:14px;letter-spacing:.02em;border-radius:var(--r-sm);cursor:pointer;transition:background .2s}
  .btn-logout:hover{background:color-mix(in srgb,var(--red) 10%,transparent)}
</style>
@endverbatim
@endpush

@section('content')
<div class="card-hero prof-hero">
  <div class="prof-id">
    <div class="prof-av" aria-hidden="true"><span>{{ strtoupper(substr($runner->first_name, 0, 1)) }}</span></div>
    <div>
      <div class="eyebrow">{{ __('Akun Peserta') }}</div>
      <div class="prof-name">{{ $runner->full_name }}</div>
      <div class="prof-email soft">{{ $runner->email }}</div>
    </div>
  </div>
  <div class="prof-stats">
    <div><b class="num">{{ $stats['earned'] }}<small>/{{ count($stats['badges']) }}</small></b><span>Badge</span></div>
    <div><b class="num">{{ count($stats['history']) }}</b><span>Race</span></div>
    <div><b class="num">{{ $trxCount }}</b><span>{{ __('Pendaftaran') }}</span></div>
  </div>
</div>

<a class="card rl" href="{{ route('gtr.account.transaction') }}">
  <span class="rl-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/></svg></span>
  <span class="rl-b">
    <b>{{ __('Riwayat Transaksi') }}</b>
    <span class="s">{{ __(':n pendaftaran', ['n' => $trxCount]) }} @if($trxPending)· <em>{{ __(':n menunggu pembayaran', ['n' => $trxPending]) }}</em>@endif</span>
  </span>
  <span class="arr" aria-hidden="true">→</span>
</a>

<button type="button" class="card rl" data-open-prefs>
  <span class="rl-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M1 14h6M9 8h6M17 16h6"/></svg></span>
  <span class="rl-b">
    <b>{{ __('Pengaturan') }}</b>
    <span class="pr"><span>{{ __('Tampilan') }}</span><em data-theme-label>{{ __('Otomatis') }}</em></span>
    <span class="pr"><span>{{ __('Bahasa') }}</span><em>{{ app()->getLocale() === 'en' ? 'English' : 'Indonesia' }}</em></span>
  </span>
  <span class="arr" aria-hidden="true">→</span>
</button>

@if($stats['history'])
  <div class="card">
    <div class="card-h">{{ __('Riwayat Race') }}</div>
    @if($stats['pbs'])
      <div class="pbs">
        @foreach($stats['pbs'] as $dist => $pb)<div class="pb"><small>PB {{ $dist }}</small><span class="num">{{ $pb['time'] }}</span></div>@endforeach
      </div>
    @endif
    @foreach($stats['history'] as $h)
      <a class="hs" href="{{ route('gtr.result', [$h['reg']->bib_number, 'app' => 1]) }}">
        <div><b>{{ $h['event'] }}</b><span class="s">{{ $h['reg']->category->distance ?? '' }} · BIB {{ $h['reg']->bib_number }}</span></div>
        <div class="t"><span class="num">{{ $h['finisher'] ? $h['result']->gun_time_formatted : strtoupper($h['result']->status) }}</span>
          @if($h['finisher'])<small>{{ __('#:rank kategori', ['rank' => $h['result']->rank_category]) }}</small>@endif</div>
      </a>
    @endforeach
  </div>
@endif

<div class="card">
  <div class="card-h">Badge</div>
  <p class="bd-sum"><span class="num">{{ $stats['earned'] }}/{{ count($stats['badges']) }}</span><span>{{ __('badge didapat') }}{{ $stats['earned'] < count($stats['badges']) ? ' · ' . __('sisanya bisa dikejar di edisi berikutnya!') : ' · ' . __('lengkap!') }}</span></p>
  <div class="bd-grid">
    @foreach($stats['badges'] as $b)
      <div @class(['bd', 'on' => $b['earned'], 'off' => ! $b['earned']]) title="{{ __($b['rule']) }}">
        <div class="i">{{ $b['icon'] }}</div>
        <b>{{ $b['title'] }}</b>
        <small>{{ $b['earned'] ? $b['from'] : __($b['rule']) }}</small>
      </div>
    @endforeach
  </div>
</div>

<div class="card">
  <div class="card-h">{{ __('Data Diri') }}</div>
  <div class="kv"><span class="k">{{ __('No. HP') }}</span><span class="v">{{ $runner->phone ? $runner->phone_country . ' ' . $runner->phone : '-' }}</span></div>
  <div class="kv"><span class="k">{{ __('Kewarganegaraan') }}</span><span class="v">{{ $runner->nationality ?: '-' }}</span></div>
  <div class="kv"><span class="k">{{ __('Tanggal Lahir') }}</span><span class="v">{{ optional($runner->birthdate)->translatedFormat('d M Y') ?: '-' }}</span></div>
  <div class="kv"><span class="k">{{ __('Jenis Kelamin') }}</span><span class="v">{{ $runner->gender === 'male' ? __('Laki-laki') : ($runner->gender === 'female' ? __('Perempuan') : '-') }}</span></div>
  <div class="kv"><span class="k">{{ __('Alamat') }}</span><span class="v">{{ $runner->address ?: '-' }}</span></div>
</div>

@include('pages.runner.partials.install-card', ['variant' => 'card'])

<div class="card" id="ganti-password">
  <div class="card-h">{{ __('Ganti Password') }}</div>
  <p class="sec-sub" style="margin:-6px 0 14px">{{ __('Masukkan password lama, lalu buat password baru.') }}</p>
  <form method="POST" action="{{ route('gtr.account.password') }}">
  @csrf
  @method('PUT')
  <div class="fld">
    <label for="current_password">{{ __('Password Lama') }}</label>
    <div class="pwd-wrap">
      <input class="inp" type="password" id="current_password" name="current_password" placeholder="{{ __('Password saat ini') }}" autocomplete="current-password" required>
      <button type="button" class="pwd-toggle" data-target="current_password" aria-label="{{ __('Lihat password') }}">
        <svg class="eye-on" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"/></svg>
        <svg class="eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
      </button>
    </div>
    @error('current_password', 'password')<div class="err">{{ $message }}</div>@enderror
  </div>
  <div class="fld">
    <label for="password">{{ __('Password Baru') }}</label>
    <div class="pwd-wrap">
      <input class="inp" type="password" id="password" name="password" placeholder="{{ __('Password baru') }}" autocomplete="new-password" required>
      <button type="button" class="pwd-toggle" data-target="password" aria-label="{{ __('Lihat password') }}">
        <svg class="eye-on" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"/></svg>
        <svg class="eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
      </button>
    </div>
    @error('password', 'password')<div class="err">{{ $message }}</div>@enderror
  </div>
  <div class="fld">
    <label for="password_confirmation">{{ __('Konfirmasi Password Baru') }}</label>
    <div class="pwd-wrap">
      <input class="inp" type="password" id="password_confirmation" name="password_confirmation" placeholder="{{ __('Ulangi password baru') }}" autocomplete="new-password" required>
      <button type="button" class="pwd-toggle" data-target="password_confirmation" aria-label="{{ __('Lihat password') }}">
        <svg class="eye-on" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"/></svg>
        <svg class="eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
      </button>
    </div>
  </div>
  <p class="pw-hint">{{ __('Minimal 8 karakter, ada huruf besar & kecil, dan angka.') }}</p>
  <button type="submit" class="btn-blue block">{{ __('Simpan Password') }}</button>
  </form>
</div>

<form method="POST" action="{{ route('gtr.logout') }}">
  @csrf
  <button type="submit" class="btn-logout">{{ __('Keluar dari Akun') }}</button>
</form>

@push('scripts')
<script>
  @if($errors->password->any())
  document.getElementById('ganti-password').scrollIntoView({block: 'start'});
  @endif
  document.querySelectorAll('.pwd-toggle').forEach(btn => {
    btn.addEventListener('click', () => {
      const inp = document.getElementById(btn.dataset.target);
      if(inp) inp.type = inp.type === 'password' ? 'text' : 'password';
      btn.classList.toggle('show');
    });
  });
  // Label tema saat ini di kartu Pengaturan (tema disimpan di sisi klien).
  (function () {
    const labels = @json(['light' => __('Terang'), 'dark' => __('Gelap'), 'system' => __('Otomatis')]);
    const el = document.querySelector('[data-theme-label]'), root = document.documentElement;
    const set = () => { el.textContent = labels[root.dataset.themePref] || labels.system; };
    set();
    new MutationObserver(set).observe(root, { attributes: true, attributeFilter: ['data-theme-pref'] });
  })();
</script>
@endpush
@endsection
