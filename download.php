<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/classes/Order.php';

// Require login
if (!isLoggedIn()) {
    die('Unauthorized access');
}

$token = sanitize($_GET['token'] ?? '');

if (empty($token)) {
    die('Invalid download token');
}

$orderClass = new Order();
$result = $orderClass->downloadProduct($token);

if (!$result['success']) {
    setFlash('danger', $result['message']);
    redirect(SITE_URL . '/orders.php');
}

// Check if file exists
if (!file_exists($result['file_path'])) {
    setFlash('danger', 'File not found');
    redirect(SITE_URL . '/orders.php');
}

// Force download
$filename = basename($result['file_path']);
$filesize = filesize($result['file_path']);

header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . $filesize);
header('Cache-Control: no-cache, must-revalidate');
header('Pragma: public');
header('Expires: 0');

// Clear output buffer
ob_clean();
flush();

// Read and output file
readfile($result['file_path']);
exit;

