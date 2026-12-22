<?php
/**
 * TEMPORARY TEST FILE — delete this file after confirming the setup works.
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

echo "<h1 style='font-family:sans-serif;'>FORETHINK AGENCY — Setup Test</h1>";

// 1. Test database connection
try {
    $stmt = $pdo->query("SELECT COUNT(*) AS total FROM services");
    $row = $stmt->fetch();
    echo "<p style='color:green;font-family:sans-serif;'>✅ Database connected. Services table has <strong>{$row['total']}</strong> rows.</p>";
} catch (PDOException $e) {
    echo "<p style='color:red;font-family:sans-serif;'>❌ Database error: " . htmlspecialchars($e->getMessage()) . "</p>";
}

// 2. Test settings function
$siteName = get_setting($pdo, 'site_name', 'NOT FOUND');
echo "<p style='font-family:sans-serif;'>✅ Site name loaded from settings: <strong>" . htmlspecialchars($siteName) . "</strong></p>";

// 3. Test CSRF function
echo "<p style='font-family:sans-serif;'>✅ CSRF token generated: <code>" . substr(csrf_token(), 0, 20) . "...</code></p>";

// 4. Show PHP version
echo "<p style='font-family:sans-serif;'>✅ PHP version: <strong>" . PHP_VERSION . "</strong></p>";

echo "<p style='font-family:sans-serif;'>If you see all green ✅ above, Phase 1 is complete! Now delete this file.</p>";