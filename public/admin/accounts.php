<?php
declare(strict_types=1);
require_once __DIR__ . '/../../app/bootstrap.php';
$user = require_permission('users.manage');
$error = '';
$notice = '';
$newPassword = null;
$newAccount = null;
$allowedRoles = ['student', 'club_coordinator', 'publisher']; // admin role is seeded by instructor CLI only

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    require_csrf();
    $action = (string)($_POST['action'] ?? '');
    if ($action === 'create') {
        $displayName = trim((string)($_POST['display_name'] ?? ''));
        $studentNumber = trim((string)($_POST['student_number'] ?? ''));
        $email = strtolower(trim((string)($_POST['email'] ?? '')));
        $requestedRoles = $_POST['roles'] ?? [];
        if (!is_array($requestedRoles)) $requestedRoles = [];
        $requestedRoles = array_values(array_unique(array_map('strval', $requestedRoles)));
        if ($displayName === '' || strlen($displayName) > 120 || $email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
            $error = 'Provide a display name and a valid demo email address.';
        } elseif ($studentNumber !== '' && !preg_match('/^[0-9]{8,12}$/', $studentNumber)) {
            $error = 'Demo student numbers must contain 8–12 digits, or be blank for non-student accounts.';
        } elseif (!$requestedRoles || array_diff($requestedRoles, $allowedRoles)) {
            $error = 'Choose one or more available non-administrator roles.';
        } else {
            $newPassword = bin2hex(random_bytes(12)); // Printed once, never written to logs or plaintext DB.
            try {
                db()->beginTransaction();
                $stmt = db()->prepare('INSERT INTO users (student_number, display_name, email, password_hash, must_change_password) VALUES (?, ?, ?, ?, 1)');
                $stmt->execute([$studentNumber !== '' ? $studentNumber : null, $displayName, $email, password_hash($newPassword, PASSWORD_DEFAULT)]);
                $newId = (int)db()->lastInsertId();
                $allRoles = db()->query('SELECT role_key, id FROM roles')->fetchAll();
                $idByRole = [];
                foreach ($allRoles as $role) $idByRole[$role['role_key']] = (int)$role['id'];
                $assign = db()->prepare('INSERT INTO user_roles (user_id, role_id) VALUES (?, ?)');
                foreach ($requestedRoles as $role) $assign->execute([$newId, $idByRole[$role]]);
                db()->commit();
                $newAccount = $studentNumber !== '' ? $studentNumber : $email;
                $notice = 'Demo account created. Copy the one-time password now; it will not be shown again.';
            } catch (PDOException $e) {
                if (db()->inTransaction()) db()->rollBack();
                $newPassword = null;
                // SQLSTATE 23000 includes duplicate unique student number/email.
                $error = $e->getCode() === '23000' ? 'This demo email or student number already exists.' : 'Unable to create account. Check database setup.';
                error_log('FCIT admin create account error: ' . $e->getMessage());
            }
        }
    } elseif (in_array($action, ['toggle_status', 'reset_password', 'update_roles'], true)) {
        $targetId = filter_var($_POST['target_id'] ?? '', FILTER_VALIDATE_INT);
        if (!$targetId || $targetId === $user['id']) {
            $error = 'Please select a valid account other than your own.';
        } else {
            $accountLookup = db()->prepare("SELECT u.email, u.student_number, r.role_key AS admin_role
                 FROM users u LEFT JOIN user_roles ur ON ur.user_id = u.id
                 LEFT JOIN roles r ON r.id = ur.role_id AND r.role_key = 'admin'
                 WHERE u.id = ? LIMIT 1");
            $accountLookup->execute([$targetId]);
            $target = $accountLookup->fetch();
            $isAdminQuery = db()->prepare("SELECT 1 FROM user_roles ur JOIN roles r ON r.id = ur.role_id WHERE ur.user_id = ? AND r.role_key = 'admin' LIMIT 1");
            $isAdminQuery->execute([$targetId]);
            if (!$target) {
                $error = 'Account was not found.';
            } elseif ($isAdminQuery->fetchColumn()) {
                $error = 'Admin accounts cannot be modified through this training screen.';
            } elseif ($action === 'toggle_status') {
                db()->prepare('UPDATE users SET is_active = IF(is_active = 1, 0, 1) WHERE id = ?')->execute([$targetId]);
                $notice = 'Demo account status updated.';
            } elseif ($action === 'reset_password') {
                $newPassword = bin2hex(random_bytes(12));
                db()->prepare('UPDATE users SET password_hash = ?, must_change_password = 1, failed_logins = 0, locked_until = NULL WHERE id = ?')
                    ->execute([password_hash($newPassword, PASSWORD_DEFAULT), $targetId]);
                $newAccount = $target['student_number'] ?: $target['email'];
                $notice = 'One-time replacement password generated. Share it privately with this demo user.';
            } elseif ($action === 'update_roles') {
                $requestedRoles = $_POST['roles'] ?? [];
                if (!is_array($requestedRoles)) $requestedRoles = [];
                $requestedRoles = array_values(array_unique(array_map('strval', $requestedRoles)));
                if (!$requestedRoles || array_diff($requestedRoles, $allowedRoles)) {
                    $error = 'Choose valid non-admin roles.';
                } else {
                    $roleMap = [];
                    foreach (db()->query('SELECT role_key, id FROM roles')->fetchAll() as $role) $roleMap[$role['role_key']] = (int)$role['id'];
                    try {
                        db()->beginTransaction();
                        db()->prepare('DELETE FROM user_roles WHERE user_id = ?')->execute([$targetId]);
                        $addRole = db()->prepare('INSERT INTO user_roles (user_id, role_id) VALUES (?, ?)');
                        foreach ($requestedRoles as $role) $addRole->execute([$targetId, $roleMap[$role]]);
                        db()->commit();
                        $notice = 'Demo account roles updated.';
                    } catch (Throwable $err) {
                        if (db()->inTransaction()) db()->rollBack();
                        $error = 'Unable to update account roles.';
                        error_log('FCIT update roles error: ' . $err->getMessage());
                    }
                }
            }
        }
    } else {
        $error = 'Invalid action.';
    }
}

