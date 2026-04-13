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
</head>
<body>
<div class="grid-bg"></div>
<nav>
  <a href="/" class="nav-logo">YK<span>.</span></a>
  <ul class="nav-links">
    <li><a href="/#about">About</a></li>
    <li><a href="/#projects">Projects</a></li>
    <li><a href="/blog/">Blog</a></li>
    <li><a href="/icpc/icpc.html">ICPC</a></li>
    <li><a href="/#contact">Contact</a></li>
  </ul>
</nav>
<main class="page">
<?php
}

function layout_footer(): void {
    ?>
</main>
<footer>
  <p>© <?= date('Y') ?> <span class="foot-accent"><?= e(cfg()['site_name']) ?></span> — All rights reserved.</p>
</footer>
</body>
</html>
<?php
}
