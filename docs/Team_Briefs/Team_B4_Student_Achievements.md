# FCIT Student Hub — Team B4: Student Achievements

**Section:** 2 · **Team size:** 4 students · **Role:** Celebrate verified student accomplishments and project showcases

**Objective:** A student submits an achievement; an authorized reviewer approves it before it appears publicly.

## Required pages
1. Published achievements gallery.
2. Submit / edit achievement form.
3. Reviewer list for pending achievements.

## Step-by-step tasks
1. Display only approved/published achievements from the database.
2. Submit an achievement with title, category, description, and optional evidence link.
3. Let the author edit a pending entry.
4. Show submitted entries in a reviewer queue.
5. Approve/reject/archive entries with a server-side role check.
6. Filter the public gallery by category (competition, project, research, volunteering).

## Technical contract

- **Module endpoint:** `/api/achievements.php`.
- **Database tables:** `achievements(id, student_id, title, achievement_type, description, result_label, evidence_url, status, created_at, reviewed_by)`.
- **Integration:** `achievements.student_id` references the common demo `users.id` (it is not a new students table). Store evidence URLs only; file upload is out of scope.
- Implement a responsive UI, client-side validation, PHP+MariaDB CRUD, at least one `fetch()`/JSON interaction, and meaningful search/filter.
- Validate on the server, use PDO prepared statements, and check roles for management actions.
- Document seed data and five test cases.

## Acceptance demonstration

A student submits a hackathon achievement. It remains pending until approved by a demo reviewer. Only after approval does it appear in the public gallery.

## Optional only after core functionality

Student spotlight details page and approved achievement counts.

## Common project rules

Work inside your team folder and feature branch. Match the shared SQL/API conventions in the main project specification. Use demo accounts/data only. The provided HTML/CSS placeholder is not a complete module. Build and demonstrate working PHP and MariaDB features.

## Shared Authentication — Instructor Provided

You **must not implement login, user registration, password management or role tables**. Use the common PHP bootstrap and `require_login()` / `require_permission()` as documented in `docs/students/USING_SHARED_AUTH.md`. Your backend PHP module should live inside `public/modules/` and its own APIs under `public/api/`, and must use shared `users.id`. Use fictional demo accounts generated locally by the instructor-provided script, or privately supplied credentials if using an instructor-hosted shared server. Roles and permissions are enforced on the server, not by hiding frontend buttons.
