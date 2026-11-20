# FCIT Student Hub
## CPIT405 Collaborative Final Project — Student Specification

**Faculty of Computing & Information Technology (FCIT)**  
**Platform concept:** Connect · Discover · Participate · Grow  
**Project type:** One integrated platform built by **two course sections**  
**Cohort:** 38 students · 10 teams · 19 students in each section  
**Audience:** Course instructor, students, and project evaluators  
**Status:** Academic prototype / proof of concept (not an official university service)

---

## 1. Project challenge and expected result

Create **one** web platform that helps FCIT students discover university announcements, events, clubs, opportunities, resources, and student achievements—and participate through registrations, questions, polls, and feedback.

> **Goal:** Extend the instructor-provided **GitHub HTML/CSS starter** into a **working, database-backed academic prototype**. Each team owns a distinct module. All modules must eventually function together within a shared website, navigation system, database, and user experience.

The instructor provides an **HTML/CSS starter with shared Login, demo user accounts, password change, PHP Sessions, role-based permissions, and PDO connection**. All teams use the same instructor-provided authentication; they are **not graded on implementing Login or password management**. Students implement each module's JavaScript, PHP CRUD, queries, forms and database interactions.

**Minimum final deliverable:** An integrated local or PHP-capable hosted demonstration of the 10 modules, with working CRUD operations, database persistence, browser-based interactions, and a shared visual identity. Real university accounts and real student information are not required.

### Users and demo roles

| Role | Typical action | Limits |
|---|---|---|
| Student | Browse content, register for events, ask questions, vote, submit an achievement | Cannot manage other students' content |
| Club Coordinator | Manage own club profile/updates | Cannot edit other clubs |
| Faculty / Committee Publisher | Create and update announcements, events, opportunities, and resources | May be subject to content moderation |
| Admin | Moderate selected content and view activity dashboard | Admin functions must not be accessible to student role |

For the course, use **instructor-provided synthetic account generation** for local XAMPP (or privately assigned demo accounts on an instructor-hosted server) and the supplied PHP session contract. The core authentication is implemented in `app/` and the pages in `public/auth/`. Each account receives a temporary random password which must be changed on first login. Never use real university credentials or personal records. See `docs/students/USING_SHARED_AUTH.md` and `docs/students/PERMISSIONS_MATRIX.md`.

## 2. Team allocation

There are **5 teams per section**: four teams of 4 students and one team of 3 students in each section. The two sections **complement one another**; they do not build duplicate sites.

### Section 1 — Information & Opportunities (19 students)

| Team | Students | Module | Team-owned primary data |
|---|---:|---|---|
| A1 | 4 | Announcements | announcements |
| A2 | 4 | Events & Calendar | events |
| A3 | 4 | Student Clubs | clubs, club_posts |
| A4 | 4 | Opportunities | opportunities |
| A5 | 3 | Resources & Guides | resources |

### Section 2 — Engagement & Management (19 students)

| Team | Students | Module | Team-owned primary data |
|---|---:|---|---|
| B1 | 4 | Event Registration | event_registrations |
| B2 | 4 | Student Q&A | questions, answers |
| B3 | 4 | Polls & Feedback | polls, poll_options, poll_votes, event_feedback |
| B4 | 4 | Student Achievements | achievements |
| B5 | 3 | Admin & Analytics | moderation_notes; reads shared reporting data |

**Team allocation rule:** Everyone contributes to one clearly owned module, and nobody waits for another team to finish before starting. Use agreed dummy records and API examples for dependent data. **Do not create a separate website for each team.**

## 3. Common technical requirements — mandatory for EVERY team

