# FCIT Student Hub — Using the Instructor-Provided Authentication

**CPIT405 — For ALL ten teams**

You are **not responsible for building Login, Logout, User Registration, Password Hashing, or the Roles system**. These have been provided by the instructor to ensure every team follows the same rules.

## 1. What you receive

- An instructor-provided **demo account generator** for local development, or privately assigned demo credentials if the instructor uses a shared test server.
- Login at `auth/login.php` and change-password page.
- Protected PHP session and user retrieval.
- `app/bootstrap.php` for database connection, authentication, permissions, and CSRF support.
- Common `users.id` for cross-team database relations.

**Never use your real student ID, university password, or personal email in demo code.** All demo numbers and emails must be fictional.

### Setting up demo users: local versus shared server

- **Individual/local XAMPP database:** After importing `database/00_core.sql` and configuring `config/app.local.php`, you may run `scripts/seed_demo_users.php` **from the project root in PowerShell, as instructed by the instructor**:

  ```powershell
  & "C:\xampp\php\php.exe" ".\scripts\seed_demo_users.php"
  ```

  This creates **five synthetic test accounts in your own local database** and prints their one-time temporary passwords. Save them privately. The seeder will not print old passwords for users it finds already created. These local passwords are not valid on the instructor's computer or another server. Do not put passwords or terminal output in GitHub/Blackboard.
- **Instructor-hosted shared database:** Use the test account details the instructor shares **privately**. Do **not** run a local seeder against the shared database unless the instructor explicitly directs you to do so.
- **Never use real university credentials.** The seed script is provided by the instructor and must not be modified by student teams. For class use, your database should hold only fictional demo records.

## 2. Project structure

The web server must serve the `public/` directory:

```text
public/
├── index.html
├── auth/                    # Instructor-owned; do not edit
├── api/auth/                # Instructor-owned; do not edit
├── modules/
│   └── announcements/      # Example: Team A1
│       ├── index.html
│       ├── create.php      # Student team writes this
│       └── ...
└── assets/css/common.css
app/                          # Instructor-owned shared PHP
config/                       # Instructor config; never commit local credentials
database/00_core.sql          # Instructor schema
```

## 3. How to protect a PHP module page

Use the shared helper at the **top** of every page that performs protected operations.

```php
<?php
require_once __DIR__ . '/../../../app/bootstrap.php';
$user = require_permission('announcements.create');
// Now implement your own validated form and database operations.
```

A reader-only page may remain public. A logged-in-student page uses:

```php
<?php
require_once __DIR__ . '/../../../app/bootstrap.php';
$user = require_login();
// $user['id'], $user['display_name'], $user['roles'] are available.
```

**Do not simply hide a button using JavaScript. Authorization must be checked again in PHP.**

## 4. How to protect a JSON PHP API

For an endpoint stored at `public/api/announcements.php`, use:

```php
<?php
require_once __DIR__ . '/../../app/bootstrap.php';
ensure_post();
require_csrf();
$user = require_permission('announcements.create', true);

// Your team validates and saves the announcement using db()->prepare(...).
// Use your own table and your own CREATE/UPDATE/ARCHIVE logic.
json_response(true, ['author_id' => $user['id']], 'Demo response.');
```

Do not copy this demo response as completed CRUD work. Your own module's task must actually save/read data from MariaDB.

For every protected **POST** request, send the CSRF token. The helper `csrf_input()` makes a hidden field for an HTML form, while `api/auth/me.php` exposes the token to a logged-in JavaScript client:

```js
// When the site is hosted at the domain root:
const session = await (await fetch('/api/auth/me.php')).json();
if (!session.success) throw new Error('Please log in first.');
const token = session.data.csrf_token;

const response = await fetch('/api/demo/protected.php', {
  method: 'POST',
  credentials: 'same-origin',
  headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': token },
  body: JSON.stringify({ title: 'Example announcement' })
});
console.log(await response.json());
```

When running under XAMPP in a subfolder, update `/api/...` paths to include the configured site base path. **Do not put passwords or session secrets in JavaScript.**

## 5. Permission names used by teams

See `docs/students/PERMISSIONS_MATRIX.md`. Examples:

- `announcements.create`, `announcements.manage` — Publisher or Admin.
- `events.create`, `events.manage` — Publisher or Admin.
- `events.register` — Student and other signed-in demo roles.
- `clubs.manage_own` — Club Coordinator or Admin (plus own-club ownership check).
- `questions.create`, `feedback.submit` — Student and other signed-in roles.
- `users.manage` — Admin only. Account administration is instructor-owned.

## 6. User ownership is additional to role checks

For a club coordinator editing a club page, the role is not enough: verify in your module's database that `club.owner_user_id === $user['id']` or that the current user is an Admin. The shared helper can check an owner ID:

```php
$user = require_owner_or_admin($clubOwnerUserId, 'clubs.manage_own');
```

**Only call this after you have read the actual owner ID from the database using a prepared query. Never trust an owner ID supplied by the browser.**

## 7. Which files you MAY change

| File/folder | Who edits it? |
|---|---|
| `public/modules/your-team/` | Your team |
| Your module's APIs and SQL tables | Your team (approved paths and schema) |
| `public/assets/css/common.css` | Instructor/integration approval |
| `app/`, `config/`, `public/auth/`, `public/admin/accounts.php` | Instructor only |
| `database/00_core.sql`, `scripts/` | Instructor only |

## 8. Testing checklist

- [ ] Login with your locally generated demo account (or instructor-assigned credentials for an explicitly shared server).
- [ ] Change the temporary password on first login.
- [ ] Your new PHP page blocks visitors who are not logged in.
- [ ] A Student cannot use Publisher/Admin endpoints.
- [ ] Your management actions return HTTP 403 when the user lacks permission.
- [ ] Your POST requests without a CSRF token are rejected.
- [ ] Your module uses prepared statements and server-side validation.
- [ ] Your table references the shared `users.id` rather than duplicating account records.
- [ ] You can demonstrate CRUD with data visible after a page refresh.

## 9. Important limitations

The provided core is for a **demo project**, not an official student identity system. There is no university SSO, email verification, email-based recovery, or real student record sync. The instructor is responsible for the shared core; teams are assessed on their modules, not auth internals.
