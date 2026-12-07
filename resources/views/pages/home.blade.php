<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Runger — Runners Gerung</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<style>
  :root{
    --runger-blue:#1B3FAE;
    --runger-blue-deep:#0F2680;
    --runger-blue-dark:#081447;
    --ink:#0A0F2C;
    --bone:#F4F1EA;
    --paper:#FAF8F3;
    --line:rgba(10,15,44,0.12);
    --volt:oklch(0.88 0.18 110);
    --volt-rgb:226 240 84;
  }
  *{box-sizing:border-box;margin:0;padding:0}
  html,body{background:var(--paper);color:var(--ink);font-family:'Inter',sans-serif;-webkit-font-smoothing:antialiased;overflow-x:hidden}
  a{color:inherit;text-decoration:none}
  img{display:block;max-width:100%}

  .display{font-family:'Bebas Neue',sans-serif;letter-spacing:.01em;line-height:.88}
  .mono{font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:.08em;text-transform:uppercase}

  /* ========= TOP BAR ========= */
  .ticker{
    background:var(--ink);color:var(--bone);
    overflow:hidden;white-space:nowrap;
    border-bottom:1px solid #000;
  }
  .ticker-track{display:inline-block;padding:10px 0;animation:tick 38s linear infinite;font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:.18em;text-transform:uppercase}
  .ticker-track span{margin:0 28px;opacity:.85}
  .ticker-track span.dot{color:var(--volt);opacity:1}
  @keyframes tick{from{transform:translateX(0)}to{transform:translateX(-50%)}}

  nav.top{
    position:sticky;top:0;z-index:50;
    background:var(--runger-blue);
    color:var(--bone);
    border-bottom:1px solid rgba(255,255,255,.12);
  }
  .nav-inner{
    max-width:1400px;margin:0 auto;padding:14px 32px;
    display:flex;align-items:center;gap:32px;
  }
  .nav-logo{height:34px}
  .nav-links{display:flex;gap:28px;font-size:13px;font-weight:500;letter-spacing:.02em;margin-left:24px}
  .nav-links a{opacity:.85;transition:opacity .2s;position:relative;padding:4px 0}
  .nav-links a:hover{opacity:1}
  .nav-links a:hover::after{content:'';position:absolute;left:0;right:0;bottom:-2px;height:2px;background:var(--volt)}
  .nav-cta{margin-left:auto;display:flex;align-items:center;gap:14px}
  .pill{
    display:inline-flex;align-items:center;gap:8px;
    padding:9px 16px;border-radius:999px;
    font-size:12px;font-weight:600;letter-spacing:.04em;text-transform:uppercase;
    transition:transform .15s ease, background .2s;
  }
  .pill.ghost{border:1px solid rgba(255,255,255,.35);color:var(--bone)}
  .pill.ghost:hover{background:rgba(255,255,255,.1)}
  .pill.solid{background:var(--volt);color:var(--ink)}
  .pill.solid:hover{transform:translateY(-1px)}
  .pill .dotpulse{width:8px;height:8px;border-radius:50%;background:#ff5b5b;box-shadow:0 0 0 0 rgba(255,91,91,.7);animation:pulse 1.6s infinite}
  @keyframes pulse{0%{box-shadow:0 0 0 0 rgba(255,91,91,.6)}70%{box-shadow:0 0 0 8px rgba(255,91,91,0)}100%{box-shadow:0 0 0 0 rgba(255,91,91,0)}}

  /* ========= HERO ========= */
  .hero{
    position:relative;
    background:var(--runger-blue);
    color:var(--bone);
    overflow:hidden;
    padding:64px 32px 0;
  }
  .hero::before{
    content:'';position:absolute;inset:0;
    background:
      radial-gradient(1200px 600px at 80% -10%, rgba(255,255,255,.18), transparent 60%),
      radial-gradient(900px 500px at 0% 110%, rgba(var(--volt-rgb),.18), transparent 60%);
    pointer-events:none;
  }
  .hero-inner{max-width:1400px;margin:0 auto;position:relative}
  .hero-meta{
    display:flex;justify-content:space-between;align-items:center;
    font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:.16em;text-transform:uppercase;
    opacity:.75;border-bottom:1px solid rgba(255,255,255,.18);padding-bottom:18px;margin-bottom:48px;
  }
  .hero-meta .dot{width:6px;height:6px;background:var(--volt);border-radius:50%;display:inline-block;margin-right:8px;vertical-align:middle}

  .hero-grid{display:grid;grid-template-columns:1.3fr .9fr;gap:48px;align-items:end;padding-bottom:56px}
  .hero h1{
    font-family:'Bebas Neue',sans-serif;
    font-size:clamp(48px, 8vw, 128px);
    line-height:.92;letter-spacing:-.005em;
  }
  .hero h1 em{font-style:normal;color:var(--volt)}
  .hero h1 .stroke{
    -webkit-text-stroke:2px var(--bone);
    color:transparent;
  }
  .hero-sub{margin-top:32px;max-width:520px;font-size:18px;line-height:1.55;opacity:.92;font-weight:300}
  .hero-sub strong{font-weight:600}

  .hero-card{
    background:rgba(255,255,255,.06);
    backdrop-filter:blur(8px);
    border:1px solid rgba(255,255,255,.18);
    padding:28px;border-radius:4px;
    align-self:end;
  }
  .hero-card .label{font-family:'JetBrains Mono',monospace;font-size:10px;letter-spacing:.18em;text-transform:uppercase;opacity:.7;margin-bottom:14px}
  .hero-card .countdown{display:flex;gap:18px;margin:14px 0 24px}
  .hero-card .cd{flex:1}
  .hero-card .cd-num{font-family:'Bebas Neue',sans-serif;font-size:54px;line-height:1;color:var(--volt)}
  .hero-card .cd-lab{font-family:'JetBrains Mono',monospace;font-size:10px;letter-spacing:.16em;text-transform:uppercase;opacity:.7;margin-top:4px}
  .hero-card .row{display:flex;justify-content:space-between;font-size:13px;padding:10px 0;border-top:1px solid rgba(255,255,255,.12)}
  .hero-card .row:first-of-type{border-top:none;padding-top:0}
  .hero-card .row span:first-child{opacity:.6}
  .hero-card .row span:last-child{font-weight:500}

  .hero-bottom{
    display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:0;
    border-top:1px solid rgba(255,255,255,.18);
  }
  .hero-bottom .stat{padding:24px 24px 28px;border-right:1px solid rgba(255,255,255,.18)}
  .hero-bottom .stat:last-child{border-right:none}
  .hero-bottom .stat-num{font-family:'Bebas Neue',sans-serif;font-size:56px;line-height:.9}
  .hero-bottom .stat-num small{font-size:24px;color:var(--volt)}
  .hero-bottom .stat-lab{font-family:'JetBrains Mono',monospace;font-size:10px;letter-spacing:.16em;text-transform:uppercase;opacity:.7;margin-top:8px}

  /* ========= SECTION SCAFFOLD ========= */
  section{padding:96px 32px}
  .wrap{max-width:1400px;margin:0 auto}
  .eyebrow{font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:.2em;text-transform:uppercase;color:var(--runger-blue);margin-bottom:20px;display:flex;align-items:center;gap:10px}
  .eyebrow::before{content:'';width:24px;height:1px;background:var(--runger-blue)}
  .section-title{font-family:'Bebas Neue',sans-serif;font-size:clamp(56px,8vw,120px);line-height:.9;letter-spacing:-.003em;max-width:1100px}
  .section-title em{font-style:normal;color:var(--runger-blue)}

  /* ========= NIGHT RUN FEATURE ========= */
  .nightrun{background:var(--ink);color:var(--bone);position:relative;overflow:hidden}
  .nightrun::before{
    content:'';position:absolute;inset:0;
    background-image:
      linear-gradient(transparent 96%, rgba(255,255,255,.05) 96%),
      linear-gradient(90deg, transparent 96%, rgba(255,255,255,.05) 96%);
    background-size:48px 48px;
    pointer-events:none;
  }
  .nightrun .wrap{position:relative}
  .nightrun .eyebrow{color:var(--volt)}
  .nightrun .eyebrow::before{background:var(--volt)}
  .nightrun-grid{display:grid;grid-template-columns:1fr 1fr;gap:64px;margin-top:56px;align-items:start}
  .nightrun-info dl{display:grid;grid-template-columns:140px 1fr;gap:0;border-top:1px solid rgba(255,255,255,.15)}
  .nightrun-info dt,
  .nightrun-info dd{padding:22px 0;border-bottom:1px solid rgba(255,255,255,.15);font-size:15px}
  .nightrun-info dt{font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:.14em;text-transform:uppercase;opacity:.6;padding-top:24px}
  .nightrun-info dd{font-weight:500}
  .nightrun-info dd strong{color:var(--volt);font-weight:600}
  .nightrun-route{
    background:rgba(255,255,255,.04);
    border:1px solid rgba(255,255,255,.12);
    padding:32px;border-radius:4px;
    position:relative;
  }
  .route-map{
    aspect-ratio:4/3;
    background:#0a0a0a;
    border:1px solid rgba(255,255,255,.1);
    border-radius:2px;
    position:relative;overflow:hidden;
  }
  #route-map-leaflet{position:absolute;inset:0;width:100%;height:100%;z-index:1}

  /* Leaflet dark theme overrides */
  .leaflet-container{background:#0a0a0a !important;font-family:'JetBrains Mono',monospace !important;outline:none}
  .leaflet-control-attribution{background:rgba(0,0,0,.6) !important;color:rgba(255,255,255,.5) !important;font-size:9px !important;letter-spacing:0 !important;text-transform:none !important;padding:2px 6px !important}
  .leaflet-control-attribution a{color:rgba(226,240,84,.7) !important}
  .leaflet-control-zoom a{background:rgba(0,0,0,.75) !important;color:#F4F1EA !important;border:1px solid rgba(255,255,255,.2) !important;backdrop-filter:blur(4px)}
  .leaflet-control-zoom a:hover{background:var(--volt) !important;color:var(--ink) !important}
  .leaflet-popup-content-wrapper{background:var(--ink) !important;color:var(--bone) !important;border-radius:2px !important;border:1px solid rgba(255,255,255,.2)}
  .leaflet-popup-tip{background:var(--ink) !important}
  .leaflet-popup-content{font-family:'JetBrains Mono',monospace !important;font-size:11px !important;letter-spacing:.06em !important;margin:10px 14px !important}
  .leaflet-popup-content b{color:var(--volt)}

  /* Map layer switcher */
  .map-layer-switch{display:flex;gap:0;margin:14px 0 0;border:1px solid rgba(255,255,255,.2)}
  .map-layer-btn{
    flex:1;background:transparent;border:none;border-right:1px solid rgba(255,255,255,.2);
    color:#fff;font-family:'JetBrains Mono',monospace;font-size:10px;letter-spacing:.14em;
    font-weight:600;text-transform:uppercase;padding:11px 8px;cursor:pointer;
    transition:background .15s,color .15s;
  }
  .map-layer-btn:last-child{border-right:none}
  .map-layer-btn.active{background:var(--volt);color:var(--ink)}
  .map-layer-btn:hover:not(.active){background:rgba(255,255,255,.05)}

  /* Custom Leaflet markers */
  .runger-pin{width:14px;height:14px;border-radius:50%;background:var(--volt);box-shadow:0 0 0 4px rgba(226,240,84,.25),0 0 0 12px rgba(226,240,84,.1)}
  .runger-pin.start{background:#fff;box-shadow:0 0 0 4px rgba(255,255,255,.3),0 0 0 12px rgba(255,255,255,.1)}
  .route-grid{
    position:absolute;inset:0;
    background-image:
      linear-gradient(rgba(255,255,255,.06) 1px, transparent 1px),
      linear-gradient(90deg, rgba(255,255,255,.06) 1px, transparent 1px);
    background-size:32px 32px;
  }
  .route-pin{
    position:absolute;width:14px;height:14px;border-radius:50%;
    background:var(--volt);box-shadow:0 0 0 4px rgba(var(--volt-rgb),.25), 0 0 0 12px rgba(var(--volt-rgb),.1);
  }
  .route-pin.start{top:62%;left:18%}
  .route-pin.end{top:62%;left:18%}
  .route-pin.turn1{top:32%;left:48%}
  .route-pin.turn2{top:24%;left:78%}
  .route-svg{position:absolute;inset:0;width:100%;height:100%}
  /* Route tabs */
  .route-tabs{display:flex;gap:0;margin:18px 0 14px;border:1px solid rgba(255,255,255,.2)}
  .route-tab{
    flex:1;padding:12px 14px;background:transparent;color:#fff;border:none;cursor:pointer;
    font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:.14em;font-weight:600;text-transform:uppercase;
    border-right:1px solid rgba(255,255,255,.2);text-align:left;display:flex;justify-content:space-between;align-items:center;gap:8px;
    transition:background .15s, color .15s;
  }
  .route-tab:last-child{border-right:none}
  .route-tab .km{color:var(--volt)}
  .route-tab.active{background:var(--volt);color:var(--ink)}
  .route-tab.active .km{color:var(--ink)}
  .route-tab .wk{font-size:9px;opacity:.55;display:block;letter-spacing:.16em;margin-top:2px;font-weight:500}
  .route-tab.active .wk{opacity:.7}
  .route-rolling{
    display:inline-flex;align-items:center;gap:8px;
    margin-top:14px;padding:10px 14px;border:1px dashed rgba(255,255,255,.25);border-radius:2px;
    font-family:'JetBrains Mono',monospace;font-size:10px;letter-spacing:.14em;font-weight:600;text-transform:uppercase;
    color:rgba(255,255,255,.75);
  }
  .route-rolling .dot{width:7px;height:7px;background:var(--volt);border-radius:50%;animation:routePulse 2s ease-in-out infinite}
  @keyframes routePulse{0%,100%{opacity:1}50%{opacity:.4}}
  .route-svg-layer,.route-pin-layer{display:none}
  .route-svg-layer.active{display:block}
  .route-pin-layer.active{display:contents}
  .gmaps-btn{
    display:inline-flex;align-items:center;gap:8px;
    margin-top:12px;padding:10px 14px;
    background:#fff;color:var(--ink);text-decoration:none;
    font-family:'JetBrains Mono',monospace;font-size:10px;letter-spacing:.14em;font-weight:700;text-transform:uppercase;
    border-radius:2px;transition:transform .15s;
  }
  .gmaps-btn:hover{transform:translateY(-1px)}
  .gmaps-btn svg{width:14px;height:14px}
  .route-label{
    position:absolute;font-family:'JetBrains Mono',monospace;font-size:10px;letter-spacing:.14em;
    text-transform:uppercase;background:var(--ink);padding:4px 8px;border:1px solid rgba(255,255,255,.2);
  }
  .route-label.start{top:calc(62% + 18px);left:calc(18% - 8px)}
  .route-label.end{top:calc(24% - 28px);left:calc(78% - 30px);color:var(--volt)}
  .route-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:0;margin-top:20px;border-top:1px solid rgba(255,255,255,.15)}
  .route-stats div{padding:16px 0;border-right:1px solid rgba(255,255,255,.15)}
  .route-stats div:last-child{border-right:none}
  .route-stats div:not(:first-child){padding-left:16px}
  .route-stats .num{font-family:'Bebas Neue',sans-serif;font-size:34px;line-height:1;color:var(--volt)}
  .route-stats .lab{font-family:'JetBrains Mono',monospace;font-size:10px;letter-spacing:.14em;text-transform:uppercase;opacity:.6;margin-top:4px}

  .nightrun-cta{margin-top:48px;display:flex;gap:16px;align-items:center;flex-wrap:wrap}
  .btn{
    display:inline-flex;align-items:center;gap:10px;
    padding:16px 26px;border-radius:2px;font-weight:600;font-size:13px;
    letter-spacing:.06em;text-transform:uppercase;
    transition:transform .15s, background .2s;
  }
  .btn-volt{background:var(--volt);color:var(--ink)}
  .btn-volt:hover{transform:translateY(-2px)}
  .btn-ghost{border:1px solid rgba(255,255,255,.4);color:var(--bone)}
  .btn-ghost:hover{background:rgba(255,255,255,.08)}
  .btn .arr{transition:transform .2s}
  .btn:hover .arr{transform:translateX(4px)}

  /* ========= ABOUT / COMMUNITY ========= */
  .about{background:var(--paper)}
  .about-grid{display:grid;grid-template-columns:1.1fr 1fr;gap:80px;margin-top:48px;align-items:start}
  .about-photo{
    aspect-ratio:4/5;
    background-image:url('{{ asset('founder.jpeg') }}');
    background-size:cover;background-position:center;
    border-radius:2px;position:relative;overflow:hidden;
  }
  .about-photo::after{
    content:'';position:absolute;inset:0;
    background:linear-gradient(180deg, transparent 50%, rgba(8,20,71,.55) 100%);
  }
  .photo-tag{
    position:absolute;bottom:20px;left:20px;
    font-family:'JetBrains Mono',monospace;font-size:10px;letter-spacing:.14em;text-transform:uppercase;
    color:var(--bone);background:rgba(0,0,0,.4);padding:8px 12px;border:1px solid rgba(255,255,255,.2);
    z-index:1;
  }
  .about-text p{font-size:17px;line-height:1.65;color:var(--ink);opacity:.85;margin-bottom:18px}
  .about-text p:first-of-type{font-size:22px;line-height:1.5;opacity:1;font-weight:400;margin-bottom:24px}
  .about-text p:first-of-type::first-letter{
    font-family:'Bebas Neue',sans-serif;font-size:72px;line-height:.85;float:left;
    color:var(--runger-blue);margin:4px 10px 0 -2px;
  }
  .values{margin-top:36px;display:grid;grid-template-columns:1fr 1fr;gap:0;border-top:1px solid var(--line)}
  .values div{padding:22px 0;border-bottom:1px solid var(--line);padding-right:20px}
  .values div:nth-child(odd){border-right:1px solid var(--line);padding-right:24px}
  .values div:nth-child(even){padding-left:24px}
  .values .v-num{font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:.14em;color:var(--runger-blue);margin-bottom:6px}
  .values .v-h{font-family:'Bebas Neue',sans-serif;font-size:28px;letter-spacing:.01em;margin-bottom:6px}
  .values .v-d{font-size:13px;line-height:1.55;opacity:.7}

  /* ========= PENGURUS ========= */
  .pengurus{background:var(--bone);border-top:1px solid var(--line)}
  .pengurus-grid{display:grid;grid-template-columns:1.05fr 1fr;gap:64px;margin-top:48px;align-items:start}
  .pengurus-poster{position:relative;border:1px solid var(--line);background:var(--paper);padding:14px}
  .pengurus-poster img{width:100%;display:block;border-radius:2px}
  .poster-caption{font-family:'JetBrains Mono',monospace;font-size:10px;letter-spacing:.16em;text-transform:uppercase;color:var(--ink);opacity:.55;margin-top:10px;text-align:center}
  .pengurus-roster{padding-top:8px}
  .roster-head{padding-bottom:18px;border-bottom:1px solid var(--ink);margin-bottom:8px}
  .roster-head .r-eye{font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:.14em;color:var(--runger-blue);margin-bottom:10px}
  .roster-head p{font-size:16px;line-height:1.55;opacity:.8;max-width:42ch}
  .roster-list{list-style:none;padding:0;margin:0}
  .roster-list li{
    display:grid;grid-template-columns:48px 1fr 1.2fr;gap:18px;align-items:baseline;
    padding:18px 0;border-bottom:1px solid var(--line);
    transition:padding .2s, background .2s;
  }
  .roster-list li:hover{padding-left:10px;background:rgba(27,63,174,.04)}
  .roster-list .r-num{font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:.14em;opacity:.5}
  .roster-list .r-role{font-family:'JetBrains Mono',monospace;font-size:12px;letter-spacing:.12em;text-transform:uppercase;color:var(--runger-blue)}
  .roster-list .r-name{font-family:'Bebas Neue',sans-serif;font-size:26px;letter-spacing:.01em;line-height:1}

  /* ========= SCHEDULE ========= */
  .schedule{background:var(--bone);border-top:1px solid var(--line);border-bottom:1px solid var(--line)}
  .sched-list{margin-top:56px;border-top:1px solid var(--ink)}
  .sched-row{
    display:grid;grid-template-columns:90px 1fr 1.5fr 1fr 1fr auto;gap:24px;
    padding:28px 8px;border-bottom:1px solid var(--line);
    align-items:center;transition:background .2s, padding .2s;
    cursor:pointer;
  }
  .sched-row:hover{background:rgba(27,63,174,.04);padding-left:18px}
  .sched-row .day{font-family:'Bebas Neue',sans-serif;font-size:42px;line-height:1;color:var(--runger-blue)}
  .sched-row .name{font-family:'Bebas Neue',sans-serif;font-size:30px;line-height:1;letter-spacing:.005em}
  .sched-row .desc{font-size:14px;line-height:1.5;opacity:.7}
  .sched-row .time,.sched-row .meet{font-family:'JetBrains Mono',monospace;font-size:12px;letter-spacing:.06em}
  .sched-row .meet small{display:block;opacity:.55;font-size:10px;letter-spacing:.14em;text-transform:uppercase;margin-bottom:4px}
  .sched-row .arrow{font-size:20px;opacity:.4;transition:transform .2s, opacity .2s}
  .sched-row:hover .arrow{opacity:1;transform:translateX(4px)}
  .sched-row.feat{background:var(--runger-blue);color:var(--bone)}
  .sched-row.feat .day,.sched-row.feat .name{color:var(--volt)}
  .sched-row.feat:hover{background:var(--runger-blue-deep)}
  .sched-row.feat .meet small{color:rgba(255,255,255,.5)}

  /* ========= GALLERY ========= */
  .gallery{background:var(--ink);color:var(--bone);padding:0}
  .gallery-head{padding:96px 32px 56px}
  .gallery-head .eyebrow{color:var(--volt)}
  .gallery-head .eyebrow::before{background:var(--volt)}
  .gallery-strip{
    display:grid;grid-template-columns:repeat(4,1fr);grid-auto-rows:1fr;gap:1px;
    background:rgba(255,255,255,.1);
  }
  .gallery-strip .cell{
    aspect-ratio:4/5;background:#0a0f1f;
    position:relative;overflow:hidden;
  }
  .cell .ph{
    position:absolute;inset:0;
    background:repeating-linear-gradient(45deg, rgba(255,255,255,.04) 0 10px, rgba(255,255,255,.07) 10px 20px);
    display:flex;align-items:center;justify-content:center;
  }
  .cell .ph span{font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:.14em;text-transform:uppercase;opacity:.5;text-align:center;padding:0 12px}
  .cell.real{background-size:cover;background-position:center}
  .cell.g1{background-image:url('{{ asset('assets/g-squad-night1.jpeg') }}')}
  .cell.g2{background-image:url('{{ asset('assets/g-squad-night2.jpeg') }}')}
  .cell.g3{background-image:url('{{ asset('assets/g-poster.jpeg') }}')}
  .cell.g4{background-image:url('{{ asset('assets/g-grup-pagar.jpeg') }}')}
  .cell.g5{background-image:url('{{ asset('assets/g-tugu1.jpeg') }}')}
  .cell.g6{background-image:url('{{ asset('assets/g-tugu-moon1.jpeg') }}')}
  .cell.g7{background-image:url('{{ asset('assets/g-sunset.jpeg') }}')}
  .cell.g8{background-image:url('{{ asset('assets/g-flag.jpeg') }}')}
  .cell .tag{position:absolute;top:16px;left:16px;font-family:'JetBrains Mono',monospace;font-size:10px;letter-spacing:.14em;text-transform:uppercase;background:rgba(0,0,0,.5);padding:6px 10px;border:1px solid rgba(255,255,255,.18)}
  .cell .tag.volt{color:var(--volt);border-color:rgba(var(--volt-rgb),.4)}
  .cell .cap{position:absolute;bottom:0;left:0;right:0;padding:24px 20px;background:linear-gradient(transparent, rgba(0,0,0,.7));font-size:14px;font-weight:500}
  .cell.real{cursor:zoom-in;transition:transform .35s ease}
  .cell.real:hover{transform:scale(1.015)}

  /* ========= LIGHTBOX / SLIDESHOW ========= */
  body.lightbox-open{overflow:hidden}
  .lightbox{
    position:fixed;inset:0;z-index:1000;
    background:rgba(5,8,20,.94);
    backdrop-filter:blur(10px);
    display:none;align-items:center;justify-content:center;
    opacity:0;transition:opacity .25s ease;
  }
  .lightbox.active{display:flex;opacity:1}
  .lightbox-img-wrap{position:relative;max-width:92vw;max-height:82vh;display:flex;align-items:center;justify-content:center}
  .lightbox-img{max-width:92vw;max-height:78vh;display:block;border-radius:2px;box-shadow:0 24px 80px rgba(0,0,0,.6);transition:opacity .2s}
  .lightbox-img.loading{opacity:.25}
  .lightbox-cap{
    position:absolute;left:0;right:0;bottom:-72px;text-align:center;color:var(--bone);
    font-family:'JetBrains Mono',monospace;
  }
  .lightbox-cap .tag{display:inline-block;font-size:10px;letter-spacing:.16em;text-transform:uppercase;color:var(--volt);margin-bottom:8px;padding:4px 10px;border:1px solid rgba(226,240,84,.4)}
  .lightbox-cap .cap-text{font-size:13px;opacity:.85;letter-spacing:.04em;max-width:680px;margin:0 auto;line-height:1.5;font-family:'Inter',sans-serif}
  .lightbox-counter{
    position:fixed;top:22px;left:24px;color:var(--bone);
    font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:.18em;opacity:.75;
  }
  .lightbox-counter .num{color:var(--volt);font-size:14px}
  .lightbox-bar{position:fixed;top:14px;right:18px;display:flex;gap:10px;align-items:center}
  .lightbox-btn{
    background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.2);
    color:var(--bone);width:42px;height:42px;border-radius:50%;
    cursor:pointer;display:flex;align-items:center;justify-content:center;
    font-size:16px;transition:background .15s,color .15s,transform .25s;
    font-family:inherit;line-height:1;
  }
  .lightbox-btn:hover{background:var(--volt);color:var(--ink)}
  .lightbox-btn.playing{background:var(--volt);color:var(--ink)}
  .lightbox-close:hover{transform:rotate(90deg)}
  .lightbox-nav{
    position:fixed;top:50%;transform:translateY(-50%);
    background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.2);
    color:var(--bone);width:54px;height:54px;border-radius:50%;
    cursor:pointer;display:flex;align-items:center;justify-content:center;
    font-size:28px;transition:background .15s,color .15s;z-index:1001;line-height:1;
  }
  .lightbox-nav:hover{background:var(--volt);color:var(--ink)}
  .lightbox-prev{left:28px}
  .lightbox-next{right:28px}
  @media (max-width:600px){
    .lightbox-nav{width:42px;height:42px;font-size:22px}
    .lightbox-prev{left:8px}
    .lightbox-next{right:8px}
    .lightbox-cap{bottom:-86px}
    .lightbox-cap .cap-text{font-size:12px;padding:0 16px}
  }

  /* ========= VOLUNTEER GTR ========= */
  .gtr{background:var(--runger-blue-dark);color:var(--bone);position:relative;overflow:hidden}
  .gtr::before{
    content:'';position:absolute;inset:0;
    background:radial-gradient(900px 500px at 100% 0%, rgba(var(--volt-rgb),.14), transparent 60%);
    pointer-events:none;
  }
  .gtr .wrap{position:relative;z-index:1}
  .gtr-grid{display:grid;grid-template-columns:.8fr 1.2fr;gap:72px;align-items:center}
  .gtr-logo-wrap{display:flex;justify-content:center;align-items:center}
  .gtr-logo{width:100%;max-width:300px;height:auto;filter:drop-shadow(0 12px 40px rgba(0,0,0,.4))}
  .gtr .eyebrow::before{background:var(--volt)}
  .gtr .section-title em{color:var(--volt)}
  .gtr-lead{font-size:18px;line-height:1.6;opacity:.9;max-width:560px;margin-top:28px;font-weight:300}
  .gtr-lead strong{font-weight:600;color:var(--volt)}
  .gtr-divs{display:flex;flex-wrap:wrap;gap:10px;margin-top:24px}
  .gtr-chip{
    font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:.12em;text-transform:uppercase;
    padding:9px 14px;border:1px solid rgba(255,255,255,.25);border-radius:999px;opacity:.9;
  }

  /* ========= JOIN ========= */
  .join{
    background:var(--runger-blue);color:var(--bone);
    padding:120px 32px;
    position:relative;overflow:hidden;
  }
  .join::before{
    content:'RUNGER RUNGER RUNGER RUNGER RUNGER RUNGER';
    position:absolute;bottom:-20px;left:0;right:0;white-space:nowrap;
    font-family:'Bebas Neue',sans-serif;font-size:240px;
    color:rgba(255,255,255,.04);letter-spacing:.02em;line-height:.8;pointer-events:none;
  }
  .join .wrap{position:relative;z-index:1}
  .join-grid{display:grid;grid-template-columns:1.2fr 1fr;gap:80px;align-items:center}
  .join h2{font-family:'Bebas Neue',sans-serif;font-size:clamp(64px,9vw,140px);line-height:.9}
  .join h2 em{font-style:normal;color:var(--volt)}
  .join p.lead{font-size:18px;line-height:1.6;opacity:.9;max-width:540px;margin-top:24px;font-weight:300}
  .join-card{
    background:var(--bone);color:var(--ink);
    padding:36px;border-radius:2px;
  }
  .join-card .label{font-family:'JetBrains Mono',monospace;font-size:10px;letter-spacing:.16em;text-transform:uppercase;opacity:.6}
  .join-card h3{font-family:'Bebas Neue',sans-serif;font-size:48px;margin:8px 0 24px;line-height:.95}
  .step{display:flex;gap:16px;padding:18px 0;border-top:1px solid var(--line)}
  .step:last-child{border-bottom:1px solid var(--line)}
  .step .n{font-family:'Bebas Neue',sans-serif;font-size:32px;color:var(--runger-blue);line-height:1;width:36px;flex-shrink:0}
  .step .t{font-weight:600;font-size:15px;margin-bottom:4px}
  .step .d{font-size:13px;line-height:1.5;opacity:.7}
  .join-card .btn{margin-top:28px;width:100%;justify-content:center;background:var(--ink);color:var(--bone)}
  .join-card .btn:hover{background:var(--runger-blue)}

  /* ========= FOOTER ========= */
  footer{background:var(--ink);color:var(--bone);padding:80px 32px 32px;border-top:1px solid rgba(255,255,255,.1)}
  .foot-grid{max-width:1400px;margin:0 auto;display:grid;grid-template-columns:1.4fr 1fr 1fr 1fr;gap:48px;padding-bottom:56px;border-bottom:1px solid rgba(255,255,255,.1)}
  .foot-brand img{height:40px;margin-bottom:20px}
  .foot-brand p{font-size:14px;line-height:1.6;opacity:.7;max-width:320px}
  .foot-col h4{font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:.16em;text-transform:uppercase;opacity:.5;margin-bottom:18px}
  .foot-col a{display:block;font-size:14px;padding:6px 0;opacity:.85;transition:opacity .2s, color .2s}
  .foot-col a:hover{opacity:1;color:var(--volt)}
  .foot-bottom{max-width:1400px;margin:0 auto;padding-top:32px;display:flex;justify-content:space-between;font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:.14em;text-transform:uppercase;opacity:.5;flex-wrap:wrap;gap:12px}

  @media (max-width: 900px){
    .nav-links{display:none}
    .hero-grid,.nightrun-grid,.about-grid,.join-grid,.pengurus-grid,.gtr-grid{grid-template-columns:1fr;gap:40px}
    .gtr-logo{max-width:200px}
    .hero-bottom{grid-template-columns:1fr 1fr}
    .hero-bottom .stat:nth-child(2){border-right:none}
    .sched-row{display:grid !important;grid-template-columns:60px 1fr !important;gap:0 14px !important;padding:20px 8px !important;align-items:start !important}
    .sched-row:hover{padding-left:14px !important}
    .sched-row .day{grid-column:1 !important;grid-row:1 / span 4 !important;font-size:36px !important;align-self:start !important;line-height:1}
    .sched-row .name{grid-column:2 !important;grid-row:1 !important;font-size:22px !important;line-height:1.1;display:block !important}
    .sched-row .desc{grid-column:2 !important;grid-row:2 !important;display:block !important;font-size:13px !important;line-height:1.45 !important;opacity:.75 !important;margin-top:6px !important}
    .sched-row .time{grid-column:2 !important;grid-row:3 !important;display:block !important;font-size:12px !important;opacity:.9 !important;margin-top:10px !important;letter-spacing:.06em}
    .sched-row .meet{grid-column:2 !important;grid-row:4 !important;display:block !important;font-size:12px !important;opacity:.9 !important;margin-top:4px !important;letter-spacing:.06em}
    .sched-row .meet small{display:inline !important;margin-right:8px !important;margin-bottom:0 !important;font-size:10px !important;opacity:.6}
    .sched-row .arrow{display:none !important}
    .gallery-strip{grid-template-columns:1fr 1fr}
    .foot-grid{grid-template-columns:1fr 1fr;gap:32px}
    .values{grid-template-columns:1fr}
    .values div:nth-child(odd){border-right:none;padding-right:0}
    .values div:nth-child(even){padding-left:0}
  }
</style>
</head>
<body>

<!-- TICKER -->
<div class="ticker">
  <div class="ticker-track">
    <span class="dot">●</span><span>Lari Bareng, Sehat Bareng di Gerung</span>
    <span class="dot">●</span><span>Gerung Night Run · Setiap Jumat · 20.00 WITA</span>
    <span class="dot">●</span><span>Tikum: Kantor Bupati Lombok Barat</span>
    <span class="dot">●</span><span>Rute 3K (Pemula) · 5K · All Pace Welcome</span>
    <span class="dot">●</span><span>Lari Bareng, Sehat Bareng di Gerung</span>
    <span class="dot">●</span><span>Gerung Night Run · Setiap Jumat · 20.00 WITA</span>
    <span class="dot">●</span><span>Tikum: Kantor Bupati Lombok Barat</span>
    <span class="dot">●</span><span>Rute 3K (Pemula) · 5K · All Pace Welcome</span>
  </div>
</div>

<!-- NAV -->
<nav class="top">
  <div class="nav-inner">
    <img class="nav-logo" src="{{ asset('assets/runger-logo.png') }}" alt="Runger">
    <div class="nav-links">
      <a href="#night">Night Run</a>
      <a href="#tentang">Tentang</a>
      <a href="#pengurus">Pengurus</a>
      <a href="#jadwal">Jadwal</a>
      <a href="{{ route('agenda') }}">Agenda</a>
      <a href="#galeri">Galeri</a>
      <a href="{{ route('gtr') }}">GTR</a>
      <!-- <a href="{{ route('volunteer') }}">Volunteer GTR</a> -->
      <!-- <a href="#gabung">Gabung</a> -->
    </div>
    <div class="nav-cta">
      <a class="pill solid" href="{{ route('gtr') }}">Daftar GTR</a>
      <!-- <a class="pill solid" href="#gabung">Gabung Lari →</a> -->
    </div>
  </div>
</nav>

<!-- HERO -->
<header class="hero">
  <div class="hero-inner">
    <!-- <div class="hero-meta">
      <div><span class="dot"></span>EST. 2025 · GERUNG, LOMBOK BARAT</div>
      <div></div>
      <div></div>
    </div> -->

    <div class="hero-grid">
      <div>
        <h1 class="display">
          LARI <span class="stroke">BARENG,</span><br>
          SEHAT <em>BARENG</em> DI GERUNG.
        </h1>
        <p class="hero-sub">
          <strong>Runger</strong> — Runners Gerung. Komunitas lari di Lombok Barat yang
          berpusat di Kecamatan Gerung. Setiap Jumat malam kami berkumpul, lari bareng, sehat bareng,
          dan menjaga silaturrahmi.
        </p>
      </div>

      <aside class="hero-card">
        <div class="label">Gerung Night Run · Edisi Berikutnya</div>
        <div style="font-family:'Bebas Neue',sans-serif;font-size:42px;line-height:1;margin-bottom:6px" id="hero-next-date">JUMAT MALAM</div>
        <div style="font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:.14em;opacity:.7;text-transform:uppercase">Hitung mundur start</div>
        <div class="countdown">
          <div class="cd"><div class="cd-num" id="cd-d">06</div><div class="cd-lab">Hari</div></div>
          <div class="cd"><div class="cd-num" id="cd-h">14</div><div class="cd-lab">Jam</div></div>
          <div class="cd"><div class="cd-num" id="cd-m">22</div><div class="cd-lab">Menit</div></div>
          <div class="cd"><div class="cd-num" id="cd-s">08</div><div class="cd-lab">Detik</div></div>
        </div>
        <div class="row"><span>Tikum</span><span>Kantor Bupati Lobar</span></div>
        <div class="row"><span>Start</span><span>20.00 WITA</span></div>
        <div class="row"><span>Jarak</span><span>3K · 5K · Free</span></div>
        <div class="row"><span>Pace</span><span>All Pace Welcome</span></div>
      </aside>
    </div>

    <div class="hero-bottom">
      <div class="stat"><div class="stat-num">600<small>++</small></div><div class="stat-lab">Anggota</div></div>
      <div class="stat"><div class="stat-num">3<small>K</small></div><div class="stat-lab">Rute Pemula</div></div>
      <div class="stat"><div class="stat-num">5<small>K</small></div><div class="stat-lab">Rute Utama</div></div>
      <div class="stat"><div class="stat-num">∞</div><div class="stat-lab">All Pace Welcome</div></div>
    </div>
  </div>
</header>

<!-- NIGHT RUN -->
<section id="night" class="nightrun">
  <div class="wrap">
    <div class="eyebrow">Kegiatan Rutin · 001</div>
    <h2 class="section-title">GERUNG NIGHT RUN.</h2>
    <p style="margin-top:32px;max-width:640px;font-size:18px;line-height:1.6;opacity:.85;font-weight:300">
      Lari Jumat Malam Runger. Tikum di halaman Kantor Bupati Lombok Barat,
      pemanasan bareng, lalu menyusuri rute kota Gerung. Tersedia rute 3K untuk pemula
      dan 5K untuk yang sudah terbiasa. Gratis, terbuka untuk siapa saja.
    </p>

    <div class="nightrun-grid">
      <div class="nightrun-info">
        <dl>
          <dt>Hari</dt><dd><strong>Setiap Jumat Malam</strong></dd>
          <dt>Tikum</dt><dd>Kantor Bupati Lombok Barat, Gerung</dd>
          <dt>Briefing</dt><dd>19.45 WITA — Pemanasan bersama</dd>
          <dt>Start</dt><dd><strong>20.00 WITA</strong></dd>
          <dt>Rute</dt><dd>3K (Pemula) · 5K (Utama) · All Pace Welcome</dd>
          <dt>Sweeper</dt><dd>Pelari belakang — nggak ada yang ditinggal</dd>
          <dt>After-run</dt><dd>Cooldown + silaturrahmi</dd>
          <dt>Biaya</dt><dd><strong>Gratis · Bawa Air Sendiri</strong></dd>
        </dl>
        <div class="nightrun-cta">
          <a href="#gabung" class="btn btn-volt">Gabung Sekarang <span class="arr">→</span></a>
          <a href="https://www.instagram.com/runnersgerung/" target="_blank" rel="noopener" class="btn btn-ghost">@runnersgerung <span class="arr">→</span></a>
        </div>
      </div>

      <div class="nightrun-route">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px">
          <div>
            <div class="mono" style="opacity:.6;margin-bottom:4px" id="rg-sub">Rute Mingguan · Rolling</div>
            <div style="font-family:'Bebas Neue',sans-serif;font-size:30px;line-height:1" id="rg-title">NIGHT RUN ROUTE</div>
          </div>
          <div class="mono" style="color:var(--volt)">● ROLLING</div>
        </div>

        <div class="route-tabs" role="tablist">
          <button class="route-tab active" data-rg="evening" role="tab">
            <span>Rute 1<br><span class="wk">// MINGGU GANJIL</span></span>
            <span class="km">5 KM</span>
          </button>
          <button class="route-tab" data-rg="night" role="tab">
            <span>Rute 2<br><span class="wk">// MINGGU GENAP</span></span>
            <span class="km">5 KM</span>
          </button>
        </div>

        <div class="route-map">
          <div id="route-map-leaflet"></div>
        </div>
        <div class="map-layer-switch" role="tablist" aria-label="Tipe peta">
          <button class="map-layer-btn active" data-layer="dark" type="button">Dark</button>
          <button class="map-layer-btn" data-layer="street" type="button">Street</button>
          <button class="map-layer-btn" data-layer="satellite" type="button">Satelit</button>
          <button class="map-layer-btn" data-layer="terrain" type="button">Terrain</button>
        </div>
        <div class="route-stats">
          <div><div class="num" id="rg-km">5.0<small style="font-size:18px">km</small></div><div class="lab">Total Rute</div></div>
          <div><div class="num">3.0<small style="font-size:18px">km</small></div><div class="lab">Pemula</div></div>
          <div><div class="num">∞</div><div class="lab">All Pace</div></div>
        </div>
        <div class="route-rolling"><span class="dot"></span>Rolling tiap pekan — minggu ganjil & genap</div>
        <a class="gmaps-btn" id="rg-gmaps" href="https://www.google.com/maps/search/?api=1&query=-8.680761,116.136849" target="_blank" rel="noopener">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 21s-7-7.5-7-12a7 7 0 1 1 14 0c0 4.5-7 12-7 12z"/><circle cx="12" cy="9" r="2.5"/></svg>
          Buka di Google Maps →
        </a>
      </div>
    </div>
  </div>
</section>

<!-- ABOUT -->
<section id="tentang" class="about">
  <div class="wrap">
    <div class="eyebrow">Tentang Komunitas · 002</div>
    <h2 class="section-title">SILATURRAHMI LEWAT <em>LARI</em> BARENG.</h2>

    <div class="about-grid">
      <div class="about-photo">
        <div class="photo-tag">RUNGER · RUNNERS GERUNG</div>
      </div>
      <div class="about-text">
        <p>
          Runger lahir dari niat sederhana: menjaga silaturrahmi bersama teman-teman SMP dan SMA
          di Gerung lewat aktivitas yang sehat. Dari janjian lari kecil-kecilan, kini
          tumbuh jadi komunitas dengan 600++ anggota yang berpusat di Gerung.
        </p>
        <p>
          Kami percaya lari itu bukan soal kecepatan, tapi soal hadir — hadir buat diri sendiri,
          buat teman, dan buat Kecamatan Gerung yang malamnya jadi lebih hidup. Semua pace welcome:
          pemula bisa pilih rute 3K, yang sudah terbiasa lari di rute 5K.
        </p>
        <p>
          Tidak ada syarat khusus — bawa diri dan bawa niat. Sisanya kita lari bareng.
        </p>

        <div class="values">
          <div>
            <div class="v-num">/ 01</div>
            <div class="v-h">Silaturrahmi</div>
            <div class="v-d">Silaturrahmi untuk siapa pun di Lombok Barat lewat aktivitas lari.</div>
          </div>
          <div>
            <div class="v-num">/ 02</div>
            <div class="v-h">All Pace</div>
            <div class="v-d">Pemula di rute 3K, yang terbiasa di 5K. Semua pace welcome, satu start line.</div>
          </div>
          <div>
            <div class="v-num">/ 03</div>
            <div class="v-h">Gerung</div>
            <div class="v-d">Berpusat di Gerung, Lombok Barat. Rute kita, Rumah kita, komunitas kita.</div>
          </div>
          <div>
            <div class="v-num">/ 04</div>
            <div class="v-h">Solid</div>
            <div class="v-d">Lari bareng, pulang bareng. Sweeper jaga di belakang — nggak ada yang sendirian.</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PENGURUS -->
<section id="pengurus" class="pengurus">
  <div class="wrap">
    <div class="eyebrow">Pengurus · 003</div>
    <h2 class="section-title">YANG JAGAIN <em>RUNGER</em> TETAP JALAN.</h2>

    <div class="pengurus-grid">
      <div class="pengurus-poster">
        <img src="{{ asset('assets/community-structure.jpeg') }}" alt="Community Structure of Runners Gerung" />
        <div class="poster-caption">Community Structure · Runners Gerung</div>
      </div>

      <div class="pengurus-roster">
        <div class="roster-head">
          <div class="r-eye">/ STRUKTUR PENGURUS</div>
          <p>Tim kecil yang ngejaga ritme komunitas — dari race day, latihan, sampai dokumentasi tiap edisi.</p>
        </div>

        <ol class="roster-list">
          <li>
            <span class="r-num">01</span>
            <span class="r-role">Captain</span>
            <span class="r-name">Hairul Fahmi</span>
          </li>
          <li>
            <span class="r-num">02</span>
            <span class="r-role">Vice Captain</span>
            <span class="r-name">Zanul Harir</span>
          </li>
          <li>
            <span class="r-num">03</span>
            <span class="r-role">Secretary</span>
            <span class="r-name">Fahrudi Hy</span>
          </li>
          <li>
            <span class="r-num">04</span>
            <span class="r-role">Treasury</span>
            <span class="r-name">M. Zulpakar S</span>
          </li>
          <li>
            <span class="r-num">05</span>
            <span class="r-role">Co. Race</span>
            <span class="r-name">Wais Al Qorni</span>
          </li>
          <li>
            <span class="r-num">06</span>
            <span class="r-role">Co. Training</span>
            <span class="r-name">Fajri Ramadhan</span>
          </li>
          <li>
            <span class="r-num">07</span>
            <span class="r-role">Co. Humas</span>
            <span class="r-name">Hazril Tanwir</span>
          </li>
          <li>
            <span class="r-num">08</span>
            <span class="r-role">Co. Media</span>
            <span class="r-name">M. Reric Fursan</span>
          </li>
        </ol>
      </div>
    </div>
  </div>
</section>

<!-- SCHEDULE -->
<section id="jadwal" class="schedule">
  <div class="wrap">
    <div class="eyebrow">Jadwal Mingguan · 004</div>
    <h2 class="section-title">KAPAN KITA LARI?</h2>

    <div class="sched-list">
      <div class="sched-row feat">
        <div class="day">JUM</div>
        <div class="name">Gerung Night Run</div>
        <div class="desc">Lari Jumat Malam. Rute 3K (pemula) & 5K. Pemanasan, lari, silaturrahmi.</div>
        <div class="time">20.00 WITA</div>
        <div class="meet"><small>Tikum</small>Kantor Bupati Lobar</div>
        <div class="arrow">→</div>
      </div>
      <div class="sched-row">
        <div class="day">-</div>
        <div class="name">Speed Session</div>
        <div class="desc">Latihan interval & tempo untuk yang mau push pace.</div>
        <div class="time">Cooming Soon</div>
        <div class="meet"><small>Tikum</small>TBA · IG Story</div>
        <div class="arrow">→</div>
      </div>
      <div class="sched-row">
        <div class="day">MIN</div>
        <div class="name">Long Run</div>
        <div class="desc">Long run akhir pekan. Lokasi variatif — cek IG Story tiap minggunya.</div>
        <div class="time">05.30 WITA</div>
        <div class="meet"><small>Tikum</small>Variatif · IG Story</div>
        <div class="arrow">→</div>
      </div>
    </div>
  </div>
</section>

<!-- GALLERY -->
<section id="galeri" class="gallery">
  <div class="wrap gallery-head" style="display:flex;justify-content:space-between;align-items:flex-end;gap:32px;flex-wrap:wrap">
    <div>
      <div class="eyebrow">Dokumentasi · 005</div>
      <h2 class="section-title">DOKUMENTASI<br>RUNGER.</h2>
    </div>
    <a href="{{ route('gallery') }}" class="btn btn-volt" style="margin-bottom:8px">Lihat Semua Foto <span class="arr">→</span></a>
  </div>
  <div class="gallery-strip">
    @foreach($featuredGallery as $i => $g)
      <div class="cell real" style="background-image:url('{{ media_url($g->image) }}')">
        @if($g->tag)
          <div class="tag {{ $i % 4 === 0 ? 'volt' : '' }}">{{ $i % 4 === 0 ? '● ' : '' }}{{ strtoupper($g->tag) }}</div>
        @endif
        @if($g->caption)
          <div class="cap">{{ $g->caption }}</div>
        @endif
      </div>
    @endforeach
  </div>
</section>

<!-- VOLUNTEER GTR -->
<section id="gtr" class="gtr">
  <div class="wrap">
    <div class="gtr-grid">
      <div class="gtr-logo-wrap">
        <img src="{{ asset('gtr/logo-white.png') }}" alt="GTR — Gerung Trail Run" class="gtr-logo">
      </div>
      <div class="gtr-body">
        <div class="eyebrow" style="color:var(--volt)">Open Recruitment · 006</div>
        <h2 class="section-title" style="font-size:clamp(48px,7vw,96px)">JADI <em>VOLUNTEER</em> ACARA GTR.</h2>
        <p class="gtr-lead">
          GTR butuh kamu. Gabung jadi panitia — pilih bidang yang kamu minati:
          <strong>Acara, Humas, Perlengkapan,</strong> atau <strong>Pubdekdok</strong>.
          Isi formulir pendataan, sisanya tim kami yang hubungi kamu.
        </p>
        <div class="gtr-divs">
          <span class="gtr-chip">Acara</span>
          <span class="gtr-chip">Humas</span>
          <span class="gtr-chip">Perlengkapan</span>
          <span class="gtr-chip">Pubdekdok</span>
        </div>
        <a href="{{ route('volunteer') }}" class="btn btn-volt" style="margin-top:36px">Daftar Volunteer <span class="arr">→</span></a>
      </div>
    </div>
  </div>
</section>

<!-- RUNGER APP PORTAL -->
<style>
  .portal{background:var(--ink);color:var(--bone);position:relative;overflow:hidden}
  .portal::before{content:'';position:absolute;inset:0;background:radial-gradient(700px 400px at 85% 0%, rgba(27,63,174,.55), transparent 60%),radial-gradient(500px 360px at 0% 110%, rgba(var(--volt-rgb),.12), transparent 60%);pointer-events:none}
  .portal .wrap{position:relative;z-index:1}
  .portal-grid{display:grid;grid-template-columns:1fr;gap:48px;align-items:center}
  .portal-lead{margin-top:24px;max-width:560px;font-size:18px;line-height:1.6;opacity:.9;font-weight:300}
  .portal-badges{display:flex;flex-wrap:wrap;gap:10px;margin-top:24px}
  .portal-badge{display:inline-flex;align-items:center;gap:7px;padding:9px 14px;border-radius:999px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.2);font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:.05em}
  .portal-phone{width:240px;max-width:72%;margin:0 auto;aspect-ratio:9/18;border-radius:34px;background:#0A0F1F;border:7px solid rgba(255,255,255,.14);box-shadow:0 34px 80px rgba(0,0,0,.5);padding:12px;display:flex;flex-direction:column;gap:10px}
  .pp-bar{background:linear-gradient(110deg,#1B3FAE,#0F2680);border-radius:14px 14px 8px 8px;padding:12px 14px;font-family:'Archivo',sans-serif;font-weight:800;font-size:13px;letter-spacing:.08em;text-transform:uppercase;color:#fff}
  .pp-card{background:linear-gradient(135deg,#2A4FC8,#0F2680);border-radius:14px;padding:14px;flex-shrink:0}
  .pp-card b{font-family:'Archivo',sans-serif;font-size:16px;display:block}
  .pp-card span{font-size:10px;opacity:.8}
  .pp-row{height:54px;border-radius:12px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.08)}
  .pp-tabs{margin-top:auto;display:grid;grid-template-columns:repeat(4,1fr);gap:8px;padding:10px 4px 4px;border-top:1px solid rgba(255,255,255,.1)}
  .pp-tabs span{height:6px;border-radius:3px;background:rgba(255,255,255,.18)}
  .pp-tabs span:first-child{background:#4C7DF2}
  @media (min-width:900px){ .portal-grid{grid-template-columns:1.25fr .75fr} }
</style>
<section id="portal" class="portal">
  <div class="wrap">
    <div class="portal-grid">
      <div>
        <div class="eyebrow" style="color:var(--volt)">Aplikasi Komunitas · 007</div>
        <h2 class="section-title" style="font-size:clamp(44px,7vw,96px)">PORTAL <em style="color:var(--volt)">RUNGER</em> APP.</h2>
        <p class="portal-lead">
          Satu aplikasi untuk komunitas Runger — daftar akun, ikut event seperti <strong>Gerung Trail Run</strong>,
          isi data peserta, bayar online, dan simpan e-ticket QR. Semua langsung dari HP kamu.
        </p>
        <div class="portal-badges">
          <span class="portal-badge">🏃 Daftar Event</span>
          <!-- <span class="portal-badge">💳 Bayar Online</span> -->
          <span class="portal-badge">🎫 E-Ticket QR</span>
          <span class="portal-badge">📋 My Race</span>
        </div>
        <a href="{{ route('gtr.login') }}" class="btn btn-volt" style="margin-top:36px">Buka Runger App <span class="arr">→</span></a>
      </div>
      <div>
        <div class="portal-phone">
          <div class="pp-bar">Runger</div>
          <div class="pp-card"><b>Halo, Runner 👋</b><span>Portal Komunitas Runger</span></div>
          <div class="pp-row"></div>
          <div class="pp-row"></div>
          <div class="pp-tabs"><span></span><span></span><span></span><span></span></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- JOIN -->
<section id="gabung" class="join">
  <div class="wrap">
    <div class="join-grid">
      <div>
        <div class="eyebrow" style="color:var(--volt)">Cara Gabung · 005</div>
        <h2>NGGAK PERLU<br>RIBET. <em>DATANG.</em><br>LARI. JADI<br>KELUARGA.</h2>
        <p class="lead">
          Runger gratis dan terbuka. Cukup datang Jumat malam ke Kantor Bupati Lombok Barat
          jam 19.45 WITA. Cari kaos biru bertuliskan Runger, salam dulu — sisanya lari bareng.
        </p>
      </div>

      <div class="join-card">
        <div class="label">/ Step-by-step</div>
        <h3>4 LANGKAH<br>MULAI LARI.</h3>

        <div class="step">
          <div class="n">01</div>
          <div>
            <div class="t">Follow @runnersgerung di Instagram</div>
            <div class="d">Update rute & info Night Run setiap Jumat pagi.</div>
          </div>
        </div>
        <div class="step">
          <div class="n">02</div>
          <div>
            <div class="t">Datang Jumat 19.45 WITA</div>
            <div class="d">Kantor Bupati Lobar.</div>
          </div>
        </div>
        <div class="step">
          <div class="n">03</div>
          <div>
            <div class="t">Briefing & pemanasan bareng</div>
            <div class="d">Kenalan, peregangan, lalu start jam 20.00 WITA.</div>
          </div>
        </div>
        <div class="step">
          <div class="n">04</div>
          <div>
            <div class="t">Selesai? Silaturrahmi dulu.</div>
            <div class="d">Cooldown & ngobrol bareng. Selamat datang di Runger.</div>
          </div>
        </div>

        <a href="https://www.instagram.com/runnersgerung/" target="_blank" rel="noopener" class="btn">DM @runnersgerung <span class="arr">→</span></a>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="foot-grid">
    <div class="foot-brand">
      <img src="{{ asset('assets/runger-logo.png') }}" alt="Runger">
      <p>Runners Gerung — komunitas lari Kabupaten Lombok Barat yang berpusat di Kecamatan Gerung, Kabupaten Lombok Barat, NTB. Lari bareng sejak 2025.</p>
    </div>
    <div class="foot-col">
      <h4>Navigasi</h4>
      <a href="#night">Night Run</a>
      <a href="#tentang">Tentang</a>
      <a href="#pengurus">Pengurus</a>
      <a href="#jadwal">Jadwal Mingguan</a>
      <a href="{{ route('agenda') }}">Agenda</a>
      <a href="#galeri">Galeri</a>
      <!-- <a href="{{ route('gtr') }}">GTR</a> -->
      <a href="{{ route('volunteer') }}">Volunteer GTR</a>
      <a href="#gabung">Gabung</a>
    </div>
    <div class="foot-col">
      <h4>Sosial</h4>
      <a href="https://www.instagram.com/runnersgerung/" target="_blank" rel="noopener">Instagram · @runnersgerung</a>
      <a href="https://strava.app.link/jDbaVzyfC2b" target="_blank" rel="noopener">Strava Club · Runger</a>
      <a href="https://chat.whatsapp.com/G3cplblg8Hk42NAnO0erha?mode=gi_t">WhatsApp Group</a>
    </div>
    <div class="foot-col">
      <h4>Tikum</h4>
      <a href="#">Kantor Bupati Lobar</a>
      <a href="#">Jl. Soekarno-Hatta, Gerung</a>
      <a href="#">Lombok Barat, NTB 83363</a>
      <a href="https://maps.app.goo.gl/RQheTNc42qnD3tEK8" target="_blank" rel="noopener">Buka di Google Maps →</a>
    </div>
  </div>
  <div class="foot-bottom">
    <div>© 2026 Runger · Runners Gerung</div>
    <div>Made with sweat in Gerung, Lombok Barat 🏃</div>
    <div>v.04.26</div>
  </div>
</footer>

<!-- LIGHTBOX / SLIDESHOW -->
<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-hidden="true" aria-label="Galeri foto Runger">
  <div class="lightbox-counter"><span class="num" id="lb-num">1</span> <span style="opacity:.5">/</span> <span id="lb-total">8</span></div>
  <div class="lightbox-bar">
    <button class="lightbox-btn lightbox-play" id="lb-play" aria-label="Putar slideshow" title="Putar slideshow">▶</button>
    <button class="lightbox-btn lightbox-close" id="lb-close" aria-label="Tutup" title="Tutup (Esc)">✕</button>
  </div>
  <button class="lightbox-nav lightbox-prev" id="lb-prev" aria-label="Sebelumnya" title="Sebelumnya (←)">‹</button>
  <button class="lightbox-nav lightbox-next" id="lb-next" aria-label="Berikutnya" title="Berikutnya (→)">›</button>
  <div class="lightbox-img-wrap">
    <img class="lightbox-img" id="lb-img" alt="" />
    <div class="lightbox-cap">
      <div class="tag" id="lb-tag"></div>
      <div class="cap-text" id="lb-cap"></div>
    </div>
  </div>
</div>

<script>
  // Live countdown to next Friday 19:30 WITA (UTC+8)
  function nextFriday2000(){
    const now = new Date();
    const witaNow = new Date(now.getTime() + (now.getTimezoneOffset()*60000) + (8*3600000));
    const day = witaNow.getUTCDay();
    let target = new Date(witaNow);
    const daysUntilFri = (5 - day + 7) % 7;
    target.setUTCDate(witaNow.getUTCDate() + daysUntilFri);
    target.setUTCHours(20,0,0,0);
    if (target <= witaNow) target.setUTCDate(target.getUTCDate()+7);
    const targetUtcMs = target.getTime() - (8*3600000);
    return new Date(targetUtcMs);
  }
  const target = nextFriday2000();
  const elD=document.getElementById('cd-d'),elH=document.getElementById('cd-h'),
        elM=document.getElementById('cd-m'),elS=document.getElementById('cd-s');
  function pad(n){return String(Math.max(0,n)).padStart(2,'0')}
  function tick(){
    const diff = target - new Date();
    const d=Math.floor(diff/86400000), h=Math.floor(diff/3600000)%24,
          m=Math.floor(diff/60000)%60, s=Math.floor(diff/1000)%60;
    elD.textContent=pad(d);elH.textContent=pad(h);elM.textContent=pad(m);elS.textContent=pad(s);
  }
  // Update next-friday date label
  const _td = target;
  const _months = ['JAN','FEB','MAR','APR','MEI','JUN','JUL','AGU','SEP','OKT','NOV','DES'];
  const _label = document.getElementById('hero-next-date');
  if(_label){ _label.textContent = `JUMAT, ${_td.getDate()} ${_months[_td.getMonth()]}`; }
  tick();setInterval(tick,1000);

  // Route tabs + Leaflet map (Evening / Night rolling)
  (function(){
    const tabs = document.querySelectorAll('.route-tab');
    const TIKUM = [-8.680761, 116.136849]; // Kantor Bupati Lombok Barat

    const meta = {
      evening:{title:'GNR ROUTE 1', sub:'Rute Mingguan · Minggu Ganjil', km:'5.0', gmaps:'https://www.google.com/maps/dir/?api=1&origin=-8.680761,116.136849&destination=-8.680761,116.136849&travelmode=walking'},
      night:  {title:'GNR ROUTE 2',    sub:'Rute Mingguan · Minggu Genap', km:'5.0', gmaps:'https://www.google.com/maps/dir/?api=1&origin=-8.680761,116.136849&destination=-8.680761,116.136849&travelmode=walking'}
    };

    // Real GPS data — parsed dari Evening_Run.gpx (7.02km) & Night_Run.gpx (5.02km), simplified via Ramer-Douglas-Peucker
    const routes = {
      evening: [
        [-8.680761,116.136849],[-8.680636,116.137074],[-8.680480,116.137138],[-8.679903,116.136789],[-8.679867,116.136707],
        [-8.681011,116.134748],[-8.681941,116.133034],[-8.682890,116.131240],[-8.683009,116.130921],[-8.682985,116.130860],
        [-8.682895,116.130896],[-8.682795,116.131026],[-8.680964,116.134491],[-8.679157,116.137687],[-8.679079,116.137804],
        [-8.678994,116.137839],[-8.677752,116.137437],[-8.676355,116.137054],[-8.675910,116.136876],[-8.675285,116.136539],
        [-8.673799,116.135888],[-8.673657,116.135777],[-8.673460,116.135419],[-8.673122,116.135089],[-8.672873,116.134925],
        [-8.670643,116.134051],[-8.667688,116.132714],[-8.666533,116.132095],[-8.666433,116.132140],[-8.668169,116.132988],
        [-8.669095,116.133374],[-8.670239,116.133930],[-8.671658,116.134470],[-8.672846,116.134984],[-8.673181,116.135227],
        [-8.673455,116.135538],[-8.673631,116.135864],[-8.673775,116.135956],[-8.674967,116.136441],[-8.676254,116.137075],
        [-8.677910,116.137532],[-8.679180,116.137941],[-8.679316,116.137812],[-8.679999,116.136519],[-8.681090,116.134660],
        [-8.682837,116.131382],[-8.683014,116.130950],[-8.682986,116.130882],[-8.682882,116.130928],[-8.682802,116.131037],
        [-8.680915,116.134568],[-8.679130,116.137717],[-8.679067,116.137786],[-8.678977,116.137802],[-8.678325,116.137598],
        [-8.679059,116.137889],[-8.679235,116.137912],[-8.679373,116.137780],[-8.679636,116.137189],[-8.679845,116.136862],
        [-8.679990,116.136823],[-8.680124,116.136894]
      ],
      night: [
        [-8.680844,116.136807],[-8.680631,116.137087],[-8.680527,116.137112],[-8.679947,116.136841],[-8.679875,116.136769],
        [-8.682054,116.132891],[-8.682979,116.131152],[-8.683246,116.130544],[-8.683932,116.129203],[-8.684802,116.127653],
        [-8.685274,116.126300],[-8.686311,116.124103],[-8.686341,116.123969],[-8.686256,116.123900],[-8.685975,116.123855],
        [-8.683609,116.124234],[-8.682778,116.124421],[-8.682888,116.125031],[-8.682574,116.125969],[-8.682652,116.126039],
        [-8.683919,116.126611],[-8.683987,116.126543],[-8.684095,116.126289],[-8.684636,116.124869],[-8.684588,116.124119],
        [-8.686028,116.123876],[-8.686220,116.123890],[-8.686328,116.124010],[-8.685096,116.126676],[-8.684710,116.127707],
        [-8.683460,116.130051],[-8.682881,116.130966],[-8.681064,116.134369],[-8.679703,116.136747],[-8.679148,116.137901],
        [-8.679223,116.137930],[-8.679320,116.137843],[-8.679775,116.136972],[-8.679918,116.136818],[-8.680007,116.136830],
        [-8.681137,116.137441],[-8.681167,116.137430],[-8.681138,116.137355]
      ]
    };

    if(!window.L){ console.warn('Leaflet not loaded'); return; }

    const map = L.map('route-map-leaflet', {
      center: TIKUM,
      zoom: 15,
      zoomControl: true,
      scrollWheelZoom: false
    });

    const tileLayers = {
      dark: L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
        attribution:'&copy; <a href="https://www.openstreetmap.org/copyright">OSM</a> &copy; <a href="https://carto.com/attributions">CARTO</a>',
        subdomains:'abcd', maxZoom:19
      }),
      street: L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution:'&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
        maxZoom:19
      }),
      satellite: L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        attribution:'Tiles &copy; Esri &mdash; Source: Esri, Maxar, Earthstar Geographics, and the GIS User Community',
        maxZoom:19
      }),
      terrain: L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
        attribution:'Map data: &copy; <a href="https://www.openstreetmap.org/copyright">OSM</a>, SRTM | &copy; <a href="https://opentopomap.org">OpenTopoMap</a>',
        maxZoom:17
      })
    };
    let currentTile = tileLayers.dark.addTo(map);

    const polyGlow = {
      evening: L.polyline(routes.evening, {color:'rgba(59,111,232,1)', weight:14, opacity:.28, lineCap:'round', lineJoin:'round'}),
      night:   L.polyline(routes.night,   {color:'rgba(59,111,232,1)', weight:14, opacity:.28, lineCap:'round', lineJoin:'round'})
    };
    const polyLine = {
      evening: L.polyline(routes.evening, {color:'rgba(74,127,255,1)', weight:3.5, opacity:1, lineCap:'round', lineJoin:'round'}),
      night:   L.polyline(routes.night,   {color:'rgba(74,127,255,1)', weight:3.5, opacity:1, lineCap:'round', lineJoin:'round'})
    };

    const startIcon = L.divIcon({className:'', html:'<div class="runger-pin start"></div>', iconSize:[14,14], iconAnchor:[7,7]});
    const endIcon   = L.divIcon({className:'', html:'<div class="runger-pin"></div>',       iconSize:[14,14], iconAnchor:[7,7]});

    const markers = {
      evening: [
        L.marker(routes.evening[0], {icon:startIcon}).bindPopup('<b>START · TIKUM</b><br>Kantor Bupati Lobar'),
        L.marker(routes.evening[Math.floor(routes.evening.length/2)], {icon:endIcon}).bindPopup('<b>FAR POINT</b>')
      ],
      night: [
        L.marker(routes.night[0], {icon:startIcon}).bindPopup('<b>START · TIKUM</b><br>Kantor Bupati Lobar'),
        L.marker(routes.night[Math.floor(routes.night.length/2)], {icon:endIcon}).bindPopup('<b>FAR POINT</b>')
      ]
    };

    function showRoute(rg){
      Object.keys(polyLine).forEach(k=>{
        map.removeLayer(polyGlow[k]); map.removeLayer(polyLine[k]);
        markers[k].forEach(m=>map.removeLayer(m));
      });
      polyGlow[rg].addTo(map); polyLine[rg].addTo(map);
      markers[rg].forEach(m=>m.addTo(map));
      map.fitBounds(polyLine[rg].getBounds(), {padding:[28,28]});
    }
    showRoute('evening');

    tabs.forEach(t=>t.addEventListener('click',()=>{
      const r = t.dataset.rg;
      tabs.forEach(x=>x.classList.toggle('active', x===t));
      const m = meta[r];
      document.getElementById('rg-title').textContent = m.title;
      document.getElementById('rg-sub').textContent = m.sub;
      document.getElementById('rg-km').innerHTML = m.km+'<small style="font-size:18px">km</small>';
      document.getElementById('rg-gmaps').href = m.gmaps;
      showRoute(r);
    }));

    const layerBtns = document.querySelectorAll('.map-layer-btn');
    layerBtns.forEach(b=>b.addEventListener('click',()=>{
      const k = b.dataset.layer;
      if(!tileLayers[k]) return;
      layerBtns.forEach(x=>x.classList.toggle('active', x===b));
      map.removeLayer(currentTile);
      currentTile = tileLayers[k].addTo(map);
    }));

    window.addEventListener('resize', ()=>map.invalidateSize());
  })();

  // Gallery lightbox + slideshow
  (function(){
    const cells = document.querySelectorAll('.gallery-strip .cell.real');
    const lb = document.getElementById('lightbox');
    if(!cells.length || !lb) return;

    const slides = Array.from(cells).map(cell => {
      const m = getComputedStyle(cell).backgroundImage.match(/url\(["']?(.+?)["']?\)/);
      return {
        src: m ? m[1] : '',
        tag: (cell.querySelector('.tag')?.textContent || '').trim().replace(/^●\s*/, ''),
        cap: (cell.querySelector('.cap')?.textContent || '').trim()
      };
    });

    const lbImg = document.getElementById('lb-img');
    const lbTag = document.getElementById('lb-tag');
    const lbCap = document.getElementById('lb-cap');
    const lbNum = document.getElementById('lb-num');
    const lbPlay = document.getElementById('lb-play');
    document.getElementById('lb-total').textContent = slides.length;

    let idx = 0;
    let playTimer = null;
    const SLIDE_MS = 3500;

    function show(i){
      idx = (i + slides.length) % slides.length;
      const s = slides[idx];
      lbImg.classList.add('loading');
      const tmp = new Image();
      tmp.onload = () => { lbImg.src = s.src; lbImg.classList.remove('loading'); };
      tmp.onerror = () => lbImg.classList.remove('loading');
      tmp.src = s.src;
      lbTag.textContent = s.tag;
      lbCap.textContent = s.cap;
      lbNum.textContent = idx + 1;
    }

    function startPlay(){
      lbPlay.textContent = '❚❚';
      lbPlay.classList.add('playing');
      lbPlay.setAttribute('aria-label', 'Jeda slideshow');
      playTimer = setInterval(()=>show(idx+1), SLIDE_MS);
    }
    function stopPlay(){
      lbPlay.textContent = '▶';
      lbPlay.classList.remove('playing');
      lbPlay.setAttribute('aria-label', 'Putar slideshow');
      if(playTimer){ clearInterval(playTimer); playTimer = null; }
    }
    function togglePlay(){ playTimer ? stopPlay() : startPlay(); }

    function open(i){
      show(i);
      lb.classList.add('active');
      lb.setAttribute('aria-hidden', 'false');
      document.body.classList.add('lightbox-open');
    }
    function close(){
      stopPlay();
      lb.classList.remove('active');
      lb.setAttribute('aria-hidden', 'true');
      document.body.classList.remove('lightbox-open');
    }

    cells.forEach((c, i) => c.addEventListener('click', () => open(i)));
    document.getElementById('lb-prev').addEventListener('click', ()=>show(idx-1));
    document.getElementById('lb-next').addEventListener('click', ()=>show(idx+1));
    document.getElementById('lb-close').addEventListener('click', close);
    lbPlay.addEventListener('click', togglePlay);
    lb.addEventListener('click', e => { if(e.target === lb) close(); });

    document.addEventListener('keydown', e => {
      if(!lb.classList.contains('active')) return;
      if(e.key === 'Escape') close();
      else if(e.key === 'ArrowLeft') show(idx-1);
      else if(e.key === 'ArrowRight') show(idx+1);
      else if(e.key === ' '){ e.preventDefault(); togglePlay(); }
    });

    // Touch swipe
    let touchX = null;
    lb.addEventListener('touchstart', e => { touchX = e.touches[0].clientX; }, {passive:true});
    lb.addEventListener('touchend', e => {
      if(touchX === null) return;
      const dx = e.changedTouches[0].clientX - touchX;
      if(Math.abs(dx) > 50) show(idx + (dx < 0 ? 1 : -1));
      touchX = null;
    }, {passive:true});
  })();
</script>

</body>
</html>
