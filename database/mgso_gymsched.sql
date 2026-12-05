-- ============================================================
--  MGSO-GymSched: A Web-App for Mena G. Valencia Gymnasium
--  MySQL Database Schema + Default Seed Data
--  Database : mgso_gymsched
--  Generated: November 30, 2026
-- ============================================================

CREATE DATABASE IF NOT EXISTS `mgso_gymsched`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `mgso_gymsched`;

SET FOREIGN_KEY_CHECKS = 0;

-- Drop all tables in reverse dependency order
DROP TABLE IF EXISTS `activity_logs`;
DROP TABLE IF EXISTS `event_history`;
DROP TABLE IF EXISTS `reports`;
DROP TABLE IF EXISTS `notifications`;
DROP TABLE IF EXISTS `schedule_conflicts`;
DROP TABLE IF EXISTS `gymnasium_schedules`;
DROP TABLE IF EXISTS `event_requests`;
DROP TABLE IF EXISTS `event_types`;
DROP TABLE IF EXISTS `organizers`;
DROP TABLE IF EXISTS `admins`;
DROP TABLE IF EXISTS `system_settings`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `cache_locks`;
DROP TABLE IF EXISTS `cache`;
DROP TABLE IF EXISTS `jobs`;
DROP TABLE IF EXISTS `job_batches`;
DROP TABLE IF EXISTS `failed_jobs`;

