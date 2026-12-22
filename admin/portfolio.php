<?php
/**
 * Admin — Portfolio List
 * Location: admin/portfolio.php
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

require_admin_login();

$admin_page_title = 'Portfolio';
$admin_active     = 'portfolio';

$flash = isset($_GET['saved']) ? 'Changes saved.' : (isset($_GET['deleted']) ? 'Project deleted.' : '');

$projects = [];
try {
    $stmt = $pdo->query("
        SELECT p.id, p.slug, p.title, p.client_name, p.featured_image,
               p.project_date, p.is_published, p.display_order,
               c.name AS category_name
        FROM portfolio_projects p
        LEFT JOIN portfolio_categories c ON c.id = p.category_id
        ORDER BY p.display_order ASC, p.created_at DESC
    ");
    $projects = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Portfolio load error: ' . $e->getMessage());
}

require_once __DIR__ . '/includes/admin-header.php';
?>

<div class="admin-page-header" style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap;">
    <div>
        <h1>Portfolio</h1>
        <p>Manage your project case studies and images.</p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="<?= ADMIN_URL ?>/portfolio-categories.php" class="admin-btn admin-btn-outline">
            <i class="bi bi-tags"></i> Categories
        </a>
        <a href="<?= ADMIN_URL ?>/portfolio-edit.php" class="admin-btn admin-btn-primary">
            <i class="bi bi-plus-lg"></i> Add New Project
        </a>
    </div>
</div>

<?php if ($flash): ?>
    <div class="admin-alert success">
        <i class="bi bi-check-circle-fill"></i>
        <div><?= e($flash) ?></div>
    </div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-header">
        <h3><i class="bi bi-briefcase"></i> <?= count($projects) ?> Project<?= count($projects) !== 1 ? 's' : '' ?></h3>
    </div>

    <?php if (empty($projects)): ?>
        <div class="admin-card-body">
            <div class="admin-empty">
                <i class="bi bi-briefcase"></i>
                <h4>No projects yet</h4>
                <p>Add your first portfolio project to showcase your work.</p>
                <a href="<?= ADMIN_URL ?>/portfolio-edit.php" class="admin-btn admin-btn-primary" style="margin-top: 20px;">
                    <i class="bi bi-plus-lg"></i> Add Project
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 80px;">Image</th>
                        <th>Title</th>
                        <th>Client</th>
                        <th>Category</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th style="width: 180px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($projects as $p): ?>
                        <tr>
                            <td>
                                <?php if (!empty($p['featured_image'])): ?>
                                    <img src="<?= e($p['featured_image']) ?>" alt=""
                                         style="width: 60px; height: 40px; object-fit: cover; border-radius: 6px; border: 1px solid rgba(139,92,246,0.2);">
                                <?php else: ?>
                                    <div style="width: 60px; height: 40px; border-radius: 6px; background: linear-gradient(135deg, #4C1D95, #8B5CF6); display: flex; align-items: center; justify-content: center; color: white; font-size: 16px;">
                                        <i class="bi bi-briefcase"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="cell-strong"><?= e($p['title']) ?></td>
                            <td><?= e($p['client_name'] ?: '—') ?></td>
                            <td>
                                <?php if ($p['category_name']): ?>
                                    <span class="admin-badge" style="background: rgba(139, 92, 246, 0.15); color: #C4B5FD;"><?= e($p['category_name']) ?></span>
                                <?php else: ?>
                                    <span style="color: #6B6B7B;">—</span>
                                <?php endif; ?>
                            </td>
                            <td><?= $p['project_date'] ? date('M Y', strtotime($p['project_date'])) : '—' ?></td>
                            <td>
                                <?php if ($p['is_published']): ?>
                                    <span class="admin-badge published">Published</span>
                                <?php else: ?>
                                    <span class="admin-badge draft">Hidden</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div style="display: flex; gap: 6px;">
                                    <a href="<?= ADMIN_URL ?>/portfolio-edit.php?id=<?= (int)$p['id'] ?>" class="admin-btn admin-btn-primary admin-btn-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <a href="<?= ADMIN_URL ?>/portfolio-action.php?action=delete&id=<?= (int)$p['id'] ?>"
                                       class="admin-btn admin-btn-danger admin-btn-sm"
                                       onclick="return confirm('Delete this project? All gallery images will also be deleted.');">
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