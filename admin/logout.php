<?php
/**
 * Admin Logout
 * Location: admin/logout.php
 */

require_once dirname(__DIR__) . '/config/config.php';

unset($_SESSION['admin_id']);
unset($_SESSION['admin_username']);
unset($_SESSION['admin_full_name']);
unset($_SESSION['admin_role']);
unset($_SESSION['admin_last_activity']);

session_unset();
session_destroy();

header('Location: ' . ADMIN_URL . '/login.php');
exit;