<?php
/**
 * Services Overview
 * Location: services.php
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$page_title       = 'Our Services | ' . get_setting($pdo, 'site_name', 'THINKINK Digital Solution');
$page_description = 'Explore the full range of digital marketing services offered by THINKINK Digital Solution.';
$current_page     = 'services';

$services = [];
try {
    $stmt = $pdo->prepare("
        SELECT id, slug, title, short_description, icon, starting_price_pkr
        FROM services
        WHERE is_published = 1
        ORDER BY display_order ASC, id ASC
    ");
    $stmt->execute();
    $services = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Services load error: ' . $e->getMessage());
}

require_once __DIR__ . '/includes/header.php';
?>

<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/services.css?v=<?= filemtime(__DIR__ . '/assets/css/services.css') ?>">

<!-- ============ PAGE HERO (LARGE & CENTERED) ============ -->
<style>
    .services-hero {
        min-height: 75vh;
        display: flex;
        align-items: center;
        padding-top: 140px;
        padding-bottom: 80px;
        position: relative;
        text-align: center;
        background: transparent;
    }
    .services-hero .page-hero-inner {
        max-width: 900px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .services-hero .breadcrumb {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-bottom: 30px;
        color: #fff;
    }
    .services-hero .breadcrumb a, 
    .services-hero .breadcrumb span {
        color: #fff;
        opacity: 0.8;
    }
    .services-hero .about-hero-badge {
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
    .services-hero .about-hero-title {
        font-size: clamp(3rem, 6vw, 5rem);
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 24px;
        letter-spacing: -0.02em;
        color: #fff;
        text-shadow: 0 4px 20px rgba(0,0,0,0.5);
    }
    .services-hero .about-hero-lead {
        font-size: 1.25rem;
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.85);
        max-width: 700px;
        margin: 0 auto;
        text-shadow: 0 2px 10px rgba(0,0,0,0.5);
    }
</style>

<section class="page-hero services-hero">
    <div class="container-ft">
        <div class="page-hero-inner">
            <div class="breadcrumb">
                <a href="<?= SITE_URL ?>/index.php">Home</a>
                <span class="sep">/</span>
                <span>Services</span>
            </div>

            <div class="about-hero-badge">What We Do</div>

            <h1 class="about-hero-title" data-letter-reveal>Our Services</h1>

            <p class="about-hero-lead">
                Everything you need to grow online — strategy, creative, and execution
                under one roof. All services are customized to your business goals.
            </p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-ft">

        <?php if (empty($services)): ?>
            <div class="text-center" style="padding: 60px 0;">
                <i class="bi bi-info-circle" style="font-size: 48px; color: var(--electric-purple); opacity: 0.5;"></i>
                <h3 style="margin-top: 20px;">Services Coming Soon</h3>
                <p>Our services are being updated. Please check back shortly.</p>
            </div>
        <?php else: ?>
            <div class="services-full-grid">
                <?php foreach ($services as $svc): ?>
                    <div class="service-full-card reveal">
                        <div class="service-full-icon">
                            <i class="bi <?= e($svc['icon'] ?: 'bi-briefcase') ?>"></i>
                        </div>
                        <h3><?= e($svc['title']) ?></h3>
                        <p><?= e($svc['short_description']) ?></p>

                        <?php if ($svc['starting_price_pkr']): ?>
                            <span class="service-full-price">
                                Starting from <?= format_pkr($svc['starting_price_pkr']) ?>
                            </span>
                        <?php endif; ?>

                        <div class="service-full-actions">
                            <a href="<?= SITE_URL ?>/service.php?slug=<?= urlencode($svc['slug']) ?>" class="service-full-link">
                                Learn more <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</section>

<!-- ============ FAQ ============ -->
<?php $faq_page = 'services'; ?>
<?php require_once __DIR__ . '/includes/faq-widget.php'; ?>

<!-- ============ CTA ============ -->
<section class="section-sm">
    <div class="container-ft">
        <div class="cta-banner reveal">
            <h2>Not Sure Which Service You Need?</h2>
            <p>
                Book a free consultation. We'll review your business and recommend
                the right strategy — no obligation, no pressure.
            </p>
            <div class="cta-actions">
                <a href="<?= SITE_URL ?>/book-a-call.php" class="btn-ft btn-primary-ft">
                    <i class="bi bi-calendar-check"></i> Book a Free Call
                </a>
                <a href="<?= SITE_URL ?>/contact.php" class="btn-ft btn-outline-ft">
                    <i class="bi bi-envelope"></i> Contact Us
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ============ AI READER ============ -->
<?php require_once __DIR__ . '/includes/ai-reader.php'; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>