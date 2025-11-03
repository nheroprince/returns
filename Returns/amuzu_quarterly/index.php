<?php
/**
 * Root index.php - Redirects to public directory
 * This file handles the root URL redirect
 */

// Get the base path
$basePath = dirname($_SERVER['PHP_SELF']);
$basePath = rtrim($basePath, '/') ?: '';

// Redirect to public directory
header('Location: ' . $basePath . '/public/');
exit;