| Area | Minimum requirement | Evidence expected |
|---|---|---|
| HTML & CSS | Responsive, consistent interface following the agreed FCIT Student Hub visual system | Working pages at desktop and mobile widths |
| JavaScript & DOM | At least two meaningful interactions and client-side validation | Buttons/forms/filters work without unnecessary refresh |
| Fetch / AJAX & JSON | At least one feature loads or updates data asynchronously via `fetch()` | Network tab displays the request and JSON response |
| PHP | PHP validates requests and processes data; use separate backend file(s) | Server-side action verified by a database change |
| MariaDB / MySQL | Team-owned table(s), primary keys, suitable relations | SQL schema file and seeded rows |
| CRUD | Create, Read, Update, and Delete or safely Archive one primary entity | Demonstrate each action and verify persistence |
| Search or filter | At least one database-backed filter or client-facing search | Relevant results appear for two different queries |
| Security basics | Server-side validation, prepared SQL statements, correct output encoding; role check for management actions | Invalid input rejected; no unprotected modification |
| Integration | Shared navigation, API response format, agreed paths/IDs, and instructor-provided auth | Module loads within integrated website with enforced permissions |
| Documentation | Team README, short test list, known limitations | Another team can run the module |

**Important:** The `Delete` part of CRUD may be implemented as an **Archive / Cancel / Close** action when preserving an audit trail is appropriate. Explain the behavior clearly and show that the database record/status actually changes.

**HTML/CSS-only placeholder pages and permanently hard-coded test data do not satisfy the full-stack project requirements.**

## 4. Shared architecture and repository

Start with the provided static **HTML/CSS starter**. The working platform will use **HTML + CSS + JavaScript (Fetch/DOM) + PHP + MariaDB**, building on CPIT405 topics. A full React single-page application is **not required**. If React is covered, a small reusable component may be a bonus after the core system works.

```text
fcit-student-hub/
├── public/                        # Web server's document root
│   ├── index.html                # Instructor-provided homepage
│   ├── assets/css/common.css     # Shared CSS
│   ├── auth/                      # Instructor-provided login/change password/logout
│   ├── admin/accounts.php        # Instructor-owned demo accounts
│   ├── modules/                  # Team-owned module areas
│   │   ├── announcements/        # A1
│   │   ├── events/               # A2
│   │   ├── clubs/                # A3
│   │   ├── opportunities/        # A4
│   │   ├── resources/            # A5
│   │   ├── registrations/        # B1
│   │   ├── questions/            # B2
│   │   ├── feedback/             # B3
│   │   ├── achievements/         # B4
│   │   └── admin/                # B5 Dashboard & Analytics
│   └── api/                      # Teams add module PHP endpoints
│       └── auth/me.php           # Instructor-owned account session info
├── app/                           # Instructor-owned PHP bootstrap, PDO, RBAC, CSRF
├── config/app.example.php         # Configure locally in app.local.php (ignored by Git)
├── database/
│   ├── 00_core.sql               # Instructor-owned users/roles/user_roles
│   ├── A1_announcements.sql      # Team-owned schema (added by team)
│   ├── A2_events.sql             # Team-owned schema (added by team)
│   └── ...
├── scripts/seed_demo_users.php    # Instructor-provided CLI generator; local demo accounts
├── docs/Team_Briefs/             # Team requirements
└── README.md
```

**Common foundation:** The instructor provides the homepage and 10 design placeholders, `public/assets/css/common.css`, shared PHP session/auth/permissions, demo accounts, core database schema, and shared PDO connection. **Do not modify instructor-owned core files in student branches.** Teams will build their own module APIs/tables and integrate them with this foundation.

**The project layout shows the instructor-owned core that is now supplied and the student-owned modules that must still be built.** PHP/MySQL are required to test protected pages. The static HTML placeholders are not working PHP CRUD modules.

**Source control:** One shared GitHub repository. Each team works in its own folder and feature branch; merge through pull requests. Do not edit another team's database schema or overwrite `main` without agreement.

### Static GitHub starter vs. full-stack deployment

- **Starter repository:** HTML/CSS design pages plus shared instructor PHP authentication. The full stack is NOT executable on GitHub Pages; serve `public/` through PHP/Apache for testing. A separate static preview may be used without relying on authentication.
- **Final full-stack deliverable:** PHP + MariaDB requires a **PHP-capable web server** (for example Apache/XAMPP locally or university-approved PHP hosting) plus a database.
- Static prototypes may be demonstrated as design progress only; functional grading requires actual PHP/database operations in an appropriate environment.

## 5. Shared database and API conventions

**Authentication contract (instructor-provided):** All protected PHP pages include `app/bootstrap.php` and use `require_login()` or `require_permission('the.exact.name')`. Protected POST APIs also call `require_csrf()`, and team-specific ownership checks are still required. See the student authentication guide for the exact relative path and CSRF `fetch()` example. Teams do **not** implement their own login, reset-password, account import, or role selector.

