<?php
/**
 * Login Page
 */

require_once __DIR__ . '/../app/bootstrap.php';

// Redirect if already logged in
if (Auth::check()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $csrfToken = $_POST['csrf_token'] ?? '';
    
    if (!Auth::verifyCsrf($csrfToken)) {
        $error = 'Invalid security token. Please try again.';
    } elseif (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        try {
            $userModel = new User();
            $user = $userModel->findByUsername($username);
            
            if ($user) {
                if ($userModel->verifyPassword($password, $user['password_hash'])) {
                    Auth::login($user);
                    $auditLog = new AuditLog();
                    $auditLog->log('login', 'user', $user['id'], "User {$user['username']} logged in");
                    header('Location: dashboard.php');
                    exit;
                } else {
                    $error = 'Invalid username or password.';
                }
            } else {
                $error = 'Invalid username or password.';
            }
        } catch (Exception $e) {
            $error = 'Database error: ' . $e->getMessage();
            // For debugging - remove in production
            if (ini_get('display_errors')) {
                $error .= '<br>Check if database is connected and users table exists.';
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Amuzu Quarterly Returns</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            max-width: 400px;
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-card p-4">
            <div class="text-center mb-4">
                <h2 class="fw-bold">Amuzu Quarterly Returns</h2>
                <p class="text-muted">Sign in to continue</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <?= e($error) ?>
                    <br><small><a href="login_debug.php">Debug Login Issues</a></small>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?= e($success) ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <?= csrfInput() ?>
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" required autofocus value="admin">
                </div>
                
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn btn-primary w-100">Sign In</button>
            </form>
            
            <div class="mt-4 text-center text-muted small">
                <p>Default credentials:</p>
                <p><strong>Admin:</strong> admin / admin123</p>
                <p><strong>Data Entry:</strong> dataentry / admin123</p>
            </div>
            
            <div class="mt-3 text-center">
                <a href="login_debug.php" class="btn btn-link btn-sm">Troubleshoot Login</a>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
