<?php
/**
 * Dynamic Customizer CSS
 * Location: assets/css/customizer-output.php
 */

require_once dirname(__DIR__, 2) . '/config/config.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/admin/includes/customizer-helper.php';

header('Content-Type: text/css; charset=utf-8');
header('Cache-Control: no-cache, must-revalidate');

$c = get_customizer($pdo);

$esc = function ($v) {
    return preg_replace('/[^#a-zA-Z0-9(),.%\-\s\/"\'=:]/', '', (string)$v);
};

$animSpeed = (float)$c['custom_anim_speed'];
if ($animSpeed <= 0) $animSpeed = 1.0;

$primary       = $esc($c['custom_color_primary']);
$primaryDark   = $esc($c['custom_color_primary_dark']);
$primaryLight  = $esc($c['custom_color_primary_light']);
$bgBlack       = $esc($c['custom_color_bg_black']);
$bgDark        = $esc($c['custom_color_bg_dark']);
$bgCard        = $esc($c['custom_color_bg_card']);
$textPrimary   = $esc($c['custom_color_text_primary']);
$textSecondary = $esc($c['custom_color_text_secondary']);
$textMuted     = $esc($c['custom_color_text_muted']);

$fontHeading = $esc($c['custom_font_heading']);
$fontBody    = $esc($c['custom_font_body']);
$fontSize    = (int)$c['custom_font_base_size'];
$headingW    = $esc($c['custom_font_heading_weight']);

$heroOverlay   = (float)$c['custom_bg_hero_overlay'];
$ctaOverlay    = (float)$c['custom_bg_cta_overlay'];
$footerOverlay = (float)$c['custom_bg_footer_overlay'];
?>
/* =========================================================
   FORETHINK AGENCY — Customizer Output
   ========================================================= */

:root {
    --electric-purple: <?= $primary ?>;
    --deep-purple:     <?= $primaryDark ?>;
    --primary-light:   <?= $primaryLight ?>;
    --jet-black:       <?= $bgBlack ?>;
    --bg-black:        <?= $bgBlack ?>;
    --bg-dark:         <?= $bgDark ?>;
    --bg-card:         <?= $bgCard ?>;
    --off-white:       <?= $textPrimary ?>;
    --text-primary:    <?= $textPrimary ?>;
    --text-secondary:  <?= $textSecondary ?>;
    --text-muted:      <?= $textMuted ?>;
    --border-subtle:   <?= $primary ?>22;
    --border-strong:   <?= $primary ?>59;
    --font-heading:    '<?= $fontHeading ?>', -apple-system, sans-serif;
    --font-body:       '<?= $fontBody ?>', -apple-system, sans-serif;
    --font-heading-weight: <?= $headingW ?>;
}

html { font-size: <?= $fontSize ?>px; }

body, p, li, a, span, small, strong, em {
    font-family: var(--font-body) !important;
}
h1, h2, h3, h4, h5, h6,
.section-title, .hero h1, .btn-ft,
.hvc-title, .process-num, .why-num,
.service-card h3, .service-full-card h3,
.pricing-name, .pricing-amount .value {
    font-family: var(--font-heading) !important;
    font-weight: var(--font-heading-weight) !important;
}

/* ==========================================
   HOME HERO BACKGROUND
   ========================================== */
<?php if (!empty($c['custom_bg_hero'])): ?>
body.page-home .hero {
    background-image:
        linear-gradient(rgba(10,10,10, <?= $heroOverlay ?>), rgba(10,10,10, <?= $heroOverlay ?>)),
        url('<?= $esc($c['custom_bg_hero']) ?>') !important;
    background-size: cover !important;
    background-position: center top !important;
    background-repeat: no-repeat !important;
    
    /* THE FIX: Stretch the hero upwards behind the navbar */
    margin-top: -100px !important;
    padding-top: 220px !important; 
}
<?php endif; ?>

/* ==========================================
   PAGE HERO BACKGROUNDS — ALL PAGES
   ========================================== */
<?php
$pageBgMap = [
    'custom_bg_page_about'          => 'page-about',
    'custom_bg_page_services'       => 'page-services',
    'custom_bg_page_service_detail' => 'page-service',
    'custom_bg_page_portfolio'      => 'page-portfolio',
    'custom_bg_page_project'        => 'page-project',
    'custom_bg_page_blog'           => 'page-blog',
    'custom_bg_page_blog_post'      => 'page-blog-post',
    'custom_bg_page_pricing'        => 'page-pricing',
    'custom_bg_page_contact'        => 'page-contact',
    'custom_bg_page_book_call'      => 'page-book-a-call',
    'custom_bg_page_terms'          => 'page-terms',
    'custom_bg_page_privacy_policy' => 'page-privacy-policy',
];

foreach ($pageBgMap as $key => $bodyClass):
    if (empty($c[$key])) continue;
