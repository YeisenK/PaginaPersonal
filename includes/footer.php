<?php /* Global footer — incluido por layout.php e index.php */ ?>
<footer class="site-footer">
  <div class="footer-inner">
    <div class="footer-brand">
      <p class="footer-name foot-accent">Yeisen Kenneth López Reyes</p>
      <p class="footer-desc">IT student | Wanabe software architecth</p>
    </div>
    <div class="footer-links">
      <a class="footer-link" href="https://github.com/YeisenK" target="_blank" rel="noopener">GitHub ↗</a>
      <button type="button" class="footer-email" data-email="me@yeisen.dev"
              aria-label="Copiar correo me@yeisen.dev al portapapeles"
              title="Click para copiar">
        me@yeisen.dev
      </button>
    </div>
  </div>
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
  <p class="footer-copy">© <?= date('Y') ?> — All rights reserved.</p>
</footer>
<script>
(function(){
  document.querySelectorAll('.footer-email').forEach(function(btn){
    btn.addEventListener('click', function(){
      var email = btn.dataset.email;
      var target = btn.querySelector('[data-copy-label]') || btn;
      var original = target.dataset.original || target.textContent.trim();
      target.dataset.original = original;
      var done = function(ok){
        target.textContent = ok ? 'Copiado ✓' : 'Copia manual: ' + email;
        btn.classList.toggle('copied', ok);
        clearTimeout(btn._t);
        btn._t = setTimeout(function(){
          target.textContent = original;
          btn.classList.remove('copied');
        }, 1800);
      };
      if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(email).then(function(){ done(true); }, function(){ done(false); });
      } else {
        try {
          var ta = document.createElement('textarea');
          ta.value = email; ta.setAttribute('readonly','');
          ta.style.position='fixed'; ta.style.opacity='0';
          document.body.appendChild(ta); ta.select();
          var ok = document.execCommand('copy');
          document.body.removeChild(ta);
          done(!!ok);
        } catch(e){ done(false); }
      }
    });
  });
})();
</script>
