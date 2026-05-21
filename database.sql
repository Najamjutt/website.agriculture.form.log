-- ═══════════════════════════════════════════════════════════
--  FarmLog Database Setup
--  Run this SQL in phpMyAdmin or MySQL CLI
-- ═══════════════════════════════════════════════════════════

CREATE DATABASE IF NOT EXISTS farmlog_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE farmlog_db;

-- ─── Users Table ─────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    full_name   VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    phone       VARCHAR(20),
    farm_name   VARCHAR(150),
    password    VARCHAR(255) NOT NULL,
    avatar_seed VARCHAR(50) DEFAULT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login  TIMESTAMP NULL
);

-- ─── Tasks Table ─────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS farm_tasks (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT NOT NULL,
    task_type   VARCHAR(100) NOT NULL,
    field_name  VARCHAR(100) DEFAULT NULL,
    area        DECIMAL(8,2) DEFAULT NULL,
    crop        VARCHAR(100) DEFAULT NULL,
    worker      VARCHAR(100) DEFAULT NULL,
    equipment   VARCHAR(150) DEFAULT NULL,
    start_date  DATE DEFAULT NULL,
    end_date    DATE DEFAULT NULL,
    cost        DECIMAL(10,2) DEFAULT 0,
    priority    ENUM('Low','Normal','High','Urgent') DEFAULT 'Normal',
    status      ENUM('Planned','In Progress','Done','Delayed') DEFAULT 'Planned',
    notes       TEXT DEFAULT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ─── Sample Demo User (password: demo1234) ───────────────────────────────────
-- You can log in with: demo@farmlog.com / demo1234
INSERT IGNORE INTO users (full_name, email, phone, farm_name, password, avatar_seed)
VALUES (
    'Demo Farmer',
    'demo@farmlog.com',
    '03001234567',
    'Green Valley Farm',
    '$2y$12$KIXb4bV6YX3Y.Lp/eN9zOeJx3T/BGHH5aMxaBP4cAYbkK0cX2K4fO',
    'GV'
);