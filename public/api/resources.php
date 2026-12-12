<?php
declare(strict_types=1);

/**
 * Team A5 — Resources & Guides API.
 *
 * GET  ?action=list&q=&category=   Published resources (public).
 * GET  ?action=detail&id=N         One published resource (public).
 * GET  ?action=categories          Allowed categories (public).
 * GET  ?action=manage_list         All resources incl. archived (resources.manage).
 * POST {action: create|update|archive|restore, ...}   JSON body, CSRF + permission required.
 */
require_once __DIR__ . '/../../app/bootstrap.php';

const RESOURCE_CATEGORIES = ['study', 'career', 'programming', 'tools', 'university'];

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    $action = (string)($_GET['action'] ?? 'list');
    match ($action) {
        'list' => list_resources(),
        'detail' => resource_detail(),
        'categories' => json_response(true, RESOURCE_CATEGORIES, 'OK'),
        'manage_list' => manage_list(),
        default => json_response(false, null, 'Unknown action.', 400),
    };
}

ensure_post();
require_csrf();
$input = json_decode(file_get_contents('php://input') ?: '', true);
if (!is_array($input)) {
    json_response(false, null, 'Request body must be valid JSON.', 400);
}
$action = (string)($input['action'] ?? '');
match ($action) {
    'create' => create_resource($input),
    'update' => update_resource($input),
    'archive' => set_status($input, 'archived'),
    'restore' => set_status($input, 'published'),
    default => json_response(false, null, 'Unknown action.', 400),
};

// ---------------------------------------------------------------------------

function list_resources(): never
{
    $q = trim((string)($_GET['q'] ?? ''));
    $category = trim((string)($_GET['category'] ?? ''));
    if (mb_strlen($q) > 100) {
        json_response(false, null, 'Search text is too long (max 100 characters).', 422);
    }
    if ($category !== '' && !in_array($category, RESOURCE_CATEGORIES, true)) {
        json_response(false, null, 'Unknown category.', 422);
    }

    $sql = "SELECT id, title, summary, category, resource_url, updated_at
            FROM resources WHERE status = 'published'";
    $params = [];
    if ($q !== '') {
        $like = '%' . addcslashes($q, '%_\\') . '%';
        $sql .= ' AND (title LIKE ? OR summary LIKE ?)';
        $params[] = $like;
        $params[] = $like;
    }
    if ($category !== '') {
        $sql .= ' AND category = ?';
        $params[] = $category;
    }
    $sql .= ' ORDER BY category, title';

    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    $rows = array_map('normalize_row', $stmt->fetchAll());
    json_response(true, $rows, count($rows) . ' resource(s) found.');
}

function resource_detail(): never
{
    $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        json_response(false, null, 'A valid resource id is required.', 422);
    }
    $stmt = db()->prepare(
        "SELECT r.id, r.title, r.summary, r.category, r.resource_url, r.content, r.updated_at,
                u.display_name AS author
         FROM resources r JOIN users u ON u.id = r.created_by
         WHERE r.id = ? AND r.status = 'published' LIMIT 1"
    );
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if (!$row) {
        json_response(false, null, 'Resource not found.', 404);
    }
    json_response(true, normalize_row($row), 'OK');
}

function manage_list(): never
{
    require_permission('resources.manage', true);
    $stmt = db()->prepare(
        'SELECT id, title, summary, category, resource_url, content, status, updated_at
         FROM resources ORDER BY updated_at DESC, id DESC'
    );
    $stmt->execute();
    json_response(true, array_map('normalize_row', $stmt->fetchAll()), 'OK');
}

function create_resource(array $input): never
{
    $user = require_permission('resources.create', true);
    $data = validate_resource($input);
    $stmt = db()->prepare(
        "INSERT INTO resources (title, summary, category, resource_url, content, status, created_by)
         VALUES (?, ?, ?, ?, ?, 'published', ?)"
    );
    $stmt->execute([
        $data['title'], $data['summary'], $data['category'],
        $data['resource_url'], $data['content'], $user['id'], // author always from the session
    ]);
    json_response(true, ['id' => (int)db()->lastInsertId()] + $data, 'Resource published.', 201);
}

function update_resource(array $input): never
{
    require_permission('resources.manage', true);
    $id = require_existing_id($input);
    $data = validate_resource($input);
    $stmt = db()->prepare(
        'UPDATE resources SET title = ?, summary = ?, category = ?, resource_url = ?, content = ? WHERE id = ?'
    );
    $stmt->execute([
        $data['title'], $data['summary'], $data['category'],
        $data['resource_url'], $data['content'], $id,
    ]);
    json_response(true, ['id' => $id] + $data, 'Resource updated.');
}

function set_status(array $input, string $status): never
{
    require_permission('resources.manage', true);
    $id = require_existing_id($input);
    $stmt = db()->prepare('UPDATE resources SET status = ? WHERE id = ?');
    $stmt->execute([$status, $id]);
    $message = $status === 'archived' ? 'Resource archived.' : 'Resource restored.';
    json_response(true, ['id' => $id, 'status' => $status], $message);
}

// ---------------------------------------------------------------------------

function require_existing_id(array $input): int
{
    $id = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        json_response(false, null, 'A valid resource id is required.', 422);
    }
    $stmt = db()->prepare('SELECT 1 FROM resources WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    if (!$stmt->fetchColumn()) {
        json_response(false, null, 'Resource not found.', 404);
    }
    return $id;
}

/** Server-side validation; mirrors the rules in modules/resources/manage.js. */
function validate_resource(array $input): array
{
    $title = trim((string)($input['title'] ?? ''));
    $summary = trim((string)($input['summary'] ?? ''));
    $category = trim((string)($input['category'] ?? ''));
    $url = trim((string)($input['resource_url'] ?? ''));
    $content = trim((string)($input['content'] ?? ''));

    $len = static fn(string $s): int => mb_strlen($s);
    if ($len($title) < 3 || $len($title) > 150) {
        json_response(false, null, 'Title must be 3–150 characters.', 422);
    }
    if ($len($summary) < 10 || $len($summary) > 500) {
        json_response(false, null, 'Summary must be 10–500 characters.', 422);
    }
    if (!in_array($category, RESOURCE_CATEGORIES, true)) {
        json_response(false, null, 'Choose a valid category.', 422);
    }
    if ($url === '' && $content === '') {
        json_response(false, null, 'Provide a resource link, guide text, or both.', 422);
    }
    if ($url !== '' && !is_safe_url($url)) {
        json_response(false, null, 'The link must be a valid http:// or https:// URL (max 500 characters).', 422);
    }
    if ($len($content) > 20000) {
        json_response(false, null, 'Guide text is too long (max 20,000 characters).', 422);
    }

    return [
        'title' => $title,
        'summary' => $summary,
        'category' => $category,
        'resource_url' => $url === '' ? null : $url,
        'content' => $content === '' ? null : $content,
    ];
}

/** Only well-formed http/https URLs with a host; blocks javascript:, data:, file:, etc. */
function is_safe_url(string $url): bool
{
    if (strlen($url) > 500 || preg_match('/[\s<>"\']/', $url)) {
        return false;
    }
    if (filter_var($url, FILTER_VALIDATE_URL) === false) {
        return false;
    }
    $parts = parse_url($url);
    $scheme = strtolower((string)($parts['scheme'] ?? ''));
    return in_array($scheme, ['http', 'https'], true)
        && !empty($parts['host'])
        && !isset($parts['user']) && !isset($parts['pass']);
}

function normalize_row(array $row): array
{
    $row['id'] = (int)$row['id'];
    return $row;
}
