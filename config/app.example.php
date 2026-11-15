<?php
/**
 * COPY THIS FILE TO app.local.php, edit its values, and NEVER commit it.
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
