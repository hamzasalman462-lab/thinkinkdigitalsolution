<?php
/**
 * Admin — View Single Lead (With Dynamic Templates)
 * Location: admin/lead-view.php
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

require_admin_login();

$lead_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($lead_id <= 0) {
    header('Location: ' . ADMIN_URL . '/leads.php');
    exit;
}

$admin_page_title = 'Lead Details';
$admin_active     = 'leads';

$lead = null;
$notes = [];
$flash_success = isset($_GET['saved']) ? 'Changes saved.' : '';

try {
    $stmt = $pdo->prepare("SELECT * FROM leads WHERE id = ? LIMIT 1");
    $stmt->execute([$lead_id]);
    $lead = $stmt->fetch();

    if ($lead) {
        $stmt = $pdo->prepare("
            SELECT ln.*, a.username AS admin_username
            FROM lead_notes ln
            LEFT JOIN admins a ON a.id = ln.admin_id
            WHERE ln.lead_id = ?
            ORDER BY ln.created_at DESC
        ");
        $stmt->execute([$lead_id]);
        $notes = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    error_log('Lead load error: ' . $e->getMessage());
}

if (!$lead) {
    header('Location: ' . ADMIN_URL . '/leads.php');
    exit;
}

$statuses = ['new', 'contacted', 'qualified', 'converted', 'lost'];
$noteTypes = ['note', 'call', 'email', 'meeting', 'status_change'];

// ============================================
// BUILD TEMPLATE VARIABLES
// ============================================
$tplVars = [
    '{name}'       => $lead['full_name'] ?: 'there',
    '{email}'      => $lead['email'] ?: '',
    '{phone}'      => $lead['phone'] ?: '',
    '{company}'    => $lead['company'] ?: '',
    '{service}'    => $lead['service_interest']
                        ? ucwords(str_replace('-', ' ', $lead['service_interest']))
                        : 'our services',
    '{site_name}'  => get_setting($pdo, 'site_name', 'FORETHINK AGENCY'),
    '{site_email}' => get_setting($pdo, 'contact_email', ''),
    '{site_phone}' => get_setting($pdo, 'contact_phone', ''),
    '{whatsapp}'   => get_setting($pdo, 'contact_phone', ''),
    '{admin_name}' => $_SESSION['admin_full_name'] ?? 'Administrator',
];

// Load templates from settings (or defaults)
$waTemplate = get_setting($pdo, 'whatsapp_template', '');
if ($waTemplate === '') {
    $waTemplate = "Hello {name}! 👋\n\nThank you for reaching out to {site_name}.\n\nWe received your inquiry about {service} and we're excited to help you grow your business online.\n\n— Team {site_name}";
}
$emailSubjectTpl = get_setting($pdo, 'email_subject_template', '');
if ($emailSubjectTpl === '') {
    $emailSubjectTpl = "Re: Your inquiry to {site_name}";
}
$emailBodyTpl = get_setting($pdo, 'email_body_template', '');
if ($emailBodyTpl === '') {
    $emailBodyTpl = "Hi {name},\n\nThank you for reaching out to {site_name}. We've received your inquiry about {service}.\n\nBest regards,\n{admin_name}\n{site_name}";
}

// Replace placeholders
$waMessage     = str_replace(array_keys($tplVars), array_values($tplVars), $waTemplate);
$emailSubject  = str_replace(array_keys($tplVars), array_values($tplVars), $emailSubjectTpl);
$emailBody     = str_replace(array_keys($tplVars), array_values($tplVars), $emailBodyTpl);

// Build WhatsApp link
$waNumber = $lead['phone'] ? preg_replace('/[^0-9]/', '', $lead['phone']) : '';
// Add Pakistan country code if missing (assumes 03xx format)
if ($waNumber !== '' && strlen($waNumber) === 11 && $waNumber[0] === '0') {
    $waNumber = '92' . substr($waNumber, 1);
}
$waLink = $waNumber ? 'https://wa.me/' . $waNumber . '?text=' . urlencode($waMessage) : '';

// Build mailto link
$mailtoLink = 'mailto:' . rawurlencode($lead['email'])
    . '?subject=' . rawurlencode($emailSubject)
    . '&body=' . rawurlencode($emailBody);

require_once __DIR__ . '/includes/admin-header.php';
?>

<div class="admin-page-header" style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap;">
    <div>
        <h1>Lead: <?= e($lead['full_name']) ?></h1>
        <p>
            Received <?= date('M d, Y \a\t g:i A', strtotime($lead['created_at'])) ?>
            via <strong style="color: #8B5CF6;"><?= e(str_replace('_', ' ', $lead['source'])) ?></strong>
        </p>
    </div>
    <a href="<?= ADMIN_URL ?>/leads.php" class="admin-btn admin-btn-outline">
        <i class="bi bi-arrow-left"></i> Back to Leads
    </a>
</div>

<?php if ($flash_success): ?>
    <div class="admin-alert success">
        <i class="bi bi-check-circle-fill"></i>
        <div><?= e($flash_success) ?></div>
    </div>
<?php endif; ?>

<!-- Quick Actions -->
<div class="admin-card" style="margin-bottom: 24px;">
    <div class="admin-card-body" style="padding: 16px 20px;">
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <?php if ($waLink): ?>
                <a href="<?= e($waLink) ?>" target="_blank" rel="noopener" class="admin-btn admin-btn-outline admin-btn-sm" style="border-color: rgba(37, 211, 102, 0.5); color: #86EFAC;">
                    <i class="bi bi-whatsapp"></i> WhatsApp
                </a>
            <?php endif; ?>
            <?php if ($lead['phone']): ?>
                <a href="tel:<?= e($lead['phone']) ?>" class="admin-btn admin-btn-outline admin-btn-sm">
                    <i class="bi bi-telephone"></i> Call
                </a>
            <?php endif; ?>
            <a href="<?= e($mailtoLink) ?>" class="admin-btn admin-btn-outline admin-btn-sm">
                <i class="bi bi-envelope"></i> Email
            </a>
            <a href="<?= ADMIN_URL ?>/lead-action.php?action=delete&id=<?= (int)$lead['id'] ?>"
               class="admin-btn admin-btn-danger admin-btn-sm"
               onclick="return confirm('Delete this lead permanently? All notes will also be deleted.');"
               style="margin-left: auto;">
                <i class="bi bi-trash"></i> Delete
            </a>
        </div>
    </div>
</div>

<div class="admin-grid-2">

    <!-- LEFT -->
    <div>

        <!-- Status -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h3><i class="bi bi-flag"></i> Status</h3>
            </div>
            <div class="admin-card-body">
                <form method="post" action="<?= ADMIN_URL ?>/lead-action.php">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="update_status">
                    <input type="hidden" name="lead_id" value="<?= (int)$lead['id'] ?>">

                    <div class="admin-form-group" style="margin-bottom: 16px;">
                        <label>Current Status</label>
                        <div style="margin-bottom: 10px;">
                            <span class="admin-badge <?= e($lead['status']) ?>" style="font-size: 13px; padding: 6px 14px;">
                                <?= e($lead['status']) ?>
                            </span>
                        </div>
                        <select name="status">
                            <?php foreach ($statuses as $st): ?>
                                <option value="<?= e($st) ?>" <?= $lead['status'] === $st ? 'selected' : '' ?>>
                                    <?= e(ucfirst($st)) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="admin-form-group" style="margin-bottom: 16px;">
                        <label for="follow_up_date">Follow-up Date</label>
                        <input type="date" id="follow_up_date" name="follow_up_date"
                               value="<?= e($lead['follow_up_date'] ?? '') ?>">
                        <div class="admin-form-help">Leave empty to clear the follow-up reminder.</div>
                    </div>

                    <button type="submit" class="admin-btn admin-btn-primary" style="width: 100%;">
                        <i class="bi bi-check-lg"></i> Save Changes
                    </button>
                </form>
            </div>
        </div>

        <!-- Contact Info -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h3><i class="bi bi-person"></i> Contact Information</h3>
            </div>
            <div class="admin-card-body">
                <div style="display: flex; flex-direction: column; gap: 18px;">

                    <div>
                        <div style="font-size: 11.5px; color: #6B6B7B; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Full Name</div>
                        <div style="color: #F5F3FF; font-size: 15px; font-weight: 500;"><?= e($lead['full_name']) ?></div>
                    </div>

                    <div>
                        <div style="font-size: 11.5px; color: #6B6B7B; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Email</div>
                        <div><a href="mailto:<?= e($lead['email']) ?>" style="color: #8B5CF6;"><?= e($lead['email']) ?></a></div>
                    </div>

                    <?php if ($lead['phone']): ?>
                    <div>
                        <div style="font-size: 11.5px; color: #6B6B7B; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Phone</div>
                        <div><a href="tel:<?= e($lead['phone']) ?>" style="color: #8B5CF6;"><?= e($lead['phone']) ?></a></div>
                    </div>
                    <?php endif; ?>

                    <?php if ($lead['company']): ?>
                    <div>
                        <div style="font-size: 11.5px; color: #6B6B7B; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Company</div>
                        <div style="color: #F5F3FF;"><?= e($lead['company']) ?></div>
                    </div>
                    <?php endif; ?>

                    <?php if ($lead['service_interest']): ?>
                    <div>
                        <div style="font-size: 11.5px; color: #6B6B7B; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Service Interest</div>
                        <div style="color: #F5F3FF;"><?= e(ucwords(str_replace('-', ' ', $lead['service_interest']))) ?></div>
                    </div>
                    <?php endif; ?>

                    <?php if ($lead['budget_range']): ?>
                    <div>
                        <div style="font-size: 11.5px; color: #6B6B7B; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Budget Range</div>
                        <div style="color: #F5F3FF;"><?= e(ucwords(str_replace('-', ' ', $lead['budget_range']))) ?></div>
                    </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>

        <?php if (!empty($lead['message'])): ?>
        <div class="admin-card">
            <div class="admin-card-header">
                <h3><i class="bi bi-chat-left-text"></i> Message</h3>
            </div>
            <div class="admin-card-body">
                <p style="color: #B4B4C4; line-height: 1.7; white-space: pre-wrap; margin: 0; font-size: 14.5px;"><?= e($lead['message']) ?></p>
            </div>
        </div>
        <?php endif; ?>

    </div>

    <!-- RIGHT -->
    <div>

        <!-- Add Note -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h3><i class="bi bi-plus-circle"></i> Add Note</h3>
            </div>
            <div class="admin-card-body">
                <form method="post" action="<?= ADMIN_URL ?>/lead-action.php">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="add_note">
                    <input type="hidden" name="lead_id" value="<?= (int)$lead['id'] ?>">

                    <div class="admin-form-group" style="margin-bottom: 14px;">
                        <label for="note_type">Note Type</label>
                        <select id="note_type" name="note_type">
                            <?php foreach ($noteTypes as $nt): ?>
                                <option value="<?= e($nt) ?>"><?= e(ucwords(str_replace('_', ' ', $nt))) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="admin-form-group" style="margin-bottom: 14px;">
                        <label for="note">Note <span class="req">*</span></label>
                        <textarea id="note" name="note" required
                                  placeholder="E.g., Called at 3 PM — will send proposal tomorrow..."
                                  style="min-height: 100px;"></textarea>
                    </div>

                    <button type="submit" class="admin-btn admin-btn-primary" style="width: 100%;">
                        <i class="bi bi-plus-lg"></i> Add Note
                    </button>
                </form>
            </div>
        </div>

        <!-- Notes History -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h3><i class="bi bi-clock-history"></i> Notes History (<?= count($notes) ?>)</h3>
            </div>

            <?php if (empty($notes)): ?>
                <div class="admin-card-body">
                    <div class="admin-empty" style="padding: 30px 20px;">
                        <i class="bi bi-journal-text" style="font-size: 36px;"></i>
                        <p style="font-size: 14px;">No notes yet. Add the first one to track your follow-ups.</p>
                    </div>
                </div>
            <?php else: ?>
                <div class="admin-card-body">
                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        <?php foreach ($notes as $note): ?>
                            <div style="padding: 14px 16px; background: #0A0A0A; border: 1px solid rgba(139, 92, 246, 0.1); border-radius: 10px; border-left: 3px solid #8B5CF6;">
                                <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 8px; flex-wrap: wrap;">
                                    <span class="admin-badge" style="background: rgba(139, 92, 246, 0.15); color: #C4B5FD;">
                                        <?= e(str_replace('_', ' ', $note['note_type'])) ?>
                                    </span>
                                    <span style="font-size: 12px; color: #6B6B7B;">
                                        <?= date('M d, Y g:i A', strtotime($note['created_at'])) ?>
                                        <?php if ($note['admin_username']): ?>
                                            · by <?= e($note['admin_username']) ?>
                                        <?php endif; ?>
                                    </span>
                                </div>
                                <div style="color: #B4B4C4; font-size: 14px; line-height: 1.6; white-space: pre-wrap;"><?= e($note['note']) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

    </div>

</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>