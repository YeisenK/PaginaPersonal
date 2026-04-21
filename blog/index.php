<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../includes/markdown.php';

$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset  = ($page - 1) * $perPage;

$tag = '';
if (isset($_GET['tag'])) {
    $raw = preg_replace('/[^a-z0-9\-_ ]/i', '', (string)$_GET['tag']);
    $tag = mb_strtolower(trim($raw));
    if (mb_strlen($tag) > 40) $tag = '';
}

if ($tag !== '') {
    $likeVal = '%,' . $tag . ',%';
    $totalStmt = db()->prepare(
        "SELECT COUNT(*) FROM posts WHERE status='published'
         AND CONCAT(',',REPLACE(tags,' ',''),',') LIKE :like"
    );
    $totalStmt->bindValue(':like', $likeVal);
    $totalStmt->execute();
    $total = (int) $totalStmt->fetchColumn();

    $stmt = db()->prepare(
        "SELECT slug, title, excerpt, body_md, tags, published_at
         FROM posts
         WHERE status = 'published'
           AND CONCAT(',',REPLACE(tags,' ',''),',') LIKE :like
         ORDER BY published_at DESC
         LIMIT :lim OFFSET :off"
    );
    $stmt->bindValue(':like', $likeVal);
    $stmt->bindValue(':lim', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':off', $offset,  PDO::PARAM_INT);
    $stmt->execute();
} else {
    $total = (int) db()->query("SELECT COUNT(*) FROM posts WHERE status='published'")->fetchColumn();

    $stmt = db()->prepare(
        "SELECT slug, title, excerpt, body_md, tags, published_at
         FROM posts
         WHERE status = 'published'
         ORDER BY published_at DESC
         LIMIT :lim OFFSET :off"
    );
    $stmt->bindValue(':lim', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':off', $offset,  PDO::PARAM_INT);
    $stmt->execute();
}

$posts = $stmt->fetchAll();
$pages = max(1, (int) ceil($total / $perPage));

layout_header('Blog', 'Notes, thoughts and things I\'m building.', ['feed' => true]);
?>
<header style="margin-bottom: 12px;">
  <div style="color: var(--muted); font-size: 0.85rem; letter-spacing: 0.1em; text-transform: uppercase;">// blog</div>
  <h3>Yeisen's blog</h3>
  <p style="color: var(--muted); max-width: 600px;">
    Thoughts on engineering, programming in general and
    whatever I happen to be building.
  </p>
</header>

<?php if ($tag !== ''): ?>
  <div style="margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
    <span style="color: var(--muted); font-size: 0.8rem;">Filtered by tag:</span>
    <span class="tag" style="border-color: var(--accent); color: var(--accent);"><?= e($tag) ?></span>
    <a href="/blog/" class="back-link" style="font-size: 0.8rem;">✕ Clear filter</a>
  </div>
<?php endif; ?>

<?php if (!$posts): ?>
  <p style="color: var(--muted); margin-top: 48px;">
    <?= $tag !== '' ? 'No posts found for this tag.' : 'No posts published yet.' ?>
  </p>
<?php else: ?>
  <div class="post-list">
    <?php foreach ($posts as $p): ?>
      <article class="post-card">
        <div class="post-meta">
          <?= e(date('M d, Y', strtotime($p['published_at']))) ?>
          <span class="dot-sep">·</span>
          <span><?= reading_time((string)($p['body_md'] ?? '')) ?> min read</span>
        </div>
        <h2><a class="post-card-link" href="/blog/post.php?slug=<?= e($p['slug']) ?>"><?= e($p['title']) ?></a></h2>
        <?php if (!empty($p['excerpt'])): ?>
          <p class="post-excerpt"><?= nl2br(e($p['excerpt'])) ?></p>
        <?php endif; ?>
        <?php if (!empty($p['tags'])): ?>
          <div class="post-tags">
            <?php foreach (array_filter(array_map('trim', explode(',', $p['tags']))) as $t): ?>
              <a class="tag" href="/blog/?tag=<?= urlencode(strtolower($t)) ?>"><?= e($t) ?></a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </article>
    <?php endforeach; ?>
  </div>

  <?php if ($pages > 1): ?>
    <?php $tagQ = $tag !== '' ? '&tag=' . urlencode($tag) : ''; ?>
    <div style="margin-top: 40px; display:flex; gap: 10px; justify-content: center;">
      <?php for ($i = 1; $i <= $pages; $i++): ?>
        <a class="btn <?= $i === $page ? '' : 'ghost' ?>" href="?page=<?= $i ?><?= $tagQ ?>"><?= $i ?></a>
      <?php endfor; ?>
    </div>
  <?php endif; ?>
<?php endif; ?>

<?php layout_footer();
