<?php
/**
 * Main entry point - redirects to dashboard or login
 */

// Check if running directly in public directory or from root
$publicDir = dirname($_SERVER['PHP_SELF']);
$publicDir = rtrim($publicDir, '/') ?: '/';

require_once __DIR__ . '/../app/bootstrap.php';

if (Auth::check()) {
    header('Location: dashboard.php');
} else {
    header('Location: login.php');
}
exit;
