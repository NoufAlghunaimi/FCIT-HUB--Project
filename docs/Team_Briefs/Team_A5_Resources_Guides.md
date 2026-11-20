# FCIT Student Hub — Team A5: Resources & Guides

**Section:** 1 · **Team size:** 3 students · **Role:** A curated library of study and career development resources

**Objective:** Students find useful guides and frequently asked questions; an editor updates the library.

## Required pages
1. Resource library with categories.
2. Guide or resource detail view.
3. Editor form for managing resources.

## Step-by-step tasks
1. List resources from the database, grouped or filtered by category.
2. Provide keyword search across titles and descriptions.
3. Create a new guide/resource (title, category, description, link or text).
4. Edit a resource and view the updated content after refreshing.
5. Archive a resource and exclude it from the public list.
6. Validate that a URL is safe and correctly formatted if a URL is provided.

## Technical contract

- **Module endpoint:** `/api/resources.php`.
- **Database tables:** `resources(id, title, summary, category, resource_url, content, status, created_by, updated_at)`.
- **Integration:** Shared users.id; entirely independent of other content modules.
- Implement a responsive UI, client-side validation, PHP+MariaDB CRUD, at least one `fetch()`/JSON interaction, and meaningful search/filter.
- Validate on the server, use PDO prepared statements, and check roles for management actions.
- Document seed data and five test cases.

## Acceptance demonstration

An editor publishes “Getting Started with GitHub”. A student searches GitHub, opens the guide, and follows its useful links.

## Optional only after core functionality

FAQ accordion or “most viewed” UI (clearly labelled as demo if not measured).

## Common project rules

Work inside your team folder and feature branch. Match the shared SQL/API conventions in the main project specification. Use demo accounts/data only. The provided HTML/CSS placeholder is not a complete module. Build and demonstrate working PHP and MariaDB features.

## Shared Authentication — Instructor Provided

You **must not implement login, user registration, password management or role tables**. Use the common PHP bootstrap and `require_login()` / `require_permission()` as documented in `docs/students/USING_SHARED_AUTH.md`. Your backend PHP module should live inside `public/modules/` and its own APIs under `public/api/`, and must use shared `users.id`. Use fictional demo accounts generated locally by the instructor-provided script, or privately supplied credentials if using an instructor-hosted shared server. Roles and permissions are enforced on the server, not by hiding frontend buttons.
