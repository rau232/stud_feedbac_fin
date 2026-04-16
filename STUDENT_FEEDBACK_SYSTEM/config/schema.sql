-- config/schema.sql
-- Student Feedback System Database Schema
-- Run this file once to set up the database

CREATE DATABASE IF NOT EXISTS student_feedback_db
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_feedback_db;

-- ─────────────────────────────────────────────
-- USERS (admin, faculty, student unified table)
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)  NOT NULL,
    email       VARCHAR(150)  NOT NULL UNIQUE,
    password    VARCHAR(255)  NOT NULL,           -- bcrypt hash
    role        ENUM('admin','faculty','student') NOT NULL DEFAULT 'student',
    department  VARCHAR(100)  DEFAULT 'Computer Science',
    is_active   TINYINT(1)    NOT NULL DEFAULT 1,
    created_at  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ─────────────────────────────────────────────
-- FEEDBACK
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS feedback (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    student_id   INT          NOT NULL,
    content      TEXT         NOT NULL,
    is_anonymous TINYINT(1)   NOT NULL DEFAULT 0,
    status       ENUM('pending','reviewed','resolved') NOT NULL DEFAULT 'pending',
    created_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ─────────────────────────────────────────────
-- CLASSIFICATION
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS classification (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    feedback_id   INT          NOT NULL UNIQUE,
    category      ENUM('complaint','suggestion','compliment') NOT NULL,
    confidence    FLOAT        DEFAULT NULL,        -- optional: AI confidence score
    classified_by ENUM('ai','manual')  NOT NULL DEFAULT 'ai',
    classified_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (feedback_id) REFERENCES feedback(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ─────────────────────────────────────────────
-- RESPONSES (admin replies to feedback)
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS responses (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    feedback_id INT  NOT NULL,
    admin_id    INT  NOT NULL,
    content     TEXT NOT NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (feedback_id) REFERENCES feedback(id) ON DELETE CASCADE,
    FOREIGN KEY (admin_id)    REFERENCES users(id)    ON DELETE CASCADE
) ENGINE=InnoDB;

-- ─────────────────────────────────────────────
-- ANNOUNCEMENTS
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS announcements (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    author_id   INT          NOT NULL,             -- admin or faculty
    title       VARCHAR(200) NOT NULL,
    content     TEXT         NOT NULL,
    audience    ENUM('all','student','faculty') NOT NULL DEFAULT 'all',
    is_pinned   TINYINT(1)   NOT NULL DEFAULT 0,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ─────────────────────────────────────────────
-- SEED: Default admin account
-- Password: Admin@1234 (bcrypt)
-- ─────────────────────────────────────────────
INSERT IGNORE INTO users (name, email, password, role) VALUES
('Administrator',
 'admin@nemsu.edu.ph',
 '$2a$12$fePp3BGIsoUo2o9Of5llnu3f0oolXTncMULcBrGk40RpV2uo7IXj.',
 'admin');
