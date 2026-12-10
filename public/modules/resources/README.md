# Team A5 — Resources & Guides

**Section 1 | Branch:** `team-A5-resources`

A searchable library of student guides and links. Students browse and search; Publishers/Admins create, edit and archive.

## Team

| Member | Role |
|---|---|
| Nouf Alghunaimi | Database + API |
| Aljazi Banaemah | Library + detail pages |
| Shahad Alshahrani | Editor page + documentation |

## Screens

| Screen | File | Access |
|---|---|---|
| Library (search, category filter with counts, saved, most viewed) | `index.html` | Public |
| Resource details (save, copy link) | `detail.html?id=N` | Public |
| Editor (create / edit / archive) | `manage.php` | Publisher, Admin |

## Database

`database/A5_resources.sql`:
`resources(id, title, summary, category, resource_url, content, status, created_by → users.id, updated_at)`
Includes 6 fictional seed rows (one archived).

## API — `public/api/resources.php`

| Method | Action | Access |
|---|---|---|
| GET | `list` (`q`, `category`), `detail` (`id`), `categories` | Public |
| GET | `manage_list` | `resources.manage` |
| POST | `create` | `resources.create` |
| POST | `update`, `archive`, `restore` | `resources.manage` |

Responses: `{ success, data, message }`. POST requests need a JSON body and the CSRF token. Input is validated on the server; links must be `http`/`https`. All SQL uses prepared statements.

## Run

1. Import `database/00_core.sql`, create `config/app.local.php`, run `scripts/seed_demo_users.php`.
2. Import `database/A5_resources.sql`.
3. `php -S localhost:8000 -t public dev_router.php` → open `/modules/resources/index.html`.

## Demo accounts

`publisher@example.test` (Publisher), `student.a@example.test` (Student). Passwords come from the seeder and are not stored here.

## Test cases

| # | Test | Expected |
|---|---|---|
| 1 | Search `python` | Only "Introduction to Python" shown |
| 2 | Publisher creates "Getting Started with GitHub"; student searches `GitHub` and opens it | Guide appears and its link opens |
| 3 | Edit a summary, refresh | New summary shown |
| 4 | Archive a resource | Hidden from library; detail returns 404 |
| 5 | Bad URL `javascript:alert(1)`; student tries to create; POST without CSRF | 422; 403; 403 |

## Integration

Uses shared `users.id` and the instructor auth. No dependency on other modules.

## Task split

| Member | Tasks |
|---|---|
| Nouf | Explain the API and database; run test 5; improve seed data |
| Aljazi | Explain the library and detail pages; test on mobile; push branch and coordinate the merge |
| Shahad | Explain the editor; run tests 2–4; record the demo video |

## Contribution log

| Date | Member | Task |
|---|---|---|
| 2026-12-10 | Nouf Alghunaimi | Database schema, seed data and `resources.php` API  |
| 2026-12-10 | Aljazi Banaemah | Library and detail pages, styles and search/filter |
| 2026-12-10 | Shahad Alshahrani | Editor page, README and test cases |
| 2026-12-10 | All members | Ran the five test cases (all passed) |

## Known limitations

- Search uses `LIKE` only.
- New resources are published immediately (no approval step).
- The FAQ section is static demo content.
- Saved resources and "most viewed" are stored in the browser (localStorage), so they are per device and not shared between students.
