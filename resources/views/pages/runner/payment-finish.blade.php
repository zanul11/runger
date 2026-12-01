@extends('layouts.runner-app')
@section('title', __('Status Pembayaran') . ' — Runger')
@section('app-title', __('Status Pembayaran'))

@push('styles')
@verbatim
<style>
  .pf{display:flex;flex-direction:column;align-items:center;text-align:center;padding:26px 18px 22px}
  .pf-ic{width:84px;height:84px;border-radius:24px;display:grid;place-items:center;margin-bottom:16px;transform:skewX(-8deg);border:2px solid}
  .pf-ic svg{width:42px;height:42px;stroke-width:2.75;transform:skewX(8deg)}
  .pf.paid .pf-ic{background:var(--ok-bg);color:var(--ok-fg);border-color:var(--ok-bd)}
  .pf.pending .pf-ic{background:var(--warn-bg);color:var(--warn-fg);border-color:var(--warn-bd)}
  .pf.cancelled .pf-ic{background:var(--err-bg);color:var(--err-fg);border-color:var(--err-bd)}
  .pf .eyebrow{margin-bottom:6px}
  .pf.paid .eyebrow{color:var(--ok-fg)}
  .pf.pending .eyebrow{color:var(--warn-fg)}
  .pf.cancelled .eyebrow{color:var(--err-fg)}
  .pf-title{font-family:var(--display);font-weight:900;font-stretch:115%;font-style:italic;text-transform:uppercase;font-size:30px;line-height:1;letter-spacing:-.015em}
  .pf-msg{color:var(--soft);font-size:14px;line-height:1.5;margin-top:10px;max-width:34ch}
  .pf-card .kv .v{overflow-wrap:anywhere}
  .pf-card .disc{color:var(--ok-fg)}
  .pf-card .kv.tot .v{font-family:var(--display);font-weight:900;font-stretch:112%;font-style:italic;font-size:19px}
  .pf-actions{display:flex;flex-direction:column;gap:10px;margin-top:6px}
</style>
@endverbatim
@endpush

@section('content')
@php
  $status = $reg->payment_status ?? 'pending';
  $map = [
    'paid' => [__('Pembayaran Berhasil'), __('Pendaftaranmu sudah lunas. Sampai jumpa di garis start! 🏃')],
    'pending' => [__('Menunggu Pembayaran'), __('Pembayaran kamu belum selesai. Selesaikan agar slot tetap aman.')],
    'cancelled' => [__('Pembayaran Gagal'), __('Transaksi dibatalkan atau kedaluwarsa. Silakan coba bayar lagi.')],
  ];
  [$title, $msg] = $map[$status] ?? $map['pending'];
  $statusLabel = ['pending' => __('Menunggu'), 'paid' => __('Lunas'), 'cancelled' => __('Dibatalkan')][$status] ?? ucfirst($status);
@endphp

<div class="card pf {{ $status }}">
  <div class="pf-ic" aria-hidden="true">
    @if($status === 'paid')
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
    @elseif($status === 'cancelled')
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
    @else
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
    @endif
  </div>
  <div class="eyebrow">{{ __('Status Pembayaran') }}</div>
  <h1 class="pf-title">{{ $title }}</h1>
  <p class="pf-msg">{{ $msg }}</p>
</div>

@if($reg)
<div class="card pf-card">
  <div class="card-h">{{ __('Rincian') }}</div>
  <div class="kv"><span class="k">{{ __('No. Registrasi') }}</span><span class="v">{{ $reg->nomor_registrasi }}</span></div>
  <div class="kv"><span class="k">{{ __('Kategori') }}</span><span class="v">{{ $reg->category->distance ?? '' }} · {{ $reg->category->name ?? '' }}</span></div>
  @php
    $base = $reg->baseAmount();
    $disc = (int) $reg->discount_amount;
    $gross = $base + $disc;
    $fee = $reg->serviceFee();
  @endphp
  <div class="kv"><span class="k">{{ __('Biaya Pendaftaran') }}</span><span class="v">IDR {{ number_format($gross, 0, ',', '.') }}</span></div>
  @if($disc > 0)
  <div class="kv"><span class="k">Voucher <strong>{{ $reg->discount_code }}</strong></span><span class="v disc">− IDR {{ number_format($disc, 0, ',', '.') }}</span></div>
  @endif
  @if($fee > 0)
  <div class="kv"><span class="k">{{ __('Biaya Layanan') }} <span class="info-i">?<span class="bubble">{{ __('Biaya untuk pengelolaan sistem pendaftaran, e-ticket, dan dukungan peserta.') }}</span></span></span><span class="v">IDR {{ number_format($fee, 0, ',', '.') }}</span></div>
  @endif
  <div class="kv tot"><span class="k">Total</span><span class="v">IDR {{ number_format($base + $fee, 0, ',', '.') }}</span></div>
  <div class="kv"><span class="k">{{ __('Metode') }}</span><span class="v">{{ $reg->pay }}</span></div>
  <div class="kv"><span class="k">Status</span><span class="v"><span class="badge {{ $reg->payment_status }}">{{ $statusLabel }}</span></span></div>
  @if($reg->paid_at)
    <div class="kv"><span class="k">{{ __('Dibayar') }}</span><span class="v">{{ $reg->paid_at->translatedFormat('d M Y · H:i') }}</span></div>
  @endif
</div>
@endif

<div class="pf-actions">
  @if($reg && $reg->payment_status === 'pending' && ! \App\Models\GtrSetting::registrationClosed())
    <form method="POST" action="{{ route('gtr.payment.pay', $reg) }}">
      @csrf
      <button type="submit" class="btn block">{{ __('Bayar Lagi') }}</button>
    </form>
  @endif
  <a class="btn-blue block" href="{{ route('gtr.account.race') }}">{{ __('Lihat My Race') }}</a>
  <a class="btn-2 block" href="{{ route('gtr.account.transaction') }}">{{ __('Kembali ke Riwayat Transaksi') }}</a>
</div>
@endsection
