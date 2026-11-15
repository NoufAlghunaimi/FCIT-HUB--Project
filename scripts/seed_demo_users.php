<?php
declare(strict_types=1);
// INSTRUCTOR-ONLY CLI SEEDER. Run AFTER database/00_core.sql is imported.
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('CLI only');
}
require_once __DIR__ . '/../app/bootstrap.php';

$templates = [
    // demo email accounts, no real student records
    ['Admin Demo', null, 'admin@example.test', ['admin']],
    ['Student Demo A', '90000001', 'student.a@example.test', ['student']],
    ['Student Demo B', '90000002', 'student.b@example.test', ['student']],
    ['Club Coordinator Demo', '90000003', 'club@example.test', ['student', 'club_coordinator']],
    ['Faculty Publisher Demo', null, 'publisher@example.test', ['publisher']],
];

$roleRows = db()->query('SELECT role_key, id FROM roles')->fetchAll();
$roleIds = [];
foreach ($roleRows as $row) $roleIds[$row['role_key']] = (int)$row['id'];

fwrite(STDOUT, "DEMO ACCOUNT SETUP — DO NOT COMMIT PASSWORDS OR TERMINAL OUTPUT TO GITHUB\n\n");
foreach ($templates as [$name, $number, $email, $roles]) {
    $query = db()->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $query->execute([$email]);
    if ($query->fetchColumn()) {
        fwrite(STDOUT, "$email — already exists (unchanged)\n");
        continue;
    }
    $password = bin2hex(random_bytes(12));
    try {
        db()->beginTransaction();
        $insert = db()->prepare('INSERT INTO users (student_number, display_name, email, password_hash, must_change_password, is_active) VALUES (?, ?, ?, ?, 1, 1)');
        $insert->execute([$number, $name, $email, password_hash($password, PASSWORD_DEFAULT)]);
        $id = (int)db()->lastInsertId();
        $assign = db()->prepare('INSERT INTO user_roles (user_id, role_id) VALUES (?, ?)');
        foreach ($roles as $role) {
            if (!isset($roleIds[$role])) throw new RuntimeException("Missing database role: $role");
            $assign->execute([$id, $roleIds[$role]]);
        }
        db()->commit();
        fwrite(STDOUT, sprintf("%s | login=%s | password=%s | roles=%s\n", $name, $number ?? $email, $password, implode(',', $roles)));
    } catch (Throwable $error) {
        if (db()->inTransaction()) db()->rollBack();
        throw $error;
    }
}
fwrite(STDOUT, "\nStore these one-time passwords securely and send each demo password privately. Everyone changes password at first login.\n");
