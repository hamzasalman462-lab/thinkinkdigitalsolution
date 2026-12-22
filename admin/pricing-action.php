<?php
/**
 * Admin — Pricing Action Handler
 * Location: admin/pricing-action.php
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

require_admin_login();

// 1. Handle DELETE
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if ($id > 0) {
        try {
            $stmt = $pdo->prepare("DELETE FROM pricing_packages WHERE id = ?");
            $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log('Delete error: ' . $e->getMessage());
        }
    }
    header('Location: ' . ADMIN_URL . '/pricing.php?deleted=1');
    exit;
}

// 2. Handle SAVE (Add / Edit)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        die('CSRF token mismatch.');
    }

    $id              = (int)$_POST['id'];
    $service_id      = (int)$_POST['service_id'];
    $name            = trim($_POST['name']);
    $description     = trim($_POST['description']);
    $billing_period  = $_POST['billing_period'];
    $price_raw       = trim($_POST['price_pkr']);
    $features        = trim($_POST['features']);
    $is_featured     = isset($_POST['is_featured']) ? 1 : 0;
    $is_published    = isset($_POST['is_published']) ? 1 : 0;
    $display_order   = (int)$_POST['display_order'];

    // Handle Custom Pricing
    if ($billing_period === 'custom') {
        $price_pkr = null;
    } else {
        $price_pkr = $price_raw !== '' ? (float)$price_raw : 0;
    }

    try {
        if ($id > 0) {
            // Update Existing
            $stmt = $pdo->prepare("
                UPDATE pricing_packages SET
                    service_id = ?, name = ?, description = ?, price_pkr = ?,
                    billing_period = ?, features = ?, is_featured = ?,
                    display_order = ?, is_published = ?
                WHERE id = ?
            ");
            $stmt->execute([
                $service_id, $name, $description ?: null, $price_pkr,
                $billing_period, $features ?: null, $is_featured,
                $display_order, $is_published, $id
            ]);
        } else {
            // Insert New
            $stmt = $pdo->prepare("
                INSERT INTO pricing_packages
                    (service_id, name, description, price_pkr, billing_period,
                     features, is_featured, display_order, is_published)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $service_id, $name, $description ?: null, $price_pkr,
                $billing_period, $features ?: null, $is_featured,
                $display_order, $is_published
            ]);
        }
        
        header('Location: ' . ADMIN_URL . '/pricing.php?saved=1');
        exit;

    } catch (PDOException $e) {
        error_log('Save error: ' . $e->getMessage());
        die('Database error occurred while saving: ' . $e->getMessage());
    }
}

// Fallback
header('Location: ' . ADMIN_URL . '/pricing.php');
exit;