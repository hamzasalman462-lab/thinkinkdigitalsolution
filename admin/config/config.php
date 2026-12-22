<?php
/**
 * Main Configuration File
 * Loads database, starts secure session, defines site-wide constants.
 *
 * Location: config/config.php
 */

// ---------------------------------------------------
// 1. Show errors during development (turn OFF on live server)
// ---------------------------------------------------
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ---------------------------------------------------
// 2. App constant
// ---------------------------------------------------
define('FORETHINK_APP', true);
define('APP_ROOT', dirname(__DIR__));

// ---------------------------------------------------
// 3. Secure Session settings
// ---------------------------------------------------
if (session_status() === PHP_SESSION_NONE) {
    // Only set secure cookie if using HTTPS
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_name('FORETHINK_SESS');
    session_start();
}

// ---------------------------------------------------
// 4. Load database connection
// ---------------------------------------------------
require_once __DIR__ . '/db.php';

// ---------------------------------------------------
// 5. Default timezone
// ---------------------------------------------------
date_default_timezone_set('Asia/Karachi');

// ---------------------------------------------------
// 6. Site URL (adjust if your folder name is different)
// ---------------------------------------------------
define('SITE_URL', 'http://localhost/forethink');
define('ADMIN_URL', SITE_URL . '/admin');

// ---------------------------------------------------
// 7. File upload settings
// ---------------------------------------------------
define('UPLOAD_DIR', APP_ROOT . '/assets/uploads');
define('UPLOAD_URL', SITE_URL . '/assets/uploads');
define('MAX_UPLOAD_SIZE', 2 * 1024 * 1024); // 2 MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/webp', 'image/gif']);