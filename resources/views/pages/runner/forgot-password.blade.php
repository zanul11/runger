@extends('layouts.runner-auth')
@section('title', __('Lupa Password') . ' — Gerung Trail Run')

@section('form')
<div class="auth-eyebrow">{{ __('Akun Peserta GTR') }}</div>
<h1 class="auth-title">{{ __('Lupa Password') }} 🔑</h1>
<p class="auth-sub">{{ __('Masukkan email akun kamu, kami kirim link untuk membuat password baru') }}</p>

@if(session('success'))
  <div class="alert-ok">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('gtr.password.email') }}">
  @csrf

  <div class="fld">
    <label for="email">Email <span class="req">*</span></label>
    <input class="inp" type="email" id="email" name="email" value="{{ old('email') }}" placeholder="{{ __('nama@email.com') }}" required autofocus>
    @error('email')<div class="err">{{ $message }}</div>@enderror
  </div>

  <button type="submit" class="btn-submit">{{ __('Kirim Link Reset') }}</button>
</form>

<div class="auth-alt">{{ __('Sudah ingat password?') }} <a href="{{ route('gtr.login') }}">{{ __('Masuk') }}</a></div>
@endsection
