<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/permissions.php';
function assert_rule(bool $condition, string $message): void {
    if (!$condition) { fwrite(STDERR, "FAIL: $message\n"); exit(1); }
}
$student = ['roles' => ['student']];
$coordinator = ['roles' => ['student', 'club_coordinator']];
$publisher = ['roles' => ['publisher']];
$admin = ['roles' => ['admin']];
assert_rule(!has_permission(null, 'events.register'), 'anonymous users cannot register');
assert_rule(has_permission($student, 'events.register'), 'student can register');
assert_rule(!has_permission($student, 'announcements.create'), 'student cannot create announcements');
assert_rule(!has_permission($student, 'users.manage'), 'student cannot manage accounts');
assert_rule(has_permission($coordinator, 'clubs.manage_own'), 'coordinator has own club permission');
assert_rule(!has_permission($coordinator, 'clubs.manage_any'), 'no arbitrary club permission');
assert_rule(has_permission($publisher, 'announcements.create'), 'publisher can publish');
assert_rule(!has_permission($publisher, 'users.manage'), 'publisher cannot manage accounts');
assert_rule(has_permission($admin, 'users.manage'), 'admin manages accounts');
assert_rule(has_permission($admin, 'moderation.review'), 'admin reviews moderation');
assert_rule(has_permission($admin, 'random.permission'), 'admin wildcard works');
assert_rule(!has_permission(['roles'=>['some_undefined_role']], 'events.register'), 'unknown role never grants access');
$pass = bin2hex(random_bytes(12));
$hash = password_hash($pass, PASSWORD_DEFAULT);
assert_rule(password_verify($pass, $hash), 'password hash verifies');
assert_rule(!password_verify('wrong-password', $hash), 'wrong password never verifies');
assert_rule(strpos($hash, $pass) === false, 'stored hash is not plaintext password');
print("PASS: 14 permission/password checks.\n");