?>
body.<?= $bodyClass ?> .page-hero,
body.<?= $bodyClass ?> .page-hero-compact,
body.<?= $bodyClass ?> .service-detail-hero,
body.<?= $bodyClass ?> .post-hero,
body.<?= $bodyClass ?> .project-hero {
    background-image:
        linear-gradient(rgba(10,10,10, 0.7), rgba(10,10,10, 0.8)),
        url('<?= $esc($c[$key]) ?>') !important;
    background-size: cover !important;
    background-position: center top !important;
    background-repeat: no-repeat !important;
    
    /* THE FIX: Stretch the hero upwards behind the navbar */
    margin-top: -100px !important;
    padding-top: 190px !important; 
}
<?php endforeach; ?>

/* ==========================================
   CTA BANNER BACKGROUND
   ========================================== */
<?php if (!empty($c['custom_bg_cta'])): ?>
.cta-banner {
    background-image:
        linear-gradient(rgba(76,29,149, <?= $ctaOverlay ?>), rgba(139,92,246, <?= $ctaOverlay ?>)),
        url('<?= $esc($c['custom_bg_cta']) ?>') !important;
    background-size: cover !important;
    background-position: center !important;
    background-repeat: no-repeat !important;
}
<?php endif; ?>

/* ==========================================
   FOOTER BACKGROUND
   ========================================== */
<?php if (!empty($c['custom_bg_footer'])): ?>
.site-footer {
    background-image:
        linear-gradient(rgba(10,10,10, <?= $footerOverlay ?>), rgba(10,10,10, <?= $footerOverlay ?>)),
        url('<?= $esc($c['custom_bg_footer']) ?>') !important;
    background-size: cover !important;
    background-position: center !important;
    background-repeat: no-repeat !important;
}
<?php endif; ?>

/* ==========================================
   ADMIN PANEL BACKGROUNDS
   ========================================== */
<?php if (!empty($c['custom_bg_admin_sidebar'])): ?>
.admin-sidebar {
    background-image:
        linear-gradient(rgba(19,19,26, 0.88), rgba(19,19,26, 0.94)),
        url('<?= $esc($c['custom_bg_admin_sidebar']) ?>') !important;
    background-size: cover !important;
    background-position: center !important;
}
<?php endif; ?>

<?php if (!empty($c['custom_bg_admin_topbar'])): ?>
.admin-topbar {
    background-image:
        linear-gradient(rgba(19,19,26, 0.85), rgba(19,19,26, 0.92)),
        url('<?= $esc($c['custom_bg_admin_topbar']) ?>') !important;
    background-size: cover !important;
    background-position: center !important;
}
<?php endif; ?>

/* ==========================================
   ANIMATIONS
   ========================================== */
<?php if ($c['custom_anim_enabled'] === '0'): ?>
*, *::before, *::after {
    animation-duration: 0.001ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: 0.001ms !important;
}
.reveal { opacity: 1 !important; transform: none !important; }
[data-letter-reveal] .letter-reveal {
    opacity: 1 !important; animation: none !important;
    transform: none !important; filter: none !important;
}
.hero-depth-field { display: none !important; }
<?php else: ?>
<?php if ($c['custom_anim_reveal'] === '0'): ?>
.reveal { opacity: 1 !important; transform: none !important; transition: none !important; }
<?php endif; ?>
<?php if ($c['custom_anim_letter_reveal'] === '0'): ?>
[data-letter-reveal] .letter-reveal {
    opacity: 1 !important; animation: none !important;
    transform: none !important; filter: none !important;
}
<?php endif; ?>
<?php if ($c['custom_anim_typing'] === '0'): ?>
.typing-container .typing-block { opacity: 1 !important; transform: none !important; }
<?php endif; ?>
<?php if ($c['custom_anim_float'] === '0'): ?>
.hero-visual-card, .hvc-1, .hvc-2, .hvc-3 { animation: none !important; }
<?php endif; ?>
<?php if ($c['custom_anim_hover_lift'] === '0'): ?>
.service-card:hover, .service-full-card:hover, .why-card:hover,
.value-card:hover, .blog-card:hover, .portfolio-card:hover,
.portfolio-item:hover, .process-step:hover, .pricing-card:hover,
.detail-block:hover, .story-card:hover, .mv-card:hover {
    transform: none !important;
}
<?php endif; ?>
<?php if (($c['custom_anim_hero_3d'] ?? '1') === '0'): ?>
.hero-depth-field { display: none !important; }
<?php endif; ?>
.reveal { transition-duration: calc(0.8s / <?= $animSpeed ?>) !important; }
[data-letter-reveal] .letter-reveal {
    animation-duration: calc(0.7s / <?= $animSpeed ?>) !important;
}
<?php endif; ?>

<?= $c['custom_css'] ?>