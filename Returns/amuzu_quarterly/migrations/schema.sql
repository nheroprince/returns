-- Amuzu Quarterly Returns Database Schema
-- Compatible with MySQL 5.7+ / MariaDB 10.3+

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

-- Users table
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL UNIQUE,
  `email` varchar(100) NOT NULL UNIQUE,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','data_entry') NOT NULL DEFAULT 'data_entry',
  `full_name` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `idx_username` (`username`),
  KEY `idx_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Companies table
CREATE TABLE IF NOT EXISTS `companies` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `licence_no` varchar(50) DEFAULT NULL,
  `location` varchar(200) DEFAULT NULL,
  `registration_no` varchar(50) DEFAULT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `contact_email` varchar(100) DEFAULT NULL,
  `contact_phone` varchar(20) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `idx_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Quarters reference table
CREATE TABLE IF NOT EXISTS `quarters` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `quarter` tinyint(1) NOT NULL CHECK (`quarter` IN (1,2,3,4)),
  `year` int(4) NOT NULL,
  `status` enum('draft','submitted','approved') NOT NULL DEFAULT 'draft',
  `submitted_at` datetime DEFAULT NULL,
  `submitted_by` int(11) DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `approved_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_quarter` (`company_id`,`quarter`,`year`),
  KEY `idx_company_quarter` (`company_id`,`year`,`quarter`),
  KEY `idx_submitted_by` (`submitted_by`),
  KEY `idx_approved_by` (`approved_by`),
  FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`submitted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Capital Investment Schedule
CREATE TABLE IF NOT EXISTS `capital_investment` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quarter_id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `quarter` tinyint(1) NOT NULL,
  `year` int(4) NOT NULL,
  `capital_invested_current` decimal(15,2) NOT NULL DEFAULT 0.00,
  `capital_invested_cumulative` decimal(15,2) NOT NULL DEFAULT 0.00,
  `officer_name` varchar(100) DEFAULT NULL,
  `officer_signature_path` varchar(255) DEFAULT NULL,
  `signature_date` date DEFAULT NULL,
  `status` enum('draft','submitted') NOT NULL DEFAULT 'draft',
  `created_by` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_capital_quarter` (`quarter_id`),
  KEY `idx_company_quarter` (`company_id`,`year`,`quarter`),
  KEY `idx_created_by` (`created_by`),
  FOREIGN KEY (`quarter_id`) REFERENCES `quarters` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Import Schedule
CREATE TABLE IF NOT EXISTS `import_schedule` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quarter_id` int(11) NOT NULL,
  `product` varchar(200) NOT NULL,
  `gfzb_form9_serial_no` varchar(50) DEFAULT NULL,
  `opening_stock_unit` varchar(20) DEFAULT NULL,
  `opening_stock_volume` decimal(15,3) DEFAULT 0.000,
  `opening_stock_value` decimal(15,2) DEFAULT 0.00,
  `additional_stock_unit` varchar(20) DEFAULT NULL,
  `additional_stock_volume` decimal(15,3) DEFAULT 0.000,
  `additional_stock_value` decimal(15,2) DEFAULT 0.00,
  `closing_stock_unit` varchar(20) DEFAULT NULL,
  `closing_stock_volume` decimal(15,3) DEFAULT 0.000,
  `closing_stock_value` decimal(15,2) DEFAULT 0.00,
  `comments` text DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_quarter` (`quarter_id`),
  KEY `idx_product` (`product`),
  KEY `idx_created_by` (`created_by`),
  FOREIGN KEY (`quarter_id`) REFERENCES `quarters` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Export Schedule
