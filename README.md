# FCIT Student Hub — CPIT405 Final Project

> **Academic prototype only. Use fictional accounts and sample data; this is not an official university service.**

One shared web application, built by **10 groups across two CPIT405 sections**. The instructor provides the HTML/CSS starter and the **shared Authentication & Authorization codebase**; each team develops one full-stack module using **HTML, CSS, JavaScript/Fetch, PHP and MariaDB**.

**Important:** The provided `index.html` pages are **design starters**. They do not yet implement team CRUD, API endpoints or module database tables. Those are student assignments. You do **not** need to build Login, Logout, Password Management, Roles or User Accounts.

## 1. Which group develops which module?

| Section | Team | Module / working directory | Team size | Detailed assignment |
|---|---|---|---:|---|
| 1 | A1 | `public/modules/announcements/` | 4 | [A1 brief](docs/Team_Briefs/Team_A1_Announcements.md) |
| 1 | A2 | `public/modules/events/` | 4 | [A2 brief](docs/Team_Briefs/Team_A2_Events_Calendar.md) |
| 1 | A3 | `public/modules/clubs/` | 4 | [A3 brief](docs/Team_Briefs/Team_A3_Student_Clubs.md) |
| 1 | A4 | `public/modules/opportunities/` | 4 | [A4 brief](docs/Team_Briefs/Team_A4_Opportunities.md) |
| 1 | A5 | `public/modules/resources/` | 3 | [A5 brief](docs/Team_Briefs/Team_A5_Resources_Guides.md) |
| 2 | B1 | `public/modules/registrations/` | 4 | [B1 brief](docs/Team_Briefs/Team_B1_Event_Registration.md) |
| 2 | B2 | `public/modules/questions/` | 4 | [B2 brief](docs/Team_Briefs/Team_B2_Student_Q&A.md) |
| 2 | B3 | `public/modules/feedback/` | 4 | [B3 brief](docs/Team_Briefs/Team_B3_Polls_Feedback.md) |
| 2 | B4 | `public/modules/achievements/` | 4 | [B4 brief](docs/Team_Briefs/Team_B4_Student_Achievements.md) |
| 2 | B5 | `public/modules/admin/` | 3 | [B5 brief](docs/Team_Briefs/Team_B5_Admin_Analytics.md) |

Select **one** team and enter your full name in an available yellow cell in the **shared Excel link published on Blackboard**. Do not download separate copies of that spreadsheet or change another student’s entry.

## 2. Project files — who can change them?

```text
FCIT-Hub/
├── index.php                 # Redirects XAMPP visitors to public/
├── .htaccess                 # Apache protection for internal directories (included)
├── public/
│   ├── index.html            # Shared homepage (instructor-provided)
│   ├── assets/css/common.css # Shared design system
│   ├── modules/              # 10 student-team folders
│   ├── api/                  # Instructor API + new team API files
│   ├── auth/                 # Instructor Login / Logout / Password Change
│   └── admin/accounts.php    # INSTRUCTOR ONLY: demo account management
├── app/                      # INSTRUCTOR ONLY: PHP authentication, PDO, CSRF, permissions
├── config/app.example.php    # Configuration template; local secret is not committed
├── database/00_core.sql      # INSTRUCTOR ONLY: users, roles and user_roles
├── scripts/seed_demo_users.php # Supplied local CLI demo-account setup script
├── docs/Team_Briefs/       # Team-by-team requirements
└── docs/students/          # Authentication / permissions instructions
```

- **Team edits:** Your assigned `public/modules/<folder>/`, your own API under `public/api/`, and your own SQL/seed script under `database/`. Update **your team README** with implemented features, setup instructions and known limitations.
- **Instructor-owned (do not edit):** `app/`, `config/` templates, `database/00_core.sql`, `public/auth/`, `public/api/auth/`, `public/admin/accounts.php`, `scripts/` and shared CSS unless changes are approved.
- Keep `config/app.local.php`, database passwords and generated temporary passwords **out of GitHub**. The provided `.gitignore` excludes the local configuration file.

## 3. Run the project locally (Windows / XAMPP)

**Prerequisites:** GitHub Desktop, VS Code, XAMPP with Apache + MariaDB/MySQL (and PHP with `pdo_mysql`). GitHub stores source files but does **not** run PHP or a MariaDB database.

