# FCIT Student Hub — Integration Quick Start (with Instructor Auth)

## Instructor-provided shared core
- **HTML/CSS:** `public/index.html`, `public/assets/css/common.css`, and the 10 placeholder `public/modules/*/index.html` files.
- **Accounts:** `public/auth/` (login, logout, password change), `public/admin/accounts.php` (instructor-only demo accounts).
- **Security helpers:** `app/bootstrap.php`, `app/auth.php`, `app/permissions.php`, `app/csrf.php`, `app/db.php`.
- **Database core:** `database/00_core.sql` (users, roles, user_roles).
- **Student contract:** `docs/students/USING_SHARED_AUTH.md` and `docs/students/PERMISSIONS_MATRIX.md`.

**These files are instructor-owned and not a student team module.** The `app.local.php` database secret never belongs in GitHub.

## Team boundaries
1. Work on your assigned `public/modules/<name>/` folder and module-owned PHP API/SQL only.
2. The common `users.id` is the user reference across all modules. Do not recreate user tables or store plaintext passwords.
3. Use `require_permission()` on management endpoints. Role checks do not replace own-record ownership checks.
4. Use agreed JSON format `{ "success": true, "data": ..., "message": "..." }`.
5. Use PDO prepared statements, server-side validation and output encoding. Protect modifying POST requests with `require_csrf()`.
6. Create a feature branch, use Pull Requests and get approval before editing shared folders.

## Running and testing
- **PHP 8.1+ / MySQL or MariaDB / PDO MySQL required.** From the repository root, start the alternative PHP development server with `php -S localhost:8000 -t public dev_router.php` after importing the SQL schema, creating local config (`base_path` = `''`) and setting up demo accounts; or run Apache/MySQL in XAMPP with `base_path` = `/fcit-student-hub/public`.
- On the PHP built-in server, open `http://localhost:8000/auth/login.php`; on XAMPP, open `http://localhost/fcit-student-hub/public/auth/login.php`. Change your one-time temporary password before testing. See `docs/students/USING_SHARED_AUTH.md` for the local-vs-shared account instructions.
- The static HTML placeholders remain viewable but are not working forms or DB modules until teams implement them.
- **GitHub Pages does not execute PHP/MariaDB.** Do not use GitHub Pages as the full-stack test environment.

## Integration checkpoints
1. Verify the shared Login/Core and agreed permission strings.
2. Each team submits proposed table columns and foreign keys with `users.id`, `events.id`, `clubs.id` where applicable.
3. Teams test their CRUD with local demo accounts and at least five representative records.
4. Merge backend and frontend through reviewed PRs.
5. End-to-end demo: browse event → register → submit feedback → view dashboard. All state changes must persist after refresh.
