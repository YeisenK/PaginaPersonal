<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../includes/newsletter.php';
require_auth();

$pdo = db();

// Desuscribir manual
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['unsub_id'])) {
    csrf_require();
    $id = (int)$_POST['unsub_id'];
    $pdo->prepare(
        "UPDATE newsletter_subscribers
         SET status='unsubscribed', unsubscribed_at=NOW(), unsubscribe_token=?
         WHERE id=?"
    )->execute([nl_token(), $id]);
    header('Location: /admin/newsletter_subscribers.php?ok=1');
    exit;
}

// Export CSV
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="subscribers-' . date('Y-m-d') . '.csv"');
    echo "\xEF\xBB\xBF"; // BOM para Excel
    $out = fopen('php://output', 'w');
    fputcsv($out, ['id','email','status','langs','confirmed_at','created_at']);
    $all = $pdo->query("SELECT id,email,status,langs,confirmed_at,created_at FROM newsletter_subscribers ORDER BY created_at DESC");
    foreach ($all->fetchAll() as $r) {
        fputcsv($out, [$r['id'],$r['email'],$r['status'],$r['langs'],$r['confirmed_at'],$r['created_at']]);
    }
    fclose($out);
    exit;
}

// Paginación + filtro
$status_filter = $_GET['status'] ?? 'all';
$page  = max(1, (int)($_GET['page'] ?? 1));
$limit = 50;
$offset = ($page - 1) * $limit;

$where = $status_filter !== 'all' ? "WHERE status = '" . $pdo->quote($status_filter) . "'" : '';
$total = (int)$pdo->query("SELECT COUNT(*) FROM newsletter_subscribers $where")->fetchColumn();
$subs  = $pdo->query(
    "SELECT id,email,status,langs,confirmed_at,created_at
     FROM newsletter_subscribers $where
     ORDER BY created_at DESC LIMIT $limit OFFSET $offset"
)->fetchAll();
$pages = max(1, (int)ceil($total / $limit));

layout_header('Admin — Subscriptores');
?>
<header style="display:flex;justify-content:space-between;align-items:end;flex-wrap:wrap;gap:16px;margin-bottom:24px;">
  <div>
    <div style="color:var(--muted);font-size:0.85rem;text-transform:uppercase;letter-spacing:0.1em;">// admin / newsletter / subscriptores</div>
    <h1>Subscriptores <span style="color:var(--muted);font-size:0.7em;">(<?= $total ?>)</span></h1>
  </div>
  <div style="display:flex;gap:10px;flex-wrap:wrap;">
    <a class="btn ghost" href="?export=csv">Exportar CSV</a>
    <a class="btn ghost" href="/admin/newsletter.php">← Newsletter</a>
  </div>
</header>

<?php if (isset($_GET['ok'])): ?>
  <div class="flash success" style="margin-bottom:16px;">✔ Subscriptor dado de baja.</div>
<?php endif; ?>

<!-- Filtro -->
<div style="display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap;">
  <?php foreach (['all'=>'Todos','active'=>'Activos','pending'=>'Pendientes','unsubscribed'=>'Baja','bounced'=>'Rebotados'] as $k=>$l): ?>
    <a href="?status=<?= $k ?>"
       style="padding:6px 14px;border:1px solid var(--border);border-radius:5px;font-size:0.8rem;text-decoration:none;
              color:<?= $status_filter === $k ? 'var(--bg)' : 'var(--muted)' ?>;
              background:<?= $status_filter === $k ? 'var(--accent)' : 'var(--surface)' ?>;">
      <?= $l ?>
    </a>
  <?php endforeach; ?>
</div>

<?php if (!$subs): ?>
  <p style="color:var(--muted);">No hay subscriptores con este filtro.</p>
<?php else: ?>
<table class="table">
  <thead>
    <tr><th>Email</th><th>Estado</th><th>Idiomas</th><th>Confirmado</th><th></th></tr>
  </thead>
  <tbody>
    <?php foreach ($subs as $s): ?>
    <tr>
      <td style="font-size:0.88rem;"><?= e($s['email']) ?></td>
      <td><span class="badge <?= $s['status'] === 'active' ? 'pub' : '' ?>"><?= e($s['status']) ?></span></td>
      <td style="color:var(--muted);font-size:0.82rem;"><?= e($s['langs']) ?></td>
      <td style="color:var(--muted);font-size:0.82rem;"><?= $s['confirmed_at'] ? e(date('M d, Y', strtotime($s['confirmed_at']))) : '—' ?></td>
      <td>
        <?php if ($s['status'] === 'active'): ?>
        <form method="POST" onsubmit="return confirm('¿Dar de baja a <?= e($s['email']) ?>?');" style="display:inline;">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="unsub_id" value="<?= (int)$s['id'] ?>">
          <button class="btn danger" type="submit" style="padding:4px 12px;font-size:0.78rem;">Dar de baja</button>
        </form>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<!-- Paginación -->
<?php if ($pages > 1): ?>
<div style="display:flex;gap:8px;margin-top:20px;flex-wrap:wrap;">
  <?php for ($i = 1; $i <= $pages; $i++): ?>
    <a href="?status=<?= $status_filter ?>&page=<?= $i ?>"
       style="padding:6px 12px;border:1px solid var(--border);border-radius:5px;font-size:0.8rem;text-decoration:none;
              color:<?= $i === $page ? 'var(--bg)' : 'var(--text)' ?>;
              background:<?= $i === $page ? 'var(--accent)' : 'var(--surface)' ?>;">
      <?= $i ?>
    </a>
  <?php endfor; ?>
</div>
<?php endif; ?>

<?php endif; ?>

<?php layout_footer(); ?>
