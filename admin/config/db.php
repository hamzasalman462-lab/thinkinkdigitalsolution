<?php
/**
 * Database Connection File
 * Uses PDO for secure database access.
 *
 * Location: config/db.php
 */

// Prevent direct browser access issues
if (!defined('FORETHINK_APP')) {
    define('FORETHINK_APP', true);
}

// ---------------------------------------------------
// DATABASE CREDENTIALS
// Change these if your MySQL setup is different.
// Default XAMPP values are: user=root, password=(empty)
// ---------------------------------------------------
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'forethink');
define('DB_USER', 'root');
define('DB_PASS', '');       // XAMPP default is empty. If you set a password, put it here.

// ---------------------------------------------------
// Create the PDO connection
// ---------------------------------------------------
try {
    $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // Throw exceptions on errors
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // Return rows as associative arrays
        PDO::ATTR_EMULATE_PREPARES   => false,                   // Use real prepared statements
        PDO::ATTR_PERSISTENT         => false,                   // Don't use persistent connections
    ];

    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

} catch (PDOException $e) {
    // Log the real error, but never show DB credentials to visitors
    error_log('Database connection failed: ' . $e->getMessage());
    http_response_code(500);
    exit('A temporary database error occurred. Please try again later.');
}