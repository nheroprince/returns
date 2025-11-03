# Amuzu Quarterly Returns System

A production-ready web application for managing quarterly returns across multiple schedules for Amuzu Manufacturing Ltd.

## Features

- **13 Schedule Types**: Capital Investment, Import, Export, Local Sales, Employment, Salary/Wage, Income Tax, Social Security, Environmental Report, Factories Inspectorate, Employees Training, Withholding Tax, Vehicle Exemptions
- **User Management**: Role-based access control (Admin & Data Entry)
- **Quarter Management**: Create and manage quarterly submissions
- **Draft & Submit**: Save drafts before final submission
- **PDF Export**: Printable forms matching original layout
- **CSV Export**: Bulk data export for reporting
- **Audit Logging**: Track all user actions
- **File Uploads**: Secure document storage
- **Dashboard**: Summary statistics and quick access

## Prerequisites

- **XAMPP** (Windows/Mac/Linux)
  - PHP 8.1 or higher
  - MySQL/MariaDB 5.7+
  - Apache Web Server
- **PHP Extensions** (usually included in XAMPP):
  - `pdo_mysql`
  - `gd` (for image handling)
  - `mbstring`
  - `openssl`

## Installation

### Step 1: Install XAMPP

1. Download XAMPP from [https://www.apachefriends.org/](https://www.apachefriends.org/)
2. Install XAMPP following the installer instructions
3. Start Apache and MySQL from the XAMPP Control Panel

### Step 2: Setup Project

1. **Copy project files** to XAMPP's `htdocs` folder:
   ```
   Copy: amuzu_quarterly/
   To: C:\xampp\htdocs\amuzu_quarterly\ (Windows)
       /Applications/XAMPP/htdocs/amuzu_quarterly/ (Mac)
       /opt/lampp/htdocs/amuzu_quarterly/ (Linux)
   ```

2. **Create database**:
   - Open phpMyAdmin: `http://localhost/phpmyadmin`
   - Click "New" to create a database
   - Name it: `amuzu_quarterly`
   - Click "Create"

3. **Import database schema**:
   - In phpMyAdmin, select `amuzu_quarterly` database
   - Click "Import" tab
   - Choose file: `migrations/schema.sql`
   - Click "Go"

4. **Import sample data**:
   - Still in `amuzu_quarterly` database
   - Click "Import" tab again
   - Choose file: `sample_data/sample_data.sql`
   - Click "Go"

### Step 3: Configure Database

1. Open `config/database.php`
2. Update database credentials if needed (default XAMPP settings are usually fine):
   ```php
   'host' => 'localhost',
   'dbname' => 'amuzu_quarterly',
   'username' => 'root',
   'password' => '',  // XAMPP default is empty
   ```

### Step 4: Set Permissions

1. **Create uploads directory** (should already exist):
   ```
   amuzu_quarterly/uploads/
   ```
2. **Set write permissions** (if needed):
   - Windows: Usually not needed
   - Mac/Linux: `chmod 755 uploads/`

### Step 5: Access Application

1. Open browser and navigate to:
   ```
   http://localhost/amuzu_quarterly/public/
   ```
2. You should see the login page

## Default Login Credentials

After importing sample data, use these credentials:

- **Admin**:
  - Username: `admin`
  - Password: `admin123`

- **Data Entry**:
  - Username: `dataentry`
  - Password: `admin123`

**⚠️ Important**: Change these passwords immediately in production!

## Creating First Admin User

If you skipped sample data import:

1. Create database manually using `schema.sql`
2. Insert admin user using this SQL:
   ```sql
   INSERT INTO users (username, email, password_hash, role, full_name, is_active) 
   VALUES ('admin', 'admin@amuzu.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'System Administrator', 1);
   ```
   (Password is: `admin123`)

Or use phpMyAdmin's SQL tab to execute the above.

## Project Structure

```
amuzu_quarterly/
├── app/
│   ├── Controllers/          # (Future use - currently inline)
│   ├── Models/              # Data models (User, Company, Quarter, etc.)
│   ├── Views/               # View templates (layout.php)
│   ├── bootstrap.php        # Application bootstrap
│   └── helpers.php          # Helper functions
├── config/
│   ├── database.php         # Database configuration
│   └── app.php              # Application configuration
├── migrations/
│   └── schema.sql          # Database schema
├── sample_data/
│   └── sample_data.sql     # Sample data (Amuzu Q3 2025)
├── public/
│   ├── schedules/          # Schedule CRUD pages
│   ├── admin/              # Admin pages
│   ├── index.php           # Entry point
│   ├── login.php           # Login page
│   ├── dashboard.php       # Dashboard
│   └── quarters.php        # Quarter management
├── uploads/                # File uploads directory
├── backups/                # Database backups
├── tests/                  # Test scripts
└── README.md               # This file
```

## Usage Guide

### 1. Creating a Quarter

1. Login as admin or data entry user
2. Navigate to "Quarters" in sidebar
3. Click "Create Quarter"
4. Select Company, Quarter (Q1-Q4), and Year
5. Click "Create"

### 2. Filling Schedules

1. From Quarters list, click "View" on a quarter
2. Click on any schedule link (e.g., "Capital Investment")
3. Fill in the form fields
4. Click "Save Draft" to save work
5. Click "Submit Final" when ready (cannot edit after submission)

### 3. Submitting a Quarter

1. Fill all required schedules
2. Go back to Quarters list
3. Click "View" on the quarter
4. Review all schedules
5. Click "Submit Quarter" button

### 4. Exporting Reports

1. **PDF Export**:
   - From any schedule or quarter view
   - Click "Export PDF" button
   - Browser will open printable version
   - Use browser's "Save as PDF" or Print to PDF

2. **CSV Export**:
   - Go to Admin > Reports
   - Apply filters (year, quarter, company)
   - Click "Export CSV"
   - File will download

### 5. User Management (Admin Only)

1. Navigate to Admin > Manage Users
2. Click "Create User"
3. Fill in details and assign role
4. For password reset, click "Reset Password" next to user

## Running Tests

### Smoke Test Script

A basic smoke test is included:

1. Open `tests/smoke_test.php` in browser:
   ```
   http://localhost/amuzu_quarterly/tests/smoke_test.php
   ```
2. The script will test:
   - Database connection
   - User authentication
   - Sample data insertion
   - Form validation

### Manual Testing Checklist

- [ ] Login with admin credentials
- [ ] Create a new quarter
- [ ] Add entries to all schedules
- [ ] Save drafts and submit final
- [ ] Export PDF
- [ ] Export CSV
- [ ] View audit log
- [ ] Create new user
- [ ] Test role-based access

## Backup & Restore

### Creating Backup

**Option 1: Using Admin Interface**
1. Login as admin
2. Go to Admin > Backup
3. Click "Create Backup Now"
4. Download backup file from list

**Option 2: Using phpMyAdmin**
1. Select `amuzu_quarterly` database
2. Click "Export" tab
3. Choose "Quick" or "Custom" method
4. Click "Go" to download SQL file

**Option 3: Using Command Line** (if mysqldump available)
```bash
mysqldump -u root -p amuzu_quarterly > backup.sql
```

### Restoring Backup

1. Open phpMyAdmin
2. Select `amuzu_quarterly` database
3. Click "Import" tab
4. Choose backup SQL file
5. Click "Go"

### Scheduled Backups

For production, set up cron job (Linux/Mac) or Task Scheduler (Windows) to run backups:

**Linux/Mac Cron:**
```bash
# Edit crontab
crontab -e

# Add daily backup at 2 AM
0 2 * * * mysqldump -u root -p'password' amuzu_quarterly > /path/to/backups/backup_$(date +\%Y-\%m-\%d).sql
```

## Troubleshooting

### Database Connection Error

- Check `config/database.php` credentials
- Verify MySQL is running in XAMPP Control Panel
- Ensure database `amuzu_quarterly` exists

### Page Not Found (404)

- Verify Apache is running
- Check that files are in `htdocs/amuzu_quarterly/`
- Ensure `.htaccess` is not blocking (shouldn't be needed)

### File Upload Errors

- Check `uploads/` directory exists
- Verify write permissions on `uploads/`
- Check PHP `upload_max_filesize` in `php.ini`

### Session Errors

- Ensure PHP sessions directory is writable
- Check `session.save_path` in `php.ini`

### PDF Export Not Working

- PDF export uses browser's print functionality
- For advanced PDF generation, install Dompdf via Composer:
  ```bash
  composer require dompdf/dompdf
  ```

## Security Notes

- Change default passwords immediately
- Use strong passwords in production
- Keep XAMPP updated
- Consider using HTTPS in production
- Regularly backup database
- Review audit logs for suspicious activity

## Database Schema

See `docs/er_diagram.png` or `docs/er_diagram.txt` for entity relationship diagram.

Main tables:
- `users` - User accounts
- `companies` - Company information
- `quarters` - Quarterly periods
- `*_schedule` - Individual schedule tables
- `file_uploads` - Uploaded documents
- `audit_log` - Activity logs

## Development

### Adding New Schedule

1. Create table in `migrations/schema.sql`
2. Add schedule name to `config/app.php` under `schedules`
3. Create CRUD page in `public/schedules/[schedule_name].php`
4. Follow pattern from existing schedules

### Customization

- **Styling**: Modify `app/Views/layout.php` for global styles
- **Email**: Add email functionality in `app/Models/` (requires SMTP config)
- **Advanced PDF**: Integrate Dompdf library
- **API**: Add REST API endpoints in `public/api/`

## Support

For issues or questions:
1. Check Troubleshooting section above
2. Review audit logs for errors
3. Check PHP error logs in XAMPP
4. Verify all prerequisites are installed

## License

Internal use for Amuzu Manufacturing Ltd.

## Version

Current Version: 1.0.0

---

**Built with**: PHP 8.1+, MySQL, Bootstrap 5, jQuery (minimal)

**Last Updated**: 2025

