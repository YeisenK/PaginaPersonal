<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ICPC México 2026 — Guía para Participantes</title>
<link rel="icon" type="image/png" href="/img/icono.png">
<link rel="apple-touch-icon" href="/img/icono.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=Space+Mono:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
<style>
  :root {
    --bg: #080a0f;
    --bg1: #0d1117;
    --bg2: #111620;
    --bg3: #1e2736;
    --border: rgba(74,240,160,0.08);
    --border2: rgba(74,240,160,0.18);
    --text: #e8edf5;
    --muted: #5a6a82;
    --dim: #2a3648;
    --green: #4af0a0;
    --green-dim: rgba(74,240,160,0.12);
    --purple: #a78bfa;
    --purple-dim: rgba(167,139,250,0.12);
    --amber: #fbbf24;
    --amber-dim: rgba(251,191,36,0.12);
    --coral: #ff6b35;
    --coral-dim: rgba(255,107,53,0.12);
    --blue: #00c4ff;
    --blue-dim: rgba(0,196,255,0.12);
    --font-display: 'Syne', sans-serif;
    --font-body: 'Space Mono', monospace;
    --font-mono: 'Space Mono', monospace;
    --radius: 8px;
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  html { scroll-behavior: smooth; }
  body {
    background: var(--bg);
    color: var(--text);
    font-family: var(--font-body);
    font-size: 15px;
    line-height: 1.7;
    overflow-x: hidden;
  }
  body::before {
    content: '';
    position: fixed; inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
    pointer-events: none; z-index: 0; opacity: 0.4;
  }

  nav {
    position: fixed; top: 0; left: 0; right: 0; z-index: 100;
    display: flex; align-items: center; justify-content: space-between;
    padding: 18px 48px;
    background: rgba(8,10,15,0.85);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid var(--border);
  }
  .nav-logo {
    display: flex; align-items: center; gap: 10px;
    font-family: 'Syne', sans-serif; font-weight: 800;
    font-size: 1.25rem; color: var(--text); letter-spacing: 0.02em;
    text-decoration: none;
  }
  .nav-logo img { width: 28px; height: 28px; border-radius: 6px; }
  .nav-logo .dot { color: var(--green); }
  .nav-links { display: flex; gap: 24px; flex-wrap: wrap; list-style: none; }
  .nav-links a {
    font-family: 'Space Mono', monospace;
    font-size: 0.78rem; color: var(--muted); text-decoration: none;
    letter-spacing: 0.08em; text-transform: uppercase;
    transition: color .2s;
  }
  .nav-links a:hover { color: var(--green); }
  .nav-links a.current { color: var(--green); }
  @media (max-width: 900px) {
    nav { padding: 14px 20px; }
    .nav-links { gap: 14px; }
    .nav-links a { font-size: 0.7rem; letter-spacing: 0.04em; }
  }

  .hero {
    min-height: 100vh;
    display: flex; flex-direction: column; justify-content: center;
    padding: 100px 40px 80px; position: relative; overflow: hidden;
  }
  .hero-grid {
    position: absolute; inset: 0;
    background-image: linear-gradient(rgba(45,254,154,0.03) 1px, transparent 1px), linear-gradient(90deg, rgba(45,254,154,0.03) 1px, transparent 1px);
    background-size: 60px 60px;
    mask-image: radial-gradient(ellipse 80% 80% at 50% 50%, black, transparent);
  }
  .hero-glow { position: absolute; width: 600px; height: 600px; background: radial-gradient(circle, rgba(45,254,154,0.07) 0%, transparent 70%); top: -100px; left: -100px; pointer-events: none; }
  .hero-glow-2 { position: absolute; width: 400px; height: 400px; background: radial-gradient(circle, rgba(167,139,250,0.06) 0%, transparent 70%); bottom: 0; right: 10%; pointer-events: none; }
  .hero-inner { position: relative; z-index: 1; max-width: 900px; }
  .hero-eyebrow { font-family: var(--font-mono); font-size: 12px; color: var(--green); letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 20px; display: flex; align-items: center; gap: 12px; }
  .hero-eyebrow::before { content: ''; display: block; width: 32px; height: 1px; background: var(--green); }
  h1 { font-family: var(--font-display); font-size: clamp(42px, 7vw, 80px); font-weight: 800; line-height: 1.05; letter-spacing: -0.02em; margin-bottom: 24px; }
  .accent { color: var(--green); }
  .hero-sub { font-size: 17px; color: var(--muted); max-width: 580px; line-height: 1.7; margin-bottom: 48px; font-weight: 300; }
  .hero-stats { display: flex; gap: 0; flex-wrap: wrap; border: 1px solid var(--border2); border-radius: var(--radius); overflow: hidden; max-width: 680px; }
  .stat { flex: 1 1 140px; padding: 20px 24px; border-right: 1px solid var(--border); }
  .stat:last-child { border-right: none; }
  .stat-value { font-family: var(--font-mono); font-size: 22px; font-weight: 600; color: var(--text); margin-bottom: 4px; }
  .stat-label { font-size: 12px; color: var(--muted); font-family: var(--font-mono); letter-spacing: 0.04em; }

  section { padding: 80px 40px; position: relative; }
  .section-label { font-family: var(--font-mono); font-size: 11px; color: var(--green); letter-spacing: 0.12em; text-transform: uppercase; margin-bottom: 12px; display: flex; align-items: center; gap: 10px; }
  .section-label::before { content: ''; display: block; width: 20px; height: 1px; background: var(--green); }
  h2 { font-family: var(--font-display); font-size: clamp(28px, 4vw, 42px); font-weight: 700; letter-spacing: -0.02em; line-height: 1.1; margin-bottom: 48px; }
  h3 { font-family: var(--font-display); font-size: 18px; font-weight: 600; letter-spacing: -0.01em; }
  .max-w { max-width: 1100px; margin: 0 auto; }
  .divider { height: 1px; background: linear-gradient(to right, transparent, var(--border2) 30%, var(--border2) 70%, transparent); margin: 0 40px; }

  /* QUE ES */
  .what-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 40px; }
  .info-card { background: var(--bg1); border: 1px solid var(--border); border-radius: var(--radius); padding: 28px; transition: border-color .2s; }
  .info-card:hover { border-color: var(--border2); }
  .info-card-label { font-family: var(--font-mono); font-size: 10px; font-weight: 600; color: var(--green); letter-spacing: 0.08em; text-transform: uppercase; margin-bottom: 10px; }
  .info-card-title { font-family: var(--font-display); font-size: 16px; font-weight: 600; margin-bottom: 10px; }
  .info-card-text { font-size: 14px; color: var(--muted); line-height: 1.7; }

  .path-steps { display: flex; flex-direction: column; gap: 0; }
  .path-step { display: flex; gap: 20px; align-items: flex-start; padding: 16px 0; border-bottom: 1px solid var(--border); }
  .path-step:last-child { border-bottom: none; }
  .path-step-num { font-family: var(--font-mono); font-size: 11px; font-weight: 600; padding: 4px 10px; border-radius: 4px; background: var(--green-dim); color: var(--green); border: 1px solid rgba(45,254,154,0.2); white-space: nowrap; flex-shrink: 0; margin-top: 2px; }
  .path-step-num.inactive { background: var(--bg3); color: var(--muted); border-color: var(--border); }
  .path-step-name { font-size: 14px; font-weight: 500; color: var(--text); margin-bottom: 2px; }
  .path-step-desc { font-size: 13px; color: var(--muted); }

  /* FECHAS */
  .dates-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 16px; margin-bottom: 32px; }
  .date-card { background: var(--bg1); border: 1px solid var(--border); border-radius: var(--radius); padding: 20px 22px; transition: border-color .2s, transform .2s; position: relative; overflow: hidden; }
  .date-card:hover { border-color: var(--border2); transform: translateY(-2px); }
  .date-card.star { border-color: rgba(251,191,36,0.25); }
  .date-card.star::before { content: 'MAX PTS'; position: absolute; top: 10px; right: 10px; font-family: var(--font-mono); font-size: 9px; font-weight: 600; background: var(--amber-dim); color: var(--amber); border: 1px solid rgba(251,191,36,0.3); padding: 2px 6px; border-radius: 4px; }
  .date-card.zero { border-color: rgba(96,165,250,0.2); }
  .date-tag { font-family: var(--font-mono); font-size: 10px; font-weight: 600; padding: 3px 8px; border-radius: 4px; margin-bottom: 10px; display: inline-block; letter-spacing: 0.04em; }
  .tag-zero { background: var(--blue-dim); color: var(--blue); border: 1px solid rgba(96,165,250,0.25); }
  .tag-clasificatoria { background: var(--green-dim); color: var(--green); border: 1px solid rgba(45,254,154,0.25); }
  .tag-repechaje { background: var(--coral-dim); color: var(--coral); border: 1px solid rgba(248,113,113,0.25); }
  .tag-max { background: var(--amber-dim); color: var(--amber); border: 1px solid rgba(251,191,36,0.25); }
  .date-name { font-family: var(--font-display); font-size: 15px; font-weight: 600; margin-bottom: 6px; }
  .date-when { font-family: var(--font-mono); font-size: 13px; color: var(--text); margin-bottom: 4px; }
  .date-pts { font-family: var(--font-mono); font-size: 12px; color: var(--muted); }
  .date-note { font-size: 12px; color: var(--muted); margin-top: 8px; line-height: 1.5; }

  .alert-box { background: var(--blue-dim); border: 1px solid rgba(96,165,250,0.25); border-radius: var(--radius); padding: 20px 24px; margin-bottom: 32px; }
  .alert-text { font-size: 14px; color: var(--muted); line-height: 1.7; }
  .nav-left {
    display: flex;
    align-items: center;
    gap: 20px;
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
  /* CUPOS */
  .cupos-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 16px; }
  .cupo-card { background: var(--bg1); border: 1px solid var(--border); border-radius: var(--radius); padding: 22px; }
  .cupo-tag { font-family: var(--font-mono); font-size: 10px; font-weight: 600; color: var(--purple); background: var(--purple-dim); border: 1px solid rgba(167,139,250,0.2); padding: 3px 8px; border-radius: 4px; display: inline-block; margin-bottom: 10px; }
  .cupo-title { font-family: var(--font-display); font-size: 15px; font-weight: 600; margin-bottom: 6px; }
  .cupo-desc { font-size: 13px; color: var(--muted); line-height: 1.6; }

  /* PUNTOS */
  .scoring-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
  .score-card { background: var(--bg1); border: 1px solid var(--border); border-radius: var(--radius); padding: 24px; }
  .score-card-title { font-family: var(--font-mono); font-size: 11px; color: var(--muted); letter-spacing: 0.08em; text-transform: uppercase; margin-bottom: 20px; }
  .score-row { display: flex; align-items: center; gap: 14px; padding: 10px 0; border-bottom: 1px solid var(--border); }
  .score-row:last-child { border-bottom: none; }
  .score-row.star { background: rgba(251,191,36,0.05); border-radius: 8px; padding: 10px 12px; margin: 0 -12px; }
  .score-label { flex: 1; font-size: 14px; color: var(--text); }
  .score-pts { font-family: var(--font-mono); font-size: 14px; font-weight: 600; color: var(--text); min-width: 60px; text-align: right; }
  .score-bar-wrap { flex: 1; max-width: 100px; }
  .score-bar-track { height: 4px; background: var(--bg3); border-radius: 2px; overflow: hidden; }
  .score-bar-fill { height: 100%; border-radius: 2px; }
  .star-badge { font-family: var(--font-mono); font-size: 10px; background: var(--amber-dim); color: var(--amber); border: 1px solid rgba(251,191,36,0.3); padding: 2px 8px; border-radius: 4px; }
  .tip-list { display: flex; flex-direction: column; gap: 12px; }
  .tip-item { display: flex; gap: 12px; align-items: flex-start; }
  .tip-num { font-family: var(--font-mono); font-size: 11px; color: var(--green); width: 24px; flex-shrink: 0; padding-top: 2px; }
  .tip-text { font-size: 14px; color: var(--muted); line-height: 1.6; }

  /* TECNICO */
  .tech-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
  .tech-card { background: var(--bg1); border: 1px solid var(--border); border-radius: var(--radius); padding: 22px; }
  .tech-card-title { font-family: var(--font-mono); font-size: 11px; color: var(--muted); letter-spacing: 0.08em; text-transform: uppercase; margin-bottom: 14px; }
  .tech-row { display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid var(--border); gap: 12px; }
  .tech-row:last-child { border-bottom: none; }
  .tech-key { font-size: 13px; color: var(--muted); }
  .tech-val { font-family: var(--font-mono); font-size: 12px; color: var(--text); text-align: right; }
  .verdict-table { width: 100%; border-collapse: collapse; }
  .verdict-table th { font-family: var(--font-mono); font-size: 10px; color: var(--muted); letter-spacing: 0.06em; text-align: left; padding: 6px 8px; border-bottom: 1px solid var(--border); }
  .verdict-table td { font-size: 13px; padding: 8px 8px; border-bottom: 1px solid var(--border); vertical-align: top; color: var(--muted); }
  .verdict-table tr:last-child td { border-bottom: none; }
  .v-badge { font-family: var(--font-mono); font-size: 10px; font-weight: 600; padding: 2px 7px; border-radius: 4px; white-space: nowrap; }
  .v-ok { background: var(--green-dim); color: var(--green); border: 1px solid rgba(45,254,154,0.2); }
  .v-bad { background: var(--coral-dim); color: var(--coral); border: 1px solid rgba(248,113,113,0.2); }
  .v-neutral { background: var(--bg3); color: var(--muted); border: 1px solid var(--border); }
  .v-sub { font-size: 12px; color: var(--dim); margin-top: 2px; }

  /* ESTRATEGIA */
  .timeline-table { width: 100%; border-collapse: collapse; background: var(--bg1); border: 1px solid var(--border); border-radius: var(--radius); overflow: hidden; }
  .timeline-table th { font-family: var(--font-mono); font-size: 10px; color: var(--muted); letter-spacing: 0.06em; text-align: left; padding: 12px 16px; background: var(--bg2); border-bottom: 1px solid var(--border); }
  .timeline-table td { font-size: 13px; color: var(--muted); padding: 12px 16px; border-bottom: 1px solid var(--border); vertical-align: top; line-height: 1.6; }
  .timeline-table tr:last-child td { border-bottom: none; }
  .time-badge { font-family: var(--font-mono); font-size: 11px; font-weight: 600; padding: 3px 8px; border-radius: 4px; white-space: nowrap; background: var(--bg3); color: var(--green); border: 1px solid rgba(45,254,154,0.15); }
  .td-phase { font-size: 13px; color: var(--text); font-weight: 500; }

  /* SENALES */
  .signals-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 12px; }
  .signal-card { background: var(--bg1); border: 1px solid var(--border); border-radius: var(--radius); padding: 16px 18px; display: flex; gap: 14px; align-items: flex-start; }
  .signal-tag { font-family: var(--font-mono); font-size: 11px; color: var(--green); background: var(--green-dim); border: 1px solid rgba(45,254,154,0.2); padding: 3px 8px; border-radius: 4px; white-space: nowrap; flex-shrink: 0; margin-top: 2px; }
  .signal-text { font-size: 13px; color: var(--muted); line-height: 1.5; }

  /* TEMAS */
  .topic-map { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 16px; }
  .topic-card { background: var(--bg1); border: 1px solid var(--border); border-radius: var(--radius); padding: 20px 22px; transition: border-color .2s, transform .2s; }
  .topic-card:hover { border-color: var(--border2); transform: translateY(-2px); }
  .tc-head { display: flex; align-items: center; gap: 10px; margin-bottom: 14px; }
  .tc-icon { width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-family: var(--font-mono); font-size: 11px; font-weight: 600; flex-shrink: 0; color: var(--muted); }
  .tc-title { font-family: var(--font-display); font-size: 15px; font-weight: 600; }
  .tc-items { display: flex; flex-direction: column; gap: 5px; }
  .tc-item-row { display: flex; align-items: flex-start; gap: 8px; }
  .tc-badge { font-family: var(--font-mono); font-size: 9px; font-weight: 600; padding: 1px 6px; border-radius: 4px; white-space: nowrap; flex-shrink: 0; margin-top: 3px; letter-spacing: 0.04em; }
  .f1 { background: rgba(45,254,154,0.15); color: var(--green); }
  .f2 { background: rgba(167,139,250,0.15); color: var(--purple); }
  .f3 { background: rgba(251,191,36,0.15); color: var(--amber); }
  .tc-item-text { font-size: 13px; color: var(--muted); line-height: 1.5; }

  /* INSCRIPCION */
  .insc-box { background: linear-gradient(135deg, rgba(45,254,154,0.06) 0%, rgba(96,165,250,0.04) 100%); border: 1px solid rgba(45,254,154,0.2); border-radius: var(--radius); padding: 36px 40px; }
  .insc-title { font-family: var(--font-display); font-size: 22px; font-weight: 700; margin-bottom: 12px; }
  .insc-sub { font-size: 15px; color: var(--muted); margin-bottom: 28px; line-height: 1.6; }
  .insc-steps { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 16px; }
  .insc-step { background: rgba(255,255,255,0.03); border: 1px solid var(--border); border-radius: var(--radius); padding: 18px; }
  .insc-step-num { font-family: var(--font-mono); font-size: 11px; color: var(--green); letter-spacing: 0.06em; margin-bottom: 6px; }
  .insc-step-title { font-size: 14px; font-weight: 500; color: var(--text); margin-bottom: 4px; }
  .insc-step-desc { font-size: 13px; color: var(--muted); line-height: 1.5; }
  .deadline-badge { display: inline-flex; align-items: center; background: var(--amber-dim); border: 1px solid rgba(251,191,36,0.3); border-radius: 8px; padding: 12px 20px; margin-top: 24px; font-family: var(--font-mono); font-size: 13px; color: var(--amber); }

  /* ANIMACIONES */
  @keyframes fadeUp { from { opacity: 0; transform: translateY(24px); } to { opacity: 1; transform: translateY(0); } }
  .hero-inner > * { opacity: 0; animation: fadeUp .7s ease forwards; }
  .hero-eyebrow { animation-delay: .1s; }
  h1 { animation-delay: .22s; }
  .hero-sub { animation-delay: .34s; }
  .hero-stats { animation-delay: .46s; }

  footer { padding: 48px 40px; border-top: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; }
  .footer-left { font-family: var(--font-mono); font-size: 12px; color: var(--muted); }
  .footer-right { display: flex; gap: 6px; flex-wrap: wrap; }
  .footer-tag { font-family: var(--font-mono); font-size: 11px; padding: 4px 10px; border-radius: 20px; border: 1px solid var(--border2); color: var(--dim); }

  @media (max-width: 900px) {
    nav { padding: 0 20px; }
    section, .hero { padding: 60px 20px; }
    footer { padding: 40px 20px; }
    .scoring-grid, .what-grid { grid-template-columns: 1fr; }
  }
  @media (max-width: 600px) {
    h1 { font-size: 36px; }
    .hero-stats { flex-direction: column; }
    .stat { border-right: none; border-bottom: 1px solid var(--border); }
    .stat:last-child { border-bottom: none; }
    .insc-box { padding: 24px 20px; }
  }
