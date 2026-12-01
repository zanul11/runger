@extends('layouts.runner-app')
@section('title', __('Koreksi Hasil') . ' — Runger')
@section('app-title', __('Koreksi Hasil'))

@php
  $res = $reg->result;
  $resText = $res ? ($res->status === 'finisher' ? 'Finisher · ' . $res->gun_time_formatted : strtoupper($res->status)) : __('Belum ada hasil');
@endphp

@push('styles')
@verbatim
<style>
  .kr-back{display:inline-flex;align-items:center;gap:6px;min-height:44px;margin:-8px 0 4px;font-weight:700;font-size:13px;color:var(--soft)}
  .kr-cur small{display:block;font-weight:700;font-size:11px;letter-spacing:.08em;text-transform:uppercase;color:rgba(255,255,255,.72)}
  .kr-cur b{display:block;font-size:30px;margin-top:8px;text-transform:uppercase;max-width:calc(100% - 96px);word-break:break-word}
  .kr-cur a{display:inline-flex;align-items:center;min-height:44px;margin-top:4px;font-size:13px;font-weight:700;color:#fff;text-decoration:underline;text-underline-offset:3px}
  .kr-intro{font-size:13.5px;color:var(--soft);line-height:1.55;margin-bottom:14px}
  .fld{margin-bottom:14px}
  .fld > label{display:block;font-weight:700;font-size:13px;margin-bottom:7px;color:var(--text)}
  .fld .req{color:var(--red-fg)}
  .fld .hint{font-size:12px;color:var(--mute);margin-top:5px}
  textarea.inp{min-height:120px;resize:vertical}
  input[type=file].inp{padding:10px 12px;font-size:14px}
  .fld .err{color:var(--err-fg);font-size:12.5px;margin-top:5px}
  .kr-item .top{display:flex;justify-content:space-between;gap:10px;align-items:center}
  .kr-item .top b{font-size:14px}
  .kr-item .st{flex-shrink:0;padding:4px 10px;border-radius:999px;font-weight:800;font-size:11px;letter-spacing:.06em;text-transform:uppercase;border:1px solid}
  .kr-item .st.pending{background:var(--warn-bg);color:var(--warn-fg);border-color:var(--warn-bd)}
  .kr-item .st.resolved{background:var(--ok-bg);color:var(--ok-fg);border-color:var(--ok-bd)}
  .kr-item .st.rejected{background:var(--err-bg);color:var(--err-fg);border-color:var(--err-bd)}
  .kr-item p{font-size:13px;color:var(--soft);line-height:1.5;margin-top:8px;white-space:pre-line}
  .kr-item .when{font-size:12px;color:var(--mute);margin-top:6px}
  .kr-item .ans{margin-top:10px;padding:10px 12px;border-radius:12px;background:var(--info-bg);border:1px solid var(--info-bd);font-size:13px;line-height:1.5;color:var(--text);white-space:pre-line}
  .kr-item .ans small{display:block;font-weight:800;font-size:11px;letter-spacing:.08em;text-transform:uppercase;font-style:italic;color:var(--info-fg);margin-bottom:3px}
</style>
@endverbatim
@endpush

@section('content')
<a class="kr-back" href="{{ route('gtr.account.race.detail', $reg) }}">← {{ __('Detail Race') }}</a>

<div class="card-hero kr-cur">
  <small>{{ __('Hasil tercatat') }} · BIB {{ $reg->bib_number }} · {{ $reg->category->distance ?? '' }}</small>
  <b class="num">{{ $resText }}</b>
  @if($res && in_array($res->status, ['finisher', 'dnf', 'dq'], true))<a href="{{ route('gtr.result', [$reg->bib_number, 'app' => 1]) }}">{{ __('Lihat hasil lengkap →') }}</a>@endif
</div>

@if($requests->isNotEmpty())
  <div class="ttl"><h2>{{ __('Pengajuan Kamu') }}</h2></div>
  @foreach($requests as $q)
    <div class="card kr-item">
      <div class="top"><b>{{ __($q->type_label) }}</b><span class="st {{ $q->status }}">{{ __($q->status_label) }}</span></div>
      <p>{{ $q->message }}</p>
      <div class="when">{{ __('Dikirim :t WITA', ['t' => $q->created_at->timezone('Asia/Makassar')->translatedFormat('d M Y, H:i')]) }}</div>
      @if($q->admin_note)
        <div class="ans"><small>{{ __('Jawaban panitia') }}</small>{{ $q->admin_note }}</div>
      @endif
    </div>
  @endforeach
@endif

<div class="ttl"><h2>{{ __('Ajukan Koreksi') }}</h2></div>
<p class="kr-intro">{{ __('Merasa ada yang salah dengan hasilmu? Ceritakan detailnya. Lampirkan bukti bila ada (link Strava/Garmin atau screenshot jam tangan) agar panitia lebih cepat mengecek. Jawaban akan muncul di halaman ini.') }}</p>

@if($errors->any())
  <div class="alert err">{{ __('Ada isian yang perlu diperbaiki.') }}</div>
@endif

<form class="card" method="POST" action="{{ route('gtr.account.race.correction.store', $reg) }}" enctype="multipart/form-data">
  @csrf
  <div class="fld">
    <label for="type">{{ __('Yang perlu dikoreksi') }} <span class="req">*</span></label>
    <select class="inp" id="type" name="type" required>
      @foreach(\App\Models\GtrResultRequest::TYPES as $k => $label)
        <option value="{{ $k }}" @selected(old('type') === $k)>{{ __($label) }}</option>
      @endforeach
    </select>
    @error('type')<div class="err">{{ $message }}</div>@enderror
  </div>
  <div class="fld">
    <label for="message">{{ __('Penjelasan') }} <span class="req">*</span></label>
    <textarea class="inp" id="message" name="message" maxlength="2000" placeholder="{{ __('Contoh: Saya finish sekitar jam 08:45 menurut jam tangan, tapi hasil tercatat DNF.') }}" required>{{ old('message') }}</textarea>
    @error('message')<div class="err">{{ $message }}</div>@enderror
  </div>
  <div class="fld">
    <label for="evidence_url">{{ __('Link bukti (opsional)') }}</label>
    <input class="inp" id="evidence_url" name="evidence_url" type="url" value="{{ old('evidence_url') }}" placeholder="https://www.strava.com/activities/...">
    @error('evidence_url')<div class="err">{{ $message }}</div>@enderror
  </div>
  <div class="fld">
    <label for="attachment">{{ __('Screenshot (opsional)') }}</label>
    <input class="inp" id="attachment" name="attachment" type="file" accept="image/*">
    <div class="hint">{{ __('Maksimal 8 MB.') }}</div>
    @error('attachment')<div class="err">{{ $message }}</div>@enderror
  </div>
  <button type="submit" class="btn-blue block">{{ __('Kirim Pengajuan') }}</button>
</form>
@endsection
