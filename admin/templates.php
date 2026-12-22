<?php
/**
 * Admin — Message Templates
 * Location: admin/templates.php
 * Edit WhatsApp + Email templates for leads and appointments.
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

require_admin_login();

$admin_page_title = 'Message Templates';
$admin_active     = 'templates';

$success = '';
$errors  = [];

// All template keys we manage
$templateKeys = [
    // Lead templates
    'whatsapp_template',
    'email_subject_template',
    'email_body_template',
    // Appointment templates
    'wa_appt_confirm',
    'wa_appt_reminder',
    'email_appt_subject_confirm',
    'email_appt_body_confirm',
    'email_appt_subject_reminder',
    'email_appt_body_reminder',
];

// Load current values
$current = array_fill_keys($templateKeys, '');
try {
    $placeholders = implode(',', array_fill(0, count($templateKeys), '?'));
    $stmt = $pdo->prepare("SELECT setting_key, setting_value FROM settings WHERE setting_key IN ($placeholders)");
    $stmt->execute($templateKeys);
    while ($row = $stmt->fetch()) {
        $current[$row['setting_key']] = $row['setting_value'];
    }
} catch (PDOException $e) {
    error_log('Templates load error: ' . $e->getMessage());
}

// Defaults (used if template is empty)
$defaults = [
    'whatsapp_template' => "Hello {name}! 👋\n\nThank you for reaching out to {site_name}.\n\nWe received your inquiry about {service} and we're excited to help you grow your business online.\n\nCould you share a bit more about what you need help with? We'll get back to you with the best solution.\n\n— Team {site_name}",

    'email_subject_template' => "Re: Your inquiry to {site_name}",

    'email_body_template' => "Hi {name},\n\nThank you for reaching out to {site_name}. We've received your inquiry about {service}.\n\nHere's what we can help you with:\n\n• Social Media Marketing\n• Meta Ads (Facebook & Instagram)\n• Google Ads\n• Search Engine Optimization (SEO)\n• Web Development\n• Real Estate Marketing\n\nTo give you the most useful advice, we'd love to know:\n\n1. What's your main goal? (More leads, sales, brand awareness?)\n2. What's your approximate budget range?\n3. When would you like to start?\n\nJust reply to this email or WhatsApp us at {whatsapp}.\n\nWe'll get back to you with a personalized plan within 24 hours.\n\nBest regards,\n{admin_name}\n{site_name}\n{site_email}\n{site_phone}",

    'wa_appt_confirm' => "Hello {name}! 👋\n\nThank you for booking a call with {site_name}.\n\nYour appointment is scheduled for:\n\n📅 Date: {date}\n⏰ Time: {time} (PKT)\n\nWe will call you at this time. If you need to reschedule, just let us know here.\n\nLooking forward to talking with you!\n\n— Team {site_name}",

    'wa_appt_reminder' => "Hello {name}! 👋\n\nQuick reminder — we have a call scheduled for:\n\n📅 Tomorrow, {date}\n⏰ {time} (PKT)\n\nWe will call you at this time. See you then!\n\n— Team {site_name}",

    'email_appt_subject_confirm' => "Appointment Confirmed — {site_name}",

    'email_appt_body_confirm' => "Hi {name},\n\nThank you for booking a call with {site_name}.\n\nHere are your appointment details:\n\n📅 Date:  {date}\n⏰ Time:  {time} (PKT)\n📞 Call:  We will call you at this time\n👤 With:  {admin_name}\n\nWhat we'll cover:\n• Understanding your business and goals\n• Discussing your {service} needs\n• Answering any questions you have\n• Recommending the best approach for you\n\nThis is a free 30-minute consultation — no commitment required.\n\nIf you need to reschedule, just reply to this email or WhatsApp us at {whatsapp}.\n\nTalk soon!\n\nBest regards,\n{admin_name}\n{site_name}\n{site_email}\n{site_phone}",

    'email_appt_subject_reminder' => "Reminder: Our call tomorrow — {site_name}",

    'email_appt_body_reminder' => "Hi {name},\n\nQuick reminder — we have a call scheduled for tomorrow.\n\n📅 Date:  {date}\n⏰ Time:  {time} (PKT)\n\nWe will call you at this time. Please make sure you are available.\n\nIf anything has changed and you need to reschedule, just reply to this email or WhatsApp us at {whatsapp}.\n\nLooking forward to talking with you!\n\nBest regards,\n{admin_name}\n{site_name}\n{site_email}\n{site_phone}",
];

// Fill empty with defaults
foreach ($defaults as $k => $v) {
    if (empty($current[$k])) {
        $current[$k] = $v;
    }
}

// Handle save
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Session expired. Refresh and try again.';
    } else {
        foreach ($templateKeys as $key) {
            $val = (string)($_POST[$key] ?? '');
            if (trim($val) === '') {
                $errors[] = 'Template "' . str_replace('_', ' ', $key) . '" cannot be empty.';
            }
        }

        if (empty($errors)) {
            try {
                $stmt = $pdo->prepare("
                    INSERT INTO settings (setting_key, setting_value, setting_group)
                    VALUES (?, ?, 'templates')
                    ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
                ");
                foreach ($templateKeys as $key) {
                    $stmt->execute([$key, $_POST[$key]]);
                    $current[$key] = $_POST[$key];
                }
                $success = 'Templates saved successfully.';
            } catch (PDOException $e) {
                error_log('Templates save error: ' . $e->getMessage());
                $errors[] = 'Database error while saving.';
            }
        }
    }
}

require_once __DIR__ . '/includes/admin-header.php';
?>

<div class="admin-page-header">
    <h1>Message Templates</h1>
    <p>Customize the messages that open when you click WhatsApp or Email.</p>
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

<!-- Placeholder cheat sheet -->
<div class="admin-card" style="margin-bottom: 24px;">
    <div class="admin-card-header">
        <h3><i class="bi bi-braces"></i> Available Placeholders</h3>
    </div>
    <div class="admin-card-body">
        <p style="color: #B4B4C4; font-size: 14px; margin-bottom: 16px;">
            Type these codes inside your templates. They auto-replace with real values.
        </p>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 10px;">
            <?php
            $placeholders = [
                '{name}'       => "Client's full name",
                '{email}'      => "Client's email",
                '{phone}'      => "Client's phone",
                '{service}'    => "Service they asked about",
                '{company}'    => "Client's company",
                '{date}'       => "Appointment date (long form)",
                '{time}'       => "Appointment time",
                '{site_name}'  => "Your site name",
                '{site_email}' => "Your contact email",
                '{site_phone}' => "Your contact phone",
                '{whatsapp}'   => "Your WhatsApp number",
                '{admin_name}' => "Your admin name",
            ];
            foreach ($placeholders as $code => $desc): ?>
                <div style="padding: 10px 14px; background: #0A0A0A; border: 1px solid rgba(139, 92, 246, 0.15); border-radius: 8px;">
                    <div style="color: #8B5CF6; font-family: monospace; font-size: 13px; font-weight: 700;"><?= e($code) ?></div>
                    <div style="color: #B4B4C4; font-size: 12.5px; margin-top: 2px;"><?= e($desc) ?></div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="admin-alert info" style="margin-top: 16px; margin-bottom: 0;">
            <i class="bi bi-info-circle-fill"></i>
            <div><strong>Note:</strong> <code>{date}</code> and <code>{time}</code> only work in appointment templates, not lead templates.</div>
        </div>
    </div>
</div>

<!-- Templates form -->
<form method="post" action="<?= ADMIN_URL ?>/templates.php">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

    <!-- ============================================== -->
    <!-- LEADS SECTION -->
    <!-- ============================================== -->
    <div style="margin: 40px 0 24px;">
        <h2 style="font-family: 'Space Grotesk', sans-serif; font-size: 22px; color: #F5F3FF; margin: 0 0 8px; display: flex; align-items: center; gap: 10px;">
            <i class="bi bi-person-lines-fill" style="color: #8B5CF6;"></i>
            Lead Templates
        </h2>
        <p style="color: #B4B4C4; font-size: 14.5px; margin: 0;">Used when you click WhatsApp or Email on a **lead**.</p>
    </div>

    <!-- Lead WhatsApp -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="bi bi-whatsapp"></i> Lead — WhatsApp Message</h3>
        </div>
        <div class="admin-card-body">
            <div class="admin-form-group">
                <textarea name="whatsapp_template" rows="10" required
                          style="font-family: monospace; font-size: 14px; line-height: 1.6;"><?= e($current['whatsapp_template']) ?></textarea>
            </div>
        </div>
    </div>

    <!-- Lead Email Subject -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="bi bi-envelope"></i> Lead — Email Subject</h3>
        </div>
        <div class="admin-card-body">
            <div class="admin-form-group">
                <input type="text" name="email_subject_template" required
                       value="<?= e($current['email_subject_template']) ?>">
            </div>
        </div>
    </div>

    <!-- Lead Email Body -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="bi bi-file-text"></i> Lead — Email Body</h3>
        </div>
        <div class="admin-card-body">
            <div class="admin-form-group">
                <textarea name="email_body_template" rows="18" required
                          style="font-family: monospace; font-size: 14px; line-height: 1.6;"><?= e($current['email_body_template']) ?></textarea>
            </div>
        </div>
    </div>

    <!-- ============================================== -->
    <!-- APPOINTMENTS SECTION -->
    <!-- ============================================== -->
    <div style="margin: 50px 0 24px;">
        <h2 style="font-family: 'Space Grotesk', sans-serif; font-size: 22px; color: #F5F3FF; margin: 0 0 8px; display: flex; align-items: center; gap: 10px;">
            <i class="bi bi-calendar-check" style="color: #8B5CF6;"></i>
            Appointment Templates
        </h2>
        <p style="color: #B4B4C4; font-size: 14.5px; margin: 0;">Used when you click WhatsApp or Email on an **appointment**.</p>
    </div>

    <!-- Appointment WhatsApp — Confirm -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="bi bi-whatsapp"></i> Appointment — WhatsApp Confirmation</h3>
        </div>
        <div class="admin-card-body">
            <p style="color: #B4B4C4; font-size: 14px; margin: 0 0 14px;">Send right after they book the appointment.</p>
            <div class="admin-form-group">
                <textarea name="wa_appt_confirm" rows="10" required
                          style="font-family: monospace; font-size: 14px; line-height: 1.6;"><?= e($current['wa_appt_confirm']) ?></textarea>
            </div>
        </div>
    </div>

    <!-- Appointment WhatsApp — Reminder -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="bi bi-whatsapp"></i> Appointment — WhatsApp Reminder</h3>
        </div>
        <div class="admin-card-body">
            <p style="color: #B4B4C4; font-size: 14px; margin: 0 0 14px;">Send the day before the appointment.</p>
            <div class="admin-form-group">
                <textarea name="wa_appt_reminder" rows="8" required
                          style="font-family: monospace; font-size: 14px; line-height: 1.6;"><?= e($current['wa_appt_reminder']) ?></textarea>
            </div>
        </div>
    </div>

    <!-- Appointment Email Subject — Confirm -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="bi bi-envelope"></i> Appointment — Confirmation Email Subject</h3>
        </div>
        <div class="admin-card-body">
            <div class="admin-form-group">
                <input type="text" name="email_appt_subject_confirm" required
                       value="<?= e($current['email_appt_subject_confirm']) ?>">
            </div>
        </div>
    </div>

    <!-- Appointment Email Body — Confirm -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="bi bi-file-text"></i> Appointment — Confirmation Email Body</h3>
        </div>
        <div class="admin-card-body">
            <div class="admin-form-group">
                <textarea name="email_appt_body_confirm" rows="18" required
                          style="font-family: monospace; font-size: 14px; line-height: 1.6;"><?= e($current['email_appt_body_confirm']) ?></textarea>
            </div>
        </div>
    </div>

    <!-- Appointment Email Subject — Reminder -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="bi bi-envelope"></i> Appointment — Reminder Email Subject</h3>
        </div>
        <div class="admin-card-body">
            <div class="admin-form-group">
                <input type="text" name="email_appt_subject_reminder" required
                       value="<?= e($current['email_appt_subject_reminder']) ?>">
            </div>
        </div>
    </div>

    <!-- Appointment Email Body — Reminder -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="bi bi-file-text"></i> Appointment — Reminder Email Body</h3>
        </div>
        <div class="admin-card-body">
            <div class="admin-form-group">
                <textarea name="email_appt_body_reminder" rows="16" required
                          style="font-family: monospace; font-size: 14px; line-height: 1.6;"><?= e($current['email_appt_body_reminder']) ?></textarea>
            </div>
        </div>
    </div>

    <div class="admin-form-actions" style="position: sticky; bottom: 0; background: #0E0E14; padding: 16px 0; margin-top: 40px; border-top: 1px solid rgba(139, 92, 246, 0.2);">
        <button type="submit" class="admin-btn admin-btn-primary">
            <i class="bi bi-check-lg"></i> Save All Templates
        </button>
        <a href="<?= ADMIN_URL ?>/templates.php" class="admin-btn admin-btn-outline">
            <i class="bi bi-arrow-counterclockwise"></i> Reset
        </a>
    </div>

</form>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>