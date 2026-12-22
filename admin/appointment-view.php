<?php
/**
 * Admin — View Single Appointment (With Templates)
 * Location: admin/appointment-view.php
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

require_admin_login();

$appt_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($appt_id <= 0) {
    header('Location: ' . ADMIN_URL . '/appointments.php');
    exit;
}

$admin_page_title = 'Appointment Details';
$admin_active     = 'appointments';

$appt = null;
try {
    $stmt = $pdo->prepare("SELECT * FROM appointments WHERE id = ? LIMIT 1");
    $stmt->execute([$appt_id]);
    $appt = $stmt->fetch();
} catch (PDOException $e) {
    error_log('Appointment load error: ' . $e->getMessage());
}

if (!$appt) {
    header('Location: ' . ADMIN_URL . '/appointments.php');
    exit;
}

// Handle status update
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (csrf_verify($_POST['csrf_token'] ?? null)) {
        $newStatus = trim($_POST['status'] ?? '');
        $valid = ['pending', 'confirmed', 'completed', 'cancelled', 'rescheduled'];

        if (in_array($newStatus, $valid, true)) {
            try {
                $stmt = $pdo->prepare("UPDATE appointments SET status = ? WHERE id = ?");
                $stmt->execute([$newStatus, $appt_id]);
                $appt['status'] = $newStatus;
                $success = 'Status updated.';
            } catch (PDOException $e) {
                error_log('Appointment status update error: ' . $e->getMessage());
            }
        }
    }
}

$statuses = ['pending', 'confirmed', 'completed', 'cancelled', 'rescheduled'];

// ==========================================
// TEMPLATE VARIABLES
// ==========================================
$tplVars = [
    '{name}'       => $appt['full_name'] ?: 'there',
    '{email}'      => $appt['email'] ?: '',
    '{phone}'      => $appt['phone'] ?: '',
    '{company}'    => $appt['company'] ?: '',
    '{service}'    => $appt['service_interest']
                        ? ucwords(str_replace('-', ' ', $appt['service_interest']))
                        : 'your project',
    '{date}'       => date('l, F d, Y', strtotime($appt['preferred_date'])),
    '{time}'       => date('g:i A', strtotime($appt['preferred_time'])),
    '{timezone}'   => $appt['timezone'] ?: 'PKT',
    '{site_name}'  => get_setting($pdo, 'site_name', 'FORETHINK AGENCY'),
    '{site_email}' => get_setting($pdo, 'contact_email', ''),
    '{site_phone}' => get_setting($pdo, 'contact_phone', ''),
    '{whatsapp}'   => get_setting($pdo, 'contact_phone', ''),
    '{admin_name}' => $_SESSION['admin_full_name'] ?? 'Administrator',
];

// ---------- WhatsApp ----------
$waNumber = $appt['phone'] ? preg_replace('/[^0-9]/', '', $appt['phone']) : '';
if ($waNumber !== '' && strlen($waNumber) === 11 && $waNumber[0] === '0') {
    $waNumber = '92' . substr($waNumber, 1);
}

$waConfirm = get_setting($pdo, 'wa_appt_confirm', '');
if ($waConfirm === '') {
    $waConfirm = "Hello {name}! 👋\n\nThank you for booking a call with {site_name}.\n\nYour appointment is scheduled for:\n\n📅 {date}\n⏰ {time} ({timezone})\n\nWe'll call you then. See you!\n\n— Team {site_name}";
}
$waReminder = get_setting($pdo, 'wa_appt_reminder', '');
if ($waReminder === '') {
    $waReminder = "Hello {name}! 👋\n\nReminder — our call is tomorrow ({date} at {time} {timezone}). See you then!";
}

$waConfirmMsg  = str_replace(array_keys($tplVars), array_values($tplVars), $waConfirm);
$waReminderMsg = str_replace(array_keys($tplVars), array_values($tplVars), $waReminder);

$waConfirmLink  = $waNumber ? 'https://wa.me/' . $waNumber . '?text=' . urlencode($waConfirmMsg) : '';
$waReminderLink = $waNumber ? 'https://wa.me/' . $waNumber . '?text=' . urlencode($waReminderMsg) : '';

// ---------- Email ----------
$emailSubjConfirm = get_setting($pdo, 'email_appt_subject_confirm', 'Appointment Confirmed — {site_name}');
$emailBodyConfirm = get_setting($pdo, 'email_appt_body_confirm', '');
$emailSubjReminder = get_setting($pdo, 'email_appt_subject_reminder', 'Reminder: Our call tomorrow — {site_name}');
$emailBodyReminder = get_setting($pdo, 'email_appt_body_reminder', '');

if ($emailBodyConfirm === '') {
    $emailBodyConfirm = "Hi {name},\n\nYour appointment is on {date} at {time} ({timezone}).\n\nWe'll call you at that time.\n\nBest regards,\n{admin_name}\n{site_name}";
}
if ($emailBodyReminder === '') {
    $emailBodyReminder = "Hi {name},\n\nReminder — our call is tomorrow, {date} at {time} ({timezone}).\n\nSee you then!\n\nBest regards,\n{admin_name}\n{site_name}";
}

$emailSubjConfirm  = str_replace(array_keys($tplVars), array_values($tplVars), $emailSubjConfirm);
$emailBodyConfirm  = str_replace(array_keys($tplVars), array_values($tplVars), $emailBodyConfirm);
$emailSubjReminder = str_replace(array_keys($tplVars), array_values($tplVars), $emailSubjReminder);
$emailBodyReminder = str_replace(array_keys($tplVars), array_values($tplVars), $emailBodyReminder);

$mailtoConfirm = 'mailto:' . rawurlencode($appt['email'])
    . '?subject=' . rawurlencode($emailSubjConfirm)
    . '&body=' . rawurlencode($emailBodyConfirm);
$mailtoReminder = 'mailto:' . rawurlencode($appt['email'])
    . '?subject=' . rawurlencode($emailSubjReminder)
    . '&body=' . rawurlencode($emailBodyReminder);

require_once __DIR__ . '/includes/admin-header.php';
?>

<div class="admin-page-header" style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap;">
    <div>
        <h1>Appointment: <?= e($appt['full_name']) ?></h1>
        <p>Requested <?= date('M d, Y \a\t g:i A', strtotime($appt['created_at'])) ?></p>
    </div>
    <a href="<?= ADMIN_URL ?>/appointments.php" class="admin-btn admin-btn-outline">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<?php if ($success): ?>
    <div class="admin-alert success">
        <i class="bi bi-check-circle-fill"></i>
        <div><?= e($success) ?></div>
    </div>
<?php endif; ?>

<!-- ============================================== -->
<!-- QUICK ACTIONS -->
<!-- ============================================== -->
<div class="admin-card" style="margin-bottom: 24px;">
    <div class="admin-card-header">
        <h3><i class="bi bi-lightning-charge"></i> Quick Actions</h3>
    </div>
    <div class="admin-card-body">

        <div style="margin-bottom: 16px;">
            <div style="font-size: 11.5px; color: #6B6B7B; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 700; margin-bottom: 10px;">Confirmation (Send after booking)</div>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <?php if ($waConfirmLink): ?>
                    <a href="<?= e($waConfirmLink) ?>" target="_blank" rel="noopener"
                       class="admin-btn admin-btn-outline admin-btn-sm"
                       style="border-color: rgba(37, 211, 102, 0.5); color: #86EFAC;">
                        <i class="bi bi-whatsapp"></i> WhatsApp — Confirm
                    </a>
                <?php endif; ?>
                <a href="<?= e($mailtoConfirm) ?>" class="admin-btn admin-btn-outline admin-btn-sm">
                    <i class="bi bi-envelope"></i> Email — Confirm
                </a>
            </div>
        </div>

        <div style="margin-bottom: 16px;">
            <div style="font-size: 11.5px; color: #6B6B7B; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 700; margin-bottom: 10px;">Reminder (Send 1 day before)</div>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <?php if ($waReminderLink): ?>
                    <a href="<?= e($waReminderLink) ?>" target="_blank" rel="noopener"
                       class="admin-btn admin-btn-outline admin-btn-sm"
                       style="border-color: rgba(251, 191, 36, 0.5); color: #FCD34D;">
                        <i class="bi bi-whatsapp"></i> WhatsApp — Reminder
                    </a>
                <?php endif; ?>
                <a href="<?= e($mailtoReminder) ?>" class="admin-btn admin-btn-outline admin-btn-sm"
                   style="border-color: rgba(251, 191, 36, 0.5); color: #FCD34D;">
                    <i class="bi bi-envelope"></i> Email — Reminder
                </a>
            </div>
        </div>

        <div style="padding-top: 16px; border-top: 1px solid rgba(139, 92, 246, 0.15);">
            <div style="font-size: 11.5px; color: #6B6B7B; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 700; margin-bottom: 10px;">Other</div>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <?php if ($appt['phone']): ?>
                    <a href="tel:<?= e($appt['phone']) ?>" class="admin-btn admin-btn-outline admin-btn-sm">
                        <i class="bi bi-telephone"></i> Call
                    </a>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<div class="admin-grid-2">

    <!-- LEFT -->
    <div>
        <div class="admin-card">
            <div class="admin-card-header">
                <h3><i class="bi bi-person"></i> Contact Information</h3>
            </div>
            <div class="admin-card-body">
                <div style="display: flex; flex-direction: column; gap: 18px;">

                    <div>
                        <div style="font-size: 11.5px; color: #6B6B7B; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Full Name</div>
                        <div style="color: #F5F3FF; font-size: 15px;"><?= e($appt['full_name']) ?></div>
                    </div>

                    <div>
                        <div style="font-size: 11.5px; color: #6B6B7B; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Email</div>
                        <div><a href="mailto:<?= e($appt['email']) ?>" style="color: #8B5CF6;"><?= e($appt['email']) ?></a></div>
                    </div>

                    <?php if ($appt['phone']): ?>
                    <div>
                        <div style="font-size: 11.5px; color: #6B6B7B; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Phone</div>
                        <div><a href="tel:<?= e($appt['phone']) ?>" style="color: #8B5CF6;"><?= e($appt['phone']) ?></a></div>
                    </div>
                    <?php endif; ?>

                    <!-- Country / Timezone -->
                    <div>
                        <div style="font-size: 11.5px; color: #6B6B7B; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Country / Timezone</div>
                        <div style="color: #8B5CF6; font-weight: 600;"><?= e($appt['timezone'] ?: 'Not specified') ?></div>
                    </div>

                    <?php if ($appt['company']): ?>
                    <div>
                        <div style="font-size: 11.5px; color: #6B6B7B; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Company</div>
                        <div style="color: #F5F3FF;"><?= e($appt['company']) ?></div>
                    </div>
                    <?php endif; ?>

                    <?php if ($appt['service_interest']): ?>
                    <div>
                        <div style="font-size: 11.5px; color: #6B6B7B; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Service Interest</div>
                        <div style="color: #F5F3FF;"><?= e(ucwords(str_replace('-', ' ', $appt['service_interest']))) ?></div>
                    </div>
                    <?php endif; ?>

                    <?php if ($appt['budget_range']): ?>
                    <div>
                        <div style="font-size: 11.5px; color: #6B6B7B; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Budget Range</div>
                        <div style="color: #F5F3FF;"><?= e(ucwords(str_replace('-', ' ', $appt['budget_range']))) ?></div>
                    </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>

        <?php if (!empty($appt['notes'])): ?>
        <div class="admin-card">
            <div class="admin-card-header">
                <h3><i class="bi bi-chat-left-text"></i> Notes from Client</h3>
            </div>
            <div class="admin-card-body">
                <p style="color: #B4B4C4; line-height: 1.7; white-space: pre-wrap; margin: 0; font-size: 14.5px;"><?= e($appt['notes']) ?></p>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- RIGHT -->
    <div>

        <div class="admin-card">
            <div class="admin-card-header">
                <h3><i class="bi bi-calendar-event"></i> Appointment</h3>
            </div>
            <div class="admin-card-body">

                <div style="margin-bottom: 20px;">
                    <div style="font-size: 11.5px; color: #6B6B7B; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 6px;">Date</div>
                    <div style="color: #F5F3FF; font-size: 18px; font-weight: 600; font-family: 'Space Grotesk', sans-serif;">
                        <?= date('l, F d, Y', strtotime($appt['preferred_date'])) ?>
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <div style="font-size: 11.5px; color: #6B6B7B; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 6px;">
                        Time (<?= e($appt['timezone'] ?: 'PKT') ?>)
                    </div>
                    <div style="color: #F5F3FF; font-size: 18px; font-weight: 600; font-family: 'Space Grotesk', sans-serif;">
                        <?= date('g:i A', strtotime($appt['preferred_time'])) ?>
                    </div>
                </div>

                <div style="padding-top: 18px; border-top: 1px solid rgba(139, 92, 246, 0.15);">
                    <div style="font-size: 11.5px; color: #6B6B7B; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px;">Current Status</div>
                    <span class="admin-badge <?= e($appt['status']) ?>" style="font-size: 13px; padding: 6px 14px;">
                        <?= e($appt['status']) ?>
                    </span>
                </div>

            </div>
        </div>

        <div class="admin-card">
            <div class="admin-card-header">
                <h3><i class="bi bi-flag"></i> Change Status</h3>
            </div>
            <div class="admin-card-body">
                <form method="post" action="<?= ADMIN_URL ?>/appointment-view.php?id=<?= (int)$appt['id'] ?>">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

                    <div class="admin-form-group" style="margin-bottom: 18px;">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <?php foreach ($statuses as $st): ?>
                                <option value="<?= e($st) ?>" <?= $appt['status'] === $st ? 'selected' : '' ?>>
                                    <?= e(ucfirst($st)) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="admin-btn admin-btn-primary" style="width: 100%;">
                        <i class="bi bi-check-lg"></i> Update Status
                    </button>
                </form>
            </div>
        </div>

    </div>

</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>