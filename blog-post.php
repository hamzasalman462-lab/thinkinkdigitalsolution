<?php
/**
 * FORETHINK AGENCY — Individual Blog Post
 * Location: blog-post.php
 *
 * URL: blog-post.php?slug=post-slug-here
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';

if ($slug === '') {
    header('Location: ' . SITE_URL . '/blog.php');
    exit;
}

// Load the post
$post = null;
try {
    $stmt = $pdo->prepare("
        SELECT p.*, c.name AS category_name, c.slug AS category_slug
        FROM blog_posts p
        LEFT JOIN blog_categories c ON c.id = p.category_id
        WHERE p.slug = ? AND p.status = 'published'
        LIMIT 1
    ");
    $stmt->execute([$slug]);
    $post = $stmt->fetch();
} catch (PDOException $e) {
    error_log('Post load error: ' . $e->getMessage());
}

// 404 if not found
if (!$post) {
    http_response_code(404);
    $page_title = 'Article Not Found | ' . get_setting($pdo, 'site_name', 'FORETHINK AGENCY');
    $current_page = 'blog';

    require_once __DIR__ . '/includes/header.php';
    ?>
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/blog.css">
    <section class="section" style="padding: 120px 0;">
        <div class="container-ft text-center">
            <i class="bi bi-exclamation-circle" style="font-size: 64px; color: var(--electric-purple); opacity: 0.5;"></i>
            <h1 style="margin-top: 24px;">Article Not Found</h1>
            <p style="color: var(--text-secondary); max-width: 500px; margin: 16px auto 32px;">
                The article you're looking for doesn't exist or has been removed.
            </p>
            <a href="<?= SITE_URL ?>/blog.php" class="btn-ft btn-primary-ft">
                <i class="bi bi-arrow-left"></i> Back to Blog
            </a>
        </div>
    </section>
    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

// Increment view counter (only once per session per post)
if (!isset($_SESSION['viewed_posts'])) {
    $_SESSION['viewed_posts'] = [];
}
if (!in_array($post['id'], $_SESSION['viewed_posts'])) {
    try {
        $stmt = $pdo->prepare("UPDATE blog_posts SET views = views + 1 WHERE id = ?");
        $stmt->execute([$post['id']]);
        $_SESSION['viewed_posts'][] = $post['id'];
        $post['views'] += 1;
    } catch (PDOException $e) {
        error_log('View counter error: ' . $e->getMessage());
    }
}

// Load related posts (same category, excluding current)
$related = [];
try {
    if (!empty($post['category_id'])) {
        $stmt = $pdo->prepare("
            SELECT p.id, p.slug, p.title, p.excerpt, p.featured_image, p.published_at, p.created_at, p.views,
                   c.name AS category_name
            FROM blog_posts p
            LEFT JOIN blog_categories c ON c.id = p.category_id
            WHERE p.status = 'published' AND p.category_id = ? AND p.id != ?
            ORDER BY p.published_at DESC
            LIMIT 3
        ");
        $stmt->execute([$post['category_id'], $post['id']]);
        $related = $stmt->fetchAll();
    }

    // Fallback: if less than 3, get latest from any category
    if (count($related) < 3) {
        $excludeIds = array_merge([$post['id']], array_column($related, 'id'));
        $placeholders = implode(',', array_fill(0, count($excludeIds), '?'));
        $stmt = $pdo->prepare("
            SELECT p.id, p.slug, p.title, p.excerpt, p.featured_image, p.published_at, p.created_at, p.views,
                   c.name AS category_name
            FROM blog_posts p
            LEFT JOIN blog_categories c ON c.id = p.category_id
            WHERE p.status = 'published' AND p.id NOT IN ($placeholders)
            ORDER BY p.published_at DESC
            LIMIT " . (3 - count($related))
        );
        $stmt->execute($excludeIds);
        $related = array_merge($related, $stmt->fetchAll());
    }
} catch (PDOException $e) {
    error_log('Related posts load error: ' . $e->getMessage());
}

// SEO
$page_title       = ($post['meta_title'] ?: $post['title']) . ' | ' . get_setting($pdo, 'site_name', 'FORETHINK AGENCY');
$page_description = $post['meta_description'] ?: $post['excerpt'];
$current_page     = 'blog';

require_once __DIR__ . '/includes/header.php';
?>

<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/blog.css">

<style>
    /* Large Centered Post Hero with Spacing */
    .post-hero {
        min-height: 60vh;
        display: flex;
        align-items: center;
        padding-top: 140px;
        padding-bottom: 60px;
        position: relative;
        text-align: center;
        background: transparent;
    }
    .post-hero-inner {
        max-width: 900px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-bottom: 40px; /* Added margin to push image down */
    }
    .post-hero .breadcrumb {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-bottom: 30px;
        color: #fff;
    }
    .post-hero .breadcrumb a, 
    .post-hero .breadcrumb span {
        color: #fff;
        opacity: 0.8;
    }
    .post-hero h1 {
        font-size: clamp(2.5rem, 5vw, 4rem);
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 24px;
        letter-spacing: -0.02em;
        color: #fff;
        text-shadow: 0 4px 20px rgba(0,0,0,0.5);
    }
    .post-hero p.lead {
        font-size: 1.25rem;
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.85);
        max-width: 700px;
        margin: 0 auto;
        text-shadow: 0 2px 10px rgba(0,0,0,0.5);
    }
    
    /* Ensure proper spacing around featured image */
    .post-featured-image {
        margin-top: 20px;
        margin-bottom: 50px;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(0,0,0,0.3);
    }
    .post-featured-image img {
        width: 100%;
        height: auto;
        display: block;
    }
