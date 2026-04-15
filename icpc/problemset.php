<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Practice Contest — ICPC Style</title>
<link rel="icon" type="image/png" href="/img/icono.png">
<link rel="apple-touch-icon" href="/img/icono.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=Space+Mono:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
<style>
:root {
  --bg:      #080a0f;
  --bg1:     #0d1117;
  --bg2:     #111620;
  --bg3:     #1e2736;
  --border:  rgba(74,240,160,0.08);
  --border2: rgba(74,240,160,0.18);
  --text:    #e8edf5;
  --muted:   #5a6a82;
  --dim:     #2a3648;
  --green:   #4af0a0;
  --green-d: rgba(74,240,160,0.10);
  --purple:  #a78bfa;
  --purple-d:rgba(167,139,250,0.10);
  --amber:   #fbbf24;
  --amber-d: rgba(251,191,36,0.10);
  --coral:   #ff6b35;
  --coral-d: rgba(255,107,53,0.10);
  --ff-head: 'Syne', sans-serif;
  --ff-body: 'Space Mono', monospace;
  --ff-mono: 'Space Mono', monospace;
  --r:  8px;
  --rsm: 4px;

  /* reading area — ligeramente más tibio para lectura larga */
  --read-bg:   #0b0f18;
  --read-text: #dde0ec;
  --read-muted:#6b7494;
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{
  background:var(--bg);
  color:var(--text);
  font-family:var(--ff-body);
  font-size:15px;
  line-height:1.75;
  overflow-x:hidden;
  min-height:100vh;
}
body::after{
  content:'';
  position:fixed;inset:0;pointer-events:none;z-index:999;
  background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.03'/%3E%3C/svg%3E");
}

/* ══ COVER ══════════════════════════════════════════ */
#cover{
  min-height:100vh;
  display:grid;
  grid-template-rows:auto 1fr auto;
  position:relative;
  overflow:hidden;
}
#cover::before{
  content:'';position:absolute;top:-200px;left:-200px;
  width:700px;height:700px;
  background:radial-gradient(circle,rgba(45,254,154,0.07) 0%,transparent 70%);
  pointer-events:none;
}
#cover::after{
  content:'';position:absolute;bottom:-100px;right:-100px;
  width:500px;height:500px;
  background:radial-gradient(circle,rgba(167,139,250,0.06) 0%,transparent 70%);
  pointer-events:none;
}
.cover-nav{
  border-bottom:1px solid var(--border);
  position:sticky; top:0; z-index:100;
  background:rgba(8,10,15,0.85);
  backdrop-filter:blur(12px);
}
.cover-nav-inner{
  display:flex;align-items:center;justify-content:space-between;
  padding:18px 48px;
  max-width:1280px;margin:0 auto;width:100%;
  gap:24px; flex-wrap:wrap;
}
.cover-nav .nav-logo{
  display:flex;align-items:center;gap:10px;
  font-family:'Syne',sans-serif;font-weight:800;
  font-size:1.25rem;color:var(--text);letter-spacing:0.02em;
  text-decoration:none;
}
.cover-nav .nav-logo img{width:28px;height:28px;border-radius:6px}
.cover-nav .nav-logo .dot{color:var(--green)}
.cover-nav .nav-links{display:flex;gap:24px;flex-wrap:wrap;list-style:none}
.cover-nav .nav-links a{
  font-family:'Space Mono',monospace;
  font-size:0.78rem;color:var(--muted);text-decoration:none;
  letter-spacing:0.08em;text-transform:uppercase;
  transition:color .2s;
}
.cover-nav .nav-links a:hover{color:var(--green)}
.cover-nav .nav-links a.current{color:var(--green)}
.cover-nav .meta-tag{font-family:'Space Mono',monospace;font-size:11px;color:var(--muted)}
@media (max-width: 900px){
  .cover-nav-inner{padding:14px 20px}
  .cover-nav .nav-links{gap:14px}
  .cover-nav .nav-links a{font-size:0.7rem;letter-spacing:0.04em}
}
.cover-hero{
  display:flex;flex-direction:column;justify-content:center;align-items:center;
  position:relative;z-index:2;padding:0;
}
.cover-hero-inner{
  display:flex;flex-direction:column;align-items:flex-start;
  padding:140px 48px 60px;
  max-width:1280px;width:100%;
}
.cover-eyebrow{
  font-family:var(--ff-mono);font-size:11px;color:var(--green);letter-spacing:.16em;text-transform:uppercase;
  margin-bottom:20px;display:flex;align-items:center;gap:12px;
}
.cover-eyebrow::before{content:'';display:block;width:28px;height:1px;background:var(--green)}
.cover-hero h1{
  font-family:var(--ff-head);font-size:clamp(52px,8vw,96px);font-weight:800;
  letter-spacing:-.03em;line-height:.92;margin-bottom:32px;
}
.cover-hero h1 .accent{color:var(--green)}
.cover-desc{font-size:16px;color:var(--muted);max-width:480px;margin-bottom:48px;line-height:1.65}
.cover-stats{
  display:flex;flex-wrap:wrap;gap:0;border:1px solid var(--border2);border-radius:var(--r);overflow:hidden;margin-bottom:48px;
}

.back-btn {
  display: flex;
  align-items: center;
  gap: 6px;
  font-family: var(--font-mono);
  font-size: 12px;
  color: var(--muted);
  text-decoration: none;
  letter-spacing: 0.04em;
  transition: color .2s;
}
.back-btn:hover { color: var(--text); }

