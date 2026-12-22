<?php
/**
 * Admin — Pricing Packages List
 * Location: admin/pricing.php
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

require_admin_login();

$admin_page_title = 'Pricing Packages';
$admin_active     = 'pricing';

$flash = isset($_GET['saved']) ? 'Changes saved.' : (isset($_GET['deleted']) ? 'Package deleted.' : '');

$packages = [];
try {
    $stmt = $pdo->query("
        SELECT pp.*, s.title AS service_title
        FROM pricing_packages pp
        LEFT JOIN services s ON s.id = pp.service_id
        ORDER BY pp.display_order ASC, pp.price_pkr ASC
    ");
    $packages = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Pricing load error: ' . $e->getMessage());
}

require_once __DIR__ . '/includes/admin-header.php';
?>

<div class="admin-page-header" style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap;">
    <div>
        <h1>Pricing Packages</h1>
        <p>Manage pricing plans shown on your pricing page.</p>
    </div>
    <a href="<?= ADMIN_URL ?>/pricing-edit.php" class="admin-btn admin-btn-primary">
        <i class="bi bi-plus-lg"></i> Add New Package
    </a>
</div>

<?php if ($flash): ?>
    <div class="admin-alert success">
        <i class="bi bi-check-circle-fill"></i>
        <div><?= e($flash) ?></div>
    </div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-header">
        <h3><i class="bi bi-tags"></i> <?= count($packages) ?> Package<?= count($packages) !== 1 ? 's' : '' ?></h3>
    </div>

    <?php if (empty($packages)): ?>
        <div class="admin-card-body">
            <div class="admin-empty">
                <i class="bi bi-tags"></i>
                <h4>No packages yet</h4>
                <p>Add pricing plans to display on your website.</p>
                <a href="<?= ADMIN_URL ?>/pricing-edit.php" class="admin-btn admin-btn-primary" style="margin-top: 20px;">
                    <i class="bi bi-plus-lg"></i> Add Package
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 50px;">Order</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Billing</th>
                        <th>Service</th>
                        <th>Status</th>
                        <th style="width: 180px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($packages as $pkg): ?>
                        <tr>
                            <td><span style="color: #6B6B7B;"><?= (int)$pkg['display_order'] ?></span></td>
                            <td class="cell-strong">
                                <?= e($pkg['name']) ?>
                                <?php if ($pkg['is_featured']): ?>
                                    <span style="background: #8B5CF6; color: white; font-size: 10px; padding: 2px 8px; border-radius: 999px; margin-left: 8px; font-weight: 700;">FEATURED</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($pkg['billing_period'] === 'custom' || empty($pkg['price_pkr'])): ?>
                                    <span style="color: #8B5CF6; font-weight: 600;">Custom</span>
                                <?php else: ?>
                                    <span style="color: #F5F3FF; font-weight: 600;"><?= format_pkr($pkg['price_pkr']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span style="font-size: 12.5px; color: #B4B4C4; text-transform: capitalize;">
                                    <?= e(str_replace('_', ' ', $pkg['billing_period'])) ?>
                                </span>
                            </td>
                            <td><?= e($pkg['service_title'] ?: '—') ?></td>
                            <td>
                                <?php if ($pkg['is_published']): ?>
                                    <span class="admin-badge published">Published</span>
                                <?php else: ?>
                                    <span class="admin-badge draft">Hidden</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div style="display: flex; gap: 6px;">
                                    <a href="<?= ADMIN_URL ?>/pricing-edit.php?id=<?= (int)$pkg['id'] ?>" class="admin-btn admin-btn-primary admin-btn-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <a href="<?= ADMIN_URL ?>/pricing-action.php?action=delete&id=<?= (int)$pkg['id'] ?>"
                                       class="admin-btn admin-btn-danger admin-btn-sm"
                                       onclick="return confirm('Delete this package?');">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>