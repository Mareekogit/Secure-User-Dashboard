CREATE DATABASE IF NOT EXISTS user_dashboard
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE user_dashboard;

DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,

    alias VARCHAR(50) NOT NULL UNIQUE,
    first_name VARCHAR(80) NOT NULL,
    last_name VARCHAR(80) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',

    phone VARCHAR(30) NULL,

    address_line1 VARCHAR(190) NULL,
    address_line2 VARCHAR(190) NULL,
    city VARCHAR(80) NULL,
    postal_code VARCHAR(20) NULL,
    country VARCHAR(80) NULL,

    notes TEXT NULL,
    status ENUM('active', 'disabled') NOT NULL DEFAULT 'active',

    reset_token VARCHAR(255) NULL,
    reset_token_expires DATETIME NULL,


    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP

);

INSERT INTO users (
    alias,
    first_name,
    last_name,
    email,
    password_hash,
    role,
    status
) Values (
    'admin',
    'Admin',
    'User',
    'admin@example.com',
    '$2y$10$p5nKzGeruxgY05jhF99Hce52HpEfaYPRg/uzz/jn4II4neDVj5jHi',
    'admin',
    'active'
);