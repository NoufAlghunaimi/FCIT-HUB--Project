<?php
declare(strict_types=1);
require_once __DIR__ . '/../../../app/bootstrap.php';
ensure_post();
require_csrf();
$user = require_permission('announcements.create', true);
$input = json_decode(file_get_contents('php://input') ?: '', true);
$title = is_array($input) ? trim((string)($input['title'] ?? '')) : '';
if ($title === '' || strlen($title) > 120) {
    json_response(false, null, 'Provide a title with 1–120 characters.', 422);
}
// Teaching-only endpoint: NO database mutation. A1 implements its actual CRUD in their module.
json_response(true, ['title' => $title, 'publisher_id' => $user['id']], 'Authorized request (demo only).');
