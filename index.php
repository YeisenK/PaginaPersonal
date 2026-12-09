<?php
declare(strict_types=1);
header('Content-Type: text/html; charset=UTF-8');
require_once __DIR__ . '/includes/db.php';

$latest = [];
try {
    $stmt = db()->query(
        "SELECT slug, title, published_at
         FROM posts WHERE status='published'
         ORDER BY published_at DESC LIMIT 3"
    );
    $latest = $stmt->fetchAll();
} catch (Throwable $e) {
    $latest = [];
}

$cfg     = cfg();
$siteUrl = $cfg['site_url'];

$viewMd = ($_GET['view'] ?? '') === 'md';
$title  = "Hi, I'm Yeisen.";
$intro  = 'IT Engineering student at Universidad Anáhuac. National finalist, ICPC Mexico 2025.';
$github = 'https://github.com/YeisenK';

$projects = [
    'silex' => [
        'name'  => 'Silex',
        'text'  => 'Messaging app with end-to-end encryption. Messages are encrypted on the phone and the server only relays ciphertext. Two people can check there is nobody in between by comparing a safety number or scanning a QR code.',
        'specs' => ['Platform' => 'Mobile', 'Stack' => 'Flutter, NestJS, PostgreSQL', 'Protocol' => 'X3DH, Double Ratchet'],
        'links' => ['Source code' => $github . '/Silex'],
    ],
    'juglar' => [
        'name'  => 'Juglar',
        'text'  => 'Reads Markdown aloud in Spanish, with a different voice for each character. Everything runs locally, and Whisper checks the audio for misread fragments.',
        'specs' => ['Platform' => 'Linux desktop', 'Stack' => 'Python, GTK 4', 'Models' => 'Qwen3-TTS, Whisper'],
        'links' => ['Source code' => $github . '/Juglar_voces_IA'],
    ],
    'lux' => [
        'name'  => 'Lux',
        'text'  => 'Catholic app for reading the Bible, praying and following the Mass. It compares up to four translations, searches on the device and works offline once the content is downloaded.',
        'specs' => ['Platform' => 'Web and Android', 'Stack' => 'TypeScript, Next.js, Capacitor, PHP'],
        'links' => ['Open Lux' => $siteUrl . '/lux/', 'Source code' => $github . '/Lux_App'],
    ],
    'trama' => [
        'name'  => 'Trama',
        'text'  => 'Social app for university students. Its matching engine, written in Rust, takes one student, scores every candidate on several dimensions and returns a ranked list.',
        'specs' => ['Platform' => 'Mobile', 'Stack' => 'Rust, Tokio, PostgreSQL, Redis, Flutter', 'Infra' => 'Docker today, Kubernetes planned', 'Status' => 'In development, closed source'],
        'links' => [],
    ],
];

$loadTest = [
    ['p95 latency, 50 users', 'lower is better', 'ms', 31.4, 13.2],
    ['Peak throughput', 'higher is better', 'req/s', 402, 666],
];

$sample = [
    'es' => [
        [0.0, 'El juglar llegó a la posada sin una sola moneda.'],
        [3.0, '—@tabernero Aquí se paga por dormir.'],
        [4.8, '—@juglar ¿Y si pago con una historia?'],
        [6.4, '—@nina ¡Que salga un dragón!'],
        [7.9, '—@vieja_chismosa Y que el dragón le deba dinero a alguien.'],
        [10.1, 'El tabernero lo pensó un momento. Luego le acercó una silla.'],
        [14.7, '—@tabernero Una noche. Pero si el dragón se muere, duermes en el establo.'],
    ],
    'en' => [
        [0.0, 'The minstrel reached the inn without a single coin.'],
        [3.3, '—@innkeeper You pay to sleep here.'],
        [4.7, '—@minstrel What if I pay with a story?'],
        [6.3, '—@girl It needs a dragon!'],
        [7.8, '—@gossip And the dragon should owe somebody money.'],
        [10.1, 'The innkeeper thought about it. Then he pulled out a chair.'],
        [14.0, '—@innkeeper One night. But if the dragon dies, you sleep in the stable.'],
    ],
];

