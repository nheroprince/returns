<?php
/**
 * Location Finder - Helps identify where you are and how to access files
 */
?>
<!DOCTYPE html>
<html>
<head>
    <title>Where Am I? - Path Finder</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .box { background: white; padding: 20px; margin: 10px 0; border-radius: 5px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        code { background: #f0f0f0; padding: 2px 6px; border-radius: 3px; }
        table { border-collapse: collapse; width: 100%; margin: 10px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #4CAF50; color: white; }
    </style>
</head>
<body>
    <h1>🔍 Location Finder - Where Am I?</h1>
    
    <div class="box">
        <h2>✅ Good News!</h2>
        <p class="success">If you're seeing this page, PHP is working and the file exists!</p>
    </div>

    <div class="box">
        <h2>📍 Current Location</h2>
        <table>
            <tr><th>Item</th><th>Value</th></tr>
            <tr><td>Full File Path</td><td><code><?= __FILE__ ?></code></td></tr>
            <tr><td>Directory</td><td><code><?= __DIR__ ?></code></td></tr>
            <tr><td>Document Root</td><td><code><?= $_SERVER['DOCUMENT_ROOT'] ?? 'N/A' ?></code></td></tr>
            <tr><td>Script Name</td><td><code><?= $_SERVER['SCRIPT_NAME'] ?? 'N/A' ?></code></td></tr>
            <tr><td>Request URI</td><td><code><?= $_SERVER['REQUEST_URI'] ?? 'N/A' ?></code></td></tr>
            <tr><td>Current URL</td><td><code><?= (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'] ?></code></td></tr>
        </table>
    </div>

    <div class="box">
        <h2>🔗 Working Links</h2>
        <p>These links should work from your current location:</p>
        <?php
        $basePath = dirname($_SERVER['SCRIPT_NAME']);
        $basePath = rtrim($basePath, '/') ?: '/';
        ?>
        <ul>
            <li><a href="<?= $basePath ?>/simple_test.php">Simple Test</a> (<code><?= $basePath ?>/simple_test.php</code>)</li>
            <li><a href="<?= $basePath ?>/info.php">Info Page</a> (<code><?= $basePath ?>/info.php</code>)</li>
            <li><a href="<?= $basePath ?>/login.php">Login Page</a> (<code><?= $basePath ?>/login.php</code>)</li>
            <li><a href="<?= $basePath ?>/test_connection.php">Connection Test</a> (<code><?= $basePath ?>/test_connection.php</code>)</li>
        </ul>
    </div>

    <div class="box">
        <h2>📋 Your Base URL</h2>
        <p>Based on this page, your base URL is:</p>
        <p style="font-size: 18px; font-weight: bold; color: #4CAF50;">
            <code><?= $basePath ?></code>
        </p>
        <p>Update <code>config/app.php</code> with:</p>
        <pre style="background: #f0f0f0; padding: 10px; border-radius: 3px;">
'base_url' => '<?= $basePath ?>',
        </pre>
    </div>

    <div class="box">
        <h2>📁 Check Files</h2>
        <p>Files in public directory:</p>
        <ul>
        <?php
        $files = scandir(__DIR__);
        foreach ($files as $file) {
            if ($file != '.' && $file != '..') {
                $path = __DIR__ . '/' . $file;
                $isDir = is_dir($path);
                $icon = $isDir ? '📁' : '📄';
                echo "<li>$icon $file" . ($isDir ? ' (folder)' : '') . "</li>";
            }
        }
        ?>
        </ul>
    </div>

    <div class="box">
        <h2>✨ Next Steps</h2>
        <ol>
            <li><strong>Copy the base URL above</strong> (e.g., <code><?= $basePath ?></code>)</li>
            <li><strong>Update</strong> <code>config/app.php</code> with that base URL</li>
            <li><strong>Click</strong> the "Login Page" link above to test</li>
        </ol>
    </div>

    <hr>
    <p><small>Bookmark this page URL for reference: <code><?= (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'] ?></code></small></p>
</body>
</html>

