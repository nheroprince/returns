<?php
/**
 * Logout
 */

require_once __DIR__ . '/../app/bootstrap.php';

$auditLog = new AuditLog();
$auditLog->log('logout', 'user', Auth::userId(), "User logged out");

Auth::logout();
header('Location: login.php');
exit;

