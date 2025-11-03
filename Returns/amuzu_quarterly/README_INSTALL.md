# Quick Fix: Apache Directory Listing Issue

## Problem
You're seeing a directory listing at `http://localhost/amuzu` instead of the application.

## Solution

### Step 1: Access the Correct URL
The application is in the `public/` folder. Access it directly:

```
http://localhost/amuzu/public/
```

Or:
```
http://localhost/amuzu/public/index.php
```

### Step 2: Verify .htaccess Files
Two `.htaccess` files should now be created:
- `/amuzu/.htaccess` - Root level (prevents directory listing)
- `/amuzu/public/.htaccess` - Public directory (configured for the app)

### Step 3: Check Apache Configuration
Make sure `mod_rewrite` is enabled in XAMPP:
1. Open `C:\xampp\apache\conf\httpd.conf`
2. Find and uncomment: `LoadModule rewrite_module modules/mod_rewrite.so`
3. Restart Apache

### Step 4: Test
After accessing `http://localhost/amuzu/public/`, you should see:
- Login page (not directory listing)
- Can navigate to dashboard after login

## Alternative: If files are directly in /amuzu

If your project files are directly in `/amuzu` (not `/amuzu_quarterly`), you may need to:

1. **Move the public folder contents** to the root, OR
2. **Update the base URL** in `config/app.php`:
   ```php
   'base_url' => '/amuzu',  // Remove /public
   ```

But the recommended structure keeps `public/` as the web root.

## File Structure Should Be:
```
amuzu/ (or amuzu_quarterly/)
├── .htaccess          ← Prevents root directory listing
├── public/
│   ├── .htaccess      ← Public directory config
│   ├── index.php      ← Entry point
│   ├── login.php
│   ├── dashboard.php
│   └── ...
├── app/
├── config/
└── ...
```

## Still Not Working?

1. Check Apache error logs: `C:\xampp\apache\logs\error.log`
2. Verify PHP is running: Create `public/test.php` with `<?php phpinfo(); ?>`
3. Check file permissions (shouldn't be an issue on Windows)
4. Try accessing: `http://localhost/amuzu/public/login.php` directly

