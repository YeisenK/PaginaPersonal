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
    "SELECT id, title, excerpt, body_md, tags, published_at, updated_at
     FROM posts WHERE slug = ? AND status='published' LIMIT 1"
);
$stmt->execute([$slug]);
$p = $stmt->fetch();

// Translations
$activeLangs = []; $trData = [];
if ($p) {
    try {
        $tr = db()->prepare("SELECT lang, title, excerpt, body_md FROM post_translations WHERE post_id = ? AND title <> ''");
        $tr->execute([$p['id']]);
        foreach ($tr->fetchAll() as $row) {
            $activeLangs[] = $row['lang'];
            $trData[$row['lang']] = $row;
        }
    } catch (Throwable) {
        // post_translations not yet created — degrade gracefully
    }
}
$reqLang = isset($_GET['lang']) ? preg_replace('/[^a-z]/', '', strtolower($_GET['lang'])) : null;
$currentLang = ($reqLang !== null && isset($trData[$reqLang])) ? $reqLang : null;
if ($currentLang !== null) {
    $p['title']   = $trData[$currentLang]['title'];
    if ($trData[$currentLang]['excerpt'] !== '') $p['excerpt'] = $trData[$currentLang]['excerpt'];
    $p['body_md'] = $trData[$currentLang]['body_md'];
}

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
    <h1>Post not found</h1>
    <p><a class="back-link" href="/blog/">← Back to blog</a></p>
    <?php layout_footer(); exit;
}

// Separar la sección ## Referencias del cuerpo antes de renderizar
$body_md = str_replace(["\r\n", "\r"], "\n", $p['body_md']);

$refs = [];
if (preg_match('/\n##\s+referencias?\s*\n(.*?)(?=\n##\s|\z)/is', $body_md, $rm)) {
    preg_match_all('/<ref>(.*?)<\/ref>/is', $rm[1], $hits);
    foreach ($hits[1] as $ref) {
        $ref = trim($ref);
        if ($ref !== '') $refs[] = $ref;
    }
    $body_md = preg_replace('/\n##\s+referencias?\s*\n.*?(?=\n##\s|\z)/is', '', $body_md);
}

$html = md_to_html($body_md);

