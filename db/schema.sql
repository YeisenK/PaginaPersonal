-- ============================================================
--  Esquema MySQL / MariaDB para blog + admin
--  Ejecutar UNA vez en phpMyAdmin (Hostinger)
-- ============================================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';

CREATE TABLE IF NOT EXISTS admin_users (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(64)  NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS posts (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug          VARCHAR(96)  NOT NULL UNIQUE,
    title         VARCHAR(200) NOT NULL,
    excerpt       VARCHAR(300) NULL,
    body_md       MEDIUMTEXT   NOT NULL,
    tags          VARCHAR(200) NULL,
    status        ENUM('draft','published') NOT NULL DEFAULT 'draft',
    created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    published_at  DATETIME     NULL,
    INDEX idx_status_date (status, published_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS login_attempts (
    ip        VARCHAR(45) PRIMARY KEY,
    attempts  INT UNSIGNED NOT NULL DEFAULT 0,
    last_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
