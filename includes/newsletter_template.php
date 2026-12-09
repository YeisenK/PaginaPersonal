<?php
declare(strict_types=1);

/**
 * Genera [subject, html, text] para un email de newsletter.
 * Sin tracking de ningún tipo: URLs directas, sin UTM, sin pixel.
 *
 * @param array  $post   Fila de la tabla posts
 * @param string $lang   'es' | 'de' | 'zh'
 * @param array  $urls   ['unsubscribe_url'=>..., 'prefs_url'=>...]
 */
function nl_render_email(array $post, string $lang, array $urls): array {
    require_once __DIR__ . '/db.php';
    require_once __DIR__ . '/markdown.php';

    $cfg  = cfg();
    $base = $cfg['site_url'];
    $name = $cfg['site_name'];

    // Obtener contenido en el idioma pedido
    $title   = $post['title'];
    $excerpt = $post['excerpt'];
    $body_md = $post['body_md'];

    if ($lang !== 'es') {
        $t = db()->prepare(
            'SELECT title, excerpt, body_md FROM post_translations WHERE post_id=? AND lang=?'
        );
        $t->execute([$post['id'], $lang]);
        $tr = $t->fetch();
        if ($tr) {
            if ($tr['title']   !== '') $title   = $tr['title'];
            if ($tr['excerpt'] !== '') $excerpt  = $tr['excerpt'];
            if ($tr['body_md'] !== '') $body_md  = $tr['body_md'];
        }
    }

    if ($excerpt === '') {
        $excerpt = md_excerpt($body_md, 180);
    }

    $post_url = $base . '/blog/post.php?slug=' . urlencode($post['slug'])
              . ($lang !== 'es' ? '&lang=' . urlencode($lang) : '');

    $read_more   = nl_i18n($lang, 'read_more');
    $footer_sent = nl_i18n($lang, 'footer_sent');
    $footer_pref = nl_i18n($lang, 'footer_prefs');
    $footer_unsub = nl_i18n($lang, 'footer_unsub');

    $subject = $title;
    $html    = nl_html($name, $title, $excerpt, $post_url, $read_more, $footer_sent, $footer_pref, $footer_unsub, $urls, $base);
    $text    = nl_plain_text($title, $excerpt, $post_url, $read_more, $footer_sent, $footer_unsub, $footer_pref, $urls);

    return compact('subject', 'html', 'text');
}

function nl_i18n(string $lang, string $key): string {
    static $strings = [
        'es' => [
            'read_more'    => 'Leer entrada →',
            'footer_sent'  => 'Recibes esto porque te suscribiste al blog de',
            'footer_prefs' => 'Cambiar preferencias de idioma',
            'footer_unsub' => 'Cancelar suscripción',
        ],
        'de' => [
            'read_more'    => 'Beitrag lesen →',
            'footer_sent'  => 'Du erhältst diese E-Mail, weil du den Blog von abonniert hast',
            'footer_prefs' => 'Spracheinstellungen ändern',
            'footer_unsub' => 'Abmelden',
        ],
        'zh' => [
            'read_more'    => '阅读文章 →',
            'footer_sent'  => '您收到此邮件是因为您订阅了',
            'footer_prefs' => '更改语言偏好',
            'footer_unsub' => '取消订阅',
        ],
    ];
    return $strings[$lang][$key] ?? $strings['es'][$key];
}

