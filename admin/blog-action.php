<?php
/**
 * Admin — Blog Action Handler
 * Location: admin/blog-action.php
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

require_admin_login();

$action = $_GET['action'] ?? '';
$id     = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($action === 'delete' && $id > 0) {
    try {
        // Delete featured image file
        $stmt = $pdo->prepare("SELECT featured_image FROM blog_posts WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        $featured = $stmt->fetchColumn();

        if ($featured && strpos($featured, UPLOAD_URL) === 0) {
            $file = UPLOAD_DIR . '/' . basename($featured);
            if (file_exists($file)) @unlink($file);
        }

        $stmt = $pdo->prepare("DELETE FROM blog_posts WHERE id = ?");
        $stmt->execute([$id]);

    } catch (PDOException $e) {
        error_log('Blog delete error: ' . $e->getMessage());
    }
}

header('Location: ' . ADMIN_URL . '/blog.php?deleted=1');
exit;