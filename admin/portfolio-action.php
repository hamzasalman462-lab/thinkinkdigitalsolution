<?php
/**
 * Admin — Portfolio Action Handler
 * Location: admin/portfolio-action.php
 * Handles: delete project
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

require_admin_login();

$action = $_GET['action'] ?? '';
$id     = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($action === 'delete' && $id > 0) {
    try {
        // 1. Delete the project FIRST from the database
        $stmt = $pdo->prepare("DELETE FROM portfolio_projects WHERE id = ?");
        $stmt->execute([$id]);

        // 2. Try to delete images (Wrapped in its own try/catch so it won't crash if the table is missing)
        try {
            $stmt = $pdo->prepare("DELETE FROM portfolio_images WHERE project_id = ?");
            $stmt->execute([$id]);
        } catch (PDOException $e) {
            // If portfolio_images is missing, just ignore it
        }

    } catch (PDOException $e) {
        error_log('Portfolio delete error: ' . $e->getMessage());
    }
}

// Redirect back with a cache-buster
header('Location: ' . ADMIN_URL . '/portfolio.php?deleted=' . time());
exit;