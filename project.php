<?php
/**
 * FORETHINK AGENCY — Individual Project Detail
 * Location: project.php
 *
 * URL: project.php?slug=project-slug-here
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

// Get the slug
$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';

// If no slug, redirect to portfolio
if ($slug === '') {
    header('Location: ' . SITE_URL . '/portfolio.php');
    exit;
}

// Load the project
$project = null;
try {
    $stmt = $pdo->prepare("
        SELECT p.*, c.name AS category_name, c.slug AS category_slug
        FROM portfolio_projects p
        LEFT JOIN portfolio_categories c ON c.id = p.category_id
        WHERE p.slug = ? AND p.is_published = 1
        LIMIT 1
    ");
    $stmt->execute([$slug]);
    $project = $stmt->fetch();
} catch (PDOException $e) {
    error_log('Project load error: ' . $e->getMessage());
}

// 404 if not found
if (!$project) {
    http_response_code(404);
    $page_title = 'Project Not Found | ' . get_setting($pdo, 'site_name', 'FORETHINK AGENCY');
    $current_page = 'portfolio';

    require_once __DIR__ . '/includes/header.php';
    ?>
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/portfolio.css">
    <section class="section" style="padding: 120px 0;">
        <div class="container-ft text-center">
            <i class="bi bi-exclamation-circle" style="font-size: 64px; color: var(--electric-purple); opacity: 0.5;"></i>
            <h1 style="margin-top: 24px;">Project Not Found</h1>
            <p style="color: var(--text-secondary); max-width: 500px; margin: 16px auto 32px;">
                The project you're looking for doesn't exist or is no longer available.
            </p>
            <a href="<?= SITE_URL ?>/portfolio.php" class="btn-ft btn-primary-ft">
                <i class="bi bi-arrow-left"></i> Back to Portfolio
            </a>
        </div>
    </section>
    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

// Load project images (gallery)
$gallery = [];
try {
    $stmt = $pdo->prepare("
        SELECT image_path, caption
        FROM portfolio_images
        WHERE project_id = ?
        ORDER BY display_order ASC, id ASC
    ");
    $stmt->execute([$project['id']]);
    $gallery = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Gallery load error: ' . $e->getMessage());
}

// Load previous and next projects for navigation
$prev = null;
$next = null;
try {
    $stmt = $pdo->prepare("
        SELECT id, slug, title FROM portfolio_projects
        WHERE is_published = 1 AND id < ?
        ORDER BY id DESC LIMIT 1
    ");
    $stmt->execute([$project['id']]);
    $prev = $stmt->fetch();

    $stmt = $pdo->prepare("
        SELECT id, slug, title FROM portfolio_projects
        WHERE is_published = 1 AND id > ?
        ORDER BY id ASC LIMIT 1
    ");
    $stmt->execute([$project['id']]);
    $next = $stmt->fetch();
} catch (PDOException $e) {
    error_log('Nav load error: ' . $e->getMessage());
}

// SEO
$page_title       = ($project['meta_title'] ?: $project['title']) . ' | ' . get_setting($pdo, 'site_name', 'FORETHINK AGENCY');
$page_description = $project['meta_description'] ?: $project['short_description'];
$current_page     = 'portfolio';

require_once __DIR__ . '/includes/header.php';
?>

<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/portfolio.css">

<style>
    /* Large Centered Project Hero with Spacing */
    .project-detail-hero {
        min-height: 65vh;
        display: flex;
        align-items: center;
        padding-top: 140px;
        padding-bottom: 60px;
        position: relative;
        text-align: center;
        background: transparent;
    }
    .project-detail-hero .container-ft {
        max-width: 900px;
        margin: 0 auto;
    }
    .project-detail-hero .project-hero-inner {
        margin-bottom: 40px; /* Added margin to push image down */
    }
    .project-detail-hero .breadcrumb {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-bottom: 30px;
        color: #fff;
    }
    .project-detail-hero .breadcrumb a, 
    .project-detail-hero .breadcrumb span {
        color: #fff;
        opacity: 0.8;
    }
    .project-detail-hero .about-hero-badge {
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
    .project-detail-hero .about-hero-title {
        font-size: clamp(2.5rem, 5vw, 4rem);
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 24px;
        letter-spacing: -0.02em;
        color: #fff;
        text-shadow: 0 4px 20px rgba(0,0,0,0.5);
    }
    .project-detail-hero .about-hero-lead {
        font-size: 1.25rem;
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.85);
        max-width: 700px;
        margin: 0 auto 30px auto;
        text-shadow: 0 2px 10px rgba(0,0,0,0.5);
    }
    .project-detail-hero .project-meta {
        display: flex;
        justify-content: center;
        gap: 30px;
        flex-wrap: wrap;
        margin-top: 30px;
    }
    .project-detail-hero .project-meta-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
    }
    .project-detail-hero .project-meta-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: rgba(255, 255, 255, 0.6);
    }
    .project-detail-hero .project-meta-value {
        font-size: 1rem;
        font-weight: 600;
        color: #fff;
    }

    /* Ensure proper spacing around featured image */
    .project-featured-image {
        margin-top: 20px;
        margin-bottom: 50px;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(0,0,0,0.3);
    }
    .project-featured-image img {
        width: 100%;
        height: auto;
        display: block;
    }
