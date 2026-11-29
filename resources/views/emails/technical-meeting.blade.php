@php
  $reg = $registration;
  $cat = $reg->category;
  $setting = \App\Models\GtrSetting::first();
  $poster = storage_path('app/private/gtr-technical-meeting.jpg');
  $maps = 'https://maps.app.goo.gl/Egpvr7351zbLoBjk6';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Undangan Technical Meeting</title>
</head>
<body style="margin:0;padding:0;background:#f1f4f9;font-family:Arial,Helvetica,sans-serif;color:#1a1a1a">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f1f4f9;padding:24px 0">
    <tr>
      <td align="center">
        <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:14px;overflow:hidden;box-shadow:0 8px 30px rgba(15,38,128,.1)">

          <!-- Header -->
          <tr>
            <td style="background:#0F2680;padding:28px 32px;color:#ffffff">
              <div style="font-size:12px;letter-spacing:2px;text-transform:uppercase;opacity:.85;margin-bottom:6px">{{ $setting->title ?? 'Gerung Trail Run 2026' }}</div>
              <div style="font-size:22px;font-weight:800">Undangan Technical Meeting 📣</div>
            </td>
          </tr>

          <!-- Body -->
          <tr>
            <td style="padding:28px 32px">
              <p style="margin:0 0 14px;font-size:15px;line-height:1.6">
                Halo <strong>{{ $reg->full_name }}</strong>,
              </p>
              <p style="margin:0 0 20px;font-size:14px;line-height:1.7;color:#444">
                Jelang race day besok, panitia mengundang kamu hadir di <strong>Technical Meeting Gerung Trail Run 2026</strong>. Kami akan menjelaskan rute, cut off time, water station, aturan lomba, dan alur di race village. Yuk datang sekalian ambil race pack kalau belum!
              </p>

              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e6e9f2;border-radius:12px;overflow:hidden;font-size:14px;margin:0 0 22px">
                <tr><td style="padding:10px 16px;color:#667">Hari / Tanggal</td><td align="right" style="padding:10px 16px;font-weight:700">Sabtu, 28 November 2026</td></tr>
                <tr><td style="padding:10px 16px;color:#667;border-top:1px solid #eef">Jam</td><td align="right" style="padding:10px 16px;border-top:1px solid #eef;font-weight:700">17.00 – 18.00 WITA</td></tr>
                <tr><td style="padding:10px 16px;color:#667;border-top:1px solid #eef">Tempat</td><td align="right" style="padding:10px 16px;border-top:1px solid #eef;font-weight:700">Gelora Mini Soccer Gerung</td></tr>
                <tr><td style="padding:10px 16px;color:#667;border-top:1px solid #eef">Alamat</td><td align="right" style="padding:10px 16px;border-top:1px solid #eef">Jl. Soekarno-Hatta, Dasan Geres, Kec. Gerung, Lombok Barat</td></tr>
                <tr><td style="padding:10px 16px;color:#667;border-top:1px solid #eef">Kategori · BIB</td><td align="right" style="padding:10px 16px;border-top:1px solid #eef">{{ $cat->name ?? '-' }} · {{ $reg->bib_number ?: '-' }}</td></tr>
              </table>

              <p style="margin:0 0 22px;text-align:center">
                <a href="{{ $maps }}" style="display:inline-block;background:#0F2680;color:#ffffff;text-decoration:none;font-weight:700;font-size:14px;padding:12px 22px;border-radius:999px">📍 Buka Lokasi di Google Maps</a>
              </p>

              @if(isset($message) && is_file($poster))
              <p style="margin:0 0 22px;text-align:center">
                <img src="{{ $message->embed($poster) }}" alt="Poster Technical Meeting GTR 2026" width="536" style="max-width:100%;height:auto;border-radius:12px;display:block;margin:0 auto">
              </p>
              @endif

              <p style="margin:0;font-size:13px;line-height:1.7;color:#666">
                Sampai jumpa sore ini, dan sampai jumpa di garis start besok!<br><br>
                Salam, Panitia {{ $setting->title ?? 'Gerung Trail Run 2026' }}.
              </p>
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="background:#0b1533;padding:18px 32px;color:#aab;font-size:11px;line-height:1.6">
              Email ini dikirim oleh panitia kepada peserta terdaftar GTR 2026 · runnersgerung.site
            </td>
          </tr>

        </table>
      </td>
    </tr>
  </table>
</body>
</html>
