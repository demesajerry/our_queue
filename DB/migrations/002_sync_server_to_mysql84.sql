-- ============================================================================
-- Migration: 002_sync_server_to_mysql84.sql
-- Target:    MySQL 8.4.13 (local Laragon & wqs port 3307)
-- Source:    Production MariaDB 10.6.23 dump (DB/backup_12_10_26.sql)
-- Purpose:   Sync server database schema & performance indexes for MySQL 8.4.13
--            strict mode compatibility without any destructive operations.
--
-- RULES FOLLOWED:
--   - ZERO destructive SQL (NO DROP TABLE, NO DROP COLUMN, NO TRUNCATE, NO DROP INDEX)
--   - 100% idempotent (safe to re-run multiple times on MySQL 8.4.13 & wqs:3307)
--   - Does NOT hardcode a database name; uses DATABASE() so it runs against
--     whichever schema is currently selected (e.g., USE our_queue_server_copy;).
--
-- ============================================================================
-- PRE-IMPORT NOTE FOR LIVE DUMP ON wqs (MySQL 8.4.13, port 3307)
-- ============================================================================
-- MariaDB 10.6 dumps export DATE/TIME defaults as `DEFAULT current_timestamp()`,
-- which MySQL 8.4.13 rejects during CREATE TABLE with:
--   ERROR 1067 (42000): Invalid default value for 'date_created'
--
-- Before importing a MariaDB 10.6 dump onto MySQL 8.4.13, sanitize ONLY those
-- 4 column lines on a temporary copy of the dump (leaving the original backup
-- file unmodified):
--   1) queues.date_created:
--        `date_created` date NOT NULL DEFAULT current_timestamp(),
--      ->`date_created` date NOT NULL DEFAULT (curdate()),
--   2) queues.time_created:
--        `time_created` time NOT NULL DEFAULT current_timestamp(),
--      ->`time_created` time NOT NULL DEFAULT (curtime()),
--   3) window_status.date:
--        `date` date NOT NULL DEFAULT current_timestamp(),
--      ->`date` date NOT NULL DEFAULT (curdate()),
--   4) window_status.time:
--        `time` time DEFAULT current_timestamp(),
--      ->`time` time DEFAULT (curtime()),
-- ============================================================================

-- ----------------------------------------------------------------------------
-- SECTION 0: Pre-flight Zero-Date Verification (Read-Only)
-- ----------------------------------------------------------------------------
-- Audit of DB/backup_12_10_26.sql confirmed 0 zero dates across all temporal
-- columns. When running on a newer live dump on wqs:3307, verify 0 rows below
-- before applying ALTER TABLE under MySQL 8.4 NO_ZERO_DATE strict mode:
--
-- SELECT 'queues.date_created' AS col, COUNT(*) AS zero_rows
--   FROM `queues` WHERE CAST(`date_created` AS CHAR) LIKE '0000%'
-- UNION ALL
-- SELECT 'log_details.date', COUNT(*)
--   FROM `log_details` WHERE CAST(`date` AS CHAR) LIKE '0000%'
-- UNION ALL
-- SELECT 'log_details.logout_date', COUNT(*)
--   FROM `log_details` WHERE CAST(`logout_date` AS CHAR) LIKE '0000%'
-- UNION ALL
-- SELECT 'last_queue.date', COUNT(*)
--   FROM `last_queue` WHERE CAST(`date` AS CHAR) LIKE '0000%'
-- UNION ALL
-- SELECT 'user_token.expiration', COUNT(*)
--   FROM `user_token` WHERE CAST(`expiration` AS CHAR) LIKE '0000%'
-- UNION ALL
-- SELECT 'verification_code.datetime_created', COUNT(*)
--   FROM `verification_code` WHERE CAST(`datetime_created` AS CHAR) LIKE '0000%'
-- UNION ALL
-- SELECT 'window_status.date', COUNT(*)
--   FROM `window_status` WHERE CAST(`date` AS CHAR) LIKE '0000%';

-- ----------------------------------------------------------------------------
-- SECTION 1: MySQL 8.4 Strict-Mode Column Default & Nullability Alignment
-- ----------------------------------------------------------------------------
-- Ensures `queues` and `window_status` use MySQL 8.4 expression defaults
-- (CURDATE() / CURTIME()) instead of missing defaults or MariaDB syntax, and
-- keeps `queues.sex_at_birth` nullable (DEFAULT NULL) so strict-mode INSERTs
-- and legacy NULL rows never fail.

