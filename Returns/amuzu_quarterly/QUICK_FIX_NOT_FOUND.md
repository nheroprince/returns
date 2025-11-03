# Quick Fix: "Not Found" Error

## The Problem
You're seeing: "The requested URL was not found on this server"

This means Apache can't find the file at that path.

## Step-by-Step Fix

### Step 1: Find Your Project Location
1. Open Windows Explorer
2. Navigate to your project folder
3. Check the full path (e.g., `C:\xampp\htdocs\amuzu_quarterly\`)

### Step 2: Determine Your Correct URL

Your URL should be:
```
http://localhost/[FOLDER_NAME]/public/
```

Where `[FOLDER_NAME]` is the name of your folder inside `htdocs`.

**Examples:**
- Folder: `C:\xampp\htdocs\amuzu_quarterly\` → URL: `http://localhost/amuzu_quarterly/public/`
- Folder: `C:\xampp\htdocs\amuzu\` → URL: `http://localhost/amuzu/public/`

### Step 3: Try These URLs (in order)

1. `http://localhost/amuzu_quarterly/public/info.php`
2. `http://localhost/amuzu/public/info.php`
3. `http://localhost/info.php` (if you moved public files to root)

**The one that works shows the file location info.**

### Step 4: If Files Aren't in htdocs

**Move your project to htdocs:**
1. Copy `amuzu_quarterly` folder
2. Paste into `C:\xampp\htdocs\`
3. Access: `http://localhost/amuzu_quarterly/public/`

### Step 5: Update Config

Once you find the working URL, update `config/app.php`:

```php
'base_url' => '/amuzu_quarterly/public',  // Change to match your folder name
```

## Quick Test

1. **Create** a file `C:\xampp\htdocs\test.php` with:
   ```php
   <?php echo "Works!"; ?>
   ```

2. **Access:** `http://localhost/test.php`

3. **If this works**, Apache is working - the issue is just the path.

## Still Not Working?

1. Check Apache is running in XAMPP Control Panel
2. Verify `http://localhost` shows XAMPP dashboard
3. Check your folder is actually inside `htdocs`
4. Try accessing `info.php` to see file locations

## Alternative: Direct File Access

If you can't get the URL working, you can:

1. **Copy contents** of `public/` folder
2. **Paste** directly into `htdocs` (or a subfolder)
3. **Update paths** in `config/app.php` accordingly

But the proper way is to keep the structure and use the correct URL path.

