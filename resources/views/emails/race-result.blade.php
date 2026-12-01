@php
  $reg = $registration;
  $cat = $reg->category;
  $result = $reg->result;
  $setting = \App\Models\GtrSetting::first();
  $finisher = $result?->status === 'finisher';
  $finishers = \App\Models\GtrResult::where('gtr_category_id', $reg->gtr_category_id)->where('status', 'finisher')->whereNotNull('rank_overall');
  $catTotal = $finisher ? (clone $finishers)->count() : 0;
  $genderTotal = $finisher && $result->rank_gender
    ? (clone $finishers)->whereNotNull('rank_gender')->whereHas('registration', fn ($q) => $q->where('gender', $reg->gender))->count()
    : 0;
  $time = \App\Models\GtrResult::formatMs($result?->gun_time_ms, false);
  $km = (float) ($cat->total_km ?? 0);
  $pace = $finisher && $km > 0 && $result->gun_time_ms ? (int) round($result->gun_time_ms / 1000 / $km) : null;
  $genderLabel = $reg->genderCode() === 'F' ? 'Putri' : 'Putra';
  $statusLabel = ['finisher' => 'FINISHER', 'dnf' => 'DNF (Did Not Finish)', 'dq' => 'DQ (Diskualifikasi)'][$result?->status] ?? strtoupper((string) $result?->status);
  $myUrl = $reg->bib_number ? route('gtr.result', $reg->bib_number) : null;
  $allUrl = route('gtr.results');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hasil Lomba</title>
</head>
<body style="margin:0;padding:0;background:#f1f4f9;font-family:Arial,Helvetica,sans-serif;color:#1a1a1a">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f1f4f9;padding:24px 0">
    <tr>
      <td align="center">
        <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:14px;overflow:hidden;box-shadow:0 8px 30px rgba(15,38,128,.1)">

          <tr>
            <td style="background:#101010;padding:28px 32px;color:#ffffff;border-bottom:4px solid #E53935">
              <div style="font-size:12px;letter-spacing:2px;text-transform:uppercase;opacity:.75;margin-bottom:6px">{{ $setting->title ?? 'Gerung Trail Run 2026' }} · Hasil Lomba</div>
              <div style="font-size:22px;font-weight:800">{{ $finisher ? 'Selamat, kamu FINISHER! 🏅' : 'Terima kasih sudah berlari! 🙏' }}</div>
            </td>
          </tr>

          <tr>
            <td style="padding:28px 32px">
              <p style="margin:0 0 14px;font-size:15px;line-height:1.6">Halo <strong>{{ $reg->full_name }}</strong>,</p>
              <p style="margin:0 0 20px;font-size:14px;line-height:1.7;color:#444">
                @if($finisher)
                  Terima kasih sudah menaklukkan Bukit Keteri bersama kami. Ini hasil lombamu:
                @else
                  Terima kasih sudah berjuang di lintasan Gerung Trail Run 2026. Ini catatan lombamu:
                @endif
              </p>

              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e6e9f2;border-radius:12px;overflow:hidden;font-size:14px;margin:0 0 20px">
                <tr><td style="padding:10px 16px;color:#667;width:40%">Kategori · BIB</td><td style="padding:10px 16px;font-weight:800">{{ $cat->distance ?: $cat->name }} · {{ $reg->bib_number ?: '-' }}</td></tr>
                <tr><td style="padding:10px 16px;color:#667;border-top:1px solid #eef">Status</td><td style="padding:10px 16px;font-weight:800;border-top:1px solid #eef;color:{{ $finisher ? '#15803d' : '#b91c1c' }}">{{ $statusLabel }}</td></tr>
                @if($finisher)
                <tr><td style="padding:10px 16px;color:#667;border-top:1px solid #eef">Waktu (gun time)</td><td style="padding:10px 16px;font-weight:800;font-size:20px;border-top:1px solid #eef">{{ $time }}</td></tr>
                @if($pace)
                <tr><td style="padding:10px 16px;color:#667;border-top:1px solid #eef">Pace rata-rata</td><td style="padding:10px 16px;font-weight:700;border-top:1px solid #eef">{{ intdiv($pace, 60) }}:{{ str_pad((string) ($pace % 60), 2, '0', STR_PAD_LEFT) }} /km</td></tr>
                @endif
                <tr><td style="padding:10px 16px;color:#667;border-top:1px solid #eef">Peringkat kategori</td><td style="padding:10px 16px;font-weight:700;border-top:1px solid #eef">#{{ $result->rank_overall }} dari {{ $catTotal }} finisher</td></tr>
                @if($result->rank_gender)
                <tr><td style="padding:10px 16px;color:#667;border-top:1px solid #eef">Peringkat {{ $genderLabel }}</td><td style="padding:10px 16px;font-weight:700;border-top:1px solid #eef">#{{ $result->rank_gender }} dari {{ $genderTotal }}</td></tr>
                @endif
                @endif
              </table>

              <div style="margin:0 0 20px;padding:14px 16px;border-radius:12px;background:#fff8e6;border:1px solid #f5d48a;font-size:13px;line-height:1.7;color:#5b4511">
                <strong>Catatan hasil sementara:</strong> sistem timing GTR 2026 menggunakan scan BIB manual oleh marshal, sehingga masih mungkin ada sedikit kekeliruan pada data finish. Hasil akan diverifikasi bertahap oleh panitia, dan waktu/peringkat bisa diperbarui. Halaman hasil selalu menampilkan data terbaru.
              </div>

              @if($myUrl)
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                <tr>
                  <td align="center">
                    <a href="{{ $myUrl }}" style="display:inline-block;background:#E53935;color:#ffffff;text-decoration:none;font-size:15px;font-weight:700;padding:14px 34px;border-radius:10px">Lihat Detail Hasil Saya →</a>
                    <div style="margin-top:8px;font-size:12px;color:#777">Split per pos{{ $finisher ? ', e-sertifikat & kartu story' : '' }}</div>
                  </td>
                </tr>
              </table>
              @endif

              <p style="margin:22px 0 0;font-size:14px;line-height:1.7;color:#444">
                Hasil lengkap semua peserta bisa dilihat di:<br>
                <a href="{{ $allUrl }}" style="color:#E53935;font-weight:700">{{ $allUrl }}</a>
              </p>

              <p style="margin:22px 0 0;font-size:13px;line-height:1.7;color:#666">
                Ada yang kurang pas dengan hasilmu? Balas email ini dengan nomor BIB kamu, tim timing akan mengecek.<br><br>
                Sampai jumpa di edisi berikutnya! 🏃<br>Salam, Panitia {{ $setting->title ?? 'Gerung Trail Run 2026' }}.
              </p>
            </td>
          </tr>

          <tr>
            <td style="background:#101010;padding:18px 32px;color:#9a9a9a;font-size:11px;line-height:1.6">
              Email ini dikirim otomatis ke peserta Gerung Trail Run 2026.
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