</style>

<!-- ============ PROJECT HERO ============ -->
<section class="project-hero project-detail-hero">
    <div class="container-ft">
        <div class="project-hero-inner">

            <div class="breadcrumb">
                <a href="<?= SITE_URL ?>/index.php">Home</a>
                <span class="sep">/</span>
                <a href="<?= SITE_URL ?>/portfolio.php">Portfolio</a>
                <span class="sep">/</span>
                <span><?= e($project['title']) ?></span>
            </div>

            <?php if (!empty($project['category_name'])): ?>
                <div class="about-hero-badge"><?= e($project['category_name']) ?></div>
            <?php endif; ?>

            <h1 class="about-hero-title" data-letter-reveal><?= e($project['title']) ?></h1>
            <p class="about-hero-lead"><?= e($project['short_description']) ?></p>

            <div class="project-meta">
                <?php if (!empty($project['client_name'])): ?>
                    <div class="project-meta-item">
                        <span class="project-meta-label">Client</span>
                        <span class="project-meta-value"><?= e($project['client_name']) ?></span>
                    </div>
                <?php endif; ?>
                <?php if (!empty($project['project_date'])): ?>
                    <div class="project-meta-item">
                        <span class="project-meta-label">Date</span>
                        <span class="project-meta-value"><?= date('M Y', strtotime($project['project_date'])) ?></span>
                    </div>
                <?php endif; ?>
                <?php if (!empty($project['services_used'])): ?>
                    <div class="project-meta-item">
                        <span class="project-meta-label">Services</span>
                        <span class="project-meta-value"><?= e($project['services_used']) ?></span>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</section>

<!-- ============ FEATURED IMAGE ============ -->
<div class="container-ft">
    <div class="project-featured-image">
        <?php if (!empty($project['featured_image'])): ?>
            <img src="<?= e($project['featured_image']) ?>" alt="<?= e($project['title']) ?>">
        <?php else: ?>
            <div style="background: rgba(30, 41, 59, 0.4); padding: 80px; display: flex; justify-content: center; align-items: center; border-radius: 24px;">
                <i class="bi bi-briefcase" style="font-size: 64px; color: rgba(255,255,255,0.2);"></i>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- ============ PROJECT CONTENT ============ -->
<section class="project-content">
    <div class="container-ft">
        <div class="project-body">

            <?php if (!empty(trim($project['full_description'] ?? ''))): ?>
                <?= $project['full_description'] ?>
            <?php else: ?>
                <p>
                    This project showcases our approach to delivering real business
                    results through strategy, execution, and continuous optimization.
                </p>
                <p>
                    Detailed case study content is being prepared. In the meantime, if
                    you'd like to know more about this project or how we could help
                    your business, feel free to get in touch.
                </p>
            <?php endif; ?>

            <?php if (!empty($project['project_url'])): ?>
                <p>
                    <a href="<?= e($project['project_url']) ?>" target="_blank" rel="noopener">
                        <i class="bi bi-box-arrow-up-right"></i> Visit live project
                    </a>
                </p>
            <?php endif; ?>

        </div>

        <!-- Gallery -->
        <?php if (!empty($gallery)): ?>
            <div class="project-gallery">
                <?php foreach ($gallery as $img): ?>
                    <div class="project-gallery-item">
                        <img src="<?= e($img['image_path']) ?>" alt="<?= e($img['caption'] ?: $project['title']) ?>">
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Prev / Next navigation -->
        <?php if ($prev || $next): ?>
            <div class="project-nav">
                <?php if ($prev): ?>
                    <a href="<?= SITE_URL ?>/project.php?slug=<?= urlencode($prev['slug']) ?>" class="project-nav-link">
                        <span class="project-nav-label"><i class="bi bi-arrow-left"></i> Previous</span>
                        <span class="project-nav-title"><?= e($prev['title']) ?></span>
                    </a>
                <?php endif; ?>

                <?php if ($next): ?>
                    <a href="<?= SITE_URL ?>/project.php?slug=<?= urlencode($next['slug']) ?>" class="project-nav-link next">
                        <span class="project-nav-label">Next <i class="bi bi-arrow-right"></i></span>
                        <span class="project-nav-title"><?= e($next['title']) ?></span>
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    </div>
</section>

<!-- ============ CTA ============ -->
<section class="section-sm" style="padding-top: 0;">
    <div class="container-ft">
        <div class="cta-banner">
            <h2>Have a Similar Project in Mind?</h2>
            <p>
                Let's discuss how we can help you achieve the same results — or better.
                Free consultation, no obligation.
            </p>
            <div class="cta-actions">
                <a href="<?= SITE_URL ?>/book-a-call.php" class="btn-ft btn-primary-ft">
                    <i class="bi bi-calendar-check"></i> Book a Free Call
                </a>
                <a href="<?= SITE_URL ?>/portfolio.php" class="btn-ft btn-outline-ft">
                    <i class="bi bi-grid"></i> View All Projects
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>