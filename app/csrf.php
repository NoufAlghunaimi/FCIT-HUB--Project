<?php
declare(strict_types=1);

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_input(): string
{
    return '<input type="hidden" name="csrf_token" value="' . escape_html(csrf_token()) . '">';
}

function require_csrf(): void
{
    $submitted = (string)($_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    if (!hash_equals(csrf_token(), $submitted)) {
        if (str_starts_with($_SERVER['REQUEST_URI'] ?? '', app_url('api/'))) {
            json_response(false, null, 'Invalid CSRF token.', 403);
        }
        http_response_code(403);
        exit('Invalid CSRF token. Refresh the page and try again.');
    }
}
