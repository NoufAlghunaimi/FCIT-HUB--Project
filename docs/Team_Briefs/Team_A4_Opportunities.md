# FCIT Student Hub — Team A4: Opportunities

**Section:** 1 · **Team size:** 4 students · **Role:** Share training, competitions, internships, volunteering, and development opportunities

**Objective:** Students discover relevant opportunities; publishers manage opportunities and direct students to official registration links.

## Required pages
1. Opportunity directory with search/filter.
2. Opportunity detail page with deadline and external link.
3. Publisher CRUD form.

## Step-by-step tasks
1. Display opportunities from the database.
2. Search by title and filter by opportunity type.
3. Show deadline and a working external application URL when available.
4. Create and edit an opportunity with server-side validation.
5. Archive/close expired or cancelled opportunities.
6. Show a useful empty state when no opportunities match.

## Technical contract

- **Module endpoint:** `/api/opportunities.php`.
- **Database tables:** `opportunities(id, title, description, opportunity_type, audience, deadline, organizer, application_url, status, created_by)`.
- **Integration:** Shared users.id. This module does not register students for external jobs or competitions.
- Implement a responsive UI, client-side validation, PHP+MariaDB CRUD, at least one `fetch()`/JSON interaction, and meaningful search/filter.
- Validate on the server, use PDO prepared statements, and check roles for management actions.
- Document seed data and five test cases.

## Acceptance demonstration

A student filters to Internships, opens an opportunity, and follows its original application URL. The team can edit the deadline and see the change after refreshing.

## Optional only after core functionality

Deadline countdown and saved opportunities (optional).

## Common project rules

Work inside your team folder and feature branch. Match the shared SQL/API conventions in the main project specification. Use demo accounts/data only. The provided HTML/CSS placeholder is not a complete module. Build and demonstrate working PHP and MariaDB features.

## Shared Authentication — Instructor Provided

You **must not implement login, user registration, password management or role tables**. Use the common PHP bootstrap and `require_login()` / `require_permission()` as documented in `docs/students/USING_SHARED_AUTH.md`. Your backend PHP module should live inside `public/modules/` and its own APIs under `public/api/`, and must use shared `users.id`. Use fictional demo accounts generated locally by the instructor-provided script, or privately supplied credentials if using an instructor-hosted shared server. Roles and permissions are enforced on the server, not by hiding frontend buttons.