**Common tables / identifiers:** `users.id` is shared by all modules. `events.id` is owned by A2, `clubs.id` by A3, and reused via foreign keys in other modules. Teams must agree on names/types **before** backend implementation.

The instructor **has implemented** `users(id, student_number, display_name, email, password_hash, must_change_password, is_active, ...)`, `roles(id, role_key, role_label)`, and `user_roles(user_id, role_id)` in `database/00_core.sql`. One account can have several roles. Teams must **not add a `users.role` column, recreate the users table, or modify the core schema.** Use the shared `users.id` for foreign keys.

**Content lifecycle:** For published content use `status` values `pending`, `published`, and `archived` where appropriate. Student-generated records (questions, registrations, votes) can have their own clearly defined statuses. Public pages show only content permitted for public display.

**PHP endpoints:** Each team exposes one endpoint such as `GET /api/events.php?action=list` and `POST /api/events.php` with a JSON request body carrying an `action` field (`create`, `update`, `archive`, etc.). GET actions must not modify database state.

**Response contract** (same keys for every team):

```json
{
  "success": true,
  "data": { "id": 23, "title": "Cybersecurity Workshop" },
  "message": "Saved successfully."
}
```

For errors:

```json
{
  "success": false,
  "data": null,
  "message": "Please provide a valid event title."
}
```

**Fetch example (illustration, not a complete solution):**

```js
fetch('/api/events.php?action=list')
  .then(response => response.json())
  .then(result => {
    if (result.success) {
      // Use the returned database data to update your DOM.
    }
  });
```

Use meaningful HTTP status codes where feasible. On the PHP side, validate again even if JavaScript has validated the form; use prepared queries with PDO; encode displayed content safely to avoid HTML injection. Secure management endpoints with server-side role checks on the shared demo session.

**Minimum data:** Each team provides at least 5 representative seed records (or enough polls/options/answers to test a complete flow), with no real student personal data. Each team delivers its own schema SQL and seed SQL. If cross-team IDs are required, the integration group coordinates stable examples.

## 6. Team-by-team scope and acceptance tests

**Updated B5 scope:** Team B5 builds moderation notes, pending-item workflows and analytics. The instructor owns Admin demo-account creation, password management and role assignment; these are **not B5 tasks**.

For every module below, implement its own interface, PHP processing, MariaDB persistence, and meaningful JavaScript interaction. The stories and acceptance tests define the **minimum scope** for assessment. “Bonus” items are optional and must never block the core features.

### Team A1 — Announcements (4 students · Section 1)

**Mission:** Publishing important updates to the FCIT student community.

**User story:** A student can discover a department announcement by type; an authorized publisher can create, edit, and archive announcements.

**Required pages / views:**
1. Announcement list with category and keyword filters.
2. Announcement details page.
3. Publisher form for adding and editing an announcement.

**Required functions (all mandatory):**
1. Show announcements from the database, newest first.
2. Search by title/keyword and filter by category (general, academic, workshop, opportunity).
3. Create a new announcement using a form with required fields.
4. Edit an existing announcement and save changes in the database.
5. Archive an announcement (soft delete); archived announcements must disappear from the public list.
6. Provide a working detail page and show the publisher/posted date.

**Primary database tables:** `announcements(id, title, body, category, audience, status, created_by, created_at, updated_at)`.

**Main API:** `/api/announcements.php` (list/detail/create/update/archive or module-appropriate actions).

**Integration dependency:** Shared users.id (created_by); Team B5 reads status for moderation.

**Acceptance test:** Publisher posts “Web Development Workshop”; the item appears publicly after it is published. A student filters by Workshop and sees the item. Archiving removes it from public listing.

**Optional enhancement (after core work):** Target announcements by audience; pinned announcements.

### Team A2 — Events & Calendar (4 students · Section 1)

**Mission:** A searchable calendar of college events and workshops.

**User story:** Students see what is happening and when; publishers can manage a calendar of events that other modules can reference.

**Required pages / views:**
1. Upcoming events list and simple monthly/list calendar.
2. Event details page.
3. Event management form (create/edit/archive).

