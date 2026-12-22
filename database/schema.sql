-- One School Gateway — MVP Database Schema
-- Import this via phpMyAdmin (http://localhost/phpmyadmin)

CREATE DATABASE IF NOT EXISTS `osg_saas` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `osg_saas`;

-- --------------------------------------------------------
-- 1. Schools (multi-school SaaS)
-- --------------------------------------------------------
CREATE TABLE `schools` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `address` TEXT DEFAULT NULL,
    `phone` VARCHAR(50) DEFAULT NULL,
    `email` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- 2. Users (roles: System Admin, School Admin, Staff, Student, Parent)
-- --------------------------------------------------------
CREATE TABLE `users` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `school_id` INT UNSIGNED DEFAULT NULL,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `role` ENUM('System Admin','School Admin','Staff','Student','Parent') NOT NULL DEFAULT 'Student',
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_email` (`email`),
    KEY `fk_users_school` (`school_id`),
    CONSTRAINT `fk_users_school` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- 3. Students
-- --------------------------------------------------------
CREATE TABLE `students` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `school_id` INT UNSIGNED NOT NULL,
    `user_id` INT UNSIGNED DEFAULT NULL,
    `roll_no` VARCHAR(50) NOT NULL,
    `class` VARCHAR(50) NOT NULL,
    `section` VARCHAR(20) DEFAULT NULL,
    `parent_id` INT UNSIGNED DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_student_roll` (`school_id`,`roll_no`),
    KEY `fk_students_user` (`user_id`),
    KEY `fk_students_parent` (`parent_id`),
    CONSTRAINT `fk_students_school` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_students_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_students_parent` FOREIGN KEY (`parent_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- 4. Fees
-- --------------------------------------------------------
CREATE TABLE `fees` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `school_id` INT UNSIGNED NOT NULL,
    `student_id` INT UNSIGNED NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `due_date` DATE DEFAULT NULL,
    `status` ENUM('pending','partial','paid','waived') NOT NULL DEFAULT 'pending',
    `description` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `fk_fees_student` (`student_id`),
    CONSTRAINT `fk_fees_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- 5. Payments
-- --------------------------------------------------------
CREATE TABLE `payments` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `fee_id` INT UNSIGNED NOT NULL,
    `user_id` INT UNSIGNED DEFAULT NULL,
    `gateway` ENUM('sslcommerz','bkash','nagad','manual') NOT NULL DEFAULT 'sslcommerz',
    `transaction_id` VARCHAR(255) DEFAULT NULL,
    `amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `status` ENUM('pending','success','failed','refunded') NOT NULL DEFAULT 'pending',
    `paid_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_transaction` (`transaction_id`),
    KEY `fk_payments_fee` (`fee_id`),
    KEY `fk_payments_user` (`user_id`),
    CONSTRAINT `fk_payments_fee` FOREIGN KEY (`fee_id`) REFERENCES `fees` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_payments_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Seed: Default System Admin
-- Email: admin@oneschoolgateway.com  |  Password: admin123
-- --------------------------------------------------------
INSERT INTO `schools` (`name`, `address`, `phone`, `email`) VALUES
('Default School', 'Dhaka, Bangladesh', '+8801700000000', 'school@example.com');

INSERT INTO `users` (`school_id`, `name`, `email`, `password_hash`, `role`) VALUES
(1, 'System Administrator', 'admin@oneschoolgateway.com', '$2y$10$ipllWJDJmz2C8oIYVmnJrOFs1izxgk2Apt44rGS8bC1aax7/EJ7bu', 'System Admin');