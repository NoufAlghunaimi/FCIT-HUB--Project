<?php
declare(strict_types=1);
require_once __DIR__ . '/../../../app/bootstrap.php';
header('Cache-Control: no-store');
$user = require_login(true);
json_response(true, [
    'user' => [
        'id' => $user['id'],
        'name' => $user['display_name'],
        'roles' => $user['roles'],
    ],
    // CSRF token is necessary for protected POST fetch() requests; authenticated session only.
    'csrf_token' => csrf_token(),
], 'Authenticated');
