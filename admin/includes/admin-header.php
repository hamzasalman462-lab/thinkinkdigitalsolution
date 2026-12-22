<?php
/**
 * Admin Header + Sidebar
 * Location: admin/includes/admin-header.php
 */

if (!defined('FORETHINK_APP')) {
    exit('Direct access not allowed.');
}

require_once __DIR__ . '/customizer-helper.php';
$__cust = get_customizer($pdo);

$admin_page_title = $admin_page_title ?? 'Dashboard';
$admin_active     = $admin_active ?? 'dashboard';

$site_name = get_setting($pdo, 'site_name', 'FORETHINK AGENCY');

$newLeadsCount = 0;
$pendingAppointmentsCount = 0;
try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM leads WHERE status = 'new'");
    $newLeadsCount = (int)$stmt->fetchColumn();

    $stmt = $pdo->query("SELECT COUNT(*) FROM appointments WHERE status = 'pending'");
    $pendingAppointmentsCount = (int)$stmt->fetchColumn();
} catch (PDOException $e) {
    error_log('Admin header count error: ' . $e->getMessage());
}

$current_admin = current_admin($pdo);
$adminInitials = 'A';
$adminFullName = 'Admin';
if ($current_admin) {
    $adminFullName = $current_admin['full_name'] ?: $current_admin['username'];
    $parts = preg_split('/\s+/', trim($adminFullName));
    if (!empty($parts[0])) {
        $adminInitials = mb_strtoupper(mb_substr($parts[0], 0, 1));
        if (!empty($parts[1])) {
            $adminInitials .= mb_strtoupper(mb_substr($parts[1], 0, 1));
        }
    }
}

$custVersion = substr(md5(serialize($__cust)), 0, 8);

$hasLogoImage = (in_array($__cust['custom_logo_type'], ['image','both'], true) && !empty($__cust['custom_logo_image']));

// Respect the customizer master animation toggle in the admin too
$animOff = ($__cust['custom_anim_enabled'] === '0');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($admin_page_title) ?> — Admin | <?= e($site_name) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <?php if (!empty($__cust['custom_font_google_url'])): ?>
        <link href="<?= e($__cust['custom_font_google_url']) ?>" rel="stylesheet">
    <?php else: ?>
        <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <?php endif; ?>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/customizer-output.php?v=<?= e($custVersion) ?>">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/admin.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/magnetic-master.css?v=<?= @filemtime(__DIR__ . '/../../assets/css/magnetic-master.css') ?>">

    <!-- Admin reuses the public style.css, which adds body{padding-top:100px}
         for the floating public navbar. The admin has no such navbar, so cancel
         it here (this was the black gap above the top bar). -->
    <style>
        html body.admin-body { padding-top: 0 !important; margin-top: 0 !important; }
    </style>

    <?php if (!empty($__cust['custom_favicon'])): ?>
        <link rel="icon" type="image/png" href="<?= e($__cust['custom_favicon']) ?>">
    <?php endif; ?>

    <meta name="robots" content="noindex, nofollow">
</head>
<body class="admin-body"<?= $animOff ? ' data-anim="off"' : '' ?>>

