<?php
/**
 * Admin — Add / Edit Service
 * Location: admin/service-edit.php
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

require_admin_login();

$service_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$is_edit = $service_id > 0;

$admin_page_title = $is_edit ? 'Edit Service' : 'Add New Service';
$admin_active     = 'services';

// Load existing if editing
$svc = [
    'id'                  => 0,
    'slug'                => '',
    'title'               => '',
    'short_description'   => '',
    'long_description'    => '',
    'icon'                => 'bi-briefcase',
    'featured_image'      => '',
    'starting_price_pkr'  => '',
    'meta_title'          => '',
    'meta_description'    => '',
    'display_order'       => 0,
    'is_published'        => 1,
];

if ($is_edit) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ? LIMIT 1");
        $stmt->execute([$service_id]);
        $row = $stmt->fetch();
        if ($row) {
            $svc = array_merge($svc, $row);
        } else {
            header('Location: ' . ADMIN_URL . '/services.php');
            exit;
        }
    } catch (PDOException $e) {
        error_log('Service load error: ' . $e->getMessage());
        header('Location: ' . ADMIN_URL . '/services.php');
        exit;
    }
}

// Handle save
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Session expired. Refresh and try again.';
    } else {
        $title        = trim($_POST['title'] ?? '');
        $slug         = trim($_POST['slug'] ?? '');
        $short_desc   = trim($_POST['short_description'] ?? '');
        $long_desc    = trim($_POST['long_description'] ?? '');
        $icon         = trim($_POST['icon'] ?? 'bi-briefcase');
        $price        = trim($_POST['starting_price_pkr'] ?? '');
        $meta_title   = trim($_POST['meta_title'] ?? '');
        $meta_desc    = trim($_POST['meta_description'] ?? '');
        $order        = (int)($_POST['display_order'] ?? 0);
        $published    = isset($_POST['is_published']) ? 1 : 0;

        // Auto-generate slug if empty
        if ($slug === '' && $title !== '') {
            $slug = make_slug($title);
        }

        // Validate
        if ($title === '')            $errors[] = 'Title is required.';
        if (strlen($title) > 150)     $errors[] = 'Title is too long.';
        if ($slug === '')             $errors[] = 'Slug is required.';
        if (!preg_match('/^[a-z0-9-]+$/', $slug)) $errors[] = 'Slug must contain only lowercase letters, numbers, and dashes.';
        if (strlen($short_desc) > 300) $errors[] = 'Short description must be under 300 characters.';
        if ($price !== '' && !is_numeric($price)) $errors[] = 'Starting price must be a number.';

        // Check slug uniqueness
        if (empty($errors)) {
            try {
                $stmt = $pdo->prepare("SELECT id FROM services WHERE slug = ? AND id != ? LIMIT 1");
                $stmt->execute([$slug, $service_id]);
                if ($stmt->fetch()) {
                    $errors[] = 'That slug is already used by another service.';
                }
            } catch (PDOException $e) {
                error_log('Slug check error: ' . $e->getMessage());
            }
        }

        if (empty($errors)) {
            try {
                if ($is_edit) {
                    // ----- UPDATE existing service -----
                    $stmt = $pdo->prepare("
                        UPDATE services SET
                            slug = ?, title = ?, short_description = ?, long_description = ?,
                            icon = ?, starting_price_pkr = ?, meta_title = ?, meta_description = ?,
                            display_order = ?, is_published = ?
                        WHERE id = ?
                    ");
                    $stmt->execute([
                        $slug, $title, $short_desc ?: null, $long_desc ?: null,
                        $icon ?: null, $price !== '' ? $price : null, $meta_title ?: null, $meta_desc ?: null,
                        $order, $published, $service_id
                    ]);

                    // Sync category names (in case service title changed)
                    try {
                        $stmt = $pdo->prepare("UPDATE portfolio_categories SET name = ? WHERE slug = ?");
                        $stmt->execute([$title, $slug]);
                        $stmt = $pdo->prepare("UPDATE blog_categories SET name = ? WHERE slug = ?");
                        $stmt->execute([$title, $slug]);
                    } catch (PDOException $e) {
                        error_log('Category sync error: ' . $e->getMessage());
                    }

                } else {
                    // ----- INSERT new service -----
                    $stmt = $pdo->prepare("
                        INSERT INTO services
                            (slug, title, short_description, long_description, icon,
                             starting_price_pkr, meta_title, meta_description, display_order, is_published)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        $slug, $title, $short_desc ?: null, $long_desc ?: null,
                        $icon ?: null, $price !== '' ? $price : null, $meta_title ?: null, $meta_desc ?: null,
                        $order, $published
                    ]);

                    // ---- AUTO-CREATE MATCHING CATEGORIES ----

                    // 1. Portfolio category
                    try {
                        $stmt = $pdo->prepare("SELECT id FROM portfolio_categories WHERE slug = ? LIMIT 1");
                        $stmt->execute([$slug]);
                        if (!$stmt->fetch()) {
                            $stmt = $pdo->prepare("INSERT INTO portfolio_categories (name, slug) VALUES (?, ?)");
                            $stmt->execute([$title, $slug]);
                        }
                    } catch (PDOException $e) {
                        error_log('Auto portfolio category error: ' . $e->getMessage());
                    }

                    // 2. Blog category
                    try {
                        $stmt = $pdo->prepare("SELECT id FROM blog_categories WHERE slug = ? LIMIT 1");
                        $stmt->execute([$slug]);
                        if (!$stmt->fetch()) {
                            $stmt = $pdo->prepare("INSERT INTO blog_categories (name, slug) VALUES (?, ?)");
                            $stmt->execute([$title, $slug]);
                        }
                    } catch (PDOException $e) {
                        error_log('Auto blog category error: ' . $e->getMessage());
                    }
                }

                header('Location: ' . ADMIN_URL . '/services.php?saved=1');
                exit;
            } catch (PDOException $e) {
                error_log('Service save error: ' . $e->getMessage());
                $errors[] = 'Database error while saving the service.';
            }
        }

        // Re-fill form with submitted values
        $svc = array_merge($svc, [
            'title'              => $title,
            'slug'               => $slug,
            'short_description'  => $short_desc,
            'long_description'   => $long_desc,
            'icon'               => $icon,
            'starting_price_pkr' => $price,
            'meta_title'         => $meta_title,
            'meta_description'   => $meta_desc,
            'display_order'      => $order,
            'is_published'       => $published,
        ]);
    }
}

// Sample icons
$suggestedIcons = [
    'bi-instagram', 'bi-facebook', 'bi-google', 'bi-search',
    'bi-code-slash', 'bi-palette', 'bi-camera-video', 'bi-building',
    'bi-briefcase', 'bi-graph-up-arrow', 'bi-megaphone', 'bi-chat-dots',
    'bi-star', 'bi-lightbulb', 'bi-gear', 'bi-phone',
    'bi-cart', 'bi-shop', 'bi-camera', 'bi-pencil-square',
];

require_once __DIR__ . '/includes/admin-header.php';
?>

<div class="admin-page-header" style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap;">
    <div>
        <h1><?= e($admin_page_title) ?></h1>
        <p><?= $is_edit ? 'Update this service\'s details.' : 'Add a new service to your website.' ?></p>
    </div>
    <a href="<?= ADMIN_URL ?>/services.php" class="admin-btn admin-btn-outline">
        <i class="bi bi-arrow-left"></i> Back to Services
    </a>
</div>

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

<?php if (!$is_edit): ?>
    <div class="admin-alert info">
        <i class="bi bi-info-circle-fill"></i>
        <div>
            <strong>Auto-sync enabled:</strong> When you save, matching <strong>Blog</strong> and <strong>Portfolio</strong> categories will be created automatically with the same name and slug.
        </div>
    </div>
<?php endif; ?>

<form method="post" action="<?= ADMIN_URL ?>/service-edit.php<?= $is_edit ? '?id=' . (int)$service_id : '' ?>">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

    <!-- BASIC INFO -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="bi bi-info-circle"></i> Basic Information</h3>
        </div>
        <div class="admin-card-body">

            <div class="admin-form-row">
                <div class="admin-form-group">
                    <label for="title">Service Title <span class="req">*</span></label>
                    <input type="text" id="title" name="title" required maxlength="150"
                           placeholder="e.g., Search Engine Optimization"
                           value="<?= e($svc['title']) ?>">
                </div>

                <div class="admin-form-group">
                    <label for="slug">URL Slug <span class="req">*</span></label>
                    <input type="text" id="slug" name="slug" required maxlength="100"
                           pattern="[a-z0-9-]+"
                           placeholder="e.g., seo"
                           value="<?= e($svc['slug']) ?>">
                    <div class="admin-form-help">Only lowercase letters, numbers, and dashes. Leave blank to auto-generate from title.</div>
                </div>
            </div>

            <div class="admin-form-row single">
                <div class="admin-form-group">
                    <label for="short_description">Short Description</label>
                    <textarea id="short_description" name="short_description" maxlength="300" rows="3"
                              placeholder="Brief one-liner (shown on cards and previews)."><?= e($svc['short_description']) ?></textarea>
                    <div class="admin-form-help">Max 300 characters.</div>
                </div>
            </div>

        </div>
    </div>

    <!-- ICON + PRICE -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="bi bi-palette"></i> Icon &amp; Pricing</h3>
        </div>
        <div class="admin-card-body">

            <div class="admin-form-row">
                <div class="admin-form-group">
                    <label for="icon">Icon (Bootstrap Icon class)</label>
                    <input type="text" id="icon" name="icon" maxlength="80"
                           placeholder="e.g., bi-search"
                           value="<?= e($svc['icon']) ?>">
                    <div class="admin-form-help">Preview: <i class="bi <?= e($svc['icon'] ?: 'bi-briefcase') ?>" style="color: #8B5CF6; font-size: 18px; margin-left: 6px;"></i></div>
                </div>

                <div class="admin-form-group">
                    <label for="starting_price_pkr">Starting Price (USD $)</label>
                    <input type="text" id="starting_price_pkr" name="starting_price_pkr" maxlength="20"
                           placeholder="e.g., 25000"
                           value="<?= e($svc['starting_price_pkr']) ?>">
                    <div class="admin-form-help">Numbers only. Leave empty to hide price.</div>
                </div>
            </div>

            <div class="admin-form-row single">
                <div class="admin-form-group">
                    <label>Suggested Icons (click to use)</label>
                    <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-top: 6px;">
                        <?php foreach ($suggestedIcons as $ico): ?>
                            <button type="button"
                                    onclick="document.getElementById('icon').value='<?= e($ico) ?>';"
                                    style="width: 42px; height: 42px; border-radius: 8px; background: #0A0A0A; border: 1px solid rgba(139, 92, 246, 0.2); color: #8B5CF6; cursor: pointer; font-size: 18px;"
                                    title="<?= e($ico) ?>">
                                <i class="bi <?= e($ico) ?>"></i>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- LONG DESCRIPTION -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="bi bi-file-text"></i> Long Description (Optional)</h3>
        </div>
        <div class="admin-card-body">
            <div class="admin-form-group">
                <label for="long_description">Detailed description for the service page</label>
                <textarea id="long_description" name="long_description" rows="10"
                          placeholder="Detailed service description. HTML allowed."><?= e($svc['long_description']) ?></textarea>
                <div class="admin-form-help">Shown on the individual service page. Can include HTML for formatting.</div>
            </div>
        </div>
    </div>

    <!-- SEO -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="bi bi-search"></i> SEO (Optional)</h3>
        </div>
        <div class="admin-card-body">

            <div class="admin-form-row single">
                <div class="admin-form-group">
                    <label for="meta_title">Meta Title</label>
                    <input type="text" id="meta_title" name="meta_title" maxlength="200"
                           placeholder="Shown in browser tab and Google results"
                           value="<?= e($svc['meta_title']) ?>">
                </div>
            </div>

            <div class="admin-form-row single">
                <div class="admin-form-group">
                    <label for="meta_description">Meta Description</label>
                    <textarea id="meta_description" name="meta_description" maxlength="300" rows="3"
                              placeholder="Brief description for Google search results (150–160 chars best)."><?= e($svc['meta_description']) ?></textarea>
                </div>
            </div>

        </div>
    </div>

    <!-- PUBLISHING -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="bi bi-toggle-on"></i> Publishing</h3>
        </div>
        <div class="admin-card-body">

            <div class="admin-form-row">
                <div class="admin-form-group">
                    <label for="display_order">Display Order</label>
                    <input type="number" id="display_order" name="display_order"
                           min="0" max="999"
                           value="<?= (int)$svc['display_order'] ?>">
                    <div class="admin-form-help">Lower numbers appear first.</div>
                </div>

                <div class="admin-form-group">
                    <label>Visibility</label>
                    <label style="display: flex; align-items: center; gap: 10px; padding: 12px 14px; background: #0A0A0A; border: 1px solid rgba(139, 92, 246, 0.2); border-radius: 10px; cursor: pointer;">
                        <input type="checkbox" name="is_published" value="1" <?= $svc['is_published'] ? 'checked' : '' ?> style="width: auto; accent-color: #8B5CF6;">
                        <span style="color: #F5F3FF; font-size: 14.5px;">Published (visible on website)</span>
                    </label>
                </div>
            </div>

        </div>
    </div>

    <div class="admin-form-actions">
        <button type="submit" class="admin-btn admin-btn-primary">
            <i class="bi bi-check-lg"></i> <?= $is_edit ? 'Save Changes' : 'Create Service' ?>
        </button>
        <a href="<?= ADMIN_URL ?>/services.php" class="admin-btn admin-btn-outline">
            <i class="bi bi-x-lg"></i> Cancel
        </a>

        <?php if ($is_edit): ?>
            <a href="<?= ADMIN_URL ?>/service-action.php?action=delete&id=<?= (int)$service_id ?>"
               class="admin-btn admin-btn-danger"
               onclick="return confirm('Delete this service? This cannot be undone.');"
               style="margin-left: auto;">
                <i class="bi bi-trash"></i> Delete Service
            </a>
        <?php endif; ?>
    </div>

</form>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>