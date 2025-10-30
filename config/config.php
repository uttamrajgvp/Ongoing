<?php
/**
 * General Configuration
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Error Reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('UTC');

// Site Configuration
define('SITE_URL', 'http://localhost:8888/digital-pro');
define('SITE_ROOT', __DIR__ . '/..');

// Directory Paths
define('UPLOAD_DIR', SITE_ROOT . '/uploads');
define('PRODUCTS_DIR', UPLOAD_DIR . '/products');
define('SCREENSHOTS_DIR', UPLOAD_DIR . '/screenshots');
define('AVATARS_DIR', UPLOAD_DIR . '/avatars');

// Create upload directories if they don't exist
$dirs = [UPLOAD_DIR, PRODUCTS_DIR, SCREENSHOTS_DIR, AVATARS_DIR];
foreach ($dirs as $dir) {
    if (!file_exists($dir)) {
        mkdir($dir, 0755, true);
    }
}

// Security
define('HASH_COST', 12);
define('TOKEN_EXPIRY', 3600); // 1 hour in seconds
define('SESSION_LIFETIME', 86400); // 24 hours

// Pagination
define('DEFAULT_PAGE_SIZE', 12);

// Download Settings
define('DEFAULT_DOWNLOAD_LIMIT', 10);
define('DOWNLOAD_EXPIRY_DAYS', 0); // 0 = no expiry

// Include database configuration
require_once __DIR__ . '/database.php';

// Autoload helper functions
require_once SITE_ROOT . '/includes/functions.php';

