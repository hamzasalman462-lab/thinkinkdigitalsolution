<?php
/**
 * Admin — Client Action Handler
 * Location: admin/client-action.php
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

require_admin_login();

$action = $_GET['action'] ?? '';
$id     = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($action === 'delete' && $id > 0) {
    try {
        $stmt = $pdo->prepare("DELETE FROM clients WHERE id = ?");
        $stmt->execute([$id]);
    } catch (PDOException $e) {
        error_log('Client delete error: ' . $e->getMessage());
    }
}

header('Location: ' . ADMIN_URL . '/clients.php?deleted=1');
exit;