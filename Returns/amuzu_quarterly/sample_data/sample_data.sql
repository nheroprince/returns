-- Sample Data for Amuzu Quarterly Returns
-- Includes Amuzu Manufacturing Ltd and Q3 2025 data

-- Insert admin user (password: admin123)
INSERT INTO `users` (`username`, `email`, `password_hash`, `role`, `full_name`, `is_active`) VALUES
('admin', 'admin@amuzu.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'System Administrator', 1),
('dataentry', 'dataentry@amuzu.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'data_entry', 'Data Entry Clerk', 1);

-- Note: Both passwords are 'admin123' (for demo purposes - change in production!)

-- Insert company: Amuzu Manufacturing Ltd
INSERT INTO `companies` (`name`, `licence_no`, `location`, `registration_no`, `contact_person`, `contact_email`, `contact_phone`, `is_active`) VALUES
('Amuzu Manufacturing Ltd', 'GFZB-2020-001234', 'Accra, Ghana', 'C123456789', 'John Amuzu', 'contact@amuzu.com', '+233 24 123 4567', 1);

-- Get company ID for reference (assuming it's ID 1)
SET @company_id = LAST_INSERT_ID();

-- Create Q3 2025 quarter record
INSERT INTO `quarters` (`company_id`, `quarter`, `year`, `status`, `submitted_by`) VALUES
(1, 3, 2025, 'submitted', 1);

SET @quarter_id = LAST_INSERT_ID();

-- Capital Investment Schedule for Q3 2025
INSERT INTO `capital_investment` (`quarter_id`, `company_id`, `quarter`, `year`, `capital_invested_current`, `capital_invested_cumulative`, `officer_name`, `signature_date`, `status`, `created_by`) VALUES
(@quarter_id, 1, 3, 2025, 1500000.00, 4500000.00, 'John Amuzu', '2025-09-30', 'submitted', 1);

-- Import Schedule - Ethanol and other products
INSERT INTO `import_schedule` (`quarter_id`, `product`, `gfzb_form9_serial_no`, `opening_stock_unit`, `opening_stock_volume`, `opening_stock_value`, `additional_stock_unit`, `additional_stock_volume`, `additional_stock_value`, `closing_stock_unit`, `closing_stock_volume`, `closing_stock_value`, `comments`, `created_by`) VALUES
(@quarter_id, 'Ethanol (95%)', 'GFZB-F9-2025-001', 'Liters', 50000.000, 150000.00, 'Liters', 200000.000, 600000.00, 'Liters', 150000.000, 450000.00, 'Ethanol import for Q3 2025 production', 1),
(@quarter_id, 'Sugar Cane Extract', 'GFZB-F9-2025-002', 'MT', 100.000, 50000.00, 'MT', 300.000, 150000.00, 'MT', 150.000, 75000.00, NULL, 1),
(@quarter_id, 'Flavoring Agents', 'GFZB-F9-2025-003', 'KG', 5000.000, 10000.00, 'KG', 15000.000, 30000.00, 'KG', 8000.000, 16000.00, NULL, 1);

-- Export Schedule
INSERT INTO `export_schedule` (`quarter_id`, `gcnet_entry_number`, `product`, `volume_mt`, `value_usd`, `created_by`) VALUES
(@quarter_id, 'GCNET-2025-EXP-001', 'Amuzu Bitter', 250.000, 875000.00, 1),
(@quarter_id, 'GCNET-2025-EXP-002', 'Amuzu Bitter Premium', 100.000, 450000.00, 1),
(@quarter_id, 'GCNET-2025-EXP-003', 'Amuzu Energy Drink', 150.000, 375000.00, 1);

-- Local Sales Schedule
INSERT INTO `local_sales_schedule` (`quarter_id`, `product`, `importer_name`, `volume_mt`, `value_usd`, `vat_duties_paid`, `fcvr_number`, `fcvr_date`, `created_by`) VALUES
(@quarter_id, 'Amuzu Bitter', 'Local Distributor A', 500.000, 1250000.00, 187500.00, 'FCVR-2025-001', '2025-07-15', 1),
(@quarter_id, 'Amuzu Bitter', 'Local Distributor B', 300.000, 750000.00, 112500.00, 'FCVR-2025-002', '2025-08-20', 1),
(@quarter_id, 'Amuzu Energy Drink', 'Local Distributor C', 200.000, 500000.00, 75000.00, 'FCVR-2025-003', '2025-09-10', 1);

-- Employment Schedule
INSERT INTO `employment_schedule` (`quarter_id`, `category`, `male_count`, `female_count`, `nationals_count`, `expatriates_count`, `total_count`, `created_by`) VALUES
(@quarter_id, 'managerial', 5, 2, 6, 1, 7, 1),
(@quarter_id, 'supervisory', 12, 8, 18, 2, 20, 1),
(@quarter_id, 'technical_skilled', 45, 15, 55, 5, 60, 1),
(@quarter_id, 'unskilled', 80, 40, 115, 5, 120, 1);

-- Salary/Wage Schedule
INSERT INTO `salary_wage_schedule` (`quarter_id`, `category`, `total_salary_usd`, `created_by`) VALUES
(@quarter_id, 'managerial', 87500.00, 1),
(@quarter_id, 'supervisory', 120000.00, 1),
(@quarter_id, 'technical_skilled', 270000.00, 1),
(@quarter_id, 'unskilled', 162000.00, 1);

-- Income Tax Schedule
INSERT INTO `income_tax_schedule` (`quarter_id`, `category`, `total_income_usd`, `total_tax_payable_usd`, `created_by`) VALUES
(@quarter_id, 'managerial', 87500.00, 26250.00, 1),
(@quarter_id, 'supervisory', 120000.00, 36000.00, 1),
(@quarter_id, 'technical_skilled', 270000.00, 81000.00, 1),
(@quarter_id, 'unskilled', 162000.00, 48600.00, 1);

-- Social Security Schedule
INSERT INTO `social_security_schedule` (`quarter_id`, `category`, `employer_contribution_usd`, `employee_contribution_usd`, `total_contribution_usd`, `created_by`) VALUES
(@quarter_id, 'managerial', 10937.50, 4375.00, 15312.50, 1),
(@quarter_id, 'supervisory', 15000.00, 6000.00, 21000.00, 1),
(@quarter_id, 'technical_skilled', 33750.00, 13500.00, 47250.00, 1),
(@quarter_id, 'unskilled', 20250.00, 8100.00, 28350.00, 1);

-- Environmental Report Schedule
INSERT INTO `environmental_report_schedule` (`quarter_id`, `epa_permit_date`, `product_activity`, `report_type`, `status`, `permit_number`, `created_by`) VALUES
(@quarter_id, '2025-01-15', 'Ethanol Production', 'Quarterly Environmental Report', 'Approved', 'EPA-PERMIT-2025-001', 1),
(@quarter_id, '2025-07-20', 'Waste Water Treatment', 'Quarterly Compliance Report', 'Pending Review', 'EPA-PERMIT-2025-002', 1);

-- Factories Inspectorate Certification Schedule
INSERT INTO `factories_inspectorate_schedule` (`quarter_id`, `certification_date`, `product_activity`, `certification_type`, `status`, `certificate_number`, `created_by`) VALUES
(@quarter_id, '2025-06-01', 'Beverage Manufacturing', 'Annual Safety Certification', 'Valid', 'FIC-2025-001', 1),
(@quarter_id, '2025-03-15', 'Factory Operations', 'Health & Safety Compliance', 'Valid', 'FIC-2025-002', 1);

-- Employees Training Schedule
INSERT INTO `employees_training_schedule` (`quarter_id`, `training_type`, `number_trained`, `training_description`, `cost_usd`, `created_by`) VALUES
(@quarter_id, 'nationals', 45, 'Quality Control & Production Management', 22500.00, 1),
(@quarter_id, 'nationals', 30, 'Safety Protocols & Emergency Response', 12000.00, 1),
(@quarter_id, 'expatriates', 3, 'Leadership & Management Training', 15000.00, 1);

-- Withholding Tax Schedule
INSERT INTO `withholding_tax_schedule` (`quarter_id`, `service_company`, `description`, `gross_value_usd`, `withholding_tax_percentage`, `withholding_tax_amount_usd`, `created_by`) VALUES
(@quarter_id, 'Consulting Services Ltd', 'Strategic Planning Consultation', 50000.00, 7.50, 3750.00, 1),
(@quarter_id, 'Legal Services Inc', 'Legal Advisory Services', 25000.00, 7.50, 1875.00, 1),
(@quarter_id, 'IT Solutions Ltd', 'IT Infrastructure Maintenance', 35000.00, 7.50, 2625.00, 1);

-- Vehicle Exemptions Schedule
INSERT INTO `vehicle_exemptions_schedule` (`quarter_id`, `vehicle_make`, `chassis_number`, `engine_number`, `registration_number`, `date_of_exemption`, `gfzb_form9_no`, `consignor_info`, `purchase_date`, `issuing_officer`, `created_by`) VALUES
(@quarter_id, 'Toyota Hilux', 'JTMHV05J904012345', '2KD-98765432', 'GR-2025-001', '2025-07-10', 'GFZB-F9-VEH-001', 'Toyota Ghana Ltd', '2025-07-01', 'Officer K. Mensah', 1),
(@quarter_id, 'Mercedes Benz Truck', 'WDB9066331F123456', 'OM904-12345678', 'GR-2025-002', '2025-08-15', 'GFZB-F9-VEH-002', 'Mercedes Benz Ghana', '2025-08-01', 'Officer K. Mensah', 1);

-- Sample audit log entries
INSERT INTO `audit_log` (`user_id`, `action`, `entity_type`, `entity_id`, `description`, `ip_address`) VALUES
(1, 'create', 'quarter', @quarter_id, 'Created Q3 2025 quarter for Amuzu Manufacturing Ltd', '127.0.0.1'),
(1, 'submit', 'quarter', @quarter_id, 'Submitted Q3 2025 quarterly returns', '127.0.0.1'),
(1, 'create', 'capital_investment', 1, 'Created capital investment entry for Q3 2025', '127.0.0.1');

