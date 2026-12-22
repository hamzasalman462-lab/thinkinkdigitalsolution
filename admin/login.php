<?php
/**
 * Admin Login
 * Location: admin/login.php
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

// If already logged in, go to dashboard
if (is_admin_logged_in()) {
    header('Location: ' . ADMIN_URL . '/index.php');
    exit;
}

$errors = [];

// Session timeout message
if (isset($_GET['timeout'])) {
    $errors[] = 'Your session expired. Please log in again.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Session expired. Refresh and try again.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = (string)($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            $errors[] = 'Please enter both username and password.';
        } else {
            $ip = get_client_ip();

            // Rate limit
            $tooMany = false;
            try {
                $pdo->exec("DELETE FROM login_attempts WHERE attempted_at < (NOW() - INTERVAL 1 HOUR)");
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM login_attempts WHERE ip_address = ? AND success = 0 AND attempted_at > (NOW() - INTERVAL 15 MINUTE)");
                $stmt->execute([$ip]);
                if ((int)$stmt->fetchColumn() >= 5) {
                    $tooMany = true;
                }
            } catch (PDOException $e) {
                error_log('Login rate check error: ' . $e->getMessage());
            }

            if ($tooMany) {
                $errors[] = 'Too many failed attempts. Please wait 15 minutes and try again.';
            } else {
                // Look up admin
                $stmt = $pdo->prepare("SELECT id, username, password_hash, full_name, role, is_active FROM admins WHERE username = ? OR email = ? LIMIT 1");
                $stmt->execute([$username, $username]);
                $admin = $stmt->fetch();

                $valid = false;
                if ($admin && (int)$admin['is_active'] === 1 && password_verify($password, $admin['password_hash'])) {
                    $valid = true;
                }

                // Log attempt
                try {
                    $stmt = $pdo->prepare("INSERT INTO login_attempts (ip_address, username, success) VALUES (?, ?, ?)");
                    $stmt->execute([$ip, $username, $valid ? 1 : 0]);
                } catch (PDOException $e) {
                    error_log('Login attempt log error: ' . $e->getMessage());
                }

                if ($valid) {
                    session_regenerate_id(true);
                    $_SESSION['admin_id']            = (int)$admin['id'];
                    $_SESSION['admin_username']      = $admin['username'];
                    $_SESSION['admin_full_name']     = $admin['full_name'];
                    $_SESSION['admin_role']          = $admin['role'];
                    $_SESSION['admin_last_activity'] = time();

                    try {
                        $stmt = $pdo->prepare("UPDATE admins SET last_login = NOW() WHERE id = ?");
                        $stmt->execute([$admin['id']]);
                    } catch (PDOException $e) {}

                    header('Location: ' . ADMIN_URL . '/index.php');
                    exit;
                } else {
                    $errors[] = 'Invalid username or password.';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — FORETHINK AGENCY</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/admin.css">
    <style>
        html body.admin-body {
            padding-top: 0 !important;
            margin-top: 0 !important;
        }

        .login-page {
            min-height: 100vh;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            box-sizing: border-box;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            box-sizing: border-box;
        }

        .login-footer {
            margin-top: 18px;
            text-align: center;
        }
    </style>
    <meta name="robots" content="noindex, nofollow">
</head>
<body class="admin-body">

<div class="login-page">
    <div class="login-card">
        <div class="login-logo">F</div>
        <h1>Admin Panel</h1>
        <p>Sign in to manage your website</p>

        <?php if (!empty($errors)): ?>
            <?php foreach ($errors as $err): ?>
                <div class="admin-alert error">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div><?= e($err) ?></div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <form method="post" action="<?= ADMIN_URL ?>/login.php">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

            <div class="form-group">
                <label for="username">Username or Email</label>
                <input type="text" id="username" name="username" required autocomplete="username"
                       value="<?= e($_POST['username'] ?? '') ?>" autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required autocomplete="current-password">
            </div>

            <button type="submit" class="admin-btn admin-btn-primary">
                <i class="bi bi-box-arrow-in-right"></i> Sign In
            </button>
        </form>

        <div class="login-footer">
            <a href="<?= SITE_URL ?>/index.php" style="color: var(--electric-purple);">
                <i class="bi bi-arrow-left"></i> Back to website
            </a>
        </div>
    </div>
</div>

</body>
</html>