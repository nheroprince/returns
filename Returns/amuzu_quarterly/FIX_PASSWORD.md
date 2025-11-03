# Fix: Password Verification Failed

## Problem
The admin user exists but the password hash doesn't match 'admin123'.

## Quick Fix Options

### Method 1: Use Web Tool (Easiest)

1. **Access:** `http://localhost/amuzu/public/reset_password.php`

2. **Fill in the form:**
   - Username: `admin`
   - New Password: `admin123`

3. **Click "Reset Password"**

4. **Try login** with: `admin` / `admin123`

### Method 2: Run SQL in phpMyAdmin

1. **Open phpMyAdmin**: `http://localhost/phpmyadmin`

2. **Select database**: `amuzu_quarterly`

3. **Click "SQL" tab**

4. **Paste this SQL:**
```sql
UPDATE `users` 
SET `password_hash` = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' 
WHERE `username` = 'admin';
```

5. **Click "Go"**

6. **Verify**: Should see "1 row affected"

7. **Try login** with: `admin` / `admin123`

### Method 3: Use the SQL File

1. Open `FIX_PASSWORD.sql` from the project
2. Copy the SQL content
3. Paste into phpMyAdmin SQL tab
4. Click "Go"

## Verify Password is Fixed

After resetting, test in debug page:
- Access: `http://localhost/amuzu/public/test_connection.php`
- Should see: "✅ Password 'admin123' is CORRECT"

## Login After Fix

1. Go to: `http://localhost/amuzu/public/login.php`
2. Username: `admin`
3. Password: `admin123`
4. Click "Sign In"

Should work now! ✅

## Security Note

After fixing passwords, delete these files for security:
- `reset_password.php`
- `create_user.php`

