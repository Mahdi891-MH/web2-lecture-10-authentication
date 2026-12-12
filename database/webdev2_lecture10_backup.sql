-- Lecture 10: database preparation. No existing tables are dropped.
CREATE DATABASE IF NOT EXISTS webdev2_lecture10
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE webdev2_lecture10;
CREATE TABLE IF NOT EXISTS students (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(30) NULL,
    department VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

USE webdev2_lecture10;
INSERT INTO students (name, email, phone, department) VALUES
('Ahmad', 'ahmad@example.com', '0700000001', 'Software Engineering'),
('Sara', 'sara@example.com', NULL, 'Computer Science'),
('Ali', 'ali@example.com', '0700000003', 'Information Technology');

-- Fictional local test accounts. Never use these passwords in production.
INSERT INTO users (name, email, password, role) VALUES
('Demo Admin', 'admin@example.com', '$2y$12$Pcjx.s2IKLEu61uBK/zgRu4sjDnQUFHCt.tZXzmF37etd39F6Cdqq', 'admin'),
('Demo User', 'user@example.com', '$2y$12$3IvV49TgClaZaN20h8Bl6.ej6FC9lumUG1MmXuzeHN4DNtBThd/oK', 'user');
