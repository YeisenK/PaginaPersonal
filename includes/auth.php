<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

function session_boot(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;

    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
          || ($_SERVER['SERVER_PORT'] ?? '') === '443';

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_name('yk_admin');
    session_start();

    // Expiración absoluta
    $ttl = cfg()['session_ttl'] ?? 7200;
    if (isset($_SESSION['started']) && (time() - $_SESSION['started']) > $ttl) {
        auth_logout();
    }
}

function is_logged_in(): bool {
    session_boot();
    return !empty($_SESSION['uid']) && !empty($_SESSION['started']);
}

function require_auth(): void {
    if (!is_logged_in()) {
        header('Location: /admin/login.php');
        exit;
    }
}

function auth_login(string $user, string $pass): bool {
    session_boot();
    $stmt = db()->prepare('SELECT id, password_hash FROM admin_users WHERE username = ? LIMIT 1');
    $stmt->execute([$user]);
    $row = $stmt->fetch();
    if (!$row || !password_verify($pass, $row['password_hash'])) {
        // Retraso uniforme para mitigar enumeración y fuerza bruta
        usleep(random_int(200000, 600000));
        return false;
    }
    session_regenerate_id(true);
    $_SESSION['uid']     = (int)$row['id'];
    $_SESSION['user']    = $user;
    $_SESSION['started'] = time();
    $_SESSION['ua']      = hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '');
    return true;
}

function auth_logout(): void {
    session_boot();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

// ------------------- CSRF -------------------
function csrf_token(): string {
    session_boot();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_check(?string $token): bool {
    session_boot();
    return !empty($_SESSION['csrf']) && is_string($token)
        && hash_equals($_SESSION['csrf'], $token);
}

function csrf_require(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
    if (!csrf_check($_POST['csrf'] ?? null)) {
        http_response_code(400);
        exit('Invalid CSRF token.');
    }
}

// ------------------- Rate limit simple login -------------------
function login_throttle_check(string $ip): bool {
    $stmt = db()->prepare(
        'SELECT attempts, last_at FROM login_attempts WHERE ip = ?'
    );
    $stmt->execute([$ip]);
    $r = $stmt->fetch();
    if ($r && $r['attempts'] >= 10 && (time() - strtotime($r['last_at'])) < 900) {
        return false; // bloqueado 15 min tras 10 intentos
    }
    return true;
}

function login_throttle_bump(string $ip, bool $success): void {
    if ($success) {
        db()->prepare('DELETE FROM login_attempts WHERE ip = ?')->execute([$ip]);
        return;
    }
    db()->prepare(
        'INSERT INTO login_attempts (ip, attempts, last_at)
         VALUES (?, 1, NOW())
         ON DUPLICATE KEY UPDATE attempts = attempts + 1, last_at = NOW()'
    )->execute([$ip]);
}
