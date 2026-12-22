<?php
/**
 * THINKINK Digital Solution — Blog Listing
 * Location: blog.php
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$page_title       = 'Blog | ' . get_setting($pdo, 'site_name', 'THINKINK Digital Solution');
$page_description = 'Insights, tips, and strategies on digital marketing, SEO, social media, and web design from THINKINK Digital Solution.';
$current_page     = 'blog';

$active_category = isset($_GET['category']) ? trim($_GET['category']) : '';
$search_query    = isset($_GET['q']) ? trim($_GET['q']) : '';

$categories = [];
try {
    $stmt = $pdo->query("SELECT id, name, slug FROM blog_categories ORDER BY name ASC");
    $categories = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Blog categories load error: ' . $e->getMessage());
}

$posts = [];
$featuredPost = null;
try {
    $where = ["p.status = 'published'"];
    $params = [];

    if ($active_category !== '') {
        $where[] = "c.slug = ?";
        $params[] = $active_category;
    }
    if ($search_query !== '') {
        $where[] = "(p.title LIKE ? OR p.excerpt LIKE ? OR p.content LIKE ?)";
        $like = '%' . $search_query . '%';
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
    }

    $whereSql = implode(' AND ', $where);

    if ($active_category === '' && $search_query === '') {
        $stmt = $pdo->query("
            SELECT p.*, c.name AS category_name, c.slug AS category_slug
            FROM blog_posts p
            LEFT JOIN blog_categories c ON c.id = p.category_id
            WHERE p.status = 'published'
            ORDER BY p.published_at DESC
            LIMIT 1
        ");
        $featuredPost = $stmt->fetch();
    }

    $sql = "
        SELECT p.*, c.name AS category_name, c.slug AS category_slug
        FROM blog_posts p
        LEFT JOIN blog_categories c ON c.id = p.category_id
        WHERE $whereSql
        ORDER BY p.published_at DESC
    ";
    if ($featuredPost) {
        $sql .= " LIMIT 12 OFFSET 1";
    } else {
        $sql .= " LIMIT 12";
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $posts = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Blog posts load error: ' . $e->getMessage());
}

require_once __DIR__ . '/includes/header.php';
?>

<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/blog.css?v=<?= filemtime(__DIR__ . '/assets/css/blog.css') ?>">

<!-- ============ PAGE HERO (MATCHING ABOUT PAGE SIZE) ============ -->
<style>
    /* These styles ensure the Blog Hero matches the About Hero exactly */
    .blog-hero {
        min-height: 75vh; /* Makes it big and immersive */
        display: flex;
        align-items: center;
        padding-top: 140px; /* Prevents header overlap */
        padding-bottom: 80px;
        position: relative;
        text-align: center;
        /* Optional: Add a subtle background gradient similar to your about page */
        background: radial-gradient(circle at top right, rgba(99, 102, 241, 0.15), transparent 50%),
                    radial-gradient(circle at bottom left, rgba(168, 85, 247, 0.15), transparent 50%);
    }
    
    .blog-hero .page-hero-inner {
        max-width: 900px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .blog-hero .breadcrumb {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-bottom: 30px;
    }

    .blog-hero .about-hero-badge {
        display: inline-block;
        padding: 8px 20px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 50px;
        font-size: 0.85rem;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: #fff;
        margin-bottom: 24px;
        backdrop-filter: blur(10px);
    }

    .blog-hero .about-hero-title {
        font-size: clamp(3rem, 6vw, 5rem);
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 24px;
        letter-spacing: -0.02em;
    }

    .blog-hero .about-hero-lead {
        font-size: 1.25rem;
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.8);
        max-width: 700px;
        margin: 0 auto;
    }
</style>

