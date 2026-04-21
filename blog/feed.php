<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/db.php';

$cfg      = cfg();
$siteUrl  = $cfg['site_url'];
$siteName = $cfg['site_name'];

header('Content-Type: application/atom+xml; charset=UTF-8');
header('Cache-Control: public, max-age=3600');

$posts = db()->query(
    "SELECT slug, title, excerpt, tags, published_at, updated_at
     FROM posts WHERE status='published'
     ORDER BY published_at DESC LIMIT 20"
)->fetchAll();

function xe(string $s): string { return htmlspecialchars($s, ENT_XML1, 'UTF-8'); }

$feedUpdated = !empty($posts)
    ? date(DATE_ATOM, strtotime($posts[0]['updated_at']))
    : date(DATE_ATOM);

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<feed xmlns="http://www.w3.org/2005/Atom">
  <title><?= xe($siteName) ?> — Blog</title>
  <subtitle>Thoughts on engineering, programming and whatever I happen to be building.</subtitle>
  <link href="<?= xe($siteUrl . '/blog/') ?>" rel="alternate" type="text/html"/>
  <link href="<?= xe($siteUrl . '/blog/feed.xml') ?>" rel="self" type="application/atom+xml"/>
  <id><?= xe($siteUrl . '/blog/feed.xml') ?></id>
  <updated><?= xe($feedUpdated) ?></updated>
  <author>
    <name>Yeisen Kenneth López Reyes</name>
    <uri><?= xe($siteUrl) ?></uri>
  </author>
  <rights>© <?= date('Y') ?> Yeisen Kenneth López Reyes</rights>
<?php foreach ($posts as $p):
  $postUrl = $siteUrl . '/blog/post.php?slug=' . rawurlencode($p['slug']);
?>
  <entry>
    <id><?= xe($postUrl) ?></id>
    <title><?= xe($p['title']) ?></title>
    <link href="<?= xe($postUrl) ?>" rel="alternate" type="text/html"/>
    <published><?= xe(date(DATE_ATOM, strtotime($p['published_at']))) ?></published>
    <updated><?= xe(date(DATE_ATOM, strtotime($p['updated_at']))) ?></updated>
    <?php if (!empty($p['excerpt'])): ?>
    <summary><?= xe($p['excerpt']) ?></summary>
    <?php endif; ?>
    <?php if (!empty($p['tags'])):
      foreach (array_filter(array_map('trim', explode(',', $p['tags']))) as $t): ?>
    <category term="<?= xe($t) ?>"/>
    <?php endforeach; endif; ?>
  </entry>
<?php endforeach; ?>
</feed>
