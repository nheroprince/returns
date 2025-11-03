<?php
/**
 * Smoke Test Script
 * Tests basic functionality of the application
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../app/bootstrap.php';

$results = [];
$passed = 0;
$failed = 0;

function test($name, $callback) {
    global $results, $passed, $failed;
    try {
        $result = $callback();
        if ($result === true || (is_array($result) && !empty($result))) {
            $results[] = ['name' => $name, 'status' => 'PASS', 'message' => 'OK'];
            $passed++;
        } else {
            $results[] = ['name' => $name, 'status' => 'FAIL', 'message' => $result];
            $failed++;
        }
    } catch (Exception $e) {
        $results[] = ['name' => $name, 'status' => 'ERROR', 'message' => $e->getMessage()];
        $failed++;
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Smoke Test - Amuzu Quarterly Returns</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .test { padding: 10px; margin: 5px 0; border-left: 4px solid #ccc; }
        .pass { background: #d4edda; border-color: #28a745; }
        .fail { background: #f8d7da; border-color: #dc3545; }
        .summary { padding: 20px; background: #e9ecef; margin: 20px 0; }
    </style>
</head>
<body>
    <h1>Smoke Test Results</h1>
    
    <?php
    // Test 1: Database Connection
    test('Database Connection', function() {
        try {
            $db = Database::getInstance()->getConnection();
            return $db !== null;
        } catch (Exception $e) {
            return 'Connection failed: ' . $e->getMessage();
        }
    });
    
    // Test 2: User Model
    test('User Model', function() {
        $userModel = new User();
        $users = $userModel->findAll([], 'id ASC', 1);
        return is_array($users);
    });
    
    // Test 3: Sample Data Exists
    test('Sample Data - Users', function() {
        $userModel = new User();
        $admin = $userModel->findByUsername('admin');
        return $admin !== false && $admin['role'] === 'admin';
    });
    
    test('Sample Data - Companies', function() {
        $companyModel = new Company();
        $companies = $companyModel->getAllActive();
        return !empty($companies);
    });
    
    test('Sample Data - Quarters', function() {
        $quarterModel = new Quarter();
        $quarters = $quarterModel->getWithCompany(['year' => 2025]);
        return !empty($quarters);
    });
    
    // Test 4: Authentication
    test('Authentication - Login', function() {
        $userModel = new User();
        $user = $userModel->findByUsername('admin');
        if (!$user) return 'Admin user not found';
        
        $isValid = $userModel->verifyPassword('admin123', $user['password_hash']);
        return $isValid;
    });
    
    // Test 5: Models
    test('Company Model', function() {
        $companyModel = new Company();
        $companies = $companyModel->getAllActive();
        return is_array($companies);
    });
    
    test('Quarter Model', function() {
        $quarterModel = new Quarter();
        $quarters = $quarterModel->getWithCompany();
        return is_array($quarters);
    });
    
    // Test 6: Helpers
    test('Helper Functions', function() {
        $result = formatCurrency(1234.56);
        return !empty($result) && strpos($result, '1,234.56') !== false;
    });
    
    test('CSRF Token Generation', function() {
        $token = Auth::csrfToken();
        return !empty($token) && strlen($token) > 20;
    });
    
    // Test 7: Database Tables
    test('Required Tables Exist', function() {
        $db = Database::getInstance()->getConnection();
        $tables = ['users', 'companies', 'quarters', 'capital_investment', 'import_schedule'];
        
        foreach ($tables as $table) {
            $stmt = $db->query("SHOW TABLES LIKE '{$table}'");
            if ($stmt->rowCount() === 0) {
                return "Table '{$table}' not found";
            }
        }
        return true;
    });
    
    // Test 8: Sample Schedule Data
    test('Sample Data - Capital Investment', function() {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("SELECT COUNT(*) FROM capital_investment");
        $count = $stmt->fetchColumn();
        return $count > 0;
    });
    
    test('Sample Data - Import Schedule', function() {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("SELECT COUNT(*) FROM import_schedule");
        $count = $stmt->fetchColumn();
        return $count > 0;
    });
    ?>
    
    <div class="summary">
        <h2>Summary</h2>
        <p><strong>Total Tests:</strong> <?= count($results) ?></p>
        <p><strong>Passed:</strong> <span style="color: green;"><?= $passed ?></span></p>
        <p><strong>Failed:</strong> <span style="color: red;"><?= $failed ?></span></p>
    </div>
    
    <h2>Test Details</h2>
    <?php foreach ($results as $result): ?>
        <div class="test <?= strtolower($result['status']) ?>">
            <strong><?= $result['name'] ?></strong> - 
            <span style="color: <?= $result['status'] === 'PASS' ? 'green' : 'red' ?>;">
                <?= $result['status'] ?>
            </span>
            <?php if ($result['status'] !== 'PASS'): ?>
                <br><small><?= htmlspecialchars($result['message']) ?></small>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
    
    <hr>
    <p><small>Test completed at <?= date('Y-m-d H:i:s') ?></small></p>
</body>
</html>

