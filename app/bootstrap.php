<?php
declare(strict_types=1);

// Shared instructor-provided bootstrap. Include this at the start of protected PHP pages.
if (!defined('FCIT_PROJECT_ROOT')) {
    define('FCIT_PROJECT_ROOT', dirname(__DIR__));
}

$configPath = FCIT_PROJECT_ROOT . '/config/app.local.php';
if (!is_file($configPath)) {
    http_response_code(503);
    exit('Demo not configured. Instructor: create config/app.local.php from config/app.example.php.');
}
$config = require $configPath;
if (!is_array($config) || !isset($config['database'], $config['base_path'])) {
    http_response_code(503);
    exit('Invalid local application configuration.');
}
$GLOBALS['fcit_config'] = $config;

// Session security: use secure cookies on HTTPS, HttpOnly, SameSite=Lax and strict session IDs.
if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    session_name('FCIT_DEMO_SESSION');
    $isSecure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => rtrim((string)$config['base_path'], '/') . '/',
        'secure' => $isSecure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

require_once __DIR__ . '/http.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/permissions.php';
require_once __DIR__ . '/auth.php';
