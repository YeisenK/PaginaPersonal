<?php
declare(strict_types=1);

function e(?string $s): string {
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}

function layout_header(string $title, string $desc = '', array $opts = []): void {
    if (!headers_sent()) header('Content-Type: text/html; charset=UTF-8');
    $cfg      = cfg();
    $siteName = $cfg['site_name'];
    $siteUrl  = $cfg['site_url'];

    $ogType    = $opts['og_type']   ?? 'website';
    $ogImage   = $opts['og_image']  ?? $siteUrl . '/img/icono.png?v=3';
    $canonical = $opts['canonical'] ?? $siteUrl . strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
    $headExtra = $opts['head_extra'] ?? '';
    $showFeed  = $opts['feed']      ?? false;
    $lang      = (string)($opts['lang'] ?? 'es');
    $cssVer    = (int)@filemtime(__DIR__ . '/../assets/css/site.css');
    $cssHref   = '/assets/css/site.css?v=' . $cssVer;
    $isAdmin   = str_starts_with($_SERVER['SCRIPT_NAME'] ?? '', '/admin/');
    ?><!DOCTYPE html>
<html lang="<?= e($lang) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="<?= e($desc) ?>">
<title><?= e($title) ?> — <?= e($siteName) ?></title>
<link rel="canonical" href="<?= e($canonical) ?>">
<meta property="og:type"        content="<?= e($ogType) ?>">
<meta property="og:title"       content="<?= e($title) ?> — <?= e($siteName) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:url"         content="<?= e($canonical) ?>">
<meta property="og:image"       content="<?= e($ogImage) ?>">
<meta property="og:site_name"   content="<?= e($siteName) ?>">
<meta name="twitter:card"        content="summary_large_image">
<meta name="twitter:title"       content="<?= e($title) ?> — <?= e($siteName) ?>">
<meta name="twitter:description" content="<?= e($desc) ?>">
<meta name="twitter:image"       content="<?= e($ogImage) ?>">
<link rel="icon" type="image/png" href="/img/icono.png?v=3">
<link rel="apple-touch-icon" href="/img/icono.png?v=3">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="<?= $isAdmin ? 'https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500&family=Syne:wght@400;500;600;700;800&family=Space+Mono:ital,wght@0,400;0,700;1,400&display=swap' : 'https://fonts.googleapis.com/css2?family=JetBrains+Mono:ital,wght@0,400;0,700;1,400&display=swap' ?>" rel="stylesheet">
<link rel="preload" href="<?= e($cssHref) ?>" as="style">
<link rel="stylesheet" href="<?= e($cssHref) ?>">
<?php if ($showFeed): ?>
<link rel="alternate" type="application/atom+xml" href="/blog/feed.xml" title="<?= e($siteName) ?> — Blog">
<?php endif; ?>
<?php if ($headExtra !== ''): echo $headExtra; endif; ?>
</head>
<body<?= $isAdmin ? ' class="admin"' : '' ?>>
<a class="skip-link" href="#main">Skip to content</a>
<?php require __DIR__ . '/nav.php'; ?>
<main class="page" id="main">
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