$tools = [
    'Languages'  => 'C, C++, C#, Rust, Java, Dart, Python, JavaScript, SQL',
    'Frameworks' => 'Spring Boot, FastAPI, Flutter',
    'Services'   => 'PostgreSQL, MariaDB, Redis, Docker, Nginx, MQTT, WebRTC',
    'Systems'    => 'Linux, Cisco, Huawei',
];

if ($viewMd) {
    $md = "# Yeisen Kenneth López Reyes\n\n$title\n\n$intro\n\n## Projects\n";
    foreach ($projects as $p) {
        $md .= "\n### {$p['name']}\n\n{$p['text']}\n\n";
        foreach ($p['specs'] as $label => $value) $md .= "- $label: $value\n";
        foreach ($p['links'] as $label => $url) $md .= "- [$label]($url)\n";
    }
    $md .= "\n## Blog\n\n";
    foreach ($latest as $p) {
        $md .= "- [{$p['title']}]($siteUrl/blog/post.php?slug={$p['slug']}), " . date('M j, Y', strtotime($p['published_at'])) . "\n";
    }
    $md .= "\n## Tools\n\n";
    foreach ($tools as $label => $value) $md .= "- $label: $value\n";
    $md .= "\n## Contact\n\n- <me@yeisen.dev>\n- [GitHub]($github)\n- [LinkedIn](https://www.linkedin.com/in/yeisen-kenneth-l%C3%B3pez-reyes-a423b633b)\n";
}

