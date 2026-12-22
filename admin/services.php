<?php
/**
 * Admin — Services List
 * Location: admin/services.php
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

require_admin_login();

$admin_page_title = 'Services';
$admin_active     = 'services';

$flash = isset($_GET['saved']) ? 'Changes saved.' : (isset($_GET['deleted']) ? 'Service deleted.' : '');

$services = [];
try {
    $stmt = $pdo->query("
        SELECT id, slug, title, icon, starting_price_pkr, display_order, is_published
        FROM services
        ORDER BY display_order ASC, id ASC
    ");
    $services = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Services load error: ' . $e->getMessage());
}

require_once __DIR__ . '/includes/admin-header.php';
?>

<div class="admin-page-header" style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap;">
    <div>
        <h1>Services</h1>
        <p>Manage your service offerings. These appear on the homepage, services page, and footer.</p>
    </div>
    <a href="<?= ADMIN_URL ?>/service-edit.php" class="admin-btn admin-btn-primary">
        <i class="bi bi-plus-lg"></i> Add New Service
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
        <h3><i class="bi bi-grid"></i> <?= count($services) ?> Service<?= count($services) !== 1 ? 's' : '' ?></h3>
    </div>

    <?php if (empty($services)): ?>
        <div class="admin-card-body">
            <div class="admin-empty">
                <i class="bi bi-grid"></i>
                <h4>No services yet</h4>
                <p>Add your first service to get started.</p>
                <a href="<?= ADMIN_URL ?>/service-edit.php" class="admin-btn admin-btn-primary" style="margin-top: 20px;">
                    <i class="bi bi-plus-lg"></i> Add Service
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 50px;">Order</th>
                        <th>Title</th>
                        <th>Slug</th>
                        <th>Starting Price</th>
                        <th>Status</th>
                        <th style="width: 200px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($services as $svc): ?>
                        <tr>
                            <td><span style="color: #6B6B7B;"><?= (int)$svc['display_order'] ?></span></td>
                            <td class="cell-strong">
                                <i class="bi <?= e($svc['icon'] ?: 'bi-briefcase') ?>" style="color: #8B5CF6; margin-right: 8px;"></i>
                                <?= e($svc['title']) ?>
                            </td>
                            <td><code style="color: #8B5CF6; background: rgba(139, 92, 246, 0.1); padding: 2px 8px; border-radius: 4px; font-size: 12.5px;"><?= e($svc['slug']) ?></code></td>
                            <td><?= $svc['starting_price_pkr'] ? format_pkr($svc['starting_price_pkr']) : '—' ?></td>
                            <td>
                                <?php if ($svc['is_published']): ?>
                                    <span class="admin-badge published">Published</span>
                                <?php else: ?>
                                    <span class="admin-badge draft">Hidden</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div style="display: flex; gap: 6px;">
                                    <a href="<?= ADMIN_URL ?>/service-edit.php?id=<?= (int)$svc['id'] ?>" class="admin-btn admin-btn-primary admin-btn-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <a href="<?= ADMIN_URL ?>/service-action.php?action=delete&id=<?= (int)$svc['id'] ?>"
                                       class="admin-btn admin-btn-danger admin-btn-sm"
                                       onclick="return confirm('Delete this service? This cannot be undone.');">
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