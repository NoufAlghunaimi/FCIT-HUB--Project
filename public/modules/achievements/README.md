# Team B4 — Student Achievements

**Section 2 | 4 students | Assigned folder:** `public/modules/achievements/`

> **Starter status:** The existing `index.html` is an **HTML/CSS layout only**, not a working backend. Develop the module features, API and database operations below.

## Goal

Publish approved student accomplishments, with proof URLs.

## Required views

1. Approved achievements gallery
2. Achievement submission/edit form
3. Admin pending-achievements review list

## Required functionality

1. Show approved/published achievements only in the public gallery.
2. Allow Student to submit an achievement with title, type, description and optional evidence link.
3. Save author from session as `student_id`; do not create another student table.
4. Allow only the author to edit a still-pending achievement.
5. Allow an Admin reviewer to approve, reject or archive records using a server-side permission check.
6. Filter approved achievements by `achievement_type`.

## Team-owned database contract

- `achievements(id, student_id, title, achievement_type, description, result_label, evidence_url, status, created_at, reviewed_by)`

**Proposed PHP API:** `public/api/achievements.php` — **the team creates this file**; it is not supplied in the starter. Store the module schema/seed SQL under `database/` with a clear team-specific filename. Coordinate any changes to shared table/column names **before** integration.

## Shared permissions and ownership

- Submission: `achievements.submit`.
- Moderation: `moderation.review` (Admin only).
- Authors may edit only their own pending entries; verify `student_id` on the server.

Every protected action must be checked **in PHP** using the instructor-provided session/permissions (not only by hiding buttons). Validate inputs on the server, use PDO prepared statements, protect modifying POST requests with CSRF and never trust user IDs sent by the browser.

## Integration with other teams

`achievements.student_id` and `reviewed_by` refer to shared `users.id`. Evidence URLs only; file uploads are out of scope.

## Acceptance test

Student submits a hackathon achievement; it remains pending until an Admin approves it, then appears in the approved gallery.

## What to deliver

- Working responsive module page(s), JavaScript DOM interactions and at least one `fetch()`/JSON call to PHP.
- Functional MariaDB reads/writes with meaningful CRUD/Archive and search or filter.
- Your SQL schema and fictional seed/test records; a short list of **five test cases**.
- Update **this README** with actual implemented files, run/test instructions, integration details, and any known limitations before submitting.
- Code on your team branch/Pull Request and a short demonstration video. **One final submission; no intermediate milestones.**

## Authoritative instructions

- [Team B4 detailed assignment](../../../docs/Team_Briefs/Team_B4_Student_Achievements.md)
- [General project specification](../../../docs/PROJECT_SPECIFICATION.md)
- [Use the shared Authentication system](../../../docs/students/USING_SHARED_AUTH.md)
- [Exact shared permissions](../../../docs/students/PERMISSIONS_MATRIX.md)

**Do not** modify `app/`, `config/`, `public/auth/`, `database/00_core.sql`, or `public/admin/accounts.php`. The instructor owns login, user accounts and role management. Use fictional demo accounts, not real university information.
