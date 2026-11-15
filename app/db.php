<?php
declare(strict_types=1);

/** Instructor-provided, shared database connection. Requires PHP pdo_mysql. */
function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $c = $GLOBALS['fcit_config']['database'];
    if (!extension_loaded('pdo_mysql')) {
        throw new RuntimeException('PHP pdo_mysql extension is required. Install/enable it in XAMPP/PHP.');
    }
    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
        $c['host'], (int)$c['port'], $c['name']);
    $pdo = new PDO($dsn, (string)$c['username'], (string)$c['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}
