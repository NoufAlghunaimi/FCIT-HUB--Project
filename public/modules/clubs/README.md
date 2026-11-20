# Team A3 — Student Clubs

**Section 1 | 4 students | Assigned folder:** `public/modules/clubs/`

> **Starter status:** The existing `index.html` is an **HTML/CSS layout only**, not a working backend. Develop the module features, API and database operations below.

## Goal

Create a directory of clubs, profiles and coordinator-owned posts.

## Required views

1. Searchable club directory
2. Club profile with its posts
3. Coordinator management view for the assigned club

## Required functionality

1. List clubs and show individual profiles; search by club name and focus/category.
2. Create/update a demonstration club and posts with valid fields.
3. Load each club’s posts from `club_posts` by `club_id`.
4. Allow edits/archiving only for the coordinator assigned to the club (or Admin).
5. Load the actual `clubs.owner_user_id` from the database before checking ownership; never trust browser-provided owner IDs.

## Team-owned database contract

- `clubs(id, name, description, category, contact_url, status, owner_user_id, created_at)`
- `club_posts(id, club_id, author_user_id, title, body, status, created_at)`

**Proposed PHP API:** `public/api/clubs.php` — **the team creates this file**; it is not supplied in the starter. Store the module schema/seed SQL under `database/` with a clear team-specific filename. Coordinate any changes to shared table/column names **before** integration.

## Shared permissions and ownership

- Club coordinator: `clubs.manage_own` / `clubs.posts.create` **plus ownership check**.
- Admin can manage any club; student readers can browse published/active clubs.

Every protected action must be checked **in PHP** using the instructor-provided session/permissions (not only by hiding buttons). Validate inputs on the server, use PDO prepared statements, protect modifying POST requests with CSRF and never trust user IDs sent by the browser.

## Integration with other teams

Uses shared `users.id` for owner and author; optional `events.club_id` may refer to `clubs.id` when A2 integrates.

## Acceptance test

A Club Coordinator updates only her “Programming Club” profile and creates a post; another coordinator is denied editing that club.

## What to deliver

- Working responsive module page(s), JavaScript DOM interactions and at least one `fetch()`/JSON call to PHP.
- Functional MariaDB reads/writes with meaningful CRUD/Archive and search or filter.
- Your SQL schema and fictional seed/test records; a short list of **five test cases**.
- Update **this README** with actual implemented files, run/test instructions, integration details, and any known limitations before submitting.
- Code on your team branch/Pull Request and a short demonstration video. **One final submission; no intermediate milestones.**

## Authoritative instructions

- [Team A3 detailed assignment](../../../docs/Team_Briefs/Team_A3_Student_Clubs.md)
- [General project specification](../../../docs/PROJECT_SPECIFICATION.md)
- [Use the shared Authentication system](../../../docs/students/USING_SHARED_AUTH.md)
- [Exact shared permissions](../../../docs/students/PERMISSIONS_MATRIX.md)

**Do not** modify `app/`, `config/`, `public/auth/`, `database/00_core.sql`, or `public/admin/accounts.php`. The instructor owns login, user accounts and role management. Use fictional demo accounts, not real university information.
