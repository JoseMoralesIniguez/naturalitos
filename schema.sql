CREATE DATABASE IF NOT EXISTS base_login_app;
USE base_login_app;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    oauth_provider ENUM('google', 'facebook', 'local') NOT NULL DEFAULT 'local',
    oauth_uid VARCHAR(100) NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    picture VARCHAR(255) NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY oauth_provider_uid (oauth_provider, oauth_uid)
);
