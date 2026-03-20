-- ============================================================
--  NoteShare — Online Note Sharing System
--  Database Setup Script (Updated with Admin Panel)
--  Database : noteshare
--  Port     : 3307 (XAMPP default; change to 3306 if needed)
-- ============================================================

-- Step 1: Create and select the database
CREATE DATABASE IF NOT EXISTS `noteshare`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `noteshare`;

-- ============================================================
--  TABLE: users
--  New columns: role (VARCHAR), login_count (INT)
-- ============================================================
CREATE TABLE IF NOT EXISTS `users` (
    `id`            INT            NOT NULL AUTO_INCREMENT,
    `name`          VARCHAR(100)   NOT NULL,
    `email`         VARCHAR(150)   NOT NULL,
    `password_hash` VARCHAR(255)   NOT NULL,
    `role`          VARCHAR(20)    NOT NULL DEFAULT 'user',
    `login_count`   INT            NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_email` (`email`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TABLE: notes
--  New column: download_count (INT)
-- ============================================================
CREATE TABLE IF NOT EXISTS `notes` (
    `id`             INT                      NOT NULL AUTO_INCREMENT,
    `user_id`        INT                      NOT NULL,
    `title`          VARCHAR(255)             NOT NULL,
    `description`    TEXT                     NOT NULL,
    `file_path`      VARCHAR(500)             DEFAULT NULL,
    `visibility`     ENUM('public','private') NOT NULL DEFAULT 'private',
    `download_count` INT                      NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    KEY `idx_user_id`    (`user_id`),
    KEY `idx_visibility` (`visibility`),
    CONSTRAINT `fk_notes_user`
        FOREIGN KEY (`user_id`)
        REFERENCES `users` (`id`)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


