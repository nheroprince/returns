-- Schema Updates and Enhancements
-- Run this file if you have an existing database to add missing indexes and field improvements
-- If you get "Duplicate key name" errors, the indexes already exist and can be skipped

-- Add missing indexes to Employment Schedule
ALTER TABLE `employment_schedule` 
  ADD INDEX `idx_quarter` (`quarter_id`);

ALTER TABLE `employment_schedule` 
  ADD INDEX `idx_category` (`category`);

-- Add missing indexes to Salary/Wage Schedule  
ALTER TABLE `salary_wage_schedule` 
  ADD INDEX `idx_quarter` (`quarter_id`);

ALTER TABLE `salary_wage_schedule` 
  ADD INDEX `idx_category` (`category`);

-- Improve Employees Training Schedule
-- Change training_description to TEXT for longer descriptions
ALTER TABLE `employees_training_schedule` 
  MODIFY COLUMN `training_description` text DEFAULT NULL;

-- Add index on training_type for better query performance
ALTER TABLE `employees_training_schedule` 
  ADD INDEX `idx_training_type` (`training_type`);

-- Note: If you encounter "Duplicate key name" errors, the indexes already exist.
-- You can safely ignore those errors or check for existing indexes first using:
-- SHOW INDEXES FROM table_name;
