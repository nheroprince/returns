# Fix: Apache Directory Listing Showing

## Current Issue
You're seeing a directory listing at `http://localhost/amuzu` instead of the application.

## Why This Happens
Apache shows directory listings when:
1. No `index.php` or `index.html` file exists in the directory
2. `.htaccess` file is not being processed (mod_rewrite disabled or AllowOverride not set)
3. DirectoryIndex directive is not working

## Quick Fixes

### Solution 1: Access Public Directory Directly (Immediate Fix)
Simply access:
```
http://localhost/amuzu/public/
```
or
```
http://localhost/amuzu/public/index.php
```

### Solution 2: Enable mod_rewrite in Apache

1. **Open Apache config**: `C:\xampp\apache\conf\httpd.conf`

2. **Find and uncomment** (remove the `#`):
   ```apache
   LoadModule rewrite_module modules/mod_rewrite.so
   ```

3. **Find the section for your htdocs directory** and ensure:
   ```apache
   <Directory "C:/xampp/htdocs">
       Options Indexes FollowSymLinks
       AllowOverride All
       Require all granted
   </Directory>
   ```
   Make sure `AllowOverride All` is set (not `AllowOverride None`)

4. **Restart Apache** in XAMPP Control Panel

5. **Clear browser cache** and try `http://localhost/amuzu` again

### Solution 3: Verify Files Exist

Check these files exist:
- ✅ `amuzu_quarterly/.htaccess` (root level)
- ✅ `amuzu_quarterly/index.php` (root level - redirects to public)
- ✅ `amuzu_quarterly/public/.htaccess` (public directory)
- ✅ `amuzu_quarterly/public/index.php` (public directory)

### Solution 4: Test .htaccess Processing

Create a test file `amuzu_quarterly/test_htaccess.php`:
```php
<?php
echo "If you see this, PHP is working";
?>
```

Then create `amuzu_quarterly/.htaccess_test`:
```apache
# Test file
Deny from all
```

Try accessing `http://localhost/amuzu/test_htaccess.php` - if you see "403 Forbidden", .htaccess is working.

### Solution 5: Manual Redirect in index.php

The root `index.php` file should handle the redirect. If `.htaccess` isn't working, the PHP redirect in `index.php` should still work.

Try accessing:
```
http://localhost/amuzu/index.php
```

This should redirect you to the public folder.

## Verify Setup

After fixing, test these URLs:

1. `http://localhost/amuzu` → Should redirect to `/amuzu/public/`
2. `http://localhost/amuzu/public/` → Should show login page
3. `http://localhost/amuzu/public/index.php` → Should show login page
4. `http://localhost/amuzu/index.php` → Should redirect to `/amuzu/public/`

## If Still Not Working

### Check Apache Error Log
Look in: `C:\xampp\apache\logs\error.log`

Look for:
- "mod_rewrite" errors
- ".htaccess" permission errors
- Any other relevant errors

### Alternative: Use Virtual Host (Recommended for Production)

1. Edit `C:\xampp\apache\conf\extra\httpd-vhosts.conf`:
```apache
<VirtualHost *:80>
    DocumentRoot "C:/xampp/htdocs/amuzu_quarterly/public"
    ServerName amuzu.local
    <Directory "C:/xampp/htdocs/amuzu_quarterly/public">
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

2. Edit `C:\Windows\System32\drivers\etc\hosts` (as Administrator):
```
127.0.0.1    amuzu.local
```

3. Restart Apache

4. Access: `http://amuzu.local` (no public folder needed!)

## Current Status

✅ Files created:
- `.htaccess` in root
- `index.php` in root (PHP redirect)
- `.htaccess` in public/
- `index.php` in public/

⚠️ Next Steps:
1. Ensure `mod_rewrite` is enabled
2. Ensure `AllowOverride All` is set
3. Restart Apache
4. Test access

## Quick Command to Check

Open PowerShell/CMD in XAMPP directory and run:
```bash
# Check if mod_rewrite is loaded
C:\xampp\apache\bin\httpd.exe -M | findstr rewrite
```

Should output: `rewrite_module` if enabled.