$users = db()->query("SELECT u.id, u.student_number, u.display_name, u.email, u.is_active, u.must_change_password, GROUP_CONCAT(r.role_key ORDER BY r.role_key SEPARATOR ', ') AS roles
    FROM users u LEFT JOIN user_roles ur ON ur.user_id = u.id LEFT JOIN roles r ON r.id = ur.role_id
    GROUP BY u.id ORDER BY u.id ASC LIMIT 200")->fetchAll();
?>
<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Demo Accounts | FCIT Student Hub</title>
<link rel="stylesheet" href="<?= escape_html(app_url('assets/css/common.css')) ?>"><link rel="stylesheet" href="<?= escape_html(app_url('assets/css/auth.css')) ?>"></head><body>
<div class="demo-banner">INSTRUCTOR-ONLY DEMO USER MANAGEMENT · NEVER IMPORT REAL STUDENT RECORDS</div>
<header class="site-header"><div class="container nav-wrap"><a class="brand" href="<?= escape_html(app_url('index.html')) ?>"><span class="brand-mark">FCIT</span><span><strong>Student Hub</strong><small>Account Management</small></span></a><nav class="desktop-nav"><a href="<?= escape_html(app_url('auth/profile.php')) ?>">My Account</a></nav></div></header>
<main class="container" style="padding-top:36px;padding-bottom:65px"><h1>Demo Account Management</h1><p class="muted">Create test accounts with fake student numbers and temporary passwords. No university directory integration in this course.</p>
<?php if ($error): ?><div class="auth-error" role="alert"><?= escape_html($error) ?></div><?php endif; ?>
<?php if ($notice): ?><div class="auth-note" role="status"><?= escape_html($notice) ?></div><?php endif; ?>
<?php if ($newPassword): ?><div class="auth-note"><strong>New account login:</strong> <?= escape_html($newAccount) ?><br><strong>One-time temporary password:</strong><p><span class="secret-preview"><?= escape_html($newPassword) ?></span></p><small>Copy it securely. On first sign-in, the user must choose a new password. It is not stored in plaintext or emailed by this demo.</small></div><?php endif; ?>
<section class="auth-box" style="max-width:760px"><h2>Create demo account</h2><form method="post" action="<?= escape_html(app_url('admin/accounts.php')) ?>">
<?= csrf_input() ?><input type="hidden" name="action" value="create">
<div class="auth-field"><label for="name">Demo display name</label><input name="display_name" id="name" maxlength="120" required placeholder="Demo Student A"></div>
<div class="auth-field"><label for="number">Demo student number (8–12 digits, optional for staff)</label><input name="student_number" id="number" inputmode="numeric" maxlength="12" pattern="[0-9]{8,12}" placeholder="90000001"></div>
<div class="auth-field"><label for="email">Demo email</label><input name="email" id="email" type="email" maxlength="190" required placeholder="student-a@example.test"></div>
<div class="auth-field"><strong>Account roles</strong><div class="role-options">
<label><input type="checkbox" name="roles[]" value="student" checked> Student</label>
<label><input type="checkbox" name="roles[]" value="club_coordinator"> Club Coordinator</label>
<label><input type="checkbox" name="roles[]" value="publisher"> Publisher</label>
</div></div>
<button type="submit" class="auth-btn">Create account and show temporary password</button></form></section>
<section class="auth-table-wrap"><h2>Existing demo accounts</h2><table class="auth-table"><thead><tr><th>ID</th><th>Display name</th><th>Student No.</th><th>Roles</th><th>Status</th><th>Account & Roles</th></tr></thead><tbody>
<?php foreach ($users as $listed): ?>
<tr><td><?= (int)$listed['id'] ?></td><td><?= escape_html($listed['display_name']) ?><br><span class="muted"><?= escape_html($listed['email']) ?></span></td><td><?= escape_html($listed['student_number'] ?: '—') ?></td><td><?= escape_html($listed['roles'] ?: '—') ?></td><td><?= (int)$listed['is_active'] === 1 ? 'Active' : 'Disabled' ?><?= (int)$listed['must_change_password'] === 1 ? ' · Must change password' : '' ?></td><td>
<?php if ((int)$listed['id'] !== $user['id'] && !str_contains((string)$listed['roles'], 'admin')): ?>
<form method="post" action="<?= escape_html(app_url('admin/accounts.php')) ?>"><?= csrf_input() ?><input type="hidden" name="action" value="toggle_status"><input type="hidden" name="target_id" value="<?= (int)$listed['id'] ?>"><button type="submit" class="auth-btn secondary"><?= (int)$listed['is_active'] === 1 ? 'Disable' : 'Enable' ?></button></form>
<form method="post" action="<?= escape_html(app_url('admin/accounts.php')) ?>" style="margin-top:8px;"><?= csrf_input() ?><input type="hidden" name="action" value="reset_password"><input type="hidden" name="target_id" value="<?= (int)$listed['id'] ?>"><button type="submit" class="auth-btn secondary">Reset temp password</button></form>
<form method="post" action="<?= escape_html(app_url('admin/accounts.php')) ?>" style="margin-top:9px;min-width:210px;"><?= csrf_input() ?><input type="hidden" name="action" value="update_roles"><input type="hidden" name="target_id" value="<?= (int)$listed['id'] ?>">
<?php foreach ($allowedRoles as $roleKey): ?>
<label style="display:block;font-size:.82rem;"><input type="checkbox" name="roles[]" value="<?= escape_html($roleKey) ?>" <?= in_array($roleKey, explode(', ', (string)$listed['roles']), true) ? 'checked' : '' ?>> <?= escape_html($roleKey) ?></label>
<?php endforeach; ?><button type="submit" class="auth-btn secondary">Update roles</button></form>
<?php else: ?>—<?php endif; ?>
</td></tr>
<?php endforeach; ?></tbody></table></section></main></body></html>
