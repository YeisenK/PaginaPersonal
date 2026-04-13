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
</article>
<?php layout_footer();
