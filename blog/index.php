<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/layout.php';

$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset  = ($page - 1) * $perPage;

$total = (int) db()->query("SELECT COUNT(*) FROM posts WHERE status='published'")->fetchColumn();
$pages = max(1, (int) ceil($total / $perPage));

$stmt = db()->prepare(
    "SELECT slug, title, excerpt, tags, published_at
     FROM posts
     WHERE status = 'published'
     ORDER BY published_at DESC
     LIMIT :lim OFFSET :off"
);
$stmt->bindValue(':lim', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':off', $offset,  PDO::PARAM_INT);
$stmt->execute();
$posts = $stmt->fetchAll();

layout_header('Blog', 'Notas, apuntes y pensamientos de Yeisen Kenneth.');
?>
<header style="margin-bottom: 12px;">
  <div style="color: var(--muted); font-size: 0.85rem; letter-spacing: 0.1em; text-transform: uppercase;">// blog</div>
  <h1>Notas &amp; ensayos</h1>
  <p style="color: var(--muted); max-width: 600px;">
    Reflexiones sobre ingeniería, algoritmos, programación competitiva y
    lo que esté construyendo.
  </p>
</header>

<?php if (!$posts): ?>
  <p style="color: var(--muted); margin-top: 48px;">Aún no hay entradas publicadas.</p>
<?php else: ?>
  <div class="post-list">
    <?php foreach ($posts as $p): ?>
      <a class="post-card" href="/blog/post.php?slug=<?= e($p['slug']) ?>">
        <div class="post-meta"><?= e(date('M d, Y', strtotime($p['published_at']))) ?></div>
        <h2><?= e($p['title']) ?></h2>
        <?php if (!empty($p['excerpt'])): ?>
          <p class="post-excerpt"><?= e($p['excerpt']) ?></p>
        <?php endif; ?>
        <?php if (!empty($p['tags'])):
              foreach (array_filter(array_map('trim', explode(',', $p['tags']))) as $t): ?>
          <span class="tag"><?= e($t) ?></span>
        <?php endforeach; endif; ?>
      </a>
    <?php endforeach; ?>
  </div>

  <?php if ($pages > 1): ?>
    <div style="margin-top: 40px; display:flex; gap: 10px; justify-content: center;">
      <?php for ($i = 1; $i <= $pages; $i++): ?>
        <a class="btn <?= $i === $page ? '' : 'ghost' ?>" href="?page=<?= $i ?>"><?= $i ?></a>
      <?php endfor; ?>
    </div>
  <?php endif; ?>
<?php endif; ?>

<?php layout_footer();
