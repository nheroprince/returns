# File Location Guide - Fix "Not Found" Error

## The Problem
You're getting "Not Found" error, which means Apache can't find the files.

## Check Your File Location

### Step 1: Verify Where Your Files Are

Your project should be located at one of these locations:
- `C:\xampp\htdocs\amuzu_quarterly\`
- `C:\xampp\htdocs\amuzu\`
- Or wherever you copied the files

### Step 2: Check the Folder Name

The folder name in `htdocs` determines your URL:

**If folder is:** `C:\xampp\htdocs\amuzu_quarterly\`
**Access via:** `http://localhost/amuzu_quarterly/public/`

**If folder is:** `C:\xampp\htdocs\amuzu\`
**Access via:** `http://localhost/amuzu/public/`

**If folder is:** `C:\xampp\htdocs\Returns\amuzu_quarterly\`
**Access via:** `http://localhost/Returns/amuzu_quarterly/public/`

## Step 3: Find Your Correct URL

1. **Find your project folder** in Windows Explorer
2. **Note the folder name** (e.g., `amuzu`, `amuzu_quarterly`, etc.)
3. **Verify it's inside** `C:\xampp\htdocs\`
4. **Access:** `http://localhost/[FOLDER_NAME]/public/`

## Quick Test

Try these URLs one by one until one works:

1. `http://localhost/amuzu_quarterly/public/`
2. `http://localhost/amuzu/public/`
3. `http://localhost/Returns/amuzu_quarterly/public/`
4. `http://localhost/[your-folder-name]/public/`

## Verify Files Exist

Check if these files exist in your project:
- `public/index.php`
- `public/login.php`
- `public/test_connection.php`

If they don't exist, you may need to copy/recreate them.

## Common Solutions

### Solution 1: Move Files to htdocs

If files are in `Documents\Returns\amuzu_quarterly\`:

1. **Copy** the entire `amuzu_quarterly` folder
2. **Paste** into `C:\xampp\htdocs\`
3. **Access:** `http://localhost/amuzu_quarterly/public/`

### Solution 2: Create Virtual Host (Advanced)

Edit `C:\xampp\apache\conf\extra\httpd-vhosts.conf`:

```apache
<VirtualHost *:80>
    DocumentRoot "C:/Users/user/Documents/Returns/amuzu_quarterly/public"
    ServerName amuzu.local
    <Directory "C:/Users/user/Documents/Returns/amuzu_quarterly/public">
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Then add to `C:\Windows\System32\drivers\etc\hosts`:
```
127.0.0.1    amuzu.local
```

Access: `http://amuzu.local`

## Quick Check Script

Create a file `info.php` in your `public` folder with:
```php
<?php
echo "Current file: " . __FILE__ . "<br>";
echo "Document root: " . $_SERVER['DOCUMENT_ROOT'] . "<br>";
echo "Script name: " . $_SERVER['SCRIPT_NAME'] . "<br>";
phpinfo();
?>
```

Access it to see where Apache thinks files are.

## Still Not Working?

1. Check Apache is running
2. Check `http://localhost` shows XAMPP dashboard
3. Verify folder is inside `htdocs`
4. Try accessing a simple file: `http://localhost/[folder]/public/info.php`

