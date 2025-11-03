# Fix: "Admin user not found" Error

## The Problem
The application is working, but the database doesn't have any users. You need to create the admin user.

## Solution: Import Sample Data or Create User Manually

### Method 1: Import Sample Data (Recommended)

1. **Open phpMyAdmin**: `http://localhost/phpmyadmin`

2. **Select database**: Click on `amuzu_quarterly` in the left sidebar

3. **Click "Import" tab** at the top

4. **Choose file**: Click "Choose File" and select:
   ```
   C:\xampp\htdocs\amuzu_quarterly\sample_data\sample_data.sql
   ```
   (Or wherever your project files are)

5. **Click "Go"** button at the bottom

6. **Wait for success message**

7. **Try login again** with:
   - Username: `admin`
   - Password: `admin123`

### Method 2: Create User Manually (Quick Fix)

1. **Open phpMyAdmin**: `http://localhost/phpmyadmin`

2. **Select database**: Click `amuzu_quarterly`

3. **Click "SQL" tab** at the top

4. **Copy and paste** this SQL:

```sql
INSERT INTO `users` (`username`, `email`, `password_hash`, `role`, `full_name`, `is_active`) 
VALUES (
    'admin', 
    'admin@amuzu.com', 
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 
    'admin', 
    'System Administrator', 
    1
);
```

5. **Click "Go"**

6. **Verify**: You should see "1 row inserted"

7. **Try login** with: `admin` / `admin123`

### Method 3: Use the SQL File

1. Open `CREATE_ADMIN_USER.sql` file from the project
2. Copy the SQL content
3. Paste into phpMyAdmin SQL tab
4. Click "Go"

## Verify Users Exist

After creating users, verify in phpMyAdmin:

1. Click on `users` table
2. Click "Browse" tab
3. You should see at least one user (admin)

## Login Credentials

After importing sample data or creating user:

- **Admin**: 
  - Username: `admin`
  - Password: `admin123`

- **Data Entry** (if sample data imported):
  - Username: `dataentry`
  - Password: `admin123`

## If Database Doesn't Exist

If you get "database doesn't exist" error:

1. In phpMyAdmin, click "New" in left sidebar
2. Database name: `amuzu_quarterly`
3. Collation: `utf8mb4_unicode_ci`
4. Click "Create"
5. Then import `migrations/schema.sql` first
6. Then import `sample_data/sample_data.sql`

## Quick Checklist

- [ ] Database `amuzu_quarterly` exists
- [ ] Schema imported (`schema.sql`)
- [ ] Sample data imported (`sample_data.sql`) OR admin user created manually
- [ ] Users table has at least 1 row
- [ ] Try login with admin/admin123

