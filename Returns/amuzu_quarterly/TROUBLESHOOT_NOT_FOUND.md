# Troubleshooting "Not Found" Error

## Quick Diagnosis

### Step 1: Find the Location Page

**Try to access this file** (it will tell you where everything is):

```
http://localhost/amuzu_quarterly/public/where_am_i.php
```

**OR try these variations:**

1. `http://localhost/amuzu/public/where_am_i.php`
2. `http://localhost/amuzu_quarterly/where_am_i.php`
3. `http://localhost/amuzu/where_am_i.php`
4. `http://localhost/Returns/amuzu_quarterly/public/where_am_i.php`

**The one that works** will show you the correct path!

### Step 2: Check Folder Names in htdocs

Open Windows Explorer:
```
C:\xampp\htdocs\
```

**What folders do you see?**
- `amuzu`?
- `amuzu_quarterly`?
- Something else?

### Step 3: Simple Test

Create a test file directly in htdocs:

1. Create: `C:\xampp\htdocs\test.php`
2. Content: `<?php echo "Works!"; ?>`
3. Access: `http://localhost/test.php`

**If this works:** Apache is fine, it's a path issue.
**If this doesn't work:** Apache might not be running or configured incorrectly.

## Common Scenarios

### Scenario 1: Files in `htdocs\amuzu_quarterly\`
**Use:** `http://localhost/amuzu_quarterly/public/login.php`

### Scenario 2: Files in `htdocs\amuzu\`
**Use:** `http://localhost/amuzu/public/login.php`

### Scenario 3: Files NOT in htdocs
**Fix:** Copy files to `C:\xampp\htdocs\`

## If Nothing Works

1. **Verify Apache is running** in XAMPP Control Panel
2. **Check Apache error log:** `C:\xampp\apache\logs\error.log`
3. **Try accessing:** `http://localhost` (should show XAMPP dashboard)
4. **Check if port 80 is in use** (another app might be using it)

## Quick Copy Command

If files need to be moved, run this in PowerShell (as Admin):

```powershell
Copy-Item "C:\Users\user\Documents\Returns\amuzu_quarterly" "C:\xampp\htdocs\amuzu_quarterly" -Recurse -Force
```

Then access: `http://localhost/amuzu_quarterly/public/where_am_i.php`