1. Clone the repository in GitHub Desktop into `C:\xampp\htdocs\fcit-student-hub` (or copy your cloned repository there, keeping the `.git` directory if you want that copy to stay linked to GitHub). Ensure there is only **one** project folder level.
2. Start **Apache** and **MySQL** in XAMPP.
3. Open `http://localhost/phpmyadmin`, use **Import** and choose `database/00_core.sql`. This script creates the `fcit_student_hub` database and shared `users`, `roles`, `user_roles` tables. **Each team later adds its own tables.**
4. In `config/`, copy `app.example.php` to `app.local.php` and edit it to match **your local** MariaDB connection. For a project at the XAMPP path above, use `'base_path' => '/fcit-student-hub/public'`. The template contains placeholder DB credentials; they are not working login details. On an unmodified local XAMPP setup, the MariaDB user is often `root` with a blank password; use the actual credentials for your setup, and never use blank passwords for shared servers. Never push `app.local.php`.
5. **Local demo accounts:** With instructor permission, run the supplied seeder from the project root in PowerShell:

   ```powershell
   & "C:\xampp\php\php.exe" ".\scripts\seed_demo_users.php"
   ```

   This generates **five fictional test users in your own local database**, with temporary passwords printed **once**. Save them privately. The script will not display old passwords again if the users already exist. A different computer has a different database and therefore different local passwords. **Do not share or commit these passwords.**
6. Visit `http://localhost/fcit-student-hub/` using the included root `index.php` redirect, or use the direct address `http://localhost/fcit-student-hub/public/`. Login at `http://localhost/fcit-student-hub/public/auth/login.php`; change the temporary password when prompted.

**Shared class server instead of local XAMPP:** If the instructor later supplies a single shared server, use the **private credentials supplied for that server**. Your local seeder accounts will not work automatically on a different server. Do not run the local seeder against the shared production or class server unless explicitly instructed.

### Alternative: PHP built-in development server

After setting `'base_path' => ''` in your **local** config and importing SQL, open a terminal at the repository root and run:

```bash
php -S localhost:8000 -t public dev_router.php
```

Then visit `http://localhost:8000/` and `http://localhost:8000/auth/login.php`. This is an alternative to Apache for local testing, not a public deployment configuration.

## 4. Work with GitHub

1. Work on a feature branch (example: `team-b3-feedback`) rather than committing directly to `main`.
2. Edit your own module folder, API and team-owned SQL; coordinate IDs, APIs and status values with related teams.
3. Commit your changes, **Push origin**, then open a **Pull Request** for instructor review and integration. Do not merge another group’s changes yourself.
4. Keep the original shared authentication code intact; use its session and permissions from PHP.

See [integration rules](docs/INTEGRATION_QUICKSTART.md), [shared auth instructions](docs/students/USING_SHARED_AUTH.md) and [permissions matrix](docs/students/PERMISSIONS_MATRIX.md).

## 5. Common requirements and final submission

Each module needs responsive HTML/CSS; working JavaScript DOM behavior and validation; at least one **Fetch/JSON** feature; PHP with prepared SQL queries and server-side authorization; MariaDB persistence; meaningful **Create, Read, Update, Delete or Archive**; and search/filter. Cross-team integration and a short README/test list are also required.

- **One final submission**, with **no M1–M5 intermediate milestones**. The exact deadline is announced **on Blackboard**.
- Submit your working code via GitHub branch/Pull Request, your module SQL/schema and seed data, updated README, test cases, and a short screen-recorded demonstration video.
- This project is **25% of CPIT405**. Official rubric **within the project**: Functionality **50%**, User Interface **20%**, Code Quality **10%**, Innovation **10%**, Presentation **10%**. GitHub and integration count **within Functionality**, not as new rubric categories.

The authoritative specifications are [General Project Specification](docs/PROJECT_SPECIFICATION.md) and your [Team Brief](docs/Team_Briefs/). If you encounter a difference, contact the instructor **before** changing the shared schema or permissions.

**Security and privacy:** The Apache `.htaccess` rules restrict direct access to internal folders on a correctly configured XAMPP/Apache server. For actual hosting, configure Apache `DocumentRoot` to `public/`; never rely on a redirect alone. Use synthetic test data only. This starter is not cleared for official registration or real university SSO. GitHub Pages and static Vercel previews cannot run the PHP/MariaDB backend.
