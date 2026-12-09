<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
require_auth();

$stmt = db()->query(
    "SELECT id, slug, title, status, updated_at, published_at
     FROM posts ORDER BY updated_at DESC"
);
$posts = $stmt->fetchAll();

// Newsletter oculto hasta nuevo aviso
$nl_count = -1;

layout_header('Admin — Panel');
?>
<header style="display:flex; justify-content: space-between; align-items: end; flex-wrap: wrap; gap: 16px;">
  <div>
    <div style="color: var(--muted); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.1em;">// admin</div>
    <h1>Entradas del blog</h1>
    <p style="color: var(--muted);">Sesión: <strong><?= e($_SESSION['user'] ?? '') ?></strong></p>
  </div>
  <div style="display:flex; gap: 10px; flex-wrap: wrap; align-items: center;">
    <?php if ($nl_count >= 0): ?>
      <a class="btn ghost" href="/admin/newsletter.php" style="font-size:0.82rem;">
        ✉ <?= $nl_count ?> subscriptores
      </a>
    <?php endif; ?>
    <a class="btn" href="/admin/new.php">+ Nueva entrada</a>
    <form method="post" action="/admin/logout.php" style="display:inline;">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <button class="btn ghost" type="submit">Cerrar sesión</button>
    </form>
  </div>
</header>

<?php if (!$posts): ?>
  <p style="color: var(--muted); margin-top: 40px;">No hay entradas todavía. Crea la primera.</p>
<?php else: ?>
<table class="table">
  <thead>
    <tr>
      <th>Título</th>
      <th>Estado</th>
      <th>Actualizado</th>
      <th></th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($posts as $p): ?>
    <tr>
      <td>
        <strong><?= e($p['title']) ?></strong><br>
        <span style="color: var(--muted); font-size: 0.75rem;">/<?= e($p['slug']) ?></span>
      </td>
      <td>
        <?php if ($p['status'] === 'published'): ?>
          <span class="badge pub">publicado</span>
        <?php else: ?>
          <span class="badge">borrador</span>
        <?php endif; ?>
      </td>
      <td style="color: var(--muted); font-size: 0.85rem;">
        <?= e(date('M d, Y H:i', strtotime($p['updated_at']))) ?>
      </td>
      <td style="vertical-align: middle;">
        <div style="display:flex; gap: 8px; justify-content: flex-end; flex-wrap: nowrap; align-items: center;">
          <?php if ($p['status'] === 'published'): ?>
            <a class="btn ghost" href="/blog/post.php?slug=<?= e($p['slug']) ?>" target="_blank">Ver</a>
          <?php endif; ?>
          <a class="btn ghost" href="/admin/edit.php?id=<?= (int)$p['id'] ?>">Editar</a>
          <form method="post" action="/admin/delete.php" style="display:inline;"
                onsubmit="return confirm('¿Eliminar esta entrada? Esta acción no se puede deshacer.');">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
            <button class="btn danger" type="submit">Eliminar</button>
          </form>
        </div>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>
<?php layout_footer();
