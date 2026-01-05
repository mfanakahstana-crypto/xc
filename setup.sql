-- trade-vault Database Setup Script
-- Run this script to create the database and table

-- Create database (optional - you can create this manually)
CREATE DATABASE IF NOT EXISTS mobiea CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Use the database
USE mobiea;

-- Create admins table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    display_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    whatsapp VARCHAR(50),
    instagram VARCHAR(255),
    tiktok VARCHAR(255),
    telegram VARCHAR(255),
    password VARCHAR(255) NOT NULL,
    mt_file VARCHAR(255),
    account_type ENUM('broker', 'register') DEFAULT 'broker',
    status ENUM('pending', 'active', 'inactive') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create a default super admin account (optional)
-- Password: Admin@123 (you should change this after first login)
INSERT INTO admins (
    full_name, 
    display_name, 
    email, 
    password, 
    account_type, 
    status
) VALUES (
    'Super Admin',
    'System Administrator',
    'admin@tradevault.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'register',
    'active'
);

-- Note: The default password for admin@trade-vault.com is: Admin@123
-- Please change this immediately after your first login!