</style>

<!-- ============ POST HERO ============ -->
<section class="post-hero">
    <div class="container-ft">
        <div class="post-hero-inner">

            <div class="breadcrumb">
                <a href="<?= SITE_URL ?>/index.php">Home</a>
                <span class="sep">/</span>
                <a href="<?= SITE_URL ?>/blog.php">Blog</a>
                <span class="sep">/</span>
                <span><?= e($post['title']) ?></span>
            </div>

            <div class="blog-meta" style="justify-content: center; margin-bottom: 20px;">
                <?php if (!empty($post['category_name'])): ?>
                    <a href="<?= SITE_URL ?>/blog.php?category=<?= urlencode($post['category_slug']) ?>" class="blog-meta-cat">
                        <?= e($post['category_name']) ?>
                    </a>
                <?php endif; ?>
                <span class="blog-meta-item">
                    <i class="bi bi-calendar3"></i>
                    <?= date('F d, Y', strtotime($post['published_at'] ?? $post['created_at'])) ?>
                </span>
                <span class="blog-meta-item">
                    <i class="bi bi-eye"></i>
                    <?= (int)$post['views'] ?> views
                </span>
            </div>

            <h1><?= e($post['title']) ?></h1>
            <p class="lead"><?= e($post['excerpt']) ?></p>

        </div>
    </div>
</section>

<!-- ============ FEATURED IMAGE ============ -->
<div class="container-ft">
    <div class="post-featured-image">
        <?php if (!empty($post['featured_image'])): ?>
            <img src="<?= e($post['featured_image']) ?>" alt="<?= e($post['title']) ?>">
        <?php else: ?>
            <div style="background: rgba(30, 41, 59, 0.4); padding: 60px; display: flex; justify-content: center; align-items: center; border-radius: 24px;">
                <i class="bi bi-journal-richtext" style="font-size: 64px; color: rgba(255,255,255,0.2);"></i>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- ============ POST CONTENT ============ -->
<section class="post-content">
    <div class="container-ft">
        <div class="post-body">
            <?= $post['content'] ?>
        </div>
    </div>
</section>

<!-- ============ RELATED POSTS ============ -->
<?php if (!empty($related)): ?>
<section class="related-posts">
    <div class="container-ft">

        <div class="section-header">
            <span class="section-eyebrow">Keep Reading</span>
            <h2 class="section-title">Related Articles</h2>
        </div>

        <div class="related-grid">
            <?php foreach ($related as $rel): ?>
                <a href="<?= SITE_URL ?>/blog-post.php?slug=<?= urlencode($rel['slug']) ?>" class="blog-card">
                    <div class="blog-card-thumb">
                        <?php if (!empty($rel['featured_image'])): ?>
                            <img src="<?= e($rel['featured_image']) ?>" alt="<?= e($rel['title']) ?>">
                        <?php else: ?>
                            <i class="bi bi-journal-text"></i>
                        <?php endif; ?>
                    </div>
                    <div class="blog-card-body">
                        <div class="blog-meta">
                            <?php if (!empty($rel['category_name'])): ?>
                                <span class="blog-meta-cat"><?= e($rel['category_name']) ?></span>
                            <?php endif; ?>
                            <span class="blog-meta-item">
                                <i class="bi bi-calendar3"></i>
                                <?= date('M d, Y', strtotime($rel['published_at'] ?? $rel['created_at'])) ?>
                            </span>
                        </div>
                        <h3><?= e($rel['title']) ?></h3>
                        <p><?= e($rel['excerpt']) ?></p>
                        <span class="blog-card-link">Read more <i class="bi bi-arrow-right"></i></span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

    </div>
</section>
<?php endif; ?>

<!-- ============ CTA ============ -->
<section class="section-sm">
    <div class="container-ft">
        <div class="cta-banner">
            <h2>Let's Turn These Ideas Into Results</h2>
            <p>
                If this article sparked an idea for your business, let's talk about how
                to put it into action. Free consultation, no obligation.
            </p>
            <div class="cta-actions">
                <a href="<?= SITE_URL ?>/book-a-call.php" class="btn-ft btn-primary-ft">
                    <i class="bi bi-calendar-check"></i> Book a Free Call
                </a>
                <a href="<?= SITE_URL ?>/blog.php" class="btn-ft btn-outline-ft">
                    <i class="bi bi-journal-text"></i> More Articles
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>