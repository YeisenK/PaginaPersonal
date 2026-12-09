<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../includes/markdown.php';

$siteUrl = cfg()['site_url'];

$slug = (string)($_GET['slug'] ?? '');
if (!preg_match('/^[a-z0-9-]{1,96}$/', $slug)) {
    http_response_code(404);
    layout_header('404', '', ['lang' => 'en']); echo '<h1>Not found</h1>'; layout_footer(); exit;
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
    layout_header('404', '', ['lang' => 'en']); ?>
    <h1>Post not found</h1>
    <p>This post doesn't exist or was removed.</p>
    <div class="actions">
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
$viewMd = ($_GET['view'] ?? '') === 'md';

// Construir head_extra: hreflang + JSON-LD
$postUrl = $siteUrl . '/blog/post.php?slug=' . rawurlencode($slug);
$postCanonical = $currentLang !== null ? $postUrl . '&lang=' . rawurlencode($currentLang) : $postUrl;

$pageUrl = '/blog/post.php?slug=' . rawurlencode($slug) . ($currentLang !== null ? '&lang=' . rawurlencode($currentLang) : '');
$ogImage = $siteUrl . '/blog/og.php?slug=' . rawurlencode($slug)
    . ($currentLang !== null ? '&lang=' . rawurlencode($currentLang) : '') . '&v=' . strtotime($p['updated_at']);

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
    'image'           => $ogImage,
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
    'og_image'   => $ogImage,
    'canonical'  => $postCanonical,
    'head_extra' => $headExtra,
    'feed'       => true,
    'lang'       => $currentLang ?? 'en',
]);
?>
<article>
  <p><a class="back-link" href="/blog/">← All posts</a></p>
  <header style="margin: 24px 0 <?= $activeLangs ? '0' : '32px' ?>;">
    <div class="post-meta">
      <?= e(date('M d, Y', strtotime($p['published_at']))) ?>
      <span style="color: var(--dim); margin: 0 6px;">·</span>
      <span><?= $readingTime ?> min read</span>
      <span style="color: var(--dim); margin: 0 6px;">·</span>
      <a class="back-link" href="<?= e($viewMd ? $pageUrl : $pageUrl . '&view=md') ?>"><?= $viewMd ? 'View as page' : 'View as Markdown' ?></a>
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

  <?php if ($viewMd): ?>
  <pre class="md-source" lang="<?= e($currentLang ?? 'en') ?>"># <?= e($p['title'] . "\n\n" . trim(str_replace(["\r\n", "\r"], "\n", $p['body_md']))) ?></pre>
  <?php else: ?>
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
    btn.setAttribute('aria-label', 'Copy code');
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
