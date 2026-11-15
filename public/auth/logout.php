<?php
declare(strict_types=1);
require_once __DIR__ . '/../../app/bootstrap.php';
ensure_post();
require_csrf();
logout_user();
redirect_to('auth/login.php');
