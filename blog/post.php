<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../includes/markdown.php';

$siteUrl = cfg()['site_url'];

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
$originalBodyMd = $p ? $p['body_md'] : '';
$reqLang = isset($_GET['lang']) ? preg_replace('/[^a-z]/', '', strtolower($_GET['lang'])) : null;
$currentLang = ($reqLang !== null && isset($trData[$reqLang])) ? $reqLang : null;
if ($currentLang !== null) {
    $p['title']   = $trData[$currentLang]['title'];
    if ($trData[$currentLang]['excerpt'] !== '') $p['excerpt'] = $trData[$currentLang]['excerpt'];
    $p['body_md'] = $trData[$currentLang]['body_md'];
}

$prev = null; $next = null;
if ($p) {
    $q = db()->prepare(
        "SELECT slug, title FROM posts
         WHERE status='published'
           AND (published_at < ? OR (published_at = ? AND slug < ?))
         ORDER BY published_at DESC, slug DESC LIMIT 1"
    );
    $q->execute([$p['published_at'], $p['published_at'], $slug]);
    $prev = $q->fetch() ?: null;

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
    <p style="margin-top: 16px;">This post doesn't exist or was removed.</p>
    <div style="margin-top: 32px; display: flex; gap: 14px; flex-wrap: wrap;">
      <a class="btn" href="/blog/">← Back to blog</a>
      <a class="btn ghost" href="/">Home</a>
    </div>
    <?php layout_footer(); exit;
}

// Referencias del body original
$refs = [];
$origMd = str_replace(["\r\n", "\r"], "\n", $originalBodyMd);
if (preg_match('/\n##\s+referencias?\s*\n(.*?)(?=\n##\s|\z)/is', $origMd, $rm)) {
    preg_match_all('/<ref>(.*?)<\/ref>/is', $rm[1], $hits);
    foreach ($hits[1] as $ref) {
        $ref = trim($ref);
        if ($ref !== '') $refs[] = $ref;
    }
}

// Renderizar body sin sección de referencias
$body_md = str_replace(["\r\n", "\r"], "\n", $p['body_md']);
$body_md = preg_replace('/\n##\s+referencias?\s*\n.*?(?=\n##\s|\z)/is', '', $body_md);
$html = md_to_html($body_md);

