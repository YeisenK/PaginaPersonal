<?php
declare(strict_types=1);
// Newsletter oculto hasta nuevo aviso
http_response_code(404);
exit;
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/newsletter.php';
require_once __DIR__ . '/../includes/layout.php';

// Evitar que el token se filtre via Referer si la página carga recursos externos
header('Referrer-Policy: no-referrer');

$token = $_GET['t'] ?? '';

// Soportar one-click List-Unsubscribe-Post (RFC 8058): POST con List-Unsubscribe=One-Click
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    sub_unsubscribe($token);
    http_response_code(200);
    exit;
}

$ok = sub_unsubscribe($token);

layout_header('Cancelar suscripción', '', ['canonical' => cfg()['site_url'] . '/newsletter/unsubscribe.php']);
?>
<meta name="referrer" content="no-referrer">
<div style="max-width:480px;margin:60px auto;text-align:center;padding:0 20px 80px;">

<?php if ($ok): ?>
  <div style="font-size:2rem;margin-bottom:16px;color:var(--accent);">✔</div>
  <h1 style="margin-bottom:12px;">Suscripción cancelada</h1>
  <p style="color:var(--muted);line-height:1.7;">
    Te has dado de baja correctamente. No recibirás más correos.
  </p>
<?php else: ?>
  <div style="font-size:2rem;margin-bottom:16px;color:var(--muted);">—</div>
  <h1 style="margin-bottom:12px;">Enlace inválido</h1>
  <p style="color:var(--muted);line-height:1.7;">
    Este enlace ya no es válido. Es posible que ya hayas cancelado la suscripción.
  </p>
<?php endif; ?>

<a href="/blog/" style="color:var(--muted);font-size:0.85rem;margin-top:20px;display:inline-block;">
  ← Volver al blog
</a>

</div>
<?php layout_footer(); ?>
