<?php
/**
 * Bootstrap - Autoload classes and initialize app
 */

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1); // Set to 0 in production, 1 for debugging

// Set timezone
date_default_timezone_set('Africa/Accra');

// Autoload classes
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/Models/' . $class . '.php',
        __DIR__ . '/Controllers/' . $class . '.php',
    ];
    
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

// Load helpers
require_once __DIR__ . '/helpers.php';

// Start session (only if Auth class is loaded)
if (class_exists('Auth')) {
    Auth::startSession();
} else {
    // Fallback session start if Auth not yet loaded
    if (session_status() === PHP_SESSION_NONE) {
        $config = require __DIR__ . '/../config/app.php';
        session_name($config['session_name']);
        session_start();
    }
}

