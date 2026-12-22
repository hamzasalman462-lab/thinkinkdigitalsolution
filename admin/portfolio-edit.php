<?php
/**
 * Admin — Add / Edit Portfolio Project
 * Location: admin/portfolio-edit.php
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

require_admin_login();

$project_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$is_edit = $project_id > 0;

$admin_page_title = $is_edit ? 'Edit Project' : 'Add New Project';
$admin_active     = 'portfolio';

// Defaults
$proj = [
    'id'                  => 0,
    'category_id'         => '',
    'slug'                => '',
    'title'               => '',
    'client_name'         => '',
    'short_description'   => '',
    'full_description'    => '',
    'featured_image'      => '',
    'project_url'         => '',
    'project_date'        => '',
    'services_used'       => '',
    'meta_title'          => '',
    'meta_description'    => '',
    'is_published'        => 0,
    'display_order'       => 0,
];

// Load existing
if ($is_edit) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM portfolio_projects WHERE id = ? LIMIT 1");
        $stmt->execute([$project_id]);
        $row = $stmt->fetch();
        if ($row) {
            $proj = array_merge($proj, $row);
        } else {
            header('Location: ' . ADMIN_URL . '/portfolio.php');
            exit;
        }
    } catch (PDOException $e) {
        header('Location: ' . ADMIN_URL . '/portfolio.php');
        exit;
    }
}

// Load categories
$categories = [];
try {
    $stmt = $pdo->query("SELECT id, name FROM portfolio_categories ORDER BY name ASC");
    $categories = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Categories load error: ' . $e->getMessage());
}

// Load gallery images (if editing)
$gallery = [];
if ($is_edit) {
    try {
        $stmt = $pdo->prepare("SELECT id, image_path, caption FROM portfolio_images WHERE project_id = ? ORDER BY display_order ASC, id ASC");
        $stmt->execute([$project_id]);
        $gallery = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log('Gallery load error: ' . $e->getMessage());
    }
}

// ============================================
// UPLOAD HANDLER
// ============================================
function handle_image_upload(array $file, string $prefix = 'project'): array
{
    $result = ['success' => false, 'path' => '', 'error' => ''];

    if (empty($file['tmp_name']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        $result['error'] = 'No file uploaded.';
        return $result;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $result['error'] = 'Upload error code: ' . $file['error'];
        return $result;
    }

    if ($file['size'] > MAX_UPLOAD_SIZE) {
        $result['error'] = 'File too large. Max ' . (MAX_UPLOAD_SIZE / 1024 / 1024) . ' MB.';
        return $result;
    }

    // Verify MIME
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    if (!in_array($mime, ALLOWED_IMAGE_TYPES, true)) {
        $result['error'] = 'Invalid image type. Allowed: JPG, PNG, WebP, GIF.';
        return $result;
    }

    // Extension from MIME
    $extMap = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];
    $ext = $extMap[$mime] ?? 'jpg';

    // Ensure upload dir exists
    if (!is_dir(UPLOAD_DIR)) {
        @mkdir(UPLOAD_DIR, 0755, true);
    }

    // Generate unique filename
    $filename = $prefix . '-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
    $target = UPLOAD_DIR . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        $result['error'] = 'Failed to save uploaded file.';
        return $result;
    }

    $result['success'] = true;
    $result['path'] = UPLOAD_URL . '/' . $filename;
    return $result;
}

// ============================================
// HANDLE POST
// ============================================
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['form_action'] ?? 'save_project';

    // ---------------------------------------------
    // Form 1: Save project
    // ---------------------------------------------
    if ($action === 'save_project') {
        if (!csrf_verify($_POST['csrf_token'] ?? null)) {
            $errors[] = 'Session expired. Refresh and try again.';
        } else {
            $title          = trim($_POST['title'] ?? '');
            $slug           = trim($_POST['slug'] ?? '');
            $category_id    = $_POST['category_id'] !== '' ? (int)$_POST['category_id'] : null;
            $client_name    = trim($_POST['client_name'] ?? '');
            $short_desc     = trim($_POST['short_description'] ?? '');
            $full_desc      = trim($_POST['full_description'] ?? '');
            $project_url    = trim($_POST['project_url'] ?? '');
            $project_date   = trim($_POST['project_date'] ?? '');
            $services_used  = trim($_POST['services_used'] ?? '');
            $meta_title     = trim($_POST['meta_title'] ?? '');
            $meta_desc      = trim($_POST['meta_description'] ?? '');
            $order          = (int)($_POST['display_order'] ?? 0);
            $published      = isset($_POST['is_published']) ? 1 : 0;

            if ($slug === '' && $title !== '') {
                $slug = make_slug($title);
            }

            // Validate
            if ($title === '')        $errors[] = 'Title is required.';
            if (strlen($title) > 200) $errors[] = 'Title too long.';
            if ($slug === '')         $errors[] = 'Slug is required.';
            if (!preg_match('/^[a-z0-9-]+$/', $slug)) $errors[] = 'Slug must be lowercase letters, numbers, dashes.';
            if (strlen($short_desc) > 500) $errors[] = 'Short description too long.';
            if ($project_url !== '' && !filter_var($project_url, FILTER_VALIDATE_URL)) $errors[] = 'Invalid project URL.';

            // Validate date
            if ($project_date !== '') {
                $d = DateTime::createFromFormat('Y-m-d', $project_date);
                if (!$d || $d->format('Y-m-d') !== $project_date) {
                    $errors[] = 'Invalid project date.';
                }
            }

            // Check slug uniqueness
            if (empty($errors)) {
                try {
                    $stmt = $pdo->prepare("SELECT id FROM portfolio_projects WHERE slug = ? AND id != ? LIMIT 1");
                    $stmt->execute([$slug, $project_id]);
                    if ($stmt->fetch()) {
                        $errors[] = 'Slug already used by another project.';
                    }
                } catch (PDOException $e) {
                    error_log('Slug check error: ' . $e->getMessage());
                }
            }

            // Handle featured image upload
            $featured_image = $proj['featured_image'];
            if (!empty($_FILES['featured_image']['tmp_name'])) {
                $up = handle_image_upload($_FILES['featured_image'], 'featured');
                if ($up['success']) {
                    // Delete old featured image if replacing
                    if ($featured_image !== '' && strpos($featured_image, UPLOAD_URL) === 0) {
                        $oldFile = UPLOAD_DIR . '/' . basename($featured_image);
                        if (file_exists($oldFile)) @unlink($oldFile);
                    }
                    $featured_image = $up['path'];
                } else {
                    $errors[] = 'Featured image: ' . $up['error'];
                }
            }

            // Allow removal of featured image
            if (isset($_POST['remove_featured_image']) && $_POST['remove_featured_image'] === '1') {
                if ($featured_image !== '' && strpos($featured_image, UPLOAD_URL) === 0) {
                    $oldFile = UPLOAD_DIR . '/' . basename($featured_image);
                    if (file_exists($oldFile)) @unlink($oldFile);
                }
                $featured_image = '';
            }

            if (empty($errors)) {
                try {
                    if ($is_edit) {
                        $stmt = $pdo->prepare("
                            UPDATE portfolio_projects SET
                                category_id = ?, slug = ?, title = ?, client_name = ?,
                                short_description = ?, full_description = ?, featured_image = ?,
                                project_url = ?, project_date = ?, services_used = ?,
                                meta_title = ?, meta_description = ?,
                                is_published = ?, display_order = ?
                            WHERE id = ?
                        ");
                        $stmt->execute([
                            $category_id, $slug, $title, $client_name ?: null,
                            $short_desc ?: null, $full_desc ?: null, $featured_image ?: null,
                            $project_url ?: null, $project_date ?: null, $services_used ?: null,
                            $meta_title ?: null, $meta_desc ?: null,
                            $published, $order, $project_id
                        ]);
                    } else {
                        $stmt = $pdo->prepare("
                            INSERT INTO portfolio_projects
                                (category_id, slug, title, client_name, short_description, full_description,
                                 featured_image, project_url, project_date, services_used,
                                 meta_title, meta_description, is_published, display_order)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                        ");
                        $stmt->execute([
                            $category_id, $slug, $title, $client_name ?: null,
                            $short_desc ?: null, $full_desc ?: null, $featured_image ?: null,
                            $project_url ?: null, $project_date ?: null, $services_used ?: null,
                            $meta_title ?: null, $meta_desc ?: null,
                            $published, $order
                        ]);
                        $project_id = (int)$pdo->lastInsertId();
                        $is_edit = true;
                    }

                    header('Location: ' . ADMIN_URL . '/portfolio-edit.php?id=' . $project_id . '&saved=1');
                    exit;
                } catch (PDOException $e) {
                    error_log('Portfolio save error: ' . $e->getMessage());
                    $errors[] = 'Database error while saving.';
                }
            }

            // Refill on error
            $proj = array_merge($proj, [
                'title' => $title, 'slug' => $slug, 'category_id' => $category_id,
                'client_name' => $client_name, 'short_description' => $short_desc,
                'full_description' => $full_desc, 'project_url' => $project_url,
                'project_date' => $project_date, 'services_used' => $services_used,
                'meta_title' => $meta_title, 'meta_description' => $meta_desc,
                'is_published' => $published, 'display_order' => $order,
            ]);
        }
    }

    // ---------------------------------------------
    // Form 2: Upload gallery images (only if editing)
    // ---------------------------------------------
    if ($action === 'upload_gallery' && $is_edit) {
        if (csrf_verify($_POST['csrf_token'] ?? null)) {
            if (!empty($_FILES['gallery_images']['name'][0])) {
                $count = count($_FILES['gallery_images']['name']);
                $added = 0;

                for ($i = 0; $i < $count; $i++) {
                    $file = [
                        'name'     => $_FILES['gallery_images']['name'][$i],
                        'type'     => $_FILES['gallery_images']['type'][$i],
                        'tmp_name' => $_FILES['gallery_images']['tmp_name'][$i],
                        'error'    => $_FILES['gallery_images']['error'][$i],
                        'size'     => $_FILES['gallery_images']['size'][$i],
                    ];

                    $up = handle_image_upload($file, 'gallery');
                    if ($up['success']) {
                        try {
                            $stmt = $pdo->prepare("INSERT INTO portfolio_images (project_id, image_path, display_order) VALUES (?, ?, ?)");
                            $stmt->execute([$project_id, $up['path'], 0]);
                            $added++;
                        } catch (PDOException $e) {
                            error_log('Gallery insert error: ' . $e->getMessage());
                        }
                    }
                }

                header('Location: ' . ADMIN_URL . '/portfolio-edit.php?id=' . $project_id . '&saved=1');
                exit;
            }
        }
    }

    // ---------------------------------------------
    // Form 3: Delete gallery image
    // ---------------------------------------------
    if ($action === 'delete_gallery' && $is_edit) {
        if (csrf_verify($_POST['csrf_token'] ?? null)) {
            $img_id = (int)($_POST['image_id'] ?? 0);
            if ($img_id > 0) {
                try {
                    $stmt = $pdo->prepare("SELECT image_path FROM portfolio_images WHERE id = ? AND project_id = ? LIMIT 1");
                    $stmt->execute([$img_id, $project_id]);
                    $img = $stmt->fetch();
                    if ($img) {
                        $file = UPLOAD_DIR . '/' . basename($img['image_path']);
                        if (file_exists($file)) @unlink($file);

                        $stmt = $pdo->prepare("DELETE FROM portfolio_images WHERE id = ?");
                        $stmt->execute([$img_id]);
                    }
                } catch (PDOException $e) {
                    error_log('Gallery delete error: ' . $e->getMessage());
                }
            }
            header('Location: ' . ADMIN_URL . '/portfolio-edit.php?id=' . $project_id . '&saved=1');
            exit;
        }
    }
}

$flash = isset($_GET['saved']) ? 'Changes saved.' : '';

require_once __DIR__ . '/includes/admin-header.php';
?>

<div class="admin-page-header" style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap;">
    <div>
        <h1><?= e($admin_page_title) ?></h1>
        <p><?= $is_edit ? 'Update this project.' : 'Add a new portfolio project.' ?></p>
    </div>
    <a href="<?= ADMIN_URL ?>/portfolio.php" class="admin-btn admin-btn-outline">
        <i class="bi bi-arrow-left"></i> Back to Portfolio
    </a>
</div>

<?php if ($flash): ?>
    <div class="admin-alert success">
        <i class="bi bi-check-circle-fill"></i>
        <div><?= e($flash) ?></div>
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

<!-- ============================================== -->
<!-- FORM 1: PROJECT DETAILS -->
<!-- ============================================== -->
<form method="post" action="<?= ADMIN_URL ?>/portfolio-edit.php<?= $is_edit ? '?id=' . (int)$project_id : '' ?>" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="form_action" value="save_project">

    <!-- BASIC -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="bi bi-info-circle"></i> Basic Information</h3>
        </div>
        <div class="admin-card-body">

            <div class="admin-form-row">
                <div class="admin-form-group">
                    <label for="title">Project Title <span class="req">*</span></label>
                    <input type="text" id="title" name="title" required maxlength="200"
                           placeholder="e.g., SEO Growth for Khan Store"
                           value="<?= e($proj['title']) ?>">
                </div>

                <div class="admin-form-group">
                    <label for="slug">URL Slug</label>
                    <input type="text" id="slug" name="slug" maxlength="150"
                           pattern="[a-z0-9-]+"
                           placeholder="auto-generated if blank"
                           value="<?= e($proj['slug']) ?>">
                </div>
            </div>

            <div class="admin-form-row">
                <div class="admin-form-group">
                    <label for="category_id">Category</label>
                    <select id="category_id" name="category_id">
                        <option value="">— Select category —</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= (int)$cat['id'] ?>" <?= (int)$proj['category_id'] === (int)$cat['id'] ? 'selected' : '' ?>>
                                <?= e($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="admin-form-group">
                    <label for="client_name">Client Name</label>
                    <input type="text" id="client_name" name="client_name" maxlength="150"
                           placeholder="e.g., Khan Enterprises"
                           value="<?= e($proj['client_name']) ?>">
                </div>
            </div>

            <div class="admin-form-row single">
                <div class="admin-form-group">
                    <label for="short_description">Short Description</label>
                    <textarea id="short_description" name="short_description" maxlength="500" rows="2"
                              placeholder="Brief summary (shown on cards)."><?= e($proj['short_description']) ?></textarea>
                </div>
            </div>

            <div class="admin-form-row">
                <div class="admin-form-group">
                    <label for="project_date">Project Date</label>
                    <input type="date" id="project_date" name="project_date"
                           value="<?= e($proj['project_date']) ?>">
                </div>

                <div class="admin-form-group">
                    <label for="project_url">Live Project URL</label>
                    <input type="url" id="project_url" name="project_url" maxlength="255"
                           placeholder="https://example.com"
                           value="<?= e($proj['project_url']) ?>">
                </div>
            </div>

            <div class="admin-form-row single">
                <div class="admin-form-group">
                    <label for="services_used">Services Used</label>
                    <input type="text" id="services_used" name="services_used" maxlength="255"
                           placeholder="e.g., SEO, Content Marketing, Web Development"
                           value="<?= e($proj['services_used']) ?>">
                </div>
            </div>

        </div>
    </div>

    <!-- FEATURED IMAGE -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="bi bi-image"></i> Featured Image</h3>
        </div>
        <div class="admin-card-body">

            <?php if (!empty($proj['featured_image'])): ?>
                <div style="margin-bottom: 20px;">
                    <div style="margin-bottom: 10px; color: #B4B4C4; font-size: 13.5px;">Current image:</div>
                    <img src="<?= e($proj['featured_image']) ?>" alt=""
                         style="max-width: 320px; width: 100%; border-radius: 10px; border: 1px solid rgba(139,92,246,0.25);">
                    <div style="margin-top: 12px;">
                        <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 14px; color: #FCA5A5; cursor: pointer;">
                            <input type="checkbox" name="remove_featured_image" value="1" style="accent-color: #EF4444;">
                            Remove this image
                        </label>
                    </div>
                </div>
            <?php endif; ?>

            <div class="admin-form-group">
                <label for="featured_image"><?= !empty($proj['featured_image']) ? 'Replace image' : 'Upload image' ?></label>
                <input type="file" id="featured_image" name="featured_image"
                       accept="image/jpeg,image/png,image/webp,image/gif">
                <div class="admin-form-help">
                    Allowed: JPG, PNG, WebP, GIF. Max <?= (int)(MAX_UPLOAD_SIZE / 1024 / 1024) ?> MB.
                    Recommended: 1200×750 px.
                </div>
            </div>

        </div>
    </div>

    <!-- FULL DESCRIPTION -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="bi bi-file-text"></i> Full Description</h3>
        </div>
        <div class="admin-card-body">
            <div class="admin-form-group">
                <label for="full_description">Detailed case study</label>
                <textarea id="full_description" name="full_description" rows="10"
                          placeholder="Detailed description. HTML allowed."><?= e($proj['full_description']) ?></textarea>
                <div class="admin-form-help">Shown on the individual project page. Can include HTML.</div>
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
                           value="<?= e($proj['meta_title']) ?>">
                </div>
            </div>
            <div class="admin-form-row single">
                <div class="admin-form-group">
                    <label for="meta_description">Meta Description</label>
                    <textarea id="meta_description" name="meta_description" maxlength="300" rows="2"><?= e($proj['meta_description']) ?></textarea>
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
                    <input type="number" id="display_order" name="display_order" min="0" max="999"
                           value="<?= (int)$proj['display_order'] ?>">
                    <div class="admin-form-help">Lower numbers appear first.</div>
                </div>

                <div class="admin-form-group">
                    <label>Visibility</label>
                    <label style="display: flex; align-items: center; gap: 10px; padding: 12px 14px; background: #0A0A0A; border: 1px solid rgba(139, 92, 246, 0.2); border-radius: 10px; cursor: pointer;">
                        <input type="checkbox" name="is_published" value="1" <?= $proj['is_published'] ? 'checked' : '' ?> style="width: auto; accent-color: #8B5CF6;">
                        <span style="color: #F5F3FF; font-size: 14.5px;">Published (visible on website)</span>
                    </label>
                </div>
            </div>
        </div>
    </div>

    <div class="admin-form-actions">
        <button type="submit" class="admin-btn admin-btn-primary">
            <i class="bi bi-check-lg"></i> <?= $is_edit ? 'Save Changes' : 'Create Project' ?>
        </button>
        <a href="<?= ADMIN_URL ?>/portfolio.php" class="admin-btn admin-btn-outline">
            <i class="bi bi-x-lg"></i> Cancel
        </a>
        <?php if ($is_edit): ?>
            <a href="<?= ADMIN_URL ?>/portfolio-action.php?action=delete&id=<?= (int)$project_id ?>"
               class="admin-btn admin-btn-danger"
               onclick="return confirm('Delete this project? All gallery images will be deleted too.');"
               style="margin-left: auto;">
                <i class="bi bi-trash"></i> Delete Project
            </a>
        <?php endif; ?>
    </div>

</form>

<!-- ============================================== -->
<!-- FORM 2: GALLERY (only after saving at least once) -->
<!-- ============================================== -->
<?php if ($is_edit): ?>
<div class="admin-card">
    <div class="admin-card-header">
        <h3><i class="bi bi-images"></i> Gallery Images (<?= count($gallery) ?>)</h3>
    </div>
    <div class="admin-card-body">

        <?php if (!empty($gallery)): ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 16px; margin-bottom: 24px;">
                <?php foreach ($gallery as $img): ?>
                    <div style="position: relative; border-radius: 10px; overflow: hidden; border: 1px solid rgba(139,92,246,0.2);">
                        <img src="<?= e($img['image_path']) ?>" alt=""
                             style="width: 100%; aspect-ratio: 4/3; object-fit: cover; display: block;">
                        <form method="post" action="<?= ADMIN_URL ?>/portfolio-edit.php?id=<?= (int)$project_id ?>" style="position: absolute; top: 6px; right: 6px;">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="form_action" value="delete_gallery">
                            <input type="hidden" name="image_id" value="<?= (int)$img['id'] ?>">
                            <button type="submit"
                                    onclick="return confirm('Delete this image?');"
                                    style="width: 30px; height: 30px; border-radius: 50%; background: rgba(239, 68, 68, 0.9); border: none; color: white; cursor: pointer; font-size: 14px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="padding: 30px; background: #0A0A0A; border: 1px dashed rgba(139,92,246,0.3); border-radius: 10px; text-align: center; color: #B4B4C4; margin-bottom: 24px;">
                <i class="bi bi-images" style="font-size: 32px; color: #8B5CF6; opacity: 0.5; display: block; margin-bottom: 12px;"></i>
                No gallery images yet. Upload some below.
            </div>
        <?php endif; ?>

        <form method="post" action="<?= ADMIN_URL ?>/portfolio-edit.php?id=<?= (int)$project_id ?>" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="form_action" value="upload_gallery">

            <div class="admin-form-group">
                <label for="gallery_images">Upload Gallery Images</label>
                <input type="file" id="gallery_images" name="gallery_images[]"
                       accept="image/jpeg,image/png,image/webp,image/gif" multiple>
                <div class="admin-form-help">You can select multiple files at once.</div>
            </div>

            <button type="submit" class="admin-btn admin-btn-primary" style="margin-top: 12px;">
                <i class="bi bi-upload"></i> Upload Images
            </button>
        </form>

    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>