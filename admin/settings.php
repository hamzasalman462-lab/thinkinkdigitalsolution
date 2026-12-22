<?php
/**
 * Admin — Site Settings
 * Location: admin/settings.php
 * Manage contact info, WhatsApp, social links, site metadata.
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

require_admin_login();

$admin_page_title = 'Site Settings';
$admin_active     = 'settings';

$success = '';
$errors  = [];

// Definition of editable settings
$editableSettings = [
    'general' => [
        'label'  => 'General',
        'icon'   => 'bi-globe',
        'fields' => [
            'site_name'    => ['label' => 'Site Name',          'type' => 'text', 'placeholder' => 'FORETHINK AGENCY'],
            'site_tagline' => ['label' => 'Tagline',            'type' => 'text', 'placeholder' => 'Digital Marketing Agency'],
        ],
    ],
    'contact' => [
        'label'  => 'Contact Information',
        'icon'   => 'bi-telephone',
        'fields' => [
            'contact_email'   => ['label' => 'Contact Email',    'type' => 'email', 'placeholder' => 'contact@yourdomain.com'],
            'contact_phone'   => ['label' => 'Contact Phone',    'type' => 'tel',   'placeholder' => '+92 300 0000000'],
            'whatsapp_number' => ['label' => 'WhatsApp Number',  'type' => 'text',  'placeholder' => '923001234567', 'help' => 'Digits only, with country code. No + sign. Example: 923001234567'],
            'office_address'  => ['label' => 'Office Address',   'type' => 'text',  'placeholder' => 'Your Office Address'],
            'office_hours'    => ['label' => 'Office Hours',     'type' => 'text',  'placeholder' => 'Mon–Sat: 10 AM – 7 PM PKT'],
        ],
    ],
    'social' => [
        'label'  => 'Social Media Links',
        'icon'   => 'bi-share',
        'fields' => [
            'facebook_url'  => ['label' => 'Facebook URL',   'type' => 'url', 'placeholder' => 'https://facebook.com/yourpage'],
            'instagram_url' => ['label' => 'Instagram URL',  'type' => 'url', 'placeholder' => 'https://instagram.com/yourpage'],
            'linkedin_url'  => ['label' => 'LinkedIn URL',   'type' => 'url', 'placeholder' => 'https://linkedin.com/company/yourpage'],
            'twitter_url'   => ['label' => 'Twitter / X URL','type' => 'url', 'placeholder' => 'https://twitter.com/yourpage'],
        ],
    ],
    'seo' => [
        'label'  => 'SEO Defaults',
        'icon'   => 'bi-search',
        'fields' => [
            'meta_default_title'       => ['label' => 'Default Page Title',       'type' => 'text', 'placeholder' => 'FORETHINK AGENCY - Digital Marketing Agency'],
            'meta_default_description' => ['label' => 'Default Meta Description', 'type' => 'textarea', 'placeholder' => 'Short description of your website (150–160 chars).'],
        ],
    ],
];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Session expired. Refresh and try again.';
    } else {
        try {
            $updated = 0;
            foreach ($editableSettings as $group) {
                foreach ($group['fields'] as $key => $meta) {
                    if (array_key_exists($key, $_POST)) {
                        $value = trim((string)$_POST[$key]);

                        // Basic URL validation
                        if ($meta['type'] === 'url' && $value !== '' && !filter_var($value, FILTER_VALIDATE_URL)) {
                            $errors[] = "Invalid URL for " . $meta['label'] . ".";
                            continue;
                        }
                        // Basic email validation
                        if ($meta['type'] === 'email' && $value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                            $errors[] = "Invalid email for " . $meta['label'] . ".";
                            continue;
                        }
                        // WhatsApp: strip + and spaces
                        if ($key === 'whatsapp_number') {
                            $value = preg_replace('/[^0-9]/', '', $value);
                        }

                        $stmt = $pdo->prepare("
                            INSERT INTO settings (setting_key, setting_value, setting_group)
                            VALUES (?, ?, ?)
                            ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
                        ");
                        $stmt->execute([$key, $value, array_search($group, $editableSettings, true) ?: 'general']);
                        $updated++;
                    }
                }
            }

            if (empty($errors)) {
                $success = "Settings saved successfully.";
            }
        } catch (PDOException $e) {
            error_log('Settings save error: ' . $e->getMessage());
            $errors[] = 'Database error while saving settings.';
        }
    }
}

// Load current values
$currentValues = [];
try {
    $stmt = $pdo->query("SELECT setting_key, setting_value FROM settings");
    while ($row = $stmt->fetch()) {
        $currentValues[$row['setting_key']] = $row['setting_value'];
    }
} catch (PDOException $e) {
    error_log('Settings load error: ' . $e->getMessage());
}

require_once __DIR__ . '/includes/admin-header.php';
?>

<div class="admin-page-header">
    <h1>Site Settings</h1>
    <p>Manage your website's contact information, social links, and default metadata.</p>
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

<form method="post" action="<?= ADMIN_URL ?>/settings.php">

    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

    <?php foreach ($editableSettings as $groupKey => $group): ?>
        <div class="admin-card">
            <div class="admin-card-header">
                <h3><i class="bi <?= e($group['icon']) ?>"></i> <?= e($group['label']) ?></h3>
            </div>
            <div class="admin-card-body">

                <?php
                $fieldKeys = array_keys($group['fields']);
                $isSingleFullWidth = in_array('meta_default_description', $fieldKeys, true);
                ?>

                <div class="admin-form-row <?= $isSingleFullWidth ? 'single' : '' ?>">
                    <?php foreach ($group['fields'] as $key => $meta): ?>
                        <?php
                        $value = $currentValues[$key] ?? '';
                        $isFullWidth = ($meta['type'] === 'textarea');
                        ?>
                        <div class="admin-form-group" style="<?= $isFullWidth ? 'grid-column: 1 / -1;' : '' ?>">
                            <label for="setting_<?= e($key) ?>"><?= e($meta['label']) ?></label>

                            <?php if ($meta['type'] === 'textarea'): ?>
                                <textarea id="setting_<?= e($key) ?>"
                                          name="<?= e($key) ?>"
                                          placeholder="<?= e($meta['placeholder'] ?? '') ?>"
                                          rows="3"><?= e($value) ?></textarea>
                            <?php else: ?>
                                <input type="<?= e($meta['type']) ?>"
                                       id="setting_<?= e($key) ?>"
                                       name="<?= e($key) ?>"
                                       value="<?= e($value) ?>"
                                       placeholder="<?= e($meta['placeholder'] ?? '') ?>">
                            <?php endif; ?>

                            <?php if (!empty($meta['help'])): ?>
                                <div class="admin-form-help"><?= e($meta['help']) ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>

            </div>
        </div>
    <?php endforeach; ?>

    <div class="admin-form-actions">
        <button type="submit" class="admin-btn admin-btn-primary">
            <i class="bi bi-check-lg"></i> Save Settings
        </button>
        <a href="<?= ADMIN_URL ?>/index.php" class="admin-btn admin-btn-outline">
            <i class="bi bi-x-lg"></i> Cancel
        </a>
    </div>

</form>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>