<section class="page-hero blog-hero">
    <div class="container-ft">
        <div class="page-hero-inner">
            <div class="breadcrumb">
                <a href="<?= SITE_URL ?>/index.php">Home</a>
                <span class="sep">/</span>
                <span>Blog</span>
            </div>

            <div class="about-hero-badge">Insights &amp; Strategy</div>

            <h1 class="about-hero-title" data-letter-reveal>
                Insights &amp; Ideas
            </h1>

            <p class="about-hero-lead">
                Practical strategies, tips, and perspectives on digital marketing —
                written for business owners, not just marketers.
            </p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-ft">

        <div class="blog-toolbar">
            <form method="get" action="<?= SITE_URL ?>/blog.php" class="blog-search">
                <input type="text" name="q" placeholder="Search articles..."
                       value="<?= e($search_query) ?>">
                <button type="submit" aria-label="Search">
                    <i class="bi bi-search"></i>
                </button>
            </form>

            <?php if (!empty($categories)): ?>
                <div class="blog-filter">
                    <a href="<?= SITE_URL ?>/blog.php"
                       class="filter-btn <?= $active_category === '' ? 'active' : '' ?>">
                        All
                    </a>
                    <?php foreach ($categories as $cat): ?>
                        <a href="<?= SITE_URL ?>/blog.php?category=<?= urlencode($cat['slug']) ?>"
                           class="filter-btn <?= $active_category === $cat['slug'] ? 'active' : '' ?>">
                            <?= e($cat['name']) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <?php if (empty($posts) && !$featuredPost): ?>
            <div class="blog-empty">
                <i class="bi bi-journal-text"></i>
                <h3>No Articles Found</h3>
                <p>
                    <?php if ($search_query !== ''): ?>
                        No articles match your search "<strong><?= e($search_query) ?></strong>".
                        Try a different keyword or browse all posts.
                    <?php elseif ($active_category !== ''): ?>
                        No articles in this category yet. Check back soon.
                    <?php else: ?>
                        Blog posts are coming soon. Stay tuned for insights on digital
                        marketing, SEO, and business growth.
                    <?php endif; ?>
                </p>
                <a href="<?= SITE_URL ?>/blog.php" class="btn-ft btn-primary-ft">
                    <i class="bi bi-arrow-left"></i> View All Articles
                </a>
            </div>
        <?php else: ?>

            <?php if ($featuredPost): ?>
                <a href="<?= SITE_URL ?>/blog-post.php?slug=<?= urlencode($featuredPost['slug']) ?>" class="blog-featured">
                    <div class="blog-featured-thumb">
                        <?php if (!empty($featuredPost['featured_image'])): ?>
                            <img src="<?= e($featuredPost['featured_image']) ?>" alt="<?= e($featuredPost['title']) ?>">
                        <?php else: ?>
                            <i class="bi bi-journal-richtext"></i>
                        <?php endif; ?>
                    </div>
                    <div>
                        <span class="blog-featured-badge">Featured Article</span>
                        <div class="blog-meta">
                            <?php if (!empty($featuredPost['category_name'])): ?>
                                <span class="blog-meta-cat"><?= e($featuredPost['category_name']) ?></span>
                            <?php endif; ?>
                            <span class="blog-meta-item">
                                <i class="bi bi-calendar3"></i>
                                <?= date('M d, Y', strtotime($featuredPost['published_at'] ?? $featuredPost['created_at'])) ?>
                            </span>
                            <span class="blog-meta-item">
                                <i class="bi bi-eye"></i>
                                <?= (int)$featuredPost['views'] ?> views
                            </span>
                        </div>
                        <h2><?= e($featuredPost['title']) ?></h2>
                        <p><?= e($featuredPost['excerpt']) ?></p>
                        <span class="service-card-link">Read Article <i class="bi bi-arrow-right"></i></span>
                    </div>
                </a>
            <?php endif; ?>

            <?php if (!empty($posts)): ?>
                <div class="blog-list">
                    <?php foreach ($posts as $post): ?>
                        <a href="<?= SITE_URL ?>/blog-post.php?slug=<?= urlencode($post['slug']) ?>" class="blog-card">
                            <div class="blog-card-thumb">
                                <?php if (!empty($post['featured_image'])): ?>
                                    <img src="<?= e($post['featured_image']) ?>" alt="<?= e($post['title']) ?>">
                                <?php else: ?>
                                    <i class="bi bi-journal-text"></i>
                                <?php endif; ?>
                            </div>
                            <div class="blog-card-body">
                                <div class="blog-meta">
                                    <?php if (!empty($post['category_name'])): ?>
                                        <span class="blog-meta-cat"><?= e($post['category_name']) ?></span>
                                    <?php endif; ?>
                                    <span class="blog-meta-item">
                                        <i class="bi bi-calendar3"></i>
                                        <?= date('M d, Y', strtotime($post['published_at'] ?? $post['created_at'])) ?>
                                    </span>
                                </div>
                                <h3><?= e($post['title']) ?></h3>
                                <p><?= e($post['excerpt']) ?></p>
                                <span class="blog-card-link">Read more <i class="bi bi-arrow-right"></i></span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        <?php endif; ?>

    </div>
</section>

<!-- ============ FAQ ============ -->
<?php $faq_page = 'blog'; ?>
<?php require_once __DIR__ . '/includes/faq-widget.php'; ?>

<!-- ============ CTA ============ -->
<section class="section-sm">
    <div class="container-ft">
        <div class="cta-banner">
            <h2>Want These Strategies Applied to Your Business?</h2>
            <p>
                Reading is great. Doing is better. Book a free consultation and let's
                turn insights into results for your brand.
            </p>
            <div class="cta-actions">
                <a href="<?= SITE_URL ?>/book-a-call.php" class="btn-ft btn-primary-ft">
                    <i class="bi bi-calendar-check"></i> Book a Free Call
                </a>
                <a href="<?= SITE_URL ?>/services.php" class="btn-ft btn-outline-ft">
                    <i class="bi bi-grid"></i> Explore Services
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>