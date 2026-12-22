<?php
/**
 * Admin Dashboard
 * Location: admin/index.php
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

require_admin_login();

$admin_page_title = 'Dashboard';
$admin_active     = 'dashboard';

$stats = [
    'leads_total'          => 0,
    'leads_new'            => 0,
    'appointments_pending' => 0,
    'services'             => 0,
    'projects'             => 0,
    'blog_posts'           => 0,
];

try {
    $stats['leads_total']          = (int)$pdo->query("SELECT COUNT(*) FROM leads")->fetchColumn();
    $stats['leads_new']            = (int)$pdo->query("SELECT COUNT(*) FROM leads WHERE status = 'new'")->fetchColumn();
    $stats['appointments_pending'] = (int)$pdo->query("SELECT COUNT(*) FROM appointments WHERE status = 'pending'")->fetchColumn();
    $stats['services']             = (int)$pdo->query("SELECT COUNT(*) FROM services WHERE is_published = 1")->fetchColumn();
    $stats['projects']             = (int)$pdo->query("SELECT COUNT(*) FROM portfolio_projects WHERE is_published = 1")->fetchColumn();
    $stats['blog_posts']           = (int)$pdo->query("SELECT COUNT(*) FROM blog_posts WHERE status = 'published'")->fetchColumn();
} catch (PDOException $e) {
    error_log('Dashboard stats error: ' . $e->getMessage());
}

$recentLeads = [];
try {
    $stmt = $pdo->query("SELECT id, full_name, email, service_interest, status, source, created_at FROM leads ORDER BY created_at DESC LIMIT 5");
    $recentLeads = $stmt->fetchAll();
} catch (PDOException $e) {}

$upcomingAppointments = [];
try {
    $stmt = $pdo->query("
        SELECT id, full_name, preferred_date, preferred_time, status
        FROM appointments
        WHERE status IN ('pending','confirmed') AND preferred_date >= CURDATE()
        ORDER BY preferred_date ASC, preferred_time ASC
        LIMIT 5
    ");
    $upcomingAppointments = $stmt->fetchAll();
} catch (PDOException $e) {}

require_once __DIR__ . '/includes/admin-header.php';
?>

<div class="admin-page-header">
    <h1>Welcome back, <?= e($_SESSION['admin_full_name'] ?? 'Admin') ?> 👋</h1>
    <p>Here's what's happening across your website today.</p>
</div>

<div class="admin-stats-grid">

    <a href="<?= ADMIN_URL ?>/leads.php" class="admin-stat-card">
        <div class="admin-stat-header">
            <div class="admin-stat-label">Total Leads</div>
            <div class="admin-stat-icon"><i class="bi bi-inbox"></i></div>
        </div>
        <div class="admin-stat-value"><?= (int)$stats['leads_total'] ?></div>
        <div class="admin-stat-sub"><?= (int)$stats['leads_new'] ?> new unread</div>
    </a>

    <a href="<?= ADMIN_URL ?>/appointments.php" class="admin-stat-card">
        <div class="admin-stat-header">
            <div class="admin-stat-label">Pending Bookings</div>
            <div class="admin-stat-icon"><i class="bi bi-calendar-check"></i></div>
        </div>
        <div class="admin-stat-value"><?= (int)$stats['appointments_pending'] ?></div>
        <div class="admin-stat-sub">Awaiting confirmation</div>
    </a>

    <a href="<?= ADMIN_URL ?>/services.php" class="admin-stat-card">
        <div class="admin-stat-header">
            <div class="admin-stat-label">Services</div>
            <div class="admin-stat-icon"><i class="bi bi-grid"></i></div>
        </div>
        <div class="admin-stat-value"><?= (int)$stats['services'] ?></div>
        <div class="admin-stat-sub">Published on site</div>
    </a>

    <a href="<?= ADMIN_URL ?>/blog.php" class="admin-stat-card">
        <div class="admin-stat-header">
            <div class="admin-stat-label">Blog Posts</div>
            <div class="admin-stat-icon"><i class="bi bi-journal-text"></i></div>
        </div>
        <div class="admin-stat-value"><?= (int)$stats['blog_posts'] ?></div>
        <div class="admin-stat-sub">Published articles</div>
    </a>

</div>

<div class="admin-card">
    <div class="admin-card-header">
        <h3><i class="bi bi-inbox"></i> Recent Leads</h3>
        <a href="<?= ADMIN_URL ?>/leads.php" class="admin-btn admin-btn-outline admin-btn-sm">
            View All <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <?php if (empty($recentLeads)): ?>
        <div class="admin-card-body">
            <div class="admin-empty">
                <i class="bi bi-inbox"></i>
                <h4>No leads yet</h4>
                <p>Once visitors submit your contact form, they'll appear here.</p>
            </div>
        </div>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Service</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentLeads as $lead): ?>
                        <tr>
                            <td class="cell-strong"><?= e($lead['full_name']) ?></td>
                            <td><?= e($lead['email']) ?></td>
                            <td><?= e($lead['service_interest'] ?: '—') ?></td>
                            <td><span class="admin-badge <?= e($lead['status']) ?>"><?= e($lead['status']) ?></span></td>
                            <td><?= date('M d, Y', strtotime($lead['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<div class="admin-card">
    <div class="admin-card-header">
        <h3><i class="bi bi-calendar-check"></i> Upcoming Appointments</h3>
        <a href="<?= ADMIN_URL ?>/appointments.php" class="admin-btn admin-btn-outline admin-btn-sm">
            View All <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <?php if (empty($upcomingAppointments)): ?>
        <div class="admin-card-body">
            <div class="admin-empty">
                <i class="bi bi-calendar-x"></i>
                <h4>No upcoming appointments</h4>
                <p>Booking requests will appear here once visitors schedule calls.</p>
            </div>
        </div>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($upcomingAppointments as $appt): ?>
                        <tr>
                            <td class="cell-strong"><?= e($appt['full_name']) ?></td>
                            <td><?= date('M d, Y', strtotime($appt['preferred_date'])) ?></td>
                            <td><?= date('g:i A', strtotime($appt['preferred_time'])) ?></td>
                            <td><span class="admin-badge <?= e($appt['status']) ?>"><?= e($appt['status']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>