<?php
/**
 * Password Reset Tool - Resets admin password to 'admin123'
 * Use this to fix password hash issues
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../app/bootstrap.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $newPassword = $_POST['new_password'] ?? '';
    
    if (empty($username) || empty($newPassword)) {
        $error = 'Username and password are required.';
    } elseif (strlen($newPassword) < 8) {
        $error = 'Password must be at least 8 characters.';
    } else {
        try {
            $userModel = new User();
            $user = $userModel->findByUsername($username);
            
            if ($user) {
                $newHash = $userModel->hashPassword($newPassword);
                $userModel->update($user['id'], [
                    'password_hash' => $newHash
                ]);
                
                $message = "✅ Password reset successful for user: $username<br>";
                $message .= "New password: <strong>$newPassword</strong><br>";
                $message .= "<a href='login.php'>Go to Login Page →</a>";
            } else {
                $error = "User '$username' not found.";
            }
        } catch (Exception $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}

// Check current admin user
$adminUser = null;
try {
    $userModel = new User();
    $adminUser = $userModel->findByUsername('admin');
} catch (Exception $e) {
    $error = "Database error: " . $e->getMessage();
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }
    </style>
</head>
<body>
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4>Reset User Password</h4>
        </div>
        <div class="card-body">
            <?php if ($message): ?>
                <div class="alert alert-success">
                    <?= $message ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            
            <?php if ($adminUser): ?>
                <div class="alert alert-info">
                    <strong>Current Admin User:</strong><br>
                    Username: <?= htmlspecialchars($adminUser['username']) ?><br>
                    Email: <?= htmlspecialchars($adminUser['email']) ?><br>
                    Role: <?= htmlspecialchars($adminUser['role']) ?><br>
                    <small>Password hash: <?= substr($adminUser['password_hash'], 0, 30) ?>...</small>
                </div>
            <?php else: ?>
                <div class="alert alert-warning">
                    Admin user not found. <a href="create_user.php">Create admin user first</a>.
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Username *</label>
                    <input type="text" name="username" class="form-control" value="admin" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">New Password *</label>
                    <input type="password" name="new_password" class="form-control" value="admin123" required minlength="8">
                    <small class="text-muted">Minimum 8 characters</small>
                </div>
                
                <button type="submit" class="btn btn-primary">Reset Password</button>
                <a href="login.php" class="btn btn-secondary">Back to Login</a>
            </form>
            
            <hr>
            <div class="alert alert-warning">
                <strong>⚠️ Security Note:</strong> Delete this file (reset_password.php) after resetting passwords in production.
            </div>
        </div>
    </div>
</body>
</html>