**Required functions (all mandatory):**
1. Read future events from the database and show dates/times.
2. Display the event list and a simple calendar-like date grouping or calendar grid.
3. Filter by event type and date (no external calendar library required).
4. Create an event with title, dates, location, and optional capacity.
5. Edit event information and archive cancelled/completed entries.
6. Expose stable event IDs for B1 event registration.

**Primary database tables:** `events(id, title, description, event_type, start_at, end_at, location, capacity, club_id, status, created_by)`.

**Main API:** `/api/events.php` (list/detail/create/update/archive or module-appropriate actions).

**Integration dependency:** Team B1 uses events.id; Team A3 may supply optional clubs.id. Pre-seeded IDs are available before integration.

**Acceptance test:** A committee member posts “Cybersecurity Workshop”. Students locate it in Upcoming Events. Team B1 can register a demo student for that event by referencing event_id.

**Optional enhancement (after core work):** Show calendar month navigation; prevent registration after a deadline.

### Team A3 — Student Clubs (4 students · Section 1)

**Mission:** Introduce student clubs and their activities.

**User story:** A student can discover clubs and read their updates; a club coordinator can update its own club profile and posts.

**Required pages / views:**
1. Club directory.
2. Club profile/detail page.
3. Coordinator management of club information and posts.

**Required functions (all mandatory):**
1. List clubs and open individual club profiles.
2. Search/filter by the club name and focus area.
3. Create and update a demo club profile or club announcement with validation.
4. Read posts attached to the selected club.
5. Edit and archive a club post only for the assigned club coordinator (or Admin), checking `clubs.owner_user_id` against the PHP session.
6. Optionally show events from Team A2 using club_id when integrated.

**Primary database tables:** `clubs(id, name, description, category, contact_url, status, owner_user_id, created_at); club_posts(id, club_id, author_user_id, title, body, status, created_at)`.

**Main API:** `/api/clubs.php` (list/detail/create/update/archive or module-appropriate actions).

**Integration dependency:** Team A2 has optional events.club_id. Do not duplicate the Events table.

**Acceptance test:** The “Programming Club” profile contains an introduction and a coordinator-posted update about a preparation session. The student can filter clubs by programming.

**Optional enhancement (after core work):** Club banner images using approved URLs; club membership interest form.

### Team A4 — Opportunities (4 students · Section 1)

**Mission:** Share training, competitions, internships, volunteering, and development opportunities.

**User story:** Students discover relevant opportunities; publishers manage opportunities and direct students to official registration links.

**Required pages / views:**
1. Opportunity directory with search/filter.
2. Opportunity detail page with deadline and external link.
3. Publisher CRUD form.

**Required functions (all mandatory):**
1. Display opportunities from the database.
2. Search by title and filter by opportunity type.
3. Show deadline and a working external application URL when available.
4. Create and edit an opportunity with server-side validation.
5. Archive/close expired or cancelled opportunities.
6. Show a useful empty state when no opportunities match.

**Primary database tables:** `opportunities(id, title, description, opportunity_type, audience, deadline, organizer, application_url, status, created_by)`.

**Main API:** `/api/opportunities.php` (list/detail/create/update/archive or module-appropriate actions).

**Integration dependency:** Shared users.id. This module does not register students for external jobs or competitions.

**Acceptance test:** A student filters to Internships, opens an opportunity, and follows its original application URL. The team can edit the deadline and see the change after refreshing.

**Optional enhancement (after core work):** Deadline countdown and saved opportunities (optional).

### Team A5 — Resources & Guides (3 students · Section 1)

**Mission:** A curated library of study and career development resources.

**User story:** Students find useful guides and frequently asked questions; an editor updates the library.

**Required pages / views:**
1. Resource library with categories.
2. Guide or resource detail view.
3. Editor form for managing resources.

**Required functions (all mandatory):**
1. List resources from the database, grouped or filtered by category.
2. Provide keyword search across titles and descriptions.
3. Create a new guide/resource (title, category, description, link or text).
4. Edit a resource and view the updated content after refreshing.
5. Archive a resource and exclude it from the public list.
6. Validate that a URL is safe and correctly formatted if a URL is provided.

