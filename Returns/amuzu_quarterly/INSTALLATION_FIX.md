# Quick Installation Fix

## Issue: Apache Directory Listing

If you're seeing a directory listing when accessing `http://localhost/amuzu`, this guide will help fix it.

## Solution

### Option 1: Access the Public Directory Directly (Recommended)

The application should be accessed via:
```
http://localhost/amuzu/public/
```

Or:
```
http://localhost/amuzu/public/index.php
```

### Option 2: Set Up Virtual Host (Best for Production)

1. Edit `C:\xampp\apache\conf\extra\httpd-vhosts.conf`
2. Add:

```apache
<VirtualHost *:80>
    DocumentRoot "C:/xampp/htdocs/amuzu/public"
    ServerName amuzu.local
    <Directory "C:/xampp/htdocs/amuzu/public">
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

3. Edit `C:\Windows\System32\drivers\etc\hosts` (as Administrator):
```
127.0.0.1    amuzu.local
```

4. Restart Apache
5. Access: `http://amuzu.local`

### Option 3: Move Files (Simple Fix)

If you want to access directly at `http://localhost/amuzu`:

1. Copy contents of `public/` folder to the `amuzu/` root:
   ```bash
   # From amuzu_quarterly directory:
   copy public\*.* amuzu\
   ```

2. Update `config/app.php`:
   ```php
   'base_url' => '/amuzu',
   ```

3. Update all paths in code (not recommended - better to use Option 1 or 2)

## What Was Fixed

1. ✅ Created `.htaccess` files to prevent directory listing
2. ✅ Updated `base_url` in config to match `/amuzu/public`
3. ✅ Added security rules to deny access to sensitive directories

## Current Setup

- **Project Location**: `C:\xampp\htdocs\amuzu_quarterly\` (or wherever you placed it)
- **Web Access**: Should be via `http://localhost/amuzu/public/`
- **If showing directory listing**: Access `http://localhost/amuzu/public/index.php` directly

## Testing

After fixing, you should see:
- Login page at `http://localhost/amuzu/public/`
- No directory listing
- Proper redirects working

## Still Having Issues?

1. Check Apache `mod_rewrite` is enabled
2. Check `.htaccess` files exist
3. Check file permissions
4. Verify XAMPP is running
5. Check Apache error logs: `C:\xampp\apache\logs\error.log`

