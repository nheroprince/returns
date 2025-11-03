-- Quick SQL to create admin user if sample data wasn't imported
-- Run this in phpMyAdmin SQL tab

-- Make sure you're in the amuzu_quarterly database first
USE amuzu_quarterly;

-- Insert admin user (password: admin123)
INSERT INTO `users` (`username`, `email`, `password_hash`, `role`, `full_name`, `is_active`) 
VALUES (
    'admin', 
    'admin@amuzu.com', 
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 
    'admin', 
    'System Administrator', 
    1
)
ON DUPLICATE KEY UPDATE 
    email = VALUES(email),
    password_hash = VALUES(password_hash),
    role = VALUES(role),
    full_name = VALUES(full_name),
    is_active = VALUES(is_active);

-- Insert data entry user (password: admin123)
INSERT INTO `users` (`username`, `email`, `password_hash`, `role`, `full_name`, `is_active`) 
VALUES (
    'dataentry', 
    'dataentry@amuzu.com', 
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 
    'data_entry', 
    'Data Entry Clerk', 
    1
)
ON DUPLICATE KEY UPDATE 
    email = VALUES(email),
    password_hash = VALUES(password_hash),
    role = VALUES(role),
    full_name = VALUES(full_name),
    is_active = VALUES(is_active);

-- Verify users were created
SELECT id, username, email, role, is_active FROM users;

