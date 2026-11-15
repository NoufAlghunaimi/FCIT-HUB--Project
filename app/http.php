<?php
declare(strict_types=1);

function app_url(string $path = ''): string
{
    $base = rtrim((string)($GLOBALS['fcit_config']['base_path'] ?? ''), '/');
    $path = ltrim($path, '/');
    return $base . '/' . $path;
}

function escape_html(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect_to(string $path): never
{
    // Always redirect to an instructor-defined local application route.
    header('Location: ' . app_url($path), true, 303);
    exit;
}

function json_response(bool $success, mixed $data = null, string $message = 'OK', int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode([
        'success' => $success,
        'data' => $data,
        'message' => $message,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function ensure_post(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        header('Allow: POST');
        http_response_code(405);
        exit('Method Not Allowed');
    }
}
