<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../includes/markdown.php';

$slug = (string)($_GET['slug'] ?? '');
if (!preg_match('/^[a-z0-9-]{1,96}$/', $slug)) {
    http_response_code(404);
    layout_header('404'); echo '<h1>No encontrado</h1>'; layout_footer(); exit;
}

$stmt = db()->prepare(
    "SELECT title, excerpt, body_md, tags, published_at, updated_at
     FROM posts WHERE slug = ? AND status='published' LIMIT 1"
);
$stmt->execute([$slug]);
$p = $stmt->fetch();

$prev = null; $next = null;
if ($p) {
    // Previous post (older): earlier published_at, tiebreak by slug for determinism.
    $q = db()->prepare(
        "SELECT slug, title FROM posts
         WHERE status='published'
           AND (published_at < ? OR (published_at = ? AND slug < ?))
         ORDER BY published_at DESC, slug DESC LIMIT 1"
    );
    $q->execute([$p['published_at'], $p['published_at'], $slug]);
    $prev = $q->fetch() ?: null;

    // Next post (newer).
    $q = db()->prepare(
        "SELECT slug, title FROM posts
         WHERE status='published'
           AND (published_at > ? OR (published_at = ? AND slug > ?))
         ORDER BY published_at ASC, slug ASC LIMIT 1"
    );
    $q->execute([$p['published_at'], $p['published_at'], $slug]);
    $next = $q->fetch() ?: null;
}

if (!$p) {
    http_response_code(404);
    layout_header('404'); ?>
    <h1>Entrada no encontrada</h1>
    <p><a class="back-link" href="/blog/">← Volver al blog</a></p>
    <?php layout_footer(); exit;
}

$html = md_to_html($p['body_md']);

layout_header($p['title'], $p['excerpt'] ?? '');
?>
<article>
  <p><a class="back-link" href="/blog/">← Todas las entradas</a></p>
  <header style="margin: 24px 0 32px;">
    <div class="post-meta"><?= e(date('M d, Y', strtotime($p['published_at']))) ?></div>
    <h1 style="margin-top: 6px;"><?= e($p['title']) ?></h1>
    <?php if (!empty($p['tags'])):
      foreach (array_filter(array_map('trim', explode(',', $p['tags']))) as $t): ?>
      <span class="tag"><?= e($t) ?></span>
    <?php endforeach; endif; ?>
  </header>
  <div class="prose"><?= $html /* ya sanitizado en md_to_html */ ?></div>

  <?php if ($prev || $next): ?>
    <nav class="post-nav" aria-label="Navegación entre entradas">
      <?php if ($prev): ?>
        <a class="post-nav-link prev" href="/blog/post.php?slug=<?= e($prev['slug']) ?>" rel="prev">
          <span class="post-nav-dir">← Anterior</span>
          <span class="post-nav-title"><?= e($prev['title']) ?></span>
        </a>
      <?php else: ?><span class="post-nav-spacer"></span><?php endif; ?>

      <?php if ($next): ?>
        <a class="post-nav-link next" href="/blog/post.php?slug=<?= e($next['slug']) ?>" rel="next">
          <span class="post-nav-dir">Siguiente →</span>
          <span class="post-nav-title"><?= e($next['title']) ?></span>
        </a>
      <?php else: ?><span class="post-nav-spacer"></span><?php endif; ?>
    </nav>
  <?php endif; ?>
</article>
<?php layout_footer();