.cstat{padding:18px 28px;border-right:1px solid var(--border);flex-shrink:0}
.cstat:last-child{border-right:none}
.cstat-val{font-family:var(--ff-mono);font-size:20px;font-weight:600;color:var(--text)}
.cstat-label{font-family:var(--ff-mono);font-size:10px;color:var(--dim);letter-spacing:.08em;text-transform:uppercase;margin-top:2px}
.cover-problems{display:grid;grid-template-columns:repeat(4,1fr);gap:8px;width:100%;max-width:680px}
.prob-card{
  background:var(--bg1);border:1px solid var(--border);border-radius:var(--rsm);
  padding:14px 16px;cursor:pointer;
  transition:border-color .2s,background .2s,transform .15s;
}
.prob-card:hover{border-color:var(--border2);background:var(--bg2);transform:translateY(-2px)}
.prob-card .letter{font-family:var(--ff-head);font-size:26px;font-weight:800;line-height:1;margin-bottom:4px}
.prob-card .ptitle{font-size:11px;color:var(--muted);line-height:1.3;margin-bottom:8px}
.diff-pill{display:inline-flex;align-items:center;gap:5px;font-family:var(--ff-mono);font-size:10px;padding:2px 8px;border-radius:20px}
.d-easy  {background:var(--green-d);color:var(--green)}
.d-med   {background:var(--amber-d);color:var(--amber)}
.d-hard  {background:var(--coral-d);color:var(--coral)}
.d-vhard {background:var(--purple-d);color:var(--purple)}
.cA .letter{color:var(--green)} .cB .letter{color:var(--green)}
.cC .letter{color:var(--amber)} .cD .letter{color:var(--amber)} .cE .letter{color:var(--amber)}
.cF .letter{color:var(--coral)} .cG .letter{color:var(--coral)}
.cH .letter{color:var(--purple)}
.enter-btn{
  display:inline-flex;align-items:center;gap:10px;
  background:var(--green);color:var(--bg);
  font-family:var(--ff-mono);font-size:12px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;
  padding:14px 28px;border:none;border-radius:var(--rsm);cursor:pointer;
  transition:opacity .2s,transform .15s;margin-bottom:48px;
}
.enter-btn:hover{opacity:.88;transform:translateY(-1px)}
.cover-footer{
  border-top:1px solid var(--border);
  position:relative;z-index:2;
}
.cover-footer-inner{
  padding:24px 48px;
  display:flex;align-items:center;justify-content:space-between;
  max-width:1280px;margin:0 auto;width:100%;
}
.cover-footer span{font-family:var(--ff-mono);font-size:11px;color:var(--dim)}

/* ══ VIEWER ═════════════════════════════════════════ */
#viewer{display:none;min-height:100vh;background:var(--read-bg)}

.toolbar{
  position:sticky;top:0;z-index:100;
  background:rgba(8,12,24,0.95);backdrop-filter:blur(12px);
  border-bottom:1px solid var(--border);
  display:flex;align-items:center;justify-content:space-between;
  padding:0 36px;height:52px;
}
.tb-left{display:flex;align-items:center;gap:6px}
.tb-btn{
  background:transparent;border:1px solid var(--border2);color:var(--muted);
  font-family:var(--ff-mono);font-size:11px;padding:5px 14px;border-radius:var(--rsm);
  cursor:pointer;transition:border-color .2s,color .2s;letter-spacing:.04em;
}
.tb-btn:hover{border-color:var(--border2);color:var(--text)}
.tb-btn:disabled{opacity:.2;cursor:default}
.tb-counter{font-family:var(--ff-mono);font-size:13px;color:var(--green);min-width:56px;text-align:center;font-weight:600}
.tb-right{font-family:var(--ff-mono);font-size:11px;color:var(--dim);letter-spacing:.06em}

/* ══ PROBLEM PAGE ════════════════════════════════════
   Layout: narrow sidebar LEFT (letter + meta) + wide reading column + narrow examples RIGHT
   The reading column is the star — everything else is quiet
═══════════════════════════════════════════════════ */
.problem-page{display:none}
.problem-page.active{display:block}

.prob-layout{
  display:grid;
  grid-template-columns:180px 1fr 300px;
  min-height:calc(100vh - 52px);
}

/* ── LEFT: identity strip ── */
.prob-id{
  padding:48px 0 48px 40px;
  border-right:1px solid var(--border);
  display:flex;flex-direction:column;
  gap:20px;
  position:sticky;top:52px;
  height:calc(100vh - 52px);
  overflow:hidden;
}
.big-letter{
  font-family:var(--ff-head);
  font-size:80px;
  font-weight:800;
  line-height:1;
  letter-spacing:-.04em;
}
.prob-meta-stack{display:flex;flex-direction:column;gap:8px}
.meta-line{
  font-family:var(--ff-mono);font-size:10px;color:var(--dim);
  letter-spacing:.06em;text-transform:uppercase;
  display:flex;align-items:center;gap:6px;
}
.meta-line .val{color:var(--muted)}

.prob-tags-vert{display:flex;flex-direction:column;gap:5px;margin-top:8px}
.vtag{
  font-family:var(--ff-mono);font-size:10px;
  color:var(--dim);border:1px solid var(--border);
  padding:3px 10px;border-radius:var(--rsm);
  letter-spacing:.03em;display:inline-block;
}

/* ── CENTER: reading column ── */
.prob-read{
  padding:64px 72px 100px 64px;
  max-width:none;
}

/* Title */
.prob-title{
  font-family:var(--ff-head);
  font-size:30px;
  font-weight:700;
  letter-spacing:-.02em;
  line-height:1.15;
  color:var(--read-text);
  margin-bottom:36px;
  padding-bottom:28px;
  border-bottom:1px solid var(--border);
}

/* Body text — the most important thing */
.prob-read p{
  font-size:16px;
  line-height:1.85;
  color:var(--read-text);
  margin-bottom:18px;
  font-weight:300;
  max-width:64ch; /* optimal reading width */
}
.prob-read p em{
  font-style:italic;
  color:#a9b0cc;
  font-weight:400;
}
.prob-read p code{
  font-family:var(--ff-mono);
  font-size:13.5px;
  color:var(--green);
  background:rgba(45,254,154,0.07);
  padding:1px 6px;
  border-radius:4px;
  font-style:normal;
}
.prob-read sup{
  font-size:11px;
  vertical-align:super;
  line-height:0;
}

/* Section heads — clean, not loud */
.sec{
  font-family:var(--ff-mono);
  font-size:11px;
  letter-spacing:.14em;
  text-transform:uppercase;
  color:var(--read-muted);
  margin:40px 0 16px;
}

/* ── RIGHT: examples + constraints ── */
.prob-aside{
  padding:48px 36px 80px;
  border-left:1px solid var(--border);
  background:var(--bg1);
  display:flex;flex-direction:column;gap:32px;
}

.aside-block{}
.aside-label{
  font-family:var(--ff-mono);font-size:10px;
  letter-spacing:.12em;text-transform:uppercase;
  color:var(--dim);margin-bottom:12px;
}

/* Constraints grid */
.cg{display:grid;grid-template-columns:1fr 1fr;gap:6px}
.cg-item{
  background:var(--bg2);border:1px solid var(--border);
  border-radius:var(--rsm);padding:10px 12px;
}
.cg-val{font-family:var(--ff-mono);font-size:13px;font-weight:600;color:var(--text);margin-bottom:2px}
.cg-key{font-family:var(--ff-mono);font-size:9px;color:var(--dim);text-transform:uppercase;letter-spacing:.06em}

