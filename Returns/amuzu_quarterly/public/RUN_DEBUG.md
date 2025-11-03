# Run Debug Scripts

## Quick Debug Steps

### Step 1: Run Connection Test
Open in your browser:
```
http://localhost/amuzu/public/test_connection.php
```

This will check:
- ✅ PHP version and extensions
- ✅ File structure
- ✅ Database configuration
- ✅ Database connection
- ✅ Users table existence
- ✅ Default users
- ✅ Password verification
- ✅ Session functionality

### Step 2: Run Full Debug
Open in your browser:
```
http://localhost/amuzu/public/login_debug.php
```

This provides detailed diagnostics.

### Step 3: Check Common Issues

#### Issue: Database Connection Failed
**Fix:**
1. Open `config/database.php`
2. Verify settings match your XAMPP:
   ```php
   'host' => 'localhost',
   'dbname' => 'amuzu_quarterly',
   'username' => 'root',
   'password' => '',  // XAMPP default is empty
   ```
3. Ensure MySQL is running in XAMPP Control Panel
4. Create database in phpMyAdmin if it doesn't exist

#### Issue: Users Table Not Found
**Fix:**
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Create database: `amuzu_quarterly`
3. Import `migrations/schema.sql`
4. Run test again

#### Issue: No Users Found
**Fix:**
1. Import `sample_data/sample_data.sql` in phpMyAdmin
2. This creates:
   - Admin user: `admin` / `admin123`
   - Data entry: `dataentry` / `admin123`

#### Issue: Password Verification Failed
**Fix:** Run this SQL in phpMyAdmin:
```sql
UPDATE users 
SET password_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' 
WHERE username = 'admin';
```

#### Issue: Session Errors
**Fix:**
1. Check PHP session directory is writable
2. Clear browser cookies
3. Try in incognito/private mode

## Expected Test Results

### ✅ All Tests Pass
You should see all green checkmarks (✅). Then:
1. Go to: `http://localhost/amuzu/public/login.php`
2. Login with: `admin` / `admin123`
3. Should redirect to dashboard

### ❌ Some Tests Fail
1. Read the error messages
2. Follow the fix suggestions
3. Run test again
4. Repeat until all pass

## Quick Checklist

Before testing, ensure:
- [ ] XAMPP is running (Apache + MySQL)
- [ ] Database `amuzu_quarterly` exists
- [ ] Schema imported (`schema.sql`)
- [ ] Sample data imported (`sample_data.sql`)
- [ ] `config/database.php` has correct credentials

## Still Having Issues?

1. Check Apache error log: `C:\xampp\apache\logs\error.log`
2. Check PHP error log (if enabled)
3. Enable display_errors in `bootstrap.php` (already done)
4. Share the test output for further help

