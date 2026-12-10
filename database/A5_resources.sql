-- FCIT Student Hub — Team A5: Resources & Guides
-- Team-owned schema + fictional seed data. Import AFTER database/00_core.sql
-- and after demo users exist (scripts/seed_demo_users.php).
-- DEMO DATA ONLY. No real student information.

USE fcit_student_hub;

CREATE TABLE IF NOT EXISTS resources (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    summary VARCHAR(500) NOT NULL,
    category VARCHAR(40) NOT NULL,
    resource_url VARCHAR(500) NULL,
    content TEXT NULL,
    status ENUM('pending', 'published', 'archived') NOT NULL DEFAULT 'published',
    created_by BIGINT UNSIGNED NOT NULL,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_resources_status_category (status, category),
    CONSTRAINT fk_resources_created_by FOREIGN KEY (created_by) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed rows are attributed to the first demo user so the file works on any local setup.
-- Allowed categories (enforced in public/api/resources.php): study, career, programming, tools, university.
-- "Getting Started with GitHub" is intentionally NOT seeded: it is created live in the acceptance demo.
INSERT INTO resources (title, summary, category, resource_url, content, status, created_by)
SELECT * FROM (
    SELECT 'Effective Study Techniques' AS title,
           'Evidence-based methods such as spaced repetition and active recall to prepare for exams.' AS summary,
           'study' AS category,
           'https://en.wikipedia.org/wiki/Spaced_repetition' AS resource_url,
           'Start reviewing early.\nTest yourself instead of re-reading.\nSpread sessions over several days.' AS content,
           'published' AS status
    UNION ALL
    SELECT 'Writing a Strong CV for Internships',
           'A short checklist for building a one-page CV that highlights projects and skills.',
           'career', NULL,
           'Keep it to one page.\nLead with projects and measurable results.\nList technical skills clearly.\nAsk a friend to proofread.',
           'published'
    UNION ALL
    SELECT 'Introduction to Python',
           'The official Python tutorial: a gentle introduction to the language for beginners.',
           'programming', 'https://docs.python.org/3/tutorial/', NULL, 'published'
    UNION ALL
    SELECT 'Using VS Code Efficiently',
           'Keyboard shortcuts, extensions and settings that speed up everyday coding work.',
           'tools', 'https://code.visualstudio.com/docs', NULL, 'published'
    UNION ALL
    SELECT 'Preparing for Technical Interviews',
           'How to practise problem solving and explain your thinking during coding interviews.',
           'career', 'https://www.freecodecamp.org/news/coding-interviews-for-dummies-5e048933b82b/',
           'Practise one problem a day.\nSay your reasoning out loud.\nReview your solution for edge cases.',
           'published'
    UNION ALL
    SELECT 'Old Course Registration Guide (2019)',
           'An outdated guide kept for history. It is archived and must not appear in the public list.',
           'university', NULL, 'This guide is outdated.', 'archived'
) AS seed
CROSS JOIN (SELECT id AS created_by FROM users ORDER BY id LIMIT 1) AS author
WHERE NOT EXISTS (SELECT 1 FROM resources);
