<?php
/**
 * Admin — Portfolio Categories
 * Location: admin/portfolio-categories.php
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

require_admin_login();

$admin_page_title = 'Portfolio Categories';
$admin_active     = 'portfolio';

$success = '';
$errors  = [];

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Session expired. Refresh and try again.';
    } else {
        $action = $_POST['action'] ?? '';

        // ADD
        if ($action === 'add') {
            $name = trim($_POST['name'] ?? '');
            if ($name === '') {
                $errors[] = 'Category name is required.';
            } elseif (mb_strlen($name) > 100) {
                $errors[] = 'Category name too long.';
            } else {
                $slug = make_slug($name);
                try {
                    $stmt = $pdo->prepare("SELECT id FROM portfolio_categories WHERE slug = ? LIMIT 1");
                    $stmt->execute([$slug]);
                    if ($stmt->fetch()) {
                        $errors[] = 'A category with this name already exists.';
                    } else {
                        $stmt = $pdo->prepare("INSERT INTO portfolio_categories (name, slug) VALUES (?, ?)");
                        $stmt->execute([$name, $slug]);
                        $success = 'Category added.';
                    }
                } catch (PDOException $e) {
                    error_log('Category add error: ' . $e->getMessage());
                    $errors[] = 'Database error.';
                }
            }
        }

        // DELETE
        if ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                try {
                    $stmt = $pdo->prepare("DELETE FROM portfolio_categories WHERE id = ?");
                    $stmt->execute([$id]);
                    $success = 'Category deleted.';
                } catch (PDOException $e) {
                    error_log('Category delete error: ' . $e->getMessage());
                    $errors[] = 'Cannot delete — category may be in use by projects.';
                }
            }
        }
    }
}

// Load categories with project counts
$categories = [];
try {
    $stmt = $pdo->query("
        SELECT c.id, c.name, c.slug, c.created_at,
               (SELECT COUNT(*) FROM portfolio_projects p WHERE p.category_id = c.id) AS project_count
        FROM portfolio_categories c
        ORDER BY c.name ASC
    ");
    $categories = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Categories load error: ' . $e->getMessage());
}

require_once __DIR__ . '/includes/admin-header.php';
?>

<div class="admin-page-header" style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap;">
    <div>
        <h1>Portfolio Categories</h1>
        <p>Organize your projects into categories.</p>
    </div>
    <a href="<?= ADMIN_URL ?>/portfolio.php" class="admin-btn admin-btn-outline">
        <i class="bi bi-arrow-left"></i> Back to Portfolio
    </a>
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

<div class="admin-grid-2">

    <!-- Add category -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="bi bi-plus-circle"></i> Add Category</h3>
        </div>
        <div class="admin-card-body">
            <form method="post" action="<?= ADMIN_URL ?>/portfolio-categories.php">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="add">

                <div class="admin-form-group" style="margin-bottom: 16px;">
                    <label for="name">Category Name <span class="req">*</span></label>
                    <input type="text" id="name" name="name" required maxlength="100"
                           placeholder="e.g., SEO, Web Design, Branding">
                    <div class="admin-form-help">Slug is generated automatically.</div>
                </div>

                <button type="submit" class="admin-btn admin-btn-primary" style="width: 100%;">
                    <i class="bi bi-plus-lg"></i> Add Category
                </button>
            </form>
        </div>
    </div>

    <!-- List categories -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="bi bi-tags"></i> <?= count($categories) ?> Categor<?= count($categories) === 1 ? 'y' : 'ies' ?></h3>
        </div>

        <?php if (empty($categories)): ?>
            <div class="admin-card-body">
                <div class="admin-empty" style="padding: 30px 20px;">
                    <i class="bi bi-tags" style="font-size: 36px;"></i>
                    <p style="font-size: 14px;">No categories yet. Add your first one.</p>
                </div>
            </div>
        <?php else: ?>
            <div class="admin-card-body" style="padding: 0;">
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Slug</th>
                                <th>Projects</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $cat): ?>
                                <tr>
                                    <td class="cell-strong"><?= e($cat['name']) ?></td>
                                    <td><code style="color: #8B5CF6; font-size: 12.5px;"><?= e($cat['slug']) ?></code></td>
                                    <td><?= (int)$cat['project_count'] ?></td>
                                    <td>
                                        <form method="post" action="<?= ADMIN_URL ?>/portfolio-categories.php" style="display: inline;">
                                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= (int)$cat['id'] ?>">
                                            <button type="submit"
                                                    onclick="return confirm('Delete this category? Projects in this category will become uncategorized.');"
                                                    class="admin-btn admin-btn-danger admin-btn-sm">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>

</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>