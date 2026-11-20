# Shared Roles and Permissions — CPIT405

This file defines the exact permission strings implemented in `app/permissions.php`. Students must **not invent different role names** in their module backend. A user can hold multiple roles; permissions are the union of their roles.

| Permission | Student | Club Coordinator | Publisher | Admin |
|---|:---:|:---:|:---:|:---:|
| `events.register` | ✓ | ✓ | ✓ | ✓ |
| `questions.create` | ✓ | ✓ | ✓ | ✓ |
| `polls.vote` | ✓ | ✓ | ✓ | ✓ |
| `feedback.submit` | ✓ | ✓ | ✓ | ✓ |
| `achievements.submit` | ✓ | ✓ | ✓ | ✓ |
| `clubs.manage_own` | — | ✓* | — | ✓ |
| `clubs.posts.create` | — | ✓* | — | ✓ |
| `events.propose` | — | ✓ | — | ✓ |
| `announcements.create`, `announcements.manage` | — | — | ✓ | ✓ |
| `events.create`, `events.manage` | — | — | ✓ | ✓ |
| `opportunities.create`, `opportunities.manage` | — | — | ✓ | ✓ |
| `resources.create`, `resources.manage` | — | — | ✓ | ✓ |
| `users.manage` (includes Admin Accounts) | — | — | — | ✓ |
| `admin.view`, `moderation.review` | — | — | — | ✓ |

**Additional server-side checks:** The values `users.manage`, `admin.view`, and `moderation.review` are granted only by the Admin wildcard role. The `*` next to own-club actions means **ownership must be verified with database data**, not with the role alone.

## Example protected page

```php
require_once __DIR__ . '/../../../app/bootstrap.php';
$user = require_permission('announcements.create');
```

## Role-specific team guidance

- A1 Announcements — Publisher create/modify; Guest/Student may read only published announcements.
- A2 Events — Publisher manages events; Student registers via B1.
- A3 Clubs — Club Coordinator manages **own** club only; Admin can manage all.
- A4 Opportunities — Publisher creates and archives.
- A5 Resources — Publisher creates and manages.
- B1 Registration — Any logged-in Student role; check that students can only manage their own registration.
- B2 Q&A — Logged-in users can ask; moderator controls publication.
- B3 Polls & Feedback — Students vote (`polls.vote`) and submit event feedback (`feedback.submit`). Admin manages polls with the existing `moderation.review` permission. Prevent duplicate votes on the server.
- B4 Achievements — Logged-in users submit (`achievements.submit`); only Admin reviewers using `moderation.review` approve or reject before public display.
- B5 Analytics — Admin-only access to administrative statistics and moderation. **Login and account management are instructor-provided**.
