<?php
/**
 * THINKINK Digital Solution — Portfolio Overview
 * Location: portfolio.php
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$page_title       = 'Portfolio | ' . get_setting($pdo, 'site_name', 'THINKINK Digital Solution');
$page_description = 'Explore selected projects and case studies from THINKINK Digital Solution — digital marketing, web development, and creative work for businesses in Pakistan and worldwide.';
$current_page     = 'portfolio';

$active_category = isset($_GET['category']) ? trim($_GET['category']) : '';

$categories = [];
try {
    $stmt = $pdo->query("SELECT id, name, slug FROM portfolio_categories ORDER BY name ASC");
    $categories = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Categories load error: ' . $e->getMessage());
}

$projects = [];
try {
    if ($active_category !== '') {
        $stmt = $pdo->prepare("
            SELECT p.id, p.slug, p.title, p.short_description, p.featured_image, p.project_date,
                   c.name AS category_name, c.slug AS category_slug
            FROM portfolio_projects p
            LEFT JOIN portfolio_categories c ON c.id = p.category_id
            WHERE p.is_published = 1 AND c.slug = ?
            ORDER BY p.display_order ASC, p.created_at DESC
        ");
        $stmt->execute([$active_category]);
    } else {
        $stmt = $pdo->prepare("
            SELECT p.id, p.slug, p.title, p.short_description, p.featured_image, p.project_date,
                   c.name AS category_name, c.slug AS category_slug
            FROM portfolio_projects p
            LEFT JOIN portfolio_categories c ON c.id = p.category_id
            WHERE p.is_published = 1
            ORDER BY p.display_order ASC, p.created_at DESC
        ");
        $stmt->execute();
    }
    $projects = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Projects load error: ' . $e->getMessage());
}

require_once __DIR__ . '/includes/header.php';
?>

<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/portfolio.css?v=<?= filemtime(__DIR__ . '/assets/css/portfolio.css') ?>">

<!-- ============ PAGE HERO (LARGE & CENTERED) ============ -->
<style>
    .portfolio-hero {
        min-height: 75vh;
        display: flex;
        align-items: center;
        padding-top: 140px;
        padding-bottom: 80px;
        position: relative;
        text-align: center;
        background: transparent;
    }
    .portfolio-hero .page-hero-inner {
        max-width: 900px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .portfolio-hero .breadcrumb {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-bottom: 30px;
        color: #fff;
    }
    .portfolio-hero .breadcrumb a, 
    .portfolio-hero .breadcrumb span {
        color: #fff;
        opacity: 0.8;
    }
    .portfolio-hero .about-hero-badge {
        display: inline-block;
        padding: 8px 20px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 50px;
        font-size: 0.85rem;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: #fff;
        margin-bottom: 24px;
        backdrop-filter: blur(10px);
    }
    .portfolio-hero .about-hero-title {
        font-size: clamp(3rem, 6vw, 5rem);
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 24px;
        letter-spacing: -0.02em;
        color: #fff;
        text-shadow: 0 4px 20px rgba(0,0,0,0.5);
    }
    .portfolio-hero .about-hero-lead {
        font-size: 1.25rem;
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.85);
        max-width: 700px;
        margin: 0 auto;
        text-shadow: 0 2px 10px rgba(0,0,0,0.5);
    }
</style>

<section class="page-hero portfolio-hero">
    <div class="container-ft">
        <div class="page-hero-inner">
            <div class="breadcrumb">
                <a href="<?= SITE_URL ?>/index.php">Home</a>
                <span class="sep">/</span>
                <span>Portfolio</span>
            </div>

            <div class="about-hero-badge">Case Studies</div>

            <h1 class="about-hero-title" data-letter-reveal>
                Our Portfolio
            </h1>

            <p class="about-hero-lead">
                Selected projects and case studies. Every project below reflects our
                commitment to strategy, quality, and real business outcomes.
            </p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-ft">

        <?php if (!empty($categories) && !empty($projects)): ?>
            <div class="filter-bar" style="display: flex; justify-content: center; flex-wrap: wrap; gap: 10px; margin-bottom: 40px;">
                <a href="<?= SITE_URL ?>/portfolio.php"
                   class="filter-btn <?= $active_category === '' ? 'active' : '' ?>">
                    All Projects
                </a>
                <?php foreach ($categories as $cat): ?>
                    <a href="<?= SITE_URL ?>/portfolio.php?category=<?= urlencode($cat['slug']) ?>"
                       class="filter-btn <?= $active_category === $cat['slug'] ? 'active' : '' ?>">
                        <?= e($cat['name']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (empty($projects)): ?>
            <div class="portfolio-empty-state">
                <i class="bi bi-briefcase"></i>
                <h3>Portfolio Coming Soon</h3>
                <p>
                    We're currently preparing detailed case studies of our recent work.
                    Check back soon, or contact us directly to learn more about what we've
                    done for clients.
                </p>
                <a href="<?= SITE_URL ?>/contact.php" class="btn-ft btn-primary-ft">
                    <i class="bi bi-envelope"></i> Get in Touch
                </a>
            </div>
        <?php else: ?>
            <div class="portfolio-grid">
                <?php foreach ($projects as $proj): ?>
                    <a href="<?= SITE_URL ?>/project.php?slug=<?= urlencode($proj['slug']) ?>" class="portfolio-item">
                        <div class="portfolio-item-thumb">
                            <?php if (!empty($proj['featured_image'])): ?>
                                <img src="<?= e($proj['featured_image']) ?>" alt="<?= e($proj['title']) ?>">
                            <?php else: ?>
                                <i class="bi bi-briefcase"></i>
                            <?php endif; ?>
                        </div>
                        <div class="portfolio-item-body">
                            <?php if (!empty($proj['category_name'])): ?>
                                <span class="portfolio-item-cat"><?= e($proj['category_name']) ?></span>
                            <?php endif; ?>
                            <h3><?= e($proj['title']) ?></h3>
                            <p><?= e($proj['short_description']) ?></p>
                            <span class="portfolio-item-link">
                                View Project <i class="bi bi-arrow-right"></i>
                            </span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</section>

<!-- ============ FAQ ============ -->
<?php $faq_page = 'portfolio'; ?>
<?php require_once __DIR__ . '/includes/faq-widget.php'; ?>

<!-- ============ CTA ============ -->
<section class="section-sm">
    <div class="container-ft">
        <div class="cta-banner">
            <h2>Want to Be Our Next Success Story?</h2>
            <p>
                Let's talk about your project. Book a free consultation and see how we
                can help you achieve your goals.
            </p>
            <div class="cta-actions">
                <a href="<?= SITE_URL ?>/book-a-call.php" class="btn-ft btn-primary-ft">
                    <i class="bi bi-calendar-check"></i> Book a Free Call
                </a>
                <a href="<?= SITE_URL ?>/services.php" class="btn-ft btn-outline-ft">
                    <i class="bi bi-grid"></i> View Services
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>