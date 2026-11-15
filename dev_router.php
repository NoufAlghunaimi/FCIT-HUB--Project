<?php
/**
 * LOCAL DEVELOPMENT ONLY.
 * Avoids the PHP built-in server's automatic fallback to /index.html for unknown
 * paths, and ensures only real files inside public/ are served.
 * Start with: php -S localhost:8000 -t public dev_router.php
 */
$root = realpath(__DIR__ . '/public');
$path = rawurldecode((string)(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'));
if (str_contains($path, "\0") || str_contains($path, '\\')) {
    http_response_code(404);
    exit('Not found');
}
if ($path === '/') return false;
$target = realpath($root . '/' . ltrim($path, '/'));
if ($target === false || !str_starts_with($target, $root . DIRECTORY_SEPARATOR) || !is_file($target)) {
    http_response_code(404);
    exit('Not found');
}
return false;
