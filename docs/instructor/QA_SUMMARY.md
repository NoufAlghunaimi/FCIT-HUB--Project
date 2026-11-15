# QA Summary — Instructor Shared Auth Starter

The supplied source was inspected and tested in the available container environment.

## Passed checks

- PHP syntax (`php -l`) for the 16+ PHP source files.
- Permission and password hashing helper assertions (14 checks).
- Structure test: 10 module placeholders, authentication links, shared schema names, absence of private config.
- HTTP smoke tests using local PHP built-in server:
  - GET `/auth/login.php` returns HTTP 200.
  - Guest GET `/auth/profile.php` redirects to Login (303).
  - Guest GET `/admin/accounts.php` redirects to Login (303).
  - Guest GET `/api/auth/me.php` returns HTTP 401 with JSON.
  - Logout is POST-only (GET returns 405); missing CSRF returns 403.
  - Private config paths return HTTP 404 using `dev_router.php`.
- Word instructor guide rendered and inspected.

## Not verified here (requires instructor's MariaDB environment)

- Real database connection / SQL import on a MariaDB installation.
- The full sign-in → forced-password-change → page access workflow using actual user records.
- Admin account creation / status toggle / role changes / temporary password reset against MariaDB.
- Team-owned PHP CRUD modules, which are deliberately not implemented in this starter.

**Do not describe this as production-ready or import real university student data.** Complete the checklist in `SETUP_CHECKLIST_AR.md` on an instructor-controlled PHP + MariaDB environment before distributing accounts.
