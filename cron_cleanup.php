<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}

require_once __DIR__ . '/includes/db.php';

$log_dir = __DIR__ . '/logs';
if (!is_dir($log_dir)) mkdir($log_dir, 0750, true);

$log_file = $log_dir . '/cron.log';
$line = date('[Y-m-d H:i:s]') . ' cleanup start' . PHP_EOL;
file_put_contents($log_file, $line, FILE_APPEND | LOCK_EX);

// Borrar subscriptores pendientes cuyo token de confirmación expiró hace más de 7 días
$deleted = db()->exec(
    "DELETE FROM newsletter_subscribers
     WHERE status='pending' AND confirm_expires_at < DATE_SUB(NOW(), INTERVAL 7 DAY)"
);

$line = date('[Y-m-d H:i:s]') . " cleanup done — deleted stale pending=$deleted" . PHP_EOL;
file_put_contents($log_file, $line, FILE_APPEND | LOCK_EX);
