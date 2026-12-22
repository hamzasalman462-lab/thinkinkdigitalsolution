<?php
/**
 * Admin — Blog Posts List
 * Location: admin/blog.php
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

require_admin_login();

$admin_page_title = 'Blog Posts';
$admin_active     = 'blog';

$flash = isset($_GET['saved']) ? 'Changes saved.' : (isset($_GET['deleted']) ? 'Post deleted.' : '');

$posts = [];
try {
    $stmt = $pdo->query("
        SELECT p.id, p.slug, p.title, p.featured_image, p.status, p.published_at, p.views,
               c.name AS category_name
        FROM blog_posts p
        LEFT JOIN blog_categories c ON c.id = p.category_id
        ORDER BY p.created_at DESC
    ");
    $posts = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Blog posts load error: ' . $e->getMessage());
}

require_once __DIR__ . '/includes/admin-header.php';
?>

<div class="admin-page-header" style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap;">
    <div>
        <h1>Blog Posts</h1>
        <p>Write and manage articles for your website's blog.</p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="<?= ADMIN_URL ?>/blog-categories.php" class="admin-btn admin-btn-outline">
            <i class="bi bi-tags"></i> Categories
        </a>
        <a href="<?= ADMIN_URL ?>/blog-edit.php" class="admin-btn admin-btn-primary">
            <i class="bi bi-plus-lg"></i> New Post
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
        <h3><i class="bi bi-journal-text"></i> <?= count($posts) ?> Post<?= count($posts) !== 1 ? 's' : '' ?></h3>
    </div>

    <?php if (empty($posts)): ?>
        <div class="admin-card-body">
            <div class="admin-empty">
                <i class="bi bi-journal-text"></i>
                <h4>No posts yet</h4>
                <p>Write your first article to get started.</p>
                <a href="<?= ADMIN_URL ?>/blog-edit.php" class="admin-btn admin-btn-primary" style="margin-top: 20px;">
                    <i class="bi bi-plus-lg"></i> Write Post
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
                        <th>Category</th>
                        <th>Status</th>
                        <th>Views</th>
                        <th>Date</th>
                        <th style="width: 180px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($posts as $p): ?>
                        <tr>
                            <td>
                                <?php if (!empty($p['featured_image'])): ?>
                                    <img src="<?= e($p['featured_image']) ?>" alt=""
                                         style="width: 60px; height: 40px; object-fit: cover; border-radius: 6px; border: 1px solid rgba(139,92,246,0.2);">
                                <?php else: ?>
                                    <div style="width: 60px; height: 40px; border-radius: 6px; background: linear-gradient(135deg, #4C1D95, #8B5CF6); display: flex; align-items: center; justify-content: center; color: white; font-size: 16px;">
                                        <i class="bi bi-journal-text"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="cell-strong">
                                <?= e($p['title']) ?>
                                <div style="font-size: 11.5px; color: #6B6B7B; font-weight: 400; margin-top: 2px;">
                                    <code style="color: #8B5CF6;"><?= e($p['slug']) ?></code>
                                </div>
                            </td>
                            <td><?= e($p['category_name'] ?: '—') ?></td>
                            <td>
                                <?php if ($p['status'] === 'published'): ?>
                                    <span class="admin-badge published">Published</span>
                                <?php else: ?>
                                    <span class="admin-badge draft">Draft</span>
                                <?php endif; ?>
                            </td>
                            <td><i class="bi bi-eye" style="color: #6B6B7B;"></i> <?= (int)$p['views'] ?></td>
                            <td><span style="font-size: 12.5px; color: #6B6B7B;">
                                <?= $p['published_at'] ? date('M d, Y', strtotime($p['published_at'])) : '—' ?>
                            </span></td>
                            <td>
                                <div style="display: flex; gap: 6px;">
                                    <a href="<?= ADMIN_URL ?>/blog-edit.php?id=<?= (int)$p['id'] ?>" class="admin-btn admin-btn-primary admin-btn-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <?php if ($p['status'] === 'published'): ?>
                                        <a href="<?= SITE_URL ?>/blog-post.php?slug=<?= urlencode($p['slug']) ?>" target="_blank" rel="noopener" class="admin-btn admin-btn-outline admin-btn-sm" title="View on site">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    <?php endif; ?>
                                    <a href="<?= ADMIN_URL ?>/blog-action.php?action=delete&id=<?= (int)$p['id'] ?>"
                                       class="admin-btn admin-btn-danger admin-btn-sm"
                                       onclick="return confirm('Delete this post? This cannot be undone.');">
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