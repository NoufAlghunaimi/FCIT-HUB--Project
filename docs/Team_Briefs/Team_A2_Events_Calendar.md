# FCIT Student Hub — Team A2: Events & Calendar

**Section:** 1 · **Team size:** 4 students · **Role:** A searchable calendar of college events and workshops

**Objective:** Students see what is happening and when; publishers can manage a calendar of events that other modules can reference.

## Required pages
1. Upcoming events list and simple monthly/list calendar.
2. Event details page.
3. Event management form (create/edit/archive).

## Step-by-step tasks
1. Read future events from the database and show dates/times.
2. Display the event list and a simple calendar-like date grouping or calendar grid.
3. Filter by event type and date (no external calendar library required).
4. Create an event with title, dates, location, and optional capacity; start new events with `pending` status until Admin approval.
5. Edit event information and archive cancelled/completed entries.
6. Expose stable event IDs for B1 event registration.

## Technical contract

- **Module endpoint:** `/api/events.php`.
- **Database tables:** `events(id, title, description, event_type, start_at, end_at, location, capacity, club_id, status, created_by)`.
- **Integration:** Team B1 uses events.id only for approved/published events; Team B5 approves pending events. Team A3 may supply optional clubs.id. Use pre-seeded IDs before integration.
- Implement a responsive UI, client-side validation, PHP+MariaDB CRUD, at least one `fetch()`/JSON interaction, and meaningful search/filter.
- Validate on the server, use PDO prepared statements, and check roles for management actions.
- Document seed data and five test cases.

## Acceptance demonstration

A committee member submits “Cybersecurity Workshop”; Team B5 approves the event; students then locate it in Upcoming Events. Team B1 can register a demo student for that event by referencing event_id.

## Optional only after core functionality

Show calendar month navigation; prevent registration after a deadline.

## Common project rules

Work inside your team folder and feature branch. Match the shared SQL/API conventions in the main project specification. Use demo accounts/data only. The provided HTML/CSS placeholder is not a complete module. Build and demonstrate working PHP and MariaDB features.

## Shared Authentication — Instructor Provided

You **must not implement login, user registration, password management or role tables**. Use the common PHP bootstrap and `require_login()` / `require_permission()` as documented in `docs/students/USING_SHARED_AUTH.md`. Your backend PHP module should live inside `public/modules/` and its own APIs under `public/api/`, and must use shared `users.id`. Use fictional demo accounts generated locally by the instructor-provided script, or privately supplied credentials if using an instructor-hosted shared server. Roles and permissions are enforced on the server, not by hiding frontend buttons.
