# Team A1 — Announcements

**Section 1 | 4 students | Assigned folder:** `public/modules/announcements/`

> **Starter status:** The existing `index.html` is an **HTML/CSS layout only**, not a working backend. Develop the module features, API and database operations below.

## Goal

Publish college announcements and help students discover approved updates.

## Required views

1. Announcement list with keyword/category filters
2. Announcement details
3. Publisher create/edit form

## Required functionality

1. List **published** announcements from MariaDB (newest first).
2. Filter by keyword and category; show the publisher and posting date.
3. Allow a Publisher/Admin to create announcements; new entries start as `pending`.
4. Allow authorized editing and archiving; archived items disappear from the public list.
5. Coordinate with B5 so only an Admin can move `pending` items to `published` or `archived`.

## Team-owned database contract

- `announcements(id, title, body, category, audience, status, created_by, created_at, updated_at)`

**Proposed PHP API:** `public/api/announcements.php` — **the team creates this file**; it is not supplied in the starter. Store the module schema/seed SQL under `database/` with a clear team-specific filename. Coordinate any changes to shared table/column names **before** integration.

## Shared permissions and ownership

- Publisher/Admin writes: `announcements.create` and `announcements.manage`.
- Published announcements may be read without a management permission.
- B5 Admin moderation: `moderation.review`.

Every protected action must be checked **in PHP** using the instructor-provided session/permissions (not only by hiding buttons). Validate inputs on the server, use PDO prepared statements, protect modifying POST requests with CSRF and never trust user IDs sent by the browser.

## Integration with other teams

Uses shared `users.id` as `created_by`; B5 updates moderation status in this same table.

## Acceptance test

A Publisher submits “Web Development Workshop” (pending). Admin/B5 publishes it. A student finds it using the Workshop filter; archiving hides it from the public list.

## What to deliver

- Working responsive module page(s), JavaScript DOM interactions and at least one `fetch()`/JSON call to PHP.
- Functional MariaDB reads/writes with meaningful CRUD/Archive and search or filter.
- Your SQL schema and fictional seed/test records; a short list of **five test cases**.
- Update **this README** with actual implemented files, run/test instructions, integration details, and any known limitations before submitting.
- Code on your team branch/Pull Request and a short demonstration video. **One final submission; no intermediate milestones.**

## Authoritative instructions

- [Team A1 detailed assignment](../../../docs/Team_Briefs/Team_A1_Announcements.md)
- [General project specification](../../../docs/PROJECT_SPECIFICATION.md)
- [Use the shared Authentication system](../../../docs/students/USING_SHARED_AUTH.md)
- [Exact shared permissions](../../../docs/students/PERMISSIONS_MATRIX.md)

**Do not** modify `app/`, `config/`, `public/auth/`, `database/00_core.sql`, or `public/admin/accounts.php`. The instructor owns login, user accounts and role management. Use fictional demo accounts, not real university information.
