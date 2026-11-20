# Team A5 — Resources & Guides

**Section 1 | 3 students | Assigned folder:** `public/modules/resources/`

> **Starter status:** The existing `index.html` is an **HTML/CSS layout only**, not a working backend. Develop the module features, API and database operations below.

## Goal

Build a searchable library of student guides and helpful links.

## Required views

1. Resource library and categories
2. Resource/guide details
3. Publisher resource management form

## Required functionality

1. Load resources from MariaDB and group/filter by category.
2. Search titles and summaries.
3. Allow authorized creation of a guide with text/content or a resource URL.
4. Edit and archive resources; exclude archived records from the public list.
5. Validate external URLs safely when provided.

## Team-owned database contract

- `resources(id, title, summary, category, resource_url, content, status, created_by, updated_at)`

**Proposed PHP API:** `public/api/resources.php` — **the team creates this file**; it is not supplied in the starter. Store the module schema/seed SQL under `database/` with a clear team-specific filename. Coordinate any changes to shared table/column names **before** integration.

## Shared permissions and ownership

- Publisher/Admin writes: `resources.create` and `resources.manage`.
- Student readers can view available resources.

Every protected action must be checked **in PHP** using the instructor-provided session/permissions (not only by hiding buttons). Validate inputs on the server, use PDO prepared statements, protect modifying POST requests with CSRF and never trust user IDs sent by the browser.

## Integration with other teams

Uses shared `users.id` for `created_by`. No mandatory database dependency on A4 or another module.

## Acceptance test

Publisher adds “Getting Started with GitHub”. A student searches GitHub, opens the guide and follows the resource link.

## What to deliver

- Working responsive module page(s), JavaScript DOM interactions and at least one `fetch()`/JSON call to PHP.
- Functional MariaDB reads/writes with meaningful CRUD/Archive and search or filter.
- Your SQL schema and fictional seed/test records; a short list of **five test cases**.
- Update **this README** with actual implemented files, run/test instructions, integration details, and any known limitations before submitting.
- Code on your team branch/Pull Request and a short demonstration video. **One final submission; no intermediate milestones.**

## Authoritative instructions

- [Team A5 detailed assignment](../../../docs/Team_Briefs/Team_A5_Resources_Guides.md)
- [General project specification](../../../docs/PROJECT_SPECIFICATION.md)
- [Use the shared Authentication system](../../../docs/students/USING_SHARED_AUTH.md)
- [Exact shared permissions](../../../docs/students/PERMISSIONS_MATRIX.md)

**Do not** modify `app/`, `config/`, `public/auth/`, `database/00_core.sql`, or `public/admin/accounts.php`. The instructor owns login, user accounts and role management. Use fictional demo accounts, not real university information.
