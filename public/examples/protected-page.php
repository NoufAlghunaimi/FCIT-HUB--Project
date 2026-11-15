<?php
declare(strict_types=1);
require_once __DIR__ . '/../../app/bootstrap.php';
$user = require_permission('announcements.create');
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Protected Example | FCIT</title><link rel="stylesheet" href="<?= escape_html(app_url('assets/css/common.css')) ?>"><link rel="stylesheet" href="<?= escape_html(app_url('assets/css/auth.css')) ?>"></head>
<body><main class="auth-shell"><section class="auth-box"><h1>Protected publisher-only example</h1><p>Hello, <?= escape_html($user['display_name']) ?>! You may create an announcement.</p><a href="<?= escape_html(app_url('auth/profile.php')) ?>">Back to account</a></section></main></body></html>
