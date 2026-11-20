# Team B1 — Event Registration

**Section 2 | 4 students | Assigned folder:** `public/modules/registrations/`

> **Starter status:** The existing `index.html` is an **HTML/CSS layout only**, not a working backend. Develop the module features, API and database operations below.

## Goal

Allow demo students to register for published events, see and cancel their registrations.

## Required views

1. Register action for a selected event
2. My Registrations list
3. Organizer attendee list

## Required functionality

1. Load eligible published events from A2 by their `events.id`.
2. Save each user’s registration using the authenticated `users.id` from the PHP session.
3. Reject duplicate **active** registrations; enforce `UNIQUE(event_id, user_id)` in the database.
4. Cancel by changing status to `cancelled`; re-register by reactivating the existing row instead of inserting a new one.
5. Show the student only her own registrations; provide a permission-checked attendee view for organizers.

## Team-owned database contract

- `event_registrations(id, event_id, user_id, status, registered_at, updated_at)`
- `UNIQUE(event_id, user_id)`

**Proposed PHP API:** `public/api/registrations.php` — **the team creates this file**; it is not supplied in the starter. Store the module schema/seed SQL under `database/` with a clear team-specific filename. Coordinate any changes to shared table/column names **before** integration.

## Shared permissions and ownership

- Registration: `events.register` and check the record belongs to the logged-in user.
- Organizer attendee view: `events.manage` (Publisher/Admin).

Every protected action must be checked **in PHP** using the instructor-provided session/permissions (not only by hiding buttons). Validate inputs on the server, use PDO prepared statements, protect modifying POST requests with CSRF and never trust user IDs sent by the browser.

## Integration with other teams

References A2 `events.id` and common `users.id`. Use coordinated synthetic event rows until A2’s endpoint is ready.

## Acceptance test

A Student registers, sees the event in My Registrations, cancels, re-registers, and still has just **one** registration row for that event.

## What to deliver

- Working responsive module page(s), JavaScript DOM interactions and at least one `fetch()`/JSON call to PHP.
- Functional MariaDB reads/writes with meaningful CRUD/Archive and search or filter.
- Your SQL schema and fictional seed/test records; a short list of **five test cases**.
- Update **this README** with actual implemented files, run/test instructions, integration details, and any known limitations before submitting.
- Code on your team branch/Pull Request and a short demonstration video. **One final submission; no intermediate milestones.**

## Authoritative instructions

- [Team B1 detailed assignment](../../../docs/Team_Briefs/Team_B1_Event_Registration.md)
- [General project specification](../../../docs/PROJECT_SPECIFICATION.md)
- [Use the shared Authentication system](../../../docs/students/USING_SHARED_AUTH.md)
- [Exact shared permissions](../../../docs/students/PERMISSIONS_MATRIX.md)

**Do not** modify `app/`, `config/`, `public/auth/`, `database/00_core.sql`, or `public/admin/accounts.php`. The instructor owns login, user accounts and role management. Use fictional demo accounts, not real university information.
