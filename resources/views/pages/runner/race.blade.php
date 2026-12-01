@extends('layouts.runner-app')
@section('title', 'Race — Runger')

@section('content')
<div class="sec-title">Race</div>
<div class="sec-sub">{{ __('BIB, rute, race plan & race pack kamu ada di sini.') }}</div>

<div class="card">
  <div class="empty">
    @if($closed)
      {{ __('Kamu belum terdaftar di Gerung Trail Run 2026, dan pendaftaran sudah ditutup.') }}
    @else
      {{ __('Kamu belum terdaftar di race mana pun.') }}<br>
      <a href="{{ route('gtr.dashboard') }}" class="link" style="display:inline-flex;align-items:center;min-height:44px">{{ __('Pilih kategori di Home →') }}</a>
    @endif
  </div>
</div>
@endsection
