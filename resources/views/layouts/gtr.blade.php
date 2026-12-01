<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>@yield('title', 'Gerung Trail Run 2026 — 1st Edition · Runger Anniversary')</title>
<meta name="description" content="@yield('description', 'Gerung Trail Run 2026 — race trail perdana di Lombok Barat. Bukit Keteri, Gerung. Dipersembahkan oleh Runners Gerung.')">

{{-- Thumbnail saat URL dibagikan (WhatsApp/FB/Twitter). Halaman override via @section('og_image', ...) --}}
<meta property="og:type" content="website">
<meta property="og:site_name" content="Gerung Trail Run 2026">
<meta property="og:title" content="@yield('title', 'Gerung Trail Run 2026 — 1st Edition · Runger Anniversary')">
<meta property="og:description" content="@yield('description', 'Gerung Trail Run 2026 — race trail perdana di Lombok Barat. Bukit Keteri, Gerung. Dipersembahkan oleh Runners Gerung.')">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="@yield('og_image', asset('assets/gtr/gallery/ari.jpeg'))">
<meta property="og:image:secure_url" content="@yield('og_image', asset('assets/gtr/gallery/ari.jpeg'))">
<meta property="og:image:width" content="@yield('og_image_w', '1200')">
<meta property="og:image:height" content="@yield('og_image_h', '630')">
<meta property="og:image:alt" content="@yield('og_image_alt', 'Gerung Trail Run 2026')">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="@yield('title', 'Gerung Trail Run 2026 — 1st Edition · Runger Anniversary')">
<meta name="twitter:description" content="@yield('description', 'Gerung Trail Run 2026 — race trail perdana di Lombok Barat. Bukit Keteri, Gerung. Dipersembahkan oleh Runners Gerung.')">
<meta name="twitter:image" content="@yield('og_image', asset('assets/gtr/gallery/ari.jpeg'))">

