<?php
declare(strict_types=1);
require_once __DIR__ . '/../../app/bootstrap.php';
$user = require_login(false, true);
$message = '';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    require_csrf();
    $current = (string)($_POST['current_password'] ?? '');
    $next = (string)($_POST['new_password'] ?? '');
    $confirm = (string)($_POST['confirm_password'] ?? '');
    if (strlen($next) < 12 || strlen($next) > 128) {
        $message = 'Your new password must be between 12 and 128 characters.';
    } elseif ($next !== $confirm) {
        $message = 'New passwords do not match.';
    } else {
        $stmt = db()->prepare('SELECT password_hash FROM users WHERE id = ?');
        $stmt->execute([$user['id']]);
        $storedHash = $stmt->fetchColumn();
        if (!$storedHash || !password_verify($current, (string)$storedHash)) {
            $message = 'Current password is incorrect.';
        } elseif (password_verify($next, (string)$storedHash)) {
            $message = 'Please choose a new password different from the current one.';
        } else {
            $hash = password_hash($next, PASSWORD_DEFAULT);
            db()->prepare('UPDATE users SET password_hash = ?, must_change_password = 0 WHERE id = ?')
                ->execute([$hash, $user['id']]);
            session_regenerate_id(true);
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            redirect_to('auth/profile.php?updated=1');
        }
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Change Password | FCIT Student Hub</title>
<link rel="stylesheet" href="<?= escape_html(app_url('assets/css/common.css')) ?>"><link rel="stylesheet" href="<?= escape_html(app_url('assets/css/auth.css')) ?>"></head><body>
<div class="demo-banner">DEMO ACCOUNT MANAGEMENT · FCIT STUDENT HUB</div><header class="site-header"><div class="container nav-wrap"><a class="brand" href="<?= escape_html(app_url('index.html')) ?>"><span class="brand-mark">FCIT</span><span><strong>Student Hub</strong><small>Change Password</small></span></a></div></header>
<main class="auth-shell"><section class="auth-box"><h1><?= $user['must_change_password'] ? 'Set your new password' : 'Change your password' ?></h1>
<p><?= $user['must_change_password'] ? 'Your temporary password must be changed before you can use the platform.' : 'Update your password using your current password.' ?></p>
<?php if ($message): ?><div class="auth-error" role="alert"><?= escape_html($message) ?></div><?php endif; ?>
<form method="post" action="<?= escape_html(app_url('auth/change-password.php')) ?>" autocomplete="off">
<?= csrf_input() ?>
<div class="auth-field"><label for="current">Current password</label><input id="current" name="current_password" type="password" autocomplete="current-password" required></div>
<div class="auth-field"><label for="new">New password (at least 12 characters)</label><input id="new" name="new_password" type="password" minlength="12" maxlength="128" autocomplete="new-password" required></div>
<div class="auth-field"><label for="confirm">Confirm new password</label><input id="confirm" name="confirm_password" type="password" minlength="12" maxlength="128" autocomplete="new-password" required></div>
<button type="submit" class="auth-btn">Save new password</button>
</form></section></main></body></html>