function nl_html(
    string $site_name,
    string $title,
    string $excerpt,
    string $post_url,
    string $read_more,
    string $footer_sent,
    string $footer_pref,
    string $footer_unsub,
    array  $urls,
    string $base
): string {
    $t = fn(string $s) => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');

    return <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="color-scheme" content="light dark">
<meta name="supported-color-schemes" content="light dark">
<title>{$t($title)}</title>
<style>
  @media (prefers-color-scheme: dark) {
    body { background-color: #080a0f !important; color: #e8edf5 !important; }
    .email-wrapper { background-color: #0d1117 !important; border-color: #1e2736 !important; }
    .footer-cell { background-color: #080a0f !important; }
    a { color: #4af0a0 !important; }
  }
  *:focus-visible { outline: 2px solid #4af0a0; }
</style>
</head>
<body style="margin:0;padding:0;background-color:#f4f4f4;font-family:'Space Mono',Courier,monospace;">

<!-- Preheader oculto -->
<div style="display:none;max-height:0;overflow:hidden;color:transparent;">
  {$t($excerpt)}
</div>

<!-- Wrapper exterior -->
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
       style="background-color:#f4f4f4;padding:32px 0;">
  <tr>
    <td align="center">

      <!-- Email container 600px -->
      <table role="presentation" class="email-wrapper" width="600" cellpadding="0" cellspacing="0" border="0"
             style="background-color:#0d1117;border:1px solid #1e2736;border-radius:8px;overflow:hidden;max-width:600px;">

        <!-- Header — banda de color acento -->
        <tr>
          <td bgcolor="#4af0a0" style="padding:20px 40px;background-color:#4af0a0;">
            <a href="{$t($base)}" style="font-family:'Space Mono',Courier,monospace;font-size:1.1rem;font-weight:700;color:#080a0f;text-decoration:none;">
              {$t($site_name)}
            </a>
          </td>
        </tr>

        <!-- Body -->
        <tr>
          <td style="padding:40px;color:#e8edf5;">

            <!-- Título -->
            <h1 style="margin:0 0 16px;font-family:Verdana,sans-serif;font-size:1.4rem;line-height:1.3;color:#e8edf5;font-weight:700;">
              {$t($title)}
            </h1>

            <!-- Excerpt -->
            <p style="margin:0 0 28px;font-size:0.9rem;line-height:1.7;color:#8a9ab8;">
              {$t($excerpt)}
            </p>

            <!-- Botón CTA — tabla para Outlook -->
            <table role="presentation" cellpadding="0" cellspacing="0" border="0">
              <tr>
                <td bgcolor="#4af0a0" style="border-radius:5px;mso-padding-alt:12px 24px;">
                  <a href="{$t($post_url)}"
                     style="display:inline-block;padding:12px 24px;font-family:'Space Mono',Courier,monospace;font-size:0.85rem;font-weight:700;color:#080a0f;text-decoration:none;letter-spacing:0.05em;">
                    {$t($read_more)}
                  </a>
                </td>
              </tr>
            </table>

          </td>
        </tr>

        <!-- Footer -->
        <tr>
          <td class="footer-cell" style="padding:20px 40px;background-color:#080a0f;border-top:1px solid #1e2736;">
            <p style="margin:0 0 8px;font-size:0.72rem;color:#5a6a82;line-height:1.6;">
              {$t($footer_sent)} {$t($site_name)}.
            </p>
            <p style="margin:0;font-size:0.72rem;color:#5a6a82;">
              <a href="{$t($urls['prefs_url'])}" style="color:#5a6a82;text-decoration:underline;">{$t($footer_pref)}</a>
              &nbsp;·&nbsp;
              <a href="{$t($urls['unsubscribe_url'])}" style="color:#5a6a82;text-decoration:underline;">{$t($footer_unsub)}</a>
            </p>
          </td>
        </tr>

      </table>
    </td>
  </tr>
</table>

</body>
</html>
HTML;
}

function nl_plain_text(
    string $title,
    string $excerpt,
    string $post_url,
    string $read_more,
    string $footer_sent,
    string $footer_unsub,
    string $footer_pref,
    array  $urls
): string {
    $sep  = str_repeat('-', 60);
    $name = cfg()['site_name'];

    return implode("\n", [
        $title,
        $sep,
        '',
        $excerpt,
        '',
        "$read_more",
        $post_url,
        '',
        $sep,
        "$footer_sent $name.",
        "{$footer_pref}: {$urls['prefs_url']}",
        "{$footer_unsub}: {$urls['unsubscribe_url']}",
    ]);
}