ALTER TABLE `queues`
  MODIFY COLUMN `date_created` DATE NOT NULL DEFAULT (CURDATE()),
  MODIFY COLUMN `time_created` TIME NOT NULL DEFAULT (CURTIME()),
  MODIFY COLUMN `sex_at_birth` VARCHAR(12) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL;

ALTER TABLE `window_status`
  MODIFY COLUMN `date` DATE NOT NULL DEFAULT (CURDATE()),
  MODIFY COLUMN `time` TIME DEFAULT (CURTIME());

-- ----------------------------------------------------------------------------
-- SECTION 2: Idempotent Performance Indexes (from 001_add_performance_indexes.sql)
-- ----------------------------------------------------------------------------
-- MySQL 8.4 does not support `ADD INDEX IF NOT EXISTS`. Each index below is
-- guarded via INFORMATION_SCHEMA.STATISTICS and dynamic SQL so repeated runs
-- are safe no-ops.

-- 2.1 queues.idx_queues_date_service_called_status
SET @idx_exists := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'queues'
    AND INDEX_NAME = 'idx_queues_date_service_called_status'
);
SET @sql := IF(
  @idx_exists = 0,
  'ALTER TABLE `queues` ADD INDEX `idx_queues_date_service_called_status` (`date_created`, `service_id`, `called`, `status`)',
  'SELECT ''SKIP: queues.idx_queues_date_service_called_status already exists'' AS migration_status'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- 2.2 queues.idx_queues_date_window_called
SET @idx_exists := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'queues'
    AND INDEX_NAME = 'idx_queues_date_window_called'
);
SET @sql := IF(
  @idx_exists = 0,
  'ALTER TABLE `queues` ADD INDEX `idx_queues_date_window_called` (`date_created`, `window_id`, `called`)',
  'SELECT ''SKIP: queues.idx_queues_date_window_called already exists'' AS migration_status'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- 2.3 user_token.idx_user_token_session_id
SET @idx_exists := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'user_token'
    AND INDEX_NAME = 'idx_user_token_session_id'
);
SET @sql := IF(
  @idx_exists = 0,
  'ALTER TABLE `user_token` ADD INDEX `idx_user_token_session_id` (`session_id`)',
  'SELECT ''SKIP: user_token.idx_user_token_session_id already exists'' AS migration_status'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- 2.4 queue_details.idx_qd_names
SET @idx_exists := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'queue_details'
    AND INDEX_NAME = 'idx_qd_names'
);
SET @sql := IF(
  @idx_exists = 0,
  'ALTER TABLE `queue_details` ADD INDEX `idx_qd_names` (`olname`, `ofname`)',
  'SELECT ''SKIP: queue_details.idx_qd_names already exists'' AS migration_status'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- 2.5 queue_details.idx_qd_trans_code
SET @idx_exists := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'queue_details'
    AND INDEX_NAME = 'idx_qd_trans_code'
);
SET @sql := IF(
  @idx_exists = 0,
  'ALTER TABLE `queue_details` ADD INDEX `idx_qd_trans_code` (`trans_code`)',
  'SELECT ''SKIP: queue_details.idx_qd_trans_code already exists'' AS migration_status'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- ----------------------------------------------------------------------------
-- SECTION 3: Post-Migration Verification Query (Read-Only)
-- ----------------------------------------------------------------------------
SELECT TABLE_NAME, INDEX_NAME, GROUP_CONCAT(COLUMN_NAME ORDER BY SEQ_IN_INDEX SEPARATOR ', ') AS indexed_columns
FROM INFORMATION_SCHEMA.STATISTICS
WHERE TABLE_SCHEMA = DATABASE()
  AND (
    (TABLE_NAME = 'queues' AND INDEX_NAME IN ('idx_queues_date_service_called_status', 'idx_queues_date_window_called'))
    OR (TABLE_NAME = 'user_token' AND INDEX_NAME = 'idx_user_token_session_id')
    OR (TABLE_NAME = 'queue_details' AND INDEX_NAME IN ('idx_qd_names', 'idx_qd_trans_code'))
  )
GROUP BY TABLE_NAME, INDEX_NAME
ORDER BY TABLE_NAME, INDEX_NAME;
