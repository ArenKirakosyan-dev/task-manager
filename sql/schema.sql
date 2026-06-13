-- =========================================================
-- Task Manager - Database Schema
-- Engine: InnoDB | Charset: utf8mb4
-- =========================================================

CREATE DATABASE IF NOT EXISTS `task_manager`
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `task_manager`;

-- ---------------------------------------------------------
-- Table: users
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
    `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name`          VARCHAR(100)        NOT NULL,
    `email`         VARCHAR(150)        NOT NULL,
    `password`      VARCHAR(255)        NOT NULL,
    `bio`           TEXT                NULL,
    `created_at`    TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP
                                         ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uniq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- Table: tasks
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tasks` (
    `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id`       INT UNSIGNED        NOT NULL,
    `title`         VARCHAR(150)        NOT NULL,
    `description`   TEXT                NULL,
    `status`        ENUM('pending','in_progress','completed')
                                         NOT NULL DEFAULT 'pending',
    `due_date`      DATE                NULL,
    `created_at`    TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP
                                         ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT `fk_tasks_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    -- Indexes for common query patterns
    INDEX `idx_tasks_user_id`   (`user_id`),
    INDEX `idx_tasks_status`    (`status`),
    INDEX `idx_tasks_title`     (`title`),
    INDEX `idx_tasks_user_status` (`user_id`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- Sample seed data (optional, for demo purposes)
-- Password for demo user is: Password123
-- Hash generated with PHP password_hash() using PASSWORD_DEFAULT
-- ---------------------------------------------------------
INSERT INTO `users` (`name`, `email`, `password`, `bio`) VALUES
('Demo User', 'demo@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.YeYudQAY6Bb7bgXIWXFchg3oR2.iaJsra', 'This is a demo account for the Task Manager project.');

INSERT INTO `tasks` (`user_id`, `title`, `description`, `status`, `due_date`) VALUES
(1, 'Set up project repository', 'Initialize Git repo and folder structure.', 'completed', CURDATE() - INTERVAL 3 DAY),
(1, 'Design database schema', 'Create users and tasks tables with relations.', 'completed', CURDATE() - INTERVAL 2 DAY),
(1, 'Build authentication system', 'Implement register/login/logout with sessions.', 'in_progress', CURDATE() + INTERVAL 1 DAY),
(1, 'Implement task CRUD', 'Create, edit, delete and list tasks.', 'pending', CURDATE() + INTERVAL 3 DAY),
(1, 'Write README documentation', 'Document setup, features and screenshots.', 'pending', CURDATE() + INTERVAL 5 DAY);
