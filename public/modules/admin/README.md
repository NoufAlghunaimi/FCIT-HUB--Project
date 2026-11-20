# Team B5 — Admin & Analytics

**Section 2 | 3 students | Assigned folder:** `public/modules/admin/`

> **Starter status:** The existing `index.html` is an **HTML/CSS layout only**, not a working backend. Develop the module features, API and database operations below.

## Goal

Build a dashboard of real counts, pending-content moderation and moderation notes.

## Required views

1. Admin dashboard with database-derived counters
2. Pending announcements/events review list
3. Moderation notes management

## Required functionality

1. Calculate counts from actual `announcements`, `events` and `event_registrations` records (use fictional seed data until integration).
2. Show pending A1 announcements and A2 events, with agreed states `pending`, `published`, `archived`.
3. Approve or archive these items by updating the **original A1/A2 tables**, not a duplicated content table.
4. Implement CRUD for your own `moderation_notes` records.
5. Protect dashboard and moderation actions with Admin-only shared permissions.
6. Show totals in simple cards or a basic chart; do not hard-code live statistics.

## Team-owned database contract

- `moderation_notes(id, admin_id, target_type, target_id, note, created_at, updated_at)`

**Proposed PHP API:** `public/api/admin.php` — **the team creates this file**; it is not supplied in the starter. Store the module schema/seed SQL under `database/` with a clear team-specific filename. Coordinate any changes to shared table/column names **before** integration.

## Shared permissions and ownership

- Dashboard: `admin.view`.
- Moderation actions and notes: `moderation.review` (Admin only).
- Do **not** implement user accounts, roles, password changes or `users.manage`; the instructor owns `public/admin/accounts.php`.

Every protected action must be checked **in PHP** using the instructor-provided session/permissions (not only by hiding buttons). Validate inputs on the server, use PDO prepared statements, protect modifying POST requests with CSRF and never trust user IDs sent by the browser.

## Integration with other teams

Reads A1 `announcements`, A2 `events` and B1 `event_registrations`; B5 only owns `moderation_notes` (plus authorized A1/A2 status updates).

## Acceptance test

Admin publishes a pending event. The public event list shows it and the pending counter falls. Admin creates and later edits a moderation note.

## What to deliver

- Working responsive module page(s), JavaScript DOM interactions and at least one `fetch()`/JSON call to PHP.
- Functional MariaDB reads/writes with meaningful CRUD/Archive and search or filter.
- Your SQL schema and fictional seed/test records; a short list of **five test cases**.
- Update **this README** with actual implemented files, run/test instructions, integration details, and any known limitations before submitting.
- Code on your team branch/Pull Request and a short demonstration video. **One final submission; no intermediate milestones.**

## Authoritative instructions

- [Team B5 detailed assignment](../../../docs/Team_Briefs/Team_B5_Admin_Analytics.md)
- [General project specification](../../../docs/PROJECT_SPECIFICATION.md)
- [Use the shared Authentication system](../../../docs/students/USING_SHARED_AUTH.md)
- [Exact shared permissions](../../../docs/students/PERMISSIONS_MATRIX.md)

**Do not** modify `app/`, `config/`, `public/auth/`, `database/00_core.sql`, or `public/admin/accounts.php`. The instructor owns login, user accounts and role management. Use fictional demo accounts, not real university information.
