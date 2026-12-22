<?php
/**
 * Admin — Add / Edit Blog Post
 * Location: admin/blog-edit.php
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

require_admin_login();

$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$is_edit = $post_id > 0;

$admin_page_title = $is_edit ? 'Edit Post' : 'Write New Post';
$admin_active     = 'blog';

$post = [
    'id'                => 0,
    'category_id'       => '',
    'slug'              => '',
    'title'             => '',
    'excerpt'           => '',
    'content'           => '',
    'featured_image'    => '',
    'meta_title'        => '',
    'meta_description'  => '',
    'status'            => 'draft',
    'published_at'      => '',
];

if ($is_edit) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE id = ? LIMIT 1");
        $stmt->execute([$post_id]);
        $row = $stmt->fetch();
        if ($row) {
            $post = array_merge($post, $row);
        } else {
            header('Location: ' . ADMIN_URL . '/blog.php');
            exit;
        }
    } catch (PDOException $e) {
        header('Location: ' . ADMIN_URL . '/blog.php');
        exit;
    }
}

// Load categories
$categories = [];
try {
    $stmt = $pdo->query("SELECT id, name FROM blog_categories ORDER BY name ASC");
    $categories = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Categories load error: ' . $e->getMessage());
}

// Reuse the upload handler from portfolio
function handle_blog_image_upload(array $file): array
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

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    if (!in_array($mime, ALLOWED_IMAGE_TYPES, true)) {
        $result['error'] = 'Invalid image type. Allowed: JPG, PNG, WebP, GIF.';
        return $result;
    }

    $extMap = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
    $ext = $extMap[$mime] ?? 'jpg';

    if (!is_dir(UPLOAD_DIR)) @mkdir(UPLOAD_DIR, 0755, true);

    $filename = 'blog-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
    $target = UPLOAD_DIR . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        $result['error'] = 'Failed to save uploaded file.';
        return $result;
    }

    $result['success'] = true;
    $result['path'] = UPLOAD_URL . '/' . $filename;
    return $result;
}

// Handle POST
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Session expired. Refresh and try again.';
    } else {
        $title       = trim($_POST['title'] ?? '');
        $slug        = trim($_POST['slug'] ?? '');
        $category_id = $_POST['category_id'] !== '' ? (int)$_POST['category_id'] : null;
        $excerpt     = trim($_POST['excerpt'] ?? '');
        $content     = trim($_POST['content'] ?? '');
        $meta_title  = trim($_POST['meta_title'] ?? '');
        $meta_desc   = trim($_POST['meta_description'] ?? '');
        $status      = trim($_POST['status'] ?? 'draft');
        $publish_now = isset($_POST['publish_now']) && $_POST['publish_now'] === '1';

        if ($slug === '' && $title !== '') {
            $slug = make_slug($title);
        }

        // Validate
        if ($title === '')         $errors[] = 'Title is required.';
        if (strlen($title) > 250)  $errors[] = 'Title too long.';
        if ($slug === '')          $errors[] = 'Slug is required.';
        if (!preg_match('/^[a-z0-9-]+$/', $slug)) $errors[] = 'Slug must be lowercase letters, numbers, dashes.';
        if ($excerpt !== '' && strlen($excerpt) > 500) $errors[] = 'Excerpt too long (max 500).';
        if ($content === '')       $errors[] = 'Content is required.';
        if (!in_array($status, ['draft', 'published'], true)) $status = 'draft';

        // Slug uniqueness
        if (empty($errors)) {
            try {
                $stmt = $pdo->prepare("SELECT id FROM blog_posts WHERE slug = ? AND id != ? LIMIT 1");
                $stmt->execute([$slug, $post_id]);
                if ($stmt->fetch()) $errors[] = 'Slug already used by another post.';
            } catch (PDOException $e) {
                error_log('Slug check error: ' . $e->getMessage());
            }
        }

        // Featured image upload
        $featured_image = $post['featured_image'];
        if (!empty($_FILES['featured_image']['tmp_name'])) {
            $up = handle_blog_image_upload($_FILES['featured_image']);
            if ($up['success']) {
                if ($featured_image !== '' && strpos($featured_image, UPLOAD_URL) === 0) {
                    $oldFile = UPLOAD_DIR . '/' . basename($featured_image);
                    if (file_exists($oldFile)) @unlink($oldFile);
                }
                $featured_image = $up['path'];
            } else {
                $errors[] = 'Featured image: ' . $up['error'];
            }
        }
        if (isset($_POST['remove_featured_image']) && $_POST['remove_featured_image'] === '1') {
            if ($featured_image !== '' && strpos($featured_image, UPLOAD_URL) === 0) {
                $oldFile = UPLOAD_DIR . '/' . basename($featured_image);
                if (file_exists($oldFile)) @unlink($oldFile);
            }
            $featured_image = '';
        }

        // Determine published_at
        $published_at = $post['published_at'];
        if ($status === 'published') {
            if ($publish_now || empty($published_at)) {
                $published_at = date('Y-m-d H:i:s');
            }
        } else {
            $published_at = null;
        }

        if (empty($errors)) {
            try {
                if ($is_edit) {
                    $stmt = $pdo->prepare("
                        UPDATE blog_posts SET
                            category_id = ?, slug = ?, title = ?, excerpt = ?, content = ?,
                            featured_image = ?, meta_title = ?, meta_description = ?,
                            status = ?, published_at = ?
                        WHERE id = ?
                    ");
                    $stmt->execute([
                        $category_id, $slug, $title, $excerpt ?: null, $content,
                        $featured_image ?: null, $meta_title ?: null, $meta_desc ?: null,
                        $status, $published_at, $post_id
                    ]);
                } else {
                    $admin_id = (int)($_SESSION['admin_id'] ?? 0);
                    $stmt = $pdo->prepare("
                        INSERT INTO blog_posts
                            (category_id, admin_id, slug, title, excerpt, content,
                             featured_image, meta_title, meta_description, status, published_at)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        $category_id, $admin_id ?: null, $slug, $title, $excerpt ?: null, $content,
                        $featured_image ?: null, $meta_title ?: null, $meta_desc ?: null,
                        $status, $published_at
                    ]);
                    $post_id = (int)$pdo->lastInsertId();
                }

                header('Location: ' . ADMIN_URL . '/blog-edit.php?id=' . $post_id . '&saved=1');
                exit;
            } catch (PDOException $e) {
                error_log('Blog save error: ' . $e->getMessage());
                $errors[] = 'Database error while saving.';
            }
        }

        // Refill
        $post = array_merge($post, [
            'title' => $title, 'slug' => $slug, 'category_id' => $category_id,
            'excerpt' => $excerpt, 'content' => $content,
            'featured_image' => $featured_image,
            'meta_title' => $meta_title, 'meta_description' => $meta_desc,
            'status' => $status, 'published_at' => $published_at,
        ]);
    }
}

$flash = isset($_GET['saved']) ? 'Post saved.' : '';

require_once __DIR__ . '/includes/admin-header.php';
?>

<div class="admin-page-header" style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap;">
    <div>
        <h1><?= e($admin_page_title) ?></h1>
        <p><?= $is_edit ? 'Update this article.' : 'Write a new article for your blog.' ?></p>
    </div>
    <a href="<?= ADMIN_URL ?>/blog.php" class="admin-btn admin-btn-outline">
        <i class="bi bi-arrow-left"></i> Back to Blog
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

<form method="post" action="<?= ADMIN_URL ?>/blog-edit.php<?= $is_edit ? '?id=' . (int)$post_id : '' ?>" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

    <div class="admin-grid-2" style="grid-template-columns: 2fr 1fr; align-items: start;">

        <!-- LEFT COLUMN -->
        <div>

            <!-- Title & Content -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <h3><i class="bi bi-pencil-square"></i> Content</h3>
                </div>
                <div class="admin-card-body">

                    <div class="admin-form-group" style="margin-bottom: 16px;">
                        <label for="title">Post Title <span class="req">*</span></label>
                        <input type="text" id="title" name="title" required maxlength="250"
                               placeholder="e.g., Why Digital Marketing Matters in 2026"
                               value="<?= e($post['title']) ?>">
                    </div>

                    <div class="admin-form-group" style="margin-bottom: 16px;">
                        <label for="slug">URL Slug</label>
                        <input type="text" id="slug" name="slug" maxlength="200"
                               pattern="[a-z0-9-]+"
                               placeholder="auto-generated if blank"
                               value="<?= e($post['slug']) ?>">
                    </div>

                    <div class="admin-form-group" style="margin-bottom: 16px;">
                        <label for="excerpt">Excerpt (short summary)</label>
                        <textarea id="excerpt" name="excerpt" rows="2" maxlength="500"
                                  placeholder="Brief summary shown on blog list."><?= e($post['excerpt']) ?></textarea>
                        <div class="admin-form-help">Max 500 characters.</div>
                    </div>

                    <div class="admin-form-group">
                        <label for="content">Content <span class="req">*</span></label>
                        <textarea id="content" name="content" rows="20" required
                                  placeholder="Write your article content here. HTML allowed."><?= e($post['content']) ?></textarea>
                        <div class="admin-form-help">HTML allowed: &lt;p&gt;, &lt;h2&gt;, &lt;ul&gt;, &lt;strong&gt;, etc.</div>
                    </div>

                </div>
            </div>

        </div>

        <!-- RIGHT COLUMN -->
        <div>

            <!-- Publish Box -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <h3><i class="bi bi-toggle-on"></i> Publish</h3>
                </div>
                <div class="admin-card-body">

                    <div class="admin-form-group" style="margin-bottom: 16px;">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="draft" <?= $post['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                            <option value="published" <?= $post['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                        </select>
                    </div>

                    <?php if (!empty($post['published_at'])): ?>
                        <div class="admin-form-help" style="margin-bottom: 12px;">
                            Published: <?= date('M d, Y g:i A', strtotime($post['published_at'])) ?>
                        </div>
                    <?php endif; ?>

                    <label style="display: flex; align-items: center; gap: 8px; font-size: 13.5px; color: #B4B4C4; cursor: pointer; margin-bottom: 16px;">
                        <input type="checkbox" name="publish_now" value="1" style="accent-color: #8B5CF6;">
                        Update published date to now
                    </label>

                    <button type="submit" class="admin-btn admin-btn-primary" style="width: 100%;">
                        <i class="bi bi-check-lg"></i> <?= $is_edit ? 'Save Changes' : 'Create Post' ?>
                    </button>

                    <?php if ($is_edit && $post['status'] === 'published'): ?>
                        <a href="<?= SITE_URL ?>/blog-post.php?slug=<?= urlencode($post['slug']) ?>" target="_blank" rel="noopener" class="admin-btn admin-btn-outline" style="width: 100%; margin-top: 10px;">
                            <i class="bi bi-eye"></i> View on Site
                        </a>
                    <?php endif; ?>

                </div>
            </div>

            <!-- Category -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <h3><i class="bi bi-tag"></i> Category</h3>
                </div>
                <div class="admin-card-body">
                    <div class="admin-form-group">
                        <select name="category_id">
                            <option value="">— None —</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= (int)$cat['id'] ?>" <?= (int)$post['category_id'] === (int)$cat['id'] ? 'selected' : '' ?>>
                                    <?= e($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <a href="<?= ADMIN_URL ?>/blog-categories.php" style="font-size: 13px; color: #8B5CF6; display: block; margin-top: 10px;">
                        <i class="bi bi-plus-circle"></i> Manage categories
                    </a>
                </div>
            </div>

            <!-- Featured Image -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <h3><i class="bi bi-image"></i> Featured Image</h3>
                </div>
                <div class="admin-card-body">

                    <?php if (!empty($post['featured_image'])): ?>
                        <div style="margin-bottom: 14px;">
                            <img src="<?= e($post['featured_image']) ?>" alt=""
                                 style="width: 100%; border-radius: 8px; border: 1px solid rgba(139,92,246,0.25);">
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; color: #FCA5A5; cursor: pointer; margin-top: 10px;">
                                <input type="checkbox" name="remove_featured_image" value="1" style="accent-color: #EF4444;">
                                Remove this image
                            </label>
                        </div>
                    <?php endif; ?>

                    <div class="admin-form-group">
                        <input type="file" name="featured_image" accept="image/jpeg,image/png,image/webp,image/gif">
                        <div class="admin-form-help">Max <?= (int)(MAX_UPLOAD_SIZE / 1024 / 1024) ?> MB. Recommended 1200×630.</div>
                    </div>

                </div>
            </div>

            <!-- SEO -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <h3><i class="bi bi-search"></i> SEO</h3>
                </div>
                <div class="admin-card-body">
                    <div class="admin-form-group" style="margin-bottom: 14px;">
                        <label for="meta_title">Meta Title</label>
                        <input type="text" id="meta_title" name="meta_title" maxlength="200"
                               value="<?= e($post['meta_title']) ?>">
                    </div>
                    <div class="admin-form-group">
                        <label for="meta_description">Meta Description</label>
                        <textarea id="meta_description" name="meta_description" maxlength="300" rows="3"><?= e($post['meta_description']) ?></textarea>
                    </div>
                </div>
            </div>

            <?php if ($is_edit): ?>
                <div class="admin-card">
                    <div class="admin-card-body" style="text-align: center;">
                        <a href="<?= ADMIN_URL ?>/blog-action.php?action=delete&id=<?= (int)$post_id ?>"
                           class="admin-btn admin-btn-danger"
                           style="width: 100%;"
                           onclick="return confirm('Delete this post permanently?');">
                            <i class="bi bi-trash"></i> Delete Post
                        </a>
                    </div>
                </div>
            <?php endif; ?>

        </div>

    </div>

</form>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>