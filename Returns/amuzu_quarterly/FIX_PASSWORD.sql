-- Quick SQL to fix admin password
-- Run this in phpMyAdmin SQL tab

USE amuzu_quarterly;

-- Reset admin password to 'admin123'
UPDATE `users` 
SET `password_hash` = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' 
WHERE `username` = 'admin';

-- Reset dataentry password to 'admin123' (if exists)
UPDATE `users` 
SET `password_hash` = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' 
WHERE `username` = 'dataentry';

-- Verify the update
SELECT username, role, 
       SUBSTRING(password_hash, 1, 30) as hash_preview 
FROM users 
WHERE username IN ('admin', 'dataentry');

-- Expected result: password_hash should start with: $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi

