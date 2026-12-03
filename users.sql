-- ============================================================================
-- SwinBURN - Part 2 - users table for manager login (manage.php)
-- Run in phpMyAdmin on the same database as the eoi table.
-- Passwords are stored as hashes (password_hash), never as plain text.
-- Create the admin account by opening setup_admin.php once, then delete that file.
-- ============================================================================

DROP TABLE IF EXISTS users;

CREATE TABLE users (
  user_id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username      VARCHAR(30)  NOT NULL,
  password_hash VARCHAR(255) NOT NULL,   -- bcrypt hash is 60 chars; 255 leaves room for newer algorithms
  created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id),
  UNIQUE KEY uq_users_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
