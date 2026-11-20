# FCIT Student Hub — Team B1: Event Registration

**Section:** 2 · **Team size:** 4 students · **Role:** Record and track students’ registrations for FCIT events

**Objective:** A student registers for an event, sees their registration, and can cancel; an organizer can view attendees.

## Required pages
1. Registration action on event detail.
2. My registrations list.
3. Organizer attendee list.

## Step-by-step tasks
1. Read a list of events using the agreed Team A2 event IDs.
2. Register a demo student for a selected event and save a record.
3. Prevent duplicate active registration for the same student/event.
4. Show My Registrations using stored database records.
5. Cancel a registration by updating its status to `cancelled`. If the student registers again, reactivate that same record rather than inserting a duplicate (`UNIQUE(event_id, user_id)`).
6. Display an organizer view showing attendee counts and names from demo accounts.

## Technical contract

- **Module endpoint:** `/api/registrations.php`.
- **Database tables:** `event_registrations(id, event_id, user_id, status, registered_at, updated_at), UNIQUE(event_id, user_id)`.
- **Integration:** Requires events.id (A2) and users.id (common). Use seed data until A2 is ready.
- Implement a responsive UI, client-side validation, PHP+MariaDB CRUD, at least one `fetch()`/JSON interaction, and meaningful search/filter.
- Validate on the server, use PDO prepared statements, and check roles for management actions.
- Document seed data and five test cases.

## Acceptance demonstration

A student registers for the Cybersecurity Workshop. It appears in My Registrations, and the organizer count increases. A repeated click does not create a duplicate.

## Optional only after core functionality

Capacity limits and a waiting list after the core feature works.

## Common project rules

Work inside your team folder and feature branch. Match the shared SQL/API conventions in the main project specification. Use demo accounts/data only. The provided HTML/CSS placeholder is not a complete module. Build and demonstrate working PHP and MariaDB features.

## Shared Authentication — Instructor Provided

You **must not implement login, user registration, password management or role tables**. Use the common PHP bootstrap and `require_login()` / `require_permission()` as documented in `docs/students/USING_SHARED_AUTH.md`. Your backend PHP module should live inside `public/modules/` and its own APIs under `public/api/`, and must use shared `users.id`. Use fictional demo accounts generated locally by the instructor-provided script, or privately supplied credentials if using an instructor-hosted shared server. Roles and permissions are enforced on the server, not by hiding frontend buttons.
