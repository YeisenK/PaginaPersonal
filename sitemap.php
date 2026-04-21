<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/db.php';

$cfg     = cfg();
$siteUrl = $cfg['site_url'];

header('Content-Type: application/xml; charset=UTF-8');
header('Cache-Control: public, max-age=7200');

$posts = db()->query(
    "SELECT slug, published_at, updated_at FROM posts WHERE status='published' ORDER BY published_at DESC"
)->fetchAll();

$trBySlug = [];
try {
    $rows = db()->query(
        "SELECT p.slug, pt.lang
         FROM posts p
         JOIN post_translations pt ON pt.post_id = p.id
         WHERE p.status='published' AND pt.title <> ''"
    )->fetchAll();
    foreach ($rows as $row) {
        $trBySlug[$row['slug']][] = $row['lang'];
    }
} catch (Throwable) {}

function xu(string $s): string { return htmlspecialchars($s, ENT_XML1, 'UTF-8'); }

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:xhtml="http://www.w3.org/1999/xhtml">
  <url>
    <loc><?= xu($siteUrl . '/') ?></loc>
    <changefreq>weekly</changefreq>
    <priority>1.0</priority>
  </url>
  <url>
    <loc><?= xu($siteUrl . '/blog/') ?></loc>
    <changefreq>weekly</changefreq>
    <priority>0.8</priority>
  </url>
  <url>
    <loc><?= xu($siteUrl . '/icpc/icpc.php') ?></loc>
    <changefreq>monthly</changefreq>
    <priority>0.6</priority>
  </url>
  <url>
    <loc><?= xu($siteUrl . '/icpc/problemset.php') ?></loc>
    <changefreq>monthly</changefreq>
    <priority>0.6</priority>
  </url>
<?php foreach ($posts as $p):
  $postUrl = $siteUrl . '/blog/post.php?slug=' . rawurlencode($p['slug']);
  $langs   = $trBySlug[$p['slug']] ?? [];
?>
  <url>
    <loc><?= xu($postUrl) ?></loc>
    <lastmod><?= xu(date('Y-m-d', strtotime($p['updated_at']))) ?></lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.7</priority>
    <?php if ($langs): ?>
    <xhtml:link rel="alternate" hreflang="en"        href="<?= xu($postUrl) ?>"/>
    <?php foreach ($langs as $lc): ?>
    <xhtml:link rel="alternate" hreflang="<?= xu($lc) ?>" href="<?= xu($postUrl . '&lang=' . rawurlencode($lc)) ?>"/>
    <?php endforeach; ?>
    <xhtml:link rel="alternate" hreflang="x-default" href="<?= xu($postUrl) ?>"/>
    <?php endif; ?>
  </url>
<?php endforeach; ?>
</urlset>
