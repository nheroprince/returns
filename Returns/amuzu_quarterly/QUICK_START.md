# Quick Start Guide

## Access the Application

**Direct URL** (Works immediately):
```
http://localhost/amuzu/public/login.php
```

**Or via index**:
```
http://localhost/amuzu/public/
```

## Default Login Credentials

- **Username**: `admin`
- **Password**: `admin123`

## If You See Directory Listing

The root `/amuzu` folder is showing a directory listing. This is normal - the application runs from the `public/` subfolder.

**Solution**: Always access via `/amuzu/public/` or click on the `public/` folder in the directory listing.

## Fix Directory Listing (Optional)

To prevent the directory listing at `/amuzu`:

1. **Enable mod_rewrite** in `C:\xampp\apache\conf\httpd.conf`:
   - Find: `#LoadModule rewrite_module modules/mod_rewrite.so`
   - Remove the `#` to uncomment it

2. **Set AllowOverride** in the same file:
   - Find the section: `<Directory "C:/xampp/htdocs">`
   - Ensure it has: `AllowOverride All`

3. **Restart Apache**

4. Now `http://localhost/amuzu` will redirect to `http://localhost/amuzu/public/`

But you can use the app immediately by going directly to `/amuzu/public/`!

