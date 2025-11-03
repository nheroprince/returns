<?php
/**
 * Quick Connection Test - Minimal test to verify database and basic setup
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Amuzu Quarterly Returns - Connection Test</h1>";
echo "<hr>";

// Test 1: PHP Version
echo "<h3>1. PHP Version</h3>";
echo "Version: " . phpversion() . "<br>";
echo "Required: 8.0+<br>";
if (version_compare(phpversion(), '8.0.0', '>=')) {
    echo "✅ PHP version is compatible<br>";
} else {
    echo "❌ PHP version too old<br>";
}
echo "<br>";

// Test 2: Required Extensions
echo "<h3>2. PHP Extensions</h3>";
$required = ['pdo', 'pdo_mysql', 'mbstring', 'openssl'];
foreach ($required as $ext) {
    if (extension_loaded($ext)) {
        echo "✅ $ext loaded<br>";
    } else {
        echo "❌ $ext NOT loaded<br>";
    }
}
echo "<br>";

// Test 3: File Structure
echo "<h3>3. File Structure</h3>";
$files = [
    '../app/bootstrap.php',
    '../app/helpers.php',
    '../app/Models/Database.php',
    '../app/Models/User.php',
    '../app/Models/Auth.php',
    '../config/database.php',
    '../config/app.php'
];

foreach ($files as $file) {
    if (file_exists(__DIR__ . '/' . $file)) {
        echo "✅ $file exists<br>";
    } else {
        echo "❌ $file MISSING<br>";
    }
}
echo "<br>";

// Test 4: Database Config
echo "<h3>4. Database Configuration</h3>";
try {
    $config = require __DIR__ . '/../config/database.php';
    echo "Host: " . $config['host'] . "<br>";
    echo "Database: " . $config['dbname'] . "<br>";
    echo "Username: " . $config['username'] . "<br>";
    echo "Password: " . (empty($config['password']) ? '(empty)' : '(set)') . "<br>";
    echo "✅ Config file loaded<br>";
} catch (Exception $e) {
    echo "❌ Config error: " . $e->getMessage() . "<br>";
}
echo "<br>";

// Test 5: Database Connection
echo "<h3>5. Database Connection</h3>";
try {
    require_once __DIR__ . '/../app/bootstrap.php';
    $db = Database::getInstance()->getConnection();
    echo "✅ Database connected successfully<br>";
    
    // Test query
    $stmt = $db->query("SELECT DATABASE() as db");
    $result = $stmt->fetch();
    echo "Current database: " . $result['db'] . "<br>";
    
} catch (PDOException $e) {
    echo "❌ Database connection failed<br>";
    echo "Error: " . $e->getMessage() . "<br>";
    echo "<br><strong>Common fixes:</strong><br>";
    echo "1. Check MySQL is running in XAMPP Control Panel<br>";
    echo "2. Verify database 'amuzu_quarterly' exists in phpMyAdmin<br>";
    echo "3. Check username/password in config/database.php<br>";
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}
echo "<br>";

// Test 6: Users Table
echo "<h3>6. Users Table Check</h3>";
try {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->query("SHOW TABLES LIKE 'users'");
    if ($stmt->rowCount() > 0) {
        echo "✅ Users table exists<br>";
        
        // Check user count
        $stmt = $db->query("SELECT COUNT(*) as count FROM users");
        $result = $stmt->fetch();
        $count = $result['count'];
        echo "Users in table: $count<br>";
        
        if ($count == 0) {
            echo "⚠️ No users found! You need to import sample_data.sql<br>";
        } else {
            // Show users
            $stmt = $db->query("SELECT id, username, email, role, is_active FROM users LIMIT 5");
            $users = $stmt->fetchAll();
            echo "<table border='1' cellpadding='5' style='margin-top:10px;'>";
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
    } else {
        echo "❌ Users table does NOT exist<br>";
        echo "You need to import migrations/schema.sql first<br>";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}
echo "<br>";

// Test 7: Password Verification
echo "<h3>7. Password Verification Test</h3>";
try {
    $userModel = new User();
    $adminUser = $userModel->findByUsername('admin');
    
    if ($adminUser) {
        echo "✅ Admin user found<br>";
        echo "Testing password 'admin123'...<br>";
        
        $passwordTest = 'admin123';
        $isValid = $userModel->verifyPassword($passwordTest, $adminUser['password_hash']);
        
        if ($isValid) {
            echo "✅ Password 'admin123' is CORRECT<br>";
        } else {
            echo "❌ Password 'admin123' is INCORRECT<br>";
            echo "Hash stored: " . substr($adminUser['password_hash'], 0, 30) . "...<br>";
            echo "<br><strong>Fix:</strong> Run this SQL in phpMyAdmin:<br>";
            echo "<code>UPDATE users SET password_hash = '$2y$10\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' WHERE username = 'admin';</code><br>";
        }
    } else {
        echo "❌ Admin user NOT found<br>";
        echo "Import sample_data.sql to create default users<br>";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}
echo "<br>";

// Test 8: Session Test
echo "<h3>8. Session Test</h3>";
try {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    echo "✅ Session started<br>";
    echo "Session ID: " . session_id() . "<br>";
    
    $_SESSION['test_value'] = 'working';
    if (isset($_SESSION['test_value']) && $_SESSION['test_value'] === 'working') {
        echo "✅ Session read/write works<br>";
    } else {
        echo "❌ Session read/write failed<br>";
    }
} catch (Exception $e) {
    echo "❌ Session error: " . $e->getMessage() . "<br>";
}
echo "<br>";

// Summary
echo "<hr>";
echo "<h3>Summary</h3>";
echo "<p>If all tests pass, try logging in at: <a href='login.php'>login.php</a></p>";
echo "<p>If tests fail, fix the issues shown above, then try again.</p>";
echo "<p><a href='login_debug.php'>Full Debug Page</a> | <a href='login.php'>Login Page</a></p>";

?>

