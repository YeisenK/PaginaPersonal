<?php
declare(strict_types=1);
// Newsletter oculto hasta nuevo aviso
http_response_code(404);
exit;
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/newsletter.php';
require_once __DIR__ . '/../includes/layout.php';

$token = $_GET['t'] ?? '';
$sub   = sub_confirm($token);

layout_header('Suscripción confirmada', '', ['canonical' => cfg()['site_url'] . '/newsletter/confirm.php']);
?>
<div style="max-width:520px;margin:60px auto;text-align:center;padding:0 20px 80px;">

<?php if ($sub): ?>
  <div style="font-size:2rem;margin-bottom:16px;color:var(--accent);">✔</div>
  <h1 style="margin-bottom:12px;">¡Suscripción confirmada!</h1>
  <p style="color:var(--muted);line-height:1.7;margin-bottom:24px;">
    Ya recibirás un correo cuando publique una nueva entrada.
    Puedes cambiar tus idiomas o cancelar en cualquier momento.
  </p>
  <a href="/newsletter/preferences.php?t=<?= urlencode($sub['unsubscribe_token']) ?>"
     class="btn" style="margin-right:8px;">Ajustar idiomas</a>
  <a href="/blog/" style="color:var(--muted);font-size:0.85rem;">Ver el blog</a>

<?php else: ?>
  <div style="font-size:2rem;margin-bottom:16px;color:var(--accent3);">✗</div>
  <h1 style="margin-bottom:12px;">Enlace inválido o expirado</h1>
  <p style="color:var(--muted);line-height:1.7;margin-bottom:24px;">
    El enlace de confirmación expiró (48 h) o ya fue usado.
    Puedes volver a suscribirte.
  </p>
  <a href="/newsletter.php" class="btn">Suscribirme de nuevo</a>
<?php endif; ?>

</div>
<?php layout_footer(); ?>
