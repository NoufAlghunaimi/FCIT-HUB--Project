<?php
declare(strict_types=1);

function current_user(): ?array
{
    if (empty($_SESSION['uid'])) return null;
    $userId = (int)$_SESSION['uid'];
    try {
        $stmt = db()->prepare('SELECT id, student_number, display_name, email, must_change_password, is_active FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$userId]);
        $user = $stmt->fetch();
        if (!$user || (int)$user['is_active'] !== 1) {
            unset($_SESSION['uid']);
            return null;
        }
        $roles = db()->prepare('SELECT r.role_key FROM roles r JOIN user_roles ur ON ur.role_id = r.id WHERE ur.user_id = ? ORDER BY r.id');
        $roles->execute([$userId]);
        $user['roles'] = array_map('strval', $roles->fetchAll(PDO::FETCH_COLUMN));
        $user['id'] = (int)$user['id'];
        $user['must_change_password'] = (bool)$user['must_change_password'];
        return $user;
    } catch (Throwable $exception) {
        error_log('FCIT auth lookup failed: ' . $exception->getMessage());
        http_response_code(503);
        exit('Demo service temporarily unavailable. Contact the instructor.');
    }
}

function require_login(bool $json = false, bool $allowPasswordChangePending = false): array
{
    $user = current_user();
    if (!$user) {
        if ($json) json_response(false, null, 'Sign in required.', 401);
        redirect_to('auth/login.php');
    }
    if (!$allowPasswordChangePending && $user['must_change_password']) {
        if ($json) json_response(false, null, 'Please change your temporary password first.', 403);
        redirect_to('auth/change-password.php');
    }
    return $user;
}

function attempt_login(string $identifier, string $password): bool
{
    // Rate limiting: per-account 5 failed attempts -> 15-minute lockout.
    // For production, also add IP-level throttling and audit logs.
    $stmt = db()->prepare('SELECT id, password_hash, is_active, failed_logins, locked_until FROM users WHERE email = ? OR student_number = ? LIMIT 1');
    $stmt->execute([$identifier, $identifier]);
    $user = $stmt->fetch();
    if (!$user) {
        // Avoid large timing differences between existing and missing usernames.
        password_verify($password, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.');
        return false;
    }
    if ((int)$user['is_active'] !== 1) return false;
    if ($user['locked_until'] && strtotime($user['locked_until']) > time()) return false;
    if (!password_verify($password, $user['password_hash'])) {
        db()->prepare('UPDATE users SET failed_logins = failed_logins + 1, locked_until = IF(failed_logins + 1 >= 5, DATE_ADD(NOW(), INTERVAL 15 MINUTE), locked_until) WHERE id = ?')->execute([$user['id']]);
        return false;
    }
    // Successful login: update old lock state, rotate the PHP session ID.
    db()->prepare('UPDATE users SET failed_logins = 0, locked_until = NULL, last_login_at = NOW() WHERE id = ?')->execute([$user['id']]);
    session_regenerate_id(true);
    $_SESSION['uid'] = (int)$user['id'];
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return true;
}

function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 3600,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
    session_destroy();
}
