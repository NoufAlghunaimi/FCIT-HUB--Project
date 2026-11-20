# FCIT Student Hub — Team B2: Student Q&A

**Section:** 2 · **Team size:** 4 students · **Role:** A moderated space for useful questions and peer answers

**Objective:** Students ask questions about campus life and technical topics, answer each other, and close resolved questions.

## Required pages
1. Question list with categories and search.
2. Question details and answers.
3. Ask/Edit Question form.

## Step-by-step tasks
1. Show questions from the database with status/category.
2. Create a question with validation and a clear form.
3. Open a question and retrieve its saved answers.
4. Add an answer using Fetch and update the page without a full reload.
5. Allow question authors to edit/close their question.
6. Allow deletion/archiving of an answer by its author or the admin role.

## Technical contract

- **Module endpoint:** `/api/questions.php`.
- **Database tables:** `questions(id, title, body, category, user_id, status, created_at, updated_at); answers(id, question_id, user_id, body, created_at)`.
- **Integration:** Common demo users.id. Do not implement live chat or private messaging.
- Implement a responsive UI, client-side validation, PHP+MariaDB CRUD, at least one `fetch()`/JSON interaction, and meaningful search/filter.
- Validate on the server, use PDO prepared statements, and check roles for management actions.
- Document seed data and five test cases.

## Acceptance demonstration

Student A submits a question; Student B answers. Reopening the question retrieves the answer from MariaDB. Closing a question changes its displayed status.

## Optional only after core functionality

Mark an accepted answer or filter unanswered questions.

## Common project rules

Work inside your team folder and feature branch. Match the shared SQL/API conventions in the main project specification. Use demo accounts/data only. The provided HTML/CSS placeholder is not a complete module. Build and demonstrate working PHP and MariaDB features.

## Shared Authentication — Instructor Provided

You **must not implement login, user registration, password management or role tables**. Use the common PHP bootstrap and `require_login()` / `require_permission()` as documented in `docs/students/USING_SHARED_AUTH.md`. Your backend PHP module should live inside `public/modules/` and its own APIs under `public/api/`, and must use shared `users.id`. Use fictional demo accounts generated locally by the instructor-provided script, or privately supplied credentials if using an instructor-hosted shared server. Roles and permissions are enforced on the server, not by hiding frontend buttons.
