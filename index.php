<?php
/**
 * THINKINK Digital Solution — Home Page
 * Location: index.php
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$page_title       = get_setting($pdo, 'meta_default_title', 'FORETHINK AGENCY');
$page_description = get_setting($pdo, 'meta_default_description', '');
$current_page     = 'home';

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

$projects = [];
try {
    $stmt = $pdo->prepare("
        SELECT p.id, p.slug, p.title, p.short_description, p.featured_image,
               c.name AS category_name
        FROM portfolio_projects p
        LEFT JOIN portfolio_categories c ON c.id = p.category_id
        WHERE p.is_published = 1
        ORDER BY p.display_order ASC, p.created_at DESC
        LIMIT 3
    ");
    $stmt->execute();
    $projects = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Projects load error: ' . $e->getMessage());
}

$servicesCount = count($services);

require_once __DIR__ . '/includes/header.php';
?>

<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/home.css?v=<?= filemtime(__DIR__ . '/assets/css/home.css') ?>">

<style>
    /* Hero top-spacing fix: remove the empty gap between the navbar and hero content */
    .hero {
        min-height: auto !important;
        align-items: flex-start !important;
        padding-top: 150px !important;   /* space for the floating navbar - lower to reduce the gap */
        padding-bottom: 80px !important;
    }
    .hero .hero-inner {
        margin-top: 0 !important;
        padding-top: 0 !important;
        align-items: center;
    }
    @media (max-width: 992px) {
        .hero { padding-top: 120px !important; padding-bottom: 60px !important; }
    }
</style>

<!-- ============ HERO ============ -->
<section class="hero">
    <div class="container-ft">
        <div class="hero-inner">

            <div class="hero-content">
                <div class="hero-badge">
                    <span class="hero-badge-dot"></span>
                    Digital Marketing Agency — USA, UK &amp; Worldwide
                </div>

                <h1 data-letter-reveal>
                    <span class="h-line">More Leads.</span>
                    <span class="h-line highlight">More Sales.</span>
                    <span class="h-line">Real Growth.</span>
                </h1>

                <p class="hero-lead">
                    THINKINK Digital Solution helps businesses in USA, UK, and around the world
                    scale through data-driven digital marketing, high-converting ads,
                    SEO, and premium web design.
                </p>

                <div class="hero-actions">
                    <a href="<?= SITE_URL ?>/book-a-call.php" class="btn-ft btn-primary-ft" data-magnetic>
                        <i class="bi bi-calendar-check"></i> Book a Free Call
                    </a>
                    <a href="<?= SITE_URL ?>/services.php" class="btn-ft btn-outline-ft" data-magnetic>
                        <i class="bi bi-grid"></i> Explore Services
                    </a>
                </div>

                <div class="hero-meta">
                    <div class="hero-meta-item">
                        <span class="num"><?= (int)$servicesCount ?>+</span>
                        <span class="lbl">Core Services</span>
                    </div>
                    <div class="hero-meta-item">
                        <span class="num">USD</span>
                        <span class="lbl">Global Pricing</span>
                    </div>
                    <div class="hero-meta-item">
                        <span class="num">24/7</span>
                        <span class="lbl">Support</span>
                    </div>
                </div>
            </div>

            <div class="hero-visual">
                <div class="hero-visual-card hvc-1">
                    <div class="hvc-icon"><i class="bi bi-graph-up-arrow"></i></div>
                    <div class="hvc-title">Campaign Performance</div>
                    <div class="hvc-text">Optimized daily for maximum ROI</div>
                    <div class="hvc-bar"><div class="hvc-bar-fill" style="width: 78%;"></div></div>
                </div>

                <div class="hero-visual-card hvc-2">
                    <div class="hvc-icon"><i class="bi bi-search"></i></div>
                    <div class="hvc-title">SEO Rankings</div>
                    <div class="hvc-text">Climbing in organic search</div>
                    <div class="hvc-bar"><div class="hvc-bar-fill" style="width: 92%;"></div></div>
                </div>

                <div class="hero-visual-card hvc-3">
                    <div class="hvc-icon"><i class="bi bi-people"></i></div>
                    <div class="hvc-title">Lead Generation</div>
                    <div class="hvc-text">Qualified inquiries every week</div>
                    <div class="hvc-bar"><div class="hvc-bar-fill" style="width: 65%;"></div></div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ============ TRUST BAR ============ -->
