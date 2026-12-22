<?php
/**
 * Admin — Add / Edit Pricing Package
 * Location: admin/pricing-edit.php
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

require_admin_login();

$pkg_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$is_edit = $pkg_id > 0;

$admin_page_title = $is_edit ? 'Edit Package' : 'Add Pricing Package';
$admin_active     = 'pricing';

// Default values
$pkg = [
    'id'             => 0,
    'service_id'     => '',
    'name'           => '',
    'description'    => '',
    'price_pkr'      => '',
    'billing_period' => 'monthly',
    'features'       => '',
    'is_featured'    => 0,
    'display_order'  => 0,
    'is_published'   => 1,
];

// Load existing package if editing
if ($is_edit) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM pricing_packages WHERE id = ? LIMIT 1");
        $stmt->execute([$pkg_id]);
        $row = $stmt->fetch();
        if ($row) {
            $pkg = array_merge($pkg, $row);
        } else {
            header('Location: ' . ADMIN_URL . '/pricing.php');
            exit;
        }
    } catch (PDOException $e) {
        header('Location: ' . ADMIN_URL . '/pricing.php');
        exit;
    }
}

// Load all services
$services = [];
try {
    $stmt = $pdo->query("SELECT id, title FROM services ORDER BY display_order ASC");
    $services = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Services load error: ' . $e->getMessage());
}

require_once __DIR__ . '/includes/admin-header.php';
?>

<div class="admin-page-header" style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap;">
    <div>
        <h1><?= e($admin_page_title) ?></h1>
        <p><?= $is_edit ? 'Update this pricing plan.' : 'Add a new pricing plan.' ?></p>
    </div>
    <a href="<?= ADMIN_URL ?>/pricing.php" class="admin-btn admin-btn-outline">
        <i class="bi bi-arrow-left"></i> Back to Pricing
    </a>
</div>

<form method="post" action="<?= ADMIN_URL ?>/pricing-action.php">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= (int)$pkg['id'] ?>">

    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="bi bi-info-circle"></i> Package Details</h3>
        </div>
        <div class="admin-card-body">

            <div class="admin-form-row">
                <div class="admin-form-group">
                    <label for="name">Package Name <span class="req">*</span></label>
                    <input type="text" id="name" name="name" required maxlength="150"
                           placeholder="e.g., Starter, Premium, Enterprise"
                           value="<?= e($pkg['name']) ?>">
                </div>

                <div class="admin-form-group">
                    <label for="service_id">Related Service <span class="req">*</span></label>
                    <select id="service_id" name="service_id" required>
                        <option value="">— Select a service —</option>
                        <?php foreach ($services as $svc): ?>
                            <option value="<?= (int)$svc['id'] ?>" <?= (int)$pkg['service_id'] === (int)$svc['id'] ? 'selected' : '' ?>>
                                <?= e($svc['title']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="admin-form-row single">
                <div class="admin-form-group">
                    <label for="description">Short Description</label>
                    <input type="text" id="description" name="description" maxlength="255"
                           value="<?= e($pkg['description']) ?>" placeholder="Brief summary of the plan">
                </div>
            </div>

        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="bi bi-currency-dollar"></i> Price &amp; Billing</h3>
        </div>
        <div class="admin-card-body">

            <div class="admin-form-row">
                <div class="admin-form-group">
                    <label for="billing_period">Billing Period <span class="req">*</span></label>
                    <select id="billing_period" name="billing_period">
                        <option value="monthly"  <?= $pkg['billing_period'] === 'monthly' ? 'selected' : '' ?>>Per Month</option>
                        <option value="yearly"   <?= $pkg['billing_period'] === 'yearly' ? 'selected' : '' ?>>Per Year</option>
                        <option value="one_time" <?= $pkg['billing_period'] === 'one_time' ? 'selected' : '' ?>>One Time</option>
                        <option value="custom"   <?= $pkg['billing_period'] === 'custom' ? 'selected' : '' ?>>Custom (Quote)</option>
                    </select>
                </div>

                <div class="admin-form-group">
                    <label for="price_pkr">Price (USD $)</label>
                    <input type="number" step="0.01" min="0" id="price_pkr" name="price_pkr"
                           placeholder="e.g., 299" value="<?= e((string)$pkg['price_pkr']) ?>">
                    <div class="admin-form-help">Leave empty for "Custom" billing period.</div>
                </div>
                
                <div class="admin-form-group">
                    <label for="display_order">Display Order</label>
                    <input type="number" id="display_order" name="display_order" min="0" max="999"
                           value="<?= (int)$pkg['display_order'] ?>">
                </div>
            </div>

        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="bi bi-list-check"></i> Features</h3>
        </div>
        <div class="admin-card-body">
            <div class="admin-form-group">
                <label for="features">What's Included (one per line)</label>
                <textarea id="features" name="features" rows="6"
                          placeholder="Up to 3 Services&#10;Full Strategy&#10;Bi-Weekly Reports"><?= e($pkg['features']) ?></textarea>
            </div>
        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="bi bi-toggle-on"></i> Display Options</h3>
        </div>
        <div class="admin-card-body">
            <div style="display:flex;gap:28px;flex-wrap:wrap;">
                <label style="color:#F5F3FF;font-size:14px; cursor:pointer;">
                    <input type="checkbox" name="is_published" value="1" <?= $pkg['is_published'] ? 'checked' : '' ?>> Published
                </label>
                <label style="color:#F5F3FF;font-size:14px; cursor:pointer;">
                    <input type="checkbox" name="is_featured" value="1" <?= $pkg['is_featured'] ? 'checked' : '' ?>> Mark as "Most Popular"
                </label>
            </div>
        </div>
    </div>

    <div class="admin-form-actions">
        <button type="submit" class="admin-btn admin-btn-primary">
            <i class="bi bi-check-lg"></i> <?= $is_edit ? 'Save Changes' : 'Create Package' ?>
        </button>
        <a href="<?= ADMIN_URL ?>/pricing.php" class="admin-btn admin-btn-outline">Cancel</a>
        
        <?php if ($is_edit): ?>
            <a href="<?= ADMIN_URL ?>/pricing-action.php?action=delete&id=<?= (int)$pkg_id ?>"
               class="admin-btn admin-btn-danger"
               onclick="return confirm('Delete this package?');"
               style="margin-left: auto;">
                <i class="bi bi-trash"></i> Delete Package
            </a>
        <?php endif; ?>
    </div>
</form>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>