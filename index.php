<?php
declare(strict_types=1);
header('Content-Type: text/html; charset=UTF-8');
require_once __DIR__ . '/includes/db.php';

$latest = [];
try {
    $stmt = db()->query(
        "SELECT slug, title, excerpt, body_md, published_at
         FROM posts WHERE status='published'
         ORDER BY published_at DESC LIMIT 3"
    );
    $latest = $stmt->fetchAll();
} catch (Throwable $e) {
    $latest = [];
}

function h(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Yeisen Kenneth // :)</title>
<meta name="description" content="IT Engineering student. Systems architecture, algorithmic optimization, full-stack development.">
<link rel="icon" type="image/png" href="/img/icono.png">
<link rel="apple-touch-icon" href="/img/icono.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=Space+Mono:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
<style>
  :root {
    --bg: #080a0f;
    --bg2: #0d1117;
    --surface: #111620;
    --border: #1e2736;
    --accent: #4af0a0;
    --accent2: #00c4ff;
    --accent3: #ff6b35;
    --text: #e8edf5;
    --muted: #5a6a82;
    --dim: #2a3648;
  }
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  html { scroll-behavior: smooth; }
  body {
    background: var(--bg);
    color: var(--text);
    font-family: 'Space Mono', monospace;
    overflow-x: hidden;
    cursor: none;
  }

  .cursor-main {
    width: 12px; height: 12px;
    background: var(--accent);
    border-radius: 50%;
    position: fixed; top: 0; left: 0;
    pointer-events: none; z-index: 9999;
    transform: translate(-50%, -50%);
    transition: width 0.15s, height 0.15s, background 0.15s;
    mix-blend-mode: difference;
  }
  .cursor-main.hover { width: 40px; height: 40px; }

  body::before {
    content: ''; position: fixed; inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='1'/%3E%3C/svg%3E");
    opacity: 0.025; pointer-events: none; z-index: 1000;
  }
  .grid-bg {
    position: fixed; inset: 0;
    background-image:
      linear-gradient(rgba(74,240,160,0.03) 1px, transparent 1px),
      linear-gradient(90deg, rgba(74,240,160,0.03) 1px, transparent 1px);
    background-size: 60px 60px;
    pointer-events: none; z-index: 0;
  }
  .glow-blob {
    position: fixed; border-radius: 50%;
    filter: blur(120px); opacity: 0.25;
    pointer-events: none; z-index: 0;
  }
  .glow-1 { width: 400px; height: 400px; background: var(--accent); top: -100px; right: -100px; }
  .glow-2 { width: 500px; height: 500px; background: var(--accent2); bottom: -200px; left: -200px; opacity: 0.15; }

  /* NAV */
  nav {
    position: fixed; top: 0; left: 0; right: 0;
    z-index: 100;
    padding: 18px 48px;
    display: flex; justify-content: space-between; align-items: center;
    background: rgba(8,10,15,0.85);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid rgba(74,240,160,0.06);
  }
  .nav-logo {
    display: flex; align-items: center; gap: 10px;
    font-family: 'Syne',sans-serif; font-weight: 800;
    font-size: 1.25rem; color: var(--text); letter-spacing: 0.02em;
  }
  .nav-logo img { width: 28px; height: 28px; border-radius: 6px; }
  .nav-logo span { color: var(--accent); }
  .nav-links { list-style: none; display: flex; gap: 28px; align-items: center; }
  #nav-toggle { display: none; }
  .nav-burger {
    display: none;
    width: 40px; height: 40px;
    cursor: pointer;
    position: relative;
    border: 1px solid var(--border);
    border-radius: 6px;
    background: rgba(17,22,32,0.6);
    transition: border-color 0.2s;
  }
  .nav-burger:hover { border-color: var(--accent); }
  .nav-burger span,
  .nav-burger span::before,
  .nav-burger span::after {
    content: '';
    position: absolute;
    left: 10px; right: 10px;
    height: 2px;
    background: var(--accent);
    border-radius: 2px;
    transition: transform 0.25s, opacity 0.25s, top 0.25s;
  }
  .nav-burger span { top: 50%; transform: translateY(-50%); }
  .nav-burger span::before { top: -8px; }
  .nav-burger span::after  { top:  8px; }
  #nav-toggle:checked ~ .nav-burger span { background: transparent; }
  #nav-toggle:checked ~ .nav-burger span::before { top: 0; transform: rotate(45deg); }
  #nav-toggle:checked ~ .nav-burger span::after  { top: 0; transform: rotate(-45deg); }
  .nav-links a {
    color: var(--muted); text-decoration: none;
    font-size: 0.82rem; letter-spacing: 0.08em; text-transform: uppercase;
    transition: color 0.2s;
  }
  .nav-links a:hover { color: var(--accent); }

  /* HERO */
  #about { min-height: 100vh; display: flex; align-items: center; padding-top: 90px; position: relative; z-index: 2; }
  .hero {
    max-width: 1280px; margin: 0 auto;
    padding: 48px 48px 0;
    display: grid; grid-template-columns: 1.2fr 1fr; gap: 64px;
    align-items: center; width: 100%;
  }
  .hero-tag {
    display: inline-flex; align-items: center; gap: 10px;
    padding: 6px 14px; border: 1px solid var(--accent);
    color: var(--accent); font-size: 0.7rem;
    letter-spacing: 0.15em; text-transform: uppercase;
    border-radius: 999px; margin-bottom: 32px;
    background: rgba(74,240,160,0.05);
  }
  .hero-tag::before {
    content: ''; width: 6px; height: 6px;
    background: var(--accent); border-radius: 50%;
    box-shadow: 0 0 8px var(--accent);
    animation: pulse 1.6s infinite;
  }
  @keyframes pulse { 0%,100% { opacity: 1; } 50% { opacity: 0.3; } }

  .hero-name {
    font-family: 'Syne', sans-serif;
    font-weight: 800;
    font-size: clamp(2.8rem, 7.5vw, 6rem);
    line-height: 0.95;
    letter-spacing: -0.03em;
    margin-bottom: 24px;
  }
  .hero-name .line1 { color: var(--text); }
  .hero-name .line2 { color: var(--accent); }
  .hero-name .line3 { color: var(--muted); font-weight: 700; }

  .hero-bio {
    color: #cfd7e4; max-width: 520px;
    font-size: 0.98rem; line-height: 1.7;
    margin-bottom: 32px;
  }
  .hero-cta { display: flex; gap: 16px; flex-wrap: wrap; }
  .btn-primary, .btn-secondary {
    display: inline-flex; align-items: center; gap: 10px;
    padding: 12px 24px;
    font-family: inherit; font-size: 0.8rem;
    letter-spacing: 0.1em; text-transform: uppercase;
    text-decoration: none; cursor: none;
    transition: all 0.2s; border-radius: 4px;
  }
  .btn-primary { background: var(--accent); color: var(--bg); border: 1px solid var(--accent); }
  .btn-primary:hover { background: transparent; color: var(--accent); }
  .btn-secondary { background: transparent; color: var(--text); border: 1px solid var(--border); }
  .btn-secondary:hover { border-color: var(--accent); color: var(--accent); }

  .terminal {
    background: var(--bg2);
    border: 1px solid var(--border);
    border-radius: 8px; overflow: hidden;
    box-shadow: 0 24px 64px rgba(0,0,0,0.6);
    font-size: 0.82rem;
  }
  .terminal-bar {
    display: flex; align-items: center; gap: 8px;
    padding: 10px 14px;
    background: var(--surface);
    border-bottom: 1px solid var(--border);
  }
  .terminal-dot { width: 10px; height: 10px; border-radius: 50%; }
  .td1 { background: #ff5f57; } .td2 { background: #febc2e; } .td3 { background: #28c840; }
  .terminal-title { color: var(--muted); font-size: 0.72rem; margin-left: auto; letter-spacing: 0.1em; }
  .terminal-body { padding: 20px; line-height: 1.7; }
  .t-prompt { color: var(--accent); margin-right: 8px; }
  .t-cmd { color: var(--text); }
  .t-out { color: #a3b1c6; }
  .t-key { color: var(--accent2); }
  .t-val { color: var(--accent); }
  .t-cursor { display: inline-block; width: 8px; height: 14px; background: var(--accent); margin-left: 4px; animation: blink 1s infinite; vertical-align: middle; }
  @keyframes blink { 50% { opacity: 0; } }

  /* MARQUEE — rol repitiéndose (inspirado en el ejemplo) */
  .role-marquee {
    overflow: hidden; position: relative;
    border-top: 1px solid var(--border);
    border-bottom: 1px solid var(--border);
    padding: 22px 0; margin-top: 64px;
    background: rgba(8,10,15,0.4);
  }
  .role-track {
    display: flex;
    align-items: center;
    gap: 56px;
    animation: scroll-x 32s linear infinite;
    white-space: nowrap;
    width: max-content;
    line-height: 1;
  }
  .role-track span {
    font-family: 'Syne', sans-serif;
    font-weight: 700;
    font-size: clamp(1.6rem, 3vw, 2.4rem);
    color: var(--muted);
    letter-spacing: -0.01em;
    line-height: 1;
    display: inline-flex;
    align-items: center;
  }
  .role-track span.accent { color: var(--accent); }
  .role-track em {
    color: var(--accent2);
    font-style: normal;
    font-size: clamp(1.1rem, 2vw, 1.6rem);
    line-height: 1;
    display: inline-flex;
    align-items: center;
    transform: translateY(-0.08em);
  }
  @keyframes scroll-x {
    from { transform: translateX(0); }
    to   { transform: translateX(-50%); }
  }

  /* SECTIONS */
  section { position: relative; z-index: 2; }
  .section-wrap { padding: 120px 48px; max-width: 1280px; margin: 0 auto; }
  .section-header { display: flex; align-items: center; gap: 20px; margin-bottom: 64px; }
  .section-num { color: var(--accent); font-size: 0.82rem; letter-spacing: 0.15em; }
  .section-title { font-family: 'Syne',sans-serif; font-weight: 700; font-size: clamp(1.8rem, 3.5vw, 2.4rem); }
  .section-line { flex: 1; height: 1px; background: linear-gradient(90deg, var(--border), transparent); }

  .section-divider {
    height: 1px; background: linear-gradient(90deg, transparent, var(--border) 20%, var(--border) 80%, transparent);
    margin: 0 48px;
  }

  /* SKILLS */
  .skills-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
  .skill-group {
    padding: 28px; border: 1px solid var(--border);
    background: var(--surface); border-radius: 8px;
    transition: border-color 0.25s, transform 0.25s;
  }
  .skill-group:hover { border-color: var(--accent); transform: translateY(-3px); }
  .skill-group-title {
    font-family: 'Syne',sans-serif; font-weight: 600;
    color: var(--accent); font-size: 0.95rem; margin-bottom: 16px;
    text-transform: uppercase; letter-spacing: 0.06em;
  }
  .skill-tags { display: flex; flex-wrap: wrap; gap: 8px; }
  .skill-tag {
    padding: 5px 12px; background: var(--bg2);
    border: 1px solid var(--dim); border-radius: 4px;
    font-size: 0.78rem; color: #aeb8c9;
  }

  /* PROJECTS — estilo del ejemplo */
  .projects-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; }
  .project-card {
    position: relative;
    padding: 32px; border: 1px solid var(--border);
    background: var(--surface); border-radius: 8px;
    display: flex; flex-direction: column; gap: 18px;
    transition: border-color 0.25s, transform 0.25s;
    overflow: hidden;
  }
  .project-card:hover { border-color: var(--accent); transform: translateY(-3px); }
  .project-card.featured {
    grid-column: span 2;
    display: grid; grid-template-columns: 1.1fr 1fr; gap: 40px;
    border-color: var(--accent);
    background:
      radial-gradient(600px circle at 100% 0%, rgba(74,240,160,0.08), transparent 60%),
      var(--surface);
  }
  .project-card.wide { grid-column: span 2; }
  .project-meta {
    display: flex; align-items: center; gap: 12px;
    font-size: 0.72rem; letter-spacing: 0.12em; text-transform: uppercase;
    color: var(--muted);
  }
  .project-meta .tag-pill {
    padding: 3px 10px; border: 1px solid var(--accent);
    color: var(--accent); border-radius: 999px; font-size: 0.68rem;
    background: rgba(74,240,160,0.06);
  }
  .project-meta .tag-pill.featured { border-color: var(--accent3); color: var(--accent3); background: rgba(255,107,53,0.08); }
  .project-meta .tag-pill.trophy   { border-color: var(--accent2); color: var(--accent2); background: rgba(0,196,255,0.08); }

  .project-name {
    font-family: 'Syne',sans-serif; font-weight: 700;
    font-size: 1.8rem; letter-spacing: -0.02em;
    line-height: 1.1;
  }
  .project-tagline { color: var(--accent2); font-size: 0.92rem; margin-top: 4px; }
  .project-desc { color: #bfc8d8; font-size: 0.95rem; line-height: 1.7; }
  .project-desc strong { color: var(--text); }
  .project-stack { display: flex; flex-wrap: wrap; gap: 6px; margin-top: auto; }
  .stack-tag {
    padding: 3px 10px; background: var(--bg2);
    border: 1px solid var(--dim); border-radius: 4px;
    font-size: 0.72rem; color: var(--muted);
    font-family: 'Space Mono',monospace;
  }
  .project-actions { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 8px; }
  .project-link {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 8px 16px;
    font-size: 0.78rem; letter-spacing: 0.08em; text-transform: uppercase;
    text-decoration: none;
    border: 1px solid var(--border); color: var(--text);
    border-radius: 4px; transition: all 0.2s;
  }
  .project-link:hover { border-color: var(--accent); color: var(--accent); }
  .project-link.primary { background: var(--accent); color: var(--bg); border-color: var(--accent); }
  .project-link.primary:hover { background: transparent; color: var(--accent); }
  .project-link svg { width: 14px; height: 14px; }

  .project-detail-list { list-style: none; display: flex; flex-direction: column; gap: 12px; }
  .project-detail-list li {
    position: relative; padding-left: 22px;
    color: #bfc8d8; font-size: 0.9rem; line-height: 1.65;
  }
  .project-detail-list li::before {
    content: '▸'; position: absolute; left: 0; top: 0;
    color: var(--accent);
  }
  .project-detail-list strong { color: var(--text); }

  /* ICPC banner */
  .icpc-banner {
    margin-top: 32px; padding: 28px 32px;
    border: 1px dashed var(--accent2);
    border-radius: 8px;
    background: linear-gradient(135deg, rgba(0,196,255,0.05), transparent 70%);
    display: flex; justify-content: space-between; align-items: center;
    gap: 24px; flex-wrap: wrap;
  }
  .icpc-banner-title {
    font-family: 'Syne',sans-serif; font-weight: 700; font-size: 1.2rem; color: var(--accent2);
  }
  .icpc-banner p { color: var(--muted); font-size: 0.9rem; margin-top: 4px; }

  /* BLOG PREVIEW */
  .blog-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
  .blog-card {
    padding: 24px; border: 1px solid var(--border);
    background: var(--surface); border-radius: 8px;
    display: flex; flex-direction: column; gap: 10px;
    text-decoration: none; color: var(--text);
    transition: border-color 0.2s, transform 0.2s;
  }
  .blog-card:hover { border-color: var(--accent); transform: translateY(-3px); }
  .blog-card .date { color: var(--muted); font-size: 0.75rem; letter-spacing: 0.08em; }
  .blog-card h3 { font-family: 'Syne',sans-serif; font-weight: 600; font-size: 1.15rem; line-height: 1.3; }
  .blog-card p { color: #aab5c5; font-size: 0.88rem; line-height: 1.55; }
  .blog-card .read { margin-top: auto; color: var(--accent); font-size: 0.78rem; letter-spacing: 0.08em; text-transform: uppercase; }
  .blog-empty {
    padding: 40px; border: 1px dashed var(--border); border-radius: 8px;
    text-align: center; color: var(--muted);
  }

  /* CONTACT */
  .contact-inner { display: grid; grid-template-columns: 1fr 1fr; gap: 64px; align-items: center; }
  .big-text {
    font-family: 'Syne',sans-serif; font-weight: 800;
    font-size: clamp(2.4rem, 5vw, 4rem);
    line-height: 1; letter-spacing: -0.02em;
  }
  .big-text span { color: var(--accent); font-style: italic; font-weight: 500; }
  .contact-left p { color: #bfc8d8; margin: 24px 0 32px; max-width: 440px; }
  .contact-links { display: flex; flex-direction: column; gap: 12px; }
  .contact-item {
    display: flex; align-items: center; gap: 16px;
    padding: 18px 22px; border: 1px solid var(--border);
    background: var(--surface); border-radius: 8px;
    text-decoration: none; color: var(--text);
    transition: border-color 0.2s, transform 0.2s;
    font: inherit; text-align: left; width: 100%; cursor: pointer;
  }
  button.contact-item { font-family: inherit; }
  .contact-item.copied { border-color: var(--accent); }
  .contact-item:hover { border-color: var(--accent); transform: translateX(4px); }
  .contact-item-icon { font-size: 1.4rem; width: 38px; text-align: center; color: var(--accent); }
  .contact-item-info { flex: 1; }
  .contact-item-label { font-size: 0.72rem; letter-spacing: 0.1em; text-transform: uppercase; color: var(--muted); }
  .contact-item-value { color: var(--text); margin-top: 2px; font-size: 0.95rem; }
  .contact-arrow { color: var(--accent); font-size: 1.2rem; }

  /* Latest post highlight (top of home) */
  .latest-post-card {
    position: relative; z-index: 2;
    display: grid;
    grid-template-columns: auto 1fr auto;
    grid-template-rows: auto auto;
    column-gap: 24px; row-gap: 6px;
    align-items: center;
    margin-top: 32px;
    padding: 18px 22px;
    background: linear-gradient(135deg, rgba(74,240,160,0.06), rgba(0,196,255,0.04));
    border: 1px solid rgba(74,240,160,0.22);
    border-radius: 10px;
    color: var(--text); text-decoration: none;
    transition: border-color 0.2s, transform 0.2s, background 0.2s;
  }
  .latest-post-card:hover { border-color: var(--accent); transform: translateY(-2px); }
  .latest-post-kicker {
    grid-row: 1; grid-column: 1;
    color: var(--accent); font-size: 0.7rem; letter-spacing: 0.14em;
    text-transform: uppercase; white-space: nowrap;
  }
  .latest-post-body { grid-row: 1 / span 2; grid-column: 2; min-width: 0; }
  .latest-post-title {
    font-family: 'Syne',sans-serif; font-weight: 600; font-size: 1.05rem;
    line-height: 1.3; color: var(--text);
  }
  .latest-post-excerpt {
    color: #aab5c5; font-size: 0.85rem; line-height: 1.5;
    margin-top: 4px;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;
    overflow: hidden;
  }
  .latest-post-cta {
    grid-row: 1 / span 2; grid-column: 3;
    display: inline-flex; align-items: center; gap: 6px;
    color: var(--accent); font-size: 0.78rem;
    letter-spacing: 0.08em; text-transform: uppercase; white-space: nowrap;
  }
  .latest-post-date {
    grid-row: 2; grid-column: 1;
    color: var(--muted); font-size: 0.72rem; letter-spacing: 0.08em;
  }
  @media (max-width: 720px) {
    .latest-post-card {
      margin-top: 24px;
      grid-template-columns: 1fr;
      grid-template-rows: auto auto auto auto;
    }
    .latest-post-kicker, .latest-post-body, .latest-post-cta, .latest-post-date {
      grid-column: 1; grid-row: auto;
    }
  }

  /* Global footer */
  .site-footer {
    padding: 32px 48px 24px;
    border-top: 1px solid rgba(74,240,160,0.08);
    color: var(--muted); font-size: 0.82rem;
    position: relative; z-index: 2;
  }
  .site-footer .footer-inner {
    display: flex; justify-content: space-between; align-items: flex-start;
    gap: 24px; flex-wrap: wrap; max-width: 1200px; margin: 0 auto;
  }
  .site-footer .footer-brand .footer-name { font-weight: 600; letter-spacing: 0.02em; }
  .site-footer .footer-brand .footer-desc { color: var(--muted); font-size: 0.78rem; margin-top: 4px; }
  .site-footer .footer-links { display: flex; gap: 18px; align-items: center; flex-wrap: wrap; }
  .site-footer .footer-link,
  .site-footer .footer-email {
    color: var(--muted); background: transparent; border: 0; padding: 4px 2px;
    font: inherit; cursor: pointer; letter-spacing: 0.02em;
    border-bottom: 1px dashed transparent; transition: color 0.2s, border-color 0.2s;
  }
  .site-footer .footer-link:hover,
  .site-footer .footer-email:hover,
  .site-footer .footer-email:focus-visible {
    color: var(--accent); border-bottom-color: var(--accent); outline: none;
  }
  .site-footer .footer-email.copied { color: var(--accent); border-bottom-color: var(--accent); }
  .site-footer .footer-copy {
    max-width: 1200px; margin: 18px auto 0; font-size: 0.72rem;
    color: var(--muted); opacity: 0.7; text-align: center;
  }
  .foot-accent { color: var(--accent); }
  @media (max-width: 720px) {
    .site-footer { padding: 24px 20px; }
    .site-footer .footer-inner { flex-direction: column; align-items: flex-start; gap: 14px; }
  }

  .reveal { opacity: 0; transform: translateY(20px); transition: opacity 0.7s, transform 0.7s; }
  .reveal.visible { opacity: 1; transform: translateY(0); }

  @media (max-width: 900px) {
    body { cursor: auto; }
    .cursor-main { display: none; }
    .hero { grid-template-columns: 1fr; gap: 32px; padding: 24px; }
    .skills-grid, .blog-grid, .projects-grid { grid-template-columns: 1fr; }
    .project-card.featured, .project-card.wide { grid-column: span 1; grid-template-columns: 1fr; gap: 20px; }
    .contact-inner { grid-template-columns: 1fr; gap: 32px; }
    .section-wrap { padding: 80px 24px; }
    nav { padding: 14px 20px; flex-wrap: wrap; }
    .nav-burger { display: block; order: 2; }
    .nav-links {
      order: 3;
      flex-basis: 100%;
      display: none;
      flex-direction: column;
      gap: 4px;
      margin-top: 14px;
      padding: 14px 0 4px;
      border-top: 1px solid var(--border);
    }
    #nav-toggle:checked ~ .nav-links { display: flex; }
    .nav-links a {
      display: block;
      padding: 10px 8px;
      font-size: 0.85rem;
    }
  }
</style>
</head>
<body>

<div class="cursor-main" id="cursorMain"></div>
<div class="grid-bg"></div>
<div class="glow-blob glow-1"></div>
<div class="glow-blob glow-2"></div>

<!-- NAV (partial global) -->
<?php require __DIR__ . '/includes/nav.php'; ?>

<!-- HERO -->
<section id="about">
  <div class="hero">
    <div class="hero-left">
      <div class="hero-tag">Available for opportunities</div>
      <h1 class="hero-name">
        <span class="line1">YEISEN</span><br>
        <span class="line2">KENNETH</span><br>
        <span class="line3">LÓPEZ REYES</span>
      </h1>
      <p class="hero-bio">
        IT Engineering student at Universidad Anáhuac with a focus on
        systems architecture, algorithmic optimization, and full-stack development.
        I build things that are precise, resilient, and mathematically grounded.
      </p>
      <div class="hero-cta">
        <a href="#projects" class="btn-primary">
          View Projects
          <svg viewBox="0 0 16 16" fill="none" width="14" height="14">
            <path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </a>
        <a href="#contact" class="btn-secondary">Get in touch</a>
      </div>

      <?php if (!empty($latest[0])):
        $featured = $latest[0];
        $fExcerpt = $featured['excerpt'] ?? '';
        if ($fExcerpt === '' || $fExcerpt === null) {
          $raw = $featured['body_md'] ?? '';
          $fExcerpt = trim(preg_replace('/\s+/', ' ', strip_tags((string)$raw)));
          if (mb_strlen($fExcerpt) > 160) $fExcerpt = mb_substr($fExcerpt, 0, 157) . '…';
        }
      ?>
      <a class="latest-post-card" href="/blog/post.php?slug=<?= h($featured['slug']) ?>">
        <span class="latest-post-kicker">// Latest post</span>
        <div class="latest-post-body">
          <h3 class="latest-post-title"><?= h($featured['title']) ?></h3>
          <?php if ($fExcerpt !== ''): ?>
            <p class="latest-post-excerpt"><?= nl2br(h($fExcerpt)) ?></p>
          <?php endif; ?>
        </div>
        <span class="latest-post-cta">
          Read post
          <svg viewBox="0 0 16 16" fill="none" width="12" height="12" aria-hidden="true">
            <path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </span>
        <span class="latest-post-date"><?= h(date('M d, Y', strtotime($featured['published_at']))) ?></span>
      </a>
      <?php endif; ?>
    </div>

    <div class="hero-right">
      <div class="terminal">
        <div class="terminal-bar">
          <div class="terminal-dot td1"></div>
          <div class="terminal-dot td2"></div>
          <div class="terminal-dot td3"></div>
          <div class="terminal-title">yeisen@portfolio ~ zsh</div>
        </div>
        <div class="terminal-body">
          <div><span class="t-prompt">$</span><span class="t-cmd">whoami</span></div>
          <div class="t-out">Yeisen Kenneth López Reyes</div>
          <br>
          <div><span class="t-prompt">$</span><span class="t-cmd">cat profile.json</span></div>
          <div class="t-out">{</div>
          <div class="t-out">&nbsp;&nbsp;<span class="t-key">"role"</span>: <span class="t-val">"IT Engineering Student"</span>,</div>
          <div class="t-out">&nbsp;&nbsp;<span class="t-key">"university"</span>: <span class="t-val">"Anáhuac"</span>,</div>
          <div class="t-out">&nbsp;&nbsp;<span class="t-key">"focus"</span>: [</div>
          <div class="t-out">&nbsp;&nbsp;&nbsp;&nbsp;<span class="t-val">"Systems Architecture"</span>,</div>
          <div class="t-out">&nbsp;&nbsp;&nbsp;&nbsp;<span class="t-val">"Algorithm Optimization"</span>,</div>
          <div class="t-out">&nbsp;&nbsp;&nbsp;&nbsp;<span class="t-val">"Competitive Programming"</span></div>
          <div class="t-out">&nbsp;&nbsp;],</div>
          <div class="t-out">&nbsp;&nbsp;<span class="t-key">"status"</span>: <span class="t-val">"building things"</span></div>
          <div class="t-out">}</div>
          <br>
          <div><span class="t-prompt">$</span><span class="t-cursor"></span></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ROLE MARQUEE -->
<div class="role-marquee" aria-hidden="true">
  <div class="role-track">
    <?php for ($i = 0; $i < 2; $i++): ?>
      <span>IT Engineer</span><em>✦</em>
      <span class="accent">ICPC National Finalist</span><em>✦</em>
      <span>Full-Stack Developer</span><em>✦</em>
      <span class="accent">Systems Architect</span><em>✦</em>
      <span>Competitive Programmer</span><em>✦</em>
    <?php endfor; ?>
  </div>
</div>

<!-- SKILLS -->
<section id="skills">
  <div class="section-wrap">
    <div class="section-header reveal">
      <span class="section-num">01 /</span>
      <h2 class="section-title">Skills</h2>
      <div class="section-line"></div>
    </div>

    <div class="skills-grid">
      <div class="skill-group reveal">
        <div class="skill-group-title">Coding Languages</div>
        <div class="skill-tags">
          <span class="skill-tag">C</span>
          <span class="skill-tag">C++</span>
          <span class="skill-tag">C#</span>
          <span class="skill-tag">Java</span>
          <span class="skill-tag">Dart / Flutter</span>
          <span class="skill-tag">Python</span>
          <span class="skill-tag">JS</span>
          <span class="skill-tag">SQL</span>
        </div>
      </div>
      <div class="skill-group reveal">
        <div class="skill-group-title">Frameworks &amp; Development</div>
        <div class="skill-tags">
          <span class="skill-tag">Spring Boot</span>
          <span class="skill-tag">FastAPI</span>
          <span class="skill-tag">Flutter</span>
          <span class="skill-tag">Docker</span>
          <span class="skill-tag">PostgreSQL</span>
          <span class="skill-tag">Redis</span>
          <span class="skill-tag">REST APIs</span>
          <span class="skill-tag">WebRTC</span>
        </div>
      </div>
      <div class="skill-group reveal">
        <div class="skill-group-title">Systems &amp; Infrastructure</div>
        <div class="skill-tags">
          <span class="skill-tag">Linux (Ubuntu / Fedora / Debian / RHEL)</span>
          <span class="skill-tag">Cisco</span>
          <span class="skill-tag">Huawei</span>
          <span class="skill-tag">Nginx</span>
          <span class="skill-tag">MariaDB</span>
          <span class="skill-tag">MQTT</span>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="section-divider"></div>

<!-- PROJECTS -->
<section id="projects">
  <div class="section-wrap">
    <div class="section-header reveal">
      <span class="section-num">02 /</span>
      <h2 class="section-title">Projects</h2>
      <div class="section-line"></div>
    </div>

    <div class="projects-grid">

      <!-- SILEX — FEATURED -->
      <article class="project-card featured reveal">
        <div style="display:flex; flex-direction: column; gap: 16px;">
          <div class="project-meta">
            <span class="tag-pill featured">featured</span>
            <span>001</span>
            <span>security · full-stack</span>
          </div>
          <div>
            <div class="project-name">Silex</div>
            <div class="project-tagline">End-to-end encrypted messaging, built around privacy and resilience</div>
          </div>
          <p class="project-desc">
            <strong>Security-first messaging app</strong> with end-to-end encryption at its core.
            Full front and back end, architecture designed around communication privacy, key management
            and resilience to compromise. Name derived from the hardness of <em>flint</em>.
          </p>
          <div class="project-stack">
            <span class="stack-tag">e2e encryption</span>
            <span class="stack-tag">security architecture</span>
            <span class="stack-tag">key management</span>
            <span class="stack-tag">full-stack</span>
          </div>
          <div class="project-actions">
            <a href="https://github.com/YeisenK/Silex" target="_blank" rel="noopener" class="project-link primary">
              GitHub
              <svg viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
          </div>
        </div>
        <div>
          <ul class="project-detail-list">
            <li><strong>End-to-end encryption</strong> — messages encrypted on-device; server never sees plaintext.</li>
            <li><strong>Resilient key management</strong> — designed so a compromised server can't expose past conversations.</li>
            <li><strong>Full-stack architecture</strong> — complete pipeline from client UI to backend services, designed around the security boundary.</li>
            <li><strong>Privacy-first design</strong> — every feature evaluated against what the server is allowed to learn.</li>
          </ul>
        </div>
      </article>

      <!-- AGROCORE -->
      <article class="project-card reveal">
        <div class="project-meta">
          <span class="tag-pill">full-stack · iot</span>
          <span>002</span>
        </div>
        <div>
          <div class="project-name">AgroCore</div>
          <div class="project-tagline">Full-stack agricultural platform on microkernel architecture</div>
        </div>
        <p class="project-desc">
          End-to-end agricultural system from hardware to dashboard — embedded devices,
          cloud infrastructure and real-time IoT data. Production server stack on a
          Raspberry Pi 5 with LoRa + ESP8266 sensor nodes. Led the team as project manager.
        </p>
        <div class="project-stack">
          <span class="stack-tag">raspberry pi 5</span>
          <span class="stack-tag">nginx</span>
          <span class="stack-tag">mariadb</span>
          <span class="stack-tag">mqtt</span>
          <span class="stack-tag">lora</span>
          <span class="stack-tag">esp8266</span>
        </div>
        <div class="project-actions">
          <a href="https://github.com/YeisenK/AgroCore_Local" target="_blank" rel="noopener" class="project-link primary">GitHub →</a>
        </div>
      </article>

      <!-- STRENGTH LABS -->
      <article class="project-card reveal">
        <div class="project-meta">
          <span class="tag-pill">mobile</span>
          <span>003</span>
        </div>
        <div>
          <div class="project-name">Strength Labs</div>
          <div class="project-tagline">Mathematical training optimization</div>
        </div>
        <p class="project-desc">
          Training app driven by mathematical fatigue-accumulation and recovery-curve models.
          Dynamically adjusts training volume and plan structure based on the computed fatigue state.
        </p>
        <div class="project-stack">
          <span class="stack-tag">flutter</span>
          <span class="stack-tag">mathematical modeling</span>
          <span class="stack-tag">full-stack</span>
        </div>
        <div class="project-actions">
          <a href="https://github.com/YeisenK/StrengthLabs" target="_blank" rel="noopener" class="project-link">Frontend →</a>
          <a href="https://github.com/YeisenK/StrengthLabsBackend" target="_blank" rel="noopener" class="project-link">Backend →</a>
        </div>
      </article>

      <!-- ICPC -->
      <article class="project-card wide reveal">
        <div class="project-meta">
          <span class="tag-pill trophy">🏆 national finalist</span>
          <span>004</span>
          <span>competitive programming</span>
        </div>
        <div>
          <div class="project-name">ICPC</div>
          <div class="project-tagline">National Finalist — ICPC Mexico 2025</div>
        </div>
        <p class="project-desc" style="max-width: 720px;">
          Solutions and preparation material from competing in the
          <strong>ICPC Mexico 2025</strong>, where I reached the national finals.
          Covers graph algorithms, dynamic programming, mathematical optimization,
          and complexity-constrained implementations under contest conditions.
        </p>
        <div class="project-stack">
          <span class="stack-tag">c++</span>
          <span class="stack-tag">graph algorithms</span>
          <span class="stack-tag">dynamic programming</span>
          <span class="stack-tag">complexity analysis</span>
        </div>
        <div class="project-actions">
          <a href="https://github.com/YeisenK/ICPC" target="_blank" rel="noopener" class="project-link primary">GitHub →</a>
          <a href="/icpc/icpc.php" class="project-link">Explore ICPC Hub →</a>
          <a href="/icpc/problemset.php" class="project-link">Problem Set →</a>
        </div>

        <div class="icpc-banner">
          <div>
            <div class="icpc-banner-title">A dedicated space for competitive programming</div>
            <p>Contest-ready templates, problem breakdowns, complexity notes, and training material.</p>
          </div>
          <a href="/icpc/icpc.php" class="btn-primary" style="margin: 0;">
            Enter ICPC Hub →
          </a>
        </div>
      </article>

    </div>
  </div>
</section>

<div class="section-divider"></div>

<!-- BLOG PREVIEW -->
<section id="blog">
  <div class="section-wrap">
    <div class="section-header reveal">
      <span class="section-num">03 /</span>
      <h2 class="section-title">Latest from the blog</h2>
      <div class="section-line"></div>
      <a href="/blog/" class="btn-secondary">All posts →</a>
    </div>

    <?php if (!empty($latest)): ?>
      <div class="blog-grid">
        <?php foreach ($latest as $p): ?>
          <a class="blog-card reveal" href="/blog/post.php?slug=<?= h($p['slug']) ?>">
            <div class="date"><?= h(date('M d, Y', strtotime($p['published_at']))) ?></div>
            <h3><?= h($p['title']) ?></h3>
            <?php if (!empty($p['excerpt'])): ?>
              <p><?= nl2br(h($p['excerpt'])) ?></p>
            <?php endif; ?>
            <span class="read">Read post →</span>
          </a>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="blog-empty reveal">
        <p>New writing coming soon. <a href="/blog/">Open the blog →</a></p>
      </div>
    <?php endif; ?>
  </div>
</section>

<div class="section-divider"></div>

<!-- CONTACT -->
<section id="contact">
  <div class="section-wrap">
    <div class="section-header reveal">
      <span class="section-num">04 /</span>
      <h2 class="section-title">Contact</h2>
      <div class="section-line"></div>
    </div>

    <div class="contact-inner">
      <div class="contact-left reveal">
        <div class="big-text">Let's<br><span>build</span><br>something.</div>
        <p>Open to internships, collaborations, and interesting engineering problems. If you're working on something that demands precision and rigorous thinking — let's talk.</p>
        <a href="https://github.com/YeisenK" target="_blank" rel="noopener" class="btn-primary">
          GitHub Profile
          <svg viewBox="0 0 16 16" fill="none" width="14" height="14">
            <path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </a>
      </div>

      <div class="contact-links reveal">
        <a href="https://www.linkedin.com/in/yeisen-kenneth-l%C3%B3pez-reyes-a423b633b" target="_blank" rel="noopener" class="contact-item">
          <div class="contact-item-icon">💼</div>
          <div class="contact-item-info">
            <div class="contact-item-label">LinkedIn</div>
            <div class="contact-item-value">Yeisen Kenneth López Reyes</div>
          </div>
          <div class="contact-arrow">→</div>
        </a>
        <a href="https://github.com/YeisenK" target="_blank" rel="noopener" class="contact-item">
          <div class="contact-item-icon">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
              <path d="M12 2C6.477 2 2 6.477 2 12c0 4.418 2.865 8.166 6.839 9.489.5.092.682-.217.682-.482 0-.237-.009-.868-.013-1.703-2.782.604-3.369-1.342-3.369-1.342-.454-1.154-1.11-1.462-1.11-1.462-.908-.62.069-.607.069-.607 1.003.07 1.531 1.03 1.531 1.03.892 1.529 2.341 1.087 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.11-4.555-4.943 0-1.091.39-1.984 1.029-2.683-.103-.253-.446-1.27.098-2.647 0 0 .84-.268 2.75 1.025A9.578 9.578 0 0112 6.836c.85.004 1.705.114 2.504.336 1.909-1.293 2.747-1.025 2.747-1.025.546 1.377.202 2.394.1 2.647.64.699 1.028 1.592 1.028 2.683 0 3.842-2.339 4.687-4.566 4.935.359.309.678.919.678 1.852 0 1.336-.012 2.415-.012 2.743 0 .267.18.578.688.48C19.138 20.163 22 16.418 22 12c0-5.523-4.477-10-10-10z" fill="currentColor"/>
            </svg>
          </div>
          <div class="contact-item-info">
            <div class="contact-item-label">GitHub</div>
            <div class="contact-item-value">github.com/YeisenK</div>
          </div>
          <div class="contact-arrow">→</div>
        </a>
        <button type="button" class="contact-item footer-email" data-email="me@yeisen.dev"
                aria-label="Copiar correo me@yeisen.dev al portapapeles">
          <div class="contact-item-icon">✉</div>
          <div class="contact-item-info">
            <div class="contact-item-label">Email</div>
            <div class="contact-item-value" data-copy-label>me@yeisen.dev</div>
          </div>
          <div class="contact-arrow">⧉</div>
        </button>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

<script>
  const cursor = document.getElementById('cursorMain');
  document.addEventListener('mousemove', e => {
    cursor.style.left = e.clientX + 'px';
    cursor.style.top  = e.clientY + 'px';
  });
  document.querySelectorAll('a, button, .project-card, .skill-group, .blog-card').forEach(el => {
    el.addEventListener('mouseenter', () => cursor.classList.add('hover'));
    el.addEventListener('mouseleave', () => cursor.classList.remove('hover'));
  });
  const observer = new IntersectionObserver(entries => {
    entries.forEach((entry, i) => {
      if (entry.isIntersecting) {
        setTimeout(() => entry.target.classList.add('visible'), i * 80);
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });
  document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

  // Cierra el menú móvil al tocar un enlace
  const navToggle = document.getElementById('nav-toggle');
  document.querySelectorAll('#nav-links a').forEach(a => {
    a.addEventListener('click', () => { if (navToggle) navToggle.checked = false; });
  });
</script>
</body>
</html>