<div class="admin-wrapper">

    <aside class="admin-sidebar" id="adminSidebar">

        <a href="<?= ADMIN_URL ?>/index.php" class="admin-brand">
            <?php if ($hasLogoImage): ?>
                <img src="<?= e($__cust['custom_logo_image']) ?>" alt="Logo" style="height: 38px; max-height: 38px; width: auto; max-width: 60px; object-fit: contain;">
            <?php else: ?>
                <span class="admin-brand-mark">F</span>
            <?php endif; ?>
            <div class="admin-brand-text">
                <?= e($__cust['custom_logo_text'] ?: $site_name) ?>
                <small>Admin Panel</small>
            </div>
        </a>

        <ul class="admin-nav">
            <li class="admin-nav-section">Main</li>
            <li>
                <a href="<?= ADMIN_URL ?>/index.php" class="<?= $admin_active === 'dashboard' ? 'active' : '' ?>">
                    <i class="bi bi-speedometer2"></i><span>Dashboard</span>
                </a>
            </li>

            <li class="admin-nav-section">Leads &amp; Bookings</li>
            <li>
                <a href="<?= ADMIN_URL ?>/leads.php" class="<?= $admin_active === 'leads' ? 'active' : '' ?>">
                    <i class="bi bi-inbox"></i><span>Leads</span>
                    <?php if ($newLeadsCount > 0): ?><span class="admin-nav-badge"><?= $newLeadsCount ?></span><?php endif; ?>
                </a>
            </li>
            <li>
                <a href="<?= ADMIN_URL ?>/appointments.php" class="<?= $admin_active === 'appointments' ? 'active' : '' ?>">
                    <i class="bi bi-calendar-check"></i><span>Appointments</span>
                    <?php if ($pendingAppointmentsCount > 0): ?><span class="admin-nav-badge"><?= $pendingAppointmentsCount ?></span><?php endif; ?>
                </a>
            </li>
            <li>
                <a href="<?= ADMIN_URL ?>/clients.php" class="<?= $admin_active === 'clients' ? 'active' : '' ?>">
                    <i class="bi bi-people"></i><span>Clients</span>
                </a>
            </li>

            <li class="admin-nav-section">Content</li>
            <li><a href="<?= ADMIN_URL ?>/services.php" class="<?= $admin_active === 'services' ? 'active' : '' ?>"><i class="bi bi-grid"></i><span>Services</span></a></li>
            <li><a href="<?= ADMIN_URL ?>/portfolio.php" class="<?= $admin_active === 'portfolio' ? 'active' : '' ?>"><i class="bi bi-briefcase"></i><span>Portfolio</span></a></li>
            <li><a href="<?= ADMIN_URL ?>/blog.php" class="<?= $admin_active === 'blog' ? 'active' : '' ?>"><i class="bi bi-journal-text"></i><span>Blog</span></a></li>
            <li><a href="<?= ADMIN_URL ?>/pricing.php" class="<?= $admin_active === 'pricing' ? 'active' : '' ?>"><i class="bi bi-tags"></i><span>Pricing</span></a></li>

            <li class="admin-nav-section">Appearance</li>
            <li>
                <a href="<?= ADMIN_URL ?>/customizer.php" class="<?= $admin_active === 'customizer' ? 'active' : '' ?>">
                    <i class="bi bi-palette"></i><span>Customizer</span>
                </a>
            </li>

            <li class="admin-nav-section">Account</li>
            <li><a href="<?= ADMIN_URL ?>/profile.php" class="<?= $admin_active === 'profile' ? 'active' : '' ?>"><i class="bi bi-person-circle"></i><span>My Profile</span></a></li>
            <li><a href="<?= ADMIN_URL ?>/templates.php" class="<?= $admin_active === 'templates' ? 'active' : '' ?>"><i class="bi bi-chat-square-text"></i><span>Message Templates</span></a></li>
            <li><a href="<?= ADMIN_URL ?>/settings.php" class="<?= $admin_active === 'settings' ? 'active' : '' ?>"><i class="bi bi-gear"></i><span>Site Settings</span></a></li>

            <li class="admin-nav-section">Site</li>
            <li><a href="<?= SITE_URL ?>/index.php" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right"></i><span>View Website</span></a></li>
        </ul>

        <div class="admin-sidebar-footer">
            <div class="admin-user">
                <div class="admin-user-avatar"><?= e($adminInitials) ?></div>
                <div class="admin-user-info">
                    <div class="admin-user-name"><?= e($adminFullName) ?></div>
                    <div class="admin-user-role"><?= e($current_admin['role'] ?? 'admin') ?></div>
                </div>
            </div>
            <a href="<?= ADMIN_URL ?>/logout.php"
               class="admin-btn admin-btn-outline"
               style="width: 100%; margin-top: 10px;"
               onclick="return confirm('Log out?');">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>

    </aside>

    <div class="admin-main">

        <div class="admin-topbar">
            <div class="admin-topbar-left">
                <button class="admin-mobile-toggle" id="adminMobileToggle" aria-label="Menu">
                    <i class="bi bi-list"></i>
                </button>
                <div class="admin-topbar-title"><?= e($admin_page_title) ?></div>
            </div>
            <div class="admin-topbar-actions">
                <a href="<?= ADMIN_URL ?>/customizer.php" class="admin-btn admin-btn-outline admin-btn-sm">
                    <i class="bi bi-palette"></i> <span>Customize</span>
                </a>
                <a href="<?= ADMIN_URL ?>/profile.php" class="admin-btn admin-btn-outline admin-btn-sm">
                    <i class="bi bi-person-circle"></i> <span>Profile</span>
                </a>
                <a href="<?= SITE_URL ?>/index.php" target="_blank" rel="noopener" class="admin-btn admin-btn-outline admin-btn-sm">
                    <i class="bi bi-box-arrow-up-right"></i> <span>View Site</span>
                </a>
            </div>
        </div>

        <div class="admin-content">