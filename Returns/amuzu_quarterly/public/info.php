<?php
/**
 * File Location Info - Helps identify correct URL path
 */

echo "<h1>File Location Information</h1>";
echo "<hr>";

echo "<h3>Current File Path</h3>";
echo "This file: <strong>" . __FILE__ . "</strong><br>";
echo "Directory: <strong>" . __DIR__ . "</strong><br>";

echo "<h3>Server Information</h3>";
echo "Document Root: <strong>" . ($_SERVER['DOCUMENT_ROOT'] ?? 'Not set') . "</strong><br>";
echo "Script Name: <strong>" . ($_SERVER['SCRIPT_NAME'] ?? 'Not set') . "</strong><br>";
echo "Request URI: <strong>" . ($_SERVER['REQUEST_URI'] ?? 'Not set') . "</strong><br>";
echo "PHP Self: <strong>" . ($_SERVER['PHP_SELF'] ?? 'Not set') . "</strong><br>";

echo "<h3>Project Files</h3>";
$files = ['index.php', 'login.php', 'dashboard.php', 'test_connection.php'];
foreach ($files as $file) {
    $path = __DIR__ . '/' . $file;
    if (file_exists($path)) {
        echo "✅ $file exists<br>";
    } else {
        echo "❌ $file NOT FOUND<br>";
    }
}

echo "<h3>Correct URLs</h3>";
$basePath = dirname($_SERVER['SCRIPT_NAME']);
$basePath = rtrim($basePath, '/') ?: '';

echo "Based on current location, try these URLs:<br>";
echo "<ul>";
echo "<li><a href='{$basePath}/index.php'>{$basePath}/index.php</a></li>";
echo "<li><a href='{$basePath}/login.php'>{$basePath}/login.php</a></li>";
echo "<li><a href='{$basePath}/test_connection.php'>{$basePath}/test_connection.php</a></li>";
echo "</ul>";

echo "<h3>Directory Listing</h3>";
echo "Files in public directory:<br>";
$files = scandir(__DIR__);
echo "<ul>";
foreach ($files as $file) {
    if ($file != '.' && $file != '..' && !is_dir(__DIR__ . '/' . $file)) {
        echo "<li><a href='{$basePath}/{$file}'>{$file}</a></li>";
    }
}
echo "</ul>";

echo "<hr>";
echo "<p><strong>If you can see this page, the file exists!</strong></p>";
echo "<p>Bookmark the URL you used to access this page - that's your base URL.</p>";
echo "<p>Update <code>config/app.php</code> with the correct <code>base_url</code>.</p>";

?>

