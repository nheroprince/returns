# Quick Fix: Move Files to htdocs

## Current Situation
Your files are in: `C:\Users\user\Documents\Returns\amuzu_quarterly\`

But Apache serves from: `C:\xampp\htdocs\`

## Solution: Copy to htdocs

### Option 1: Copy Entire Folder (Recommended)

1. **Open Windows Explorer**
2. **Navigate to:** `C:\Users\user\Documents\Returns\`
3. **Right-click** on `amuzu_quarterly` folder
4. **Select:** Copy
5. **Navigate to:** `C:\xampp\htdocs\`
6. **Right-click** and **Paste**
7. **Access:** `http://localhost/amuzu_quarterly/public/`

### Option 2: Use Command Line (Faster)

Open PowerShell **as Administrator** and run:

```powershell
# Copy folder to htdocs
Copy-Item "C:\Users\user\Documents\Returns\amuzu_quarterly" "C:\xampp\htdocs\amuzu_quarterly" -Recurse
```

Then access: `http://localhost/amuzu_quarterly/public/`

## After Moving Files

1. **Verify files exist** in `C:\xampp\htdocs\amuzu_quarterly\public\`
2. **Access:** `http://localhost/amuzu_quarterly/public/info.php`
   - This should show file location info
3. **Update** `config/app.php`:
   ```php
   'base_url' => '/amuzu_quarterly/public',
   ```

## Test Access

Try these URLs after moving:
- `http://localhost/amuzu_quarterly/public/info.php` ← Should work
- `http://localhost/amuzu_quarterly/public/login.php` ← Should work
- `http://localhost/amuzu_quarterly/public/test_connection.php` ← Should work

## Alternative: Don't Move Files

If you don't want to move files, you can set up a Virtual Host (more advanced).

But **moving to htdocs is the simplest solution** and recommended for XAMPP.

