<?php
declare(strict_types=1);

function db(): PDO {
    static $pdo = null;
    if ($pdo !== null) return $pdo;

    $cfg = require __DIR__ . '/config.php';
    $d = $cfg['db'];
    $dsn = "mysql:host={$d['host']};dbname={$d['name']};charset={$d['charset']}";
    try {
        $pdo = new PDO($dsn, $d['user'], $d['pass'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (Throwable $e) {
        http_response_code(500);
        if (!empty($cfg['debug'])) {
            echo 'DB error: ' . htmlspecialchars($e->getMessage());
        } else {
            echo 'Service temporarily unavailable.';
        }
        exit;
    }

    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS post_translations (
            id INT AUTO_INCREMENT PRIMARY KEY,
            post_id INT NOT NULL,
            lang CHAR(2) NOT NULL,
            title VARCHAR(200) NOT NULL DEFAULT '',
            excerpt TEXT NOT NULL DEFAULT '',
            body_md MEDIUMTEXT NOT NULL DEFAULT '',
            UNIQUE KEY uq_post_lang (post_id, lang)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    } catch (Throwable) {
        // table already exists or DB lacks DDL rights — not fatal
    }


    return $pdo;
}

function cfg(): array {
    static $c = null;
    if ($c === null) $c = require __DIR__ . '/config.php';
    return $c;
}