CREATE TABLE IF NOT EXISTS `export_schedule` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quarter_id` int(11) NOT NULL,
  `gcnet_entry_number` varchar(50) NOT NULL,
  `product` varchar(200) NOT NULL,
  `volume_mt` decimal(15,3) NOT NULL DEFAULT 0.000,
  `value_usd` decimal(15,2) NOT NULL DEFAULT 0.00,
  `created_by` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_quarter` (`quarter_id`),
  KEY `idx_product` (`product`),
  KEY `idx_created_by` (`created_by`),
  FOREIGN KEY (`quarter_id`) REFERENCES `quarters` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Local Sales Schedule
CREATE TABLE IF NOT EXISTS `local_sales_schedule` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quarter_id` int(11) NOT NULL,
  `product` varchar(200) NOT NULL,
  `importer_name` varchar(200) NOT NULL,
  `volume_mt` decimal(15,3) NOT NULL DEFAULT 0.000,
  `value_usd` decimal(15,2) NOT NULL DEFAULT 0.00,
  `vat_duties_paid` decimal(15,2) DEFAULT 0.00,
  `fcvr_number` varchar(50) DEFAULT NULL,
  `fcvr_date` date DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_quarter` (`quarter_id`),
  KEY `idx_product` (`product`),
  KEY `idx_created_by` (`created_by`),
  FOREIGN KEY (`quarter_id`) REFERENCES `quarters` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Employment Schedule
CREATE TABLE IF NOT EXISTS `employment_schedule` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quarter_id` int(11) NOT NULL,
  `category` enum('managerial','supervisory','technical_skilled','unskilled') NOT NULL,
  `male_count` int(11) NOT NULL DEFAULT 0,
  `female_count` int(11) NOT NULL DEFAULT 0,
  `nationals_count` int(11) NOT NULL DEFAULT 0,
  `expatriates_count` int(11) NOT NULL DEFAULT 0,
  `total_count` int(11) NOT NULL DEFAULT 0,
  `created_by` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_category_quarter` (`quarter_id`,`category`),
  KEY `idx_quarter` (`quarter_id`),
  KEY `idx_category` (`category`),
  KEY `idx_created_by` (`created_by`),
  FOREIGN KEY (`quarter_id`) REFERENCES `quarters` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Salary/Wage Schedule
CREATE TABLE IF NOT EXISTS `salary_wage_schedule` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quarter_id` int(11) NOT NULL,
  `category` enum('managerial','supervisory','technical_skilled','unskilled') NOT NULL,
  `total_salary_usd` decimal(15,2) NOT NULL DEFAULT 0.00,
  `created_by` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_category_quarter` (`quarter_id`,`category`),
  KEY `idx_quarter` (`quarter_id`),
  KEY `idx_category` (`category`),
  KEY `idx_created_by` (`created_by`),
  FOREIGN KEY (`quarter_id`) REFERENCES `quarters` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Income Tax Schedule
CREATE TABLE IF NOT EXISTS `income_tax_schedule` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quarter_id` int(11) NOT NULL,
  `category` enum('managerial','supervisory','technical_skilled','unskilled') NOT NULL,
  `total_income_usd` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_tax_payable_usd` decimal(15,2) NOT NULL DEFAULT 0.00,
  `created_by` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_category_quarter` (`quarter_id`,`category`),
  KEY `idx_created_by` (`created_by`),
  FOREIGN KEY (`quarter_id`) REFERENCES `quarters` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Social Security Schedule
CREATE TABLE IF NOT EXISTS `social_security_schedule` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quarter_id` int(11) NOT NULL,
  `category` enum('managerial','supervisory','technical_skilled','unskilled') NOT NULL,
  `employer_contribution_usd` decimal(15,2) NOT NULL DEFAULT 0.00,
  `employee_contribution_usd` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_contribution_usd` decimal(15,2) NOT NULL DEFAULT 0.00,
  `created_by` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_category_quarter` (`quarter_id`,`category`),
  KEY `idx_created_by` (`created_by`),
  FOREIGN KEY (`quarter_id`) REFERENCES `quarters` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Environmental Report Schedule
