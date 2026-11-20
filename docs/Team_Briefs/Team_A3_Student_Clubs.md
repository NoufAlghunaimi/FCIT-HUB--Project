# FCIT Student Hub — Team A3: Student Clubs

**Section:** 1 · **Team size:** 4 students · **Role:** Introduce student clubs and their activities

**Objective:** A student can discover clubs and read their updates; a club coordinator can update its own club profile and posts.

## Required pages
1. Club directory.
2. Club profile/detail page.
3. Coordinator management of club information and posts.

## Step-by-step tasks
1. List clubs and open individual club profiles.
2. Search/filter by the club name and focus area.
3. Create and update a demo club profile or club announcement with validation.
4. Read posts attached to the selected club.
5. Edit and archive a club post only for the coordinator's own club (or as Admin); verify ownership by `clubs.owner_user_id` in the database, not by an ID sent from the browser.
6. Optionally show events from Team A2 using club_id when integrated.

## Technical contract

- **Module endpoint:** `/api/clubs.php`.
- **Database tables:** `clubs(id, name, description, category, contact_url, status, owner_user_id, created_at); club_posts(id, club_id, author_user_id, title, body, status, created_at)`.
- **Integration:** Team A2 has optional events.club_id. Do not duplicate the Events table.
- Implement a responsive UI, client-side validation, PHP+MariaDB CRUD, at least one `fetch()`/JSON interaction, and meaningful search/filter.
- Validate on the server, use PDO prepared statements, and check roles for management actions.
- Document seed data and five test cases.

## Acceptance demonstration

The “Programming Club” profile contains an introduction and a coordinator-posted update about a preparation session. The student can filter clubs by programming.

## Optional only after core functionality

Club banner images using approved URLs; club membership interest form.

## Common project rules

Work inside your team folder and feature branch. Match the shared SQL/API conventions in the main project specification. Use demo accounts/data only. The provided HTML/CSS placeholder is not a complete module. Build and demonstrate working PHP and MariaDB features.

## Shared Authentication — Instructor Provided

You **must not implement login, user registration, password management or role tables**. Use the common PHP bootstrap and `require_login()` / `require_permission()` as documented in `docs/students/USING_SHARED_AUTH.md`. Your backend PHP module should live inside `public/modules/` and its own APIs under `public/api/`, and must use shared `users.id`. Use fictional demo accounts generated locally by the instructor-provided script, or privately supplied credentials if using an instructor-hosted shared server. Roles and permissions are enforced on the server, not by hiding frontend buttons.
