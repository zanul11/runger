@extends('layouts.runner-app')
@section('title', __('Survei GTR 2026') . ' — Runger')
@section('app-title', __('Survei'))

@php
  $old = fn ($k, $d = null) => old($k, $d);
  $rt = $fb?->ratings ?? [];
@endphp

@push('styles')
@verbatim
<style>
  .sv-hero b{display:block;font-family:var(--display);font-weight:900;font-stretch:112%;font-style:italic;text-transform:uppercase;font-size:clamp(20px,6.2vw,24px);line-height:1.05;max-width:calc(100% - 70px);overflow-wrap:anywhere}
  .sv-hero span{display:block;margin-top:10px;font-size:13px;line-height:1.5;color:rgba(255,255,255,.8);max-width:calc(100% - 50px)}
  .sv-q{padding:16px}
  .sv-q > b{display:block;font-size:14px;line-height:1.4;margin-bottom:10px}
  .sv-q > b .req{color:var(--red-fg)}
  .stars{display:flex;flex-direction:row-reverse;justify-content:flex-end;gap:2px}
  .stars input{position:absolute;opacity:0;width:1px;height:1px}
  .stars label{display:grid;place-items:center;width:46px;height:46px;font-size:32px;line-height:1;color:color-mix(in srgb,var(--mute) 50%,var(--card));cursor:pointer;transition:color .1s,transform .1s}
  .stars input:checked ~ label,.stars label:hover,.stars label:hover ~ label{color:#F59E0B}
  .stars label:active{transform:scale(.9)}
  .stars input:focus-visible + label{outline:3px solid var(--blue-bright);border-radius:8px}
  .nps{display:grid;grid-template-columns:repeat(6,1fr);gap:6px}
  .nps input{position:absolute;opacity:0;width:1px;height:1px}
  .nps label{display:grid;place-items:center;height:44px;border-radius:12px;background:var(--surface-2);border:1px solid var(--line);color:var(--text);
    font-family:var(--display);font-weight:900;font-stretch:115%;font-style:italic;font-size:17px;cursor:pointer}
  .nps input:checked + label{background:var(--red);border-color:var(--red);color:#fff;transform:skewX(-6deg)}
  .nps input:focus-visible + label,.chips input:focus-visible + label{outline:3px solid var(--blue-bright);outline-offset:2px}
  .nps-k{display:flex;justify-content:space-between;margin-top:8px;font-size:12px;color:var(--mute)}
  .chips{display:flex;flex-wrap:wrap;gap:8px}
  .chips input{position:absolute;opacity:0;width:1px;height:1px}
  .chips label{display:inline-flex;align-items:center;min-height:44px;padding:0 16px;border-radius:999px;background:var(--surface-2);border:1px solid var(--line);color:var(--text);font-weight:700;font-size:13px;cursor:pointer}
  .chips input:checked + label{background:var(--red);border-color:var(--red);color:#fff}
  .sv-q textarea.inp{min-height:96px;resize:vertical}
  .sv-q .err{color:var(--err-fg);font-size:12.5px;margin-top:6px}
  .sv-skip{font-size:12px;color:var(--mute);font-weight:500}
  .sv-submit{margin-top:6px}
</style>
@endverbatim
@endpush

@section('content')
<div class="card-hero sv-hero">
  <div class="eyebrow" style="color:#FF8A80;margin-bottom:8px">{{ __('Survei') }} · GTR 2026</div>
  <b>{{ __('Bagaimana pengalamanmu di Gerung Trail Run 2026?') }}</b>
  <span>{{ __('±2 menit. Masukanmu dipakai untuk membuat edisi berikutnya lebih baik.') }}{{ $fb ? ' ' . __('Kamu sudah mengisi survei ini, jawabannya bisa diubah.') : '' }}</span>
</div>

<form method="POST" action="{{ route('gtr.account.feedback.store', $reg) }}">
  @csrf
  @foreach(\App\Models\GtrFeedback::ASPECTS as $k => $label)
    @php $val = (int) $old("ratings.$k", $rt[$k] ?? null); @endphp
    <div class="card sv-q">
      <b>{{ __($label) }} @if($k === 'overall')<span class="req">*</span>@else<span class="sv-skip">· {{ __('boleh dilewati') }}</span>@endif</b>
      <div class="stars" role="radiogroup" aria-label="{{ __($label) }}">
        @for($n = 5; $n >= 1; $n--)
          <input type="radio" id="r-{{ $k }}-{{ $n }}" name="ratings[{{ $k }}]" value="{{ $n }}" @checked($val === $n)>
          <label for="r-{{ $k }}-{{ $n }}" title="{{ __(':n bintang', ['n' => $n]) }}" aria-label="{{ __(':n bintang', ['n' => $n]) }}">★</label>
        @endfor
      </div>
      @error("ratings.$k")<div class="err">{{ $message }}</div>@enderror
    </div>
  @endforeach

  <div class="card sv-q">
    <b>{{ __('Seberapa besar kemungkinan kamu merekomendasikan GTR ke teman?') }}</b>
    @php $nps = $old('nps', $fb?->nps); @endphp
    <div class="nps">
      @for($n = 0; $n <= 10; $n++)
        <input type="radio" id="nps-{{ $n }}" name="nps" value="{{ $n }}" @checked($nps !== null && (int) $nps === $n)><label for="nps-{{ $n }}">{{ $n }}</label>
      @endfor
    </div>
    <div class="nps-k"><span>0 · {{ __('Tidak mungkin') }}</span><span>{{ __('Pasti') }} · 10</span></div>
  </div>

  <div class="card sv-q">
    <b>{{ __('Ikut lagi di GTR tahun depan?') }}</b>
    <div class="chips">
      @foreach(\App\Models\GtrFeedback::AGAIN as $k => $label)
        <input type="radio" id="again-{{ $k }}" name="again" value="{{ $k }}" @checked($old('again', $fb?->again) === $k)><label for="again-{{ $k }}">{{ __($label) }}</label>
      @endforeach
    </div>
  </div>

  <div class="card sv-q">
    <b>{{ __('Apa yang paling kamu suka?') }}</b>
    <textarea class="inp" name="liked" maxlength="2000" aria-label="{{ __('Apa yang paling kamu suka?') }}" placeholder="{{ __('Rute, pemandangan, suasana, crew…') }}">{{ $old('liked', $fb?->liked) }}</textarea>
  </div>

  <div class="card sv-q">
    <b>{{ __('Apa yang perlu diperbaiki?') }}</b>
    <textarea class="inp" name="suggestion" maxlength="2000" aria-label="{{ __('Apa yang perlu diperbaiki?') }}" placeholder="{{ __('Saran untuk edisi berikutnya') }}">{{ $old('suggestion', $fb?->suggestion) }}</textarea>
  </div>

  <button type="submit" class="btn block sv-submit">{{ $fb ? __('Simpan Perubahan') : __('Kirim Survei') }}</button>
</form>
@endsection
