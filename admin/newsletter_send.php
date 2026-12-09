<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../includes/newsletter.php';
require_once __DIR__ . '/../includes/newsletter_template.php';
require_auth();

$post_id = (int)($_GET['id'] ?? 0);
if ($post_id === 0) { header('Location: /admin/'); exit; }

$pdo = db();

// Verificar que el post existe y está publicado
$post = $pdo->prepare("SELECT * FROM posts WHERE id=? AND status='published'")->execute([$post_id]);
$post = $pdo->prepare("SELECT * FROM posts WHERE id=? AND status='published'");
$post->execute([$post_id]);
$post = $post->fetch();
if (!$post) { header('Location: /admin/'); exit; }

// Verificar campaña existente
$existing = $pdo->prepare(
    "SELECT id, status, created_at, total_sent, total_queued
     FROM newsletter_campaigns WHERE post_id=? AND status IN ('enqueued','sending','done')"
);
$existing->execute([$post_id]);
$campaign_done = $existing->fetch();

// Enqueue al hacer POST
$enqueue_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$campaign_done) {
    csrf_require();
    if ($_POST['confirm_word'] !== 'ENVIAR') {
        $enqueue_error = 'Escribe exactamente "ENVIAR" para confirmar.';
    } else {
        try {
            $campaign_id = nl_enqueue_campaign($post_id, (int)$_SESSION['user_id']);
            header("Location: /admin/newsletter_campaign.php?id=$campaign_id");
            exit;
        } catch (\Throwable $e) {
            $enqueue_error = $e->getMessage();
        }
    }
}

// Envío de test al admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_test'])) {
    csrf_require();
    require_once __DIR__ . '/../includes/mailer.php';
    $cfg   = cfg();
    $base  = $cfg['site_url'];
    $unsub = "$base/newsletter/unsubscribe.php?t=test";
    $prefs = "$base/newsletter/preferences.php?t=test";

    foreach (['es', 'de', 'zh'] as $lang) {
        $tpl = nl_render_email($post, $lang, ['unsubscribe_url' => $unsub, 'prefs_url' => $prefs]);
        $tpl_stmt = $pdo->prepare("SELECT id FROM post_translations WHERE post_id=? AND lang=?");
        $tpl_stmt->execute([$post_id, $lang]);
        if ($lang !== 'es' && !$tpl_stmt->fetch()) continue;

        mailer_send([
            'to_email'   => $cfg['mail']['reply_to'],
            'to_name'    => 'Admin test',
            'subject'    => "[TEST] {$tpl['subject']}",
            'html'       => $tpl['html'],
            'text'       => $tpl['text'],
            'list_unsub' => "<$unsub>",
        ]);
    }
    $test_sent = true;
}

// Contar elegibles por idioma
$eligible = ['es' => 0, 'de' => 0, 'zh' => 0];
$subs_stmt = $pdo->query("SELECT langs FROM newsletter_subscribers WHERE status='active'");
foreach ($subs_stmt->fetchAll() as $s) {
    foreach (explode(',', $s['langs']) as $l) {
        $l = trim($l);
        if (isset($eligible[$l])) $eligible[$l]++;
    }
}
$total_eligible = array_sum($eligible);

layout_header('Admin — Enviar newsletter');
?>
<header style="margin-bottom:32px;">
  <div style="color:var(--muted);font-size:0.85rem;text-transform:uppercase;letter-spacing:0.1em;">// admin / newsletter / enviar</div>
  <h1>Enviar newsletter</h1>
  <p style="color:var(--muted);margin-top:4px;">
    Entrada: <strong><?= e($post['title']) ?></strong>
  </p>
</header>

<?php if ($campaign_done): ?>
  <div class="flash" style="background:var(--surface);border-left:3px solid var(--accent);padding:16px 20px;margin-bottom:24px;">
    <strong>Ya enviada.</strong>
    Estado: <span class="badge pub"><?= e($campaign_done['status']) ?></span>
    &nbsp;·&nbsp; <?= (int)$campaign_done['total_sent'] ?> / <?= (int)$campaign_done['total_queued'] ?> enviados
    el <?= e(date('M d, Y', strtotime($campaign_done['created_at']))) ?>.
    <a href="/admin/newsletter_campaign.php?id=<?= (int)$campaign_done['id'] ?>" style="margin-left:8px;">Ver detalles →</a>
  </div>