function h(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Yeisen Kenneth López Reyes — IT Engineering student</title>
<meta name="description" content="<?= h($title . ' ' . $intro) ?>">
<link rel="canonical" href="<?= h($siteUrl . '/') ?>">
<meta property="og:type"        content="website">
<meta property="og:title"       content="Yeisen Kenneth López Reyes — IT Engineering student">
<meta property="og:description" content="<?= h($title . ' ' . $intro) ?>">
<meta property="og:url"         content="<?= h($siteUrl . '/') ?>">
<meta property="og:image"       content="<?= h($siteUrl . '/img/icono.png?v=3') ?>">
<meta property="og:site_name"   content="Yeisen Kenneth">
<meta name="twitter:card"        content="summary_large_image">
<meta name="twitter:title"       content="Yeisen Kenneth López Reyes — IT Engineering student">
<meta name="twitter:description" content="<?= h($title . ' ' . $intro) ?>">
<meta name="twitter:image"       content="<?= h($siteUrl . '/img/icono.png?v=3') ?>">
<link rel="icon" type="image/png" href="/img/icono.png?v=3">
<link rel="apple-touch-icon" href="/img/icono.png?v=3">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/site.css?v=<?= filemtime(__DIR__ . '/assets/css/site.css') ?>">
</head>
<body class="home">
<a class="skip-link" href="#main">Skip to content</a>

<?php require __DIR__ . '/includes/nav.php'; ?>

<main class="page" id="main">
<?php if ($viewMd): ?>
<pre class="md-source"><?= h($md) ?></pre>
<?php else: ?>

<section class="hero">
  <h1><?= h($title) ?></h1>
  <p><?= h($intro) ?></p>
</section>

<div id="projects">
  <section class="row">
    <div>
      <h2><?= h($projects['silex']['name']) ?></h2>
      <p id="silex-text"><?= h($projects['silex']['text']) ?></p>
      <div class="lock" id="silex-demo" hidden>
        <button type="button" class="btn" id="silex-lock">See what the server sees</button>
        <p id="silex-note" aria-live="polite">Encrypts the paragraph above in your browser.</p>
      </div>
      <dl class="specs">
        <?php foreach ($projects['silex']['specs'] as $label => $value): ?>
        <div><dt><?= h($label) ?></dt><dd><?= h($value) ?></dd></div>
        <?php endforeach; ?>
      </dl>
      <p class="links"><?php foreach ($projects['silex']['links'] as $label => $url): ?><a href="<?= h($url) ?>"><?= h($label) ?></a><?php endforeach; ?></p>
    </div>
    <div class="shots phones">
      <img src="/img/silex-chat.webp" width="480" height="960" alt="Sample conversation in Silex">
      <img src="/img/silex-verify.webp" width="480" height="960" alt="Safety number and QR code in Silex">
    </div>
  </section>
  <section class="row">
    <div>
      <h2><?= h($projects['juglar']['name']) ?></h2>
      <p><?= h($projects['juglar']['text']) ?></p>
      <div class="listen">
        <a class="btn" href="/assets/audio/juglar-es.mp3" data-listen="es">Listen in Spanish</a>
        <a class="btn" href="/assets/audio/juglar-en.mp3" data-listen="en">Listen in English</a>
        <p>An 18-second story with five voices, made with Juglar. The app reads Spanish; the English take is an experiment.</p>
      </div>
      <dl class="specs">
        <?php foreach ($projects['juglar']['specs'] as $label => $value): ?>
        <div><dt><?= h($label) ?></dt><dd><?= h($value) ?></dd></div>
        <?php endforeach; ?>
      </dl>
      <p class="links"><?php foreach ($projects['juglar']['links'] as $label => $url): ?><a href="<?= h($url) ?>"><?= h($label) ?></a><?php endforeach; ?></p>
    </div>
    <div class="shots">
      <img src="/img/juglar.webp" width="1280" height="692" alt="Juglar with a chapter open and its voice cast" loading="lazy">
      <?php foreach ($sample as $lang => $lines): ?>
      <ol class="script" id="script-<?= $lang ?>" lang="<?= $lang ?>"<?= $lang === 'es' ? '' : ' hidden' ?>>
        <?php foreach ($lines as [$start, $line]): ?>
        <li data-start="<?= $start ?>"><?= h($line) ?></li>
        <?php endforeach; ?>
      </ol>
      <?php endforeach; ?>
    </div>
  </section>
  <section class="row">
    <div>
      <h2><?= h($projects['lux']['name']) ?></h2>
      <p><?= h($projects['lux']['text']) ?></p>
      <dl class="specs">
        <?php foreach ($projects['lux']['specs'] as $label => $value): ?>
        <div><dt><?= h($label) ?></dt><dd><?= h($value) ?></dd></div>
        <?php endforeach; ?>
      </dl>
      <p class="links"><?php foreach ($projects['lux']['links'] as $label => $url): ?><a href="<?= h($url) ?>"><?= h($label) ?></a><?php endforeach; ?></p>
    </div>
    <div class="shots phones">
      <img src="/img/lux-inicio.webp" width="480" height="853" alt="Lux home screen" loading="lazy">
      <img src="/img/lux-santo.webp" width="480" height="853" alt="List of saints in Lux" loading="lazy">
    </div>
  </section>
  <section class="row">
    <div>
      <h2><?= h($projects['trama']['name']) ?></h2>
      <p><?= h($projects['trama']['text']) ?></p>
      <dl class="specs">
        <?php foreach ($projects['trama']['specs'] as $label => $value): ?>
        <div><dt><?= h($label) ?></dt><dd><?= h($value) ?></dd></div>
        <?php endforeach; ?>
      </dl>
    </div>
    <div class="shots phones">
      <img src="/img/trama-descubrir.webp" width="480" height="960" loading="lazy" alt="Trama: a suggested student with an 87% match and the reasons behind it">
      <img src="/img/trama-perfil.webp" width="480" height="960" loading="lazy" alt="Trama: a student profile with interests and a 94% compatibility score">
    </div>
    <div class="note">
      <h3>Making it faster</h3>
      <p>I load tested the engine and found two problems. Saving a new student to disk blocked every other request, and each candidate was being scored twice.</p>
      <p>Now searches keep running while it saves, and each candidate is scored once. With 50 users, 95% of requests finish in 13.2 ms or less, and at its peak the engine handles 66% more requests per second.</p>
    </div>
    <figure class="shots bench">
      <?php foreach ($loadTest as [$metric, $hint, $unit, $before, $after]): ?>
      <div>
        <h3><?= h($metric) ?> <span><?= h($hint) ?></span></h3>
        <?php foreach (['Before' => $before, 'After' => $after] as $label => $value): ?>
        <p class="<?= strtolower($label) ?>"><span><?= $label ?></span><i style="--w: <?= round($value / max($before, $after) * 100, 1) ?>%"></i><span><?= $value ?> <?= $unit ?></span></p>
        <?php endforeach; ?>
      </div>
      <?php endforeach; ?>
      <figcaption>1,000 test students. The engine and the load generator ran on the same machine.</figcaption>
    </figure>
  </section>
</div>

<section class="row" id="blog">
  <h2>Blog</h2>
  <?php if ($latest): ?>
  <ul class="posts">
    <?php foreach ($latest as $p): ?>
    <li>
      <a href="/blog/post.php?slug=<?= h($p['slug']) ?>"><?= h($p['title']) ?></a>
      <time datetime="<?= h(date('Y-m-d', strtotime($p['published_at']))) ?>"><?= h(date('M j, Y', strtotime($p['published_at']))) ?></time>
    </li>
    <?php endforeach; ?>
  </ul>
  <?php else: ?>
  <p>No posts yet.</p>
  <?php endif; ?>
</section>

<section class="row" id="tools">
  <h2>Tools</h2>
  <dl class="specs">
    <?php foreach ($tools as $label => $value): ?>
    <div><dt><?= h($label) ?></dt><dd><?= h($value) ?></dd></div>
    <?php endforeach; ?>
  </dl>
</section>

<script>
(function () {
  var btns = [].slice.call(document.querySelectorAll('[data-listen]'));
  var audio = new Audio(), current = null;
  function label(btn, playing) {
    btn.textContent = playing ? 'Pause' : btn.dataset.label;
  }
  function mark() {
    if (!current) return;
    var lines = document.querySelectorAll('#script-' + current.dataset.listen + ' li'), active = -1;
    if (!audio.ended) lines.forEach(function (li, i) { if (audio.currentTime + 0.1 >= +li.dataset.start) active = i; });
    lines.forEach(function (li, i) { li.classList.toggle('now', i === active); });
  }
  btns.forEach(function (btn) {
    btn.dataset.label = btn.textContent;
    btn.setAttribute('role', 'button');
    btn.addEventListener('keydown', function (e) { if (e.key === ' ') { e.preventDefault(); btn.click(); } });
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      if (current === btn && !audio.paused) return audio.pause();
      if (current !== btn) {
        if (current) label(current, false);
        current = btn;
        audio.src = btn.href;
        btns.forEach(function (b) { document.getElementById('script-' + b.dataset.listen).hidden = b !== btn; });
      }
      audio.play().catch(function () { label(btn, false); });
    });
  });
  audio.addEventListener('play', function () { label(current, true); });
  ['pause', 'ended'].forEach(function (n) { audio.addEventListener(n, function () { label(current, false); mark(); }); });
  audio.addEventListener('timeupdate', mark);
})();
</script>
<script>
(function () {
  if (!window.crypto || !crypto.subtle) return;
  var text = document.getElementById('silex-text');
  var note = document.getElementById('silex-note');
  var btn = document.getElementById('silex-lock');
  var plain = text.textContent, idle = btn.textContent, idleNote = note.textContent;
  document.getElementById('silex-demo').hidden = false;
  btn.addEventListener('click', async function () {
    if (text.classList.toggle('cipher')) {
      var key = await crypto.subtle.generateKey({ name: 'AES-GCM', length: 256 }, false, ['encrypt']);
      var iv = crypto.getRandomValues(new Uint8Array(12));
      var out = await crypto.subtle.encrypt({ name: 'AES-GCM', iv: iv }, key, new TextEncoder().encode(plain));
      if (!text.classList.contains('cipher')) return;
      text.textContent = btoa(String.fromCharCode.apply(null, new Uint8Array(out)));
      btn.textContent = 'Show the text';
      note.textContent = 'AES-256-GCM, with a key your browser just made.';
    } else {
      text.textContent = plain;
      btn.textContent = idle;
      note.textContent = idleNote;
    }
  });
})();
</script>
<?php endif; ?>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
