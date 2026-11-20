# FCIT Student Hub — Team A1: Announcements

**Section:** 1 · **Team size:** 4 students · **Role:** Publishing important updates to the FCIT student community

**Objective:** A student can discover a department announcement by type; an authorized publisher can create, edit, and archive announcements.

## Required pages
1. Announcement list with category and keyword filters.
2. Announcement details page.
3. Publisher form for adding and editing an announcement.

## Step-by-step tasks
1. Show announcements from the database, newest first.
2. Search by title/keyword and filter by category (general, academic, workshop, opportunity).
3. Create a new announcement using a form with required fields; save new items as `pending` until an Admin approves them.
4. Edit an existing announcement and save changes in the database.
5. Archive an announcement (soft delete); archived announcements must disappear from the public list.
6. Provide a working detail page and show the publisher/posted date.

## Technical contract

- **Module endpoint:** `/api/announcements.php`.
- **Database tables:** `announcements(id, title, body, category, audience, status, created_by, created_at, updated_at)`.
- **Integration:** Shared users.id (created_by); Team B5 reviews `pending` items and updates their status to `published` or `archived`. Public list shows published items only.
- Implement a responsive UI, client-side validation, PHP+MariaDB CRUD, at least one `fetch()`/JSON interaction, and meaningful search/filter.
- Validate on the server, use PDO prepared statements, and check roles for management actions.
- Document seed data and five test cases.

## Acceptance demonstration

Publisher submits “Web Development Workshop” as pending; Team B5 approves it; only then does it appear publicly. A student filters by Workshop and sees the item. Archiving removes it from public listing.

## Optional only after core functionality

Target announcements by audience; pinned announcements.

## Common project rules

Work inside your team folder and feature branch. Match the shared SQL/API conventions in the main project specification. Use demo accounts/data only. The provided HTML/CSS placeholder is not a complete module. Build and demonstrate working PHP and MariaDB features.

## Shared Authentication — Instructor Provided

You **must not implement login, user registration, password management or role tables**. Use the common PHP bootstrap and `require_login()` / `require_permission()` as documented in `docs/students/USING_SHARED_AUTH.md`. Your backend PHP module should live inside `public/modules/` and its own APIs under `public/api/`, and must use shared `users.id`. Use fictional demo accounts generated locally by the instructor-provided script, or privately supplied credentials if using an instructor-hosted shared server. Roles and permissions are enforced on the server, not by hiding frontend buttons.