<?php else: ?>

  <?php if (!empty($test_sent)): ?>
    <div class="flash success" style="margin-bottom:16px;">✔ Emails de prueba enviados a tu dirección.</div>
  <?php endif; ?>

  <!-- Destinatarios por idioma -->
  <div style="margin-bottom:28px;">
    <h2 style="font-size:0.9rem;color:var(--muted);text-transform:uppercase;letter-spacing:0.08em;margin-bottom:12px;">Destinatarios</h2>
    <div style="display:flex;gap:12px;flex-wrap:wrap;">
      <?php foreach (['es'=>'Español','de'=>'Deutsch','zh'=>'中文'] as $code=>$label): ?>
        <div style="background:var(--surface);border:1px solid var(--border);border-radius:6px;padding:12px 18px;">
          <span style="font-size:1.1rem;font-weight:700;color:var(--accent2);"><?= $eligible[$code] ?></span>
          <span style="color:var(--muted);font-size:0.82rem;margin-left:6px;"><?= $label ?></span>
        </div>
      <?php endforeach; ?>
      <div style="background:var(--surface);border:1px solid var(--border);border-radius:6px;padding:12px 18px;">
        <span style="font-size:1.1rem;font-weight:700;color:var(--text);"><?= $total_eligible ?></span>
        <span style="color:var(--muted);font-size:0.82rem;margin-left:6px;">total</span>
      </div>
    </div>
  </div>

  <!-- Preview por idioma (tabs) -->
  <div style="margin-bottom:28px;">
    <h2 style="font-size:0.9rem;color:var(--muted);text-transform:uppercase;letter-spacing:0.08em;margin-bottom:12px;">Preview del email</h2>
    <div style="display:flex;gap:4px;margin-bottom:0;">
      <?php foreach (['es'=>'Español','de'=>'Deutsch','zh'=>'中文'] as $code=>$label): ?>
        <button onclick="showPreview('<?= $code ?>')" id="prev-tab-<?= $code ?>"
                style="padding:6px 16px;border:1px solid var(--border);border-bottom:none;border-radius:5px 5px 0 0;
                       font-size:0.8rem;cursor:pointer;background:var(--bg);color:var(--muted);">
          <?= $label ?>
        </button>
      <?php endforeach; ?>
    </div>
    <?php foreach (['es','de','zh'] as $lang): ?>
      <?php
        $cfg   = cfg();
        $base  = $cfg['site_url'];
        $tpl   = nl_render_email($post, $lang, [
            'unsubscribe_url' => "$base/newsletter/unsubscribe.php?t=PREVIEW_TOKEN",
            'prefs_url'       => "$base/newsletter/preferences.php?t=PREVIEW_TOKEN",
        ]);
      ?>
      <div id="prev-<?= $lang ?>" style="display:none;border:1px solid var(--border);border-radius:0 6px 6px 6px;overflow:hidden;">
        <iframe srcdoc="<?= htmlspecialchars($tpl['html'], ENT_QUOTES, 'UTF-8') ?>"
                style="width:100%;height:480px;border:none;background:#fff;"></iframe>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Enviar test -->
  <form method="POST" style="display:inline;margin-bottom:28px;">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="send_test" value="1">
    <button type="submit" class="btn ghost">Enviar test a mi email</button>
  </form>

  <hr style="border-color:var(--border);margin:28px 0;">

  <?php if ($enqueue_error): ?>
    <div class="flash error" style="margin-bottom:16px;"><?= e($enqueue_error) ?></div>
  <?php endif; ?>

  <!-- Formulario de confirmación -->
  <form method="POST">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <div class="field" style="max-width:300px;">
      <label for="confirm_word">
        Escribe <strong>ENVIAR</strong> para enviar a <?= $total_eligible ?> subscriptores
      </label>
      <input type="text" id="confirm_word" name="confirm_word" autocomplete="off"
             placeholder="ENVIAR" required style="margin-top:8px;">
    </div>
    <button type="submit" class="btn" style="margin-top:16px;background:var(--accent3);border-color:var(--accent3);color:var(--bg);">
      Enqueue y enviar
    </button>
  </form>

<?php endif; ?>

<script>
function showPreview(lang) {
  ['es','de','zh'].forEach(function(l) {
    document.getElementById('prev-'+l).style.display = l === lang ? 'block' : 'none';
    var tab = document.getElementById('prev-tab-'+l);
    tab.style.color    = l === lang ? 'var(--accent)' : 'var(--muted)';
    tab.style.background = l === lang ? '#111620' : 'var(--bg)';
  });
}
showPreview('es');
</script>

<?php layout_footer(); ?>
