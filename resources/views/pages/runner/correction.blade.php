@extends('layouts.runner-app')
@section('title', 'Koreksi Hasil — Runger')
@section('app-title', 'Koreksi Hasil')

@php
  $res = $reg->result;
  $resText = $res ? ($res->status === 'finisher' ? 'Finisher · ' . $res->gun_time_formatted : strtoupper($res->status)) : 'Belum ada hasil';
@endphp

@push('styles')
@verbatim
<style>
  .kr-back{display:inline-flex;align-items:center;gap:6px;margin-bottom:12px;font-weight:700;font-size:12px;color:var(--soft)}
  .kr-cur{padding:14px 16px;border-radius:16px;background:#fff;border:1px solid var(--line);margin-bottom:14px}
  .kr-cur small{display:block;font-weight:700;font-size:9.5px;letter-spacing:.12em;text-transform:uppercase;color:var(--mute)}
  .kr-cur b{display:block;font-weight:900;font-size:18px;margin-top:3px}
  .kr-cur a{display:inline-block;margin-top:6px;font-size:12.5px;font-weight:700;color:var(--blue)}
  .kr-intro{font-size:13px;color:var(--soft);line-height:1.55;margin-bottom:14px}
  .fld{margin-bottom:14px}
  .fld > label{display:block;font-weight:600;font-size:13px;margin-bottom:7px;color:#2A3350}
  .fld .req{color:var(--red)}
  .fld .hint{font-size:11.5px;color:var(--mute);margin-top:5px}
  .inp{width:100%;padding:12px 13px;border:1px solid #D7DDEA;border-radius:10px;font-size:14px;font-family:inherit;background:#fff;color:var(--text)}
  .inp:focus{outline:none;border-color:var(--blue);box-shadow:0 0 0 3px rgba(27,63,174,.14)}
  textarea.inp{min-height:110px;resize:vertical}
  .err{color:#C0392B;font-size:12px;margin-top:5px}
  .alert-err{background:#FEF3F2;border:1px solid #FECDCA;color:#B42318;padding:12px 14px;border-radius:12px;font-size:13px;margin-bottom:16px}
  .kr-submit{width:100%;background:var(--blue);color:#fff;font-family:'Poppins',sans-serif;font-weight:700;font-size:14px;letter-spacing:.04em;text-transform:uppercase;padding:15px;border-radius:12px;border:none;cursor:pointer}
  .kr-item{padding:14px 16px;border-radius:16px;background:#fff;border:1px solid var(--line);margin-bottom:10px}
  .kr-item .top{display:flex;justify-content:space-between;gap:10px;align-items:center}
  .kr-item .top b{font-size:13.5px}
  .kr-item .st{flex-shrink:0;padding:4px 10px;border-radius:999px;font-weight:800;font-size:10.5px;letter-spacing:.04em;text-transform:uppercase}
  .kr-item .st.pending{background:#FFFBEB;color:#B45309}
  .kr-item .st.resolved{background:#F0FDF4;color:#15803D}
  .kr-item .st.rejected{background:#FEF3F2;color:#B42318}
  .kr-item p{font-size:12.5px;color:var(--soft);line-height:1.5;margin-top:6px;white-space:pre-line}
  .kr-item .when{font-size:11px;color:var(--mute);margin-top:6px}
  .kr-item .ans{margin-top:10px;padding:10px 12px;border-radius:12px;background:#F4F7FD;font-size:12.5px;line-height:1.5;color:var(--text);white-space:pre-line}
  .kr-item .ans small{display:block;font-weight:800;font-size:9.5px;letter-spacing:.12em;text-transform:uppercase;color:var(--blue);margin-bottom:3px}
</style>
@endverbatim
@endpush

@section('content')
<a class="kr-back" href="{{ route('gtr.account.race.detail', $reg) }}">← Detail Race</a>

<div class="kr-cur">
  <small>Hasil tercatat · BIB {{ $reg->bib_number }} · {{ $reg->category->distance ?? '' }}</small>
  <b>{{ $resText }}</b>
  @if($res && in_array($res->status, ['finisher', 'dnf', 'dq'], true))<a href="{{ route('gtr.result', $reg->bib_number) }}">Lihat hasil lengkap →</a>@endif
</div>

@if($requests->isNotEmpty())
  <div class="ttl"><h2>Pengajuan Kamu</h2></div>
  @foreach($requests as $q)
    <div class="kr-item">
      <div class="top"><b>{{ $q->type_label }}</b><span class="st {{ $q->status }}">{{ $q->status_label }}</span></div>
      <p>{{ $q->message }}</p>
      <div class="when">Dikirim {{ $q->created_at->timezone('Asia/Makassar')->translatedFormat('d M Y, H:i') }} WITA</div>
      @if($q->admin_note)
        <div class="ans"><small>Jawaban panitia</small>{{ $q->admin_note }}</div>
      @endif
    </div>
  @endforeach
@endif

<div class="ttl"><h2>Ajukan Koreksi</h2></div>
<p class="kr-intro">Merasa ada yang salah dengan hasilmu? Ceritakan detailnya. Lampirkan bukti bila ada (link Strava/Garmin atau screenshot jam tangan) agar panitia lebih cepat mengecek. Jawaban akan muncul di halaman ini.</p>

@if($errors->any())
  <div class="alert-err">Ada isian yang perlu diperbaiki.</div>
@endif

<form method="POST" action="{{ route('gtr.account.race.correction.store', $reg) }}" enctype="multipart/form-data">
  @csrf
  <div class="fld">
    <label for="type">Yang perlu dikoreksi <span class="req">*</span></label>
    <select class="inp" id="type" name="type" required>
      @foreach(\App\Models\GtrResultRequest::TYPES as $k => $label)
        <option value="{{ $k }}" @selected(old('type') === $k)>{{ $label }}</option>
      @endforeach
    </select>
    @error('type')<div class="err">{{ $message }}</div>@enderror
  </div>
  <div class="fld">
    <label for="message">Penjelasan <span class="req">*</span></label>
    <textarea class="inp" id="message" name="message" maxlength="2000" placeholder="Contoh: Saya finish sekitar jam 08:45 menurut jam tangan, tapi hasil tercatat DNF." required>{{ old('message') }}</textarea>
    @error('message')<div class="err">{{ $message }}</div>@enderror
  </div>
  <div class="fld">
    <label for="evidence_url">Link bukti (opsional)</label>
    <input class="inp" id="evidence_url" name="evidence_url" type="url" value="{{ old('evidence_url') }}" placeholder="https://www.strava.com/activities/...">
    @error('evidence_url')<div class="err">{{ $message }}</div>@enderror
  </div>
  <div class="fld">
    <label for="attachment">Screenshot (opsional)</label>
    <input class="inp" id="attachment" name="attachment" type="file" accept="image/*">
    <div class="hint">Maksimal 8 MB.</div>
    @error('attachment')<div class="err">{{ $message }}</div>@enderror
  </div>
  <button type="submit" class="kr-submit">Kirim Pengajuan</button>
</form>
@endsection
