<?php
/**
 * Helper Functions
 */

/**
 * Escape output for XSS prevention
 */
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Get base URL
 */
function baseUrl($path = '') {
    $config = require __DIR__ . '/../config/app.php';
    $base = $config['base_url'];
    return rtrim($base, '/') . '/' . ltrim($path, '/');
}

/**
 * Redirect helper
 */
function redirect($path) {
    header('Location: ' . baseUrl($path));
    exit;
}

/**
 * Generate CSRF token input
 */
function csrfInput() {
    return '<input type="hidden" name="csrf_token" value="' . Auth::csrfToken() . '">';
}

/**
 * Format currency
 */
function formatCurrency($amount, $currency = 'USD') {
    return number_format($amount, 2) . ' ' . $currency;
}

/**
 * Format date
 */
function formatDate($date, $format = 'Y-m-d') {
    if (!$date) return '';
    return date($format, strtotime($date));
}

/**
 * Get quarter label
 */
function getQuarterLabel($quarter) {
    $labels = [1 => 'Q1', 2 => 'Q2', 3 => 'Q3', 4 => 'Q4'];
    return $labels[$quarter] ?? "Q{$quarter}";
}

/**
 * Validate file upload
 */
function validateFileUpload($file, $allowedTypes = null, $maxSize = null) {
    $config = require __DIR__ . '/../config/app.php';
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'File upload error occurred'];
    }
    
    $allowedTypes = $allowedTypes ?? $config['upload_allowed_types'];
    $maxSize = $maxSize ?? $config['upload_max_size'];
    
    if (!in_array($file['type'], $allowedTypes)) {
        return ['success' => false, 'message' => 'File type not allowed'];
    }
    
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'message' => 'File size exceeds maximum allowed'];
    }
    
    return ['success' => true];
}

/**
 * Upload file with random name
 */
function uploadFile($file, $subfolder = '') {
    $config = require __DIR__ . '/../config/app.php';
    $uploadDir = $config['upload_dir'];
    
    if ($subfolder) {
        $uploadDir = rtrim($uploadDir, '/') . '/' . trim($subfolder, '/');
    }
    
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $storedFilename = uniqid('upload_', true) . '_' . time() . '.' . $extension;
    $filePath = rtrim($uploadDir, '/') . '/' . $storedFilename;
    
    if (move_uploaded_file($file['tmp_name'], $filePath)) {
        return [
            'success' => true,
            'stored_filename' => $storedFilename,
            'file_path' => $filePath,
            'original_filename' => $file['name']
        ];
    }
    
    return ['success' => false, 'message' => 'Failed to move uploaded file'];
}

/**
 * Load view with data
 */
function view($viewPath, $data = []) {
    extract($data);
    $viewFile = __DIR__ . '/Views/' . $viewPath . '.php';
    if (file_exists($viewFile)) {
        require $viewFile;
    } else {
        die("View not found: {$viewPath}");
    }
}

