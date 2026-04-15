<?php
declare(strict_types=1);

function e(?string $s): string {
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}

function layout_header(string $title, string $desc = ''): void {
    if (!headers_sent()) header('Content-Type: text/html; charset=UTF-8');
    $cfg = cfg();
    $siteName = $cfg['site_name'];
    ?><!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="<?= e($desc) ?>">
<title><?= e($title) ?> — <?= e($siteName) ?></title>
<link rel="icon" type="image/png" href="/img/icono.png">
<link rel="apple-touch-icon" href="/img/icono.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=Space+Mono:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/site.css">
<style>
  /* Mobile nav (hamburger) — sólo en páginas con layout_header */
  #nav-toggle { display: none; }
  .nav-burger {
    display: none;
    width: 40px; height: 40px; cursor: pointer; position: relative;
    border: 1px solid var(--border); border-radius: 6px;
    background: rgba(17,22,32,0.6); transition: border-color 0.2s;
  }
  .nav-burger:hover { border-color: var(--accent); }
  .nav-burger span,
  .nav-burger span::before,
  .nav-burger span::after {
    content: ''; position: absolute; left: 10px; right: 10px;
    height: 2px; background: var(--accent); border-radius: 2px;
    transition: transform 0.25s, opacity 0.25s, top 0.25s;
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
      display: none !important;
      flex-direction: column; gap: 4px;
      margin-top: 14px; padding: 14px 0 4px;
      border-top: 1px solid var(--border);
    }
    #nav-toggle:checked ~ .nav-links { display: flex !important; }
    .nav-links a { display: block; padding: 10px 8px; font-size: 0.85rem; }
  }
</style>
</head>
<body>
<div class="grid-bg"></div>
<?php require __DIR__ . '/nav.php'; ?>
<main class="page">
<?php
}

function layout_footer(): void {
    ?>
</main>
<?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
<?php
}
