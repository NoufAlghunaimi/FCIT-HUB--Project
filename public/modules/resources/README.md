# Team A5 — Resources & Guides

**Section 1 | 3 students | Folder:** `public/modules/resources/` | **Branch:** `team-A5-resources`

A searchable library of student guides and helpful links. Students browse and search published resources; Publishers/Admins create, edit, archive and restore them.

## Team members and roles

| Member | Role |
|---|---|
| _(name)_ | Database + API (`database/A5_resources.sql`, `public/api/resources.php`) |
| _(name)_ | Library + detail pages (`index.html`, `detail.html`, `resources.js`, `resources.css`) |
| _(name)_ | Editor page, README, test cases, demo video (`manage.php`, `manage.js`) |

## Screens

| Screen | File | Access |
|---|---|---|
| Resource library: category chips, live keyword search, grouped cards, static FAQ (demo) | `index.html` + `resources.js` | Public |
| Resource details: guide text and a safe external link | `detail.html?id=N` + `detail.js` | Public (published only) |
| Editor: create/edit form plus a table with Edit / Archive / Restore | `manage.php` + `manage.js` | `resources.manage` (Publisher/Admin), checked in PHP |

Shared helpers: `api.js` (fetch wrappers, category labels, safe DOM builder). The styles in `resources.css` build on `assets/css/common.css`.

## Database

`database/A5_resources.sql` creates:

```
resources(id, title, summary, category, resource_url, content,
          status ENUM('pending','published','archived'), created_by → users.id, updated_at)
```

- Categories (enforced in PHP): `study`, `career`, `programming`, `tools`, `university`.
- Seed data: 6 fictional rows (5 published, 1 archived) attributed to the first demo user. The seed only runs when the table is empty.
- "Getting Started with GitHub" is **not** seeded on purpose, because it is created live in the acceptance demo.

## API: `public/api/resources.php`

All responses use `{ "success": bool, "data": ..., "message": "..." }`.

| Method | Action | Permission | Notes |
|---|---|---|---|
| GET | `?action=list&q=&category=` | public | Published only. Searches title + summary with `LIKE`. |
| GET | `?action=detail&id=N` | public | Published only. Returns 404 for archived or missing rows. Includes the author name. |
| GET | `?action=categories` | public | Allowed category keys. |
| GET | `?action=manage_list` | `resources.manage` | All statuses, for the editor. |
| POST | `{action:"create", title, category, summary, resource_url?, content?}` | `resources.create` | Returns 201. `created_by` comes from the session. |
| POST | `{action:"update", id, ...same fields}` | `resources.manage` | |
| POST | `{action:"archive", id}` / `{action:"restore", id}` | `resources.manage` | Soft delete: sets `status`. |

POST requests require a JSON body and the `X-CSRF-Token` header (`require_csrf()`). Errors return 400/401/403/404/405/422.

**Validation (server, mirrored in `manage.js`):** title 3–150 characters; summary 10–500; category must be in the allowed list; a link, guide text, or both. The URL must pass `FILTER_VALIDATE_URL`, use `http`/`https` with a host, contain no credentials, quotes, spaces or `<>`, and be at most 500 characters. This blocks `javascript:`, `data:` and `file:`.

**Security:**
- All SQL uses PDO prepared statements.
- Database text is rendered with `textContent` only, never `innerHTML`.
- External links open with `rel="noopener noreferrer"`.
- Showing or hiding the "Manage" link in the frontend is cosmetic only. PHP enforces permissions.

## Run instructions

1. Import `database/00_core.sql`, create `config/app.local.php`, and run `scripts/seed_demo_users.php` (see `docs/students/USING_SHARED_AUTH.md`).
2. Import `database/A5_resources.sql`.
3. Run `php -S localhost:8000 -t public dev_router.php`, then open `http://localhost:8000/modules/resources/index.html`.
4. Sign in as the demo **publisher** and open **Manage resources** (`manage.php`).

All frontend paths are relative, so the module also works under XAMPP (`/fcit-student-hub/public`).

## Test cases

| # | Steps | Expected result |
|---|---|---|
| 1 | **Search:** on the library page, type `python`. | Only "Introduction to Python" is shown. The Network tab shows `GET resources.php?action=list&q=python` returning JSON. |
| 2 | **Create (acceptance):** as the publisher, create "Getting Started with GitHub" (category Tools, URL `https://docs.github.com/en/get-started`, plus guide text). Sign in as a student and search `GitHub`. | The guide appears in the library. Opening it shows the text, and **Open resource** opens GitHub Docs in a new tab. It is still there after a refresh. |
| 3 | **Edit:** in Manage, edit the GitHub guide's summary and save. Refresh `detail.html?id=N`. | The new summary is shown. `updated_at` has changed. |
| 4 | **Archive:** archive "Using VS Code Efficiently". | It disappears from the public library. `detail.html?id=N` shows "not found" (API returns 404). In the database, `status = 'archived'`. **Restore** brings it back. |
| 5 | **Security:** (a) Save with URL `javascript:alert(1)` with the browser check bypassed (for example with curl). (b) As a student, open `manage.php` or POST `create`. (c) POST without `X-CSRF-Token`. | (a) 422 "The link must be a valid http:// or https:// URL". (b) 403 Forbidden. (c) 403 "Invalid CSRF token". |

## Demo accounts

These are created locally by the instructor seeder (`scripts/seed_demo_users.php`). Passwords are printed once by the seeder and are **never** stored in this repository.

| Account | Role | Used for |
|---|---|---|
| `publisher@example.test` | Publisher | Create / edit / archive resources (`manage.php`) |
| `student.a@example.test` | Student | Browse, search, open guides; is blocked (403) from management |
| `admin@example.test` | Admin | Has all permissions, including resource management |

## Integration

**No dependency:** this module neither consumes nor supplies data to any other team module.

- Uses the shared `users.id` (`resources.created_by`) and the instructor auth helpers (`require_permission`, `require_csrf`, `json_response`, `db`).
- It has no dependency on other team modules.
- No instructor-owned files were modified.

## Contribution log

| Date | Member | Task / commits |
|---|---|---|
| _(date)_ | _(name)_ | _(what was done)_ |

## Known limitations

- Search uses `LIKE` (no relevance ranking or FULLTEXT).
- New resources are published immediately. The `pending` status exists in the schema but there is no approval workflow.
- The FAQ section on the library page is static demo content.
- Guide text is plain text (line breaks kept). Markdown/HTML formatting is not supported, on purpose, for safety.
