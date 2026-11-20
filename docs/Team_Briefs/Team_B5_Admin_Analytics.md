# FCIT Student Hub — Team B5: Admin & Analytics

**Section:** 2 · **Team size:** 3 students · **Role:** Give the platform administration a small moderation workflow and a reliable activity dashboard

**Objective:** An admin reviews selected content, records moderation notes, and sees summary metrics drawn from the shared database.

## Required pages
1. Admin overview/dashboard.
2. Pending announcements and events moderation list.
3. Moderation notes management.

## Step-by-step tasks
1. Display counts from real database tables (at minimum announcements, events, registrations).
2. List pending announcements and events using the shared states `pending`, `published` and `archived` agreed with A1 and A2.
3. Approve or archive an announcement and event; changes must persist in the originating tables.
4. Create, read, edit, and remove admin moderation notes (team-owned table).
5. Protect admin endpoints using the shared demo admin session/role checks.
6. Show counts as simple cards or a basic chart; never hard-code live counters.

## Technical contract

- **Module endpoint:** `/api/admin.php`.
- **Database tables:** `moderation_notes(id, admin_id, target_type, target_id, note, created_at, updated_at)`.
- **Integration:** Read-only analytics and status updates on A1 announcements, A2 events, B1 event_registrations. Seed tables until others finish.
- Implement a responsive UI, client-side validation, PHP+MariaDB CRUD, at least one `fetch()`/JSON interaction, and meaningful search/filter.
- Validate on the server, use PDO prepared statements, and check roles for management actions.
- Document seed data and five test cases.

## Acceptance demonstration

An admin approves a pending event. The event becomes visible to students, and the pending counter decreases after refresh. A moderation note is stored and can be edited.

## Optional only after core functionality

Additional metrics for approved achievements and Q&A activity.

## Common project rules

Work inside your team folder and feature branch. Match the shared SQL/API conventions in the main project specification. Use demo accounts/data only. The provided HTML/CSS placeholder is not a complete module. Build and demonstrate working PHP and MariaDB features.

## Shared Authentication — Instructor Provided

You **must not implement login, user registration, password management or role tables**. Use the common PHP bootstrap and `require_login()` / `require_permission()` as documented in `docs/students/USING_SHARED_AUTH.md`. Your backend PHP module should live inside `public/modules/` and its own APIs under `public/api/`, and must use shared `users.id`. Use fictional demo accounts generated locally by the instructor-provided script, or privately supplied credentials if using an instructor-hosted shared server. Roles and permissions are enforced on the server, not by hiding frontend buttons.

**B5 specifically:** your responsibility is **Admin Dashboard & Analytics**, moderation status and moderation notes. **Do not build the accounts/password/role management interface** — it is instructor-owned in `public/admin/accounts.php`.
