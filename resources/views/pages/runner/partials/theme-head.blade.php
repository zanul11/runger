{{--
  Design system Runger App (terang/gelap). Dimuat di <head> layout app & auth, SEBELUM CSS halaman.
  - Tema: localStorage `runger-theme` = light | dark | (kosong = ikut sistem). Diset ke <html data-theme> sebelum render → tanpa kedip.
  - Bahasa: cookie `runger_lang` (id|en) dibaca middleware SetRunnerLocale.
  Aturan token: --blue / --red = warna LATAR tombol/chip (teks putih). Untuk TEKS/ikon berwarna pakai --link / --red-fg.
  Semua pasangan teks/latar lolos WCAG AA (≥4.5:1) di kedua tema.
--}}
<script>
  (function () {
    var t; try { t = localStorage.getItem('runger-theme'); } catch (e) {}
    var dark = t === 'dark' || (t !== 'light' && window.matchMedia && matchMedia('(prefers-color-scheme: dark)').matches);
    document.documentElement.dataset.theme = dark ? 'dark' : 'light';
    document.documentElement.dataset.themePref = t === 'dark' || t === 'light' ? t : 'system';
  })();
</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo:ital,wdth,wght@0,100..125,700..900;1,100..125,700..900&family=Plus+Jakarta+Sans:wght@400..800&display=swap" rel="stylesheet">
@verbatim
<style>
  :root{
    color-scheme:light;
    --font:'Plus Jakarta Sans',system-ui,sans-serif;
    --display:'Archivo','Plus Jakarta Sans',sans-serif;
    /* permukaan */
    --page:#E9ECF3; --ink:#F2F4F8; --card:#FFFFFF; --surface-2:#F2F4F8; --surface-3:#E7EAF1; --line:#E3E7EF;
    /* teks */
    --text:#0F1830; --soft:#4B5468; --mute:#636B80;
    /* brand: latar (teks putih) */
    --red:#D32F2F; --red-deep:#C62828; --blue:#1B3FAE; --blue-deep:#0F2680; --blue-bright:#2F5BE0;
    /* brand: teks/ikon */
    --red-fg:#C62828; --link:#1B3FAE;
    /* status (bg/fg/border) */
    --ok-bg:#E8F7EE; --ok-fg:#15803D; --ok-bd:#B7E4C7;
    --warn-bg:#FFF6E0; --warn-fg:#A15C07; --warn-bd:#F6DFA0;
    --err-bg:#FDECEA; --err-fg:#B42318; --err-bd:#F7C6C0;
    --info-bg:#EAF0FF; --info-fg:#1B3FAE; --info-bd:#C9D5FB;
    /* app bar & hero selalu gelap di kedua tema */
    --bar:#0E1016; --bar-2:#191C24;
    --shadow:0 1px 2px rgba(15,24,48,.05),0 10px 28px rgba(15,24,48,.07);
    --shadow-lg:0 18px 44px rgba(15,24,48,.16);
    --r:20px; --r-sm:14px;
  }
  :root[data-theme="dark"]{
    color-scheme:dark;
    --page:#07080B; --ink:#0C0E13; --card:#161A22; --surface-2:#1E232D; --surface-3:#262C38; --line:#2A2F3A;
    --text:#EEF1F7; --soft:#AEB6C7; --mute:#8D96AA;
    --red:#D32F2F; --red-deep:#B71C1C; --blue:#3355E6; --blue-deep:#2444C9; --blue-bright:#8EA6FF;
    --red-fg:#FF8A80; --link:#9DB2FF;
    --ok-bg:#10291B; --ok-fg:#4ADE80; --ok-bd:#1E4D33;
    --warn-bg:#2B2210; --warn-fg:#FBBF24; --warn-bd:#54431C;
    --err-bg:#311819; --err-fg:#FF8A80; --err-bd:#5C2A2A;
    --info-bg:#182040; --info-fg:#9DB2FF; --info-bd:#2B3A75;
    --bar:#0E1016; --bar-2:#161A22;
    --shadow:0 1px 2px rgba(0,0,0,.4),0 10px 28px rgba(0,0,0,.35);
    --shadow-lg:0 18px 44px rgba(0,0,0,.55);
  }
  *{box-sizing:border-box;margin:0;padding:0}
  html{-webkit-text-size-adjust:100%;background:var(--page)}
  body{font-family:var(--font);background:var(--page);color:var(--text);-webkit-font-smoothing:antialiased;-webkit-tap-highlight-color:transparent;transition:background-color .2s,color .2s}
  a{color:inherit;text-decoration:none}
  img{max-width:100%}
  :focus-visible{outline:3px solid var(--blue-bright);outline-offset:2px;border-radius:6px}
  @media (prefers-reduced-motion:reduce){*,*::before,*::after{transition-duration:.01ms!important;animation-duration:.01ms!important;scroll-behavior:auto!important}}

  /* ===== Komponen bersama (dipakai semua halaman) ===== */
  /* judul halaman & section */
  .sec-title{font-family:var(--display);font-weight:900;font-stretch:112%;font-style:italic;text-transform:uppercase;font-size:28px;line-height:1;letter-spacing:-.015em;margin-bottom:6px;color:var(--text)}
  .sec-sub{color:var(--soft);font-size:14px;line-height:1.5;margin-bottom:18px}
  .ttl{display:flex;align-items:center;justify-content:space-between;gap:10px;margin:24px 2px 12px}
  .ttl h2{font-family:var(--display);font-weight:800;font-stretch:112%;font-style:italic;text-transform:uppercase;font-size:16px;letter-spacing:0;color:var(--text);display:flex;align-items:center;gap:10px}
  .ttl h2::before{content:'';width:5px;height:16px;border-radius:2px;background:var(--red);transform:skewX(-14deg)}
  .ttl a{font-weight:700;font-size:13px;color:var(--link);min-height:44px;display:inline-flex;align-items:center}
  /* eyebrow / label kecil */
  .eyebrow,.card-h{font-weight:800;font-size:11.5px;letter-spacing:.1em;text-transform:uppercase;font-style:italic;color:var(--red-fg)}
  .card-h{margin-bottom:14px}
  /* angka besar ala papan skor */
  .num{font-family:var(--display);font-weight:900;font-stretch:118%;font-style:italic;letter-spacing:-.02em;font-variant-numeric:tabular-nums;line-height:1}
  /* kartu */
  .card{background:var(--card);border:1px solid var(--line);border-radius:var(--r);padding:18px;margin-bottom:14px;box-shadow:var(--shadow)}
  .card.flat{box-shadow:none}
  /* kartu "hero" gelap dengan garis miring merah (dipakai BIB, countdown, dll.) */
  .card-hero{position:relative;overflow:hidden;isolation:isolate;background:linear-gradient(135deg,var(--bar-2),var(--bar));color:#fff;border-radius:var(--r);padding:20px;margin-bottom:14px;box-shadow:var(--shadow-lg)}
  .card-hero::before{content:'';position:absolute;z-index:-1;right:-30px;top:-20px;width:120px;height:200%;background:linear-gradient(180deg,var(--red),#FF5A4E);transform:skewX(-18deg);opacity:.9}
  .card-hero::after{content:'';position:absolute;z-index:-1;right:70px;top:-20px;width:14px;height:200%;background:var(--red);transform:skewX(-18deg);opacity:.55}
  .card-hero .soft{color:rgba(255,255,255,.72)}
  /* tombol */
  .btn,.btn-blue,.btn-2{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:48px;padding:12px 20px;border-radius:var(--r-sm);border:none;cursor:pointer;
    font-family:var(--display);font-weight:800;font-stretch:110%;font-style:italic;text-transform:uppercase;letter-spacing:.02em;font-size:14px;transition:transform .12s,background .2s,box-shadow .2s}
  .btn{background:var(--red);color:#fff;box-shadow:0 8px 20px rgba(211,47,47,.28)}
  .btn:hover{background:var(--red-deep)}
  .btn-blue{background:var(--blue);color:#fff}
  .btn-blue:hover{background:var(--blue-deep)}
  .btn-2{background:var(--surface-2);color:var(--text);border:1px solid var(--line)}
  .btn:active,.btn-blue:active,.btn-2:active{transform:scale(.97)}
  .btn[disabled],.btn-blue[disabled],.btn-2[disabled]{opacity:.5;cursor:not-allowed;transform:none}
  .btn.block,.btn-blue.block,.btn-2.block{width:100%}
  .btn svg,.btn-blue svg,.btn-2 svg{width:18px;height:18px}
  /* chip & badge status */
  .chip{display:inline-flex;align-items:center;gap:6px;padding:6px 11px;border-radius:999px;font-weight:700;font-size:12px;background:var(--surface-2);color:var(--soft);border:1px solid var(--line)}
  .badge{font-weight:800;font-size:11px;letter-spacing:.08em;text-transform:uppercase;padding:5px 11px;border-radius:999px;border:1px solid transparent}
  .badge.pending{background:var(--warn-bg);color:var(--warn-fg);border-color:var(--warn-bd)}
  .badge.paid,.badge.confirmed,.badge.ok{background:var(--ok-bg);color:var(--ok-fg);border-color:var(--ok-bd)}
  .badge.cancelled{background:var(--surface-2);color:var(--mute);border-color:var(--line)}
  .badge.err{background:var(--err-bg);color:var(--err-fg);border-color:var(--err-bd)}
  /* alert */
  .alert{padding:12px 14px;border-radius:var(--r-sm);font-size:13.5px;line-height:1.5;margin-bottom:16px;border:1px solid}
  .alert.ok,.app-ok{background:var(--ok-bg);color:var(--ok-fg);border-color:var(--ok-bd)}
  .alert.warn{background:var(--warn-bg);color:var(--warn-fg);border-color:var(--warn-bd)}
  .alert.err{background:var(--err-bg);color:var(--err-fg);border-color:var(--err-bd)}
  .alert.info{background:var(--info-bg);color:var(--info-fg);border-color:var(--info-bd)}
  .app-ok{padding:12px 14px;border-radius:var(--r-sm);font-size:13.5px;margin-bottom:16px;border:1px solid}
  /* form */
  .inp{width:100%;min-height:48px;padding:12px 15px;border:1.5px solid var(--line);border-radius:var(--r-sm);font-size:16px;font-family:inherit;background:var(--surface-2);color:var(--text);transition:border-color .15s,box-shadow .15s,background .15s}
  .inp::placeholder{color:var(--mute);opacity:.8}
  .inp:focus{outline:none;border-color:var(--blue-bright);background:var(--card);box-shadow:0 0 0 4px color-mix(in srgb,var(--blue-bright) 20%,transparent)}
  /* baris key/value */
  .kv{display:flex;justify-content:space-between;gap:12px;padding:12px 0;border-bottom:1px solid var(--line);font-size:14px}
  .kv:last-child{border-bottom:none}
  .kv .k{color:var(--soft)}
  .kv .v{font-weight:700;text-align:right}
  .empty{text-align:center;color:var(--mute);font-size:14px;padding:28px 10px}
  .muted{color:var(--mute)} .soft{color:var(--soft)} .link{color:var(--link);font-weight:700}

  /* ===== Lembar pengaturan (tema & bahasa) ===== */
  .sheet{position:fixed;inset:0;z-index:80;display:flex;align-items:flex-end;justify-content:center}
  .sheet[hidden]{display:none}
  .sheet-bg{position:absolute;inset:0;background:rgba(4,6,10,.6);backdrop-filter:blur(3px);animation:sh-fade .2s ease}
  .sheet-card{position:relative;width:100%;max-width:480px;background:var(--card);color:var(--text);border-radius:26px 26px 0 0;padding:10px 20px calc(20px + env(safe-area-inset-bottom));animation:sh-up .25s ease;border-top:1px solid var(--line)}
  .sheet-grab{display:block;width:44px;height:5px;border-radius:5px;background:var(--surface-3);margin:0 auto 16px}
  .sheet h3{font-family:var(--display);font-weight:900;font-stretch:112%;font-style:italic;text-transform:uppercase;font-size:20px;margin-bottom:16px}
  .seg-l{font-weight:700;font-size:13px;color:var(--soft);margin:14px 0 8px}
  .seg{display:grid;grid-auto-flow:column;grid-auto-columns:1fr;gap:4px;padding:4px;border-radius:16px;background:var(--surface-2);border:1px solid var(--line)}
  .seg button{min-height:46px;border:none;border-radius:12px;background:transparent;color:var(--soft);font-family:var(--font);font-weight:700;font-size:14px;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:7px}
  .seg button svg{width:17px;height:17px}
  .seg button[aria-pressed="true"]{background:var(--card);color:var(--text);box-shadow:0 2px 8px rgba(0,0,0,.12)}
  .sheet .btn-2{margin-top:20px}
  @keyframes sh-up{from{transform:translateY(40px);opacity:.4}}
  @keyframes sh-fade{from{opacity:0}}
</style>
@endverbatim
