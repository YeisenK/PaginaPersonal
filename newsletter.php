<?php
declare(strict_types=1);
// Newsletter oculto hasta nuevo aviso
http_response_code(404);
exit;
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/layout.php';

layout_header(
    'Newsletter',
    'Suscríbete para recibir nuevas entradas del blog directamente en tu correo.',
    ['canonical' => cfg()['site_url'] . '/newsletter.php']
);
?>
<div style="max-width:560px;margin:0 auto;padding:40px 0 80px;">

  <h1 style="margin-bottom:8px;">Newsletter</h1>
  <p style="color:var(--muted);margin-bottom:32px;line-height:1.7;">
    Una entrada, un correo. Sin spam, sin tracking, sin anuncios.<br>
    Puedes elegir en qué idiomas quieres recibir las entradas.
  </p>

  <?php if (isset($_GET['ok'])): ?>
    <div class="flash success">
      ✔ Revisa tu correo para confirmar la suscripción. El link expira en 48 h.
    </div>
  <?php elseif (isset($_GET['err'])): ?>
    <div class="flash error">
      <?= match($_GET['err']) {
          'invalid'   => 'Email inválido.',
          'langs'     => 'Selecciona al menos un idioma.',
          'throttle'  => 'Demasiados intentos. Vuelve en 15 minutos.',
          default     => 'Algo salió mal. Inténtalo de nuevo.',
      } ?>
    </div>
  <?php endif; ?>

  <form method="POST" action="/newsletter/subscribe.php">
    <input type="text" name="website" value="" style="display:none;" tabindex="-1" autocomplete="off">

    <div class="field">
      <label for="nl-email">Email</label>
      <input type="email" id="nl-email" name="email" required
             placeholder="tu@correo.com" autocomplete="email">
    </div>

    <div class="field" style="margin-top:20px;">
      <label>Idiomas</label>
      <div style="display:flex;gap:16px;margin-top:8px;flex-wrap:wrap;">
        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;color:var(--text);">
          <input type="checkbox" name="langs[]" value="es" checked> Español
        </label>
        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;color:var(--text);">
          <input type="checkbox" name="langs[]" value="de"> Deutsch
        </label>
        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;color:var(--text);">
          <input type="checkbox" name="langs[]" value="zh"> 中文
        </label>
      </div>
    </div>

    <p style="font-size:0.78rem;color:var(--muted);margin-top:16px;line-height:1.6;">
      Al suscribirte aceptas recibir emails con nuevas entradas del blog.
      Puedes darte de baja en cualquier momento desde el enlace al final de cada correo.
    </p>

    <button type="submit" class="btn" style="margin-top:20px;">Suscribirme</button>
  </form>

</div>
<?php layout_footer(); ?>
