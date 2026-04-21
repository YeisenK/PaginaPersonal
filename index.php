<?php
declare(strict_types=1);
header('Content-Type: text/html; charset=UTF-8');
require_once __DIR__ . '/includes/db.php';

$latest = [];
try {
    $stmt = db()->query(
        "SELECT slug, title, excerpt, body_md, published_at
         FROM posts WHERE status='published'
         ORDER BY published_at DESC LIMIT 3"
    );
    $latest = $stmt->fetchAll();
} catch (Throwable $e) {
    $latest = [];
}

$cfg     = cfg();
$siteUrl = $cfg['site_url'];

function h(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Yeisen Kenneth // :)</title>
<meta name="description" content="IT Engineering student. Systems architecture, algorithmic optimization, full-stack development.">
<link rel="canonical" href="<?= h($siteUrl . '/') ?>">
<meta property="og:type"        content="website">
<meta property="og:title"       content="Yeisen Kenneth // :)">
<meta property="og:description" content="IT Engineering student. Systems architecture, algorithmic optimization, full-stack development.">
<meta property="og:url"         content="<?= h($siteUrl . '/') ?>">
<meta property="og:image"       content="<?= h($siteUrl . '/img/icono.png') ?>">
<meta property="og:site_name"   content="Yeisen Kenneth">
<meta name="twitter:card"        content="summary_large_image">
<meta name="twitter:title"       content="Yeisen Kenneth // :)">
<meta name="twitter:description" content="IT Engineering student. Systems architecture, algorithmic optimization, full-stack development.">
<meta name="twitter:image"       content="<?= h($siteUrl . '/img/icono.png') ?>">
<link rel="icon" type="image/png" href="/img/icono.png">
<link rel="apple-touch-icon" href="/img/icono.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500&family=Syne:wght@400;500;600;700;800&family=Space+Mono:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/site.css">
</head>
<body class="home">
<a class="skip-link" href="#about">Saltar al contenido</a>

<div class="cursor-main" id="cursorMain"></div>
<div class="grid-bg"></div>
<div class="glow-blob glow-1"></div>
<div class="glow-blob glow-2"></div>

<!-- NAV (partial global) -->
<?php require __DIR__ . '/includes/nav.php'; ?>

<!-- HERO -->
<section id="about">
  <div class="hero">
    <div class="hero-left">
      <div class="hero-tag">Available for opportunities</div>
      <h1 class="hero-name">
        <span class="line1">YEISEN</span><br>
        <span class="line2">KENNETH</span><br>
        <span class="line3">LÓPEZ REYES</span>
      </h1>
      <p class="hero-bio">
        IT Engineering student at Universidad Anáhuac with a focus on
        systems architecture, algorithmic optimization, and full-stack development.
        I build things that are precise, resilient, and mathematically grounded.
      </p>
      <div class="hero-cta">
        <a href="#projects" class="btn-primary">
          View Projects
          <svg viewBox="0 0 16 16" fill="none" width="14" height="14">
            <path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </a>
        <a href="#contact" class="btn-secondary">Get in touch</a>
      </div>

      <?php if (!empty($latest[0])):
        $featured = $latest[0];
        $fExcerpt = $featured['excerpt'] ?? '';
        if ($fExcerpt === '' || $fExcerpt === null) {
          $raw = $featured['body_md'] ?? '';
          $fExcerpt = trim(preg_replace('/\s+/', ' ', strip_tags((string)$raw)));
          if (mb_strlen($fExcerpt) > 160) $fExcerpt = mb_substr($fExcerpt, 0, 157) . '…';
        }
      ?>
      <a class="latest-post-card" href="/blog/post.php?slug=<?= h($featured['slug']) ?>">
        <span class="latest-post-kicker">// Latest post</span>
        <div class="latest-post-body">
          <h3 class="latest-post-title"><?= h($featured['title']) ?></h3>
          <?php if ($fExcerpt !== ''): ?>
            <p class="latest-post-excerpt"><?= nl2br(h($fExcerpt)) ?></p>
          <?php endif; ?>
        </div>
        <span class="latest-post-cta">
          Read post
          <svg viewBox="0 0 16 16" fill="none" width="12" height="12" aria-hidden="true">
            <path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </span>
        <span class="latest-post-date"><?= h(date('M d, Y', strtotime($featured['published_at']))) ?></span>
      </a>
      <?php endif; ?>
    </div>

    <div class="hero-right">
      <div class="terminal">
        <div class="terminal-bar">
          <div class="terminal-dot td1"></div>
          <div class="terminal-dot td2"></div>
          <div class="terminal-dot td3"></div>
          <div class="terminal-title">yeisen@portfolio ~ zsh</div>
        </div>
        <div class="terminal-body">
          <div><span class="t-prompt">$</span><span class="t-cmd">whoami</span></div>
          <div class="t-out">Yeisen Kenneth López Reyes</div>
          <br>
          <div><span class="t-prompt">$</span><span class="t-cmd">cat profile.json</span></div>
          <div class="t-out">{</div>
          <div class="t-out">&nbsp;&nbsp;<span class="t-key">"role"</span>: <span class="t-val">"IT Engineering Student"</span>,</div>
          <div class="t-out">&nbsp;&nbsp;<span class="t-key">"university"</span>: <span class="t-val">"Anáhuac"</span>,</div>
          <div class="t-out">&nbsp;&nbsp;<span class="t-key">"focus"</span>: [</div>
          <div class="t-out">&nbsp;&nbsp;&nbsp;&nbsp;<span class="t-val">"Systems Architecture"</span>,</div>
          <div class="t-out">&nbsp;&nbsp;&nbsp;&nbsp;<span class="t-val">"Algorithm Optimization"</span>,</div>
          <div class="t-out">&nbsp;&nbsp;&nbsp;&nbsp;<span class="t-val">"Competitive Programming"</span></div>
          <div class="t-out">&nbsp;&nbsp;],</div>
          <div class="t-out">&nbsp;&nbsp;<span class="t-key">"status"</span>: <span class="t-val">"building things"</span></div>
          <div class="t-out">}</div>
          <br>
          <div><span class="t-prompt">$</span><span class="t-cursor"></span></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ROLE MARQUEE -->
<div class="role-marquee" aria-hidden="true">
  <div class="role-track">
    <?php for ($i = 0; $i < 2; $i++): ?>
      <span>IT Engineer</span><em>✦</em>
      <span class="accent">ICPC National Finalist</span><em>✦</em>
      <span>Full-Stack Developer</span><em>✦</em>
      <span class="accent">Systems Architect</span><em>✦</em>
      <span>Competitive Programmer</span><em>✦</em>
    <?php endfor; ?>
  </div>
</div>

<!-- SKILLS -->
<section id="skills">
  <div class="section-wrap">
    <div class="section-header reveal">
      <span class="section-num">01 /</span>
      <h2 class="section-title">Skills</h2>
      <div class="section-line"></div>
    </div>

    <div class="skills-grid">
      <div class="skill-group reveal">
        <div class="skill-group-title">Coding Languages</div>
        <div class="skill-tags">
          <span class="skill-tag">C</span>
          <span class="skill-tag">C++</span>
          <span class="skill-tag">C#</span>
          <span class="skill-tag">Java</span>
          <span class="skill-tag">Dart / Flutter</span>
          <span class="skill-tag">Python</span>
          <span class="skill-tag">JS</span>
          <span class="skill-tag">SQL</span>
        </div>
      </div>
      <div class="skill-group reveal">
        <div class="skill-group-title">Frameworks &amp; Development</div>
        <div class="skill-tags">
          <span class="skill-tag">Spring Boot</span>
          <span class="skill-tag">FastAPI</span>
          <span class="skill-tag">Flutter</span>
          <span class="skill-tag">Docker</span>
          <span class="skill-tag">PostgreSQL</span>
          <span class="skill-tag">Redis</span>
          <span class="skill-tag">REST APIs</span>
          <span class="skill-tag">WebRTC</span>
        </div>
      </div>
      <div class="skill-group reveal">
        <div class="skill-group-title">Systems &amp; Infrastructure</div>
        <div class="skill-tags">
          <span class="skill-tag">Linux (Ubuntu / Fedora / Debian / RHEL)</span>
          <span class="skill-tag">Cisco</span>
          <span class="skill-tag">Huawei</span>
          <span class="skill-tag">Nginx</span>
          <span class="skill-tag">MariaDB</span>
          <span class="skill-tag">MQTT</span>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="section-divider"></div>

<!-- PROJECTS -->
<section id="projects">
  <div class="section-wrap">
    <div class="section-header reveal">
      <span class="section-num">02 /</span>
      <h2 class="section-title">Projects</h2>
      <div class="section-line"></div>
    </div>

    <div class="projects-grid">

      <!-- SILEX — FEATURED -->
      <article class="project-card featured reveal">
        <div style="display:flex; flex-direction: column; gap: 16px;">
          <div class="project-meta">
            <span class="tag-pill featured">featured</span>
            <span>001</span>
            <span>security · full-stack</span>
          </div>
          <div>
            <div class="project-name">Silex</div>
            <div class="project-tagline">End-to-end encrypted messaging, built around privacy and resilience</div>
          </div>
          <p class="project-desc">
            <strong>Security-first messaging app</strong> with end-to-end encryption at its core.
            Full front and back end, architecture designed around communication privacy, key management
            and resilience to compromise. Name derived from the hardness of <em>flint</em>.
          </p>
          <div class="project-stack">
            <span class="stack-tag">e2e encryption</span>
            <span class="stack-tag">security architecture</span>
            <span class="stack-tag">key management</span>
            <span class="stack-tag">full-stack</span>
          </div>
          <div class="project-actions">
            <a href="https://github.com/YeisenK/Silex" target="_blank" rel="noopener" class="project-link primary">
              GitHub
              <svg viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
          </div>
        </div>
        <div>
          <ul class="project-detail-list">
            <li><strong>End-to-end encryption</strong> — messages encrypted on-device; server never sees plaintext.</li>
            <li><strong>Resilient key management</strong> — designed so a compromised server can't expose past conversations.</li>
            <li><strong>Full-stack architecture</strong> — complete pipeline from client UI to backend services, designed around the security boundary.</li>
            <li><strong>Privacy-first design</strong> — every feature evaluated against what the server is allowed to learn.</li>
          </ul>
        </div>
      </article>

      <!-- AGROCORE -->
      <article class="project-card reveal">
        <div class="project-meta">
          <span class="tag-pill">full-stack · iot</span>
          <span>002</span>
        </div>
        <div>
          <div class="project-name">AgroCore</div>
          <div class="project-tagline">Full-stack agricultural platform on microkernel architecture</div>
        </div>
        <p class="project-desc">
          End-to-end agricultural system from hardware to dashboard — embedded devices,
          cloud infrastructure and real-time IoT data. Production server stack on a
          Raspberry Pi 5 with LoRa + ESP8266 sensor nodes. Led the team as project manager.
        </p>
        <div class="project-stack">
          <span class="stack-tag">raspberry pi 5</span>
          <span class="stack-tag">nginx</span>
          <span class="stack-tag">mariadb</span>
          <span class="stack-tag">mqtt</span>
          <span class="stack-tag">lora</span>
          <span class="stack-tag">esp8266</span>
        </div>
        <div class="project-actions">
          <a href="https://github.com/YeisenK/AgroCore_Local" target="_blank" rel="noopener" class="project-link primary">GitHub →</a>
        </div>
      </article>

      <!-- STRENGTH LABS -->
      <article class="project-card reveal">
        <div class="project-meta">
          <span class="tag-pill">mobile</span>
          <span>003</span>
        </div>
        <div>
          <div class="project-name">Strength Labs</div>
          <div class="project-tagline">Mathematical training optimization</div>
        </div>
        <p class="project-desc">
          Training app driven by mathematical fatigue-accumulation and recovery-curve models.
          Dynamically adjusts training volume and plan structure based on the computed fatigue state.
        </p>
        <div class="project-stack">
          <span class="stack-tag">flutter</span>
          <span class="stack-tag">mathematical modeling</span>
          <span class="stack-tag">full-stack</span>
        </div>
        <div class="project-actions">
          <a href="https://github.com/YeisenK/StrengthLabs" target="_blank" rel="noopener" class="project-link">Frontend →</a>
          <a href="https://github.com/YeisenK/StrengthLabsBackend" target="_blank" rel="noopener" class="project-link">Backend →</a>
        </div>
      </article>

      <!-- ICPC -->
      <article class="project-card wide reveal">
        <div class="project-meta">
          <span class="tag-pill trophy">🏆 national finalist</span>
          <span>004</span>
          <span>competitive programming</span>
        </div>
        <div>
          <div class="project-name">ICPC</div>
          <div class="project-tagline">National Finalist — ICPC Mexico 2025</div>
        </div>
        <p class="project-desc" style="max-width: 720px;">
          Solutions and preparation material from competing in the
          <strong>ICPC Mexico 2025</strong>, where I reached the national finals.
          Covers graph algorithms, dynamic programming, mathematical optimization,
          and complexity-constrained implementations under contest conditions.
        </p>
        <div class="project-stack">
          <span class="stack-tag">c++</span>
          <span class="stack-tag">graph algorithms</span>
          <span class="stack-tag">dynamic programming</span>
          <span class="stack-tag">complexity analysis</span>
        </div>
        <div class="project-actions">
          <a href="https://github.com/YeisenK/ICPC" target="_blank" rel="noopener" class="project-link primary">GitHub →</a>
          <a href="/icpc/icpc.php" class="project-link">Explore ICPC Hub →</a>
          <a href="/icpc/problemset.php" class="project-link">Problem Set →</a>
        </div>

        <div class="icpc-banner">
          <div>
            <div class="icpc-banner-title">A dedicated space for competitive programming</div>
            <p>Contest-ready templates, problem breakdowns, complexity notes, and training material.</p>
          </div>
          <a href="/icpc/icpc.php" class="btn-primary" style="margin: 0;">
            Enter ICPC Hub →
          </a>
        </div>
      </article>

    </div>
  </div>
</section>

<div class="section-divider"></div>

<!-- BLOG PREVIEW -->
<section id="blog">
  <div class="section-wrap">
    <div class="section-header reveal">
      <span class="section-num">03 /</span>
      <h2 class="section-title">Latest from the blog</h2>
      <div class="section-line"></div>
      <a href="/blog/" class="btn-secondary">All posts →</a>
    </div>

    <?php if (!empty($latest)): ?>
      <div class="blog-grid">
        <?php foreach ($latest as $p): ?>
          <a class="blog-card reveal" href="/blog/post.php?slug=<?= h($p['slug']) ?>">
            <div class="date"><?= h(date('M d, Y', strtotime($p['published_at']))) ?></div>
            <h3><?= h($p['title']) ?></h3>
            <?php if (!empty($p['excerpt'])): ?>
              <p><?= nl2br(h($p['excerpt'])) ?></p>
            <?php endif; ?>
            <span class="read">Read post →</span>
          </a>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="blog-empty reveal">
        <p>New writing coming soon. <a href="/blog/">Open the blog →</a></p>
      </div>
    <?php endif; ?>
  </div>
</section>

<div class="section-divider"></div>

<!-- CONTACT -->
<section id="contact">
  <div class="section-wrap">
    <div class="section-header reveal">
      <span class="section-num">04 /</span>
      <h2 class="section-title">Contact</h2>
      <div class="section-line"></div>
    </div>

    <div class="contact-inner">
      <div class="contact-left reveal">
        <div class="big-text">Let's<br><span>build</span><br>something.</div>
        <p>Open to internships, collaborations, and interesting engineering problems. If you're working on something that demands precision and rigorous thinking — let's talk.</p>
        <a href="https://github.com/YeisenK" target="_blank" rel="noopener" class="btn-primary">
          GitHub Profile
          <svg viewBox="0 0 16 16" fill="none" width="14" height="14">
            <path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </a>
      </div>

      <div class="contact-links reveal">
        <a href="https://www.linkedin.com/in/yeisen-kenneth-l%C3%B3pez-reyes-a423b633b" target="_blank" rel="noopener" class="contact-item">
          <div class="contact-item-icon">💼</div>
          <div class="contact-item-info">
            <div class="contact-item-label">LinkedIn</div>
            <div class="contact-item-value">Yeisen Kenneth López Reyes</div>
          </div>
          <div class="contact-arrow">→</div>
        </a>
        <a href="https://github.com/YeisenK" target="_blank" rel="noopener" class="contact-item">
          <div class="contact-item-icon">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
              <path d="M12 2C6.477 2 2 6.477 2 12c0 4.418 2.865 8.166 6.839 9.489.5.092.682-.217.682-.482 0-.237-.009-.868-.013-1.703-2.782.604-3.369-1.342-3.369-1.342-.454-1.154-1.11-1.462-1.11-1.462-.908-.62.069-.607.069-.607 1.003.07 1.531 1.03 1.531 1.03.892 1.529 2.341 1.087 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.11-4.555-4.943 0-1.091.39-1.984 1.029-2.683-.103-.253-.446-1.27.098-2.647 0 0 .84-.268 2.75 1.025A9.578 9.578 0 0112 6.836c.85.004 1.705.114 2.504.336 1.909-1.293 2.747-1.025 2.747-1.025.546 1.377.202 2.394.1 2.647.64.699 1.028 1.592 1.028 2.683 0 3.842-2.339 4.687-4.566 4.935.359.309.678.919.678 1.852 0 1.336-.012 2.415-.012 2.743 0 .267.18.578.688.48C19.138 20.163 22 16.418 22 12c0-5.523-4.477-10-10-10z" fill="currentColor"/>
            </svg>
          </div>
          <div class="contact-item-info">
            <div class="contact-item-label">GitHub</div>
            <div class="contact-item-value">github.com/YeisenK</div>
          </div>
          <div class="contact-arrow">→</div>
        </a>
        <button type="button" class="contact-item footer-email" data-email="me@yeisen.dev"
                aria-label="Copiar correo me@yeisen.dev al portapapeles">
          <div class="contact-item-icon">✉</div>
          <div class="contact-item-info">
            <div class="contact-item-label">Email</div>
            <div class="contact-item-value" data-copy-label>me@yeisen.dev</div>
          </div>
          <div class="contact-arrow">⧉</div>
        </button>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

<script>
  const cursor = document.getElementById('cursorMain');
  document.addEventListener('mousemove', e => {
    cursor.style.left = e.clientX + 'px';
    cursor.style.top  = e.clientY + 'px';
  });
  document.querySelectorAll('a, button, .project-card, .skill-group, .blog-card').forEach(el => {
    el.addEventListener('mouseenter', () => cursor.classList.add('hover'));
    el.addEventListener('mouseleave', () => cursor.classList.remove('hover'));
  });

  const revealObs = new IntersectionObserver(entries => {
    entries.forEach((entry, i) => {
      if (entry.isIntersecting) {
        setTimeout(() => entry.target.classList.add('visible'), i * 80);
        revealObs.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });
  document.querySelectorAll('.reveal').forEach(el => revealObs.observe(el));

  const navToggle = document.getElementById('nav-toggle');
  document.querySelectorAll('#nav-links a').forEach(a => {
    a.addEventListener('click', () => { if (navToggle) navToggle.checked = false; });
  });

  const marquee = document.querySelector('.role-marquee');
  if (marquee) {
    const mObs = new IntersectionObserver(entries => {
      entries.forEach(e => marquee.classList.toggle('paused', !e.isIntersecting));
    });
    mObs.observe(marquee);
  }
</script>
</body>
</html>
