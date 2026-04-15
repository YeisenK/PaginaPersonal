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
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">
<style>
  /* Zona de lectura con fondo sólido de alto contraste */
  .reading-area {
    background: #111620;
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 48px 56px;
    margin-top: 8px;
  }
  .reading-area .prose {
    font-size: 1.05rem;
    line-height: 1.85;
    color: #dce5f0;
  }
  .reading-area .prose p  { color: #dce5f0; margin: 20px 0; }
  .reading-area .prose li { color: #dce5f0; }
  .reading-area .prose h1,
  .reading-area .prose h2,
  .reading-area .prose h3,
  .reading-area .prose h4 { margin-top: 36px; }
  .reading-area .prose a  { text-decoration: underline; text-underline-offset: 3px; }

  /* Fira Code solo para código */
  .reading-area .prose code,
  .reading-area .prose pre {
    font-family: 'Fira Code', 'Space Mono', monospace;
    font-variant-ligatures: common-ligatures;
    font-size: 0.88rem;
  }
  .reading-area .prose pre { line-height: 1.65; }

  @media (max-width: 640px) {
    .reading-area { padding: 28px 20px; }
  }
</style>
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
  <div class="reading-area">
    <div class="prose"><?= $html /* ya sanitizado en md_to_html */ ?></div>
  </div>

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
