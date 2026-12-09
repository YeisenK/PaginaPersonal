<?php
declare(strict_types=1);

// ── Token helpers ────────────────────────────────────────────────────────────

function nl_token(): string {
    return bin2hex(random_bytes(32));
}

// ── Email normalization ───────────────────────────────────────────────────────

function sub_normalize_email(string $email): string {
    return strtolower(trim($email));
}

// ── Rate-limit de registro (mismo patrón que login_throttle en auth.php) ─────

function sub_signup_throttle_check(string $ip): bool {
    $max    = 5;
    $window = 15 * 60;
    $pdo    = db();
    $row    = $pdo->prepare('SELECT attempts, last_at FROM newsletter_signup_attempts WHERE ip = ?');
    $row->execute([$ip]);
    $r = $row->fetch();
    if (!$r) return true;
    if (time() - strtotime($r['last_at']) > $window) return true;
    return (int)$r['attempts'] < $max;
}

function sub_signup_throttle_bump(string $ip): void {
    db()->prepare(
        'INSERT INTO newsletter_signup_attempts (ip, attempts, last_at)
         VALUES (?, 1, NOW())
         ON DUPLICATE KEY UPDATE
           attempts = IF(TIMESTAMPDIFF(SECOND, last_at, NOW()) > 900, 1, attempts + 1),
           last_at  = IF(TIMESTAMPDIFF(SECOND, last_at, NOW()) > 900, NOW(), last_at)'
    )->execute([$ip]);
}

// ── Subscriber CRUD ───────────────────────────────────────────────────────────

/**
 * Crea o re-activa un subscriptor pendiente.
 * Devuelve ['ok'=>true,'is_new'=>bool] o ['ok'=>false,'error'=>string].
 */
function sub_create_pending(
    string $email,
    string $langs,
    string $source,
    string $ip,
    string $ua
): array {
    $norm = sub_normalize_email($email);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['ok' => false, 'error' => 'email_invalid'];
    }

    $langs_clean = sub_sanitize_langs($langs);
    if ($langs_clean === '') {
        return ['ok' => false, 'error' => 'langs_invalid'];
    }

    $pdo = db();

    // Comprobar si ya existe como activo (sin revelar estado)
    $check = $pdo->prepare('SELECT status FROM newsletter_subscribers WHERE email_normalized = ?');
    $check->execute([$norm]);
    $existing = $check->fetch();

    if ($existing && $existing['status'] === 'active') {
        return ['ok' => true, 'is_new' => false]; // respuesta idéntica para no enumerar
    }

    $token   = nl_token();
    $expires = date('Y-m-d H:i:s', time() + 48 * 3600);
    $unsub   = nl_token();

    if ($existing) {
        // Re-activar pendiente o unsubscribed
        $pdo->prepare(
            'UPDATE newsletter_subscribers
             SET confirm_token=?, confirm_expires_at=?, langs=?, status=\'pending\',
                 unsubscribed_at=NULL
             WHERE email_normalized=?'
        )->execute([$token, $expires, $langs_clean, $norm]);
    } else {
        $pdo->prepare(
            'INSERT INTO newsletter_subscribers
               (email, email_normalized, status, langs,
                confirm_token, confirm_expires_at, unsubscribe_token,
                source, ip_signup, ua_signup)
             VALUES (?, ?, \'pending\', ?, ?, ?, ?, ?, ?, ?)'
        )->execute([$email, $norm, $langs_clean, $token, $expires, $unsub, $source, $ip, $ua]);
    }

    return ['ok' => true, 'is_new' => true, 'token' => $token, 'email' => $email];
}

/**
 * Confirma una suscripción por token. Devuelve el subscriber o false.
 */
function sub_confirm(string $token): array|false {
    if (strlen($token) !== 64) return false;
    $pdo = db();
    $row = $pdo->prepare(
        'SELECT * FROM newsletter_subscribers
         WHERE confirm_token = ? AND status = \'pending\' AND confirm_expires_at > NOW()'
    );
    $row->execute([$token]);
    $sub = $row->fetch();
    if (!$sub) return false;

    $pdo->prepare(
        'UPDATE newsletter_subscribers
         SET status=\'active\', confirmed_at=NOW(), confirm_token=NULL, confirm_expires_at=NULL
         WHERE id=?'
    )->execute([$sub['id']]);

    return $sub;
}

/**
 * Desuscribe por token. Rota el token al completar para invalidar links históricos.
 */
function sub_unsubscribe(string $token): bool {
    if (strlen($token) !== 64) return false;
    $pdo = db();
    $row = $pdo->prepare('SELECT id FROM newsletter_subscribers WHERE unsubscribe_token = ?');
    $row->execute([$token]);
    $sub = $row->fetch();
    if (!$sub) return false;

    $new_token = nl_token();
    $pdo->prepare(
        'UPDATE newsletter_subscribers
         SET status=\'unsubscribed\', unsubscribed_at=NOW(), unsubscribe_token=?
         WHERE id=?'
    )->execute([$new_token, $sub['id']]);

    return true;
}

/**
 * Actualiza los idiomas de un subscriptor activo por su unsubscribe_token.
 */
