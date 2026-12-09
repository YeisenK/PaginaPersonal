<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
require_auth();

$pdo = db();

// Conteos de subscriptores
$counts_stmt = $pdo->query(
    'SELECT status, COUNT(*) AS n FROM newsletter_subscribers GROUP BY status'
);
$counts = [];
foreach ($counts_stmt->fetchAll() as $r) $counts[$r['status']] = (int)$r['n'];
$total_active = $counts['active'] ?? 0;

// Distribución por idioma (sólo activos)
$lang_active = ['es' => 0, 'de' => 0, 'zh' => 0];
$subs_for_lang = $pdo->query("SELECT langs FROM newsletter_subscribers WHERE status='active'");
foreach ($subs_for_lang->fetchAll() as $r) {
    foreach (explode(',', $r['langs']) as $l) {
        $l = trim($l);
        if (isset($lang_active[$l])) $lang_active[$l]++;
    }
}

// Últimas 10 campañas
$campaigns = $pdo->query(
    "SELECT c.*, p.title AS post_title, p.slug AS post_slug
     FROM newsletter_campaigns c
     LEFT JOIN posts p ON p.id = c.post_id
     ORDER BY c.created_at DESC LIMIT 10"
)->fetchAll();

layout_header('Admin — Newsletter');
?>
<header style="display:flex;justify-content:space-between;align-items:end;flex-wrap:wrap;gap:16px;margin-bottom:32px;">
  <div>
    <div style="color:var(--muted);font-size:0.85rem;text-transform:uppercase;letter-spacing:0.1em;">// admin / newsletter</div>
    <h1>Newsletter</h1>
  </div>
  <div style="display:flex;gap:10px;">
    <a class="btn ghost" href="/admin/newsletter_subscribers.php">Subscriptores</a>
    <a class="btn ghost" href="/admin/">← Panel</a>
  </div>
</header>

<!-- Stats -->
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:16px;margin-bottom:40px;">
  <?php foreach ([
      'active'       => 'Activos',
      'pending'      => 'Pendientes',
      'unsubscribed' => 'Dados de baja',
      'bounced'      => 'Rebotados',
  ] as $key => $label): ?>
    <div style="background:var(--surface);border:1px solid var(--border);border-radius:8px;padding:20px;text-align:center;">
      <div style="font-size:1.8rem;font-weight:700;color:<?= $key === 'active' ? 'var(--accent)' : 'var(--text)' ?>;">
        <?= number_format($counts[$key] ?? 0) ?>
      </div>
      <div style="color:var(--muted);font-size:0.78rem;margin-top:4px;"><?= $label ?></div>
    </div>
  <?php endforeach; ?>
</div>

<!-- Distribución idiomas -->
<h2 style="font-size:1rem;margin-bottom:12px;color:var(--muted);text-transform:uppercase;letter-spacing:0.08em;">Activos por idioma</h2>
<div style="display:flex;gap:16px;margin-bottom:40px;flex-wrap:wrap;">
  <?php foreach (['es' => 'Español', 'de' => 'Deutsch', 'zh' => '中文'] as $code => $label): ?>
    <div style="background:var(--surface);border:1px solid var(--border);border-radius:8px;padding:14px 20px;display:flex;align-items:center;gap:12px;">
      <span style="font-size:1.2rem;font-weight:700;color:var(--accent2);"><?= $lang_active[$code] ?></span>
      <span style="color:var(--muted);font-size:0.85rem;"><?= $label ?></span>
    </div>
  <?php endforeach; ?>
</div>

<!-- Campañas recientes -->
<h2 style="font-size:1rem;margin-bottom:12px;color:var(--muted);text-transform:uppercase;letter-spacing:0.08em;">Últimas campañas</h2>
<?php if (!$campaigns): ?>
  <p style="color:var(--muted);">Ninguna campaña todavía.</p>
<?php else: ?>
<table class="table">
  <thead>
    <tr>
      <th>Entrada</th>
      <th>Estado</th>
      <th>Enviados</th>
      <th>Fallidos</th>
      <th>Fecha</th>
      <th></th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($campaigns as $c): ?>
    <tr>
      <td>
        <strong><?= e($c['post_title'] ?? '—') ?></strong>
      </td>
      <td>
        <span class="badge <?= $c['status'] === 'done' ? 'pub' : '' ?>"><?= e($c['status']) ?></span>
      </td>
      <td style="color:var(--accent);"><?= (int)$c['total_sent'] ?> / <?= (int)$c['total_queued'] ?></td>
      <td style="color:<?= $c['total_failed'] > 0 ? 'var(--accent3)' : 'var(--muted)' ?>;"><?= (int)$c['total_failed'] ?></td>
      <td style="color:var(--muted);font-size:0.82rem;"><?= e(date('M d, Y', strtotime($c['created_at']))) ?></td>
      <td>
        <a class="btn ghost" href="/admin/newsletter_campaign.php?id=<?= (int)$c['id'] ?>">Ver</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>

<?php layout_footer(); ?>
