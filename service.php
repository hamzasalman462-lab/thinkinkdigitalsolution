<?php
/**
 * Universal Service Page
 * Location: service.php
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$service_slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';

if ($service_slug === '') {
    header('Location: ' . SITE_URL . '/services.php');
    exit;
}

$service = null;
try {
    $stmt = $pdo->prepare("SELECT * FROM services WHERE slug = ? AND is_published = 1 LIMIT 1");
    $stmt->execute([$service_slug]);
    $service = $stmt->fetch();
} catch (PDOException $e) {
    error_log('Service load error: ' . $e->getMessage());
}

if (!$service) {
    header('Location: ' . SITE_URL . '/services.php');
    exit;
}

// --- Fetch the FAQs for this specific service ---
$serviceFaqs = [];
try {
    $stmt = $pdo->prepare("SELECT question, answer FROM service_faqs WHERE service_id = ? ORDER BY display_order ASC, id ASC");
    $stmt->execute([$service['id']]);
    $serviceFaqs = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Service FAQs load error: ' . $e->getMessage());
}

$page_title       = ($service['meta_title'] ?: $service['title'] . ' Services') . ' | ' . get_setting($pdo, 'site_name', 'FORETHINK AGENCY');
$page_description = $service['meta_description'] ?: $service['short_description'];
$current_page     = 'services';

require_once __DIR__ . '/includes/header.php';
?>

<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/services.css?v=<?= filemtime(__DIR__ . '/assets/css/services.css') ?>">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/pricing.css?v=<?= filemtime(__DIR__ . '/assets/css/pricing.css') ?>">

<!-- ============ CUSTOM STYLES ============ -->
<style>
    /* Force buttons to sit on top so they are clickable */
    .service-detail-hero {
        position: relative;
        isolation: isolate; 
        min-height: 75vh;
        display: flex;
        align-items: center;
        padding-top: 140px;
        padding-bottom: 80px;
        background: transparent;
    }
    .service-detail-hero-inner {
        position: relative;
        z-index: 10;
        display: grid;
        grid-template-columns: 1.2fr 0.8fr;
        gap: 60px;
        align-items: center;
        text-align: left;
    }
    .service-detail-hero-inner > div:first-child {
        position: relative;
        z-index: 20;
    }
    
    /* Typography overrides for the large hero */
    .service-detail-hero .breadcrumb {
        display: flex;
        justify-content: flex-start;
        gap: 10px;
        margin-bottom: 30px;
        color: #fff;
    }
    .service-detail-hero .breadcrumb a, 
    .service-detail-hero .breadcrumb span {
        color: #fff;
        opacity: 0.8;
    }
    .service-detail-hero .about-hero-title {
        font-size: clamp(2.5rem, 5vw, 4rem);
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 24px;
        letter-spacing: -0.02em;
        color: #fff;
        text-shadow: 0 4px 20px rgba(0,0,0,0.5);
    }
    .service-detail-hero .about-hero-lead {
        font-size: 1.25rem;
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.85);
        max-width: 600px;
        margin-bottom: 40px;
        text-shadow: 0 2px 10px rgba(0,0,0,0.5);
    }

    .service-detail-icon {
        width: 64px;
        height: 64px;
        background: rgba(139, 92, 246, 0.15);
        border: 1px solid rgba(139, 92, 246, 0.3);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #c4b5fd;
        font-size: 1.8rem;
        margin-bottom: 24px;
        backdrop-filter: blur(10px);
    }

    /* Right side panel glassmorphism */
    .service-detail-side {
        position: relative;
        z-index: 15;
        background: rgba(20, 20, 30, 0.6);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 24px;
        padding: 40px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.3);
    }
    .service-detail-side h4 {
        color: #fff;
        font-size: 1.2rem;
        margin-bottom: 24px;
        font-family: 'Space Grotesk', sans-serif;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        padding-bottom: 12px;
    }
    .detail-feature-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .detail-feature-list li {
        display: flex;
        gap: 12px;
        color: #cbd5e1;
        font-size: 0.95rem;
        line-height: 1.5;
    }
    .detail-feature-list li i {
        color: #8b5cf6;
        margin-top: 4px;
    }

    .service-detail-hero-actions {
        position: relative;
        z-index: 30;
        pointer-events: auto;
        display: flex;
        gap: 16px;
        flex-wrap: wrap;
    }
    .service-detail-hero-actions .btn-ft {
        position: relative;
        z-index: 31;
        pointer-events: auto;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .service-detail-hero-actions .btn-ft:hover {
        background-color: #ffffff !important; 
        border-color: #ffffff !important;     
    }
    .service-detail-hero-actions .btn-ft:hover, 
    .service-detail-hero-actions .btn-ft:hover * {
        color: #7c3aed !important;
        fill: #7c3aed !important;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .service-detail-hero-inner {
            grid-template-columns: 1fr;
            text-align: center;
            gap: 40px;
        }
        .service-detail-hero .breadcrumb {
            justify-content: center;
        }
        .service-detail-hero .about-hero-lead {
            margin: 0 auto 40px auto;
        }
        .service-detail-hero-actions {
            justify-content: center;
        }
        .service-detail-icon {
            margin: 0 auto 24px auto;
        }
        .service-detail-side {
            text-align: left;
        }
    }
</style>