/* Examples */
.ex-wrap{display:flex;flex-direction:column;gap:12px}
.ex-num{font-family:var(--ff-mono);font-size:10px;color:var(--dim);letter-spacing:.06em;margin-bottom:6px}
.ex-row{display:grid;grid-template-columns:1fr 1fr;gap:6px}
.ex-col{}
.ex-col-label{font-family:var(--ff-mono);font-size:10px;color:var(--dim);margin-bottom:4px;letter-spacing:.05em}
.ex-code{
  background:var(--bg);
  border:1px solid var(--border);
  border-radius:var(--rsm);
  font-family:var(--ff-mono);font-size:12px;
  color:#c8cce0;
  padding:10px 12px;
  white-space:pre;line-height:1.65;
  min-height:44px;
}

@media(max-width:1100px){
  .prob-layout{grid-template-columns:1fr 280px}
  .prob-id{display:none}
  .prob-read{padding:48px 48px 80px}
}
@media(max-width:760px){
  .prob-layout{grid-template-columns:1fr}
  .prob-aside{border-left:none;border-top:1px solid var(--border)}
  .prob-read{padding:36px 24px 60px}
  .cover-problems{grid-template-columns:repeat(2,1fr)}
  .cover-hero-inner{padding:110px 24px 40px}
  .cover-nav-inner,.cover-footer-inner{padding:20px 24px}
  .cover-footer-inner{flex-direction:column;align-items:flex-start;gap:8px}
  .cover-stats{width:100%}
  .cstat{flex:1 1 auto;min-width:calc(50% - 1px)}
  .cstat:nth-child(2){border-right:none}
  .cstat:nth-child(3){border-top:1px solid var(--border)}
  .cstat:nth-child(4){border-top:1px solid var(--border)}
  .cover-desc{max-width:100%}
}
@media(max-width:480px){
  .cover-problems{grid-template-columns:repeat(2,1fr)}
  .cover-hero h1{font-size:clamp(40px,14vw,72px)}
  .cover-hero-inner{padding:96px 20px 32px}
  .cover-nav-inner,.cover-footer-inner{padding:16px 20px}
  .cstat{flex:1 1 50%}
  .tb-right{display:none}
  .toolbar{padding:0 16px}
}
</style>
<style>
  /* Global nav styles (bare <nav> from partial) */
  nav {
    position: fixed; top: 0; left: 0; right: 0; z-index: 100;
    display: flex; align-items: center; justify-content: space-between;
    padding: 18px 48px;
    background: rgba(8,10,15,0.85);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid var(--line, #27272a);
  }
  nav .nav-logo {
    display: flex; align-items: center; gap: 10px;
    font-family: 'Syne', sans-serif; font-weight: 800;
    font-size: 1.25rem; color: var(--fg, #e8edf5); letter-spacing: 0.02em;
    text-decoration: none;
  }
  nav .nav-logo span { color: var(--green, #4af0a0); }
  nav .nav-links { display: flex; gap: 24px; flex-wrap: wrap; list-style: none; margin: 0; padding: 0; }
  nav .nav-links a {
    font-family: 'Space Mono', monospace;
    font-size: 0.78rem; color: var(--muted, #71717a); text-decoration: none;
    letter-spacing: 0.08em; text-transform: uppercase;
    transition: color .2s;
  }
  nav .nav-links a:hover { color: var(--green, #4af0a0); }
  @media (max-width: 900px) {
    nav { padding: 14px 20px; }
    nav .nav-links { gap: 14px; }
    nav .nav-links a { font-size: 0.7rem; letter-spacing: 0.04em; }
  }

  /* Global nav burger + global footer (partials) */
  #nav-toggle { display: none; }
  .nav-burger {
    display: none; width: 40px; height: 40px; cursor: pointer; position: relative;
    border: 1px solid var(--line, #27272a); border-radius: 6px; background: rgba(17,22,32,0.6);
  }
  .nav-burger span,
  .nav-burger span::before,
  .nav-burger span::after {
    content: ''; position: absolute; left: 10px; right: 10px; height: 2px;
    background: var(--green, #4af0a0); border-radius: 2px;
    transition: transform .25s, opacity .25s, top .25s;
  }
  .nav-burger span { top: 50%; transform: translateY(-50%); }
  .nav-burger span::before { top: -8px; }
  .nav-burger span::after  { top:  8px; }
  #nav-toggle:checked ~ .nav-burger span { background: transparent; }
  #nav-toggle:checked ~ .nav-burger span::before { top: 0; transform: rotate(45deg); }
  #nav-toggle:checked ~ .nav-burger span::after  { top: 0; transform: rotate(-45deg); }
  @media (max-width: 720px) {
    nav { flex-wrap: wrap; }
    .nav-burger { display: block; order: 2; }
    .nav-links {
      order: 3; flex-basis: 100%;
      display: none !important; flex-direction: column; gap: 4px;
      margin-top: 14px; padding: 14px 0 4px;
      border-top: 1px solid var(--line, #27272a);
    }
    #nav-toggle:checked ~ .nav-links { display: flex !important; }
    .nav-links a { display: block; padding: 10px 8px; font-size: .85rem; }
  }

  footer.site-footer {
    display: block; padding: 32px 48px 24px;
    border-top: 1px solid rgba(74,240,160,0.08);
    color: var(--muted, #71717a); font-size: .82rem;
    position: relative; z-index: 2;
  }
  .site-footer .footer-inner {
    display: flex; justify-content: space-between; align-items: flex-start;
    gap: 24px; flex-wrap: wrap; max-width: 1200px; margin: 0 auto;
  }
  .site-footer .footer-brand .footer-name { font-weight: 600; letter-spacing: .02em; }
  .site-footer .footer-brand .footer-desc { color: var(--muted, #71717a); font-size: .78rem; margin-top: 4px; }
  .site-footer .footer-links { display: flex; gap: 18px; align-items: center; flex-wrap: wrap; }
  .site-footer .footer-link,
  .site-footer .footer-email {
    color: var(--muted, #71717a); background: transparent; border: 0; padding: 4px 2px;
    font: inherit; cursor: pointer; letter-spacing: .02em;
    border-bottom: 1px dashed transparent; transition: color .2s, border-color .2s;
  }
  .site-footer .footer-link:hover,
  .site-footer .footer-email:hover,
  .site-footer .footer-email:focus-visible {
    color: var(--green, #4af0a0); border-bottom-color: var(--green, #4af0a0); outline: none;
  }
  .site-footer .footer-email.copied { color: var(--green, #4af0a0); border-bottom-color: var(--green, #4af0a0); }
  .site-footer .footer-copy {
    max-width: 1200px; margin: 18px auto 0; font-size: .72rem;
    color: var(--muted, #71717a); opacity: .7; text-align: center;
  }
  .foot-accent { color: var(--green, #4af0a0); }
  @media (max-width: 720px) {
    footer.site-footer { padding: 24px 20px; }
    .site-footer .footer-inner { flex-direction: column; align-items: flex-start; gap: 14px; }
  }
</style>
</head>
<body>

<!-- ════════════════ COVER ════════════════ -->
<div id="cover">
  <?php require __DIR__ . '/../includes/nav.php'; ?>

  <div class="cover-hero">
    <div class="cover-hero-inner">
    <div class="cover-eyebrow">competitive programming</div>
    <h1>Practice<br><span class="accent">Problem</span><br>Set</h1>
    <p class="cover-desc">8 original problems in ICPC format. Mixed topics, calibrated difficulty. Standard input / standard output.</p>
    <div class="cover-stats">
      <div class="cstat"><div class="cstat-val">8</div><div class="cstat-label">problems</div></div>
      <div class="cstat"><div class="cstat-val">5h</div><div class="cstat-label">time limit</div></div>
      <div class="cstat"><div class="cstat-val">A–H</div><div class="cstat-label">range</div></div>
      <div class="cstat"><div class="cstat-val">C++</div><div class="cstat-label">primary lang</div></div>
    </div>
    <button class="enter-btn" onclick="openViewer(0)">
      Open Problem Set
      <svg width="14" height="14" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 7h10M7 2l5 5-5 5"/></svg>
    </button>
    <div class="cover-problems">
      <div class="prob-card cA" onclick="openViewer(0)"><div class="letter">A</div><div class="ptitle">Scoreboard Math</div><span class="diff-pill d-easy">● easy</span></div>
      <div class="prob-card cB" onclick="openViewer(1)"><div class="letter">B</div><div class="ptitle">Bracket Balance</div><span class="diff-pill d-easy">● easy</span></div>
      <div class="prob-card cC" onclick="openViewer(2)"><div class="letter">C</div><div class="ptitle">Flood Season</div><span class="diff-pill d-med">● medium</span></div>
      <div class="prob-card cD" onclick="openViewer(3)"><div class="letter">D</div><div class="ptitle">Bus Network</div><span class="diff-pill d-med">● medium</span></div>
      <div class="prob-card cE" onclick="openViewer(4)"><div class="letter">E</div><div class="ptitle">Tile Painter</div><span class="diff-pill d-med">● medium</span></div>
      <div class="prob-card cF" onclick="openViewer(5)"><div class="letter">F</div><div class="ptitle">Bridge Roads</div><span class="diff-pill d-hard">● hard</span></div>
      <div class="prob-card cG" onclick="openViewer(6)"><div class="letter">G</div><div class="ptitle">Modular Locks</div><span class="diff-pill d-hard">● hard</span></div>
      <div class="prob-card cH" onclick="openViewer(7)"><div class="letter">H</div><div class="ptitle">Stone Game</div><span class="diff-pill d-vhard">● very hard</span></div>
    </div>
    </div><!-- /cover-hero-inner -->
  </div><!-- /cover-hero -->

  <?php require __DIR__ . '/../includes/footer.php'; ?>
</div>

<!-- ════════════════ VIEWER ════════════════ -->
<div id="viewer">
  <div class="toolbar">
    <div class="tb-left">
      <button class="tb-btn" onclick="goToCover()">← cover</button>
      <button class="tb-btn" id="btn-prev" onclick="navigate(-1)">prev</button>
      <button class="tb-btn" id="btn-next" onclick="navigate(1)">next</button>
    </div>
    <div class="tb-counter" id="counter">A</div>
    <div class="tb-right">practice_contest_2025</div>
  </div>

<!-- ══════════════════════════════════
     A — Scoreboard Math
══════════════════════════════════ -->
<div class="problem-page" id="p0">
<div class="prob-layout">

  <div class="prob-id">
    <div class="big-letter" style="color:var(--green)">A</div>
    <span class="diff-pill d-easy" style="display:inline-flex;width:fit-content">● easy</span>
    <div class="prob-meta-stack">
      <div class="meta-line">time <span class="val">1 s</span></div>
      <div class="meta-line">mem <span class="val">256 MB</span></div>
      <div class="meta-line">lang <span class="val">C++ / Java / py</span></div>
    </div>
    <div class="prob-tags-vert">
      <span class="vtag">simulation</span>
      <span class="vtag">maps</span>
      <span class="vtag">implementation</span>
    </div>
  </div>

  <div class="prob-read">
    <div class="prob-title">Scoreboard Math</div>

    <p>At the ICPC Latin America Regional, teams are ranked first by number of problems solved (descending), then by total penalty time (ascending). The penalty for a solved problem equals the submission time in minutes from the contest start, plus 20 penalty minutes for each wrong attempt submitted <em>before</em> the accepted submission. Problems that are never accepted incur no penalty at all.</p>

    <p>You are given the complete submission log of a single team. Each entry records the problem letter, the submission time in minutes, and the verdict: <code>AC</code> for accepted or <code>WA</code> for wrong answer. For each problem, only the first <code>AC</code> matters — all submissions after an accepted one for that same problem are ignored.</p>

    <p>Compute the number of problems solved and the total penalty for this team.</p>

    <div class="sec">Input</div>
    <p>The first line contains an integer <em>n</em> (1 ≤ <em>n</em> ≤ 200), the total number of submissions. Each of the following <em>n</em> lines contains a capital letter <em>P</em> (A through L), an integer <em>t</em> (1 ≤ <em>t</em> ≤ 300), and a verdict string (<code>AC</code> or <code>WA</code>), separated by single spaces. Submissions appear in chronological order.</p>

    <div class="sec">Output</div>
    <p>Print two integers on a single line separated by a space: the number of problems solved and the total penalty.</p>
  </div>

  <div class="prob-aside">
    <div class="aside-block">
      <div class="aside-label">constraints</div>
      <div class="cg">
        <div class="cg-item"><div class="cg-val">200</div><div class="cg-key">max submissions</div></div>
        <div class="cg-item"><div class="cg-val">300</div><div class="cg-key">max time (min)</div></div>
        <div class="cg-item"><div class="cg-val">A–L</div><div class="cg-key">problems</div></div>
        <div class="cg-item"><div class="cg-val">+20</div><div class="cg-key">penalty / WA</div></div>
      </div>
    </div>
    <div class="aside-block">
      <div class="aside-label">examples</div>
      <div class="ex-wrap">
        <div>
          <div class="ex-num">example 1</div>
          <div class="ex-row">
            <div class="ex-col"><div class="ex-col-label">input</div><div class="ex-code">6
A 15 WA
A 34 AC
B 60 AC
C 90 WA
C 110 WA
C 150 AC</div></div>
            <div class="ex-col"><div class="ex-col-label">output</div><div class="ex-code">3 304</div></div>
          </div>
        </div>
        <div>
          <div class="ex-num">example 2</div>
          <div class="ex-row">
            <div class="ex-col"><div class="ex-col-label">input</div><div class="ex-code">3
A 5 WA
A 10 WA
A 15 WA</div></div>
            <div class="ex-col"><div class="ex-col-label">output</div><div class="ex-code">0 0</div></div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
</div>

<!-- ══════════════════════════════════
     B — Bracket Balance
══════════════════════════════════ -->
<div class="problem-page" id="p1">
<div class="prob-layout">

  <div class="prob-id">
    <div class="big-letter" style="color:var(--green)">B</div>
    <span class="diff-pill d-easy" style="display:inline-flex;width:fit-content">● easy</span>
    <div class="prob-meta-stack">
      <div class="meta-line">time <span class="val">1 s</span></div>
      <div class="meta-line">mem <span class="val">256 MB</span></div>
      <div class="meta-line">lang <span class="val">C++ / Java / py</span></div>
    </div>
    <div class="prob-tags-vert">
      <span class="vtag">stack</span>
      <span class="vtag">greedy</span>
      <span class="vtag">strings</span>
    </div>
  </div>

  <div class="prob-read">
    <div class="prob-title">Bracket Balance</div>

    <p>A string of brackets is called <em>balanced</em> if every opening bracket has a matching closing bracket of the same type in the correct nesting order. The three allowed bracket types are <code>()</code>, <code>[]</code>, and <code>{}</code>.</p>

    <p>Given a string consisting only of these six characters, find the minimum number of bracket characters you must <em>insert</em> anywhere in the string to make it balanced. You may not delete or replace any existing characters.</p>

    <div class="sec">Input</div>
    <p>A single line containing a non-empty string <em>s</em> of length at most 10<sup>5</sup>, consisting only of <code>(</code> <code>)</code> <code>[</code> <code>]</code> <code>{</code> <code>}</code>.</p>

    <div class="sec">Output</div>
    <p>Print a single integer: the minimum number of insertions needed.</p>
  </div>

  <div class="prob-aside">
    <div class="aside-block">
      <div class="aside-label">constraints</div>
      <div class="cg">
        <div class="cg-item"><div class="cg-val">10<sup>5</sup></div><div class="cg-key">|s| max</div></div>
        <div class="cg-item"><div class="cg-val">3</div><div class="cg-key">bracket types</div></div>
      </div>
    </div>
    <div class="aside-block">
      <div class="aside-label">examples</div>
      <div class="ex-wrap">
        <div>
          <div class="ex-num">example 1</div>
          <div class="ex-row">
            <div class="ex-col"><div class="ex-col-label">input</div><div class="ex-code">([)]</div></div>
            <div class="ex-col"><div class="ex-col-label">output</div><div class="ex-code">2</div></div>
          </div>
        </div>
        <div>
          <div class="ex-num">example 2</div>
          <div class="ex-row">
            <div class="ex-col"><div class="ex-col-label">input</div><div class="ex-code">{[()()]}</div></div>
            <div class="ex-col"><div class="ex-col-label">output</div><div class="ex-code">0</div></div>
          </div>
        </div>
        <div>
          <div class="ex-num">example 3</div>
          <div class="ex-row">
            <div class="ex-col"><div class="ex-col-label">input</div><div class="ex-code">((([</div></div>
            <div class="ex-col"><div class="ex-col-label">output</div><div class="ex-code">4</div></div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
</div>

<!-- ══════════════════════════════════
     C — Flood Season
══════════════════════════════════ -->
<div class="problem-page" id="p2">
<div class="prob-layout">

  <div class="prob-id">
    <div class="big-letter" style="color:var(--amber)">C</div>
    <span class="diff-pill d-med" style="display:inline-flex;width:fit-content">● medium</span>
    <div class="prob-meta-stack">
      <div class="meta-line">time <span class="val">2 s</span></div>
      <div class="meta-line">mem <span class="val">256 MB</span></div>
    </div>
    <div class="prob-tags-vert">
      <span class="vtag">bfs / dfs</span>
      <span class="vtag">grid</span>
      <span class="vtag">multi-source</span>
    </div>
  </div>

  <div class="prob-read">
    <div class="prob-title">Flood Season</div>

    <p>The city of Aguaverde is laid out on an <em>R × C</em> grid. Each cell has an integer elevation. During the annual flood season, water fills the lowlands up to level <em>W</em>.</p>

    <p>A cell is called <em>safe</em> if there exists a path of cells leading from it to any cell on the border of the grid, such that every cell on that path — including the cell itself — has elevation <em>strictly greater</em> than <em>W</em>. Cells that are not safe are considered <em>flooded</em>. Movement between cells is allowed in the four cardinal directions only.</p>

    <p>Given the elevation map and the water level <em>W</em>, count how many cells are flooded.</p>

    <div class="sec">Input</div>
    <p>The first line contains integers <em>R</em> and <em>C</em> (1 ≤ <em>R</em>, <em>C</em> ≤ 1000) and <em>W</em> (0 ≤ <em>W</em> ≤ 10<sup>6</sup>). Each of the following <em>R</em> lines contains <em>C</em> space-separated non-negative integers: the elevation of each cell (0 ≤ elevation ≤ 10<sup>6</sup>).</p>

    <div class="sec">Output</div>
    <p>Print a single integer: the number of flooded cells.</p>
  </div>

  <div class="prob-aside">
    <div class="aside-block">
      <div class="aside-label">constraints</div>
      <div class="cg">
        <div class="cg-item"><div class="cg-val">1000</div><div class="cg-key">R, C max</div></div>
        <div class="cg-item"><div class="cg-val">10<sup>6</sup></div><div class="cg-key">elevation max</div></div>
        <div class="cg-item"><div class="cg-val">10<sup>6</sup></div><div class="cg-key">W max</div></div>
        <div class="cg-item"><div class="cg-val">4-dir</div><div class="cg-key">movement</div></div>
      </div>
    </div>
    <div class="aside-block">
      <div class="aside-label">examples</div>
      <div class="ex-wrap">
        <div>
          <div class="ex-num">example 1</div>
          <div class="ex-row">
            <div class="ex-col"><div class="ex-col-label">input</div><div class="ex-code">4 5 3
5 5 5 5 5
5 1 2 1 5
5 1 3 1 5
5 5 5 5 5</div></div>
            <div class="ex-col"><div class="ex-col-label">output</div><div class="ex-code">5</div></div>
          </div>
        </div>
        <div>
          <div class="ex-num">example 2</div>
          <div class="ex-row">
            <div class="ex-col"><div class="ex-col-label">input</div><div class="ex-code">3 3 2
1 1 1
1 5 1
1 1 1</div></div>
            <div class="ex-col"><div class="ex-col-label">output</div><div class="ex-code">8</div></div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
</div>

<!-- ══════════════════════════════════
     D — Bus Network
══════════════════════════════════ -->
<div class="problem-page" id="p3">
<div class="prob-layout">

  <div class="prob-id">
    <div class="big-letter" style="color:var(--amber)">D</div>
    <span class="diff-pill d-med" style="display:inline-flex;width:fit-content">● medium</span>
    <div class="prob-meta-stack">
      <div class="meta-line">time <span class="val">2 s</span></div>
      <div class="meta-line">mem <span class="val">256 MB</span></div>
    </div>
    <div class="prob-tags-vert">
      <span class="vtag">dijkstra</span>
      <span class="vtag">shortest path</span>
      <span class="vtag">graphs</span>
    </div>
  </div>

  <div class="prob-read">
    <div class="prob-title">Bus Network</div>

    <p>The city of Metrolandia has <em>N</em> stops and <em>M</em> bidirectional bus lines, each connecting two stops with a travel time in minutes. Some stops are designated <em>transfer hubs</em>; the rest are regular stops.</p>

    <p>Every time you use a regular stop as an <em>intermediate</em> stop — meaning you arrive at it and then depart from it — you must pay a transfer fee of <em>F</em> additional minutes. Passing through a hub costs nothing extra. The fee applies only at intermediate stops, not at your origin or destination.</p>

    <p>Find the minimum total travel time (including all fees) from stop <em>S</em> to stop <em>T</em>.</p>

    <div class="sec">Input</div>
    <p>The first line contains integers <em>N</em>, <em>M</em>, <em>F</em>, <em>S</em>, <em>T</em> (2 ≤ <em>N</em> ≤ 10<sup>5</sup>, 1 ≤ <em>M</em> ≤ 3·10<sup>5</sup>, 0 ≤ <em>F</em> ≤ 10<sup>4</sup>, 1 ≤ <em>S</em>, <em>T</em> ≤ <em>N</em>, <em>S</em> ≠ <em>T</em>). The second line contains an integer <em>H</em> (0 ≤ <em>H</em> ≤ <em>N</em>) followed by <em>H</em> space-separated hub stop indices. Each of the next <em>M</em> lines contains three integers <em>u</em>, <em>v</em>, <em>w</em> (1 ≤ <em>u</em>, <em>v</em> ≤ <em>N</em>, 1 ≤ <em>w</em> ≤ 10<sup>4</sup>).</p>

    <div class="sec">Output</div>
    <p>Print the minimum travel time. If no path exists from <em>S</em> to <em>T</em>, print <code>-1</code>.</p>
  </div>

  <div class="prob-aside">
    <div class="aside-block">
      <div class="aside-label">constraints</div>
      <div class="cg">
        <div class="cg-item"><div class="cg-val">10<sup>5</sup></div><div class="cg-key">N stops</div></div>
        <div class="cg-item"><div class="cg-val">3·10<sup>5</sup></div><div class="cg-key">M edges</div></div>
        <div class="cg-item"><div class="cg-val">10<sup>4</sup></div><div class="cg-key">F, w max</div></div>
        <div class="cg-item"><div class="cg-val">N</div><div class="cg-key">hubs max</div></div>
      </div>
    </div>
    <div class="aside-block">
      <div class="aside-label">examples</div>
      <div class="ex-wrap">
        <div>
          <div class="ex-num">example 1</div>
          <div class="ex-row">
            <div class="ex-col"><div class="ex-col-label">input</div><div class="ex-code">5 5 10 1 5
1 3
1 2 4
2 3 3
3 4 2
4 5 6
1 5 20</div></div>
            <div class="ex-col"><div class="ex-col-label">output</div><div class="ex-code">15</div></div>
          </div>
        </div>
        <div>
          <div class="ex-num">example 2</div>
          <div class="ex-row">
            <div class="ex-col"><div class="ex-col-label">input</div><div class="ex-code">4 3 5 1 4
0
1 2 1
2 3 1
3 4 1</div></div>
            <div class="ex-col"><div class="ex-col-label">output</div><div class="ex-code">13</div></div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
</div>

<!-- ══════════════════════════════════
     E — Tile Painter
══════════════════════════════════ -->
<div class="problem-page" id="p4">
<div class="prob-layout">

  <div class="prob-id">
    <div class="big-letter" style="color:var(--amber)">E</div>
    <span class="diff-pill d-med" style="display:inline-flex;width:fit-content">● medium</span>
    <div class="prob-meta-stack">
      <div class="meta-line">time <span class="val">2 s</span></div>
      <div class="meta-line">mem <span class="val">256 MB</span></div>
    </div>
    <div class="prob-tags-vert">
      <span class="vtag">dsu</span>
      <span class="vtag">graph coloring</span>
      <span class="vtag">combinatorics</span>
      <span class="vtag">mod arith</span>
    </div>
  </div>

  <div class="prob-read">
    <div class="prob-title">Tile Painter</div>

    <p>You have <em>N</em> tiles numbered 1 to <em>N</em>. Each tile must be painted exactly one of <em>K</em> colors (numbered 1 to <em>K</em>). You are given <em>M</em> constraints, each of one of two types:</p>

    <p><em>Type 0:</em> tiles <em>i</em> and <em>j</em> must have the same color.<br>
    <em>Type 1:</em> tiles <em>i</em> and <em>j</em> must have different colors.</p>

    <p>Count the number of valid colorings modulo 10<sup>9</sup> + 7. If no valid coloring exists, print <code>0</code>.</p>

    <div class="sec">Input</div>
    <p>The first line contains integers <em>N</em>, <em>K</em>, <em>M</em> (1 ≤ <em>N</em> ≤ 10<sup>5</sup>, 1 ≤ <em>K</em> ≤ 10<sup>9</sup>, 0 ≤ <em>M</em> ≤ 2·10<sup>5</sup>). Each of the following <em>M</em> lines contains an integer <em>t</em> (0 or 1) and two integers <em>i</em>, <em>j</em> (1 ≤ <em>i</em> &lt; <em>j</em> ≤ <em>N</em>), separated by spaces.</p>

    <div class="sec">Output</div>
    <p>Print a single integer: the number of valid colorings modulo 10<sup>9</sup> + 7.</p>
  </div>

  <div class="prob-aside">
    <div class="aside-block">
      <div class="aside-label">constraints</div>
      <div class="cg">
        <div class="cg-item"><div class="cg-val">10<sup>5</sup></div><div class="cg-key">N tiles</div></div>
        <div class="cg-item"><div class="cg-val">10<sup>9</sup></div><div class="cg-key">K colors</div></div>
        <div class="cg-item"><div class="cg-val">2·10<sup>5</sup></div><div class="cg-key">M constraints</div></div>
        <div class="cg-item"><div class="cg-val">10<sup>9</sup>+7</div><div class="cg-key">modulus</div></div>
      </div>
    </div>
    <div class="aside-block">
      <div class="aside-label">examples</div>
      <div class="ex-wrap">
        <div>
          <div class="ex-num">example 1</div>
          <div class="ex-row">
            <div class="ex-col"><div class="ex-col-label">input</div><div class="ex-code">4 3 3
0 1 2
1 2 3
1 1 4</div></div>
            <div class="ex-col"><div class="ex-col-label">output</div><div class="ex-code">6</div></div>
          </div>
        </div>
        <div>
          <div class="ex-num">example 2</div>
          <div class="ex-row">
            <div class="ex-col"><div class="ex-col-label">input</div><div class="ex-code">2 1 1
1 1 2</div></div>
            <div class="ex-col"><div class="ex-col-label">output</div><div class="ex-code">0</div></div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
</div>

<!-- ══════════════════════════════════
     F — Bridge Roads
══════════════════════════════════ -->
<div class="problem-page" id="p5">
<div class="prob-layout">

  <div class="prob-id">
    <div class="big-letter" style="color:var(--coral)">F</div>
    <span class="diff-pill d-hard" style="display:inline-flex;width:fit-content">● hard</span>
    <div class="prob-meta-stack">
      <div class="meta-line">time <span class="val">3 s</span></div>
      <div class="meta-line">mem <span class="val">256 MB</span></div>
    </div>
    <div class="prob-tags-vert">
      <span class="vtag">tarjan</span>
      <span class="vtag">bridges</span>
      <span class="vtag">2-edge-cc</span>
      <span class="vtag">trees</span>
    </div>
  </div>

  <div class="prob-read">
    <div class="prob-title">Bridge Roads</div>

    <p>The kingdom of Pontia has <em>N</em> cities connected by <em>M</em> bidirectional roads. A road is called a <em>bridge</em> if its removal disconnects the road network. The king wants to add the minimum number of new roads so that no bridge remains — that is, every road in the resulting network belongs to at least one simple cycle.</p>

    <p>The network is guaranteed to be connected. Find the minimum number of roads to add.</p>

    <div class="sec">Input</div>
    <p>The first line contains integers <em>N</em> and <em>M</em> (2 ≤ <em>N</em> ≤ 3·10<sup>5</sup>, <em>N</em>−1 ≤ <em>M</em> ≤ 5·10<sup>5</sup>). Each of the next <em>M</em> lines contains integers <em>u</em> and <em>v</em> (1 ≤ <em>u</em>, <em>v</em> ≤ <em>N</em>, <em>u</em> ≠ <em>v</em>) denoting a bidirectional road. The graph may have multiple edges between the same pair of cities.</p>

    <div class="sec">Output</div>
    <p>Print a single integer: the minimum number of roads to add.</p>
  </div>

  <div class="prob-aside">
    <div class="aside-block">
      <div class="aside-label">constraints</div>
      <div class="cg">
        <div class="cg-item"><div class="cg-val">3·10<sup>5</sup></div><div class="cg-key">N cities</div></div>
        <div class="cg-item"><div class="cg-val">5·10<sup>5</sup></div><div class="cg-key">M roads</div></div>
        <div class="cg-item"><div class="cg-val">yes</div><div class="cg-key">connected</div></div>
        <div class="cg-item"><div class="cg-val">yes</div><div class="cg-key">multi-edges ok</div></div>
      </div>
    </div>
    <div class="aside-block">
      <div class="aside-label">examples</div>
      <div class="ex-wrap">
        <div>
          <div class="ex-num">example 1</div>
          <div class="ex-row">
            <div class="ex-col"><div class="ex-col-label">input</div><div class="ex-code">7 7
1 2
2 3
3 4
4 5
5 3
4 6
6 7</div></div>
            <div class="ex-col"><div class="ex-col-label">output</div><div class="ex-code">2</div></div>
          </div>
        </div>
        <div>
          <div class="ex-num">example 2</div>
          <div class="ex-row">
            <div class="ex-col"><div class="ex-col-label">input</div><div class="ex-code">4 4
1 2
2 3
3 4
4 1</div></div>
            <div class="ex-col"><div class="ex-col-label">output</div><div class="ex-code">0</div></div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
</div>

<!-- ══════════════════════════════════
     G — Modular Locks
══════════════════════════════════ -->
<div class="problem-page" id="p6">
<div class="prob-layout">

  <div class="prob-id">
    <div class="big-letter" style="color:var(--coral)">G</div>
    <span class="diff-pill d-hard" style="display:inline-flex;width:fit-content">● hard</span>
    <div class="prob-meta-stack">
      <div class="meta-line">time <span class="val">2 s</span></div>
      <div class="meta-line">mem <span class="val">256 MB</span></div>
    </div>
    <div class="prob-tags-vert">
      <span class="vtag">number theory</span>
      <span class="vtag">crt</span>
      <span class="vtag">inclusion-excl</span>
    </div>
  </div>

  <div class="prob-read">
    <div class="prob-title">Modular Locks</div>

    <p>A vault has a combination lock with <em>N</em> independent dials. Dial <em>i</em> has <em>m<sub>i</sub></em> positions labeled 0 to <em>m<sub>i</sub></em> − 1. You receive <em>Q</em> clues of the form: "the current position of dial <em>i</em>, taken modulo the prime <em>p</em>, equals <em>r</em>".</p>

    <p>For each dial, count how many of its positions are consistent with every clue that mentions it. Print the product of these counts across all dials, modulo 10<sup>9</sup> + 7.</p>

    <div class="sec">Input</div>
    <p>The first line contains <em>N</em> and <em>Q</em> (1 ≤ <em>N</em> ≤ 10<sup>5</sup>, 0 ≤ <em>Q</em> ≤ 3·10<sup>5</sup>). The second line contains <em>N</em> integers <em>m</em><sub>1</sub>, …, <em>m<sub>N</sub></em> (1 ≤ <em>m<sub>i</sub></em> ≤ 10<sup>9</sup>). Each of the following <em>Q</em> lines contains integers <em>i</em> (1-indexed dial), <em>p</em> (a prime, 2 ≤ <em>p</em> ≤ 10<sup>7</sup>), and <em>r</em> (0 ≤ <em>r</em> &lt; <em>p</em>).</p>

    <div class="sec">Output</div>
    <p>Print a single integer: the total number of valid combinations modulo 10<sup>9</sup> + 7.</p>
  </div>

  <div class="prob-aside">
    <div class="aside-block">
      <div class="aside-label">constraints</div>
      <div class="cg">
        <div class="cg-item"><div class="cg-val">10<sup>5</sup></div><div class="cg-key">N dials</div></div>
        <div class="cg-item"><div class="cg-val">3·10<sup>5</sup></div><div class="cg-key">Q clues</div></div>
        <div class="cg-item"><div class="cg-val">10<sup>9</sup></div><div class="cg-key">m<sub>i</sub> max</div></div>
        <div class="cg-item"><div class="cg-val">prime</div><div class="cg-key">p always prime</div></div>
      </div>
    </div>
    <div class="aside-block">
      <div class="aside-label">examples</div>
      <div class="ex-wrap">
        <div>
          <div class="ex-num">example 1</div>
          <div class="ex-row">
            <div class="ex-col"><div class="ex-col-label">input</div><div class="ex-code">2 3
12 10
1 2 1
1 3 0
2 5 2</div></div>
            <div class="ex-col"><div class="ex-col-label">output</div><div class="ex-code">4</div></div>
          </div>
        </div>
        <div>
          <div class="ex-num">example 2</div>
          <div class="ex-row">
            <div class="ex-col"><div class="ex-col-label">input</div><div class="ex-code">1 2
6
1 2 1
1 2 0</div></div>
            <div class="ex-col"><div class="ex-col-label">output</div><div class="ex-code">0</div></div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
</div>

<!-- ══════════════════════════════════
     H — Stone Game
══════════════════════════════════ -->
<div class="problem-page" id="p7">
<div class="prob-layout">

  <div class="prob-id">
    <div class="big-letter" style="color:var(--purple)">H</div>
    <span class="diff-pill d-vhard" style="display:inline-flex;width:fit-content">● very hard</span>
    <div class="prob-meta-stack">
      <div class="meta-line">time <span class="val">3 s</span></div>
      <div class="meta-line">mem <span class="val">256 MB</span></div>
    </div>
    <div class="prob-tags-vert">
      <span class="vtag">game theory</span>
      <span class="vtag">sprague-grundy</span>
      <span class="vtag">number theory</span>
      <span class="vtag">dp</span>
    </div>
  </div>

  <div class="prob-read">
    <div class="prob-title">Stone Game</div>

    <p>Alice and Bob play a game on <em>N</em> piles of stones, alternating turns with Alice going first. On each turn, the current player selects a non-empty pile <em>i</em> and removes exactly <em>k</em> stones from it. The move is valid only if <em>k</em> is a divisor of the current size of at least one <em>other</em> pile (a pile different from pile <em>i</em>). The player who cannot make any valid move loses.</p>

    <p>Given the initial pile sizes, determine who wins with optimal play from both sides.</p>

    <div class="sec">Input</div>
    <p>The first line contains <em>N</em> (1 ≤ <em>N</em> ≤ 5000). The second line contains <em>N</em> space-separated integers <em>a</em><sub>1</sub>, …, <em>a<sub>N</sub></em> (1 ≤ <em>a<sub>i</sub></em> ≤ 10<sup>6</sup>).</p>

    <div class="sec">Output</div>
    <p>Print <code>Alice</code> if Alice wins with optimal play, or <code>Bob</code> if Bob wins.</p>
  </div>

  <div class="prob-aside">
    <div class="aside-block">
      <div class="aside-label">constraints</div>
      <div class="cg">
        <div class="cg-item"><div class="cg-val">5000</div><div class="cg-key">N max</div></div>
        <div class="cg-item"><div class="cg-val">10<sup>6</sup></div><div class="cg-key">a<sub>i</sub> max</div></div>
      </div>
    </div>
    <div class="aside-block">
      <div class="aside-label">examples</div>
      <div class="ex-wrap">
        <div>
          <div class="ex-num">example 1</div>
          <div class="ex-row">
            <div class="ex-col"><div class="ex-col-label">input</div><div class="ex-code">1
5</div></div>
            <div class="ex-col"><div class="ex-col-label">output</div><div class="ex-code">Bob</div></div>
          </div>
        </div>
        <div>
          <div class="ex-num">example 2</div>
          <div class="ex-row">
            <div class="ex-col"><div class="ex-col-label">input</div><div class="ex-code">2
4 6</div></div>
            <div class="ex-col"><div class="ex-col-label">output</div><div class="ex-code">Alice</div></div>
          </div>
        </div>
        <div>
          <div class="ex-num">example 3</div>
          <div class="ex-row">
            <div class="ex-col"><div class="ex-col-label">input</div><div class="ex-code">3
1 1 1</div></div>
            <div class="ex-col"><div class="ex-col-label">output</div><div class="ex-code">Bob</div></div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
</div>

</div><!-- /viewer -->

<script>
let cur=0;const N=8,L='ABCDEFGH';
function openViewer(i){document.getElementById('cover').style.display='none';document.getElementById('viewer').style.display='block';show(i)}
function goToCover(){document.getElementById('cover').style.display='grid';document.getElementById('viewer').style.display='none';document.querySelectorAll('.problem-page').forEach(p=>p.classList.remove('active'))}
function show(i){document.querySelectorAll('.problem-page').forEach(p=>p.classList.remove('active'));document.getElementById('p'+i).classList.add('active');cur=i;document.getElementById('counter').textContent=L[i];document.getElementById('btn-prev').disabled=i===0;document.getElementById('btn-next').disabled=i===N-1;window.scrollTo(0,0)}
function navigate(d){const nx=cur+d;if(nx>=0&&nx<N)show(nx)}
document.addEventListener('keydown',e=>{if(document.getElementById('viewer').style.display!=='none'){if(e.key==='ArrowRight'||e.key==='ArrowDown')navigate(1);if(e.key==='ArrowLeft'||e.key==='ArrowUp')navigate(-1)}});
</script>
</body>
</html>