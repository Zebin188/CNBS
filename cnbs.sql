
-- ============================================================
-- CNBS - COMMUNITY NOTICE BOARD SYSTEM
-- FINAL IMPROVED DATABASE SCHEMA
-- Database: cnbs
-- Compatible with MariaDB 10.11+
-- Character Set: utf8mb4
-- ============================================================

CREATE DATABASE IF NOT EXISTS cnbs
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE cnbs;

SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';
SET time_zone = '+00:00';

-- ============================================================
-- 1. USERS TABLE
-- ============================================================

CREATE TABLE users (
    user_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(100) DEFAULT NULL,
    last_name VARCHAR(100) DEFAULT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user',
    status VARCHAR(20) NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (user_id),
    UNIQUE KEY unique_username (username),
    UNIQUE KEY unique_email (email),
    KEY idx_user_role (role),
    KEY idx_user_status (status)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 2. CATEGORIES TABLE
-- ============================================================

CREATE TABLE categories (
    category_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT DEFAULT NULL,
    color_code VARCHAR(7) DEFAULT NULL,

    PRIMARY KEY (category_id),
    UNIQUE KEY unique_category_name (name)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 3. NOTICES TABLE
-- ============================================================

CREATE TABLE notices (
    notice_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    summary VARCHAR(500) DEFAULT NULL,
    category_id INT UNSIGNED DEFAULT NULL,
    priority VARCHAR(20) NOT NULL DEFAULT 'medium',
    user_id INT UNSIGNED DEFAULT NULL,
    location VARCHAR(255) DEFAULT NULL,
    event_date DATETIME DEFAULT NULL,
    expiry_date DATETIME DEFAULT NULL,
    views INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (notice_id),
    KEY idx_notice_category (category_id),
    KEY idx_notice_user (user_id),
    KEY idx_notice_priority (priority),
    KEY idx_notice_expiry (expiry_date),
    KEY idx_notice_created (created_at),

    CONSTRAINT fk_notices_category
        FOREIGN KEY (category_id)
        REFERENCES categories(category_id)
        ON DELETE SET NULL,

    CONSTRAINT fk_notices_user
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE SET NULL
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 4. BOOKMARKS TABLE
-- ============================================================

CREATE TABLE bookmarks (
    bookmark_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    notice_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (bookmark_id),
    UNIQUE KEY unique_user_notice (user_id, notice_id),
    KEY idx_bookmark_notice (notice_id),

    CONSTRAINT fk_bookmarks_user
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE,

    CONSTRAINT fk_bookmarks_notice
        FOREIGN KEY (notice_id)
        REFERENCES notices(notice_id)
        ON DELETE CASCADE
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 5. COMMENTS TABLE
-- ============================================================

CREATE TABLE comments (
    comment_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    notice_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    content TEXT NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (comment_id),
    KEY idx_comment_notice (notice_id),
    KEY idx_comment_user (user_id),
    KEY idx_comment_status (status),

    CONSTRAINT fk_comments_notice
        FOREIGN KEY (notice_id)
        REFERENCES notices(notice_id)
        ON DELETE CASCADE,

    CONSTRAINT fk_comments_user
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 6. NOTIFICATIONS TABLE
-- ============================================================

CREATE TABLE notifications (
    notification_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    message VARCHAR(255) NOT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (notification_id),
    KEY idx_notification_user (user_id),
    KEY idx_notification_read (is_read),

    CONSTRAINT fk_notifications_user
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 7. ATTACHMENTS TABLE
-- ============================================================

CREATE TABLE attachments (
    attachment_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    notice_id INT UNSIGNED NOT NULL,
    filename VARCHAR(255) NOT NULL,
    filepath VARCHAR(500) NOT NULL,
    uploaded_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (attachment_id),
    KEY idx_attachment_notice (notice_id),

    CONSTRAINT fk_attachments_notice
        FOREIGN KEY (notice_id)
        REFERENCES notices(notice_id)
        ON DELETE CASCADE
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 8. AUDIT LOGS TABLE
-- ============================================================

CREATE TABLE audit_logs (
    log_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED DEFAULT NULL,
    action VARCHAR(100) NOT NULL,
    details TEXT DEFAULT NULL,
    ip_address VARCHAR(45) DEFAULT NULL,
    timestamp TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (log_id),
    KEY idx_audit_user (user_id),
    KEY idx_audit_timestamp (timestamp),

    CONSTRAINT fk_audit_user
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE SET NULL
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 9. SETTINGS TABLE
-- ============================================================

CREATE TABLE settings (
    setting_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    setting_name VARCHAR(100) NOT NULL,
    setting_value TEXT DEFAULT NULL,
    description VARCHAR(255) DEFAULT NULL,

    PRIMARY KEY (setting_id),
    UNIQUE KEY unique_setting_name (setting_name)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 10. USER NOTICE VIEWS TABLE
-- ============================================================

CREATE TABLE user_notice_views (
    view_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    notice_id INT UNSIGNED NOT NULL,
    viewed_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (view_id),
    UNIQUE KEY unique_user_notice_view (user_id, notice_id),
    KEY idx_view_notice (notice_id),

    CONSTRAINT fk_views_user
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE,

    CONSTRAINT fk_views_notice
        FOREIGN KEY (notice_id)
        REFERENCES notices(notice_id)
        ON DELETE CASCADE
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- SAMPLE DATA
-- ============================================================

-- USERS

INSERT INTO users
(user_id, username, email, password, first_name, last_name, phone, role, status, created_at)
VALUES
(1, 'admin', 'admin@college.edu.my',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'System', 'Administrator', NULL, 'admin', 'active', '2026-12-21 05:11:09'),

(2, 'ali_student', 'ali@college.edu.my',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'Ali', 'Student', NULL, 'user', 'active', '2026-12-21 05:11:09'),

(3, 'siti_lecturer', 'siti@college.edu.my',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'Siti', 'Lecturer', NULL, 'moderator', 'active', '2026-12-21 05:11:09');

-- CATEGORIES

INSERT INTO categories
(category_id, name, description, color_code)
VALUES
(1, 'Academic', 'Exam schedules, assignment deadlines, and class updates', '#2563EB'),
(2, 'Events', 'Campus activities, talks, and club events', '#16A34A'),
(3, 'Maintenance', 'System downtime and facility maintenance notices', '#DC2626'),
(4, 'General', 'General community announcements', '#C9A66B'),
(5, 'Community Event', 'Community activities and events', '#16A34A'),
(6, 'Security', 'Security-related announcements', '#DC2626'),
(7, 'Lost & Found', 'Lost and found announcements', '#2563EB');

-- NOTICES

INSERT INTO notices
(notice_id, title, content, summary, category_id, priority, user_id,
 location, event_date, expiry_date, views, created_at)
VALUES
(1, 'Final Exam Timetable Released',
 'Please check the student portal for your final examination dates and venues.',
 'Final examination timetable announcement.',
 1, 'high', 1, NULL, NULL, '2026-12-31 23:59:59', 50, '2026-12-21 05:11:09'),

(2, 'Annual Tech Talk 2026',
 'All IT diploma students are invited to attend the Tech Talk at Hall A this Friday.',
 'Annual technology talk for IT diploma students.',
 2, 'medium', 3, 'Hall A', '2026-12-25 10:00:00',
 '2026-12-28 17:00:00', 32, '2026-12-21 05:11:09'),

(3, 'Wi-Fi Maintenance Notice',
 'Campus Wi-Fi in Block B will be offline from 10:00 PM to 12:00 AM tonight.',
 'Scheduled campus Wi-Fi maintenance.',
 3, 'high', 1, 'Block B', NULL,
 '2026-12-22 23:59:59', 18, '2026-12-21 05:11:09');

-- BOOKMARKS

INSERT INTO bookmarks
(bookmark_id, user_id, notice_id, created_at)
VALUES
(1, 2, 1, '2026-12-21 05:11:09');

-- COMMENTS

INSERT INTO comments
(comment_id, notice_id, user_id, content, status, created_at)
VALUES
(1, 1, 2, 'Thank you for the update!', 'approved', '2026-12-21 05:11:09'),
(2, 2, 2, 'Do we need to register before attending?', 'approved', '2026-12-21 05:11:09');

-- NOTIFICATIONS

INSERT INTO notifications
(notification_id, user_id, message, is_read, created_at)
VALUES
(1, 2, 'New high-priority notice: Final Exam Timetable Released',
 0, '2026-12-21 05:11:09'),

(2, 3, 'ali_student commented on your notice: Annual Tech Talk 2026',
 1, '2026-12-21 05:11:09');

-- ATTACHMENTS

INSERT INTO attachments
(attachment_id, notice_id, filename, filepath, uploaded_at)
VALUES
(1, 1, 'exam_timetable_2026.pdf',
 'uploads/exam_timetable_2026.pdf', '2026-12-21 05:11:09'),

(2, 2, 'tech_talk_poster.jpg',
 'uploads/tech_talk_poster.jpg', '2026-12-21 05:11:09');

-- AUDIT LOGS

INSERT INTO audit_logs
(log_id, user_id, action, details, ip_address, timestamp)
VALUES
(1, 1, 'ADD_NOTICE', 'Created notice ID 1: Final Exam Timetable Released',
 '127.0.0.1', '2026-12-21 05:11:09'),

(2, 3, 'ADD_NOTICE', 'Created notice ID 2: Annual Tech Talk 2026',
 '127.0.0.1', '2026-12-21 05:11:09');

-- SETTINGS

INSERT INTO settings
(setting_id, setting_name, setting_value, description)
VALUES
(1, 'site_name', 'Campus Notice Board', 'Title shown on the main page'),
(2, 'max_file_size', '5MB', 'Maximum file size for notice attachments');

-- USER NOTICE VIEWS

INSERT INTO user_notice_views
(view_id, user_id, notice_id, viewed_at)
VALUES
(1, 2, 1, '2026-12-21 05:11:09'),
(2, 2, 2, '2026-12-21 05:11:09');

-- ============================================================
-- AUTO INCREMENT VALUES
-- ============================================================

ALTER TABLE users AUTO_INCREMENT = 4;
ALTER TABLE categories AUTO_INCREMENT = 8;
ALTER TABLE notices AUTO_INCREMENT = 4;
ALTER TABLE bookmarks AUTO_INCREMENT = 2;
ALTER TABLE comments AUTO_INCREMENT = 3;
ALTER TABLE notifications AUTO_INCREMENT = 3;
ALTER TABLE attachments AUTO_INCREMENT = 3;
ALTER TABLE audit_logs AUTO_INCREMENT = 3;
ALTER TABLE settings AUTO_INCREMENT = 3;
ALTER TABLE user_notice_views AUTO_INCREMENT = 3;

-- ============================================================
-- END OF CNBS DATABASE
-- ============================================================
