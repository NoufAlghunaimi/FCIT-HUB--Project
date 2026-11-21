<?php
declare(strict_types=1);
require_once __DIR__ . '/../../app/bootstrap.php';

if (current_user()) {
    $existing = require_login(false);
    redirect_to(has_permission($existing, 'users.manage') ? 'admin/accounts.php' : 'auth/profile.php');
}
$message = '';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    require_csrf();
    $identifier = trim((string)($_POST['identifier'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    if (strlen($identifier) > 190 || strlen($password) > 1024 || !attempt_login($identifier, $password)) {
        $message = 'Sign-in failed. Check your details or contact your instructor.';
    } else {
        $newUser = current_user();
        redirect_to($newUser && $newUser['must_change_password'] ? 'auth/change-password.php' : 'auth/profile.php');
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Sign in | FCIT Student Hub</title>
<link rel="stylesheet" href="<?= escape_html(app_url('assets/css/common.css')) ?>"><link rel="stylesheet" href="<?= escape_html(app_url('assets/css/auth.css')) ?>"></head><body>
<div class="demo-banner">ACADEMIC PROTOTYPE · DEMONSTRATION ACCOUNTS ONLY</div>
<header class="site-header"><div class="container nav-wrap"><a class="brand" href="<?= escape_html(app_url('index.html')) ?>"><span class="brand-mark">FCIT</span><span><strong>Student Hub</strong><small>Shared Auth · CPIT405</small></span></a></div></header>
<main class="auth-shell"><section class="auth-box"><h1>Sign in</h1><p>Use your locally generated demo account, or private credentials provided for an instructor-hosted test server.</p>
<?php if ($message): ?><div class="auth-error" role="alert"><?= escape_html($message) ?></div><?php endif; ?>
<form method="post" action="<?= escape_html(app_url('auth/login.php')) ?>" autocomplete="on">
<?= csrf_input() ?>
<div class="auth-field"><label for="identifier">Demo student number or email</label><input id="identifier" name="identifier" autocomplete="username" required autofocus></div>
<div class="auth-field"><label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password" required></div>
<button class="auth-btn" type="submit">Sign in</button>
</form><div class="auth-note">First sign-in requires a password change. Never use your real university password in this demo.</div></section></main>
</body></html>
