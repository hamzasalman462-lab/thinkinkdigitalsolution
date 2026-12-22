<?php
/**
 * One-time Admin Table & Account Setup
 * Run via: http://localhost/forethink/setup-admin.php
 * Delete this file immediately after running.
 */

require_once __DIR__ . '/config/config.php';

$adminUsername = 'admin';
$adminEmail    = 'admin@forethink.local';
$adminPassword = 'ChangeMe@12345'; // Change this after your first login

try {
    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS `admins` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `username` VARCHAR(100) NOT NULL UNIQUE,
            `email` VARCHAR(190) NOT NULL UNIQUE,
            `password_hash` VARCHAR(255) NOT NULL,
            `full_name` VARCHAR(150) NOT NULL DEFAULT 'Site Admin',
            `role` VARCHAR(50) NOT NULL DEFAULT 'admin',
            `is_active` TINYINT(1) NOT NULL DEFAULT 1,
            `last_login_at` DATETIME NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );

    $check = $pdo->prepare("SELECT COUNT(*) FROM `admins` WHERE `username` = :u OR `email` = :e");
    $check->execute([':u' => $adminUsername, ':e' => $adminEmail]);

    if ((int)$check->fetchColumn() === 0) {
        $hash = password_hash($adminPassword, PASSWORD_DEFAULT);
        $insert = $pdo->prepare(
            "INSERT INTO `admins` (`username`, `email`, `password_hash`, `full_name`, `role`, `is_active`)
             VALUES (:u, :e, :p, :n, 'admin', 1)"
        );
        $insert->execute([
            ':u' => $adminUsername,
            ':e' => $adminEmail,
            ':p' => $hash,
            ':n' => 'Administrator',
        ]);
        echo "Admin table ready and initial user created.<br>";
        echo "Username: <strong>" . htmlspecialchars($adminUsername, ENT_QUOTES, 'UTF-8') . "</strong><br>";
        echo "Password: <strong>" . htmlspecialchars($adminPassword, ENT_QUOTES, 'UTF-8') . "</strong><br>";
    } else {
        echo "Admin table ready. Account already exists.";
    }

    echo "<br><strong>Delete setup-admin.php now.</strong>";
} catch (Throwable $e) {
    http_response_code(500);
    echo "Setup failed: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
}