@extends('layouts.runner-app')
@section('title', 'Survei GTR 2026 — Runger')
@section('app-title', 'Survei')

@php
  $old = fn ($k, $d = null) => old($k, $d);
  $rt = $fb?->ratings ?? [];
@endphp

@push('styles')
@verbatim
<style>
  .sv-hero{padding:18px;border-radius:20px;background:linear-gradient(150deg,#1b1b1f,#0a0a0c);color:#fff;margin-bottom:16px}
  .sv-hero b{display:block;font-weight:900;font-size:19px;line-height:1.25}
  .sv-hero span{display:block;margin-top:6px;font-size:12.5px;opacity:.75;line-height:1.5}
  .sv-q{padding:14px 16px;border-radius:16px;background:#fff;border:1px solid var(--line);margin-bottom:10px}
  .sv-q > b{display:block;font-size:13.5px;margin-bottom:10px}
  .sv-q > b .req{color:var(--red)}
  .stars{display:flex;flex-direction:row-reverse;justify-content:flex-end;gap:4px}
  .stars input{position:absolute;opacity:0;width:1px;height:1px}
  .stars label{font-size:30px;line-height:1;color:#D7DDEA;cursor:pointer;transition:color .1s}
  .stars input:checked ~ label,.stars label:hover,.stars label:hover ~ label{color:#F59E0B}
  .stars input:focus-visible + label{outline:2px solid var(--blue);border-radius:4px}
  .nps{display:grid;grid-template-columns:repeat(11,1fr);gap:3px}
  .nps input{position:absolute;opacity:0;width:1px;height:1px}
  .nps label{display:grid;place-items:center;height:34px;border-radius:8px;background:#F1F3F8;font-weight:800;font-size:12px;cursor:pointer}
  .nps input:checked + label{background:var(--blue);color:#fff}
  .nps-k{display:flex;justify-content:space-between;margin-top:5px;font-size:10.5px;color:var(--mute)}
  .chips{display:flex;flex-wrap:wrap;gap:6px}
  .chips input{position:absolute;opacity:0;width:1px;height:1px}
  .chips label{padding:9px 14px;border-radius:999px;background:#F1F3F8;font-weight:700;font-size:12.5px;cursor:pointer}
  .chips input:checked + label{background:var(--blue);color:#fff}
  .inp{width:100%;padding:12px 13px;border:1px solid #D7DDEA;border-radius:10px;font-size:14px;font-family:inherit;background:#fff;color:var(--text);min-height:90px;resize:vertical}
  .err{color:#C0392B;font-size:12px;margin-top:6px}
  .sv-skip{font-size:11px;color:var(--mute);font-weight:500}
  .sv-submit{width:100%;margin-top:6px;background:var(--blue);color:#fff;font-family:'Poppins',sans-serif;font-weight:700;font-size:14px;letter-spacing:.04em;text-transform:uppercase;padding:15px;border-radius:12px;border:none;cursor:pointer}
</style>
@endverbatim
@endpush

@section('content')
<div class="sv-hero">
  <b>Bagaimana pengalamanmu di Gerung Trail Run 2026?</b>
  <span>±2 menit. Masukanmu dipakai untuk membuat edisi berikutnya lebih baik.{{ $fb ? ' Kamu sudah mengisi survei ini, jawabannya bisa diubah.' : '' }}</span>
</div>

<form method="POST" action="{{ route('gtr.account.feedback.store', $reg) }}">
  @csrf
  @foreach(\App\Models\GtrFeedback::ASPECTS as $k => $label)
    @php $val = (int) $old("ratings.$k", $rt[$k] ?? null); @endphp
    <div class="sv-q">
      <b>{{ $label }} @if($k === 'overall')<span class="req">*</span>@else<span class="sv-skip">· boleh dilewati</span>@endif</b>
      <div class="stars" role="radiogroup" aria-label="{{ $label }}">
        @for($n = 5; $n >= 1; $n--)
          <input type="radio" id="r-{{ $k }}-{{ $n }}" name="ratings[{{ $k }}]" value="{{ $n }}" @checked($val === $n)>
          <label for="r-{{ $k }}-{{ $n }}" title="{{ $n }} bintang">★</label>
        @endfor
      </div>
      @error("ratings.$k")<div class="err">{{ $message }}</div>@enderror
    </div>
  @endforeach

  <div class="sv-q">
    <b>Seberapa besar kemungkinan kamu merekomendasikan GTR ke teman?</b>
    @php $nps = $old('nps', $fb?->nps); @endphp
    <div class="nps">
      @for($n = 0; $n <= 10; $n++)
        <input type="radio" id="nps-{{ $n }}" name="nps" value="{{ $n }}" @checked($nps !== null && (int) $nps === $n)><label for="nps-{{ $n }}">{{ $n }}</label>
      @endfor
    </div>
    <div class="nps-k"><span>Tidak mungkin</span><span>Pasti</span></div>
  </div>

  <div class="sv-q">
    <b>Ikut lagi di GTR tahun depan?</b>
    <div class="chips">
      @foreach(\App\Models\GtrFeedback::AGAIN as $k => $label)
        <input type="radio" id="again-{{ $k }}" name="again" value="{{ $k }}" @checked($old('again', $fb?->again) === $k)><label for="again-{{ $k }}">{{ $label }}</label>
      @endforeach
    </div>
  </div>

  <div class="sv-q">
    <b>Apa yang paling kamu suka?</b>
    <textarea class="inp" name="liked" maxlength="2000" placeholder="Rute, pemandangan, suasana, crew…">{{ $old('liked', $fb?->liked) }}</textarea>
  </div>

  <div class="sv-q">
    <b>Apa yang perlu diperbaiki?</b>
    <textarea class="inp" name="suggestion" maxlength="2000" placeholder="Saran untuk edisi berikutnya">{{ $old('suggestion', $fb?->suggestion) }}</textarea>
  </div>

  <button type="submit" class="sv-submit">{{ $fb ? 'Simpan Perubahan' : 'Kirim Survei' }}</button>
</form>
@endsection
