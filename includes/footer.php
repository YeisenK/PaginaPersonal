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
