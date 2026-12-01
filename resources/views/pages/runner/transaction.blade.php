@extends('layouts.runner-app')
@section('title', __('Riwayat Transaksi') . ' — ' . __('Akun Peserta') . ' GTR')
@section('app-title', __('Riwayat Transaksi'))

@push('styles')
@verbatim
<style>
  .back{display:inline-flex;align-items:center;gap:6px;min-height:44px;margin:-8px 0 4px;font-weight:700;font-size:13px;color:var(--soft)}
  .trx{display:flex;justify-content:space-between;align-items:flex-start;gap:12px}
  .trx > div{min-width:0}
  .trx .nm{font-family:var(--display);font-weight:900;font-stretch:112%;font-style:italic;text-transform:uppercase;font-size:19px;line-height:1.05;overflow-wrap:anywhere}
  .trx .mt{font-size:12.5px;color:var(--mute);margin-top:5px}
  .trx .r{flex-shrink:0;display:flex;flex-direction:column;align-items:flex-end;gap:8px}
  .trx .amt{font-size:21px;white-space:nowrap}
  .trx .amt small{font-size:12px;color:var(--soft);margin-right:3px}
  .trx-detail{margin-top:14px;padding-top:6px;border-top:1px dashed var(--line)}
  .trx-detail .kv{padding:8px 0;font-size:13.5px;border-bottom:none}
  .trx-detail .kv .v{overflow-wrap:anywhere}
  .trx-detail .kv.tot{border-top:1px solid var(--line);margin-top:4px;padding-top:10px}
  .trx-detail .kv.tot .v{font-family:var(--display);font-weight:900;font-stretch:112%;font-style:italic;font-size:17px}
  .trx-detail .disc{color:var(--ok-fg)}
  .trx-foot{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-top:12px;padding-top:14px;border-top:1px solid var(--line)}
  .trx-foot .note{font-size:13px;color:var(--soft)}
  .trx-foot .ok{font-size:13px;color:var(--ok-fg);font-weight:700}
</style>
@endverbatim
@endpush

@section('content')
<a href="{{ route('gtr.account.profile') }}" class="back">← {{ __('Profil') }}</a>
<div class="sec-title">{{ __('Riwayat Transaksi') }}</div>
<div class="sec-sub">{{ __('Riwayat & pembayaran pendaftaranmu.') }}</div>

@forelse($registrations as $reg)
  @php
    $base = $reg->baseAmount();
    $disc = (int) $reg->discount_amount;
    $gross = $base + $disc;
    $fee = $reg->serviceFee();
    $total = $base + $fee;
    $statusLabel = ['pending' => __('Menunggu'), 'paid' => __('Lunas'), 'cancelled' => __('Dibatalkan')][$reg->payment_status] ?? ucfirst($reg->payment_status);
  @endphp
  <div class="card">
    <div class="trx">
      <div>
        <div class="nm">{{ $reg->category->distance ?? '' }} · {{ $reg->category->name ?? '-' }}</div>
        <div class="mt">{{ optional($reg->registered_at)->translatedFormat('d M Y · H:i') }}</div>
      </div>
      <div class="r">
        <div class="amt num"><small>IDR</small>{{ number_format($total, 0, ',', '.') }}</div>
        <span class="badge {{ $reg->payment_status }}">{{ $statusLabel }}</span>
      </div>
    </div>

    <div class="trx-detail">
      <div class="kv"><span class="k">{{ __('No. Order') }}</span><span class="v">{{ $reg->nomor_registrasi }}</span></div>
      <div class="kv"><span class="k">{{ __('Metode') }}</span><span class="v">{{ $reg->pay }}</span></div>
      <div class="kv"><span class="k">{{ __('Biaya Pendaftaran') }}</span><span class="v">IDR {{ number_format($gross, 0, ',', '.') }}</span></div>
      @if($disc > 0)
      <div class="kv"><span class="k">Voucher <strong>{{ $reg->discount_code }}</strong></span><span class="v disc">− IDR {{ number_format($disc, 0, ',', '.') }}</span></div>
      @endif
      @if($fee > 0)
      <div class="kv"><span class="k">{{ __('Biaya Layanan') }} <span class="info-i">?<span class="bubble">{{ __('Biaya untuk pengelolaan sistem pendaftaran, e-ticket, dan dukungan peserta.') }}</span></span></span><span class="v">IDR {{ number_format($fee, 0, ',', '.') }}</span></div>
      @endif
      @if($reg->paid_at)
        <div class="kv"><span class="k">{{ __('Dibayar') }}</span><span class="v">{{ $reg->paid_at->translatedFormat('d M Y · H:i') }}</span></div>
      @endif
      <div class="kv tot"><span class="k">Total</span><span class="v">IDR {{ number_format($total, 0, ',', '.') }}</span></div>
    </div>

    @if($reg->payment_status === 'pending')
      <div class="trx-foot">
        @if(\App\Models\GtrSetting::registrationClosed())
          <span class="note">{{ __('Pendaftaran & pembayaran sudah ditutup') }}</span>
        @else
        <span class="note">{{ __('Menunggu pembayaran') }}</span>
        <form method="POST" action="{{ route('gtr.payment.pay', $reg) }}">
          @csrf
          <button type="submit" class="btn">{{ __('Bayar Sekarang') }}</button>
        </form>
        @endif
      </div>
    @elseif($reg->payment_status === 'paid')
      <div class="trx-foot">
        <span class="ok">✓ {{ __('Lunas') }}{{ $reg->paid_at ? ' · ' . $reg->paid_at->translatedFormat('d M Y') : '' }}</span>
      </div>
    @endif
  </div>
@empty
  <div class="card"><div class="empty">{{ __('Belum ada transaksi. Daftar lomba dulu di tab Home.') }}</div></div>
@endforelse
@endsection