-- ============================================================
-- TABLE 1: admins
-- Authorized MGSO personnel who manage the system
-- ============================================================
CREATE TABLE `admins` (
  `id`             BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `name`           VARCHAR(255)     NOT NULL,
  `email`          VARCHAR(255)     NOT NULL,
  `password`       VARCHAR(255)     NOT NULL,
  `role`           ENUM('admin','staff') NOT NULL DEFAULT 'staff',
  `is_active`      TINYINT(1)       NOT NULL DEFAULT 1,
  `last_login_at`  TIMESTAMP        NULL DEFAULT NULL,
  `last_login_ip`  VARCHAR(45)      NULL DEFAULT NULL,
  `remember_token` VARCHAR(100)     NULL DEFAULT NULL,
  `created_at`     TIMESTAMP        NULL DEFAULT NULL,
  `updated_at`     TIMESTAMP        NULL DEFAULT NULL,
  `deleted_at`     TIMESTAMP        NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `admins_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE 2: organizers
-- Event organizers who submit gymnasium use requests
-- ============================================================
CREATE TABLE `organizers` (
  `id`                BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `first_name`        VARCHAR(255)     NOT NULL,
  `last_name`         VARCHAR(255)     NOT NULL,
  `email`             VARCHAR(255)     NOT NULL,
  `password`          VARCHAR(255)     NOT NULL,
  `phone`             VARCHAR(20)      NULL DEFAULT NULL,
  `organization`      VARCHAR(255)     NOT NULL,
  `position`          VARCHAR(255)     NULL DEFAULT NULL,
  `is_active`         TINYINT(1)       NOT NULL DEFAULT 1,
  `is_verified`       TINYINT(1)       NOT NULL DEFAULT 0,
  `email_verified_at` TIMESTAMP        NULL DEFAULT NULL,
  `last_login_at`     TIMESTAMP        NULL DEFAULT NULL,
  `remember_token`    VARCHAR(100)     NULL DEFAULT NULL,
  `created_at`        TIMESTAMP        NULL DEFAULT NULL,
  `updated_at`        TIMESTAMP        NULL DEFAULT NULL,
  `deleted_at`        TIMESTAMP        NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `organizers_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE 3: event_types
-- Lookup: Sports Event, Community Program, Academic, etc.
-- ============================================================
CREATE TABLE `event_types` (
  `id`          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(255)    NOT NULL,
  `description` VARCHAR(500)    NULL DEFAULT NULL,
  `is_active`   TINYINT(1)      NOT NULL DEFAULT 1,
  `created_at`  TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`  TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE 4: event_requests
-- Core table: submitted event requests by organizers
-- ============================================================
CREATE TABLE `event_requests` (
  `id`                     BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `reference_number`       VARCHAR(50)     NOT NULL,
  `organizer_id`           BIGINT UNSIGNED NOT NULL,
  `event_type_id`          BIGINT UNSIGNED NULL DEFAULT NULL,
  `event_name`             VARCHAR(255)    NOT NULL,
  `event_purpose`          VARCHAR(500)    NULL DEFAULT NULL,
  `event_description`      TEXT            NULL DEFAULT NULL,
  `expected_attendees`     INT UNSIGNED    NULL DEFAULT NULL,
  `event_date`             DATE            NOT NULL,
  `start_time`             TIME            NOT NULL,
  `end_time`               TIME            NOT NULL,
  `status`                 ENUM('pending','review','approved','rejected','cancelled','rescheduled','completed')
                           NOT NULL DEFAULT 'pending',
  `reviewed_by`            BIGINT UNSIGNED NULL DEFAULT NULL,
  `reviewed_at`            TIMESTAMP       NULL DEFAULT NULL,
  `rejection_reason`       TEXT            NULL DEFAULT NULL,
  `cancellation_reason`    TEXT            NULL DEFAULT NULL,
  `reschedule_reason`      TEXT            NULL DEFAULT NULL,
  `admin_remarks`          TEXT            NULL DEFAULT NULL,
  `rescheduled_to`         BIGINT UNSIGNED NULL DEFAULT NULL,
  `rescheduled_date`       DATE            NULL DEFAULT NULL,
  `rescheduled_start_time` TIME            NULL DEFAULT NULL,
  `rescheduled_end_time`   TIME            NULL DEFAULT NULL,
  `created_at`             TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`             TIMESTAMP       NULL DEFAULT NULL,
  `deleted_at`             TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `er_reference_unique`     (`reference_number`),
  KEY `er_event_date_index`            (`event_date`),
  KEY `er_status_index`                (`status`),
  KEY `er_organizer_id_index`          (`organizer_id`),
  CONSTRAINT `fk_er_organizer`   FOREIGN KEY (`organizer_id`)  REFERENCES `organizers`     (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_er_type`        FOREIGN KEY (`event_type_id`) REFERENCES `event_types`    (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_er_reviewed_by` FOREIGN KEY (`reviewed_by`)   REFERENCES `admins`         (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_er_reschedule`  FOREIGN KEY (`rescheduled_to`)REFERENCES `event_requests` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE 5: gymnasium_schedules
-- Official calendar — approved/reserved entries only
-- ============================================================
CREATE TABLE `gymnasium_schedules` (
  `id`               BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `event_request_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `event_title`      VARCHAR(255)    NOT NULL,
  `organizer_name`   VARCHAR(255)    NULL DEFAULT NULL,
  `event_type_id`    BIGINT UNSIGNED NULL DEFAULT NULL,
  `event_date`       DATE            NOT NULL,
  `start_time`       TIME            NOT NULL,
  `end_time`         TIME            NOT NULL,
  `status`           ENUM('approved','reserved','cancelled','completed') NOT NULL DEFAULT 'approved',
  `notes`            TEXT            NULL DEFAULT NULL,
  `created_by`       BIGINT UNSIGNED NULL DEFAULT NULL,
  `created_at`       TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`       TIMESTAMP       NULL DEFAULT NULL,
  `deleted_at`       TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `gs_date_time_index` (`event_date`,`start_time`,`end_time`),
  KEY `gs_status_index`    (`status`),
  CONSTRAINT `fk_gs_request`    FOREIGN KEY (`event_request_id`) REFERENCES `event_requests` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_gs_type`       FOREIGN KEY (`event_type_id`)    REFERENCES `event_types`    (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_gs_created_by` FOREIGN KEY (`created_by`)       REFERENCES `admins`         (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE 6: schedule_conflicts
-- Detected conflicts during admin review
-- ============================================================
CREATE TABLE `schedule_conflicts` (
  `id`                      BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `request_id`              BIGINT UNSIGNED NOT NULL,
  `conflicting_schedule_id` BIGINT UNSIGNED NOT NULL,
  `conflict_description`    TEXT            NULL DEFAULT NULL,
  `is_resolved`             TINYINT(1)      NOT NULL DEFAULT 0,
  `resolved_at`             TIMESTAMP       NULL DEFAULT NULL,
  `created_at`              TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`              TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_sc_request`  FOREIGN KEY (`request_id`)              REFERENCES `event_requests`      (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_sc_schedule` FOREIGN KEY (`conflicting_schedule_id`) REFERENCES `gymnasium_schedules` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE 7: notifications
-- Push notifications sent to organizers and admins
-- ============================================================
CREATE TABLE `notifications` (
  `id`               BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `recipient_type`   ENUM('organizer','admin') NOT NULL,
  `recipient_id`     BIGINT UNSIGNED NOT NULL,
  `title`            VARCHAR(255)    NOT NULL,
  `message`          TEXT            NOT NULL,
  `type`             ENUM('request_submitted','request_approved','request_rejected',
                          'request_cancelled','request_rescheduled','schedule_conflict',
                          'upcoming_event','general') NOT NULL DEFAULT 'general',
  `event_request_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `is_read`          TINYINT(1)      NOT NULL DEFAULT 0,
  `read_at`          TIMESTAMP       NULL DEFAULT NULL,
  `created_at`       TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`       TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notif_recipient_index` (`recipient_type`,`recipient_id`),
  KEY `notif_is_read_index`   (`is_read`),
  CONSTRAINT `fk_notif_request` FOREIGN KEY (`event_request_id`) REFERENCES `event_requests` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE 8: activity_logs
-- Full audit trail of every admin and organizer action
-- ============================================================
CREATE TABLE `activity_logs` (
  `id`           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `actor_type`   ENUM('admin','organizer','system') NOT NULL DEFAULT 'admin',
  `actor_id`     BIGINT UNSIGNED NULL DEFAULT NULL,
  `actor_name`   VARCHAR(255)    NULL DEFAULT NULL,
  `actor_email`  VARCHAR(255)    NULL DEFAULT NULL,
  `action`       VARCHAR(255)    NOT NULL,
  `module`       VARCHAR(100)    NULL DEFAULT NULL,
  `description`  TEXT            NOT NULL,
  `subject_type` VARCHAR(100)    NULL DEFAULT NULL,
  `subject_id`   BIGINT UNSIGNED NULL DEFAULT NULL,
  `ip_address`   VARCHAR(45)     NULL DEFAULT NULL,
  `user_agent`   TEXT            NULL DEFAULT NULL,
  `log_type`     ENUM('info','success','warning','danger') NOT NULL DEFAULT 'info',
  `created_at`   TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `al_actor_type_index` (`actor_type`),
  KEY `al_action_index`     (`action`),
  KEY `al_log_type_index`   (`log_type`),
  KEY `al_created_at_index` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE 9: event_history
-- Full status change timeline per request
-- ============================================================
CREATE TABLE `event_history` (
  `id`               BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `event_request_id` BIGINT UNSIGNED NOT NULL,
  `status_from`      ENUM('pending','review','approved','rejected','cancelled','rescheduled','completed') NULL DEFAULT NULL,
  `status_to`        ENUM('pending','review','approved','rejected','cancelled','rescheduled','completed') NOT NULL,
  `remarks`          TEXT            NULL DEFAULT NULL,
  `changed_by_type`  ENUM('admin','organizer','system') NOT NULL,
  `changed_by_id`    BIGINT UNSIGNED NULL DEFAULT NULL,
  `changed_by_name`  VARCHAR(255)    NULL DEFAULT NULL,
  `created_at`       TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `eh_request_index` (`event_request_id`),
  CONSTRAINT `fk_eh_request` FOREIGN KEY (`event_request_id`) REFERENCES `event_requests` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE 10: reports
-- Tracks generated reports for download/audit
-- ============================================================
CREATE TABLE `reports` (
  `id`           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`        VARCHAR(255)    NOT NULL,
  `type`         ENUM('event_requests','schedule_summary','organizer_summary',
                      'conflict_report','event_history','custom') NOT NULL,
  `filters`      JSON            NULL DEFAULT NULL,
  `file_path`    VARCHAR(500)    NULL DEFAULT NULL,
  `file_name`    VARCHAR(255)    NULL DEFAULT NULL,
  `generated_by` BIGINT UNSIGNED NULL DEFAULT NULL,
  `generated_at` TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at`   TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`   TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_reports_admin` FOREIGN KEY (`generated_by`) REFERENCES `admins` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE 11: system_settings
-- Key-value store for all system configuration
-- ============================================================
CREATE TABLE `system_settings` (
  `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `key`        VARCHAR(100)    NOT NULL,
  `value`      TEXT            NULL DEFAULT NULL,
  `label`      VARCHAR(255)    NULL DEFAULT NULL,
  `group`      VARCHAR(50)     NULL DEFAULT NULL,
  `type`       VARCHAR(20)     NOT NULL DEFAULT 'string',
  `created_at` TIMESTAMP       NULL DEFAULT NULL,
  `updated_at` TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `system_settings_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE 12: password_reset_tokens
-- ============================================================
CREATE TABLE `password_reset_tokens` (
  `email`      VARCHAR(255) NOT NULL,
  `token`      VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP    NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE 13: sessions
-- ============================================================
CREATE TABLE `sessions` (
  `id`            VARCHAR(255)    NOT NULL,
  `user_id`       BIGINT UNSIGNED NULL DEFAULT NULL,
  `ip_address`    VARCHAR(45)     NULL DEFAULT NULL,
  `user_agent`    TEXT            NULL DEFAULT NULL,
  `payload`       LONGTEXT        NOT NULL,
  `last_activity` INT             NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index`       (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE 14: cache
-- ============================================================
CREATE TABLE `cache` (
  `key`        VARCHAR(255) NOT NULL,
  `value`      MEDIUMTEXT   NOT NULL,
  `expiration` INT          NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
  `key`        VARCHAR(255) NOT NULL,
  `owner`      VARCHAR(255) NOT NULL,
  `expiration` INT          NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE 15: jobs
-- ============================================================
CREATE TABLE `jobs` (
  `id`           BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `queue`        VARCHAR(255)     NOT NULL,
  `payload`      LONGTEXT         NOT NULL,
  `attempts`     TINYINT UNSIGNED NOT NULL,
  `reserved_at`  INT UNSIGNED     NULL DEFAULT NULL,
  `available_at` INT UNSIGNED     NOT NULL,
  `created_at`   INT UNSIGNED     NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- ==================  DEFAULT SEED DATA  =====================
-- ============================================================

-- ── Admins ──────────────────────────────────────────────────
-- Passwords are bcrypt hash of: Admin@2026 and Staff@2026
INSERT INTO `admins` (`name`,`email`,`password`,`role`,`is_active`,`created_at`,`updated_at`) VALUES
('Admin User','admin@mgso.gov.ph','$2y$12$eImiTXuWVxfM37uY4JANjQe5kPT6Zv2gM6N.5tXXLblHHJAoq6fS6','admin',1,NOW(),NOW()),
('Staff User','staff@mgso.gov.ph','$2y$12$eImiTXuWVxfM37uY4JANjQe5kPT6Zv2gM6N.5tXXLblHHJAoq6fS6','staff',1,NOW(),NOW());

-- ── Event Types ─────────────────────────────────────────────
INSERT INTO `event_types` (`name`,`description`,`is_active`,`created_at`,`updated_at`) VALUES
('Sports Event',          'Athletic competitions, tournaments, clinics, and training activities.',1,NOW(),NOW()),
('Civic/Community Event', 'Assemblies, community programs, and civic activities.',               1,NOW(),NOW()),
('Government Training',   'Seminars, orientations, and training by government agencies.',        1,NOW(),NOW()),
('Academic Event',        'Graduation ceremonies, school programs, and educational activities.', 1,NOW(),NOW()),
('Cultural Program',      'Cultural shows, programs, and festivals.',                            1,NOW(),NOW()),
('Health Program',        'Health congresses, medical missions, and wellness activities.',       1,NOW(),NOW()),
('Other',                 'Other types of events not listed above.',                             1,NOW(),NOW());

-- ── Organizers ──────────────────────────────────────────────
-- Password for all sample organizers: Organizer@2026
INSERT INTO `organizers` (`first_name`,`last_name`,`email`,`password`,`phone`,`organization`,`position`,`is_active`,`is_verified`,`created_at`,`updated_at`) VALUES
('Juan',  'dela Cruz','juan.delacruz@brgy-sanjose.gov.ph', '$2y$12$eImiTXuWVxfM37uY4JANjQe5kPT6Zv2gM6N.5tXXLblHHJAoq6fS6','09171234567','Barangay San Jose Council','Barangay Captain',      1,1,NOW(),NOW()),
('Maria', 'Santos',   'maria.santos@mayors-office.gov.ph', '$2y$12$eImiTXuWVxfM37uY4JANjQe5kPT6Zv2gM6N.5tXXLblHHJAoq6fS6','09189876543',"Mayor's Office",           'Administrative Officer',1,1,NOW(),NOW()),
('Rosa',  'Garcia',   'rosa.garcia@deped-district.gov.ph', '$2y$12$eImiTXuWVxfM37uY4JANjQe5kPT6Zv2gM6N.5tXXLblHHJAoq6fS6','09201112233','DepEd District Office',    'District Supervisor',   1,1,NOW(),NOW()),
('Pedro', 'Reyes',    'pedro.reyes@mgso-sports.gov.ph',    '$2y$12$eImiTXuWVxfM37uY4JANjQe5kPT6Zv2gM6N.5tXXLblHHJAoq6fS6','09152223344','MGSO Sports Division',     'Sports Coordinator',    1,1,NOW(),NOW()),
('Ana',   'Lim',      'ana.lim@dilg-municipal.gov.ph',      '$2y$12$eImiTXuWVxfM37uY4JANjQe5kPT6Zv2gM6N.5tXXLblHHJAoq6fS6','09173334455','DILG Municipal Office',    'LGOO',                  1,1,NOW(),NOW());

-- ── Event Requests ──────────────────────────────────────────
INSERT INTO `event_requests`
  (`reference_number`,`organizer_id`,`event_type_id`,`event_name`,`event_purpose`,`event_description`,`expected_attendees`,`event_date`,`start_time`,`end_time`,`status`,`reviewed_by`,`reviewed_at`,`rejection_reason`,`admin_remarks`,`created_at`,`updated_at`)
VALUES
('REQ-2026-024',1,2,'Barangay General Assembly',       'Annual general assembly of Barangay San Jose.',   'Setup required the night before. Tables and chairs for 250 participants.',  250,'2026-12-03','08:00:00','12:00:00','pending', NULL,NULL,NULL,NULL,                                      NOW() - INTERVAL 5  DAY, NOW() - INTERVAL 5  DAY),
('REQ-2026-023',2,2,'Year-End Thanksgiving Program',   'Full-day community thanksgiving program.',        'Tables and chairs required. Sound system needed.',                         500,'2026-12-10','08:00:00','18:00:00','approved',1,   NOW() - INTERVAL 4 DAY, NULL,'Approved. Coordinate with MGSO for setup.', NOW() - INTERVAL 6  DAY, NOW() - INTERVAL 4  DAY),
('REQ-2026-022',4,1,'Municipal Sports Clinic',         'Basketball and volleyball clinic for youth.',     'Projector and scoring table needed.',                                      180,'2026-12-14','09:00:00','17:00:00','review',  NULL,NULL,NULL,NULL,                                      NOW() - INTERVAL 7  DAY, NOW() - INTERVAL 7  DAY),
('REQ-2026-021',5,3,'Civic Orientation Seminar',       'Orientation for newly elected barangay officials.','Projector and whiteboard needed.',                                       120,'2026-12-17','13:00:00','17:00:00','pending', NULL,NULL,NULL,NULL,                                      NOW() - INTERVAL 8  DAY, NOW() - INTERVAL 8  DAY),
('REQ-2026-020',3,4,'Graduation Ceremony Rehearsal',   'Rehearsal for the main graduation ceremony.',     'Stage setup and sound system required.',                                   300,'2026-12-20','08:00:00','12:00:00','approved',1,   NOW() - INTERVAL 9  DAY, NULL,NULL,                   NOW() - INTERVAL 10 DAY, NOW() - INTERVAL 9  DAY),
('REQ-2026-019',2,2,'Christmas Community Program',     'Gift-giving and Christmas program.',              'Sound system and chairs needed.',                                          400,'2026-12-24','16:00:00','22:00:00','approved',1,   NOW() - INTERVAL 10 DAY, NULL,NULL,                   NOW() - INTERVAL 12 DAY, NOW() - INTERVAL 10 DAY),
('REQ-2026-018',5,3,'Livelihood Skills Training',      'Free skills training program by DOLE.',           'Projector and whiteboard needed.',                                         150,'2026-12-21','08:00:00','17:00:00','pending', NULL,NULL,NULL,NULL,                                      NOW() - INTERVAL 11 DAY, NOW() - INTERVAL 11 DAY),
('REQ-2026-017',3,1,'Palarong Pambansa Eliminations',  'District eliminations for Palarong Pambansa.',    'Full court setup needed.',                                                 220,'2026-11-28','07:00:00','17:00:00','rejected',1,   NOW() - INTERVAL 15 DAY, 'Schedule conflict with existing event on the same date.',NULL, NOW() - INTERVAL 16 DAY, NOW() - INTERVAL 15 DAY),
('REQ-2026-016',1,6,'Barangay Health Congress',        'Annual health congress with free consultations.',  'Medical equipment and seating for 200.',                                  200,'2026-12-07','08:00:00','15:00:00','approved',1,   NOW() - INTERVAL 20 DAY, NULL,NULL,                   NOW() - INTERVAL 22 DAY, NOW() - INTERVAL 20 DAY),
('REQ-2026-015',2,2,'Youth Leadership Summit',         'Two-day summit for youth leaders.',               'Projector, tables and chairs needed.',                                     175,'2026-12-28','08:00:00','17:00:00','review',  NULL,NULL,NULL,NULL,                                      NOW() - INTERVAL 13 DAY, NOW() - INTERVAL 13 DAY);

-- ── Gymnasium Schedules ─────────────────────────────────────
INSERT INTO `gymnasium_schedules`
  (`event_request_id`,`event_title`,`organizer_name`,`event_type_id`,`event_date`,`start_time`,`end_time`,`status`,`created_by`,`created_at`,`updated_at`)
VALUES
(2,    'Year-End Thanksgiving Program',    "Mayor's Office",          2,'2026-12-10','08:00:00','18:00:00','approved',1,NOW(),NOW()),
(5,    'Graduation Ceremony Rehearsal',    'DepEd District Office',   4,'2026-12-20','08:00:00','12:00:00','approved',1,NOW(),NOW()),
(6,    'Christmas Community Program',      'Municipal Social Welfare', 2,'2026-12-24','16:00:00','22:00:00','approved',1,NOW(),NOW()),
(9,    'Barangay Health Congress',         'Municipal Health Office',  6,'2026-12-07','08:00:00','15:00:00','approved',1,NOW(),NOW()),
(NULL, 'Volleyball Tournament',            'MGSO Sports Division',    1,'2026-12-07','13:00:00','17:00:00','reserved',1,NOW(),NOW()),
(NULL, 'Municipal Foundation Day',         "Mayor's Office",          2,'2026-12-20','07:00:00','21:00:00','approved',1,NOW(),NOW()),
(NULL, 'Livelihood Training Program',      'DOLE Municipal Office',   3,'2026-12-21','08:00:00','17:00:00','reserved',1,NOW(),NOW()),
(NULL, 'Youth Sports Clinic',              'MGSO Sports Division',    1,'2026-12-28','08:00:00','17:00:00','approved',1,NOW(),NOW());

-- ── Event History ───────────────────────────────────────────
INSERT INTO `event_history` (`event_request_id`,`status_from`,`status_to`,`remarks`,`changed_by_type`,`changed_by_id`,`changed_by_name`,`created_at`) VALUES
(2, 'pending',  'approved', 'Request reviewed and approved.',              'admin',1,'Admin User', NOW() - INTERVAL 4  DAY),
(3, 'pending',  'review',   'Moved to review for schedule verification.',  'admin',1,'Admin User', NOW() - INTERVAL 6  DAY),
(5, 'pending',  'approved', 'Approved by admin.',                          'admin',1,'Admin User', NOW() - INTERVAL 9  DAY),
(6, 'pending',  'approved', 'Approved for Christmas Community Program.',   'admin',1,'Admin User', NOW() - INTERVAL 10 DAY),
(8, 'pending',  'rejected', 'Schedule conflict detected on Nov 28.',       'admin',1,'Admin User', NOW() - INTERVAL 15 DAY),
(9, 'pending',  'approved', 'Approved. Health Congress confirmed.',        'admin',1,'Admin User', NOW() - INTERVAL 20 DAY);

-- ── Notifications ───────────────────────────────────────────
INSERT INTO `notifications` (`recipient_type`,`recipient_id`,`title`,`message`,`type`,`event_request_id`,`is_read`,`created_at`,`updated_at`) VALUES
('admin',     1,'New Request Submitted',    'REQ-2026-024 — Barangay General Assembly has been submitted and is awaiting review.',                        'request_submitted', 1,0,NOW(),NOW()),
('admin',     1,'New Request Submitted',    'REQ-2026-022 — Municipal Sports Clinic has been submitted and is awaiting review.',                          'request_submitted', 3,0,NOW(),NOW()),
('admin',     1,'New Request Submitted',    'REQ-2026-021 — Civic Orientation Seminar has been submitted and is awaiting review.',                        'request_submitted', 4,0,NOW(),NOW()),
('organizer', 2,'Request Approved',         'Your event request REQ-2026-023 (Year-End Thanksgiving Program) has been approved by MGSO.',                 'request_approved',  2,0,NOW(),NOW()),
('organizer', 3,'Request Approved',         'Your event request REQ-2026-020 (Graduation Ceremony Rehearsal) has been approved.',                         'request_approved',  5,1,NOW(),NOW()),
('organizer', 2,'Request Approved',         'Your event request REQ-2026-019 (Christmas Community Program) has been approved.',                           'request_approved',  6,1,NOW(),NOW()),
('organizer', 3,'Request Rejected',         'Your event request REQ-2026-017 (Palarong Pambansa Eliminations) has been rejected due to a schedule conflict.','request_rejected',8,1,NOW(),NOW()),
('organizer', 2,'Upcoming Event Reminder',  'Reminder: Year-End Thanksgiving Program is scheduled on December 10, 2026 at 8:00 AM.',                      'upcoming_event',    2,0,NOW(),NOW()),
('admin',     1,'Schedule Conflict Alert',  'A schedule conflict was detected for REQ-2026-017 on November 28, 2026.',                                    'schedule_conflict', 8,1,NOW(),NOW());

-- ── Activity Logs ───────────────────────────────────────────
INSERT INTO `activity_logs` (`actor_type`,`actor_id`,`actor_name`,`actor_email`,`action`,`module`,`description`,`subject_type`,`subject_id`,`ip_address`,`log_type`,`created_at`) VALUES
('admin',     1,'Admin User',    'admin@mgso.gov.ph',                 'Login',            'Auth',           'Admin user logged in successfully.',                                                   NULL,          NULL,'192.168.1.5',  'info',    NOW() - INTERVAL 1  HOUR),
('admin',     1,'Admin User',    'admin@mgso.gov.ph',                 'Request Approved', 'Event Requests', 'Approved REQ-2026-023 — Year-End Thanksgiving Program.',                              'EventRequest', 2,  '192.168.1.5',  'success', NOW() - INTERVAL 4  DAY),
('admin',     1,'Admin User',    'admin@mgso.gov.ph',                 'Request Approved', 'Event Requests', 'Approved REQ-2026-020 — Graduation Ceremony Rehearsal.',                              'EventRequest', 5,  '192.168.1.5',  'success', NOW() - INTERVAL 9  DAY),
('admin',     1,'Admin User',    'admin@mgso.gov.ph',                 'Request Rejected', 'Event Requests', 'Rejected REQ-2026-017 — Palarong Pambansa Eliminations (schedule conflict).',        'EventRequest', 8,  '192.168.1.5',  'danger',  NOW() - INTERVAL 15 DAY),
('admin',     1,'Admin User',    'admin@mgso.gov.ph',                 'Settings Changed', 'Settings',       'Updated notification email to mgso@municipality.gov.ph.',                             NULL,          NULL,'192.168.1.5',  'warning', NOW() - INTERVAL 2  DAY),
('admin',     1,'Admin User',    'admin@mgso.gov.ph',                 'Schedule Updated', 'Schedule',       'Added event: Barangay Health Congress on Dec 07.',                                    'Schedule',     4,  '192.168.1.5',  'warning', NOW() - INTERVAL 3  DAY),
('admin',     2,'Staff User',    'staff@mgso.gov.ph',                 'Request Viewed',   'Event Requests', 'Viewed REQ-2026-022 — Municipal Sports Clinic details.',                              'EventRequest', 3,  '192.168.1.12', 'info',    NOW() - INTERVAL 2  DAY),
('admin',     2,'Staff User',    'staff@mgso.gov.ph',                 'Login',            'Auth',           'Staff user logged in successfully.',                                                   NULL,          NULL,'192.168.1.12', 'info',    NOW() - INTERVAL 3  DAY),
('organizer', 1,'Juan dela Cruz','juan.delacruz@brgy-sanjose.gov.ph','Request Created',   'Event Requests', 'Submitted REQ-2026-024 — Barangay General Assembly.',                                'EventRequest', 1,  '192.168.1.20', 'info',    NOW() - INTERVAL 5  DAY),
('organizer', 2,'Maria Santos',  'maria.santos@mayors-office.gov.ph','Request Created',   'Event Requests', 'Submitted REQ-2026-023 — Year-End Thanksgiving Program.',                            'EventRequest', 2,  '192.168.1.21', 'info',    NOW() - INTERVAL 6  DAY),
('organizer', 3,'Rosa Garcia',   'rosa.garcia@deped-district.gov.ph','Request Created',   'Event Requests', 'Submitted REQ-2026-020 — Graduation Ceremony Rehearsal.',                            'EventRequest', 5,  '192.168.1.22', 'info',    NOW() - INTERVAL 10 DAY),
('system',  NULL,'System',        NULL,                                'Conflict Detected','Conflict',       'Schedule conflict detected for REQ-2026-017 — overlaps with existing Nov 28 event.',  'EventRequest', 8,  NULL,           'danger',  NOW() - INTERVAL 15 DAY),
('admin',     1,'Admin User',    'admin@mgso.gov.ph',                 'User Created',     'Auth',           'Created new organizer account: pedro.reyes@mgso-sports.gov.ph.',                      'Organizer',    4,  '192.168.1.5',  'success', NOW() - INTERVAL 7  DAY);

-- ── System Settings ─────────────────────────────────────────
INSERT INTO `system_settings` (`key`,`value`,`label`,`group`,`type`,`created_at`,`updated_at`) VALUES
-- General
('system_name',        'MGSO-GymSched',                           'System Name',                'general',       'string', NOW(),NOW()),
('version',            '1.0.0',                                   'System Version',             'general',       'string', NOW(),NOW()),
('facility_name',      'Mena G. Valencia Gymnasium',              'Facility Name',              'general',       'string', NOW(),NOW()),
('office_name',        'Municipal General Services Office (MGSO)','Managing Office',            'general',       'string', NOW(),NOW()),
('office_address',     'Municipal Hall, Naujan, Oriental Mindoro','Office Address',             'general',       'string', NOW(),NOW()),
('office_phone',       '(043) 000-0000',                          'Contact Number',             'general',       'string', NOW(),NOW()),
('office_email',       'mgso@municipality.gov.ph',                'Official Email',             'general',       'string', NOW(),NOW()),
('office_hours',       'Monday to Friday, 8:00 AM to 5:00 PM',   'Office Hours',               'general',       'string', NOW(),NOW()),
('timezone',           'Asia/Manila',                             'Timezone',                   'general',       'string', NOW(),NOW()),
('online_requests',    '1',                                       'Online Request Submission',  'general',       'boolean',NOW(),NOW()),
('public_schedule',    '1',                                       'Public Schedule Visibility', 'general',       'boolean',NOW(),NOW()),
('maintenance_mode',   '0',                                       'Maintenance Mode',           'general',       'boolean',NOW(),NOW()),
-- Booking Rules
('min_advance_days',   '3',     'Min. Advance Booking (days)',    'booking',       'integer',NOW(),NOW()),
('max_advance_days',   '90',    'Max. Advance Booking (days)',    'booking',       'integer',NOW(),NOW()),
('max_duration_hours', '12',    'Max. Event Duration (hours)',    'booking',       'integer',NOW(),NOW()),
('auto_reject_days',   '7',     'Auto-Reject After (days)',       'booking',       'integer',NOW(),NOW()),
('operating_start',    '07:00', 'Operating Hours Start',          'booking',       'time',   NOW(),NOW()),
('operating_end',      '22:00', 'Operating Hours End',            'booking',       'time',   NOW(),NOW()),
-- Notifications
('notif_email',        'mgso@municipality.gov.ph','Notification Email',           'notifications','string', NOW(),NOW()),
('sender_name',        'MGSO-GymSched System',     'Sender Name',                 'notifications','string', NOW(),NOW()),
('notif_new_request',  '1','Notify on New Request',               'notifications','boolean',NOW(),NOW()),
('notif_status_update','1','Notify on Status Update',             'notifications','boolean',NOW(),NOW()),
('notif_conflict',     '1','Notify on Conflict Detected',         'notifications','boolean',NOW(),NOW()),
('notif_daily_summary','0','Daily Summary Report',                'notifications','boolean',NOW(),NOW()),
('notif_reminder',     '1','Event Reminder (3 days before)',      'notifications','boolean',NOW(),NOW()),
-- Security
('session_timeout',    '30','Session Timeout (minutes)',          'security','integer',NOW(),NOW()),
('max_login_attempts', '5', 'Max Login Attempts',                 'security','integer',NOW(),NOW()),
('min_password_length','8', 'Min. Password Length',               'security','integer',NOW(),NOW()),
('lockout_duration',   '15','Lockout Duration (minutes)',         'security','integer',NOW(),NOW()),
('log_all_actions',    '1', 'Log All Admin Actions',              'security','boolean',NOW(),NOW()),
('require_uppercase',  '1', 'Require Uppercase in Password',      'security','boolean',NOW(),NOW()),
('require_number',     '1', 'Require Number in Password',         'security','boolean',NOW(),NOW());

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- END: mgso_gymsched.sql
-- Import this file into phpMyAdmin or MySQL Workbench
-- Default admin credentials:
--   admin@mgso.gov.ph  /  Admin@2026
--   staff@mgso.gov.ph  /  Staff@2026
-- ============================================================
