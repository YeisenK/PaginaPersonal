<?php
// Copiar a config.php y rellenar con los valores reales.
// config.php NO debe subirse al repositorio.

return [
    'db' => [
        'host'    => 'localhost',
        'name'    => 'nombre_bd',
        'user'    => 'usuario_bd',
        'pass'    => 'contraseña_bd',
        'charset' => 'utf8mb4',
    ],

    'site_url'    => 'https://ejemplo.dev',
    'site_name'   => 'Tu Nombre',
    'debug'       => false,
    'session_ttl' => 60 * 60 * 2,

    // Newsletter — SMTP Hostinger
    // Crear mailbox newsletter@tudominio en hPanel primero.
    // Cambiar driver a 'smtp' en producción; 'log' escribe .eml en logs/.
    'mail' => [
        'driver'     => 'log',
        'host'       => 'smtp.hostinger.com',
        'port'       => 465,
        'secure'     => 'ssl',
        'user'       => 'newsletter@tudominio',
        'pass'       => '',
        'from_email' => 'newsletter@tudominio',
        'from_name'  => 'Tu Nombre',
        'reply_to'   => 'me@tudominio',
    ],

    'cron_secret' => 'cadena-aleatoria-larga-para-http-cron',
];
