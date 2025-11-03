<?php
/**
 * Application Configuration
 */

return [
    'app_name' => 'Amuzu Quarterly Returns',
    'app_version' => '1.0.0',
    'base_url' => '/amuzu/public',
    'timezone' => 'Africa/Accra',
    'session_name' => 'amuzu_session',
    'session_lifetime' => 7200, // 2 hours
    
    // File upload settings
    'upload_dir' => __DIR__ . '/../uploads/',
    'upload_max_size' => 10 * 1024 * 1024, // 10MB
    'upload_allowed_types' => ['image/jpeg', 'image/png', 'image/jpg', 'application/pdf'],
    
    // Security
    'csrf_token_name' => 'csrf_token',
    'password_min_length' => 8,
    
    // Pagination
    'items_per_page' => 20,
    
    // Schedules list
    'schedules' => [
        'capital_investment' => 'Capital Investment',
        'import_schedule' => 'Import Schedule',
        'export_schedule' => 'Export Schedule',
        'local_sales_schedule' => 'Local Sales Schedule',
        'employment_schedule' => 'Employment Schedule',
        'salary_wage_schedule' => 'Salary/Wage Schedule',
        'income_tax_schedule' => 'Income Tax Schedule',
        'social_security_schedule' => 'Social Security Schedule',
        'environmental_report_schedule' => 'Environmental Report',
        'factories_inspectorate_schedule' => 'Factories Inspectorate Certification',
        'employees_training_schedule' => 'Employees Training',
        'withholding_tax_schedule' => 'Withholding Tax',
        'vehicle_exemptions_schedule' => 'Vehicle Exemptions',
    ],
];

