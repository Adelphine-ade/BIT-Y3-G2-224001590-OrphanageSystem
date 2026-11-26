CREATE DATABASE IF NOT EXISTS orphanage_system_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE orphanage_system_db;

-- 1. USERS: authentication and account administration
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('main_admin', 'admin', 'staff') NOT NULL DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

-- 2. CHILDREN
CREATE TABLE IF NOT EXISTS children (
    child_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    dob DATE NOT NULL,
    gender ENUM('Male', 'Female') NOT NULL,
    admission_date DATE NOT NULL,
    health_notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. SPONSORS
CREATE TABLE IF NOT EXISTS sponsors (
    sponsor_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NULL,
    phone VARCHAR(30) NULL,
    country VARCHAR(100) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 4. DONATIONS
CREATE TABLE IF NOT EXISTS donations (
    donation_id INT AUTO_INCREMENT PRIMARY KEY,
    sponsor_id INT NOT NULL,
    child_id INT NULL,
    amount DECIMAL(12,2) NOT NULL,
    donated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    purpose VARCHAR(255) NULL,

    CONSTRAINT fk_donation_sponsor
        FOREIGN KEY (sponsor_id)
        REFERENCES sponsors(sponsor_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    CONSTRAINT fk_donation_child
        FOREIGN KEY (child_id)
        REFERENCES children(child_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;
