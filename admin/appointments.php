<?php
/**
 * Admin — Appointments List
 * Location: admin/appointments.php
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

require_admin_login();

$admin_page_title = 'Appointments';
$admin_active     = 'appointments';

// Load all appointments
$appointments = [];
try {
    $stmt = $pdo->query("
        SELECT id, full_name, email, phone, preferred_date, preferred_time, status, created_at
        FROM appointments
        ORDER BY preferred_date DESC, preferred_time DESC
        LIMIT 200
    ");
    $appointments = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Appointments load error: ' . $e->getMessage());
}

require_once __DIR__ . '/includes/admin-header.php';
?>

<div class="admin-page-header">
    <h1>Appointments</h1>
    <p>All booking requests received from your website's Book a Call page.</p>
</div>

<div class="admin-card">
    <div class="admin-card-header">
        <h3><i class="bi bi-calendar-check"></i> <?= count($appointments) ?> Appointment<?= count($appointments) !== 1 ? 's' : '' ?></h3>
    </div>

    <?php if (empty($appointments)): ?>
        <div class="admin-card-body">
            <div class="admin-empty">
                <i class="bi bi-calendar-x"></i>
                <h4>No appointments yet</h4>
                <p>Once visitors book a call through your website, they will appear here.</p>
            </div>
        </div>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>Date &amp; Time</th>
                        <th>Status</th>
                        <th>Requested</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $appt): ?>
                        <tr>
                            <td class="cell-strong"><?= e($appt['full_name']) ?></td>
                            <td>
                                <div style="font-size: 13.5px;"><?= e($appt['email']) ?></div>
                                <?php if ($appt['phone']): ?>
                                    <div style="font-size: 12.5px; color: #6B6B7B; margin-top: 2px;"><?= e($appt['phone']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div style="color: #F5F3FF; font-weight: 500;">
                                    <i class="bi bi-calendar-event" style="color: #8B5CF6;"></i>
                                    <?= date('M d, Y', strtotime($appt['preferred_date'])) ?>
                                </div>
                                <div style="font-size: 12.5px; color: #6B6B7B; margin-top: 2px;">
                                    <i class="bi bi-clock"></i>
                                    <?= date('g:i A', strtotime($appt['preferred_time'])) ?>
                                </div>
                            </td>
                            <td><span class="admin-badge <?= e($appt['status']) ?>"><?= e($appt['status']) ?></span></td>
                            <td><span style="font-size: 12.5px; color: #6B6B7B;"><?= date('M d, Y', strtotime($appt['created_at'])) ?></span></td>
                            <td>
                                <a href="<?= ADMIN_URL ?>/appointment-view.php?id=<?= (int)$appt['id'] ?>" class="admin-btn admin-btn-primary admin-btn-sm">
                                    <i class="bi bi-eye"></i> View
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>