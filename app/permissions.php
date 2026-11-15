<?php
declare(strict_types=1);

/**
 * Shared permission contract. Every team uses permission NAMES rather than
 * implementing its own role string checks. Never trust client-side roles.
 */
function permission_matrix(): array
{
    return [
        'student' => [
            'events.register', 'questions.create', 'polls.vote',
            'feedback.submit', 'achievements.submit',
        ],
        'club_coordinator' => [
            'events.register', 'questions.create', 'polls.vote',
            'feedback.submit', 'achievements.submit',
            'clubs.manage_own', 'clubs.posts.create', 'events.propose',
        ],
        'publisher' => [
            'events.register', 'questions.create', 'polls.vote',
            'feedback.submit', 'achievements.submit',
            'announcements.create', 'announcements.manage',
            'events.create', 'events.manage',
            'opportunities.create', 'opportunities.manage',
            'resources.create', 'resources.manage',
        ],
        'admin' => ['*'],
    ];
}

function has_permission(?array $user, string $permission): bool
{
    if (!$user) return false;
    $matrix = permission_matrix();
    foreach ($user['roles'] ?? [] as $role) {
        $allowed = $matrix[$role] ?? [];
        if (in_array('*', $allowed, true) || in_array($permission, $allowed, true)) return true;
    }
    return false;
}

function require_permission(string $permission, bool $json = false): array
{
    $user = require_login($json);
    if (!has_permission($user, $permission)) {
        if ($json) json_response(false, null, 'Forbidden: insufficient permission.', 403);
        http_response_code(403);
        exit('403 Forbidden: you do not have permission to access this resource.');
    }
    return $user;
}

/** Check both a permission and the resource's owner, never only the role. */
function require_owner_or_admin(int $ownerUserId, string $permission, bool $json = false): array
{
    $user = require_permission($permission, $json);
    if ((int)$user['id'] !== $ownerUserId && !has_permission($user, 'users.manage')) {
        if ($json) json_response(false, null, 'Forbidden: this resource belongs to another user.', 403);
        http_response_code(403);
        exit('403 Forbidden: you can manage only your own resources.');
    }
    return $user;
}