<!-- ============ SERVICE HERO ============ -->
<section class="service-detail-hero">
    <div class="container-ft">
        <div class="service-detail-hero-inner">
            <div>
                <div class="breadcrumb">
                    <a href="<?= SITE_URL ?>/index.php">Home</a>
                    <span class="sep">/</span>
                    <a href="<?= SITE_URL ?>/services.php">Services</a>
                    <span class="sep">/</span>
                    <span><?= e($service['title']) ?></span>
                </div>

                <div class="service-detail-icon">
                    <i class="bi <?= e($service['icon'] ?: 'bi-briefcase') ?>"></i>
                </div>

                <h1 class="about-hero-title" data-letter-reveal><?= e($service['title']) ?></h1>
                <p class="about-hero-lead"><?= e($service['short_description']) ?></p>

                <div class="service-detail-hero-actions">
                    <a href="<?= SITE_URL ?>/contact.php?service=<?= urlencode($service_slug) ?>" class="btn-ft btn-primary-ft">
                        <i class="bi bi-chat-dots"></i> Get a Free Quote
                    </a>
                    <a href="<?= SITE_URL ?>/book-a-call.php?service=<?= urlencode($service_slug) ?>" class="btn-ft btn-outline-ft">
                        <i class="bi bi-calendar-check"></i> Book a Call
                    </a>
                </div>
            </div>

            <div class="service-detail-side">
                <h4>What You Get</h4>
                <ul class="detail-feature-list">
                    <li><i class="bi bi-check-circle-fill"></i><span>Custom strategy tailored to your business</span></li>
                    <li><i class="bi bi-check-circle-fill"></i><span>Transparent pricing — no hidden fees</span></li>
                    <li><i class="bi bi-check-circle-fill"></i><span>Regular reporting and updates</span></li>
                    <li><i class="bi bi-check-circle-fill"></i><span>Direct communication with our team</span></li>
                    <li><i class="bi bi-check-circle-fill"></i><span>Ongoing optimization for better results</span></li>
                    <?php if (!empty($service['starting_price_pkr'])): ?>
                        <li><i class="bi bi-tag-fill"></i><span>Starting from <strong style="color: #c4b5fd;"><?= format_pkr($service['starting_price_pkr']) ?></strong></span></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- ============ LONG DESCRIPTION ============ -->
<section class="service-detail-content">
    <div class="container-ft">
        <div class="service-detail-body animate-text">
            <?php if (!empty(trim($service['long_description'] ?? ''))): ?>
                <?= $service['long_description'] ?>
            <?php else: ?>
                <p>At <strong>FORETHINK AGENCY</strong>, our <?= e(strtolower($service['title'])) ?> service is built around one goal — delivering measurable results for your business.</p>
                <p>We start by understanding your brand, audience, and objectives. Then we build a customized strategy that fits your goals and budget.</p>
                <h3>Why Choose FORETHINK?</h3>
                <ul>
                    <li>Custom strategy — never templates</li>
                    <li>Transparent pricing with no hidden costs</li>
                    <li>Data-driven decisions based on real performance</li>
                    <li>Regular reporting so you always know what's working</li>
                    <li>Ongoing optimization to continuously improve results</li>
                </ul>
                <p>Ready to see what we can do for your business? Get in touch for a free consultation.</p>
            <?php endif; ?>
        </div>

        <!-- Generic Blocks -->
        <div class="detail-blocks">
            <div class="detail-block">
                <div class="detail-block-icon"><i class="bi bi-search"></i></div>
                <h4>Research &amp; Strategy</h4>
                <p>We analyze your market, competitors, and audience to build a strategy grounded in real data.</p>
            </div>
            <div class="detail-block">
                <div class="detail-block-icon"><i class="bi bi-gear"></i></div>
                <h4>Execution &amp; Management</h4>
                <p>Our team handles everything — setup, management, and continuous optimization.</p>
            </div>
            <div class="detail-block">
                <div class="detail-block-icon"><i class="bi bi-bar-chart"></i></div>
                <h4>Reporting &amp; Insights</h4>
                <p>Clear, honest reporting on what's working and what results you're getting.</p>
            </div>
            <div class="detail-block">
                <div class="detail-block-icon"><i class="bi bi-chat-dots"></i></div>
                <h4>Direct Communication</h4>
                <p>Talk to the team actually working on your account — not a call center.</p>
            </div>
        </div>
    </div>
</section>

<!-- ============ SERVICE FAQS ============ -->
<?php if (!empty($serviceFaqs)): ?>
<section class="section why-us" style="padding-bottom: 40px;">
    <div class="container-ft">
        <div class="section-header">
            <span class="section-eyebrow">FAQ</span>
            <h2 class="section-title">Common Questions</h2>
        </div>

        <div class="faq-list">
            <?php foreach ($serviceFaqs as $faq): ?>
                <div class="faq-item">
                    <div class="faq-question">
                        <h4><?= e($faq['question']) ?></h4>
                        <i class="bi bi-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p><?= nl2br(e($faq['answer'])) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const faqItems = document.querySelectorAll('.faq-item');
    faqItems.forEach(function (item) {
        const question = item.querySelector('.faq-question');
        if (!question) return;
        question.addEventListener('click', function () {
            item.classList.toggle('open');
        });
    });
});
</script>
<?php endif; ?>

<!-- ============ CTA BANNER ============ -->
<section class="section-sm" style="padding-top: 0;">
    <div class="container-ft">
        <div class="cta-banner reveal">
            <h2>Ready to Start With <?= e($service['title']) ?>?</h2>
            <p>Get a free consultation and see how <?= e(strtolower($service['title'])) ?> can drive real growth for your business.</p>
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

<?php require_once __DIR__ . '/includes/footer.php'; ?>