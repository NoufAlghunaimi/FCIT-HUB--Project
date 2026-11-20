# Team B2 — Student Q&A

**Section 2 | 4 students | Assigned folder:** `public/modules/questions/`

> **Starter status:** The existing `index.html` is an **HTML/CSS layout only**, not a working backend. Develop the module features, API and database operations below.

## Goal

Support student questions, saved answers and clear question status.

## Required views

1. Question list with search and categories
2. Question details with answers
3. Ask/Edit Question form

## Required functionality

1. Load and filter saved questions by keyword/category/status.
2. Allow a logged-in user to submit a validated question.
3. Display saved answers on each question’s details page.
4. Add an answer using Fetch/JSON and show it without a full-page reload.
5. Allow only the question author (or Admin) to edit/close her question.
6. Allow only an answer author (or Admin) to archive/remove that answer.

## Team-owned database contract

- `questions(id, title, body, category, user_id, status, created_at, updated_at)`
- `answers(id, question_id, user_id, body, created_at)`

**Proposed PHP API:** `public/api/questions.php` — **the team creates this file**; it is not supplied in the starter. Store the module schema/seed SQL under `database/` with a clear team-specific filename. Coordinate any changes to shared table/column names **before** integration.

## Shared permissions and ownership

- Question creation: `questions.create`.
- Answers use an authenticated user (`require_login()`); there is no `answers.create` permission in the shared core.
- Edit/close/delete operations must check ownership in SQL/session, or Admin access.

Every protected action must be checked **in PHP** using the instructor-provided session/permissions (not only by hiding buttons). Validate inputs on the server, use PDO prepared statements, protect modifying POST requests with CSRF and never trust user IDs sent by the browser.

## Integration with other teams

Uses shared `users.id`; no live chat or private messaging.

## Acceptance test

Student A asks a question. Student B replies. The answer remains after Refresh. Student A closes the question; Student B cannot edit Student A’s question.

## What to deliver

- Working responsive module page(s), JavaScript DOM interactions and at least one `fetch()`/JSON call to PHP.
- Functional MariaDB reads/writes with meaningful CRUD/Archive and search or filter.
- Your SQL schema and fictional seed/test records; a short list of **five test cases**.
- Update **this README** with actual implemented files, run/test instructions, integration details, and any known limitations before submitting.
- Code on your team branch/Pull Request and a short demonstration video. **One final submission; no intermediate milestones.**

## Authoritative instructions

- [Team B2 detailed assignment](../../../docs/Team_Briefs/Team_B2_Student_Q&A.md)
- [General project specification](../../../docs/PROJECT_SPECIFICATION.md)
- [Use the shared Authentication system](../../../docs/students/USING_SHARED_AUTH.md)
- [Exact shared permissions](../../../docs/students/PERMISSIONS_MATRIX.md)

**Do not** modify `app/`, `config/`, `public/auth/`, `database/00_core.sql`, or `public/admin/accounts.php`. The instructor owns login, user accounts and role management. Use fictional demo accounts, not real university information.
