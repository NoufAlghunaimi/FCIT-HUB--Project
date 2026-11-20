# Team B3 — Polls & Feedback

**Section 2 | 4 students | Assigned folder:** `public/modules/feedback/`

> **Starter status:** The existing `index.html` is an **HTML/CSS layout only**, not a working backend. Develop the module features, API and database operations below.

## Goal

Collect one vote per account per poll and event feedback.

## Required views

1. Active polls and voting form
2. Poll result counts/percentages
3. Admin poll-management form and event feedback view

## Required functionality

1. Load polls/options from MariaDB; show only active/open polls for voting.
2. Save a student vote through Fetch and refresh result counts.
3. Prevent duplicate votes server-side via `UNIQUE(poll_id, user_id)` and block votes after closure.
4. Let **Admin only** create/edit/close polls using the existing `moderation.review` permission (not a new permission).
5. Save optional feedback for A2 events with rating 1–5 and an optional comment.
6. Display totals/percentages and a feedback list or summary.

## Team-owned database contract

- `polls(id, title, status, created_by, closes_at)`
- `poll_options(id, poll_id, label)`
- `poll_votes(id, poll_id, option_id, user_id, created_at)` + `UNIQUE(poll_id, user_id)`
- `event_feedback(id, event_id, user_id, rating, comments, created_at)`

**Proposed PHP API:** `public/api/polls.php` — **the team creates this file**; it is not supplied in the starter. Store the module schema/seed SQL under `database/` with a clear team-specific filename. Coordinate any changes to shared table/column names **before** integration.

## Shared permissions and ownership

- Vote: `polls.vote`; event feedback: `feedback.submit`.
- Poll create/edit/close: `moderation.review` (Admin only).

Every protected action must be checked **in PHP** using the instructor-provided session/permissions (not only by hiding buttons). Validate inputs on the server, use PDO prepared statements, protect modifying POST requests with CSRF and never trust user IDs sent by the browser.

## Integration with other teams

Uses shared `users.id` and A2 `events.id` for event feedback; seed fictional events until A2 is ready.

## Acceptance test

Student votes once; duplicate vote is rejected. Admin closes the poll; a new vote is rejected. Saved results remain after refresh.

## What to deliver

- Working responsive module page(s), JavaScript DOM interactions and at least one `fetch()`/JSON call to PHP.
- Functional MariaDB reads/writes with meaningful CRUD/Archive and search or filter.
- Your SQL schema and fictional seed/test records; a short list of **five test cases**.
- Update **this README** with actual implemented files, run/test instructions, integration details, and any known limitations before submitting.
- Code on your team branch/Pull Request and a short demonstration video. **One final submission; no intermediate milestones.**

## Authoritative instructions

- [Team B3 detailed assignment](../../../docs/Team_Briefs/Team_B3_Polls_Feedback.md)
- [General project specification](../../../docs/PROJECT_SPECIFICATION.md)
- [Use the shared Authentication system](../../../docs/students/USING_SHARED_AUTH.md)
- [Exact shared permissions](../../../docs/students/PERMISSIONS_MATRIX.md)

**Do not** modify `app/`, `config/`, `public/auth/`, `database/00_core.sql`, or `public/admin/accounts.php`. The instructor owns login, user accounts and role management. Use fictional demo accounts, not real university information.
