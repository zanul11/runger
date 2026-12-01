@extends('layouts.runner-app')
@section('title', __('Pendaftaran :d', ['d' => $category->distance]) . ' — Runger')
@section('app-title', __('Pendaftaran Race'))

@push('styles')
@verbatim
<style>
  .rf-back{display:inline-flex;align-items:center;gap:6px;min-height:44px;margin:-8px 0 6px;font-weight:700;font-size:13px;color:var(--link)}
  .rf-hero{display:flex;align-items:center;gap:14px}
  .rf-hero img{height:52px;width:52px;border-radius:12px;object-fit:cover;flex-shrink:0;border:2px solid rgba(255,255,255,.2)}
  .rf-hero .d{font-size:34px;text-transform:uppercase}
  .rf-hero .n{font-size:12.5px;margin-top:4px}
  .rf-hero .pr{margin-left:auto;text-align:right;min-width:0}
  .rf-hero .pr .eb{font-size:17px;white-space:nowrap}
  .rf-hero .pr .lb{font-weight:800;font-style:italic;font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:rgba(255,255,255,.72);margin-top:4px}
  @media (max-width:360px){.rf-hero{flex-wrap:wrap}.rf-hero .pr{margin-left:66px;text-align:left}}

  .fld{margin-bottom:14px}
  .card > .fld:last-child,.card > .row2:last-child > .fld:last-child{margin-bottom:0}
  .fld > label{display:flex;align-items:center;flex-wrap:wrap;gap:6px;font-weight:700;font-size:13px;margin-bottom:7px;color:var(--text)}
  .fld .req{color:var(--red-fg)}
  select.inp{appearance:none;-webkit-appearance:none;padding-right:40px;
    background-image:linear-gradient(45deg,transparent 50%,var(--mute) 50%),linear-gradient(135deg,var(--mute) 50%,transparent 50%);
    background-position:calc(100% - 20px) 21px,calc(100% - 15px) 21px;background-size:5px 5px;background-repeat:no-repeat}
  .fld.bad .inp{border-color:var(--err-fg);background-color:var(--err-bg)}
  .row2{display:contents}
  .err{display:flex;gap:6px;align-items:flex-start;color:var(--err-fg);font-weight:600;font-size:12.5px;margin-top:6px;line-height:1.4}
  .err::before{content:'!';flex-shrink:0;width:16px;height:16px;border-radius:50%;display:grid;place-items:center;background:var(--err-fg);color:var(--card);font-weight:800;font-size:11px;margin-top:1px}
  .agree{display:flex;gap:12px;align-items:flex-start;cursor:pointer;background:var(--surface-2);border:1px solid var(--line);border-radius:var(--r-sm);padding:14px;margin:0 0 16px}
  .agree input{flex-shrink:0;margin-top:1px;width:22px;height:22px;accent-color:var(--red)}
  .agree span{font-size:13px;color:var(--soft);line-height:1.5}
  .agree strong{color:var(--text)}
  .pay-fixed{display:flex;align-items:center;gap:12px;padding:12px 14px;border:1.5px solid var(--line);border-radius:var(--r-sm);background:var(--surface-2)}
  .pay-dot{flex-shrink:0;font-family:var(--display);font-weight:900;font-style:italic;font-size:14px;color:#fff;background:var(--blue);padding:6px 12px;border-radius:8px;letter-spacing:.04em;transform:skewX(-10deg)}
  .pay-note{font-size:12.5px;color:var(--soft);line-height:1.4}
  .rf-summary .row{display:flex;justify-content:space-between;align-items:center;gap:10px;font-size:14px;color:var(--soft);padding:5px 0}
  .rf-summary .row span:last-child{font-weight:700;color:var(--text);white-space:nowrap}
  .rf-summary .row.total{border-top:1px dashed var(--line);margin-top:6px;padding-top:12px;color:var(--text);font-weight:800}
  .rf-summary .row.total span:last-child{font-family:var(--display);font-weight:900;font-stretch:112%;font-style:italic;font-size:24px;color:var(--red-fg)}
  .rf-summary .note{font-size:12.5px;color:var(--mute);margin-top:10px;line-height:1.45}
  .rf-submit{font-size:15px;min-height:54px}

  /* Size chart */
  .size-chart-btn{display:inline-flex;align-items:center;min-height:32px;margin-left:auto;font-family:inherit;font-weight:700;font-size:12px;color:var(--link);background:var(--info-bg);border:1px solid var(--info-bd);border-radius:999px;padding:4px 12px;cursor:pointer;position:relative}
  .size-chart-btn::after{content:'';position:absolute;inset:-6px 0}
  .sc-overlay{position:fixed;inset:0;z-index:9999;background:rgba(4,6,10,.82);display:none;align-items:center;justify-content:center;padding:18px}
  .sc-overlay.open{display:flex}
  .sc-box{max-width:720px;width:100%;max-height:92vh;background:var(--card);color:var(--text);border:1px solid var(--line);border-radius:var(--r);overflow:hidden;display:flex;flex-direction:column}
  .sc-head{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:10px 12px 10px 18px;border-bottom:1px solid var(--line)}
  .sc-head b{font-family:var(--display);font-weight:900;font-stretch:112%;font-style:italic;text-transform:uppercase;font-size:16px}
  .sc-close{background:var(--surface-2);border:1px solid var(--line);border-radius:12px;width:44px;height:44px;font-size:22px;cursor:pointer;color:var(--text)}
  .sc-body{overflow:auto;padding:10px}
  /* gambar size chart tetap di latar putih agar terbaca */
  .sc-body img{width:100%;height:auto;display:block;border-radius:10px;background:#fff}
</style>
@endverbatim
@endpush

@section('content')
@php
  $g = $runner->gender === 'male' ? 'Laki-laki' : ($runner->gender === 'female' ? 'Perempuan' : null);
@endphp

<a class="rf-back" href="{{ route('gtr.dashboard') }}">← {{ __('Kembali') }}</a>

<div class="card-hero rf-hero">
  <img src="{{ $category->header_url }}" alt="{{ $category->name }}">
  <div>
    <div class="d num">{{ $category->distance }}</div>
    @if(strtoupper(preg_replace('/\s+/', '', $category->name)) !== strtoupper(preg_replace('/\s+/', '', $category->distance)))<div class="n soft">{{ $category->name }}</div>@endif
  </div>
  <div class="pr">
    <div class="eb num">{{ $category->current_price_formatted }}</div>
    <div class="lb">{{ $category->currentPriceLabel() }}</div>
  </div>
</div>

@if($category->earlyBirdEnded())
  <div class="alert warn">
    {!! __('Periode <b>early bird sudah selesai</b>. Harga yang berlaku adalah <b>harga normal</b>.') !!}
  </div>
@endif

@if($errors->any())
  <div class="alert err" role="alert">{{ __('Ada :n isian yang perlu diperbaiki.', ['n' => $errors->count()]) }}</div>
@endif

<form method="POST" action="{{ route('gtr.register.submit', $category) }}">
  @csrf

  <div class="ttl"><h2>{{ __('Data Peserta') }}</h2></div>
  <div class="card">

  <div @class(['fld', 'bad' => $errors->has('full_name')])>
    <label for="full_name">{{ __('Nama Lengkap') }} <span class="req">*</span></label>
    <input class="inp" id="full_name" name="full_name" value="{{ old('full_name', $runner->full_name) }}" placeholder="{{ __('Sesuai KTP') }}" required>
    @error('full_name')<div class="err">{{ $message }}</div>@enderror
  </div>

  <div @class(['fld', 'bad' => $errors->has('nik')])>
    <label for="nik">{{ __('NIK (16 digit)') }} <span class="req">*</span></label>
    <input class="inp" id="nik" name="nik" value="{{ old('nik') }}" inputmode="numeric" maxlength="16" placeholder="{{ __('Nomor Induk Kependudukan') }}" required>
    @error('nik')<div class="err">{{ $message }}</div>@enderror
  </div>

  <div class="row2">
    <div @class(['fld', 'bad' => $errors->has('email')])>
      <label for="email">Email <span class="req">*</span></label>
      <input class="inp" type="email" id="email" name="email" value="{{ old('email', $runner->email) }}" required>
      @error('email')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div @class(['fld', 'bad' => $errors->has('whatsapp')])>
      <label for="whatsapp">WhatsApp <span class="req">*</span></label>
      <input class="inp" id="whatsapp" name="whatsapp" value="{{ old('whatsapp', $runner->phone) }}" placeholder="08xxxx" required>
      @error('whatsapp')<div class="err">{{ $message }}</div>@enderror
    </div>
  </div>

  <div class="row2">
    <div @class(['fld', 'bad' => $errors->has('birth_date')])>
      <label for="birth_date">{{ __('Tanggal Lahir') }} <span class="req">*</span></label>
      <input class="inp" type="date" id="birth_date" name="birth_date" value="{{ old('birth_date', optional($runner->birthdate)->toDateString()) }}" required>
      @error('birth_date')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div @class(['fld', 'bad' => $errors->has('gender')])>
      <label for="gender">{{ __('Jenis Kelamin') }} <span class="req">*</span></label>
      <select class="inp" id="gender" name="gender" required>
        <option value="" disabled @selected(!old('gender', $g))>{{ __('Pilih') }}</option>
        @foreach(\App\Models\GtrRegistration::GENDERS as $opt)
          <option value="{{ $opt }}" @selected(old('gender', $g) === $opt)>{{ __($opt) }}</option>
        @endforeach
      </select>
      @error('gender')<div class="err">{{ $message }}</div>@enderror
    </div>
  </div>

  <div @class(['fld', 'bad' => $errors->has('address')])>
    <label for="address">{{ __('Alamat') }} <span class="req">*</span></label>
    <input class="inp" id="address" name="address" value="{{ old('address', $runner->address) }}" placeholder="{{ __('Alamat domisili') }}" required>
    @error('address')<div class="err">{{ $message }}</div>@enderror
  </div>

  <div class="row2">
    <div @class(['fld', 'bad' => $errors->has('blood_type')])>
      <label for="blood_type">{{ __('Gol. Darah') }} <span class="req">*</span></label>
      <select class="inp" id="blood_type" name="blood_type" required>
        <option value="" disabled @selected(!old('blood_type'))>{{ __('Pilih') }}</option>
        @foreach(\App\Models\GtrRegistration::BLOOD_TYPES as $opt)
          <option value="{{ $opt }}" @selected(old('blood_type') === $opt)>{{ $opt }}</option>
        @endforeach
      </select>
      @error('blood_type')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div @class(['fld', 'bad' => $errors->has('club')])>
      <label for="club">{{ __('Klub / Komunitas') }}</label>
      <input class="inp" id="club" name="club" value="{{ old('club') }}" placeholder="{{ __('Opsional') }}">
      @error('club')<div class="err">{{ $message }}</div>@enderror
    </div>
  </div>

  </div>

  <div class="ttl"><h2>{{ __('Jersey & Kontak Darurat') }}</h2></div>
  <div class="card">

  <div @class(['fld', 'bad' => $errors->has('size')])>
    <label for="size">{{ __('Ukuran Jersey') }} <span class="req">*</span>
      <button type="button" class="size-chart-btn" onclick="openSizeChart()">📏 Size Chart</button>
    </label>
    <select class="inp" id="size" name="size" required>
      <option value="" disabled @selected(!old('size'))>{{ __('Pilih ukuran') }}</option>
      @foreach(\App\Models\GtrRegistration::SIZES as $opt)
        <option value="{{ $opt }}" @selected(old('size') === $opt)>{{ $opt }}</option>
      @endforeach
    </select>
    @error('size')<div class="err">{{ $message }}</div>@enderror
  </div>

  <div class="row2">
    <div @class(['fld', 'bad' => $errors->has('emergency_name')])>
      <label for="emergency_name">{{ __('Nama Kontak Darurat') }} <span class="req">*</span></label>
      <input class="inp" id="emergency_name" name="emergency_name" value="{{ old('emergency_name') }}" required>
      @error('emergency_name')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div @class(['fld', 'bad' => $errors->has('emergency_contact')])>
      <label for="emergency_contact">{{ __('No. Kontak Darurat') }} <span class="req">*</span></label>
      <input class="inp" id="emergency_contact" name="emergency_contact" value="{{ old('emergency_contact') }}" placeholder="08xxxx" required>
      @error('emergency_contact')<div class="err">{{ $message }}</div>@enderror
    </div>
  </div>

  </div>

  <div class="ttl"><h2>{{ __('Pembayaran') }}</h2></div>
  <div class="card">

  <div class="fld">
    <label>{{ __('Metode Pembayaran') }} <span class="req">*</span></label>
    <div class="pay-fixed">
      <span class="pay-dot">QRIS</span>
      <span class="pay-note">{{ __('Scan & bayar pakai aplikasi e-wallet / m-banking apa pun') }}</span>
    </div>
    <input type="hidden" name="pay" value="QRIS">
    @error('pay')<div class="err">{{ $message }}</div>@enderror
  </div>

  <div @class(['fld', 'bad' => $errors->has('discount_code')])>
    <label for="discount_code">{{ __('Kode Voucher (opsional)') }}</label>
    <input class="inp" id="discount_code" name="discount_code" value="{{ old('discount_code') }}"
           placeholder="{{ __('Masukkan kode voucher jika punya') }}" autocapitalize="characters" style="text-transform:uppercase">
    @error('discount_code')<div class="err">{{ $message }}</div>@enderror
  </div>

  </div>

  @php
    $base = (int) ($category->currentPrice() ?? 0);
    $fee = \App\Models\GtrRegistration::ADMIN_FEE;
  @endphp
  <div class="card rf-summary">
    <div class="card-h">{{ __('Ringkasan') }}</div>
    <div class="row"><span>{{ __('Biaya Pendaftaran') }}</span><span>IDR {{ number_format($base, 0, ',', '.') }}</span></div>
    <div class="row"><span>{{ __('Biaya Layanan') }} <span class="info-i">?<span class="bubble">{{ __('Biaya untuk pengelolaan sistem pendaftaran, e-ticket, dan dukungan peserta.') }}</span></span></span><span>IDR {{ number_format($fee, 0, ',', '.') }}</span></div>
    <div class="row total"><span>Total</span><span>IDR {{ number_format($base + $fee, 0, ',', '.') }}</span></div>
    <p class="note">{{ __('Punya kode voucher? Potongan otomatis diterapkan setelah lanjut & tampil di ringkasan pembayaran.') }}</p>
  </div>

  <label class="agree">
    <input type="checkbox" name="agree_terms" value="1" {{ old('agree_terms') ? 'checked' : '' }}>
    <span>{!! __('Saya menyatakan data di atas benar, dalam kondisi sehat, dan menyetujui <strong>syarat &amp; ketentuan</strong> serta peraturan lomba Gerung Trail Run.') !!}</span>
  </label>
  @error('agree_terms')<div class="err" style="margin:-8px 0 14px">{{ $message }}</div>@enderror

  <button type="submit" class="btn block rf-submit">{{ __('Daftar & Lanjut Bayar') }}</button>
</form>

{{-- Modal Size Chart Jersey --}}
<div class="sc-overlay" id="sizeChart" onclick="if(event.target===this)closeSizeChart()">
  <div class="sc-box">
    <div class="sc-head">
      <b>Size Chart Jersey</b>
      <button type="button" class="sc-close" onclick="closeSizeChart()" aria-label="{{ __('Tutup') }}">&times;</button>
    </div>
    <div class="sc-body">
      <img src="{{ asset('assets/gtr/size-jersey.png') }}" alt="Size Chart Jersey Gerung Trail Run">
    </div>
  </div>
</div>

@push('scripts')
<script>
  function openSizeChart(){ document.getElementById('sizeChart').classList.add('open'); document.body.style.overflow='hidden'; }
  function closeSizeChart(){ document.getElementById('sizeChart').classList.remove('open'); document.body.style.overflow=''; }
  document.addEventListener('keydown', function(e){ if(e.key==='Escape') closeSizeChart(); });
</script>
@endpush
@endsection
