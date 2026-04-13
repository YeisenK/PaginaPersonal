<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
session_boot();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();
    auth_logout();
}
header('Location: /admin/login.php');
