<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
require_auth();

$id  = (int)($_GET['id'] ?? 0);
$pdo = db();

$campaign = $pdo->prepare(
    "SELECT c.*, p.title AS post_title, p.slug AS post_slug
     FROM newsletter_campaigns c
     LEFT JOIN posts p ON p.id = c.post_id
     WHERE c.id = ?"
);
$campaign->execute([$id]);
$c = $campaign->fetch();
if (!$c) { header('Location: /admin/newsletter.php'); exit; }

// Últimos 20 items de la queue para debug
$queue_sample = $pdo->prepare(
    "SELECT q.status, q.lang, q.attempts, q.last_error, q.sent_at, s.email
     FROM newsletter_queue q
     JOIN newsletter_subscribers s ON s.id = q.subscriber_id
     WHERE q.campaign_id = ?
     ORDER BY q.id DESC LIMIT 20"
);
$queue_sample->execute([$id]);
$queue_items = $queue_sample->fetchAll();

layout_header('Admin — Campaña #' . $id);

$pct = $c['total_queued'] > 0
    ? round(($c['total_sent'] + $c['total_failed']) / $c['total_queued'] * 100)
    : 0;
?>
<header style="margin-bottom:32px;">
  <div style="color:var(--muted);font-size:0.85rem;text-transform:uppercase;letter-spacing:0.1em;">
    // admin / newsletter / campaña #<?= $id ?>
  </div>
  <h1><?= e($c['post_title'] ?? 'Campaña #' . $id) ?></h1>
  <p style="color:var(--muted);margin-top:4px;">
    Estado: <span class="badge <?= $c['status'] === 'done' ? 'pub' : '' ?>"><?= e($c['status']) ?></span>
  </p>
</header>

<!-- Progreso -->
<div style="background:var(--surface);border:1px solid var(--border);border-radius:8px;padding:24px;margin-bottom:28px;">
  <div style="display:flex;gap:32px;flex-wrap:wrap;margin-bottom:16px;">
    <div>
      <div style="font-size:1.8rem;font-weight:700;color:var(--accent);"><?= (int)$c['total_sent'] ?></div>
      <div style="color:var(--muted);font-size:0.78rem;">Enviados</div>
    </div>
    <div>
      <div style="font-size:1.8rem;font-weight:700;color:var(--text);"><?= (int)$c['total_queued'] ?></div>
      <div style="color:var(--muted);font-size:0.78rem;">En cola</div>
    </div>
    <div>
      <div style="font-size:1.8rem;font-weight:700;color:var(--accent3);"><?= (int)$c['total_failed'] ?></div>
      <div style="color:var(--muted);font-size:0.78rem;">Fallidos</div>
    </div>
    <div>
      <div style="font-size:1.8rem;font-weight:700;color:var(--accent2);"><?= $pct ?>%</div>
      <div style="color:var(--muted);font-size:0.78rem;">Completado</div>
    </div>
  </div>
  <!-- Barra de progreso -->
  <div style="background:var(--border);border-radius:4px;height:6px;overflow:hidden;">
    <div style="background:var(--accent);height:100%;width:<?= $pct ?>%;transition:width 1s;"></div>
  </div>
  <?php if ($c['status'] === 'done' && $c['finished_at']): ?>
    <p style="color:var(--muted);font-size:0.78rem;margin-top:10px;">
      Finalizado: <?= e(date('M d, Y H:i', strtotime($c['finished_at']))) ?>
    </p>
  <?php elseif ($c['status'] !== 'done'): ?>
    <p style="color:var(--muted);font-size:0.78rem;margin-top:10px;">
      El cron actualiza cada 5 min. <a href="?" onclick="location.reload();return false;">Refrescar</a>
    </p>
  <?php endif; ?>
</div>

<!-- Muestra de la queue -->
<?php if ($queue_items): ?>
<h2 style="font-size:0.9rem;color:var(--muted);text-transform:uppercase;letter-spacing:0.08em;margin-bottom:12px;">Últimas 20 entradas de la cola</h2>
<table class="table">
  <thead><tr><th>Email</th><th>Lang</th><th>Estado</th><th>Intentos</th><th>Enviado</th><th>Error</th></tr></thead>
  <tbody>
    <?php foreach ($queue_items as $q): ?>
    <tr>
      <td style="font-size:0.82rem;"><?= e($q['email']) ?></td>
      <td><?= e($q['lang']) ?></td>
      <td><span class="badge <?= $q['status'] === 'sent' ? 'pub' : ($q['status'] === 'failed' ? 'err' : '') ?>"><?= e($q['status']) ?></span></td>
      <td style="color:var(--muted);"><?= (int)$q['attempts'] ?></td>
      <td style="color:var(--muted);font-size:0.8rem;"><?= $q['sent_at'] ? e(date('H:i:s', strtotime($q['sent_at']))) : '—' ?></td>
      <td style="font-size:0.78rem;color:var(--accent3);"><?= $q['last_error'] ? e(substr($q['last_error'], 0, 60)) : '' ?></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>

<div style="margin-top:24px;">
  <a class="btn ghost" href="/admin/newsletter.php">← Newsletter</a>
</div>

<?php if ($c['status'] !== 'done'): ?>
<script>
  // Auto-refresh cada 10 segundos mientras la campaña está en curso
  setTimeout(function() { location.reload(); }, 10000);
</script>
<?php endif; ?>

<?php layout_footer(); ?>
