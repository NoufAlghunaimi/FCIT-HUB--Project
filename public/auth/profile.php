<?php
declare(strict_types=1);
require_once __DIR__ . '/../../app/bootstrap.php';
$user = require_login();
?>
<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>My Demo Account | FCIT Student Hub</title>
<link rel="stylesheet" href="<?= escape_html(app_url('assets/css/common.css')) ?>"><link rel="stylesheet" href="<?= escape_html(app_url('assets/css/auth.css')) ?>"></head><body>
<div class="demo-banner">ACADEMIC PROTOTYPE · DEMO ACCESS</div><header class="site-header"><div class="container nav-wrap"><a class="brand" href="<?= escape_html(app_url('index.html')) ?>"><span class="brand-mark">FCIT</span><span><strong>Student Hub</strong><small>Demo Account</small></span></a></div></header>
<main class="auth-shell"><section class="auth-box">
<h1>Welcome, <?= escape_html($user['display_name']) ?></h1>
<?php if (isset($_GET['updated'])): ?><div class="auth-note" role="status">Your demo password has been changed successfully.</div><?php endif; ?>
<p><strong>Account ID:</strong> <?= (int)$user['id'] ?> · <strong>Demo student number:</strong> <?= escape_html($user['student_number'] ?? 'N/A') ?></p>
<p><strong>Roles:</strong> <?= escape_html(implode(', ', $user['roles'])) ?></p>
<p><strong>Email:</strong> <?= escape_html($user['email']) ?></p>
<div class="auth-actions">
<a href="<?= escape_html(app_url('auth/change-password.php')) ?>" class="auth-btn secondary">Change password</a>
<?php if (has_permission($user, 'users.manage')): ?><a href="<?= escape_html(app_url('admin/accounts.php')) ?>" class="auth-btn secondary">Manage demo accounts</a><?php endif; ?>
</div>
<div class="auth-actions"><form method="post" action="<?= escape_html(app_url('auth/logout.php')) ?>"><?= csrf_input() ?><button type="submit" class="auth-btn">Log out</button></form></div>
<div class="auth-note">Student teams: review <code>docs/students/USING_SHARED_AUTH.md</code> for how to protect your PHP pages and API endpoints.</div>
</section></main></body></html>