**Primary database tables:** `resources(id, title, summary, category, resource_url, content, status, created_by, updated_at)`.

**Main API:** `/api/resources.php` (list/detail/create/update/archive or module-appropriate actions).

**Integration dependency:** Shared users.id; entirely independent of other content modules.

**Acceptance test:** An editor publishes “Getting Started with GitHub”. A student searches GitHub, opens the guide, and follows its useful links.

**Optional enhancement (after core work):** FAQ accordion or “most viewed” UI (clearly labelled as demo if not measured).

### Team B1 — Event Registration (4 students · Section 2)

**Mission:** Record and track students’ registrations for FCIT events.

**User story:** A student registers for an event, sees their registration, and can cancel; an organizer can view attendees.

**Required pages / views:**
1. Registration action on event detail.
2. My registrations list.
3. Organizer attendee list.

**Required functions (all mandatory):**
1. Read a list of events using the agreed Team A2 event IDs.
2. Register a demo student for a selected event and save a record.
3. Prevent duplicate active registration for the same student/event.
4. Show My Registrations using stored database records.
5. Cancel a registration by updating its status to `cancelled`; on re-registration reactivate the same row (enforce `UNIQUE(event_id, user_id)`).
6. Display an organizer view showing attendee counts and names from demo accounts.

**Primary database tables:** `event_registrations(id, event_id, user_id, status, registered_at, updated_at), UNIQUE(event_id, user_id)`.

**Main API:** `/api/registrations.php` (list/detail/create/update/archive or module-appropriate actions).

**Integration dependency:** Requires events.id (A2) and users.id (common). Use seed data until A2 is ready.

**Acceptance test:** A student registers for the Cybersecurity Workshop. It appears in My Registrations, and the organizer count increases. A repeated click does not create a duplicate.

**Optional enhancement (after core work):** Capacity limits and a waiting list after the core feature works.

### Team B2 — Student Q&A (4 students · Section 2)

**Mission:** A moderated space for useful questions and peer answers.

**User story:** Students ask questions about campus life and technical topics, answer each other, and close resolved questions.

**Required pages / views:**
1. Question list with categories and search.
2. Question details and answers.
3. Ask/Edit Question form.

**Required functions (all mandatory):**
1. Show questions from the database with status/category.
2. Create a question with validation and a clear form.
3. Open a question and retrieve its saved answers.
4. Add an answer using Fetch and update the page without a full reload.
5. Allow question authors to edit/close their question.
6. Allow deletion/archiving of an answer by its author or the admin role.

**Primary database tables:** `questions(id, title, body, category, user_id, status, created_at, updated_at); answers(id, question_id, user_id, body, created_at)`.

**Main API:** `/api/questions.php` (list/detail/create/update/archive or module-appropriate actions).

**Integration dependency:** Common demo users.id. Do not implement live chat or private messaging.

**Acceptance test:** Student A submits a question; Student B answers. Reopening the question retrieves the answer from MariaDB. Closing a question changes its displayed status.

**Optional enhancement (after core work):** Mark an accepted answer or filter unanswered questions.

### Team B3 — Polls & Feedback (4 students · Section 2)

**Mission:** Gather student opinions and collect feedback after events.

**User story:** Students vote once in a poll and view results; an Admin manages polls while students submit event feedback.

**Required pages / views:**
1. Active polls list and a voting form.
2. Results view with counts/percentages.
3. Admin form to manage polls and view feedback.

**Required functions (all mandatory):**
1. Display a poll and its choices from the database.
2. Let a demo student vote; save and refresh the results using AJAX.
3. Prevent voting more than once per account per poll on the server.
4. Create/edit/close a poll using a simple **Admin** form protected by the existing `moderation.review` permission (not a new `polls.manage` permission).
5. Submit feedback for a seeded event using a 1–5 rating and optional text.
6. Show the results as counts/percentages and a feedback list or summary.

**Primary database tables:** `polls(id, title, status, created_by, closes_at); poll_options(id, poll_id, label); poll_votes(id, poll_id, option_id, user_id, created_at), UNIQUE(poll_id, user_id); event_feedback(id, event_id, user_id, rating, comments, created_at)`.

