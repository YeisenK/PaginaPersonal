<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/newsletter.php';
require_once __DIR__ . '/includes/mailer.php';
require_once __DIR__ . '/includes/newsletter_template.php';

$log_dir = __DIR__ . '/logs';
if (!is_dir($log_dir)) mkdir($log_dir, 0750, true);

$log_file = $log_dir . '/cron.log';

function cron_log(string $msg): void {
    global $log_file;
    $line = date('[Y-m-d H:i:s]') . ' ' . $msg . PHP_EOL;
    file_put_contents($log_file, $line, FILE_APPEND | LOCK_EX);
    // Rotar si supera 1 MB
    if (file_exists($log_file) && filesize($log_file) > 1_048_576) {
        rename($log_file, $log_file . '.old');
    }
}

cron_log('drain start pid=' . getmypid());

$result = nl_drain(8);

if (isset($result['locked']) && $result['locked']) {
    cron_log('drain skipped — lock held by another process');
} else {
    cron_log(sprintf('drain done — sent=%d failed=%d skipped=%d', $result['sent'], $result['failed'], $result['skipped']));
}