CREATE TABLE IF NOT EXISTS `environmental_report_schedule` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quarter_id` int(11) NOT NULL,
  `epa_permit_date` date DEFAULT NULL,
  `product_activity` varchar(200) NOT NULL,
  `report_type` varchar(100) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `permit_number` varchar(50) DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_quarter` (`quarter_id`),
  KEY `idx_created_by` (`created_by`),
  FOREIGN KEY (`quarter_id`) REFERENCES `quarters` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Factories Inspectorate Certification Schedule
CREATE TABLE IF NOT EXISTS `factories_inspectorate_schedule` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quarter_id` int(11) NOT NULL,
  `certification_date` date DEFAULT NULL,
  `product_activity` varchar(200) NOT NULL,
  `certification_type` varchar(100) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `certificate_number` varchar(50) DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_quarter` (`quarter_id`),
  KEY `idx_created_by` (`created_by`),
  FOREIGN KEY (`quarter_id`) REFERENCES `quarters` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Employees Training Schedule
CREATE TABLE IF NOT EXISTS `employees_training_schedule` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quarter_id` int(11) NOT NULL,
  `training_type` enum('nationals','expatriates') NOT NULL,
  `number_trained` int(11) NOT NULL DEFAULT 0,
  `training_description` text DEFAULT NULL,
  `cost_usd` decimal(15,2) NOT NULL DEFAULT 0.00,
  `created_by` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_quarter` (`quarter_id`),
  KEY `idx_training_type` (`training_type`),
  KEY `idx_created_by` (`created_by`),
  FOREIGN KEY (`quarter_id`) REFERENCES `quarters` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Withholding Tax Schedule
CREATE TABLE IF NOT EXISTS `withholding_tax_schedule` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quarter_id` int(11) NOT NULL,
  `service_company` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `gross_value_usd` decimal(15,2) NOT NULL DEFAULT 0.00,
  `withholding_tax_percentage` decimal(5,2) DEFAULT 0.00,
  `withholding_tax_amount_usd` decimal(15,2) NOT NULL DEFAULT 0.00,
  `created_by` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_quarter` (`quarter_id`),
  KEY `idx_created_by` (`created_by`),
  FOREIGN KEY (`quarter_id`) REFERENCES `quarters` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Vehicle Exemptions Schedule
CREATE TABLE IF NOT EXISTS `vehicle_exemptions_schedule` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quarter_id` int(11) NOT NULL,
  `vehicle_make` varchar(100) NOT NULL,
  `chassis_number` varchar(50) NOT NULL,
  `engine_number` varchar(50) DEFAULT NULL,
  `registration_number` varchar(50) DEFAULT NULL,
  `date_of_exemption` date DEFAULT NULL,
  `gfzb_form9_no` varchar(50) DEFAULT NULL,
  `consignor_info` varchar(200) DEFAULT NULL,
  `purchase_date` date DEFAULT NULL,
  `issuing_officer` varchar(100) DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_quarter` (`quarter_id`),
  KEY `idx_created_by` (`created_by`),
  FOREIGN KEY (`quarter_id`) REFERENCES `quarters` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- File Uploads table
CREATE TABLE IF NOT EXISTS `file_uploads` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `schedule_type` varchar(50) NOT NULL,
  `schedule_id` int(11) NOT NULL,
  `original_filename` varchar(255) NOT NULL,
  `stored_filename` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_size` bigint(20) NOT NULL,
  `mime_type` varchar(100) NOT NULL,
  `uploaded_by` int(11) NOT NULL,
  `uploaded_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_schedule` (`schedule_type`,`schedule_id`),
  KEY `idx_uploaded_by` (`uploaded_by`),
  FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Audit Log table
CREATE TABLE IF NOT EXISTS `audit_log` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(50) NOT NULL,
  `entity_type` varchar(50) NOT NULL,
  `entity_id` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_action` (`action`),
  KEY `idx_entity` (`entity_type`,`entity_id`),
  KEY `idx_created_at` (`created_at`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