**Main API:** `/api/polls.php` (list/detail/create/update/archive or module-appropriate actions).

**Integration dependency:** Uses users.id and optional events.id (A2); seed sample events initially.

**Acceptance test:** A student votes in a poll. The results change and remain after refresh. A second vote is rejected. An Admin closes the poll and new votes are blocked.

**Optional enhancement (after core work):** Small visualization chart using plain CSS; prevent duplicate event feedback.

### Team B4 — Student Achievements (4 students · Section 2)

**Mission:** Celebrate verified student accomplishments and project showcases.

**User story:** A student submits an achievement; an authorized reviewer approves it before it appears publicly.

**Required pages / views:**
1. Published achievements gallery.
2. Submit / edit achievement form.
3. Reviewer list for pending achievements.

**Required functions (all mandatory):**
1. Display only approved/published achievements from the database.
2. Submit an achievement with title, category, description, and optional evidence link.
3. Let the author edit a pending entry.
4. Show submitted entries in a reviewer queue.
5. Approve/reject/archive entries with a server-side role check.
6. Filter the public gallery by category (competition, project, research, volunteering).

**Primary database tables:** `achievements(id, student_id, title, achievement_type, description, result_label, evidence_url, status, created_at, reviewed_by)`.

**Main API:** `/api/achievements.php` (list/detail/create/update/archive or module-appropriate actions).

**Integration dependency:** Common demo users.id. Store evidence URLs only; file upload is out of scope.

**Acceptance test:** A student submits a hackathon achievement. It remains pending until approved by a demo reviewer. Only after approval does it appear in the public gallery.

**Optional enhancement (after core work):** Student spotlight details page and approved achievement counts.

### Team B5 — Admin & Analytics (3 students · Section 2)

**Mission:** Give the platform administration a small moderation workflow and a reliable activity dashboard.

**User story:** An admin reviews selected content, records moderation notes, and sees summary metrics drawn from the shared database.

**Required pages / views:**
1. Admin overview/dashboard.
2. Pending announcements and events moderation list.
3. Moderation notes management.

**Required functions (all mandatory):**
1. Display counts from real database tables (at minimum announcements, events, registrations).
2. List pending announcements and events using their agreed status values.
3. Approve or archive an announcement and event; changes must persist in the originating tables.
4. Create, read, edit, and remove admin moderation notes (team-owned table).
5. Protect admin endpoints using the shared demo admin session/role checks.
6. Show counts as simple cards or a basic chart; never hard-code live counters.

**Primary database tables:** `moderation_notes(id, admin_id, target_type, target_id, note, created_at, updated_at)`.

**Main API:** `/api/admin.php` (list/detail/create/update/archive or module-appropriate actions).

**Integration dependency:** Read-only analytics and status updates on A1 announcements, A2 events, B1 event_registrations. Seed tables until others finish.

**Acceptance test:** An admin approves a pending event. The event becomes visible to students, and the pending counter decreases after refresh. A moderation note is stored and can be edited.

**Optional enhancement (after core work):** Additional metrics for approved achievements and Q&A activity.

## 7. Project timeline & final submission

**Duration:** Two weeks after the project is assigned. The exact final submission date and time will be posted in Blackboard.

Students begin the project after completing the CPIT405 course topics. Each team works on its assigned module using the shared GitHub starter and instructor-provided authentication core.

**One final submission only:** There are no M1–M5 milestones and no separate intermediate submissions. Teams are expected to coordinate during development, especially where one module depends on another. Submit the working module, GitHub branch/Pull Request, module README, team-owned SQL/seed files, test cases and short demonstration video together at the Blackboard deadline (see Section 9).

## 8. Integration protocol (important)

1. Every team chooses **one integration representative** to coordinate with the other teams and the instructor.
2. Team folder, endpoint name, and SQL file are assigned exactly as in this specification. Changes to shared names require agreement.
3. Create feature branches (`team-A1-announcements`, `team-B1-registrations`, etc.). Submit pull requests; do not force-push shared `main`.
4. APIs use the same JSON response contract and sample user/event IDs.
5. Dependencies are tested using **seeded data** first. B1 must not wait for A2 to finish the Event pages to begin.
6. Team representatives and the instructor check navigation, shared CSS collisions, DB foreign keys, endpoint formats, and console/server errors.
7. After a merge, run a simple smoke test for **one example from each of the ten modules**.