layout_header($p['title'], $p['excerpt'] ?? '');
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">
<style>
  /* Selectores de idioma */
  .lang-win-bar {
    display: flex;
    gap: 3px;
    margin-top: 36px;
  }
  .lang-win-tab {
    padding: 7px 20px;
    border: 1px solid var(--border);
    border-bottom: none;
    border-radius: 5px 5px 0 0;
    font-family: 'Space Mono', monospace;
    font-size: 0.78rem;
    letter-spacing: 0.06em;
    color: var(--muted);
    text-decoration: none;
    background: var(--bg);
    position: relative;
    top: 1px;
    transition: color 0.15s, background 0.15s;
  }
  .lang-win-tab:hover { color: var(--text); background: var(--bg2); }
  .lang-win-tab.active { color: var(--accent); background: #111620; }

  /* Zona de lectura con fondo sólido de alto contraste */
  .reading-area {
    background: #111620;
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 48px 56px;
    margin-top: 8px;
  }
  .reading-area.with-tabs {
    border-top-left-radius: 0;
    margin-top: 0;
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

  /* Imágenes */
  .reading-area .prose img {
    display: block;
    max-width: 100%;
    height: auto;
    margin: 24px auto;
    border-radius: 8px;
    border: 1px solid var(--border);
    box-shadow: 0 4px 24px rgba(0,0,0,0.4);
  }
  .reading-area .prose figure {
    margin: 32px 0;
    text-align: center;
  }
  .reading-area .prose figure img {
    margin: 0 auto;
  }
  .reading-area .prose figcaption {
    margin-top: 10px;
    font-size: 0.82rem;
    color: var(--muted);
    font-style: italic;
  }

  @media (max-width: 640px) {
    .reading-area { padding: 28px 20px; }
  }

  /* Referencias */
  .post-refs {
    margin-top: 24px;
    border: 1px solid var(--border);
    border-left: 3px solid var(--accent2);
    border-radius: 6px;
    background: var(--surface);
    padding: 18px 24px;
  }
  .post-refs-title {
    font-family: 'Syne', sans-serif;
    font-size: 0.78rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: var(--accent2);
    margin-bottom: 12px;
  }
  .post-refs ol {
    margin: 0;
    padding-left: 20px;
    display: grid;
    gap: 6px;
  }
  .post-refs li { font-size: 0.88rem; color: var(--muted); }
  .post-refs a {
    color: var(--accent2);
    word-break: break-word;
    text-decoration: underline;
    text-underline-offset: 3px;
  }
  .post-refs a:hover { color: var(--accent); }
</style>
<article>
  <p><a class="back-link" href="/blog/">← All posts</a></p>
  <header style="margin: 24px 0 <?= $activeLangs ? '0' : '32px' ?>;">
    <div class="post-meta"><?= e(date('M d, Y', strtotime($p['published_at']))) ?></div>
    <h1 style="margin-top: 6px;"><?= e($p['title']) ?></h1>
    <?php if (!empty($p['tags'])):
      foreach (array_filter(array_map('trim', explode(',', $p['tags']))) as $t): ?>
      <span class="tag"><?= e($t) ?></span>
    <?php endforeach; endif; ?>
    <?php if ($activeLangs):
      $langNames = ['en' => 'English', 'es' => 'Español', 'de' => 'Deutsch', 'zh' => '中文'];
      $totalTabs  = 1 + count($activeLangs);
      $showFull   = $totalTabs <= 3;
    ?>
    <div class="lang-win-bar">
      <a class="lang-win-tab <?= $currentLang === null ? 'active' : '' ?>"
         href="/blog/post.php?slug=<?= e($slug) ?>"><?= $showFull ? 'English' : 'EN' ?></a>
      <?php foreach ($activeLangs as $lc): ?>
      <a class="lang-win-tab <?= $currentLang === $lc ? 'active' : '' ?>"
         href="/blog/post.php?slug=<?= e($slug) ?>&lang=<?= e($lc) ?>">
        <?= e($showFull ? ($langNames[$lc] ?? strtoupper($lc)) : strtoupper($lc)) ?>
      </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </header>
  <div class="reading-area <?= $activeLangs ? 'with-tabs' : '' ?>">
    <div class="prose"><?= $html /* ya sanitizado en md_to_html */ ?></div>
  </div>

  <?php if ($refs): ?>
  <div class="post-refs">
    <div class="post-refs-title">References</div>
    <ol>
      <?php foreach ($refs as $ref):
        // Escapar texto y hacer clickeables las URLs dentro de la cita
        $parts = preg_split('#(https?://[^\s]+)#', $ref, -1, PREG_SPLIT_DELIM_CAPTURE);
        $rendered = '';
        foreach ($parts as $k => $part) {
            if ($k % 2 === 0) {
                $rendered .= e($part);
            } else {
                $rendered .= '<a href="' . e($part) . '" target="_blank" rel="noopener noreferrer">' . e($part) . '</a>';
            }
        }
      ?>
        <li><?= $rendered ?></li>
      <?php endforeach; ?>
    </ol>
  </div>
  <?php endif; ?>

  <?php if ($prev || $next):
    $langParam = $currentLang !== null ? '&lang=' . rawurlencode($currentLang) : '';
  ?>
    <nav class="post-nav" aria-label="Post navigation">
      <?php if ($prev): ?>
        <a class="post-nav-link prev" href="/blog/post.php?slug=<?= e($prev['slug']) ?><?= $langParam ?>" rel="prev">
          <span class="post-nav-dir">← Previous</span>
          <span class="post-nav-title"><?= e($prev['title']) ?></span>
        </a>
      <?php else: ?><span class="post-nav-spacer"></span><?php endif; ?>

      <?php if ($next): ?>
        <a class="post-nav-link next" href="/blog/post.php?slug=<?= e($next['slug']) ?><?= $langParam ?>" rel="next">
          <span class="post-nav-dir">Next →</span>
          <span class="post-nav-title"><?= e($next['title']) ?></span>
        </a>
      <?php else: ?><span class="post-nav-spacer"></span><?php endif; ?>
    </nav>
  <?php endif; ?>
</article>
<?php layout_footer();
