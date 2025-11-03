<?php
/**
 * Login Debug Page - Use this to troubleshoot login issues
 */

// Enable error display for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Login Debug Information</h2>";

// Test 1: Check if bootstrap loads
echo "<h3>1. Bootstrap Loading</h3>";
try {
    require_once __DIR__ . '/../app/bootstrap.php';
    echo "✅ Bootstrap loaded successfully<br>";
} catch (Exception $e) {
    echo "❌ Bootstrap error: " . $e->getMessage() . "<br>";
    die();
}

// Test 2: Check database connection
echo "<h3>2. Database Connection</h3>";
try {
    $db = Database::getInstance()->getConnection();
    echo "✅ Database connection successful<br>";
} catch (Exception $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>";
    echo "Check config/database.php settings<br>";
}

// Test 3: Check if users table exists and has data
echo "<h3>3. Users Table</h3>";
try {
    $userModel = new User();
    $users = $userModel->findAll([], 'id ASC', 5);
    echo "✅ Users table accessible<br>";
    echo "Found " . count($users) . " user(s)<br>";
    
    if (empty($users)) {
        echo "⚠️ No users found! You need to import sample_data.sql<br>";
    } else {
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Active</th></tr>";
        foreach ($users as $user) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($user['id']) . "</td>";
            echo "<td>" . htmlspecialchars($user['username']) . "</td>";
            echo "<td>" . htmlspecialchars($user['email']) . "</td>";
            echo "<td>" . htmlspecialchars($user['role']) . "</td>";
            echo "<td>" . ($user['is_active'] ? 'Yes' : 'No') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

// Test 4: Test password verification
echo "<h3>4. Password Verification Test</h3>";
try {
    $userModel = new User();
    $testUser = $userModel->findByUsername('admin');
    
    if ($testUser) {
        echo "✅ Admin user found<br>";
        echo "Testing password 'admin123'...<br>";
        $isValid = $userModel->verifyPassword('admin123', $testUser['password_hash']);
        if ($isValid) {
            echo "✅ Password verification works!<br>";
        } else {
            echo "❌ Password verification failed!<br>";
            echo "Password hash in DB: " . substr($testUser['password_hash'], 0, 20) . "...<br>";
        }
    } else {
        echo "⚠️ Admin user not found<br>";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

// Test 5: Session test
echo "<h3>5. Session Test</h3>";
try {
    Auth::startSession();
    echo "✅ Session started<br>";
    echo "Session ID: " . session_id() . "<br>";
    $_SESSION['test'] = 'test_value';
    if (isset($_SESSION['test'])) {
        echo "✅ Session write/read works<br>";
    } else {
        echo "❌ Session write/read failed<br>";
    }
} catch (Exception $e) {
    echo "❌ Session error: " . $e->getMessage() . "<br>";
}

// Test 6: CSRF token test
echo "<h3>6. CSRF Token Test</h3>";
try {
    $token = Auth::csrfToken();
    echo "✅ CSRF token generated: " . substr($token, 0, 20) . "...<br>";
    $isValid = Auth::verifyCsrf($token);
    if ($isValid) {
        echo "✅ CSRF token verification works<br>";
    } else {
        echo "❌ CSRF token verification failed<br>";
    }
} catch (Exception $e) {
    echo "❌ CSRF error: " . $e->getMessage() . "<br>";
}

echo "<hr>";
echo "<h3>Next Steps</h3>";
echo "<ol>";
echo "<li>If database connection failed, check config/database.php</li>";
echo "<li>If no users found, import sample_data.sql in phpMyAdmin</li>";
echo "<li>If password verification failed, you may need to reset the password hash</li>";
echo "<li>If all tests pass, try logging in at <a href='login.php'>login.php</a></li>";
echo "</ol>";

echo "<hr>";
echo "<p><a href='login.php'>← Back to Login</a></p>";

?>