### Required cross-module demo journeys

- **Journey 1:** A2 creates a pending event → B5 approves it → B1 registers a demo student → B5 dashboard counts the registration.
- **Journey 2:** A1 creates a pending announcement → B5 approves it → the public announcement list displays the approved item.
- **Journey 3 (optional):** A3 publishes a club profile → A2 links a club-hosted event by `club_id`.

No student should be penalized because another team is late: grade each module's stand-alone functionality with seeded data, as well as its own contribution to integration.

## 9. Submission requirements — every team

1. **GitHub:** a pull request (or team branch) with all module source files and meaningful commits from the team.
2. **Module README:** team members and assigned roles, overview, screen list, run instructions, database tables, API routes, demo accounts, and known limitations.
3. **SQL files:** team's table definitions, sample data, and any needed relations; no `DROP DATABASE` statements against shared database.
4. **Working demo:** link to PHP-capable hosting **or** instructor-observed local Apache/PHP/MariaDB demonstration. A static HTML/CSS preview alone is insufficient for full-stack grading.
5. **Test evidence:** at least 5 test cases including normal CRUD, invalid input, search/filter, role protection, and an AJAX action.
6. **Short demonstration video:** Each team submits a brief screen recording showing the working module; every member should be able to explain an implemented part and answer a technical question. The instructor announces any presentation details.
7. **Integration evidence:** a short note identifying which other module consumes or supplies its data (or stating no dependency).

**Individual accountability:** Keep a brief contribution log (commits/issues/tasks). The instructor may use individual questions or peer feedback to distinguish team and individual effort.

## 10. Official assessment rubric — project worth 25% of course grade

| Criterion | Weight within project | Equivalent marks out of 25 |
|---|---:|---:|
| **Functionality** — module features, PHP/MariaDB CRUD, validation, Fetch/JSON, integration and GitHub collaboration | **50%** | **12.5** |
| **User Interface** — responsive design, consistency, usability | **20%** | **5.0** |
| **Code Quality** — maintainable code, structure and best practices | **10%** | **2.5** |
| **Innovation** — useful enhancements beyond basic functionality | **10%** | **2.5** |
| **Presentation** — explanation and working demonstration | **10%** | **2.5** |
| **Total** | **100%** | **25** |

**Important:** GitHub and integration are considered within **Functionality**; they are **not** separate grading categories. The project constitutes **25% of the total CPIT405 course grade**. No separate 75/25 group/individual grading adjustment is prescribed here.

## 11. What is OUT OF SCOPE for this semester prototype

- University Single Sign-On (SSO), real students' personal accounts or sensitive personal records.
- Official notifications by email, WhatsApp, SMS, or push services.
- Real payments, in-platform job applications, file uploads/storage, and AI-based recommendations.
- Real-time chat or a fully open social network requiring complex moderation.
- Production deployment, penetration testing certification, or handling live institutional data.
- A complete React SPA, microservices, or advanced cloud architecture.

**Privacy and safety:** Use synthetic user names, demo student IDs, and fictional event data. The UI must visibly state that it is a course project until formally reviewed. Do not claim a registration is official. Never expose real passwords or secret DB credentials in GitHub. A working academic demo is not an approved university production service.

## 12. Final self-check

- [ ] My team owns a distinct module with clearly documented functionality.
- [ ] All pages work as part of the same FCIT Student Hub navigation.
- [ ] The module reads and writes **real MariaDB records** through PHP.
- [ ] I can demonstrate Create, Read, Update, and Delete/Archive.
- [ ] At least one interaction uses `fetch()` and receives JSON from PHP.
- [ ] Input is validated on both client and server; SQL uses prepared queries.
- [ ] Search/filter and responsive design work.
- [ ] Demo accounts/seed data do not contain real personal information.
- [ ] My repository documents installation, APIs, and limitations.
- [ ] Every member can explain the work in the final demonstration.

---

**Project outcome:** A functional, integrated *academic prototype* for FCIT student communication and engagement, built collaboratively by two CPIT405 course sections. **Connect · Discover · Participate · Grow.**
