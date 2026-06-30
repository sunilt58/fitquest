-- =============================================
-- FitQuest — database setup
-- phpMyAdmin → fitquest_db → SQL タブに貼り付けて実行
-- =============================================

------------------Users-----------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    password   VARCHAR(255),
    google_id  VARCHAR(100),
    avatar     VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-----------------Workouts-----------------------------------------------------
CREATE TABLE IF NOT EXISTS workouts (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT DEFAULT NULL,
    date       DATE NOT NULL,
    exercise   VARCHAR(100) NOT NULL,
    sets       INT,
    reps       INT,
    weight     DECIMAL(5,1),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-----------------AI Reports----------------------------------------------------
CREATE TABLE IF NOT EXISTS ai_reports (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT DEFAULT NULL,
    week_start  DATE NOT NULL,
    report_text TEXT,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
