<?php
declare(strict_types=1);
// Newsletter oculto hasta nuevo aviso
http_response_code(404);
exit;
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/newsletter.php';
require_once __DIR__ . '/../includes/layout.php';

header('Referrer-Policy: no-referrer');

$token = $_GET['t'] ?? $_POST['t'] ?? '';
$sub   = sub_by_token($token);

$saved = false;
$error = '';

if ($sub && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $langs = implode(',', array_filter(
        (array)($_POST['langs'] ?? []),
        fn($l) => in_array($l, ['es','de','zh'], true)
    ));
    if ($langs === '') {
        $error = 'Selecciona al menos un idioma.';
    } elseif (sub_update_prefs($token, $langs)) {
        $saved = true;
        $sub['langs'] = $langs; // refleja el cambio sin releer
    }
}

layout_header('Preferencias de idioma', '', ['canonical' => cfg()['site_url'] . '/newsletter/preferences.php']);
?>
<meta name="referrer" content="no-referrer">
<div style="max-width:480px;margin:60px auto;padding:0 20px 80px;">

  <h1 style="margin-bottom:8px;">Preferencias del newsletter</h1>

  <?php if (!$sub): ?>
    <p style="color:var(--muted);">Enlace inválido o expirado.</p>
    <a href="/newsletter.php" class="btn" style="margin-top:16px;">Suscribirme</a>

  <?php elseif ($sub['status'] !== 'active'): ?>
    <p style="color:var(--muted);">Esta suscripción está inactiva.</p>
    <a href="/newsletter.php" class="btn" style="margin-top:16px;">Suscribirme de nuevo</a>

  <?php else: ?>

    <?php if ($saved): ?>
      <div class="flash success" style="margin-bottom:16px;">✔ Preferencias guardadas.</div>
    <?php elseif ($error): ?>
      <div class="flash error" style="margin-bottom:16px;"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <p style="color:var(--muted);margin-bottom:24px;line-height:1.7;">
      Elige en qué idiomas quieres recibir las entradas del blog.
    </p>

    <form method="POST">
      <input type="hidden" name="t" value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">

      <div class="field" style="margin-bottom:24px;">
        <div style="display:flex;gap:16px;flex-wrap:wrap;">
          <?php foreach (['es' => 'Español', 'de' => 'Deutsch', 'zh' => '中文'] as $code => $label): ?>
            <?php $checked = str_contains($sub['langs'], $code) ? 'checked' : ''; ?>
            <label style="display:flex;align-items:center;gap:8px;cursor:pointer;color:var(--text);">
              <input type="checkbox" name="langs[]" value="<?= $code ?>" <?= $checked ?>> <?= $label ?>
            </label>
          <?php endforeach; ?>
        </div>
      </div>

      <button type="submit" class="btn">Guardar preferencias</button>
    </form>

    <p style="margin-top:24px;font-size:0.82rem;color:var(--muted);">
      ¿Quieres darte de baja completamente?
      <a href="/newsletter/unsubscribe.php?t=<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">Cancelar suscripción</a>
    </p>

  <?php endif; ?>

</div>
<?php layout_footer(); ?>