<div class="trust-bar">
    <div class="container-ft">
        <div class="trust-bar-inner">
            <div class="trust-item">
                <i class="bi bi-patch-check"></i>
                <span>Transparent Pricing in USD &amp; GBP</span>
            </div>
            <div class="trust-item">
                <i class="bi bi-globe2"></i>
                <span>USA, UK &amp; International Clients</span>
            </div>
            <div class="trust-item">
                <i class="bi bi-shield-check"></i>
                <span>Data-Driven Strategies</span>
            </div>
            <div class="trust-item">
                <i class="bi bi-headset"></i>
                <span>Direct Communication</span>
            </div>
        </div>
    </div>
</div>

<!-- ============ SERVICES ============ -->
<section class="section">
    <div class="container-ft">

        <div class="section-header reveal">
            <span class="section-eyebrow">What We Do</span>
            <h2 class="section-title">Services Built to Grow Your Business</h2>
            <p class="section-sub">
                From social media to full-scale SEO and web development — everything
                you need to win online, under one roof.
            </p>
        </div>

        <div class="services-grid">
            <?php if (empty($services)): ?>
                <div class="portfolio-empty" style="grid-column: 1 / -1;">
                    <i class="bi bi-info-circle"></i>
                    <p>Services will appear here once added from the admin panel.</p>
                </div>
            <?php else: ?>
                <?php foreach ($services as $svc): ?>
                    <div class="service-card reveal">
                        <div class="service-icon">
                            <i class="bi <?= e($svc['icon'] ?: 'bi-briefcase') ?>"></i>
                        </div>
                        <h3><?= e($svc['title']) ?></h3>
                        <p><?= e($svc['short_description']) ?></p>
                        <?php if ($svc['starting_price_pkr']): ?>
                            <p style="color: #8B5CF6; font-weight: 600; font-size: 13px; margin-bottom: 12px;">
                                Starting from <?= format_pkr($svc['starting_price_pkr']) ?>
                            </p>
                        <?php endif; ?>
                        <a href="<?= SITE_URL ?>/service.php?slug=<?= urlencode($svc['slug']) ?>" class="service-card-link">
                            Learn more <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="text-center mt-5">
            <a href="<?= SITE_URL ?>/services.php" class="btn-ft btn-outline-ft" data-magnetic>
                View All Services <i class="bi bi-arrow-right"></i>
            </a>
        </div>

    </div>
</section>

<!-- ============ WHY CHOOSE US ============ -->
<section class="section why-us">
    <div class="container-ft">

        <div class="section-header reveal">
            <span class="section-eyebrow">Why FORETHINK</span>
            <h2 class="section-title">A Partner, Not Just an Agency</h2>
            <p class="section-sub">
                We combine strategy, creative design, and technical execution to deliver
                real, measurable business outcomes.
            </p>
        </div>

        <div class="why-grid">
            <div class="why-card reveal">
                <div class="why-num">01</div>
                <h4>Custom Strategy</h4>
                <p>Every business is different. We build a tailored plan for your goals, market, and budget.</p>
            </div>
            <div class="why-card reveal">
                <div class="why-num">02</div>
                <h4>Data-Driven</h4>
                <p>Decisions are backed by analytics, testing, and continuous optimization — not guesswork.</p>
            </div>
            <div class="why-card reveal">
                <div class="why-num">03</div>
                <h4>Creative Excellence</h4>
                <p>Design and content that actually makes people stop, click, and convert.</p>
            </div>
            <div class="why-card reveal">
                <div class="why-num">04</div>
                <h4>Transparent Reporting</h4>
                <p>Clear updates in USD pricing — you always know what you're paying for and what it delivers.</p>
            </div>
        </div>

    </div>
