<?php
/**
 * Download Backup File
 */

require_once __DIR__ . '/../../app/bootstrap.php';

Auth::requireAdmin();

$filename = $_GET['file'] ?? '';
if (empty($filename) || !preg_match('/^backup_\d{4}-\d{2}-\d{2}_\d{2}-\d{2}-\d{2}\.sql$/', $filename)) {
    die('Invalid filename');
}

$filePath = __DIR__ . '/../../backups/' . $filename;

if (!file_exists($filePath)) {
    die('Backup file not found');
}

header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . filesize($filePath));
readfile($filePath);
exit;

