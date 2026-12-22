<?php
/**
 * Admin — My Profile
 * Location: admin/profile.php
 * Change your username, email, full name, and password.
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

require_admin_login();

$admin_page_title = 'My Profile';
$admin_active     = 'profile';

$admin = current_admin($pdo);
if (!$admin) {
    header('Location: ' . ADMIN_URL . '/logout.php');
    exit;
}

$errors  = [];
$success = '';

// Determine which form was submitted
$form = $_POST['form'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Session expired. Refresh and try again.';
    }

    // ---------------------------------------------
    // Form 1: Update profile info (username, email, full_name)
    // ---------------------------------------------
    if ($form === 'info' && empty($errors)) {
        $newUsername = trim($_POST['username'] ?? '');
        $newEmail    = trim($_POST['email'] ?? '');
        $newFullName = trim($_POST['full_name'] ?? '');

        if (mb_strlen($newUsername) < 3) {
            $errors[] = 'Username must be at least 3 characters.';
        } elseif (!preg_match('/^[a-zA-Z0-9_.-]+$/', $newUsername)) {
            $errors[] = 'Username can only contain letters, numbers, dots, dashes, underscores.';
        }

        if ($newEmail === '' || !filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }

        if (mb_strlen($newFullName) < 2) {
            $errors[] = 'Full name must be at least 2 characters.';
        }

        // Check if new username/email is taken by another admin
        if (empty($errors)) {
            try {
                $stmt = $pdo->prepare("SELECT id FROM admins WHERE (username = ? OR email = ?) AND id != ? LIMIT 1");
                $stmt->execute([$newUsername, $newEmail, $admin['id']]);
                if ($stmt->fetch()) {
                    $errors[] = 'That username or email is already used by another admin.';
                }
            } catch (PDOException $e) {
                error_log('Profile uniqueness check error: ' . $e->getMessage());
            }
        }

        if (empty($errors)) {
            try {
                $stmt = $pdo->prepare("UPDATE admins SET username = ?, email = ?, full_name = ? WHERE id = ?");
                $stmt->execute([$newUsername, $newEmail, $newFullName, $admin['id']]);

                // Update session
                $_SESSION['admin_username']  = $newUsername;
                $_SESSION['admin_full_name'] = $newFullName;

                $success = 'Profile updated successfully.';
                $admin['username']  = $newUsername;
                $admin['email']     = $newEmail;
                $admin['full_name'] = $newFullName;
            } catch (PDOException $e) {
                error_log('Profile update error: ' . $e->getMessage());
                $errors[] = 'Database error while updating profile.';
            }
        }
    }

    // ---------------------------------------------
    // Form 2: Change password
    // ---------------------------------------------
    if ($form === 'password' && empty($errors)) {
        $currentPassword = (string)($_POST['current_password'] ?? '');
        $newPassword     = (string)($_POST['new_password'] ?? '');
        $confirmPassword = (string)($_POST['confirm_password'] ?? '');

        if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
            $errors[] = 'Please fill in all password fields.';
        }

        if (empty($errors) && mb_strlen($newPassword) < 8) {
            $errors[] = 'New password must be at least 8 characters.';
        }
        if (empty($errors) && $newPassword !== $confirmPassword) {
            $errors[] = 'New password and confirmation do not match.';
        }

        // Verify current password
        if (empty($errors)) {
            try {
                $stmt = $pdo->prepare("SELECT password_hash FROM admins WHERE id = ? LIMIT 1");
                $stmt->execute([$admin['id']]);
                $row = $stmt->fetch();

                if (!$row || !password_verify($currentPassword, $row['password_hash'])) {
                    $errors[] = 'Current password is incorrect.';
                }
            } catch (PDOException $e) {
                error_log('Password verify error: ' . $e->getMessage());
                $errors[] = 'Database error while verifying password.';
            }
        }

        if (empty($errors)) {
            try {
                $newHash = password_hash($newPassword, PASSWORD_BCRYPT);
                $stmt = $pdo->prepare("UPDATE admins SET password_hash = ? WHERE id = ?");
                $stmt->execute([$newHash, $admin['id']]);

                $success = 'Password changed successfully. Next time you log in, use the new password.';
            } catch (PDOException $e) {
                error_log('Password update error: ' . $e->getMessage());
                $errors[] = 'Database error while changing password.';
            }
        }
    }
}

require_once __DIR__ . '/includes/admin-header.php';
?>

<div class="admin-page-header">
    <h1>My Profile</h1>
    <p>Update your login credentials and personal details.</p>
</div>

<?php if ($success): ?>
    <div class="admin-alert success">
        <i class="bi bi-check-circle-fill"></i>
        <div><?= e($success) ?></div>
    </div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
    <div class="admin-alert error">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div>
            <?php foreach ($errors as $err): ?>
                <div><?= e($err) ?></div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<div class="admin-grid-2">

    <!-- ============== FORM 1: PROFILE INFO ============== -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="bi bi-person-circle"></i> Profile Information</h3>
        </div>
        <div class="admin-card-body">

            <form method="post" action="<?= ADMIN_URL ?>/profile.php">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="form" value="info">

                <div class="admin-form-group" style="margin-bottom: 18px;">
                    <label for="username">Username <span class="req">*</span></label>
                    <input type="text" id="username" name="username"
                           value="<?= e($admin['username']) ?>" required
                           pattern="[a-zA-Z0-9_.\-]+" maxlength="50">
                    <div class="admin-form-help">Letters, numbers, dots, dashes, underscores only.</div>
                </div>

                <div class="admin-form-group" style="margin-bottom: 18px;">
                    <label for="email">Email Address <span class="req">*</span></label>
                    <input type="email" id="email" name="email"
                           value="<?= e($admin['email']) ?>" required maxlength="150">
                </div>

                <div class="admin-form-group" style="margin-bottom: 18px;">
                    <label for="full_name">Full Name <span class="req">*</span></label>
                    <input type="text" id="full_name" name="full_name"
                           value="<?= e($admin['full_name']) ?>" required maxlength="100">
                </div>

                <div class="admin-form-actions">
                    <button type="submit" class="admin-btn admin-btn-primary">
                        <i class="bi bi-check-lg"></i> Save Profile
                    </button>
                </div>
            </form>

        </div>
    </div>

    <!-- ============== FORM 2: CHANGE PASSWORD ============== -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="bi bi-shield-lock"></i> Change Password</h3>
        </div>
        <div class="admin-card-body">

            <form method="post" action="<?= ADMIN_URL ?>/profile.php">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="form" value="password">

                <div class="admin-form-group" style="margin-bottom: 18px;">
                    <label for="current_password">Current Password <span class="req">*</span></label>
                    <input type="password" id="current_password" name="current_password"
                           required autocomplete="current-password">
                </div>

                <div class="admin-form-group" style="margin-bottom: 18px;">
                    <label for="new_password">New Password <span class="req">*</span></label>
                    <input type="password" id="new_password" name="new_password"
                           required minlength="8" autocomplete="new-password">
                    <div class="admin-form-help">Minimum 8 characters. Mix of uppercase, lowercase, numbers, and symbols recommended.</div>
                </div>

                <div class="admin-form-group" style="margin-bottom: 18px;">
                    <label for="confirm_password">Confirm New Password <span class="req">*</span></label>
                    <input type="password" id="confirm_password" name="confirm_password"
                           required minlength="8" autocomplete="new-password">
                </div>

                <div class="admin-form-actions">
                    <button type="submit" class="admin-btn admin-btn-primary">
                        <i class="bi bi-shield-check"></i> Update Password
                    </button>
                </div>
            </form>

            <div class="admin-alert info" style="margin-top: 24px;">
                <i class="bi bi-info-circle-fill"></i>
                <div>
                    After changing your password, you'll stay logged in.
                    But next time you log in, use the new password.
                </div>
            </div>

        </div>
    </div>

</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>