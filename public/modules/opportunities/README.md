# Team A4 — Opportunities

**Section 1 | 4 students | Assigned folder:** `public/modules/opportunities/`

> **Starter status:** The existing `index.html` is an **HTML/CSS layout only**, not a working backend. Develop the module features, API and database operations below.

## Goal

Help students find internships, competitions and volunteering opportunities.

## Required views

1. Searchable/filterable opportunities list
2. Opportunity detail with official external application link
3. Publisher management form

## Required functionality

1. Load opportunity records from MariaDB.
2. Search by title and filter by opportunity type; handle an empty result clearly.
3. Display organizer, deadline and original external application URL when available.
4. Allow an authorized Publisher/Admin to create/edit and archive or close opportunities.
5. Validate submitted fields/URLs on the server.

## Team-owned database contract

- `opportunities(id, title, description, opportunity_type, audience, deadline, organizer, application_url, status, created_by)`

**Proposed PHP API:** `public/api/opportunities.php` — **the team creates this file**; it is not supplied in the starter. Store the module schema/seed SQL under `database/` with a clear team-specific filename. Coordinate any changes to shared table/column names **before** integration.

## Shared permissions and ownership

- Publisher/Admin writes: `opportunities.create` and `opportunities.manage`.
- Student readers can browse available opportunities.

Every protected action must be checked **in PHP** using the instructor-provided session/permissions (not only by hiding buttons). Validate inputs on the server, use PDO prepared statements, protect modifying POST requests with CSRF and never trust user IDs sent by the browser.

## Integration with other teams

Uses shared `users.id` for `created_by`. External applications happen at the official link; no in-app application registration is required.

## Acceptance test

A student filters to Internships, opens details and follows the application link; Publisher edits the deadline and the change persists.

## What to deliver

- Working responsive module page(s), JavaScript DOM interactions and at least one `fetch()`/JSON call to PHP.
- Functional MariaDB reads/writes with meaningful CRUD/Archive and search or filter.
- Your SQL schema and fictional seed/test records; a short list of **five test cases**.
- Update **this README** with actual implemented files, run/test instructions, integration details, and any known limitations before submitting.
- Code on your team branch/Pull Request and a short demonstration video. **One final submission; no intermediate milestones.**

## Authoritative instructions

- [Team A4 detailed assignment](../../../docs/Team_Briefs/Team_A4_Opportunities.md)
- [General project specification](../../../docs/PROJECT_SPECIFICATION.md)
- [Use the shared Authentication system](../../../docs/students/USING_SHARED_AUTH.md)
- [Exact shared permissions](../../../docs/students/PERMISSIONS_MATRIX.md)

**Do not** modify `app/`, `config/`, `public/auth/`, `database/00_core.sql`, or `public/admin/accounts.php`. The instructor owns login, user accounts and role management. Use fictional demo accounts, not real university information.
