<?php
/**
 * COPY THIS FILE TO app.local.php, edit its values, and NEVER commit it.
 * For LOCAL XAMPP only, the database user may be 'root' with an empty password.
 * Replace placeholder fcit_app credentials with your ACTUAL local DB credentials.
 * Do not use root or blank DB passwords on a shared server.
 * Demo/development only. Base path:
 *   ''                                 => http://localhost:8000/
 *   '/fcit-student-hub/public'         => http://localhost/fcit-student-hub/public/
 */
return [
    'base_path' => '',
    'database' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'fcit_student_hub',
        'username' => 'fcit_app',
        'password' => 'REPLACE_WITH_A_STRONG_LOCAL_DATABASE_PASSWORD',
    ],
];