</style>
<style>
  /* Global nav burger + global footer (partials) */
  #nav-toggle { display: none; }
  .nav-burger {
    display: block;
    width: 40px; height: 40px; cursor: pointer; position: relative;
    border: 1px solid var(--border, #27272a); border-radius: 6px;
    background: rgba(17,22,32,0.6); transition: border-color 0.2s;
    flex-shrink: 0; order: 2;
  }
  @media (min-width: 901px) {
    .nav-burger { display: none; }
  }
  .nav-burger:hover { border-color: var(--green, #4af0a0); }
  .nav-burger::before,
  .nav-burger::after,
  .nav-burger span {
    content: ''; position: absolute;
    left: 9px; right: 9px; height: 2px;
    background: var(--green, #4af0a0); border-radius: 2px;
    transition: transform 0.25s, top 0.25s, background 0.25s, opacity 0.25s;
  }
  .nav-burger::before { top: 12px; }
  .nav-burger span    { top: 19px; }
  .nav-burger::after  { top: 26px; }
  #nav-toggle:checked ~ .nav-burger span    { opacity: 0; }
  #nav-toggle:checked ~ .nav-burger::before { top: 19px; transform: rotate(45deg); }
  #nav-toggle:checked ~ .nav-burger::after  { top: 19px; transform: rotate(-45deg); }
  @media (max-width: 900px) {
    nav { flex-wrap: wrap; }
    .nav-links {
      order: 3; flex-basis: 100%;
      display: none; flex-direction: column; gap: 4px;
      margin-top: 14px; padding: 14px 0 4px;
      border-top: 1px solid var(--border, #27272a);
    }
    #nav-toggle:checked ~ .nav-links { display: flex; }
    .nav-links a { display: block; padding: 10px 8px; font-size: .85rem; }
  }

  footer.site-footer {
    display: block; padding: 32px 48px 24px;
    border-top: 1px solid rgba(74,240,160,0.08);
    color: var(--muted, #5a6a82); font-size: .82rem;
    position: relative; z-index: 2;
  }
  .site-footer .footer-inner {
    display: flex; justify-content: space-between; align-items: flex-start;
    gap: 24px; flex-wrap: wrap; max-width: 1200px; margin: 0 auto;
  }
  .site-footer .footer-brand .footer-name { font-weight: 600; letter-spacing: .02em; }
  .site-footer .footer-brand .footer-desc { color: var(--muted, #5a6a82); font-size: .78rem; margin-top: 4px; }
  .site-footer .footer-links { display: flex; gap: 18px; align-items: center; flex-wrap: wrap; }
  .site-footer .footer-link,
  .site-footer .footer-email {
    color: var(--muted, #5a6a82); background: transparent; border: 0; padding: 4px 2px;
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
    color: var(--muted, #5a6a82); opacity: .7; text-align: center;
  }
  .foot-accent { color: var(--green, #4af0a0); }
  @media (max-width: 720px) {
    footer.site-footer { padding: 24px 20px; }
    .site-footer .footer-inner { flex-direction: column; align-items: flex-start; gap: 14px; }
  }
</style>
</head>
<body>

<?php require __DIR__ . '/../includes/nav.php'; ?>

<div class="hero">
  <div class="hero-grid"></div>
  <div class="hero-glow"></div>
  <div class="hero-glow-2"></div>
  <div class="hero-inner">
    <div class="hero-eyebrow">Gran Premio de Mexico · Temporada 2026</div>
    <h1>Guia<br><span class="accent">ICPC 2026</span></h1>
    <p class="hero-sub">Todo lo que necesitas saber para competir en el Gran Premio de Mexico 2026: formato, fechas, reglas, entorno tecnico y estrategia de concurso.</p>
    <div class="hero-stats">
      <div class="stat"><div class="stat-value">5 h</div><div class="stat-label">duracion</div></div>
      <div class="stat"><div class="stat-value">3</div><div class="stat-label">por equipo</div></div>
      <div class="stat"><div class="stat-value">4</div><div class="stat-label">clasificatorios</div></div>
      <div class="stat"><div class="stat-value">~45</div><div class="stat-label">equipos clasifican</div></div>
    </div>
  </div>
</div>

<div class="divider"></div>

<section id="que-es">
  <div class="max-w">
    <div class="section-label">01 / Introduccion</div>
    <h2>Que es el ICPC?</h2>
    <div class="what-grid">
      <div class="info-card">
        <div class="info-card-label">Concurso</div>
        <div class="info-card-title">La competencia mas importante del mundo</div>
        <div class="info-card-text">El ICPC (International Collegiate Programming Contest) es la olimpiada universitaria de programacion mas prestigiosa a nivel mundial. Equipos de tres personas resuelven problemas algoritmicos complejos en tiempo limitado usando una sola computadora.</div>
      </div>
      <div class="info-card">
        <div class="info-card-label">Formato</div>
        <div class="info-card-title">Como funciona cada sesion</div>
        <div class="info-card-text">Cada sesion dura 5 horas. Se presentan entre 10 y 13 problemas de dificultad variada. Gana el equipo que resuelve mas problemas; en empate, el que acumulo menos tiempo de penalizacion. No se puede comunicar con otros equipos.</div>
      </div>
      <div class="info-card">
        <div class="info-card-label">Nivel actual</div>
        <div class="info-card-title">Donde empezamos</div>
        <div class="info-card-text">El Gran Premio de Mexico es el clasificatorio regional. Todos empezamos aqui. Es una serie de concursos en linea o en sede que determina quien avanza a la Final Mexicana y eventualmente al Regional Latinoamericano.</div>
      </div>
      <div class="info-card">
        <div class="info-card-label">Lenguajes</div>
        <div class="info-card-title">Opciones para programar</div>
        <div class="info-card-text">Se puede competir en C/C++20, Java, Python 3 (via PyPy3) y Kotlin. La gran mayoria de competidores usan C++ por su velocidad. El sistema de envios se llama BOCA.</div>
      </div>
    </div>

    <h3 style="margin-bottom:20px;color:var(--muted);font-weight:500;font-size:15px;font-family:var(--font-mono);letter-spacing:0.04em;text-transform:uppercase;">El camino completo</h3>
    <div style="background:var(--bg1);border:1px solid var(--border);border-radius:var(--radius);padding:24px;">
      <div class="path-steps">
        <div class="path-step">
          <span class="path-step-num">AQUI</span>
          <div><div class="path-step-name">Gran Premio de Mexico</div><div class="path-step-desc">Clasificatorio regional. Varias fechas en linea o en sede. Clasifica aprox. 45 equipos, maximo 2 por universidad.</div></div>
        </div>
        <div class="path-step">
          <span class="path-step-num inactive">SIG.</span>
          <div><div class="path-step-name">Final Mexicana</div><div class="path-step-desc">Los mejores del Gran Premio compiten para representar a Mexico en el regional.</div></div>
        </div>
        <div class="path-step">
          <span class="path-step-num inactive">SIG.</span>
          <div><div class="path-step-name">LAR — Regional Latinoamericano</div><div class="path-step-desc">Los mejores de Mexico compiten con toda Latinoamerica. 40 equipos clasifican al Championship.</div></div>
        </div>
        <div class="path-step">
          <span class="path-step-num inactive">CIMA</span>
          <div><div class="path-step-name">World Finals</div><div class="path-step-desc">Los mejores del mundo. El objetivo final de todo competidor ICPC.</div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="divider"></div>

<section id="fechas">
  <div class="max-w">
    <div class="section-label">02 / Calendario</div>
    <h2>Fechas del Gran Premio 2026</h2>
    <div class="dates-grid">
      <div class="date-card zero">
        <span class="date-tag tag-zero">FECHA 0</span>
        <div class="date-name">Simulacro</div>
        <div class="date-when">11 de abril, 2026</div>
        <div class="date-pts">Sin puntos</div>
        <div class="date-note">No otorga puntos clasificatorios. Es practica de alta presion, ideal para calibrar antes de la primera fecha real.</div>
      </div>
      <div class="date-card">
        <span class="date-tag tag-clasificatoria">FECHA 1</span>
        <div class="date-name">Primera clasificatoria</div>
        <div class="date-when">18 de abril, 2026</div>
        <div class="date-pts">100 pts max.</div>
        <div class="date-note">Primera fecha oficial. Objetivo: familiarizarse con el entorno BOCA y el formato. Apuntar a 3-4 problemas.</div>
      </div>
      <div class="date-card">
        <span class="date-tag tag-clasificatoria">FECHA 2</span>
        <div class="date-name">Segunda clasificatoria</div>
        <div class="date-when">16 de mayo, 2026</div>
        <div class="date-pts">150 pts max.</div>
        <div class="date-note">Vale mas que la primera. Apuntar a 4-5 problemas y escalar el ranking acumulado.</div>
      </div>
      <div class="date-card star">
        <span class="date-tag tag-max">FECHA 3</span>
        <div class="date-name">Tercera clasificatoria</div>
        <div class="date-when">29 de agosto, 2026</div>
        <div class="date-pts" style="color:var(--amber)">200 pts max.</div>
        <div class="date-note">La fecha que mas vale. Aqui se decide el resultado del Gran Premio. Prepararse para llegar en forma maxima.</div>
      </div>
      <div class="date-card">
        <span class="date-tag tag-repechaje">REPECHAJE</span>
        <div class="date-name">Cierre de temporada</div>
        <div class="date-when">12 de septiembre, 2026</div>
        <div class="date-pts">Suma al acumulado</div>
        <div class="date-note">Cualquier problema resuelto aqui contribuye al total. Vale la pena participar aunque ya haya buenos resultados.</div>
      </div>
    </div>
    <div style="background:var(--bg1);border:1px solid var(--border);border-radius:var(--radius);padding:20px 24px;">
      <span style="font-family:var(--font-mono);color:var(--green);font-size:11px;letter-spacing:0.06em;">REGLA DE CLASIFICACION</span>
      <p style="margin-top:8px;font-size:13px;color:var(--muted);line-height:1.7;">Clasifican aproximadamente 45 equipos por desempeño acumulado, con un maximo de 2 equipos por universidad. Hasta la posicion 50 reciben puntos. Los equipos en lugar 51 o mas reciben 1 punto si resuelven al menos 1 problema.</p>
    </div>
  </div>
</section>

<div class="divider"></div>

<section>
  <div class="max-w">
    <div class="section-label">02b / Diversidad</div>
    <h2>Cupos adicionales</h2>
    <p style="color:var(--muted);font-size:15px;max-width:600px;margin-bottom:32px;font-weight:300;">Ademas de los lugares por desempeño, existen cupos adicionales para equipos con participacion femenina. En cada categoria clasifica el equipo mejor posicionado que no haya obtenido su lugar por desempeño.</p>
    <div class="cupos-grid">
      <div class="cupo-card">
        <div class="cupo-tag">EQUIPO ROSA</div>
        <div class="cupo-title">Tres mujeres</div>
        <div class="cupo-desc">Equipo formado exclusivamente por tres mujeres. Cupo adicional para el equipo mejor posicionado en esta categoria.</div>
      </div>
      <div class="cupo-card">
        <div class="cupo-tag">VARIANTE 1</div>
        <div class="cupo-title">Dos mujeres</div>
        <div class="cupo-desc">Equipo que incluya a dos mujeres. Cupo adicional independiente del de desempeño general.</div>
      </div>
      <div class="cupo-card">
        <div class="cupo-tag">VARIANTE 2</div>
        <div class="cupo-title">Una mujer</div>
        <div class="cupo-desc">Equipo que incluya a una mujer. Cupo adicional para fomentar la diversidad en la participacion.</div>
      </div>
    </div>
  </div>
</section>

<div class="divider"></div>

<section id="puntos">
  <div class="max-w">
    <div class="section-label">03 / Reglas</div>
    <h2>Sistema de puntos y penalizaciones</h2>
    <div class="scoring-grid">
      <div class="score-card">
        <div class="score-card-title">Puntuacion por fecha</div>
        <div class="score-row"><div class="score-label">Fecha 1 — 18 abr</div><div class="score-bar-wrap"><div class="score-bar-track"><div class="score-bar-fill" style="width:50%;background:var(--green)"></div></div></div><div class="score-pts">100 pts</div></div>
        <div class="score-row"><div class="score-label">Fecha 2 — 16 may</div><div class="score-bar-wrap"><div class="score-bar-track"><div class="score-bar-fill" style="width:75%;background:var(--purple)"></div></div></div><div class="score-pts">150 pts</div></div>
        <div class="score-row star"><div class="score-label">Fecha 3 — 29 ago <span class="star-badge">max</span></div><div class="score-bar-wrap"><div class="score-bar-track"><div class="score-bar-fill" style="width:100%;background:var(--amber)"></div></div></div><div class="score-pts" style="color:var(--amber)">200 pts</div></div>
        <div class="score-row"><div class="score-label">Repechaje — 12 sep</div><div class="score-bar-wrap"><div class="score-bar-track"><div class="score-bar-fill" style="width:30%;background:var(--coral)"></div></div></div><div class="score-pts" style="font-size:12px;color:var(--muted)">Acumulativo</div></div>
        <p style="font-size:12px;color:var(--dim);margin-top:14px;font-family:var(--font-mono)">Hasta posicion 50 reciben puntos. Lugar 51+ recibe 1 pt con al menos 1 problema resuelto.</p>
      </div>
      <div class="score-card">
        <div class="score-card-title">Como se calculan las penalizaciones</div>
        <div class="tip-list">
          <div class="tip-item"><div class="tip-num">01</div><div class="tip-text">El tiempo se cuenta en minutos desde el inicio hasta el primer AC de cada problema. La suma es tu tiempo total.</div></div>
          <div class="tip-item"><div class="tip-num">02</div><div class="tip-text">Cada intento fallido agrega 20 minutos de penalizacion al tiempo de ese problema, pero solo si eventualmente lo resuelves.</div></div>
          <div class="tip-item"><div class="tip-num">03</div><div class="tip-text">Compilation Error no genera penalizacion. Corrige y vuelve a intentar sin costo extra.</div></div>
          <div class="tip-item"><div class="tip-num">04</div><div class="tip-text">Los problemas que nunca resuelves no generan penalizacion por intentos fallidos.</div></div>
          <div class="tip-item"><div class="tip-num">05</div><div class="tip-text">En la practica: 3 problemas resueltos rapido valen mas que 2 lentos y 1 con muchos intentos fallidos.</div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="divider"></div>

<section id="tecnico">
  <div class="max-w">
    <div class="section-label">04 / Entorno</div>
    <h2>Entorno tecnico</h2>
    <div class="tech-grid" style="margin-bottom:24px;">
      <div class="tech-card">
        <div class="tech-card-title">Sistema y compiladores</div>
        <div class="tech-row"><span class="tech-key">Sistema operativo</span><span class="tech-val">Ubuntu 24.04 LTS amd64</span></div>
        <div class="tech-row"><span class="tech-key">C / C++20</span><span class="tech-val">g++ 13.3.0</span></div>
        <div class="tech-row"><span class="tech-key">Python 3</span><span class="tech-val">PyPy3 7.3.15</span></div>
        <div class="tech-row"><span class="tech-key">Java</span><span class="tech-val">OpenJDK 21.0.8</span></div>
        <div class="tech-row"><span class="tech-key">Kotlin</span><span class="tech-val">2.1.10</span></div>
      </div>
      <div class="tech-card">
        <div class="tech-card-title">Limites del sistema</div>
        <div class="tech-row"><span class="tech-key">RAM total</span><span class="tech-val">1 GB (incl. runtime)</span></div>
        <div class="tech-row"><span class="tech-key">Stack maximo</span><span class="tech-val">128 MB</span></div>
        <div class="tech-row"><span class="tech-key">Archivo fuente</span><span class="tech-val">100 KB</span></div>
        <div class="tech-row"><span class="tech-key">Penalizacion</span><span class="tech-val">+20 min / NO</span></div>
        <div class="tech-row"><span class="tech-key">Comando C++</span><span class="tech-val" style="font-size:10px">g++ -O2 -std=gnu++20</span></div>
      </div>
      <div class="tech-card">
        <div class="tech-card-title">Reglas importantes C++</div>
        <div style="font-size:13px;color:var(--muted);line-height:1.7;">
          <p style="margin-bottom:8px;">Agregar siempre al inicio de main():</p>
          <div style="background:var(--bg3);border-radius:8px;padding:12px 14px;font-family:var(--font-mono);font-size:12px;color:var(--green);margin-bottom:10px;">ios::sync_with_stdio(0);<br>cin.tie(0);</div>
          <p>No mezclar scanf con cin si deshabilitas sincronizacion. Terminar con return 0.</p>
        </div>
      </div>
    </div>
    <h3 style="margin-bottom:20px;font-size:17px;">Veredictos del juez</h3>
    <div style="background:var(--bg1);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;">
      <table class="verdict-table">
        <thead><tr><th>Veredicto</th><th>Significado</th><th>Penaliza</th></tr></thead>
        <tbody>
          <tr><td><span class="v-badge v-ok">1 - YES</span></td><td>Correcto. Paso todos los casos de prueba.</td><td style="color:var(--green);font-family:var(--font-mono);font-size:12px;">No</td></tr>
          <tr><td><span class="v-badge v-neutral">2 - CE</span></td><td>Compilation Error. El codigo no compilo. Corrige y reenvia sin costo.</td><td style="color:var(--green);font-family:var(--font-mono);font-size:12px;">No</td></tr>
          <tr><td><span class="v-badge v-bad">3 - RTE</span></td><td>Runtime Error. El programa fallo en ejecucion (segfault, division entre cero, etc.).</td><td style="color:var(--coral);font-family:var(--font-mono);font-size:12px;">+20 min*</td></tr>
          <tr><td><span class="v-badge v-bad">4 - TLE</span></td><td>Time Limit Exceeded. La solucion fue demasiado lenta. Optimiza el algoritmo.</td><td style="color:var(--coral);font-family:var(--font-mono);font-size:12px;">+20 min*</td></tr>
          <tr><td><span class="v-badge v-bad">5 - WA</span></td><td>Wrong Answer. Respuesta incorrecta en algun caso de prueba.</td><td style="color:var(--coral);font-family:var(--font-mono);font-size:12px;">+20 min*</td></tr>
          <tr><td><span class="v-badge v-neutral">6 - CS</span></td><td>Contact Staff. Caso imprevisto. Ve a Clarifications con el numero de run.</td><td style="color:var(--green);font-family:var(--font-mono);font-size:12px;">No</td></tr>
        </tbody>
      </table>
    </div>
    <p style="font-size:12px;color:var(--dim);margin-top:10px;font-family:var(--font-mono);">* Solo penaliza si el problema es eventualmente resuelto.</p>
  </div>
</section>

<div class="divider"></div>

<section id="estrategia">
  <div class="max-w">
    <div class="section-label">05 / Estrategia</div>
    <h2>Como atacar el concurso</h2>
    <p style="color:var(--muted);font-size:15px;max-width:600px;margin-bottom:32px;font-weight:300;">Un equipo bien coordinado resuelve mas problemas que uno con mejor conocimiento tecnico pero mala comunicacion. Sigue este protocolo desde el primer simulacro.</p>
    <div style="overflow-x:auto;margin-bottom:40px;">
      <table class="timeline-table">
        <thead><tr><th style="width:130px">Tiempo</th><th style="width:140px">Fase</th><th>Que hacer</th></tr></thead>
        <tbody>
          <tr><td><span class="time-badge">0:00–0:15</span></td><td class="td-phase">Primera lectura</td><td>Los 3 leen todos los problemas en paralelo. Anotan dificultad estimada: Facil, Medio o Dificil. No empezar a codear todavia.</td></tr>
          <tr><td><span class="time-badge">0:15–0:30</span></td><td class="td-phase">Clasificacion</td><td>Identificar los 2-3 problemas mas faciles (guaranteed solves) y 1-2 de dificultad media. Ignorar los imposibles por ahora.</td></tr>
          <tr><td><span class="time-badge">0:30–2:00</span></td><td class="td-phase">Ataque inicial</td><td>El que tenga solucion mas clara va a la PC primero. Los otros 2 resuelven en papel. Objetivo: 2-3 AC antes de la hora 2.</td></tr>
          <tr><td><span class="time-badge">2:00–3:30</span></td><td class="td-phase">Momentum</td><td>Rotar en la PC segun quien tenga solucion lista. Si alguien lleva 20 min bloqueado, cambiar de problema. Revisar el scoreboard.</td></tr>
          <tr><td><span class="time-badge">3:30–4:30</span></td><td class="td-phase">Problemas dificiles</td><td>Atacar el problema mas dificil que parezca abordable. Uno piensa en voz alta, los otros validan el approach antes de codear.</td></tr>
          <tr><td><span class="time-badge">4:30–5:00</span></td><td class="td-phase">Cierre</td><td>Intentar submissions pendientes. Revisar problemas con WA. Ultimos 15 min: no empezar nada nuevo. Solo limpiar lo que esta casi listo.</td></tr>
        </tbody>
      </table>
    </div>
    <h3 style="margin-bottom:20px;font-size:17px;">Identificar el algoritmo rapido</h3>
    <p style="color:var(--muted);font-size:14px;margin-bottom:20px;">Al leer un problema por primera vez, clasificalo en menos de 2 minutos usando estas senales:</p>
    <div class="signals-grid">
      <div class="signal-card"><span class="signal-tag">n &le; 20</span><span class="signal-text">Bitmask DP / Backtracking / Fuerza bruta</span></div>
      <div class="signal-card"><span class="signal-tag">n &le; 500</span><span class="signal-text">DP clasica O(n2) / Floyd-Warshall</span></div>
      <div class="signal-card"><span class="signal-tag">n &le; 10^5 + queries</span><span class="signal-text">Segment Tree / BIT / DSU</span></div>
      <div class="signal-card"><span class="signal-tag">Grafo con pesos</span><span class="signal-text">Dijkstra / Bellman-Ford / MST</span></div>
      <div class="signal-card"><span class="signal-tag">Minimo de maximo</span><span class="signal-text">Busqueda binaria + verificador</span></div>
      <div class="signal-card"><span class="signal-tag">Cadenas / patrones</span><span class="signal-text">KMP / Z-function / Hashing</span></div>
      <div class="signal-card"><span class="signal-tag">Maximizar asignaciones</span><span class="signal-text">Matching bipartito / Flujo maximo</span></div>
      <div class="signal-card"><span class="signal-tag">Geometria</span><span class="signal-text">Sweep line / Convex hull</span></div>
    </div>
  </div>
</section>

<div class="divider"></div>

<section id="temas">
  <div class="max-w">
    <div class="section-label">06 / Cobertura</div>
    <h2>Mapa de temas</h2>
    <p style="color:var(--muted);font-size:15px;max-width:600px;margin-bottom:32px;font-weight:300;">Los temas estan organizados por fase de preparacion. F1 = base esencial, F2 = intermedio, F3 = nivel alto.</p>
    <div class="topic-map">
      <div class="topic-card">
        <div class="tc-head"><div class="tc-icon" style="background:var(--purple-dim)">DP</div><div class="tc-title">Programacion dinamica</div></div>
        <div class="tc-items">
          <div class="tc-item-row"><span class="tc-badge f1">F1</span><span class="tc-item-text">LCS, LIS, knapsack 0/1, coin change</span></div>
          <div class="tc-item-row"><span class="tc-badge f2">F2</span><span class="tc-item-text">Bitmask DP, DP en intervalos</span></div>
          <div class="tc-item-row"><span class="tc-badge f2">F2</span><span class="tc-item-text">DP en arboles (rerooting, tree knapsack)</span></div>
          <div class="tc-item-row"><span class="tc-badge f3">F3</span><span class="tc-item-text">Convex Hull Trick, D&C DP</span></div>
          <div class="tc-item-row"><span class="tc-badge f3">F3</span><span class="tc-item-text">Hibridos: DP + greedy, DP + constructive</span></div>
        </div>
      </div>
      <div class="topic-card">
        <div class="tc-head"><div class="tc-icon" style="background:var(--blue-dim)">GR</div><div class="tc-title">Grafos</div></div>
        <div class="tc-items">
          <div class="tc-item-row"><span class="tc-badge f1">F1</span><span class="tc-item-text">BFS, DFS, componentes, Dijkstra</span></div>
          <div class="tc-item-row"><span class="tc-badge f1">F1</span><span class="tc-item-text">Bellman-Ford, Floyd-Warshall</span></div>
          <div class="tc-item-row"><span class="tc-badge f2">F2</span><span class="tc-item-text">Arboles: LCA, diametro, centroid</span></div>
          <div class="tc-item-row"><span class="tc-badge f3">F3</span><span class="tc-item-text">Flujo maximo (Dinic), matching bipartito</span></div>
          <div class="tc-item-row"><span class="tc-badge f3">F3</span><span class="tc-item-text">SCC (Tarjan / Kosaraju)</span></div>
        </div>
      </div>
      <div class="topic-card">
        <div class="tc-head"><div class="tc-icon" style="background:var(--green-dim)">MA</div><div class="tc-title">Matematicas</div></div>
        <div class="tc-items">
          <div class="tc-item-row"><span class="tc-badge f1">F1</span><span class="tc-item-text">Aritmetica modular, criba, primos</span></div>
          <div class="tc-item-row"><span class="tc-badge f1">F1</span><span class="tc-item-text">Combinatoria basica, C(n,k) mod p</span></div>
          <div class="tc-item-row"><span class="tc-badge f2">F2</span><span class="tc-item-text">CRT, GCD extendido, exp. de matrices</span></div>
          <div class="tc-item-row"><span class="tc-badge f2">F2</span><span class="tc-item-text">Inclusion-exclusion, Lucas</span></div>
          <div class="tc-item-row"><span class="tc-badge f3">F3</span><span class="tc-item-text">Teoria de juegos (Sprague-Grundy)</span></div>
        </div>
      </div>
      <div class="topic-card">
        <div class="tc-head"><div class="tc-icon" style="background:var(--coral-dim)">DS</div><div class="tc-title">Estructuras de datos</div></div>
        <div class="tc-items">
          <div class="tc-item-row"><span class="tc-badge f1">F1</span><span class="tc-item-text">Pilas, colas, heaps, DSU (Union-Find)</span></div>
          <div class="tc-item-row"><span class="tc-badge f2">F2</span><span class="tc-item-text">Segment tree (punto y rango)</span></div>
          <div class="tc-item-row"><span class="tc-badge f2">F2</span><span class="tc-item-text">BIT / Fenwick tree, sparse table (RMQ)</span></div>
          <div class="tc-item-row"><span class="tc-badge f3">F3</span><span class="tc-item-text">Segment tree con lazy propagation</span></div>
          <div class="tc-item-row"><span class="tc-badge f3">F3</span><span class="tc-item-text">Treap, estructuras persistentes</span></div>
        </div>
      </div>
      <div class="topic-card">
        <div class="tc-head"><div class="tc-icon" style="background:var(--amber-dim)">ST</div><div class="tc-title">Strings</div></div>
        <div class="tc-items">
          <div class="tc-item-row"><span class="tc-badge f2">F2</span><span class="tc-item-text">Hashing polinomial</span></div>
          <div class="tc-item-row"><span class="tc-badge f3">F3</span><span class="tc-item-text">KMP, funcion Z</span></div>
          <div class="tc-item-row"><span class="tc-badge f3">F3</span><span class="tc-item-text">Suffix array + LCP array</span></div>
          <div class="tc-item-row"><span class="tc-badge f3">F3</span><span class="tc-item-text">Aho-Corasick (multi-patron)</span></div>
          <div class="tc-item-row"><span class="tc-badge f3">F3</span><span class="tc-item-text">Manacher (palindromos)</span></div>
        </div>
      </div>
      <div class="topic-card">
        <div class="tc-head"><div class="tc-icon" style="background:rgba(156,163,175,0.12)">GE</div><div class="tc-title">Geometria y otros</div></div>
        <div class="tc-items">
          <div class="tc-item-row"><span class="tc-badge f3">F3</span><span class="tc-item-text">Geometria basica: punto, linea, poligono</span></div>
          <div class="tc-item-row"><span class="tc-badge f3">F3</span><span class="tc-item-text">Convex hull (Graham / Jarvis)</span></div>
          <div class="tc-item-row"><span class="tc-badge f3">F3</span><span class="tc-item-text">Interseccion de segmentos</span></div>
          <div class="tc-item-row"><span class="tc-badge f1">F1</span><span class="tc-item-text">Ad-hoc / constructivos, base para todos</span></div>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="divider"></div>

<section id="inscripcion">
  <div class="max-w">
    <div class="section-label">07 / Como participar</div>
    <h2>Inscripcion</h2>
    <div class="insc-box">
      <div class="insc-title">Quieres competir?</div>
      <div class="insc-sub">Forma tu equipo de 3 personas de la misma universidad y registralo antes de la fecha limite. No se necesita experiencia previa en concursos.</div>
      <div class="insc-steps">
        <div class="insc-step">
          <div class="insc-step-num">PASO 01</div>
          <div class="insc-step-title">Forma tu equipo</div>
          <div class="insc-step-desc">Busca 2 companeros de tu universidad. Los 3 deben ser estudiantes universitarios activos.</div>
        </div>
        <div class="insc-step">
          <div class="insc-step-num">PASO 02</div>
          <div class="insc-step-title">Define un nombre</div>
          <div class="insc-step-desc">Elige un nombre para el equipo. Aparecera en el scoreboard publico durante los concursos.</div>
        </div>
        <div class="insc-step">
          <div class="insc-step-num">PASO 03</div>
          <div class="insc-step-title">Envia tu inscripcion</div>
          <div class="insc-step-desc">Manda un correo con nombres, correos y universidad de los 3 integrantes a josue.garcia@anahuac.mx</div>
        </div>
        <div class="insc-step">
          <div class="insc-step-num">PASO 04</div>
          <div class="insc-step-title">Preparate</div>
          <div class="insc-step-desc">Practica en Codeforces. Participa en la Fecha 0 el 11 de abril. Llega listo al 18 de abril.</div>
        </div>
      </div>
      <div class="deadline-badge">Fecha limite de inscripcion: 7 de abril de 2026, 14:00 hrs</div>
    </div>
  </div>
</section>

<div class="divider"></div>

<section id="problemset">
  <div class="max-w">
    <div class="section-label">08 / Practica</div>
    <h2>Problemset</h2>
    <p style="color:var(--muted);font-size:15px;max-width:600px;margin-bottom:32px;font-weight:300;">Coleccion de problemas seleccionados para entrenar los temas cubiertos en esta guia. Organizados por tema y dificultad.</p>
    <a href="/icpc/problemset.php" style="display:inline-flex;align-items:center;gap:10px;padding:14px 22px;background:var(--green-dim);border:1px solid rgba(45,254,154,0.25);border-radius:var(--radius);color:var(--green);font-family:var(--font-mono);font-size:13px;letter-spacing:0.04em;text-transform:uppercase;text-decoration:none;transition:background .2s, border-color .2s;" onmouseover="this.style.background='rgba(74,240,160,0.2)';this.style.borderColor='rgba(45,254,154,0.4)'" onmouseout="this.style.background='var(--green-dim)';this.style.borderColor='rgba(45,254,154,0.25)'">Ir al Problemset &rarr;</a>
  </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>

<script>
  const sections = document.querySelectorAll('section[id]');
  const navLinks = document.querySelectorAll('.nav-links a');
  window.addEventListener('scroll', () => {
    let current = '';
    sections.forEach(s => { if (window.scrollY >= s.offsetTop - 80) current = s.id; });
    navLinks.forEach(a => { a.style.color = a.getAttribute('href') === '#' + current ? 'var(--text)' : ''; });
  }, { passive: true });
</script>
</body>
</html>