<link rel="icon" type="image/jpeg" href="{{ asset('assets/gtr/logo.jpeg') }}">
<link rel="apple-touch-icon" href="{{ asset('assets/gtr/logo.jpeg') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wght@500..900&family=Plus+Jakarta+Sans:wght@400..800&display=swap" rel="stylesheet">
@verbatim
<style>
  :root{
    --bg:#0A0A0A;
    --bg-soft:#141414;
    --card:#1A1A1A;
    --card-2:#222222;
    --line:rgba(255,255,255,.08);
    --line-strong:rgba(255,255,255,.18);
    --text:#FFFFFF;
    --text-soft:#B4B4B4;
    --text-mute:#7A7A7A;
    --red:#E53935;
    --red-deep:#C62828;
    --red-soft:rgba(229,57,53,.12);
  }
  *{box-sizing:border-box;margin:0;padding:0;min-width:0}
  html{scroll-behavior:smooth}
  html,body{
    background:var(--bg);color:var(--text);
    font-family:'Plus Jakarta Sans',sans-serif;-webkit-font-smoothing:antialiased;
    overflow-x:hidden;
  }
  a{color:inherit;text-decoration:none}
  img,video{display:block;max-width:100%}
  button{font-family:inherit;cursor:pointer;border:none;background:none;color:inherit}
  [id]{scroll-margin-top:78px}
  .wrap{max-width:1320px;margin:0 auto;padding:0 16px;width:100%}

  /* sub-pages (no hero): keep header solid + clear fixed nav */
  body.gtr-sub{padding-top:60px}
  body.gtr-sub nav.top{
    background:rgba(10,10,10,.9);backdrop-filter:blur(14px);
    border-bottom:1px solid rgba(255,255,255,.06);
  }

  /* ===== MOBILE-FIRST BASE ===== */

  /* NAV */
  nav.top{
    position:fixed;top:0;left:0;right:0;z-index:80;
    background:transparent;border-bottom:1px solid transparent;
    transition:background .3s ease, border-color .3s ease, backdrop-filter .3s ease;
  }
  nav.top.scrolled{
    background:rgba(10,10,10,.78);backdrop-filter:blur(14px);
    border-bottom:1px solid rgba(255,255,255,.06);
  }
  .nav-inner{
    max-width:1320px;margin:0 auto;padding:14px 16px;
    display:flex;align-items:center;gap:12px;justify-content:space-between;
  }
  .nav-logo{display:flex;align-items:center;gap:8px}
  .nav-logo img{height:32px;width:auto;border-radius:4px}
  .nav-divider{width:1px;height:22px;background:rgba(255,255,255,.2);display:inline-block}
  .nav-runger{height:24px !important;border-radius:0 !important;opacity:.95}
  .nav-links{display:none}
  .nav-cta{
    display:inline-flex;align-items:center;gap:6px;
    padding:10px 16px;border-radius:999px;
    background:var(--red);color:#fff;
    font-family:'Archivo',sans-serif;font-weight:700;
    font-size:11px;letter-spacing:.08em;text-transform:uppercase;
    transition:background .2s, transform .15s;
  }
  .nav-cta:hover{background:var(--red-deep);transform:translateY(-1px)}
  .nav-cta .arr{
    display:inline-flex;align-items:center;justify-content:center;
    width:18px;height:18px;background:#fff;color:var(--red);
    border-radius:50%;font-size:11px;font-weight:800;
  }
  .nav-burger{
    width:38px;height:38px;display:inline-flex;align-items:center;justify-content:center;
    border:1px solid rgba(255,255,255,.18);border-radius:50%;color:#fff;
  }
  .nav-burger span{display:block;width:14px;height:1.5px;background:#fff;position:relative}
  .nav-burger span::before,.nav-burger span::after{
    content:'';position:absolute;left:0;width:14px;height:1.5px;background:#fff;
  }
  .nav-burger span::before{top:-4px}
  .nav-burger span::after{top:4px}

  /* Mobile menu drawer */
  .nav-drawer{
    position:fixed;inset:0;z-index:90;background:rgba(10,10,10,.96);backdrop-filter:blur(16px);
    display:none;flex-direction:column;padding:80px 24px 24px;overflow-y:auto;
  }
  .nav-drawer.open{display:flex}
  .nav-drawer-close{
    position:absolute;top:14px;right:16px;width:38px;height:38px;
    display:inline-flex;align-items:center;justify-content:center;
    border:1px solid rgba(255,255,255,.18);border-radius:50%;color:#fff;font-size:20px;
  }
  .nav-drawer > a{
    padding:18px 0;border-bottom:1px solid var(--line);
    font-family:'Archivo',sans-serif;font-weight:700;
    font-size:18px;letter-spacing:.02em;text-transform:uppercase;color:#fff;
  }
  .nav-drawer > a.active{color:var(--red)}
  .nav-drawer .nav-cta{margin-top:24px;align-self:flex-start}
  /* drawer collapsible submenus */
  .nav-drawer details > summary{
    list-style:none;cursor:pointer;
    padding:18px 0;border-bottom:1px solid var(--line);
    font-family:'Archivo',sans-serif;font-weight:700;font-size:18px;
    letter-spacing:.02em;text-transform:uppercase;color:#fff;
    display:flex;justify-content:space-between;align-items:center;
  }
  .nav-drawer details > summary::-webkit-details-marker{display:none}
  .nav-drawer details > summary::after{content:'+';font-size:22px;color:var(--red);font-weight:700}
  .nav-drawer details[open] > summary::after{content:'–'}
  .nav-drawer .dd-links{display:flex;flex-direction:column;padding:4px 0 8px}
  .nav-drawer .dd-links a{
    padding:12px 0 12px 14px;border-bottom:1px solid var(--line);
    font-family:'Archivo',sans-serif;font-weight:600;font-size:13px;
    letter-spacing:.04em;text-transform:uppercase;color:var(--text-soft);
  }
  .nav-drawer .dd-links a:hover{color:#fff}
  .nav-drawer .dd-doc{display:flex;align-items:center;border-bottom:1px solid var(--line)}
  .nav-drawer .dd-doc a:first-child{flex:1;border-bottom:0}
  .nav-drawer .dd-doc .dd-en{flex:none;padding:5px 10px;border:1px solid rgba(255,255,255,.25);border-radius:999px;font-size:11px;font-weight:700;color:#fff}

  /* SECTION SCAFFOLD */
  section.block{padding:64px 0;background:var(--bg)}
  .block-head{text-align:center;margin-bottom:32px}
  .block-head .eye{
    font-family:'Archivo',sans-serif;font-size:11px;letter-spacing:.22em;
    text-transform:uppercase;color:var(--red);font-weight:700;margin-bottom:12px;
  }
  .block-head h2{
    font-family:'Archivo',sans-serif;font-weight:900;
    font-size:36px;line-height:.95;letter-spacing:-.02em;
    margin-bottom:14px;
  }
  .block-head p{font-size:14.5px;line-height:1.6;color:var(--text-soft);max-width:560px;margin:0 auto}

  /* HERO */
  .hero{
    position:relative;min-height:100vh;color:#fff;overflow:hidden;
    display:flex;align-items:flex-end;
  }
  .hero-video{
    position:absolute;inset:0;width:100%;height:100%;z-index:1;
    object-fit:cover;object-position:center;background:#000;
  }
  .hero-overlay{
    position:absolute;inset:0;z-index:2;pointer-events:none;
    background:linear-gradient(180deg, rgba(0,0,0,.45) 0%, rgba(0,0,0,.15) 30%, rgba(0,0,0,.25) 70%, rgba(0,0,0,.78) 100%);
  }
  .hero-eye{
    font-family:'Archivo',sans-serif;font-size:11px;letter-spacing:.2em;text-transform:uppercase;
    color:#fff;font-weight:700;display:inline-flex;align-items:center;gap:10px;margin-bottom:16px;opacity:.92;
  }
  .hero-eye::before{content:'';width:24px;height:2px;background:var(--red)}
  .hero-title{
    font-family:'Archivo',sans-serif;font-weight:900;font-size:clamp(46px,10vw,120px);
    line-height:.9;letter-spacing:-.02em;text-transform:uppercase;color:#fff;
    text-shadow:0 6px 30px rgba(0,0,0,.45);
  }
  .hero-title .accent{color:var(--red)}
  .hero-meta{display:flex;flex-wrap:wrap;gap:10px;margin-top:22px}
  .hero-meta .hm{
    display:inline-flex;align-items:center;gap:8px;background:rgba(0,0,0,.42);
    border:1px solid rgba(255,255,255,.22);backdrop-filter:blur(6px);
    padding:9px 14px;border-radius:999px;font-family:'Archivo',sans-serif;font-weight:700;font-size:12px;color:#fff;
  }
  .hero-meta .hm svg{width:15px;height:15px;color:var(--red);flex-shrink:0}
  .hero-cta{display:flex;gap:12px;flex-wrap:wrap;margin-top:26px}
  .btn-ghost{
    display:inline-flex;align-items:center;gap:10px;padding:15px 22px;border-radius:999px;
    background:transparent;color:#fff;border:1px solid rgba(255,255,255,.45);
    font-family:'Archivo',sans-serif;font-weight:700;font-size:12px;letter-spacing:.1em;text-transform:uppercase;
    transition:background .2s, border-color .2s;
  }
  .btn-ghost:hover{background:rgba(255,255,255,.1);border-color:#fff}
  .hero-inner{position:relative;z-index:3;width:100%;padding:120px 16px 60px}
  .hero-logos{
    position:absolute;top:70px;right:16px;z-index:3;
    display:flex;align-items:center;gap:12px;
  }
  .hero-logos img{height:46px;width:auto;filter:drop-shadow(0 2px 10px rgba(0,0,0,.6))}

  /* OVERVIEW */
  .overview{padding:64px 0 56px;background:var(--bg)}
  .ov-grid{display:flex;flex-direction:column;gap:32px}
  .ov-head .eye{
    font-family:'Archivo',sans-serif;font-size:11px;letter-spacing:.22em;
    text-transform:uppercase;color:var(--red);font-weight:700;margin-bottom:14px;
  }
  .ov-head h2{
    font-family:'Archivo',sans-serif;font-weight:900;
    font-size:42px;line-height:.95;letter-spacing:-.02em;text-transform:uppercase;
    margin-bottom:20px;
  }
  .ov-head p{font-size:14.5px;line-height:1.65;color:var(--text-soft);margin-bottom:14px}
  .ov-photos{
    display:grid;grid-template-columns:1.5fr 1fr;grid-template-rows:1fr 1fr;
    gap:10px;height:360px;
  }
  .ov-photo{
    border-radius:18px;overflow:hidden;background:#222;
    background-size:cover;background-position:center;
  }
  .ov-photo.big{grid-row:1 / span 2}

  /* INFO STRIP */
  .info-strip{
    margin-top:36px;padding:24px 18px;border-radius:18px;
    background:var(--card);border:1px solid var(--line);
    display:flex;flex-direction:column;gap:24px;
  }
  .info-block{display:flex;align-items:center;gap:14px}
  .info-block .ic{
    width:44px;height:44px;flex-shrink:0;border-radius:10px;
    background:var(--red-soft);color:var(--red);
    display:flex;align-items:center;justify-content:center;
  }
  .info-block .ic svg{width:22px;height:22px}
  .info-block .lab{
    font-family:'Archivo',sans-serif;font-size:10.5px;letter-spacing:.16em;
    text-transform:uppercase;color:var(--text-mute);font-weight:600;margin-bottom:3px;
  }
  .info-block .val{font-family:'Archivo',sans-serif;font-weight:700;font-size:16px;color:#fff;line-height:1.2}
  .info-block .sub{font-size:12px;color:var(--text-mute);margin-top:2px}
  .countdown-block{display:flex;flex-direction:column;gap:8px;flex:1}
  .cd-row{display:flex;align-items:center;gap:14px}
  .cd-row .ic{
    width:44px;height:44px;flex-shrink:0;border-radius:10px;
    background:var(--red-soft);color:var(--red);
    display:flex;align-items:center;justify-content:center;
  }
  .cd-row .lab{
    font-family:'Archivo',sans-serif;font-size:10.5px;letter-spacing:.16em;
    text-transform:uppercase;color:var(--text-mute);font-weight:600;
  }
  .cd-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:8px;margin-top:4px}
  .cd-cell{text-align:center}
  .cd-num{font-family:'Archivo',sans-serif;font-weight:800;font-size:30px;line-height:1;color:var(--red)}
  .cd-lab{font-family:'Archivo',sans-serif;font-size:9.5px;letter-spacing:.16em;text-transform:uppercase;color:var(--text-mute);margin-top:4px;font-weight:600}

  /* BTN */
  .btn-primary{
    display:inline-flex;align-items:center;gap:10px;
    padding:15px 22px;border-radius:999px;
    background:var(--red);color:#fff;
    font-family:'Archivo',sans-serif;font-weight:700;
    font-size:12px;letter-spacing:.1em;text-transform:uppercase;
    transition:background .2s, transform .15s;
  }
  .btn-primary:hover{background:var(--red-deep);transform:translateY(-2px)}
  .btn-primary .arr{
    display:inline-flex;align-items:center;justify-content:center;
    width:22px;height:22px;background:#fff;color:var(--red);
    border-radius:50%;font-size:12px;font-weight:800;
  }

  /* ===== RACE CATEGORY CARDS (photo concept) ===== */
  .race-grid{display:flex;flex-direction:column;gap:24px}
  .cat-card{
    position:relative;border-radius:22px;overflow:hidden;isolation:isolate;
    min-height:460px;display:flex;flex-direction:column;justify-content:flex-end;
    background-size:cover;background-position:center;background-color:#161616;
    border:1px solid rgba(255,255,255,.08);
    transition:transform .35s cubic-bezier(.22,1,.36,1), box-shadow .35s ease;
    will-change:transform;
  }
  .cat-card::before{
    content:'';position:absolute;inset:0;z-index:1;
    background:linear-gradient(180deg, rgba(0,0,0,.35) 0%, rgba(0,0,0,.12) 34%, rgba(0,0,0,.62) 64%, rgba(0,0,0,.94) 100%);
    transition:opacity .35s ease;
  }
  .cat-card:hover{transform:translateY(-8px);box-shadow:0 38px 80px rgba(0,0,0,.6)}
  .cat-card:hover::before{opacity:.88}
  .cat-top{
    position:absolute;top:16px;left:16px;right:16px;z-index:3;
    display:flex;justify-content:space-between;align-items:flex-start;gap:8px;
  }
  .cat-tag-left{
    display:inline-flex;align-items:center;gap:8px;padding:7px 12px;border-radius:999px;
    background:rgba(0,0,0,.5);backdrop-filter:blur(6px);border:1px solid rgba(255,255,255,.16);
    font-family:'Archivo',sans-serif;font-weight:800;font-size:11px;letter-spacing:.04em;color:#fff;
  }
  .cat-tag-left .dot{width:8px;height:8px;border-radius:50%}
  .cat-name-pill{
    display:inline-block;padding:8px 14px;background:var(--red);color:#fff;border-radius:999px;
    font-family:'Archivo',sans-serif;font-weight:800;font-size:12px;letter-spacing:.03em;
    box-shadow:0 8px 22px rgba(229,57,53,.45);
  }
  .cat-inner{position:relative;z-index:2;padding:24px 22px 22px;display:flex;flex-direction:column}
  .cat-dist{font-family:'Archivo',sans-serif;font-weight:900;font-size:54px;line-height:.9;letter-spacing:-.01em;color:#fff;margin-bottom:12px}
  .cat-desc{font-size:13.5px;line-height:1.55;color:rgba(255,255,255,.82);margin-bottom:20px;max-width:42ch}
  .cat-rows{display:flex;flex-direction:column;margin-bottom:20px;border-top:1px solid rgba(255,255,255,.16)}
  .cat-row{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:13px 0;border-bottom:1px solid rgba(255,255,255,.16)}
  .cat-row .k{font-size:13px;color:rgba(255,255,255,.72)}
  .cat-row .v{font-family:'Archivo',sans-serif;font-weight:800;font-size:14.5px;color:#fff;text-align:right}
  .cat-row .v.strike{
    position:relative;color:rgba(255,255,255,.5);font-weight:700;
    text-decoration:line-through;text-decoration-color:var(--red);text-decoration-thickness:2px;
  }
  .cat-btn{
    display:inline-flex;align-items:center;justify-content:center;gap:10px;
    padding:16px;border-radius:12px;
    background:linear-gradient(180deg,#FF5A56 0%,var(--red) 55%,var(--red-deep) 100%);color:#fff;
    font-family:'Archivo',sans-serif;font-weight:800;font-size:13px;letter-spacing:.1em;text-transform:uppercase;
    box-shadow:0 14px 32px rgba(229,57,53,.35);
    transition:transform .15s, filter .2s, letter-spacing .3s ease;
  }
  .cat-btn:hover{transform:translateY(-1px);filter:brightness(1.06);letter-spacing:.14em}
  .cat-btn .arr{transition:transform .2s}
  .cat-card:hover .cat-btn .arr{transform:translateX(4px)}

  /* RULES */
  .rules-list{display:flex;flex-direction:column;gap:12px}
  .rule{
    background:var(--card);border:1px solid var(--line);border-radius:14px;
    padding:18px 18px;display:flex;gap:14px;align-items:flex-start;
  }
  .rule .num{
    width:34px;height:34px;flex-shrink:0;border-radius:50%;
    background:var(--red-soft);color:var(--red);
    display:flex;align-items:center;justify-content:center;
    font-family:'Archivo',sans-serif;font-weight:800;font-size:13px;
  }
  .rule h4{
    font-family:'Archivo',sans-serif;font-weight:800;font-size:14.5px;
    letter-spacing:.01em;text-transform:uppercase;margin-bottom:5px;color:#fff;
  }
  .rule p{font-size:13.5px;line-height:1.55;color:var(--text-soft)}

  /* TABLE PLACEHOLDER */
  .placeholder{
    background:var(--card);border:1px solid var(--line);border-radius:18px;
    padding:48px 22px;text-align:center;
  }
  .placeholder .ph-icon{
    width:54px;height:54px;margin:0 auto 16px;border-radius:14px;
    background:var(--red-soft);color:var(--red);
    display:flex;align-items:center;justify-content:center;
  }
  .placeholder .ph-icon svg{width:26px;height:26px}
  .placeholder .ph-title{
    font-family:'Archivo',sans-serif;font-weight:800;font-size:18px;
    letter-spacing:.01em;text-transform:uppercase;margin-bottom:8px;
  }
  .placeholder .ph-sub{font-size:13.5px;color:var(--text-soft);line-height:1.5;max-width:420px;margin:0 auto 18px}
  .placeholder .ph-badge{
    display:inline-flex;align-items:center;gap:8px;padding:7px 14px;
    background:rgba(229,57,53,.12);color:var(--red);
    border:1px solid rgba(229,57,53,.35);border-radius:999px;
    font-family:'Archivo',sans-serif;font-size:11px;font-weight:700;
    letter-spacing:.16em;text-transform:uppercase;
  }
  .placeholder .ph-badge .pulse{width:6px;height:6px;background:var(--red);border-radius:50%;animation:pulse 1.6s infinite}
  @keyframes pulse{0%,100%{opacity:1}50%{opacity:.35}}

  /* SPONSOR / CONTACT */
  .sponsor-section{
    position:relative;padding:80px 0 88px;overflow:hidden;
    background:radial-gradient(ellipse 600px 300px at 20% 0%, rgba(229,57,53,.18), transparent 70%);
  }
  .sponsor-inner{text-align:center}
  .sponsor-inner h2{
    font-family:'Archivo',sans-serif;font-weight:900;
    font-size:34px;line-height:.95;letter-spacing:-.02em;color:#fff;margin-bottom:28px;
  }
  .sponsor-row{
    display:flex;align-items:stretch;justify-content:center;gap:10px;flex-wrap:wrap;
    margin:24px 0 40px;
  }
  /* Placeholder saat belum ada sponsor: ukurannya sama dengan kartu. */
  .sponsor-slot{
    flex:0 1 calc((100% - 20px) / 3);aspect-ratio:3/2;display:grid;place-items:center;
    border:1px dashed rgba(255,255,255,.2);border-radius:14px;opacity:.65;
    font-family:'Archivo',sans-serif;font-size:11px;letter-spacing:.18em;
    text-transform:uppercase;color:var(--text-mute);font-weight:600;
  }
  /* Kartu sponsor: plat logo besar + nama sponsor di bawahnya. */
  .sponsor-card{
    position:relative;flex:0 1 calc((100% - 20px) / 3);max-width:200px;
    display:flex;flex-direction:column;gap:8px;padding:6px 6px 10px;
    background:linear-gradient(180deg,var(--card-2),var(--card));
    border:1px solid var(--line-strong);border-radius:14px;
    color:#fff;text-decoration:none;overflow:hidden;
    transition:transform .25s ease,border-color .25s ease,box-shadow .25s ease;
  }
  .sponsor-card::after{
    content:"";position:absolute;left:50%;bottom:0;width:0;height:3px;
    background:var(--red);transform:translateX(-50%);transition:width .3s ease;
  }
  .sponsor-card:hover{
    transform:translateY(-3px);border-color:rgba(229,57,53,.55);
    box-shadow:0 16px 32px -18px rgba(229,57,53,.6);
  }
  .sponsor-card:hover::after{width:100%}
  /* Plat putih agar logo berwarna tetap jelas di tema gelap. */
  .sponsor-logo{
    display:flex;align-items:center;justify-content:center;aspect-ratio:3/2;
    background:#fff;border-radius:9px;padding:8px 10px;overflow:hidden;
  }
  .sponsor-logo img{width:100%;height:100%;object-fit:contain;display:block;transition:transform .35s ease}
  .sponsor-card:hover .sponsor-logo img{transform:scale(1.05)}
  .sponsor-card.no-logo .sponsor-logo{
    background:radial-gradient(circle at 30% 20%,rgba(229,57,53,.4),transparent 65%),var(--bg-soft);
    border:1px solid var(--line);
  }
  .sponsor-mono{font-family:'Archivo',sans-serif;font-weight:900;font-size:26px;letter-spacing:-.03em;color:#fff}
  .sponsor-name{
    font-family:'Archivo',sans-serif;font-weight:800;font-size:12px;line-height:1.2;
    letter-spacing:-.01em;text-align:center;padding:0 4px;overflow-wrap:anywhere;
  }
  .sponsor-go{
    position:absolute;top:10px;right:10px;width:22px;height:22px;border-radius:50%;
    display:grid;place-items:center;background:var(--red);color:#fff;font-size:12px;font-weight:700;
    opacity:0;transform:scale(.7);transition:opacity .25s ease,transform .25s ease;
  }
  .sponsor-card:hover .sponsor-go{opacity:1;transform:scale(1)}
  /* Official Partners: di bawah sponsor utama, kartu sedikit lebih kecil. */
  .sponsor-inner h2.partner-title{font-size:24px;margin:8px 0 0}
  .partner-row .sponsor-card{max-width:160px}
  .partner-row .sponsor-name{font-size:11px}
  .sponsor-cta{
    margin-top:24px;padding:26px 22px;background:var(--card);border:1px solid var(--line);
    border-radius:18px;
  }
  .sponsor-cta h3{font-family:'Archivo',sans-serif;font-weight:800;font-size:18px;margin-bottom:8px}
  .sponsor-cta p{font-size:13.5px;color:var(--text-soft);line-height:1.55;margin-bottom:18px}
  .sponsor-cta .btn-primary{justify-content:center}

  /* CONTACT INFO */
  .contact-grid{display:grid;grid-template-columns:1fr;gap:12px;margin-top:24px}
  .contact-item{
    background:var(--card);border:1px solid var(--line);border-radius:14px;
    padding:16px 18px;display:flex;align-items:center;gap:14px;
  }
  .contact-item .ic{
    width:40px;height:40px;flex-shrink:0;border-radius:10px;
    background:var(--red-soft);color:var(--red);
    display:flex;align-items:center;justify-content:center;
  }
  .contact-item .ic svg{width:18px;height:18px}
  .contact-item .lab{
    font-family:'Archivo',sans-serif;font-size:10.5px;letter-spacing:.16em;
    text-transform:uppercase;color:var(--text-mute);font-weight:600;margin-bottom:3px;
  }
  .contact-item .val{font-family:'Archivo',sans-serif;font-weight:700;font-size:14px;color:#fff}

  /* ===== CATEGORY DETAIL ===== */
  /* mobile: foto full bg (atas) + judul overlay, lalu statistik di bawah */
  .cat-detail{position:relative;color:#fff;--cat-color:var(--red)}
  .cat-hero-bg{
    position:absolute;top:0;left:0;right:0;height:56vh;z-index:0;
    background-image:var(--cat-photo);background-size:cover;background-position:center;background-repeat:no-repeat;
  }
  .cat-hero-bg::after{
    content:'';position:absolute;inset:0;
    background:linear-gradient(180deg, rgba(10,10,10,.45) 0%, rgba(10,10,10,.15) 35%, rgba(10,10,10,.85) 80%, var(--bg) 100%);
  }
  .cat-poster{display:none}
  .cat-poster img{width:100%;height:100%;object-fit:cover;display:block}
  .poster-badge{
    position:absolute;left:16px;bottom:16px;display:flex;flex-direction:column;align-items:center;
    padding:10px 14px;border-radius:14px;background:rgba(10,10,10,.6);border:1px solid rgba(255,255,255,.16);
    -webkit-backdrop-filter:blur(10px);backdrop-filter:blur(10px);font-family:'Archivo',sans-serif;line-height:1;
  }
  .poster-badge .pb-day{font-weight:900;font-size:30px}
  .poster-badge .pb-mon{font-weight:700;font-size:10px;letter-spacing:.16em;text-transform:uppercase;color:var(--text-soft);margin-top:5px}
  .cat-hero-inner{
    position:relative;z-index:2;min-height:56vh;
    display:flex;flex-direction:column;justify-content:flex-end;align-items:flex-start;
    padding:0 16px 22px;
  }
  .cat-stats-wrap{position:relative;z-index:2;max-width:1320px;margin:0 auto;padding:4px 16px 0;min-width:0}
  .detail-section{padding:28px 0 64px;background:var(--bg)}
  .cat-hero-inner .back{
    display:inline-flex;align-items:center;gap:8px;margin-bottom:18px;padding:8px 14px 8px 10px;border-radius:999px;
    background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.14);
    font-family:'Archivo',sans-serif;font-weight:700;font-size:11px;letter-spacing:.08em;
    text-transform:uppercase;color:rgba(255,255,255,.85);transition:background .2s,color .2s;
  }
  .cat-hero-inner .back:hover{color:#fff;background:rgba(255,255,255,.16)}
  .cat-hero-inner .ch-tag{
    display:inline-flex;align-items:center;gap:8px;padding:7px 13px;border-radius:999px;margin-bottom:14px;
    background:color-mix(in srgb, var(--cat-color) 18%, transparent);border:1px solid color-mix(in srgb, var(--cat-color) 55%, transparent);
    font-family:'Archivo',sans-serif;font-weight:800;font-size:11px;letter-spacing:.06em;text-transform:uppercase;
  }
  .cat-hero-inner .ch-tag .dot{width:8px;height:8px;border-radius:50%;box-shadow:0 0 0 4px color-mix(in srgb, var(--cat-color) 30%, transparent)}
  .cat-hero-inner h1{
    font-family:'Archivo',sans-serif;font-weight:900;font-size:clamp(64px,18vw,140px);line-height:.85;letter-spacing:-.035em;text-transform:uppercase;
    background:linear-gradient(180deg,#fff 30%, color-mix(in srgb, var(--cat-color) 55%, #fff) 100%);
    -webkit-background-clip:text;background-clip:text;color:transparent;
  }
  .cat-hero-inner .ch-name{font-family:'Archivo',sans-serif;font-weight:700;font-size:clamp(15px,3vw,22px);color:#fff;text-transform:uppercase;letter-spacing:.04em;margin-top:10px;opacity:.92}

  .detail-wrap{max-width:1320px;margin:0 auto;padding:0 16px}

  /* metrics */
  .cat-metrics{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
  .cat-metric{
    position:relative;display:flex;flex-direction:column;gap:12px;padding:16px;border-radius:18px;
    background:linear-gradient(160deg,#181818,#111);border:1px solid var(--line);overflow:hidden;
    transition:border-color .25s, transform .25s;
  }
  .cat-metric:hover{border-color:color-mix(in srgb, var(--cat-color) 45%, transparent);transform:translateY(-2px)}
  .cat-metric .ic{
    width:36px;height:36px;border-radius:11px;display:grid;place-items:center;
    background:color-mix(in srgb, var(--cat-color) 16%, transparent);color:var(--cat-color);
  }
  .cat-metric .ic svg{width:18px;height:18px}
  .cat-metric .lab{overflow-wrap:anywhere;font-family:'Archivo',sans-serif;font-size:10px;letter-spacing:.16em;text-transform:uppercase;color:var(--text-mute);font-weight:700;margin-bottom:5px}
  .cat-metric .val{font-family:'Archivo',sans-serif;font-weight:800;font-size:21px;color:#fff;line-height:1.1}
  .cat-metric .sub{font-size:11.5px;color:var(--text-mute);margin-top:4px}

  /* price + award */
  .cat-cards{display:grid;grid-template-columns:minmax(0,1fr);gap:10px;margin-top:10px}
  .price-card{
    position:relative;overflow:hidden;border-radius:20px;padding:22px 20px;
    background:radial-gradient(120% 140% at 100% 0%, rgba(255,255,255,.18) 0%, transparent 45%), linear-gradient(135deg,var(--red) 0%, #8E1B1B 100%);
    display:flex;flex-direction:column;gap:16px;
  }
  .price-card::after{
    content:'';position:absolute;right:-40px;bottom:-60px;width:200px;height:200px;border-radius:50%;
    border:28px solid rgba(255,255,255,.07);pointer-events:none;
  }
  .price-card .lab{font-family:'Archivo',sans-serif;font-size:10px;letter-spacing:.18em;text-transform:uppercase;color:rgba(255,255,255,.75);font-weight:700}
  .price-card .val{font-family:'Archivo',sans-serif;font-weight:900;font-size:32px;line-height:1;margin-top:8px;letter-spacing:-.01em}
  .price-card .strike{display:inline-block;font-size:14px;color:rgba(255,255,255,.6);text-decoration:line-through;margin-left:8px;font-weight:700;vertical-align:middle}
  .price-card .sub{display:inline-flex;align-items:center;gap:6px;margin-top:10px;padding:5px 10px;border-radius:999px;background:rgba(0,0,0,.22);font-size:11.5px;font-weight:600}
  .price-card .btn-reg{
    position:relative;z-index:1;display:inline-flex;align-items:center;justify-content:center;gap:10px;align-self:stretch;
    padding:14px 20px;border-radius:999px;background:#fff;color:#101010;
    font-family:'Archivo',sans-serif;font-weight:800;font-size:12px;letter-spacing:.1em;text-transform:uppercase;
    transition:transform .15s, box-shadow .2s;
  }
  .price-card .btn-reg:hover{transform:translateY(-2px);box-shadow:0 10px 24px rgba(0,0,0,.3)}
  .award-card{border-radius:20px;padding:20px;background:linear-gradient(160deg,#181818,#111);border:1px solid var(--line)}
  .award-card .head{display:flex;align-items:center;gap:10px;margin-bottom:14px}
  .award-card .head .ic{width:36px;height:36px;border-radius:11px;display:grid;place-items:center;background:rgba(245,190,60,.14);color:#F5BE3C}
  .award-card .head .ic svg{width:18px;height:18px}
  .award-card .lab{font-family:'Archivo',sans-serif;font-size:10px;letter-spacing:.16em;text-transform:uppercase;color:var(--text-mute);font-weight:700}
  .award-list{list-style:none;display:flex;flex-direction:column;gap:8px}
  .award-list li{display:flex;gap:10px;align-items:flex-start;font-size:14px;font-weight:600;color:#fff;line-height:1.4}
  .award-list li::before{content:'';flex-shrink:0;width:6px;height:6px;border-radius:50%;background:#F5BE3C;margin-top:7px}

  /* tabs — white panel, segmented pills */
  .tabs{
    background:#fff;color:#101010;border-radius:24px;
    padding:14px 14px 22px;box-shadow:0 24px 60px rgba(0,0,0,.4);
  }
  /* HP: semua tab terlihat sekaligus (grid 2×2), tidak tersembunyi di scroll samping */
  .tab-btns{
    display:grid;grid-template-columns:1fr 1fr;gap:4px;padding:5px;margin-bottom:20px;border-radius:16px;background:#F2F2F2;
  }
  .tab-btn{
    display:inline-flex;align-items:center;justify-content:center;gap:8px;
    padding:12px 10px;border-radius:12px;white-space:nowrap;
    font-family:'Archivo',sans-serif;font-weight:700;font-size:12px;letter-spacing:.05em;text-transform:uppercase;color:#7A7A7A;
    background:none;border:none;cursor:pointer;transition:color .2s, background .2s, box-shadow .2s;
  }
  .tab-btn svg{width:15px;height:15px;flex-shrink:0}
  .tab-btn:hover{color:#101010}
  .tab-btn.active{background:#101010;color:#fff;box-shadow:0 6px 16px rgba(0,0,0,.18)}
  .tab-btn.active svg{color:var(--red)}
  .tab-panel{display:none}
  .tab-panel.active{display:block}
  .tab-img{width:100%;max-height:280px;object-fit:cover;border-radius:16px;border:1px solid #E6E6E6;display:block}
  .tab-note{display:flex;align-items:center;gap:8px;font-size:13px;color:#8A8A8A;margin-top:14px}
  .tab-note::before{content:'';width:6px;height:6px;border-radius:50%;background:#D0D0D0;flex-shrink:0}

  /* rundown — timeline */
  .rundown{position:relative;display:flex;flex-direction:column;gap:10px;padding-left:22px}
  .rundown::before{content:'';position:absolute;left:5px;top:10px;bottom:10px;width:2px;border-radius:2px;background:linear-gradient(180deg,var(--red),#EDEDED)}
  .rundown-row{position:relative;display:flex;flex-direction:column;gap:6px;padding:14px 16px;border-radius:16px;background:#F7F7F7;border:1px solid #EFEFEF;transition:border-color .2s, background .2s}
  .rundown-row:hover{background:#fff;border-color:#E2E2E2}
  .rundown-row::before{content:'';position:absolute;left:-22px;top:19px;width:12px;height:12px;border-radius:50%;background:#fff;border:3px solid var(--red)}
  .rundown-row .t{display:flex;align-items:baseline;gap:10px;flex-wrap:wrap}
  .rundown-row .t .d{order:2;font-family:'Archivo',sans-serif;font-size:10.5px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:#9A9A9A}
  .rundown-row .t .hh{font-family:'Archivo',sans-serif;font-weight:900;font-size:18px;color:var(--red);letter-spacing:-.01em}
  .rundown-row .a{display:flex;flex-direction:column;gap:4px}
  .rundown-row .a .act{font-size:14.5px;color:#101010;font-weight:600}
  .rundown-row .a .loc{display:inline-flex;align-items:center;gap:5px;font-size:12.5px;color:#8A8A8A;font-weight:600}
  .rundown-row .a .loc svg{width:13px;height:13px;flex-shrink:0}

  /* mandatory gear */
  .gear-list{display:grid;grid-template-columns:1fr;gap:10px;counter-reset:gear}
  .gear-item{
    counter-increment:gear;position:relative;display:flex;gap:14px;align-items:center;padding:14px 16px;
    background:#F7F7F7;border:1px solid #EFEFEF;border-radius:16px;transition:border-color .2s, background .2s, transform .2s;
  }
  .gear-item:hover{background:#fff;border-color:#E2E2E2;transform:translateX(3px)}
  .gear-item .chk{width:32px;height:32px;border-radius:10px;display:grid;place-items:center;background:var(--red-soft);color:var(--red);flex:none}
  .gear-item .chk svg{width:16px;height:16px}
  .gear-item span{font-size:14px;color:#101010;font-weight:600;flex:1}
  .gear-item::after{content:counter(gear, decimal-leading-zero);font-family:'Archivo',sans-serif;font-weight:800;font-size:12px;color:#C4C4C4}
  .gear-item.opt .chk{background:#EEF2F7;color:#64748B}
  .gear-group-h{display:flex;align-items:baseline;gap:10px;flex-wrap:wrap;margin:0 0 12px}
  .gear-group-h b{font-family:'Archivo',sans-serif;font-weight:800;font-size:13px;letter-spacing:.06em;text-transform:uppercase;color:var(--red)}
  .gear-group-h span{font-size:12.5px;color:#8A8A8A}
  .gear-group-h.opt{margin-top:26px}
  .gear-group-h.opt b{color:#64748B}

  /* gpx */
  .gpx-box{
    display:flex;flex-direction:column;align-items:flex-start;gap:18px;
    background:linear-gradient(135deg,#F7F7F7,#EFEFEF);border:1px solid #E8E8E8;border-radius:20px;padding:24px 22px;
  }
  .gpx-file{display:flex;align-items:center;gap:14px}
  .gpx-file .ic{width:52px;height:60px;border-radius:12px;display:grid;place-items:center;background:#101010;color:#fff;font-family:'Archivo',sans-serif;font-weight:900;font-size:12px;letter-spacing:.06em;position:relative}
  .gpx-file .ic::after{content:'';position:absolute;top:0;right:0;width:14px;height:14px;background:linear-gradient(225deg,#EFEFEF 50%,#3A3A3A 50%);border-top-right-radius:12px}
  .gpx-file .nm{font-family:'Archivo',sans-serif;font-weight:800;font-size:16px;color:#101010}
  .gpx-box .gpx-file .ds{font-size:12.5px;color:#8A8A8A;margin-top:3px}
  .gpx-box p{font-size:14px;color:#555;line-height:1.6;max-width:520px}
  .gpx-box p strong{color:#101010}

  /* bottom CTA */
  .cat-cta{
    margin-top:28px;display:flex;flex-direction:column;align-items:flex-start;gap:16px;padding:24px 22px;border-radius:24px;
    background:radial-gradient(90% 160% at 0% 0%, color-mix(in srgb, var(--red) 22%, transparent), transparent 60%), #141414;border:1px solid var(--line);
  }
  .cat-cta .k{font-family:'Archivo',sans-serif;font-size:10.5px;letter-spacing:.2em;text-transform:uppercase;color:var(--red);font-weight:800}
  .cat-cta h3{font-family:'Archivo',sans-serif;font-weight:900;font-size:clamp(24px,4vw,34px);line-height:1.05;text-transform:uppercase;margin-top:6px}

  /* SUPPORTED BY */
  .support-section{padding:56px 0;background:var(--bg)}
  .support-grid{display:flex;flex-wrap:wrap;justify-content:center;gap:28px;margin-top:8px}
  .support-item{display:flex;flex-direction:column;align-items:center;text-align:center;gap:16px;max-width:300px}
  .support-logo{
    height:130px;display:flex;align-items:center;justify-content:center;transition:transform .3s ease;
  }
  .support-item:hover .support-logo{transform:translateY(-5px)}
  .support-logo img{max-height:100%;width:auto;object-fit:contain;filter:drop-shadow(0 6px 18px rgba(0,0,0,.45))}
  .support-logo.s-pam img{max-height:80%}
  .support-logo.s-bntbs img{max-height:66%;max-width:100%}
  .support-name{
    font-family:'Archivo',sans-serif;font-weight:700;font-size:13px;line-height:1.45;
    color:var(--text-soft);text-transform:uppercase;letter-spacing:.04em;
  }

  /* SCENIC COURSE GALLERY */
  .course-section{padding:56px 0;background:var(--bg)}
  .course-grid{display:flex;flex-wrap:wrap;justify-content:center;gap:10px;margin-top:8px}
  .course-tile{
    position:relative;display:block;width:calc((100% - 10px) / 2);aspect-ratio:1/1;overflow:hidden;background:#161616;
    border:none;padding:0;margin:0;cursor:pointer;border-radius:14px;
  }
  .course-tile img{width:100%;height:100%;object-fit:cover;transition:transform .6s cubic-bezier(.22,1,.36,1)}
  .course-tile::after{
    content:'';position:absolute;inset:0;z-index:1;
    background:linear-gradient(180deg, rgba(0,0,0,.05) 0%, rgba(0,0,0,.2) 55%, rgba(0,0,0,.6) 100%);
    transition:background .3s ease;
  }
  .course-tile:hover img{transform:scale(1.08)}
  .course-tile:hover::after{background:linear-gradient(180deg, rgba(0,0,0,0), rgba(0,0,0,.34))}
  .course-tile .label{
    position:absolute;left:0;right:0;bottom:0;z-index:2;text-align:left;padding:11px 12px;
    font-family:'Archivo',sans-serif;font-weight:800;font-size:13px;
    letter-spacing:.03em;text-transform:uppercase;color:#fff;text-shadow:0 2px 14px rgba(0,0,0,.75);
  }
  .course-tile .zoom{position:absolute;top:9px;right:9px;z-index:2;width:30px;height:30px;border-radius:50%;
    display:flex;align-items:center;justify-content:center;background:rgba(10,10,12,.45);border:1px solid rgba(255,255,255,.28);backdrop-filter:blur(6px);
    color:#fff;opacity:0;transform:scale(.85);transition:opacity .2s, transform .2s}
  .course-tile .zoom svg{width:15px;height:15px}
  .course-tile:hover .zoom{opacity:1;transform:scale(1)}

  /* lightbox slide */
  .sc-lb{position:fixed;inset:0;z-index:200;display:none;align-items:center;justify-content:center;background:rgba(6,8,14,.95);backdrop-filter:blur(10px);padding:20px}
  .sc-lb.open{display:flex}
  .sc-lb img{max-width:94vw;max-height:80vh;border-radius:12px;box-shadow:0 30px 80px rgba(0,0,0,.6);user-select:none}
  .sc-lb-cap{position:absolute;left:0;right:0;bottom:26px;text-align:center;color:#fff;font-family:'Archivo',sans-serif;font-weight:700;font-size:14px;letter-spacing:.04em;text-transform:uppercase;text-shadow:0 2px 10px rgba(0,0,0,.6)}
  .sc-lb-count{position:absolute;left:0;right:0;top:22px;text-align:center;color:rgba(255,255,255,.7);font-family:'Archivo',sans-serif;font-weight:700;font-size:12px;letter-spacing:.12em}
  .sc-lb-btn{position:absolute;top:50%;transform:translateY(-50%);width:48px;height:48px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.25);color:#fff;cursor:pointer;font-size:26px;line-height:1;transition:background .2s}
  .sc-lb-btn:hover{background:rgba(255,255,255,.22)}
  .sc-lb-prev{left:14px}
  .sc-lb-next{right:14px}
  .sc-lb-close{position:absolute;top:16px;right:16px;width:42px;height:42px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.25);color:#fff;cursor:pointer;font-size:24px;line-height:1;transition:background .2s}
  .sc-lb-close:hover{background:rgba(255,255,255,.22)}
  .sc-lb-dots{position:absolute;left:0;right:0;bottom:60px;display:flex;justify-content:center;gap:7px;flex-wrap:wrap;padding:0 16px}
  .sc-lb-dots i{width:7px;height:7px;border-radius:50%;background:rgba(255,255,255,.35);transition:background .2s, transform .2s;cursor:pointer}
  .sc-lb-dots i.on{background:var(--red);transform:scale(1.3)}

  /* FOOTER */
  footer{background:#050505;border-top:1px solid var(--line);padding:36px 16px 24px}
  .foot-grid{
    max-width:1320px;margin:0 auto;display:flex;flex-direction:column;gap:24px;
    padding-bottom:24px;border-bottom:1px solid var(--line);
  }
  .foot-brand{display:flex;align-items:center;gap:14px;flex-wrap:wrap}
  .foot-brand > img{height:42px;border-radius:6px}
  .foot-brand-text{font-family:'Archivo',sans-serif;font-weight:900;font-size:18px;line-height:1;text-transform:uppercase}
  .foot-brand-text .accent{color:var(--red)}
  .foot-brand-sub{font-size:11px;color:var(--text-mute);letter-spacing:.16em;text-transform:uppercase;margin-top:4px;font-family:'Archivo',sans-serif;font-weight:600}
  .foot-by{display:flex;align-items:center;gap:8px;padding:8px 12px;border-left:1px solid var(--line)}
  .foot-by .lab{font-family:'Archivo',sans-serif;font-size:9px;letter-spacing:.2em;text-transform:uppercase;color:var(--text-mute);font-weight:600}
  .foot-by img{height:26px;opacity:.95}
  .foot-nav{display:flex;flex-wrap:wrap;gap:18px}
  .foot-nav a{
    font-family:'Archivo',sans-serif;font-size:12px;letter-spacing:.06em;
    text-transform:uppercase;color:var(--text-soft);font-weight:600;transition:color .2s;
  }
  .foot-nav a:hover{color:var(--red)}
  .foot-bottom{
    max-width:1320px;margin:0 auto;padding-top:18px;
    display:flex;justify-content:space-between;flex-wrap:wrap;gap:10px;
    font-family:'Archivo',sans-serif;font-size:11px;letter-spacing:.14em;
    text-transform:uppercase;color:var(--text-mute);font-weight:500;
  }

  /* ===== DESKTOP (≥820px) ===== */
  /* ===== HERO — penyesuaian mobile ===== */
  @media (max-width:819px){
    .hero{min-height:88vh}
    /* hindari "lompat" akibat bar browser di mobile */
    @supports (height:100svh){ .hero{min-height:88svh} }
    /* geser framing foto sedikit ke atas agar subjek tetap terlihat saat ter-crop */
    .hero-video{object-position:50% 30%}
    /* logo partner lebih kecil & rapi di pojok, tidak menabrak nav */
    .hero-logos{top:62px;right:12px;gap:8px}
    .hero-logos img{height:34px}
    /* judul & chip menyesuaikan layar sempit */
    .hero-title{font-size:clamp(38px,12vw,64px)}
    .hero-meta{gap:8px;margin-top:18px}
    .hero-meta .hm{font-size:11px;padding:8px 12px}
    .hero-cta{margin-top:22px}
    /* tombol memenuhi lebar agar mudah ditekan */
    .hero-cta .btn-primary,.hero-cta .btn-ghost{flex:1 1 auto;justify-content:center}
  }

  @media (min-width:820px){
    .wrap{padding:0 32px}
    .nav-inner{padding:18px 32px}
    .nav-logo img{height:42px}
    .nav-burger{display:none}
    .nav-links{
      display:flex;align-items:center;gap:clamp(14px,1.9vw,28px);
    }
    .nav-item{position:relative;display:inline-flex;align-items:center}
    .nav-link{
      color:var(--text-soft);transition:color .15s;position:relative;padding:8px 0;
      font-family:'Archivo',sans-serif;font-size:13px;letter-spacing:.04em;
      text-transform:uppercase;font-weight:700;background:none;cursor:pointer;
      display:inline-flex;align-items:center;gap:6px;white-space:nowrap;
    }
    .nav-link:hover{color:#fff}
    .nav-link.active{color:#fff}
    .nav-link.active::after{content:'';position:absolute;left:0;right:0;bottom:-2px;height:2px;background:var(--red)}
    .nav-link .caret{font-size:8px;transition:transform .2s}
    .nav-item:hover .nav-link .caret{transform:rotate(180deg)}
    .nav-dd{
      position:absolute;top:100%;left:0;min-width:248px;
      background:#141414;border:1px solid var(--line);border-radius:14px;
      padding:8px;display:flex;flex-direction:column;gap:2px;
      opacity:0;visibility:hidden;transform:translateY(8px);
      transition:opacity .18s ease, transform .18s ease, visibility .18s;
      box-shadow:0 22px 60px rgba(0,0,0,.55);z-index:90;
    }
    .nav-dd::before{content:'';position:absolute;top:-12px;left:0;right:0;height:12px}
    .nav-item:hover .nav-dd{opacity:1;visibility:visible;transform:translateY(0)}
    .nav-dd a{
      padding:10px 12px;border-radius:9px;
      font-family:'Archivo',sans-serif;font-size:11.5px;letter-spacing:.05em;
      text-transform:uppercase;font-weight:600;color:var(--text-soft);white-space:nowrap;
    }
    .nav-dd a:hover{background:rgba(255,255,255,.07);color:#fff}
    .nav-dd .dd-sep{padding:10px 12px 4px;border-top:1px solid var(--line);margin-top:4px;
      font-family:'Archivo',sans-serif;font-size:9.5px;letter-spacing:.16em;text-transform:uppercase;font-weight:700;color:var(--red)}
    .nav-dd .dd-doc{display:flex;align-items:center;gap:6px}
    .nav-dd .dd-doc a:first-child{flex:1}
    .nav-dd .dd-doc .dd-en{flex:none;padding:5px 9px;border:1px solid rgba(255,255,255,.22);border-radius:999px;font-size:10px;font-weight:700;color:#fff}
    .nav-dd .dd-doc .dd-en:hover{background:var(--red);border-color:var(--red)}
    .nav-cta{padding:12px 22px;font-size:12px}
    .nav-cta .arr{width:22px;height:22px;font-size:12px}

    .hero-inner{padding:0 32px 80px}
    .hero-logos{top:96px;right:32px;gap:18px}
    .hero-logos img{height:66px}

    /* Overview */
    .overview{padding:120px 0 100px}
    .ov-grid{display:grid;grid-template-columns:1fr 1.1fr;gap:60px;align-items:center}
    .ov-head h2{font-size:clamp(48px,6vw,72px);margin-bottom:28px}
    .ov-head p{font-size:16px;margin-bottom:18px}
    .ov-photos{height:540px;gap:14px}
    .info-strip{flex-direction:row;align-items:stretch;justify-content:space-between;padding:26px 32px;gap:32px;margin-top:48px}
    .info-block,.countdown-block{flex:1}
    .countdown-block{flex:1.4}
    .cd-grid{margin-top:6px}
    .cd-num{font-size:38px}

    /* Sections */
    section.block{padding:120px 0}
    .block-head{margin-bottom:48px}
    .block-head h2{font-size:clamp(40px,5vw,60px);margin-bottom:18px}
    .block-head p{font-size:16px}

    /* Category cards — 2 full-width cols */
    .race-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:28px}
    .cat-card{min-height:520px}
    .cat-dist{font-size:62px}

    /* Rules — 2 cols */
    .rules-list{display:grid;grid-template-columns:1fr 1fr;gap:14px}

    /* Contact */
    .contact-grid{grid-template-columns:repeat(3,1fr);gap:16px}

    /* Category detail — desktop: poster kiri + (judul & statistik) kanan */
    .cat-detail{
      display:grid;grid-template-columns:380px 1fr;column-gap:48px;row-gap:26px;
      align-items:start;max-width:1320px;margin:0 auto;padding:112px 32px 8px;
    }
    .cat-detail::before{
      content:'';position:absolute;left:0;top:40px;width:520px;height:520px;border-radius:50%;pointer-events:none;
      background:radial-gradient(circle, color-mix(in srgb, var(--cat-color) 22%, transparent), transparent 65%);filter:blur(20px);
    }
    .cat-hero-bg{display:none}
    .cat-poster{
      display:block;position:relative;grid-column:1;grid-row:1 / span 2;align-self:start;
      width:380px;aspect-ratio:4/5;border-radius:24px;overflow:hidden;
      background:#111;border:1px solid var(--line-strong);box-shadow:0 30px 70px rgba(0,0,0,.5);
    }
    .cat-hero-inner{
      grid-column:2;grid-row:1;min-height:0;
      justify-content:flex-start;align-items:flex-start;padding:0;
    }
    .cat-stats-wrap{grid-column:2;grid-row:2;max-width:none;margin:0;padding:0}
    .cat-hero-inner h1{font-size:clamp(84px,9vw,140px)}
    .detail-wrap{padding:0 32px}
    .cat-metrics{grid-template-columns:repeat(4,minmax(0,1fr));gap:12px}
    .cat-metric{padding:18px}
    .cat-metric .val{font-size:24px}
    .cat-cards{grid-template-columns:minmax(0,1.1fr) minmax(0,1fr);gap:12px;margin-top:12px}
    .price-card{padding:24px}
    .price-card .val{font-size:38px}
    .price-card .btn-reg{align-self:flex-start}
    .tabs{padding:16px 22px 28px}
    .tab-btns{display:inline-flex;border-radius:999px}
    .tab-btn{flex:0 0 auto;padding:11px 20px;border-radius:999px}
    .gear-list{grid-template-columns:1fr 1fr;gap:12px}
    .rundown-row{flex-direction:row;align-items:center;gap:20px;padding:16px 20px}
    .rundown-row .t{flex-direction:column;gap:2px;min-width:120px;flex-shrink:0}
    .rundown-row .t .d{order:0}
    .gpx-box{flex-direction:row;align-items:center;justify-content:space-between;padding:28px}
    .cat-cta{flex-direction:row;align-items:center;justify-content:space-between;padding:30px 34px;margin-top:36px}

    /* Supported by */
    .support-section{padding:96px 0}
    .support-grid{gap:40px}
    .support-item{max-width:270px}
    .support-logo{height:168px}

    /* Scenic course */
    .course-section{padding:110px 0}
    .course-grid{gap:14px}
    .course-tile{width:calc((100% - 3 * 14px) / 4)}
    .course-tile .label{font-size:16px;padding:14px 16px}

    /* Sponsor */
    .sponsor-section{padding:140px 0}
    .sponsor-inner h2{font-size:clamp(40px,5vw,58px)}
    .sponsor-inner h2.partner-title{font-size:clamp(28px,3vw,38px)}
    .sponsor-row{gap:16px;margin:32px 0 48px}
    .sponsor-slot{flex-basis:200px}
    .sponsor-card{flex-basis:200px;padding:8px 8px 14px;border-radius:16px;gap:12px}
    .sponsor-logo{border-radius:10px;padding:14px 16px}
    .sponsor-mono{font-size:34px}
    .sponsor-name{font-size:14px}
    .partner-row .sponsor-card{flex-basis:160px}
    .partner-row .sponsor-name{font-size:12.5px}
    .sponsor-cta{padding:32px 28px;max-width:540px;margin:24px auto 0}

    /* Footer */
    footer{padding:48px 32px 24px}
    .foot-grid{flex-direction:row;align-items:center;justify-content:space-between;gap:32px;padding-bottom:32px}

    body.gtr-sub{padding-top:78px}
  }

  /* Laptop kecil / tablet landscape: 8 menu tidak muat sebaris → pakai menu burger. */
  @media (min-width:820px) and (max-width:1099px){
    .nav-links{display:none}
    .nav-burger{display:flex}
    .nav-cta{margin-left:auto}
  }
  /* Desktop sedang: rapatkan menu agar 8 item + tombol Register tetap sebaris. */
  @media (min-width:1100px) and (max-width:1279px){
    .nav-links{gap:16px}
    .nav-link{font-size:12px;letter-spacing:.02em}
    .nav-cta{padding:11px 16px}
  }
  /* Mode Runger App: dibuka dari app (?app=1) atau PWA terpasang → sembunyikan chrome website */
  .app-bar{display:none}
  body.in-app nav.top,body.in-app .nav-drawer,body.in-app footer{display:none!important}
  body.in-app{padding-top:0!important}
  body.in-app .app-bar{display:flex}
  @media (display-mode:standalone){
    nav.top,.nav-drawer,footer{display:none!important}
    body{padding-top:0!important}
    .app-bar{display:flex}
  }
  .app-bar{position:sticky;top:0;z-index:90;align-items:center;gap:10px;padding:calc(10px + env(safe-area-inset-top)) 16px 10px;
    background:rgba(10,10,10,.92);backdrop-filter:blur(14px);color:#fff;font-weight:700;font-size:14px}
  .app-bar a{display:inline-flex;align-items:center;gap:6px;min-height:44px;padding:0 14px 0 10px;border-radius:999px;background:rgba(255,255,255,.12);color:#fff;text-decoration:none}
  .app-bar svg{width:18px;height:18px}
</style>
@endverbatim
@stack('styles')
</head>
<body class="@yield('bodyClass') {{ request()->boolean('app') ? 'in-app' : '' }}">
<div class="app-bar"><a href="{{ route('gtr.dashboard') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>Runger App</a></div>
@php
  $navActive = $active ?? 'home';
  $gtrNavCats = \App\Models\GtrCategory::where('is_active', true)->orderBy('sort_order')->get(['slug', 'name']);
  // Menu Race Guide hanya tampil setelah panitia mempublikasikan versi final.
  $gtrGuideOn = (bool) optional(\App\Models\GtrSetting::first())->raceGuidePublished();
  $gtrVillageOn = \App\Support\RaceVillage::url() !== null;
  $roadToGtrOn = \App\Models\RoadToGtrRegistration::isOpen();
  // Dokumen peserta (Waiver, PAR-Q, Surat Kuasa) yang sudah dipublikasikan dari admin.
  $gtrDocs = rescue(fn () => \App\Models\GtrDocument::published()->get(['slug', 'nav_label', 'has_en', 'pdf_en']), collect(), false);
@endphp

<!-- NAV -->
<nav class="top">
  <div class="nav-inner">
    <a class="nav-logo" href="{{ route('gtr') }}">
      <img src="{{ asset('assets/gtr/logo.webp') }}" alt="Gerung Trail Run" width="43" height="32">
      <span class="nav-divider"></span>
      <img class="nav-runger" src="{{ asset('assets/gtr/logo-white.webp') }}" alt="Runger · Runners Gerung" width="98" height="24">
    </a>
    <div class="nav-links">
      <a href="{{ route('gtr') }}" @class(['nav-link', 'active' => $navActive === 'home'])>Home</a>

      <div class="nav-item">
        <span @class(['nav-link', 'active' => $navActive === 'guide'])>Race Info <span class="caret">▾</span></span>
        <div class="nav-dd">
          @if($gtrGuideOn)<a href="{{ route('gtr.guide') }}">Race Guide</a>@endif
          @if($gtrVillageOn)<a href="{{ route('gtr.village') }}">Race Village · Peta 3D</a>@endif
          @if($roadToGtrOn)<a href="{{ route('gtr.road') }}">Road to GTR · Fun Trail &amp; Tanam Pohon</a>@endif
          <!-- <a href="{{ route('gtr') }}#overview">Race Venue</a>
          <a href="{{ route('gtr') }}#overview">Event Schedule</a> -->
          <a href="{{ route('gtr.rules') }}">Rules and Regulations</a>
          @if($gtrDocs->isNotEmpty())
            <span class="dd-sep">Dokumen Peserta</span>
            @foreach($gtrDocs as $d)
              <div class="dd-doc">
                <a href="{{ route('gtr.doc', [$d->slug, 'id']) }}">Download {{ $d->nav_label }}</a>
                @if($d->has_en && $d->pdf_en)<a class="dd-en" href="{{ route('gtr.doc', [$d->slug, 'en']) }}" title="{{ $d->nav_label }} (English)">EN</a>@endif
              </div>
            @endforeach
          @endif
          <a href="{{ asset('assets/gtr/logo.jpeg') }}" download>Download Logo</a>
        </div>
      </div>

      <div class="nav-item">
        <span class="nav-link">Categories <span class="caret">▾</span></span>
        <div class="nav-dd">
          @foreach($gtrNavCats as $c)
            <a href="{{ route('gtr.category', $c->slug) }}">{{ strtoupper($c->slug) }} — {{ $c->name }}</a>
          @endforeach
        </div>
      </div>

      <a href="{{ route('gtr.entry') }}" @class(['nav-link', 'active' => $navActive === 'entry'])>Entry List</a>
      <a href="{{ route('gtr.results') }}" @class(['nav-link', 'active' => $navActive === 'results'])>Results</a>
      <a href="{{ route('gtr.photos') }}" @class(['nav-link', 'active' => $navActive === 'photos'])>Photos</a>
      {{-- Menu Lacak disembunyikan sementara. --}}
      {{-- <a href="{{ route('gtr.track.search') }}" @class(['nav-link', 'active' => $navActive === 'track'])>Lacak</a> --}}
      <a href="{{ route('gtr') }}#contact" class="nav-link">Contact</a>
    </div>
    @auth('runner')
      <a class="nav-cta" href="{{ route('gtr.dashboard') }}">{{ auth('runner')->user()->first_name }} · Akun Saya</a>
    @else
      <a class="nav-cta" href="{{ route('gtr.login') }}">{{ \App\Models\GtrSetting::registrationClosed() ? 'Masuk' : 'Register Now' }} <span class="arr">→</span></a>
    @endauth
    <button class="nav-burger" id="nav-burger" aria-label="Open menu"><span></span></button>
  </div>
</nav>

<!-- MOBILE DRAWER -->
<div class="nav-drawer" id="nav-drawer" aria-hidden="true">
  <button class="nav-drawer-close" id="nav-close" aria-label="Close menu">×</button>
  <a href="{{ route('gtr') }}" @class(['active' => $navActive === 'home'])>Home</a>
  <details>
    <summary>Race Info</summary>
    <div class="dd-links">
      @if($gtrGuideOn)<a href="{{ route('gtr.guide') }}">Race Guide</a>@endif
      @if($gtrVillageOn)<a href="{{ route('gtr.village') }}">Race Village · Peta 3D</a>@endif
      @if($roadToGtrOn)<a href="{{ route('gtr.road') }}">Road to GTR · Fun Trail &amp; Tanam Pohon</a>@endif
      <a href="{{ route('gtr.rules') }}">Rules and Regulations</a>
      @foreach($gtrDocs as $d)
        <div class="dd-doc">
          <a href="{{ route('gtr.doc', [$d->slug, 'id']) }}">Download {{ $d->nav_label }}</a>
          @if($d->has_en && $d->pdf_en)<a class="dd-en" href="{{ route('gtr.doc', [$d->slug, 'en']) }}">EN</a>@endif
        </div>
      @endforeach
      <a href="{{ asset('assets/gtr/logo.jpeg') }}" download>Download Logo</a>
    </div>
  </details>
  <details>
    <summary>Categories</summary>
    <div class="dd-links">
      @foreach($gtrNavCats as $c)
        <a href="{{ route('gtr.category', $c->slug) }}">{{ strtoupper($c->slug) }} — {{ $c->name }}</a>
      @endforeach
    </div>
  </details>
  <a href="{{ route('gtr.entry') }}" @class(['active' => $navActive === 'entry'])>Entry List</a>
  <a href="{{ route('gtr.results') }}" @class(['active' => $navActive === 'results'])>Results</a>
  <a href="{{ route('gtr.photos') }}" @class(['active' => $navActive === 'photos'])>Photos</a>
  {{-- <a href="{{ route('gtr.track.search') }}" @class(['active' => $navActive === 'track'])>Lacak Pelari</a> --}}
  <a href="{{ route('gtr') }}#contact">Contact</a>
  @if(\App\Models\GtrSetting::registrationClosed())
  <a class="nav-cta" href="{{ auth('runner')->check() ? route('gtr.dashboard') : route('gtr.login') }}">{{ auth('runner')->check() ? 'Akun Saya' : 'Masuk' }} <span class="arr">→</span></a>
  @else
  <a class="nav-cta" href="{{ route('volunteer') }}">Register Now <span class="arr">→</span></a>
  @endif
</div>

@yield('content')

<!-- FOOTER -->
<footer>
  <div class="foot-grid">
    <div class="foot-brand">
      <img src="{{ asset('assets/gtr/logo.webp') }}" alt="Gerung Trail Run" loading="lazy">
      <div>
        <div class="foot-brand-text">Gerung Trail Run <span class="accent">2026.</span></div>
        <div class="foot-brand-sub">1st Edition · Keteri Hill</div>
      </div>
      <div class="foot-by">
        <span class="lab">Presented by</span>
        <img src="{{ asset('assets/gtr/logo-white.webp') }}" alt="Runger · Runners Gerung" loading="lazy">
      </div>
    </div>
    <div class="foot-nav">
      <a href="{{ route('home') }}">Runger Home</a>
      <a href="{{ route('gtr') }}#category">Category</a>
      @if($gtrGuideOn)<a href="{{ route('gtr.guide') }}">Race Guide</a>@endif
      @if($gtrVillageOn)<a href="{{ route('gtr.village') }}">Race Village</a>@endif
      <a href="{{ route('gtr.entry') }}">Entry List</a>
      <a href="{{ route('gtr.results') }}">Results</a>
      <a href="{{ route('gtr.photos') }}">Photos</a>
      {{-- <a href="{{ route('gtr.track.search') }}">Lacak</a> --}}
      <a href="{{ route('gtr.rules') }}">Rules</a>
      <a href="{{ route('gtr') }}#contact">Contact</a>
    </div>
  </div>
  <div class="foot-bottom">
    <div>© {{ date('Y') }} Runger · Gerung Trail Run</div>
    <div>Gerung, Lombok Barat · NTB · Indonesia</div>
  </div>
</footer>

<script>window.GTR_RACE_START_MS = {{ \App\Models\GtrCategory::raceStartAt()->getTimestampMs() }};</script>
@verbatim
<script>
  // Mobile drawer toggle
  const burger = document.getElementById('nav-burger');
  const drawer = document.getElementById('nav-drawer');
  const closeBtn = document.getElementById('nav-close');
  burger?.addEventListener('click', () => drawer.classList.add('open'));
  closeBtn?.addEventListener('click', () => drawer.classList.remove('open'));
  drawer?.querySelectorAll('a').forEach(a => a.addEventListener('click', () => drawer.classList.remove('open')));

  // Transparent header until scrolled
  const topNav = document.querySelector('nav.top');
  function onNavScroll(){ topNav?.classList.toggle('scrolled', window.scrollY > 40); }
  window.addEventListener('scroll', onNavScroll, {passive:true});
  onNavScroll();

  // Countdown ke jam start race (race_date + start_time kategori, lihat GtrCategory::raceStartAt)
  const cdD = document.getElementById('cd-d');
  if(cdD){
    const EVENT_UTC = window.GTR_RACE_START_MS;
    const target = new Date(EVENT_UTC);
    const pad = n => String(Math.max(0,n)).padStart(2,'0');
    const set = (id,v) => { const el = document.getElementById(id); if(el) el.textContent = v; };
    function tick(){
      const diff = target - new Date();
      if(diff <= 0){ ['cd-d','cd-h','cd-m','cd-s'].forEach(id => set(id,'00')); return; }
      set('cd-d', pad(Math.floor(diff/86400000)));
      set('cd-h', pad(Math.floor(diff/3600000) % 24));
      set('cd-m', pad(Math.floor(diff/60000) % 60));
      set('cd-s', pad(Math.floor(diff/1000) % 60));
    }
    tick(); setInterval(tick, 1000);
  }
</script>
@endverbatim
@stack('scripts')
</body>
</html>
