# Team A2 — Events & Calendar

**Section 1 | 4 students | Assigned folder:** `public/modules/events/`

> **Starter status:** The existing `index.html` is an **HTML/CSS layout only**, not a working backend. Develop the module features, API and database operations below.

## Goal

Display college events and manage a simple event calendar.

## Required views

1. Upcoming events list and date-grouped calendar
2. Event details
3. Publisher create/edit/archive form

## Required functionality

1. List **published** events from MariaDB with correct dates/times.
2. Show a simple calendar or date-grouped list and filter by date/type.
3. Allow Publisher/Admin to create events with title, schedule, location and optional capacity; new entries are `pending`.
4. Edit and archive events with server-side validation.
5. Keep stable `events.id` values for B1; link optional `events.club_id` to A3 only when agreed.

## Team-owned database contract

- `events(id, title, description, event_type, start_at, end_at, location, capacity, club_id, status, created_by)`

**Proposed PHP API:** `public/api/events.php` — **the team creates this file**; it is not supplied in the starter. Store the module schema/seed SQL under `database/` with a clear team-specific filename. Coordinate any changes to shared table/column names **before** integration.

## Shared permissions and ownership

- Publisher/Admin writes: `events.create` and `events.manage`.
- Public list shows only `published` events.
- B5 Admin approval uses `moderation.review`.

Every protected action must be checked **in PHP** using the instructor-provided session/permissions (not only by hiding buttons). Validate inputs on the server, use PDO prepared statements, protect modifying POST requests with CSRF and never trust user IDs sent by the browser.

## Integration with other teams

B1 references `events.id` for registrations; B5 handles pending-event moderation; A3 may supply `clubs.id` for optional club linkage.

## Acceptance test

Publisher submits “Cybersecurity Workshop” (pending). Admin/B5 publishes it. A student finds it on the calendar and B1 registers using its `events.id`.

## What to deliver

- Working responsive module page(s), JavaScript DOM interactions and at least one `fetch()`/JSON call to PHP.
- Functional MariaDB reads/writes with meaningful CRUD/Archive and search or filter.
- Your SQL schema and fictional seed/test records; a short list of **five test cases**.
- Update **this README** with actual implemented files, run/test instructions, integration details, and any known limitations before submitting.
- Code on your team branch/Pull Request and a short demonstration video. **One final submission; no intermediate milestones.**

## Authoritative instructions

- [Team A2 detailed assignment](../../../docs/Team_Briefs/Team_A2_Events_Calendar.md)
- [General project specification](../../../docs/PROJECT_SPECIFICATION.md)
- [Use the shared Authentication system](../../../docs/students/USING_SHARED_AUTH.md)
- [Exact shared permissions](../../../docs/students/PERMISSIONS_MATRIX.md)

**Do not** modify `app/`, `config/`, `public/auth/`, `database/00_core.sql`, or `public/admin/accounts.php`. The instructor owns login, user accounts and role management. Use fictional demo accounts, not real university information.