// TOC: inyectar id en h2/h3 y recoger headings
$headings = [];
$html = preg_replace_callback(
    '#<h([23])>(.*?)</h\1>#s',
    function ($m) use (&$headings) {
        $text = html_entity_decode(strip_tags($m[2]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $id   = slugify($text);
        $headings[] = ['level' => (int)$m[1], 'id' => $id, 'text' => $text];
        return '<h' . $m[1] . ' id="' . htmlspecialchars($id, ENT_QUOTES, 'UTF-8') . '">' . $m[2] . '</h' . $m[1] . '>';
    },
    $html
);

$readingTime = reading_time($p['body_md']);

// Construir head_extra: hreflang + JSON-LD
$postUrl = $siteUrl . '/blog/post.php?slug=' . rawurlencode($slug);
$postCanonical = $currentLang !== null ? $postUrl . '&lang=' . rawurlencode($currentLang) : $postUrl;

$hreflangs = '';
if ($activeLangs) {
    $hreflangs .= '<link rel="alternate" hreflang="en" href="' . e($postUrl) . '">';
    foreach ($activeLangs as $lc) {
        $hreflangs .= '<link rel="alternate" hreflang="' . e($lc) . '" href="' . e($postUrl . '&lang=' . rawurlencode($lc)) . '">';
    }
    $hreflangs .= '<link rel="alternate" hreflang="x-default" href="' . e($postUrl) . '">';
}

$jsonLd = json_encode([
    '@context'        => 'https://schema.org',
    '@type'           => 'Article',
    'headline'        => $p['title'],
    'description'     => $p['excerpt'] ?? '',
    'datePublished'   => date(DATE_ATOM, strtotime($p['published_at'])),
    'dateModified'    => date(DATE_ATOM, strtotime($p['updated_at'])),
    'author'          => ['@type' => 'Person', 'name' => 'Yeisen Kenneth López Reyes', 'url' => $siteUrl],
    'publisher'       => ['@type' => 'Person', 'name' => 'Yeisen Kenneth López Reyes', 'url' => $siteUrl],
    'url'             => $postCanonical,
    'mainEntityOfPage'=> $postCanonical,
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

$headExtra = $hreflangs . '<script type="application/ld+json">' . $jsonLd . '</script>';

layout_header($p['title'], $p['excerpt'] ?? '', [
    'og_type'    => 'article',
    'canonical'  => $postCanonical,
    'head_extra' => $headExtra,
    'feed'       => true,
]);
?>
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

  /* Zona de lectura */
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
  .reading-area .prose pre { line-height: 1.65; position: relative; }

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
  .reading-area .prose figure { margin: 32px 0; text-align: center; }
  .reading-area .prose figure img { margin: 0 auto; }
  .reading-area .prose figcaption {
    margin-top: 10px; font-size: 0.82rem;
    color: var(--muted); font-style: italic;
  }

  @media (max-width: 640px) { .reading-area { padding: 28px 20px; } }

  /* Botón de referencias */
  .refs-toggle-btn {
    margin-top: 20px;
    display: inline-flex; align-items: center; gap: 8px;
    padding: 8px 18px;
    background: transparent;
    border: 1px solid var(--accent2);
    border-radius: 6px;
    color: var(--accent2);
    font-family: 'Space Mono', monospace;
    font-size: 0.82rem;
    cursor: pointer;
    transition: background 0.15s, color 0.15s;
  }
  .refs-toggle-btn:hover { background: rgba(0,196,255,0.08); }
  .refs-toggle-btn .refs-count {
    background: var(--accent2); color: var(--bg);
    font-size: 0.72rem; font-weight: 700;
    padding: 1px 7px; border-radius: 99px;
  }

  /* Modal de referencias */
  .refs-overlay {
    display: none; position: fixed; inset: 0;
    background: rgba(8,10,15,0.82);
    backdrop-filter: blur(4px);
    z-index: 9000; align-items: center; justify-content: center; padding: 24px;
  }
  .refs-overlay.open { display: flex; }
  .refs-modal {
    background: var(--surface);
    border: 1px solid var(--border);
    border-left: 3px solid var(--accent2);
    border-radius: 10px; padding: 32px 36px;
    max-width: 680px; width: 100%;
    max-height: 80vh; overflow-y: auto; position: relative;
  }
  .refs-modal-header {
    display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;
  }
  .refs-modal-title {
    font-family: 'Syne', sans-serif; font-size: 0.78rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: 0.1em; color: var(--accent2);
  }
  .refs-close-btn {
    background: transparent; border: 1px solid var(--border); border-radius: 5px;
    color: var(--muted); font-size: 1rem; line-height: 1; padding: 4px 10px;
    cursor: pointer; transition: color 0.15s, border-color 0.15s;
  }
  .refs-close-btn:hover { color: var(--text); border-color: var(--muted); }
  .refs-modal ol { margin: 0; padding-left: 20px; display: grid; gap: 8px; }
  .refs-modal li { font-size: 0.88rem; color: var(--muted); }
  .refs-modal a {
    color: var(--accent2); word-break: break-word;
    text-decoration: underline; text-underline-offset: 3px;
  }
  .refs-modal a:hover { color: var(--accent); }
  @media (max-width: 640px) { .refs-modal { padding: 24px 20px; } }
</style>
<article>
  <p><a class="back-link" href="/blog/">← All posts</a></p>
  <header style="margin: 24px 0 <?= $activeLangs ? '0' : '32px' ?>;">
    <div class="post-meta">
      <?= e(date('M d, Y', strtotime($p['published_at']))) ?>
      <span style="color: var(--dim); margin: 0 6px;">·</span>
      <span><?= $readingTime ?> min read</span>
    </div>
    <h1 style="margin-top: 6px;"><?= e($p['title']) ?></h1>
    <?php if (!empty($p['tags'])):
      foreach (array_filter(array_map('trim', explode(',', $p['tags']))) as $t): ?>
      <a class="tag" href="/blog/?tag=<?= urlencode(strtolower($t)) ?>"><?= e($t) ?></a>
    <?php endforeach; endif; ?>
    <?php if ($activeLangs):
      $langNames = ['en' => 'English', 'es' => 'Español', 'de' => 'Deutsch', 'zh' => '中文'];
      $langOrder  = ['es', 'de', 'zh'];
      usort($activeLangs, function($a, $b) use ($langOrder) {
          $ai = array_search($a, $langOrder); $bi = array_search($b, $langOrder);
          if ($ai === false) $ai = 999; if ($bi === false) $bi = 999;
          return $ai - $bi;
      });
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

  <?php if (count($headings) >= 3): ?>
  <details class="toc">
    <summary>Contents</summary>
    <nav aria-label="Table of contents">
      <ol>
        <?php foreach ($headings as $h): ?>
        <li class="toc-h<?= $h['level'] ?>"><a href="#<?= e($h['id']) ?>"><?= e($h['text']) ?></a></li>
        <?php endforeach; ?>
      </ol>
    </nav>
  </details>
  <?php endif; ?>

  <div class="reading-area <?= $activeLangs ? 'with-tabs' : '' ?>">
    <div class="prose"><?= $html /* ya sanitizado en md_to_html */ ?></div>
  </div>

  <?php if ($refs):
    $refCount = count($refs);
  ?>
  <button class="refs-toggle-btn" id="refs-open-btn" aria-controls="refs-overlay" aria-expanded="false">
    References <span class="refs-count"><?= $refCount ?></span>
  </button>

  <div class="refs-overlay" id="refs-overlay" role="dialog" aria-modal="true" aria-labelledby="refs-modal-title">
    <div class="refs-modal">
      <div class="refs-modal-header">
        <span class="refs-modal-title" id="refs-modal-title">References</span>
        <button class="refs-close-btn" id="refs-close-btn" aria-label="Close references">✕</button>
      </div>
      <ol>
        <?php foreach ($refs as $ref):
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
  </div>
  <script>
  (function() {
    var overlay = document.getElementById('refs-overlay');
    var openBtn = document.getElementById('refs-open-btn');
    var closeBtn = document.getElementById('refs-close-btn');
    document.body.appendChild(overlay);
    function openModal() { overlay.classList.add('open'); openBtn.setAttribute('aria-expanded', 'true'); closeBtn.focus(); }
    function closeModal() { overlay.classList.remove('open'); openBtn.setAttribute('aria-expanded', 'false'); openBtn.focus(); }
    openBtn.addEventListener('click', openModal);
    closeBtn.addEventListener('click', closeModal);
    overlay.addEventListener('click', function(e) { if (e.target === overlay) closeModal(); });
    document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeModal(); });
    overlay.addEventListener('keydown', function(e) {
      if (e.key !== 'Tab') return;
      var focusable = overlay.querySelectorAll('button, a, [tabindex]:not([tabindex="-1"])');
      var first = focusable[0]; var last = focusable[focusable.length - 1];
      if (e.shiftKey) { if (document.activeElement === first) { e.preventDefault(); last.focus(); } }
      else { if (document.activeElement === last) { e.preventDefault(); first.focus(); } }
    });
  })();
  </script>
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
<script>
(function () {
  document.querySelectorAll('.reading-area pre').forEach(function (pre) {
    var btn = document.createElement('button');
    btn.className = 'copy-btn';
    btn.textContent = 'Copy';
    btn.setAttribute('aria-label', 'Copiar código');
    pre.appendChild(btn);
    btn.addEventListener('click', function () {
      var code = pre.querySelector('code');
      var text = code ? code.textContent : pre.textContent;
      navigator.clipboard.writeText(text).then(function () {
        btn.textContent = 'Copied!';
        setTimeout(function () { btn.textContent = 'Copy'; }, 1800);
      }).catch(function () {
        btn.textContent = 'Error';
        setTimeout(function () { btn.textContent = 'Copy'; }, 1800);
      });
    });
  });
})();
</script>
<?php layout_footer();