</section>

<!-- ============ PROCESS ============ -->
<section class="section">
    <div class="container-ft">

        <div class="section-header reveal">
            <span class="section-eyebrow">How We Work</span>
            <h2 class="section-title">A Simple 4-Step Process</h2>
            <p class="section-sub">
                No confusion, no jargon. Just a clear path from first call to real results.
            </p>
        </div>

        <div class="process-grid">
            <div class="process-step reveal">
                <div class="process-num">1</div>
                <h4>Discovery</h4>
                <p>We start with a free consultation to understand your business, goals, and target audience.</p>
            </div>
            <div class="process-step reveal">
                <div class="process-num">2</div>
                <h4>Strategy</h4>
                <p>We design a customized plan covering the right channels, content, and budget for you.</p>
            </div>
            <div class="process-step reveal">
                <div class="process-num">3</div>
                <h4>Execution</h4>
                <p>Our team launches campaigns, builds assets, and manages everything end-to-end.</p>
            </div>
            <div class="process-step reveal">
                <div class="process-num">4</div>
                <h4>Optimization</h4>
                <p>We monitor, test, and refine — continuously improving results and ROI.</p>
            </div>
        </div>

    </div>
</section>

<!-- ============ PORTFOLIO PREVIEW ============ -->
<section class="section why-us">
    <div class="container-ft">

        <div class="section-header reveal">
            <span class="section-eyebrow">Selected Work</span>
            <h2 class="section-title">Recent Projects</h2>
            <p class="section-sub">
                A glimpse of the brands and businesses we've helped grow.
            </p>
        </div>

        <div class="portfolio-preview-grid">
            <?php if (empty($projects)): ?>
                <div class="portfolio-empty">
                    <i class="bi bi-briefcase"></i>
                    <h4 style="margin-bottom: 8px;">Portfolio Coming Soon</h4>
                    <p style="color: #B4B4C4;">
                        Project case studies will appear here as soon as they are published
                        from the admin panel.
                    </p>
                </div>
            <?php else: ?>
                <?php foreach ($projects as $proj): ?>
                    <a href="<?= SITE_URL ?>/project.php?slug=<?= urlencode($proj['slug']) ?>" class="portfolio-card reveal">
                        <div class="portfolio-thumb">
                            <?php if (!empty($proj['featured_image'])): ?>
                                <img src="<?= e($proj['featured_image']) ?>" alt="<?= e($proj['title']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                <i class="bi bi-briefcase"></i>
                            <?php endif; ?>
                        </div>
                        <div class="portfolio-body">
                            <?php if ($proj['category_name']): ?>
                                <span class="portfolio-cat"><?= e($proj['category_name']) ?></span>
                            <?php endif; ?>
                            <h4><?= e($proj['title']) ?></h4>
                            <p><?= e($proj['short_description']) ?></p>
                            <span class="service-card-link">
                                View Project <i class="bi bi-arrow-right"></i>
                            </span>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <?php if (!empty($projects)): ?>
            <div class="text-center mt-5">
                <a href="<?= SITE_URL ?>/portfolio.php" class="btn-ft btn-outline-ft" data-magnetic>
                    View Full Portfolio <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        <?php endif; ?>

    </div>
</section>

<!-- ============ CTA BANNER ============ -->
<section class="section-sm">
    <div class="container-ft">
        <div class="cta-banner reveal">
            <h2>Ready to Grow Your Business?</h2>
            <p>
                Book a free consultation with our team. We'll review your current
                marketing and show you exactly where the opportunities are — no pressure,
                no obligation.
            </p>
            <div class="cta-actions">
                <a href="<?= SITE_URL ?>/book-a-call.php" class="btn-ft btn-primary-ft" data-magnetic>
                    <i class="bi bi-calendar-check"></i> Book a Free Call
                </a>
                <a href="<?= SITE_URL ?>/contact.php" class="btn-ft btn-outline-ft" data-magnetic>
                    <i class="bi bi-envelope"></i> Send a Message
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>