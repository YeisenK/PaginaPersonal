<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/layout.php';

http_response_code(404);
layout_header('404 — Not Found', 'Esta página no existe.');
?>
<div style="text-align: center; padding: 80px 0 60px;">
  <div style="color: var(--muted); font-size: 0.8rem; letter-spacing: 0.15em; text-transform: uppercase; margin-bottom: 16px;">// error</div>
  <h1 style="font-size: clamp(5rem, 12vw, 9rem); line-height: 1; color: var(--accent); margin-bottom: 8px;">404</h1>
  <p style="color: var(--muted); max-width: 380px; margin: 0 auto 40px; font-size: 0.95rem;">
    Esta página no existe o fue movida a otra dirección.
  </p>
  <div style="display: flex; gap: 14px; justify-content: center; flex-wrap: wrap;">
    <a class="btn" href="/">← Ir al inicio</a>
    <a class="btn ghost" href="/blog/">Ver el blog</a>
  </div>
</div>
<?php layout_footer();
