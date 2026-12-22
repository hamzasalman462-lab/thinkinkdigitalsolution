<?php
/**
 * Admin Authentication Check
 * Location: admin/includes/auth.php
 */

if (!defined('FORETHINK_APP')) {
    require_once dirname(__DIR__, 2) . '/config/config.php';
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_admin_logged_in(): bool
{
    return !empty($_SESSION['admin_id']) && !empty($_SESSION['admin_username']);
}

function require_admin_login(): void
{
    if (!is_admin_logged_in()) {
        header('Location: ' . ADMIN_URL . '/login.php');
        exit;
    }

    $timeout = 2 * 60 * 60;
    if (!empty($_SESSION['admin_last_activity']) && (time() - $_SESSION['admin_last_activity']) > $timeout) {
        session_unset();
        session_destroy();
        header('Location: ' . ADMIN_URL . '/login.php?timeout=1');
        exit;
    }

    $_SESSION['admin_last_activity'] = time();
}

function current_admin(PDO $pdo): ?array
{
    if (!is_admin_logged_in()) {
        return null;
    }

    try {
        $stmt = $pdo->prepare("SELECT id, username, email, full_name, role FROM admins WHERE id = ? AND is_active = 1 LIMIT 1");
        $stmt->execute([$_SESSION['admin_id']]);
        $admin = $stmt->fetch();
        return $admin ?: null;
    } catch (PDOException $e) {
        error_log('Admin fetch error: ' . $e->getMessage());
        return null;
    }
}