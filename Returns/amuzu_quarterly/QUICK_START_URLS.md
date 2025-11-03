# Quick Start - Access URLs

## ✅ Correct URLs (Files in htdocs)

If your files are in `C:\xampp\htdocs\amuzu_quarterly\`:

- **Login:** `http://localhost/amuzu_quarterly/public/login.php`
- **Test:** `http://localhost/amuzu_quarterly/public/test_connection.php`
- **Info:** `http://localhost/amuzu_quarterly/public/info.php`

## ❌ "Not Found" Error?

**This means files are NOT in htdocs!**

### Quick Fix:

**Option 1: Copy Folder (Windows Explorer)**
1. Go to: `C:\Users\user\Documents\Returns\`
2. Copy `amuzu_quarterly` folder
3. Paste into: `C:\xampp\htdocs\`
4. Access: `http://localhost/amuzu_quarterly/public/login.php`

**Option 2: PowerShell Command**
```powershell
Copy-Item "C:\Users\user\Documents\Returns\amuzu_quarterly" "C:\xampp\htdocs\amuzu_quarterly" -Recurse -Force
```

## Verify Setup

1. Check file exists: `C:\xampp\htdocs\amuzu_quarterly\public\login.php`
2. Access: `http://localhost/amuzu_quarterly/public/info.php`
3. If you see the info page → Files are in the right place!
4. If you get "Not Found" → Files need to be copied to htdocs

## Default Login

- **Username:** `admin`
- **Password:** `admin123`

