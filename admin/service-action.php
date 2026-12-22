<?php
/**
 * Admin — Service Action Handler
 * Location: admin/service-action.php
 * Handles: delete (and removes matching blog/portfolio categories)
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

require_admin_login();

$action = $_GET['action'] ?? '';
$id     = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($action === 'delete' && $id > 0) {
    try {
        // 1. Get the service details BEFORE deleting it
        $stmt = $pdo->prepare("SELECT slug FROM services WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        $service = $stmt->fetch();

        if ($service) {
            $slug = $service['slug'];

            // 2. Delete matching Blog Category
            $stmt = $pdo->prepare("DELETE FROM blog_categories WHERE slug = ?");
            $stmt->execute([$slug]);

            // 3. Delete matching Portfolio Category
            $stmt = $pdo->prepare("DELETE FROM portfolio_categories WHERE slug = ?");
            $stmt->execute([$slug]);
        }

        // 4. Finally, delete the service itself
        $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
        $stmt->execute([$id]);

    } catch (PDOException $e) {
        error_log('Service delete error: ' . $e->getMessage());
    }
}

header('Location: ' . ADMIN_URL . '/services.php?deleted=1');
exit;