# FCIT Student Hub — Team B3: Polls & Feedback

**Section:** 2 · **Team size:** 4 students · **Role:** Gather student opinions and collect feedback after events

**Objective:** Students vote once in a poll and view results; organizers publish polls and collect event feedback.

## Required pages
1. Active polls list and a voting form.
2. Results view with counts/percentages.
3. Admin form to manage polls and view feedback.

## Step-by-step tasks
1. Display a poll and its choices from the database.
2. Let a demo student vote; save and refresh the results using AJAX.
3. Prevent voting more than once per account per poll on the server.
4. Create/edit/close a poll using a simple Admin form, protected by the existing `moderation.review` permission. Do not invent a new `polls.manage` permission.
5. Submit feedback for a seeded event using a 1–5 rating and optional text.
6. Show the results as counts/percentages and a feedback list or summary.

## Technical contract

- **Module endpoint:** `/api/polls.php`.
- **Database tables:** `polls(id, title, status, created_by, closes_at); poll_options(id, poll_id, label); poll_votes(id, poll_id, option_id, user_id, created_at), UNIQUE(poll_id, user_id); event_feedback(id, event_id, user_id, rating, comments, created_at)`.
- **Integration:** Uses users.id and optional events.id (A2); seed sample events initially.
- Implement a responsive UI, client-side validation, PHP+MariaDB CRUD, at least one `fetch()`/JSON interaction, and meaningful search/filter.
- Validate on the server, use PDO prepared statements, and check roles for management actions.
- Document seed data and five test cases.

## Acceptance demonstration

A student votes in a poll. The results change and remain after refresh. A second vote is rejected. A demo Admin closes the poll and new votes are blocked.

## Optional only after core functionality

Small visualization chart using plain CSS; prevent duplicate event feedback.

## Common project rules

Work inside your team folder and feature branch. Match the shared SQL/API conventions in the main project specification. Use demo accounts/data only. The provided HTML/CSS placeholder is not a complete module. Build and demonstrate working PHP and MariaDB features.

## Shared Authentication — Instructor Provided

You **must not implement login, user registration, password management or role tables**. Use the common PHP bootstrap and `require_login()` / `require_permission()` as documented in `docs/students/USING_SHARED_AUTH.md`. Your backend PHP module should live inside `public/modules/` and its own APIs under `public/api/`, and must use shared `users.id`. Use fictional demo accounts generated locally by the instructor-provided script, or privately supplied credentials if using an instructor-hosted shared server. Roles and permissions are enforced on the server, not by hiding frontend buttons.