function sub_update_prefs(string $token, string $langs): bool {
    if (strlen($token) !== 64) return false;
    $langs_clean = sub_sanitize_langs($langs);
    if ($langs_clean === '') return false;

    $pdo = db();
    $stmt = $pdo->prepare(
        'UPDATE newsletter_subscribers SET langs=?
         WHERE unsubscribe_token=? AND status=\'active\''
    );
    $stmt->execute([$langs_clean, $token]);
    return $stmt->rowCount() > 0;
}

/**
 * Busca un subscriptor por su unsubscribe_token (para la página de preferencias).
 */
function sub_by_token(string $token): array|false {
    if (strlen($token) !== 64) return false;
    $row = db()->prepare('SELECT * FROM newsletter_subscribers WHERE unsubscribe_token = ?');
    $row->execute([$token]);
    return $row->fetch() ?: false;
}

// ── Lang sanitization ─────────────────────────────────────────────────────────

function sub_sanitize_langs(string $input): string {
    $allowed = ['es', 'de', 'zh'];
    $parts   = array_filter(
        array_map('trim', explode(',', $input)),
        fn($l) => in_array($l, $allowed, true)
    );
    return implode(',', array_unique($parts));
}

// ── Campaign / Queue ──────────────────────────────────────────────────────────

/**
 * Crea una campaña y encola todos los subscriptores elegibles.
 * INSERT…SELECT atómico — idempotente por UNIQUE(campaign_id, subscriber_id).
 * Devuelve campaign_id o lanza excepción.
 */
