<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';

session_boot();
if (is_logged_in()) { header('Location: /admin/'); exit; }

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    if (!login_throttle_check($ip)) {
        $error = 'Demasiados intentos. Espera 15 minutos.';
    } else {
        $user = trim((string)($_POST['user'] ?? ''));
        $pass = (string)($_POST['pass'] ?? '');
        $ok = auth_login($user, $pass);
        login_throttle_bump($ip, $ok);
        if ($ok) { header('Location: /admin/'); exit; }
        $error = 'Credenciales inválidas.';
    }
}

require_once __DIR__ . '/../includes/layout.php';
layout_header('Admin — Login');
?>
<div style="max-width: 420px; margin: 40px auto;">
  <h1>Admin</h1>
  <p style="color: var(--muted); margin-bottom: 24px;">Acceso restringido.</p>
  <?php if ($error): ?><div class="flash err"><?= e($error) ?></div><?php endif; ?>
  <form method="post" class="stack" autocomplete="off">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <div class="field">
      <label for="user">Usuario</label>
      <input id="user" type="text" name="user" required maxlength="64" autofocus>
    </div>
    <div class="field">
      <label for="pass">Contraseña</label>
      <input id="pass" type="password" name="pass" required maxlength="200">
    </div>
    <button class="btn" type="submit">Entrar →</button>
  </form>
</div>
<?php layout_footer();
