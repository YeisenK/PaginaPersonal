<?php
declare(strict_types=1);
// ============================================================
//  CREACIÓN DEL USUARIO ADMIN — USAR UNA VEZ Y BORRAR
// ------------------------------------------------------------
//  Ejecuta este archivo UNA sola vez desde el navegador para
//  crear tu usuario, luego BÓRRALO del servidor.
// ============================================================
require_once __DIR__ . '/../includes/db.php';

$count = (int) db()->query('SELECT COUNT(*) FROM admin_users')->fetchColumn();
if ($count > 0) {
    exit('Ya existe un usuario admin. Elimina este archivo del servidor.');
}

$error = null; $ok = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim((string)($_POST['user'] ?? ''));
    $p = (string)($_POST['pass'] ?? '');
    if (!preg_match('/^[a-zA-Z0-9_.-]{3,64}$/', $u)) {
        $error = 'Usuario inválido (3–64 chars alfanuméricos).';
    } elseif (strlen($p) < 12) {
        $error = 'La contraseña debe tener al menos 12 caracteres.';
    } else {
        $hash = password_hash($p, PASSWORD_BCRYPT, ['cost' => 12]);
        db()->prepare('INSERT INTO admin_users (username, password_hash) VALUES (?, ?)')
            ->execute([$u, $hash]);
        $ok = true;
    }
}
?><!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Setup</title>
<link rel="stylesheet" href="/assets/css/site.css"></head>
<body><div class="grid-bg"></div>
<main class="page" style="max-width: 460px;">
<h1>Setup inicial</h1>
<?php if ($ok): ?>
  <div class="flash ok">Usuario creado. <strong>Borra ahora este archivo (admin/setup.php)</strong> del servidor y ve a <a href="/admin/login.php">/admin/login.php</a>.</div>
<?php else: ?>
  <?php if ($error): ?><div class="flash err"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="post" class="stack" autocomplete="off">
    <div class="field"><label>Usuario</label>
      <input type="text" name="user" required></div>
    <div class="field"><label>Contraseña (mín. 12)</label>
      <input type="password" name="pass" required minlength="12"></div>
    <button class="btn" type="submit">Crear admin</button>
  </form>
<?php endif; ?>
</main></body></html>
