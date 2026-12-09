<?php
declare(strict_types=1);
// Newsletter oculto hasta nuevo aviso
http_response_code(404);
exit;
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/newsletter.php';
require_once __DIR__ . '/../includes/mailer.php';
require_once __DIR__ . '/../includes/newsletter_template.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /newsletter.php');
    exit;
}

$ip  = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
$ua  = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255);

// Honeypot
if (!empty($_POST['website'])) {
    header('Location: /newsletter.php?ok=1'); // silencioso
    exit;
}

// Rate limit
if (!sub_signup_throttle_check($ip)) {
    header('Location: /newsletter.php?err=throttle');
    exit;
}
sub_signup_throttle_bump($ip);

$email = trim($_POST['email'] ?? '');
$langs = implode(',', array_filter((array)($_POST['langs'] ?? []), fn($l) => in_array($l, ['es','de','zh'], true)));

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: /newsletter.php?err=invalid');
    exit;
}
if ($langs === '') {
    header('Location: /newsletter.php?err=langs');
    exit;
}

$result = sub_create_pending($email, $langs, 'page', $ip, $ua);

if (!$result['ok']) {
    header('Location: /newsletter.php?err=' . urlencode($result['error'] ?? 'error'));
    exit;
}

// Si es nuevo o estaba pendiente, enviamos el email de confirmación
if (!empty($result['is_new'])) {
    $cfg   = cfg();
    $base  = $cfg['site_url'];
    $token = $result['token'];

    $confirm_url = "$base/newsletter/confirm.php?t=" . urlencode($token);

    $subject = 'Confirma tu suscripción — ' . $cfg['site_name'];
    $html    = <<<HTML
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"></head>
<body style="margin:0;padding:32px;background:#f4f4f4;font-family:'Space Mono',Courier,monospace;">
  <table role="presentation" width="560" cellpadding="0" cellspacing="0" border="0"
         style="background:#0d1117;border:1px solid #1e2736;border-radius:8px;overflow:hidden;max-width:560px;margin:0 auto;">
    <tr><td bgcolor="#4af0a0" style="padding:18px 36px;background-color:#4af0a0;">
      <span style="font-size:1rem;font-weight:700;color:#080a0f;">{$cfg['site_name']}</span>
    </td></tr>
    <tr><td style="padding:36px;color:#e8edf5;">
      <h2 style="margin:0 0 16px;color:#e8edf5;font-size:1.1rem;">Confirma tu suscripción</h2>
      <p style="margin:0 0 24px;color:#8a9ab8;font-size:0.9rem;line-height:1.7;">
        Haz clic en el botón para confirmar que quieres recibir nuevas entradas del blog.
        El enlace expira en 48 horas.
      </p>
      <table role="presentation" cellpadding="0" cellspacing="0" border="0">
        <tr><td bgcolor="#4af0a0" style="border-radius:5px;">
          <a href="$confirm_url" style="display:inline-block;padding:12px 24px;font-family:'Space Mono',Courier,monospace;font-size:0.85rem;font-weight:700;color:#080a0f;text-decoration:none;">
            Confirmar suscripción →
          </a>
        </td></tr>
      </table>
      <p style="margin:24px 0 0;font-size:0.78rem;color:#5a6a82;">
        Si no solicitaste esto, ignora este correo. Nadie más recibirá tu dirección.
      </p>
    </td></tr>
    <tr><td style="padding:16px 36px;background-color:#080a0f;border-top:1px solid #1e2736;">
      <p style="margin:0;font-size:0.7rem;color:#5a6a82;">
        Enlace de confirmación:<br>
        <a href="$confirm_url" style="color:#5a6a82;word-break:break-all;">$confirm_url</a>
      </p>
    </td></tr>
  </table>
</body>
</html>
HTML;

    $text = implode("\n", [
        "Confirma tu suscripción al blog de {$cfg['site_name']}",
        str_repeat('-', 50),
        '',
        'Visita este enlace para confirmar (expira en 48 h):',
        $confirm_url,
        '',
        'Si no solicitaste esto, ignora este correo.',
    ]);

    mailer_send([
        'to_email'   => $email,
        'to_name'    => '',
        'subject'    => $subject,
        'html'       => $html,
        'text'       => $text,
        'list_unsub' => "<$base/newsletter/unsubscribe.php>",
    ]);
}

header('Location: /newsletter.php?ok=1');
exit;