function nl_enqueue_campaign(int $post_id, int $admin_id): int {
    $pdo = db();

    // Verificar que no existe ya una campaña activa para este post
    $exists = $pdo->prepare(
        'SELECT id FROM newsletter_campaigns
         WHERE post_id=? AND status IN (\'enqueued\',\'sending\',\'done\')'
    );
    $exists->execute([$post_id]);
    if ($exists->fetch()) {
        throw new \RuntimeException('Ya existe una campaña para este post.');
    }

    // Obtener título del post
    $post = $pdo->prepare('SELECT title FROM posts WHERE id=?');
    $post->execute([$post_id]);
    $p = $post->fetch();
    if (!$p) throw new \RuntimeException('Post no encontrado.');

    $pdo->beginTransaction();
    try {
        // Crear campaña
        $pdo->prepare(
            'INSERT INTO newsletter_campaigns
               (post_id, created_by, status, subject_snapshot, enqueued_at)
             VALUES (?, ?, \'enqueued\', ?, NOW())'
        )->execute([$post_id, $admin_id, $p['title']]);

        $campaign_id = (int)$pdo->lastInsertId();

        // Encolar subscriptores activos por idioma de forma cruzada:
        // un subscriptor que sigue "es,de" recibe DOS filas (una por idioma del post disponible).
        // Por ahora encola la lang principal del subscriptor que coincida con las disponibles.
        // El template decide qué versión enviar.
        $enqueued = 0;
        $subs = $pdo->prepare(
            'SELECT id, langs FROM newsletter_subscribers WHERE status=\'active\''
        );
        $subs->execute();
        $insert = $pdo->prepare(
            'INSERT IGNORE INTO newsletter_queue (campaign_id, subscriber_id, lang)
             VALUES (?, ?, ?)'
        );

        // Obtener langs disponibles del post
        $post_langs_stmt = $pdo->prepare(
            'SELECT lang FROM post_translations WHERE post_id=?'
        );
        $post_langs_stmt->execute([$post_id]);
        $available = ['es']; // es es siempre el default
        foreach ($post_langs_stmt->fetchAll() as $t) {
            $available[] = $t['lang'];
        }

        foreach ($subs->fetchAll() as $sub) {
            $sub_langs = array_filter(
                explode(',', $sub['langs']),
                fn($l) => in_array($l, $available, true)
            );
            if (empty($sub_langs)) {
                $sub_langs = ['es']; // fallback
            }
            // Sólo la primera lang coincidente para no enviar duplicados
            $lang = reset($sub_langs);
            $insert->execute([$campaign_id, $sub['id'], $lang]);
            $enqueued++;
        }

        // Actualizar conteo
        $pdo->prepare(
            'UPDATE newsletter_campaigns SET total_queued=? WHERE id=?'
        )->execute([$enqueued, $campaign_id]);

        $pdo->commit();
        return $campaign_id;

    } catch (\Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

/**
 * Drain: toma hasta $batch filas pendientes, las envía, las marca.
 * Usa file lock para evitar solapamiento de cron.
 * Devuelve ['sent'=>n,'failed'=>n,'skipped'=>n].
 */
function nl_drain(int $batch = 8): array {
    $lock_file = __DIR__ . '/../tmp/newsletter.lock';
    $tmp_dir   = __DIR__ . '/../tmp';
    if (!is_dir($tmp_dir)) mkdir($tmp_dir, 0750, true);

    $fp = fopen($lock_file, 'w');
    if (!flock($fp, LOCK_EX | LOCK_NB)) {
        fclose($fp);
        return ['sent' => 0, 'failed' => 0, 'skipped' => 0, 'locked' => true];
    }
    register_shutdown_function(static function() use ($fp) {
        flock($fp, LOCK_UN);
        fclose($fp);
    });

    $pdo    = db();
    $run_id = posix_getpid() . '@' . gethostname() . '@' . time();

    // Claim atómico
    $pdo->prepare(
        'UPDATE newsletter_queue
         SET status=\'sending\', locked_by=?, locked_at=NOW(), attempts=attempts+1
         WHERE status=\'pending\' AND scheduled_at <= NOW()
         ORDER BY scheduled_at LIMIT ' . $batch
    )->execute([$run_id]);

    $rows = $pdo->prepare(
        'SELECT q.*, s.email, s.email_normalized, s.langs, s.unsubscribe_token, s.status AS sub_status
         FROM newsletter_queue q
         JOIN newsletter_subscribers s ON s.id = q.subscriber_id
         WHERE q.locked_by = ? AND q.status = \'sending\''
    );
    $rows->execute([$run_id]);
    $items = $rows->fetchAll();

    require_once __DIR__ . '/mailer.php';
    require_once __DIR__ . '/newsletter_template.php';

    $sent = $failed = $skipped = 0;

    foreach ($items as $item) {
        // Re-check subscriber antes de enviar (puede haber unsub entre enqueue y ahora)
        if ($item['sub_status'] !== 'active' || !str_contains($item['langs'], $item['lang'])) {
            $pdo->prepare(
                'UPDATE newsletter_queue SET status=\'skipped\' WHERE id=?'
            )->execute([$item['id']]);
            $skipped++;
            continue;
        }

        // Obtener datos del post para el template
        $post_stmt = $pdo->prepare('SELECT * FROM posts WHERE id = (SELECT post_id FROM newsletter_campaigns WHERE id=?)');
        $post_stmt->execute([$item['campaign_id']]);
        $post = $post_stmt->fetch();
        if (!$post) {
            $pdo->prepare('UPDATE newsletter_queue SET status=\'skipped\' WHERE id=?')->execute([$item['id']]);
            $skipped++;
            continue;
        }

        $cfg     = cfg();
        $base    = $cfg['site_url'];
        $unsub   = "$base/newsletter/unsubscribe.php?t=" . urlencode($item['unsubscribe_token']);
        $prefs   = "$base/newsletter/preferences.php?t=" . urlencode($item['unsubscribe_token']);

        $tpl = nl_render_email($post, $item['lang'], [
            'unsubscribe_url' => $unsub,
            'prefs_url'       => $prefs,
        ]);

        $ok = mailer_send([
            'to_email'  => $item['email'],
            'to_name'   => '',
            'subject'   => $tpl['subject'],
            'html'      => $tpl['html'],
            'text'      => $tpl['text'],
            'list_unsub' => "<$unsub>, <mailto:{$cfg['mail']['from_email']}?subject=unsubscribe>",
        ]);

        if ($ok) {
            $pdo->prepare(
                'UPDATE newsletter_queue SET status=\'sent\', sent_at=NOW() WHERE id=?'
            )->execute([$item['id']]);
            $pdo->prepare(
                'INSERT INTO newsletter_sends (campaign_id, subscriber_id, lang) VALUES (?,?,?)'
            )->execute([$item['campaign_id'], $item['subscriber_id'], $item['lang']]);
            $pdo->prepare(
                'UPDATE newsletter_campaigns SET total_sent=total_sent+1 WHERE id=?'
            )->execute([$item['campaign_id']]);
            $sent++;
        } else {
            $attempts = (int)$item['attempts'];
            if ($attempts >= 3) {
                $pdo->prepare(
                    'UPDATE newsletter_queue SET status=\'failed\' WHERE id=?'
                )->execute([$item['id']]);
                $pdo->prepare(
                    'UPDATE newsletter_campaigns SET total_failed=total_failed+1 WHERE id=?'
                )->execute([$item['campaign_id']]);
                // Marcar bounce si falló 3 veces
                $pdo->prepare(
                    'UPDATE newsletter_subscribers SET status=\'bounced\' WHERE id=?'
                )->execute([$item['subscriber_id']]);
            } else {
                $delay = (int)pow(2, $attempts); // 2, 4, 8 minutos
                $pdo->prepare(
                    'UPDATE newsletter_queue
                     SET status=\'pending\', locked_by=NULL, locked_at=NULL,
                         scheduled_at=DATE_ADD(NOW(), INTERVAL ? MINUTE)
                     WHERE id=?'
                )->execute([$delay, $item['id']]);
            }
            $failed++;
        }

        sleep(rand(2, 4));
    }

    // Marcar campañas como 'done' si su queue está completamente drenada
    $pdo->exec(
        'UPDATE newsletter_campaigns c SET status=\'done\', finished_at=NOW()
         WHERE c.status IN (\'enqueued\',\'sending\')
           AND NOT EXISTS (
             SELECT 1 FROM newsletter_queue q
             WHERE q.campaign_id=c.id AND q.status IN (\'pending\',\'sending\')
           )'
    );

    return ['sent' => $sent, 'failed' => $failed, 'skipped' => $skipped];
}
