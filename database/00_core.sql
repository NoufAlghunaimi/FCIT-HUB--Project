-- FCIT Student Hub Shared Authentication Core / CPIT405
-- DEMO ACCOUNTS ONLY. Never import real university student records for this course.
-- Run this SQL after creating the database specified in config/app.local.php.
-- If your MariaDB username does not have permissions to create a DB, let the instructor create it.
CREATE DATABASE IF NOT EXISTS fcit_student_hub
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE fcit_student_hub;

CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_number VARCHAR(16) UNIQUE NULL,
    display_name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    must_change_password TINYINT(1) NOT NULL DEFAULT 1,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    failed_logins SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    locked_until DATETIME NULL,
    last_login_at DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_users_active (is_active)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS roles (
    id SMALLINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    role_key VARCHAR(48) NOT NULL UNIQUE,
    role_label VARCHAR(90) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS user_roles (
    user_id BIGINT UNSIGNED NOT NULL,
    role_id SMALLINT UNSIGNED NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, role_id),
    CONSTRAINT fk_ur_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_ur_role FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO roles (role_key, role_label) VALUES
    ('student', 'Student'),
    ('club_coordinator', 'Club Coordinator'),
    ('publisher', 'Faculty / Committee Publisher'),
    ('admin', 'Super Administrator')
ON DUPLICATE KEY UPDATE role_label = VALUES(role_label);
