<?php /* Global footer — incluido por layout.php e index.php */ ?>
<footer class="site-footer">
  <?php if (false): /* newsletter oculto hasta nuevo aviso */ ?>
  <div class="footer-newsletter">
    <form method="POST" action="/newsletter/subscribe.php" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
      <input type="text" name="website" value="" style="display:none;" tabindex="-1" autocomplete="off">
      <input type="email" name="email" required placeholder="tu@correo.com"
             style="flex:1;min-width:180px;background:var(--surface);border:1px solid var(--border);color:var(--text);padding:8px 12px;border-radius:5px;font-family:inherit;font-size:0.82rem;"
             autocomplete="email" aria-label="Tu email para el newsletter">
      <input type="hidden" name="langs[]" value="es">
      <button type="submit" class="btn" style="padding:8px 16px;font-size:0.82rem;white-space:nowrap;">
        Suscribirme
      </button>
    </form>
    <p style="font-size:0.7rem;color:var(--muted);margin-top:6px;">
      Sin spam. <a href="/newsletter.php" style="color:var(--muted);">Elige idiomas →</a>
    </p>
  </div>
  <?php endif; ?>
  <p>© <?= date('Y') ?> Yeisen Kenneth López Reyes</p>
  <p>Plain PHP, CSS and JavaScript<?php if (isset($viewMd)): ?>. <a href="<?= $viewMd ? '/' : '/?view=md' ?>"><?= $viewMd ? 'View as page' : 'View as Markdown' ?></a><?php endif; ?></p>
</footer>
