<?php
/**
 * Path Test - Helps identify the correct URL
 */
echo "<h1>Path Test</h1>";
echo "<p>If you can see this, the file exists!</p>";
echo "<hr>";

echo "<h3>File Information</h3>";
echo "File: <strong>" . __FILE__ . "</strong><br>";
echo "Directory: <strong>" . __DIR__ . "</strong><br>";

echo "<h3>Server Paths</h3>";
echo "Document Root: <strong>" . ($_SERVER['DOCUMENT_ROOT'] ?? 'N/A') . "</strong><br>";
echo "Script Name: <strong>" . ($_SERVER['SCRIPT_NAME'] ?? 'N/A') . "</strong><br>";
echo "Request URI: <strong>" . ($_SERVER['REQUEST_URI'] ?? 'N/A') . "</strong><br>";

echo "<h3>Working Links</h3>";
$basePath = dirname($_SERVER['SCRIPT_NAME']);
$basePath = rtrim($basePath, '/') ?: '';

echo "<p>Your base path appears to be: <code>$basePath</code></p>";
echo "<ul>";
echo "<li><a href='{$basePath}/login.php'>Login Page</a></li>";
echo "<li><a href='{$basePath}/test_connection.php'>Connection Test</a></li>";
echo "<li><a href='{$basePath}/info.php'>Info Page</a></li>";
echo "</ul>";

echo "<hr>";
echo "<p><strong>Note the URL you used to access this page.</strong></p>";
echo "<p>That's your correct base URL path!</p>";

?>

