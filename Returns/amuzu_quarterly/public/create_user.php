<?php
/**
 * Quick User Creation Tool
 * Use this ONLY if database exists but no users
 * DELETE THIS FILE after creating users for security!
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../app/bootstrap.php';

$message = '';
$error = '';

// Security: Only allow if no users exist
$userCount = 0;
try {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->query("SELECT COUNT(*) as count FROM users");
    $result = $stmt->fetch();
    $userCount = $result['count'] ?? 0;
} catch (Exception $e) {
    $error = "Database error: " . $e->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $userCount == 0) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $role = $_POST['role'] ?? 'admin';
    $fullName = trim($_POST['full_name'] ?? '');
    
    if (empty($username) || empty($password) || empty($email) || empty($fullName)) {
        $error = 'All fields are required.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } else {
        try {
            $userModel = new User();
            $passwordHash = $userModel->hashPassword($password);
            
            $stmt = $db->prepare("INSERT INTO users (username, email, password_hash, role, full_name, is_active) VALUES (?, ?, ?, ?, ?, 1)");
            $stmt->execute([$username, $email, $passwordHash, $role, $fullName]);
            
            $message = "✅ User created successfully! Username: $username";
        } catch (Exception $e) {
            $error = "Error creating user: " . $e->getMessage();
        }
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Admin User</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }
        .box { background: #f9f9f9; padding: 20px; border-radius: 5px; margin: 20px 0; }
        .error { background: #ffe6e6; color: #c00; padding: 10px; border-radius: 3px; }
        .success { background: #e6ffe6; color: #060; padding: 10px; border-radius: 3px; }
        input, select { width: 100%; padding: 8px; margin: 5px 0; box-sizing: border-box; }
        button { background: #4CAF50; color: white; padding: 10px 20px; border: none; border-radius: 3px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Create Admin User</h1>
    
    <?php if ($userCount > 0): ?>
        <div class="box error">
            <strong>⚠️ Users already exist!</strong>
            <p>This tool only works when no users exist in the database.</p>
            <p>Current user count: <?= $userCount ?></p>
            <p><a href="login.php">Go to Login</a></p>
        </div>
    <?php else: ?>
        
        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <?php if ($message): ?>
            <div class="success">
                <?= htmlspecialchars($message) ?>
                <br><br>
                <a href="login.php"><strong>Go to Login Page →</strong></a>
            </div>
        <?php else: ?>
            <div class="box">
                <p><strong>No users found in database.</strong></p>
                <p>Fill in the form below to create an admin user.</p>
            </div>
            
            <form method="POST">
                <div>
                    <label>Username *</label>
                    <input type="text" name="username" value="admin" required>
                </div>
                
                <div>
                    <label>Email *</label>
                    <input type="email" name="email" value="admin@amuzu.com" required>
                </div>
                
                <div>
                    <label>Full Name *</label>
                    <input type="text" name="full_name" value="System Administrator" required>
                </div>
                
                <div>
                    <label>Password *</label>
                    <input type="password" name="password" placeholder="Enter password (min 8 chars)" required minlength="8">
                </div>
                
                <div>
                    <label>Role *</label>
                    <select name="role" required>
                        <option value="admin" selected>Admin</option>
                        <option value="data_entry">Data Entry</option>
                    </select>
                </div>
                
                <button type="submit">Create User</button>
            </form>
            
            <div class="box" style="margin-top: 20px; background: #fff3cd; border: 1px solid #ffc107;">
                <strong>💡 Tip:</strong> After creating the user, you can delete this file (create_user.php) for security.
            </div>
        <?php endif; ?>
    <?php endif; ?>
    
    <hr>
    <p><small>
        <a href="login.php">Login Page</a> | 
        <a href="test_connection.php">Connection Test</a> |
        <a href="where_am_i.php">Location Finder</a>
    </small></p>
</body>
</html>

