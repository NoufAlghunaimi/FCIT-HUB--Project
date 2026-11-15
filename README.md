# FCIT Student Hub — CPIT405 Shared Starter + Instructor Authentication Core

> **Academic prototype / demonstration accounts only. Not approved for real university use.**

This repository combines the original instructor-provided HTML/CSS starter (10 teams) with an **instructor-built authentication core**. The teams do **not** implement login, password hashing, account creation, or RBAC; they implement their own module logic on top of the shared contract.

## Repository structure

```text
fcit-student-hub/
├── public/                         # Website document root (only this folder is served)
│   ├── index.html                  # Original static homepage
│   ├── assets/css/common.css       # Original design system
│   ├── modules/{...}/             # 10 team HTML/CSS placeholders
│   ├── auth/                       # Instructor sign in, change password, sign out
│   ├── admin/accounts.php          # Instructor-managed DEMO accounts
│   ├── api/auth/me.php             # Session user / CSRF token
│   └── api/demo/protected.php      # Permission check demo (no saved records)
├── app/                            # Instructor shared PHP bootstrap, sessions, PDO, RBAC
├── config/app.example.php          # Copy to app.local.php; NOT tracked
├── database/00_core.sql            # Instructor-owned shared accounts/roles tables
├── scripts/seed_demo_users.php     # CLI-only demo user bootstrap
└── docs/
    ├── instructor/SETUP_CHECKLIST_AR.md
    ├── instructor/INSTRUCTOR_RESPONSIBILITIES_AR.md
    ├── students/USING_SHARED_AUTH.md
    ├── students/PERMISSIONS_MATRIX.md
    ├── PROJECT_SPECIFICATION.md
    └── Team_Briefs/
```

## Instructor starts here

1. Follow `docs/instructor/SETUP_CHECKLIST_AR.md` (database, PHP extension, config, CLI seed).
2. Put `public/` behind a PHP-capable server (PHP 8.1+ and MariaDB/MySQL via PDO MySQL).
3. Verify login, **forced password change**, role checks, and admin demo user creation with the included test checklist.
4. Share demo passwords **privately and individually**. Never commit `config/app.local.php` or terminal password output.

## Students start here

1. Review `docs/students/USING_SHARED_AUTH.md` and your assigned `docs/Team_Briefs/Team_*.md`.
2. Modify only your module's pages, PHP/API files, and team-owned SQL. Shared `app/`, `config/`, `database/00_core.sql`, and `public/auth/` are **instructor-owned**.
3. Login using your assigned dummy account (do not use real university credentials).
4. Use server-side `require_login()` or `require_permission()` in the module PHP pages and APIs.
5. Complete the full-stack module with JavaScript/Fetch + PHP + MariaDB. Instructor auth does not provide modules' CRUD automatically.

## Development commands (after database setup)

```bash
# from repository root
cp config/app.example.php config/app.local.php
# edit config/app.local.php with your local database credentials
# import database/00_core.sql into MariaDB using mysql CLI/phpMyAdmin
php scripts/seed_demo_users.php
php -S localhost:8000 -t public dev_router.php
```

Visit `http://localhost:8000/auth/login.php`. When using XAMPP without a virtual host, the local URL is usually `http://localhost/fcit-student-hub/public/auth/login.php`; in that case set `base_path` to `/fcit-student-hub/public` in your local config.

**GitHub Pages / Vercel static hosting does not execute PHP or manage MariaDB.** Use them only for static HTML/CSS previews. Deploy the full-stack application only to a properly configured PHP server with MariaDB. Do not publish live student details.

## Instructor-provided roles

- Student — activity registration, questions, feedback, votes, achievement submission.
- Club Coordinator — student abilities plus **own-club** content (module must verify ownership).
- Publisher — announcements, events, opportunities, and resources.
- Admin — moderation and account-management permissions.

See `docs/students/PERMISSIONS_MATRIX.md` for exact permission strings and the cross-team rules.

## Scope & limitations

- Account creation uses generated random temporary passwords, `password_hash()` and `password_verify()`.
- A demo user's first successful sign-in requires a password change.
- PHP sessions, strict session IDs, CSRF tokens, prepared database queries and role checks are instructor-provided.
- This does **not** provide: real student import, email verification, SSO, email-based reset, full anti-abuse controls, robust security monitoring, or a production security assessment.
- Users may hold multiple roles. Own-entity authorization must be implemented inside each module.
- All data is synthetic; email addresses use `.test` domains.

See `docs/instructor/INSTRUCTOR_RESPONSIBILITIES_AR.md` for what the instructor needs to do before class and what must be held back for a real institutional launch.
