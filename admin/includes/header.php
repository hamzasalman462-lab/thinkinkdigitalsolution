<?php
/**
 * Site Header + Navigation
 * Location: includes/header.php
 */

if (!defined('FORETHINK_APP')) {
    exit('Direct access not allowed.');
}

require_once __DIR__ . '/../admin/includes/customizer-helper.php';
$__cust = get_customizer($pdo);

$page_title       = $page_title       ?? get_setting($pdo, 'meta_default_title', 'FORETHINK AGENCY');
$page_description = $page_description ?? get_setting($pdo, 'meta_default_description', '');
$current_page     = $current_page     ?? '';

$site_name   = get_setting($pdo, 'site_name', 'FORETHINK AGENCY');
$whatsapp    = get_setting($pdo, 'whatsapp_number', '');
$phone       = get_setting($pdo, 'contact_phone', '');

$current_path = basename($_SERVER['PHP_SELF'] ?? '');
$query_string = $_SERVER['QUERY_STRING'] ?? '';
$canonical_url = SITE_URL . '/' . $current_path . ($query_string ? '?' . $query_string : '');

$og_image = !empty($__cust['custom_og_image']) ? $__cust['custom_og_image'] : SITE_URL . '/assets/images/logo.png';
$favicon = !empty($__cust['custom_favicon']) ? $__cust['custom_favicon'] : SITE_URL . '/assets/images/favicon.svg';

function nav_active($current, $key) {
    return $current === $key ? 'active' : '';
}

$nav_links = [
    ['home',      'index.php',     'bi-house-door',   'Home'],
    ['about',     'about.php',     'bi-person',       'About'],
    ['services',  'services.php',  'bi-grid',         'Services'],
    ['portfolio', 'portfolio.php', 'bi-briefcase',    'Portfolio'],
    ['pricing',   'pricing.php',   'bi-tags',         'Pricing'],
    ['blog',      'blog.php',      'bi-journal-text', 'Blog'],
    ['contact',   'contact.php',   'bi-envelope',     'Contact'],
];

$custVersion = substr(md5(serialize($__cust)), 0, 8);
$defaultMode = $__cust['custom_mode_default'] === 'light' ? 'light' : 'dark';

$pageSlug = str_replace('.php', '', $current_path);
$pageSlug = str_replace('_', '-', $pageSlug);

$pageBgClass = '';
switch ($pageSlug) {
    case 'index':           $pageBgClass = 'page-home'; break;
    case 'about':           $pageBgClass = 'page-about'; break;
    case 'services':        $pageBgClass = 'page-services'; break;
    case 'service':         $pageBgClass = 'page-service'; break;
    case 'portfolio':       $pageBgClass = 'page-portfolio'; break;
    case 'project':         $pageBgClass = 'page-project'; break;
    case 'blog':            $pageBgClass = 'page-blog'; break;
    case 'blog-post':       $pageBgClass = 'page-blog-post'; break;
    case 'pricing':         $pageBgClass = 'page-pricing'; break;
    case 'contact':         $pageBgClass = 'page-contact'; break;
    case 'book-a-call':     $pageBgClass = 'page-book-a-call'; break;
    case 'terms':           $pageBgClass = 'page-terms'; break;
    case 'privacy-policy':  $pageBgClass = 'page-privacy-policy'; break;
    case '404':             $pageBgClass = 'page-404'; break;
}

$animOff = ($__cust['custom_anim_enabled'] === '0');
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= e($defaultMode) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?></title>
    <meta name="description" content="<?= e($page_description) ?>">

    <script>
    (function() {
        var defaultMode = '<?= e($defaultMode) ?>';
        var saved = null;
        try { saved = localStorage.getItem('ft-theme'); } catch(e) {}
        var mode = saved || defaultMode;
        document.documentElement.setAttribute('data-theme', mode);
    })();
    </script>

    <link rel="canonical" href="<?= e($canonical_url) ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e($site_name) ?>">
    <meta property="og:title" content="<?= e($page_title) ?>">
    <meta property="og:description" content="<?= e($page_description) ?>">
    <meta property="og:url" content="<?= e($canonical_url) ?>">
    <meta property="og:image" content="<?= e($og_image) ?>">
    <meta property="og:locale" content="en_PK">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($page_title) ?>">
    <meta name="twitter:description" content="<?= e($page_description) ?>">
    <meta name="twitter:image" content="<?= e($og_image) ?>">

    <link rel="icon" type="image/png" href="<?= e($favicon) ?>">
    <link rel="apple-touch-icon" href="<?= e($favicon) ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <?php if (!empty($__cust['custom_font_google_url'])): ?>
        <link href="<?= e($__cust['custom_font_google_url']) ?>" rel="stylesheet">
    <?php else: ?>
        <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <?php endif; ?>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/customizer-output.php?v=<?= e($custVersion) ?>">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/hero-3d.css?v=<?= @filemtime(__DIR__ . '/../assets/css/hero-3d.css') ?>">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/magnetic-master.css?v=<?= @filemtime(__DIR__ . '/../assets/css/magnetic-master.css') ?>">

    <script src="<?= SITE_URL ?>/assets/js/main.js?v=<?= @filemtime(__DIR__ . '/../assets/js/main.js') ?>" defer></script>

    <style id="ft-mobile-menu-css">
        #ftMobileMenu, #ftMenuBackdrop { display: none; }
        @media (max-width: 768px) {
            header.nav-liquid-pill .nav-pill-items { display: none !important; }
            header.nav-liquid-pill #ftMenuBtn {
                display: flex !important; align-items: center; justify-content: center;
                width: 42px; height: 42px; flex-shrink: 0; position: relative; z-index: 3;
                cursor: pointer; -webkit-tap-highlight-color: transparent;
            }
            #ftMenuBackdrop {
                display: block; position: fixed; inset: 0; background: rgba(0, 0, 0, 0.55);
                z-index: 998; opacity: 0; visibility: hidden; transition: opacity .25s ease, visibility .25s ease;
            }
            #ftMenuBackdrop.is-open { opacity: 1; visibility: visible; }
            #ftMobileMenu {
                display: block; position: fixed; top: 82px; left: 10px; right: 10px; z-index: 1001;
                background: #13131A; border: 1px solid rgba(139, 92, 246, 0.35); border-radius: 20px;
                padding: 12px; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.8);
                max-height: calc(100vh - 100px); max-height: calc(100dvh - 100px);
                overflow-y: auto; -webkit-overflow-scrolling: touch;
                opacity: 0; visibility: hidden; transform: translateY(-12px) scale(0.98);
                transform-origin: top center; transition: opacity .25s ease, transform .25s ease, visibility .25s ease;
            }
            #ftMobileMenu.is-open { opacity: 1; visibility: visible; transform: none; }
            #ftMobileMenu ul { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 4px; }
            #ftMobileMenu li { margin: 0; padding: 0; }
            #ftMobileMenu a.ft-mm-link {
                display: flex; align-items: center; gap: 12px; padding: 14px 16px; border-radius: 12px;
                color: #F5F3FF; font-family: 'DM Sans', sans-serif; font-size: 15.5px; font-weight: 500;
                line-height: 1.3; text-decoration: none; background: transparent;
            }
            #ftMobileMenu a.ft-mm-link i { font-size: 18px; width: 22px; text-align: center; color: #8B5CF6; }
            #ftMobileMenu a.ft-mm-link:hover, #ftMobileMenu a.ft-mm-link:active, #ftMobileMenu a.ft-mm-link.is-active {
                background: rgba(139, 92, 246, 0.18); color: #FFFFFF;
            }
            #ftMobileMenu a.ft-mm-cta {
                display: flex; align-items: center; justify-content: center; gap: 8px; margin-top: 10px;
                padding: 14px 16px; border-radius: 12px; background: linear-gradient(135deg, #8B5CF6, #6D28D9);
                color: #FFFFFF; font-family: 'Space Grotesk', sans-serif; font-size: 15px; font-weight: 600; text-decoration: none;
            }
            html.ft-lock, html.ft-lock body { overflow: hidden; }
            html.ft-lock .whatsapp-float { display: none; }
        }
        
        /* FIX: Ensure hero content is always clickable above 3D background */
        .hero-content, .page-hero-inner, .service-detail-hero-inner { 
            z-index: 10 !important; 
            position: relative; 
        }
    </style>

    <style id="ft-liquid-glass-css">
        /* ===== iOS 26 LIQUID GLASS HEADER ===== */
        :root {
            --lg-tint: rgba(255, 255, 255, 0.07);
            --lg-tint-hi: rgba(255, 255, 255, 0.16);
            --lg-border: rgba(255, 255, 255, 0.22);
            --lg-edge-top: rgba(255, 255, 255, 0.55);
            --lg-edge-bottom: rgba(255, 255, 255, 0.10);
            --lg-shadow: rgba(0, 0, 0, 0.28);
            --lg-text: #FFFFFF;
            --lg-text-dim: rgba(255, 255, 255, 0.78);
            --lg-active-bg: rgba(255, 255, 255, 0.18);
        }
        [data-theme="light"] {
            --lg-tint: rgba(255, 255, 255, 0.28);
            --lg-tint-hi: rgba(255, 255, 255, 0.50);
            --lg-border: rgba(255, 255, 255, 0.65);
            --lg-edge-top: rgba(255, 255, 255, 0.95);
            --lg-edge-bottom: rgba(255, 255, 255, 0.35);
            --lg-shadow: rgba(31, 38, 135, 0.18);
            --lg-text: #14121F;
            --lg-text-dim: rgba(20, 18, 31, 0.75);
            --lg-active-bg: rgba(255, 255, 255, 0.55);
        }

        /* Header wrapper: fully transparent, NO filter here (nested backdrop-filter causes glitches) */
        header.nav-liquid-pill {
            background: transparent !important;
            border: 0 !important;
            box-shadow: none !important;
            -webkit-backdrop-filter: none !important;
            backdrop-filter: none !important;
        }

        /* The glass pill: the only element with backdrop-filter */
        header.nav-liquid-pill .nav-pill {
            position: relative;
            isolation: isolate;
            background:
                linear-gradient(135deg, var(--lg-tint-hi) 0%, var(--lg-tint) 45%, var(--lg-tint) 100%) !important;
            -webkit-backdrop-filter: blur(14px) saturate(190%) brightness(1.06);
            backdrop-filter: blur(14px) saturate(190%) brightness(1.06);
            border: 1px solid var(--lg-border) !important;
            border-radius: 999px;
            box-shadow:
                inset 0 1.5px 0 var(--lg-edge-top),
                inset 0 -1.5px 0 var(--lg-edge-bottom),
                inset 0 0 22px rgba(255, 255, 255, 0.07),
                0 10px 34px var(--lg-shadow),
                0 2px 8px rgba(0, 0, 0, 0.10) !important;
            transform: translateZ(0);
            -webkit-transform: translateZ(0);
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
            transition: box-shadow .3s ease, background .3s ease;
        }

        /* Specular highlight (top-left sheen) */
        header.nav-liquid-pill .nav-pill::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            pointer-events: none;
            z-index: -1;
            background:
                radial-gradient(120% 140% at 12% -30%, rgba(255,255,255,0.38) 0%, rgba(255,255,255,0) 48%),
                radial-gradient(90% 120% at 95% 130%, rgba(255,255,255,0.14) 0%, rgba(255,255,255,0) 55%);
            opacity: .9;
        }
        /* Soft rim light */
        header.nav-liquid-pill .nav-pill::after {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            pointer-events: none;
            z-index: -1;
            padding: 1px;
            background: linear-gradient(160deg, rgba(255,255,255,0.65), rgba(255,255,255,0) 35%, rgba(255,255,255,0) 65%, rgba(255,255,255,0.35));
            -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
            -webkit-mask-composite: xor;
            mask: linear-gradient(#000 0 0) content-box exclude, linear-gradient(#000 0 0);
        }

        /* Text / icons */
        header.nav-liquid-pill .nav-pill-brand,
        header.nav-liquid-pill .brand-text { color: var(--lg-text) !important; }
        header.nav-liquid-pill .nav-pill-link {
            color: var(--lg-text-dim) !important;
            background: transparent !important;
            border-radius: 999px;
            text-shadow: 0 1px 2px rgba(0,0,0,.18);
            transition: color .2s ease, background .2s ease, box-shadow .2s ease;
        }
        header.nav-liquid-pill .nav-pill-link:hover { color: var(--lg-text) !important; background: var(--lg-tint-hi) !important; }
        header.nav-liquid-pill .nav-pill-link.active {
            color: var(--lg-text) !important;
            background: var(--lg-active-bg) !important;
            box-shadow: inset 0 1px 0 var(--lg-edge-top), inset 0 -1px 0 var(--lg-edge-bottom), 0 2px 10px rgba(0,0,0,.12);
        }
        header.nav-liquid-pill .theme-toggle-btn,
        header.nav-liquid-pill .nav-pill-toggle {
            color: var(--lg-text) !important;
            background: var(--lg-tint) !important;
            border: 1px solid var(--lg-border) !important;
            border-radius: 999px;
            box-shadow: inset 0 1px 0 var(--lg-edge-top);
        }

        /* Fallback if backdrop-filter is unsupported */
        @supports not ((backdrop-filter: blur(1px)) or (-webkit-backdrop-filter: blur(1px))) {
            header.nav-liquid-pill .nav-pill { background: rgba(24, 22, 38, 0.82) !important; }
            [data-theme="light"] header.nav-liquid-pill .nav-pill { background: rgba(255,255,255,0.88) !important; }
        }

        @media (max-width: 768px) {
            header.nav-liquid-pill .nav-pill {
                -webkit-backdrop-filter: blur(12px) saturate(180%);
                backdrop-filter: blur(12px) saturate(180%);
            }
            /* Mobile dropdown as glass sheet */
            #ftMobileMenu {
                background: linear-gradient(145deg, rgba(255,255,255,0.20), rgba(255,255,255,0.06)) , rgba(18, 16, 30, 0.38) !important;
                -webkit-backdrop-filter: blur(24px) saturate(190%);
                backdrop-filter: blur(24px) saturate(190%);
                border: 1px solid var(--lg-border) !important;
                box-shadow: inset 0 1.5px 0 var(--lg-edge-top), inset 0 -1px 0 var(--lg-edge-bottom), 0 20px 50px rgba(0,0,0,.45) !important;
            }
            #ftMobileMenu a.ft-mm-link { color: #FFFFFF !important; }
            #ftMobileMenu a.ft-mm-link:hover,
            #ftMobileMenu a.ft-mm-link:active,
            #ftMobileMenu a.ft-mm-link.is-active {
                background: rgba(255,255,255,0.18) !important;
                box-shadow: inset 0 1px 0 rgba(255,255,255,.35);
            }
            [data-theme="light"] #ftMobileMenu {
                background: linear-gradient(145deg, rgba(255,255,255,0.75), rgba(255,255,255,0.45)) !important;
            }
            [data-theme="light"] #ftMobileMenu a.ft-mm-link { color: #14121F !important; }
            [data-theme="light"] #ftMobileMenu a.ft-mm-link:hover,
            [data-theme="light"] #ftMobileMenu a.ft-mm-link.is-active { background: rgba(255,255,255,0.7) !important; }
            #ftMenuBackdrop { background: rgba(0,0,0,0.25) !important; }
        }

        @media (prefers-reduced-transparency: reduce) {
            header.nav-liquid-pill .nav-pill { -webkit-backdrop-filter: none; backdrop-filter: none; background: rgba(24,22,38,.92) !important; }
        }
    </style>

    <style id="ft-liquid-glass-v2">
        /* ===== v2: clearer glass + header always visible ===== */
        :root, [data-theme="dark"] {
            --lg-tint: rgba(255, 255, 255, 0.025);
            --lg-tint-hi: rgba(255, 255, 255, 0.075);
            --lg-border: rgba(255, 255, 255, 0.20);
            --lg-edge-top: rgba(255, 255, 255, 0.50);
            --lg-edge-bottom: rgba(255, 255, 255, 0.08);
            --lg-shadow: rgba(0, 0, 0, 0.22);
            --lg-active-bg: rgba(255, 255, 255, 0.14);
        }
        [data-theme="light"] {
            --lg-tint: rgba(255, 255, 255, 0.18);
            --lg-tint-hi: rgba(255, 255, 255, 0.38);
            --lg-border: rgba(255, 255, 255, 0.70);
            --lg-edge-top: rgba(255, 255, 255, 0.95);
            --lg-edge-bottom: rgba(255, 255, 255, 0.35);
            --lg-shadow: rgba(31, 38, 135, 0.14);
            --lg-active-bg: rgba(255, 255, 255, 0.55);
        }

        /* ID selector = beats the older style.css rules */
        html body header.nav-liquid-pill #navPill {
            background: linear-gradient(135deg, var(--lg-tint-hi) 0%, var(--lg-tint) 50%, var(--lg-tint) 100%) !important;
            -webkit-backdrop-filter: blur(4px) saturate(180%) !important;
            backdrop-filter: blur(4px) saturate(180%) !important;
            border: 1px solid var(--lg-border) !important;
            box-shadow:
                inset 0 1.5px 0 var(--lg-edge-top),
                inset 0 -1.5px 0 var(--lg-edge-bottom),
                inset 0 0 18px rgba(255, 255, 255, 0.04),
                0 8px 28px var(--lg-shadow) !important;
            filter: none !important;
        }
        html body header.nav-liquid-pill #navPill::before {
            background:
                radial-gradient(120% 140% at 12% -30%, rgba(255,255,255,0.22) 0%, rgba(255,255,255,0) 48%),
                radial-gradient(90% 120% at 95% 130%, rgba(255,255,255,0.08) 0%, rgba(255,255,255,0) 55%) !important;
            border: 0 !important;
            box-shadow: none !important;
        }
        html body header.nav-liquid-pill #navPill .nav-pill-link { background: transparent !important; box-shadow: none !important; }
        html body header.nav-liquid-pill #navPill .nav-pill-link:hover { background: var(--lg-tint-hi) !important; }
        html body header.nav-liquid-pill #navPill .nav-pill-link.active {
            background: var(--lg-active-bg) !important;
            box-shadow: inset 0 1px 0 var(--lg-edge-top), inset 0 -1px 0 var(--lg-edge-bottom) !important;
        }

        /* Header stays fixed in place: no hide on scroll.
           NOTE: keep the horizontal centering (left:50% + translateX(-50%)) from the original layout. */
        html body header.nav-liquid-pill {
            transform: translateX(-50%) !important;
            translate: none !important;
            opacity: 1 !important;
            visibility: visible !important;
            pointer-events: auto !important;
            animation: none !important;
            transition: none !important;
        }
        html body header.nav-liquid-pill #navPill {
            transform: translateZ(0) !important;
            translate: none !important;
            opacity: 1 !important;
            visibility: visible !important;
            animation: none !important;
        }

        /* Remove inner glass/blur on the logo (nested blur = glitch) and stray decorative lines */
        html body header.nav-liquid-pill .nav-pill-brand {
            background: transparent !important;
            border: 0 !important;
            box-shadow: none !important;
            -webkit-backdrop-filter: none !important;
            backdrop-filter: none !important;
        }
        html body header.nav-liquid-pill .nav-pill-brand::before,
        html body header.nav-liquid-pill .nav-pill-brand::after,
        html body header.nav-liquid-pill .nav-pill-items::before,
        html body header.nav-liquid-pill .nav-pill-items::after {
            display: none !important;
        }
        html body header.nav-liquid-pill .nav-pill-items,
        html body header.nav-liquid-pill .nav-pill-items li {
            background: transparent !important;
            -webkit-backdrop-filter: none !important;
            backdrop-filter: none !important;
            box-shadow: none !important;
        }

        /* Remove all decorative lines/layers inside the header */
        html body header.nav-liquid-pill #navPill::before,
        html body header.nav-liquid-pill #navPill::after,
        html body header.nav-liquid-pill .nav-pill::before,
        html body header.nav-liquid-pill .nav-pill::after,
        html body header.nav-liquid-pill hr,
        html body header.nav-liquid-pill #navPill > [class*="line"],
        html body header.nav-liquid-pill #navPill > [class*="divider"],
        html body header.nav-liquid-pill #navPill > [class*="glow"],
        html body header.nav-liquid-pill #navPill > [class*="shine"],
        html body header.nav-liquid-pill #navPill > [class*="sheen"],
        html body header.nav-liquid-pill #navPill > [class*="specular"],
        html body header.nav-liquid-pill #navPill > [class*="glass"] {
            display: none !important;
            content: none !important;
        }
        /* Sheen moved into the pill background so no extra layer is needed */
        html body header.nav-liquid-pill #navPill {
            background:
                radial-gradient(120% 140% at 12% -30%, rgba(255,255,255,0.14) 0%, rgba(255,255,255,0) 48%),
                linear-gradient(135deg, var(--lg-tint-hi) 0%, var(--lg-tint) 50%, var(--lg-tint) 100%) !important;
            box-shadow: 0 8px 28px var(--lg-shadow) !important;
        }
        html body header.nav-liquid-pill #navPill .nav-pill-link.active {
            box-shadow: none !important;
        }
    </style>

    <style id="ft-liquid-glass-dark">
        /* ===== v4: clear liquid glass (iOS-style), no colored outline ===== */
        html[data-theme] {
            --lg-text: #FFFFFF;
            --lg-text-dim: rgba(255, 255, 255, 0.82);
            --lg-active-bg: rgba(255, 255, 255, 0.09);
            --lg-tint: rgba(255, 255, 255, 0.015);
            --lg-tint-hi: rgba(255, 255, 255, 0.05);
        }
        html[data-theme] body header.nav-liquid-pill #navPill {
            background:
                radial-gradient(130% 160% at 10% -40%, rgba(255,255,255,0.07) 0%, rgba(255,255,255,0) 50%),
                radial-gradient(100% 140% at 100% 140%, rgba(255,255,255,0.03) 0%, rgba(255,255,255,0) 55%),
                rgba(10, 8, 20, 0.02) !important;
            -webkit-backdrop-filter: blur(5px) saturate(150%) !important;
            backdrop-filter: blur(5px) saturate(150%) !important;
            border: 1px solid rgba(255, 255, 255, 0.07) !important;
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.20),
                inset 0 -1px 0 rgba(255, 255, 255, 0.04),
                0 8px 24px rgba(0, 0, 0, 0.12) !important;
        }
        html[data-theme] body header.nav-liquid-pill #navPill .nav-pill-link {
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.6);
        }
        html[data-theme] body header.nav-liquid-pill #navPill .nav-pill-link:hover {
            background: rgba(255, 255, 255, 0.08) !important;
        }
        html[data-theme] body header.nav-liquid-pill #navPill .nav-pill-link.active {
            background: var(--lg-active-bg) !important;
            color: #FFFFFF !important;
            border-color: transparent !important;
            outline: none !important;
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.30),
                inset 0 -1px 0 rgba(255, 255, 255, 0.06) !important;
        }
        @media (max-width: 768px) {
            html[data-theme] #ftMobileMenu {
                background:
                    linear-gradient(145deg, rgba(255,255,255,0.12), rgba(255,255,255,0.03)),
                    rgba(10, 8, 20, 0.30) !important;
                -webkit-backdrop-filter: blur(18px) saturate(170%);
                backdrop-filter: blur(18px) saturate(170%);
                border: 1px solid rgba(255, 255, 255, 0.12) !important;
                box-shadow: inset 0 1px 0 rgba(255,255,255,0.25), 0 20px 50px rgba(0,0,0,.40) !important;
            }
            html[data-theme] #ftMobileMenu a.ft-mm-link { color: #FFFFFF !important; }
            html[data-theme] #ftMobileMenu a.ft-mm-link:hover,
            html[data-theme] #ftMobileMenu a.ft-mm-link.is-active { background: rgba(255, 255, 255, 0.14) !important; }
        }
    </style>

    <style id="ft-hero-edge-fix">
        /* No hard line at the bottom of heroes */
        .hero, .page-hero, .about-hero, .blog-hero, .portfolio-hero, .services-hero, .service-detail-hero {
            border-top: 0 !important;
            border-bottom: 0 !important;
            box-shadow: none !important;
        }

        /* Full-width page: no stray right-side gap next to the scrollbar */
        html { width: 100%; margin: 0; padding: 0; background: #0a0a0a; scrollbar-gutter: auto; }
        body { width: 100% !important; max-width: 100% !important; margin: 0 !important; padding-right: 0 !important; background-color: #0a0a0a; }
        .hero, .page-hero, .about-hero, .blog-hero, .portfolio-hero, .services-hero, .service-detail-hero {
            width: 100%; max-width: none; margin-left: 0; margin-right: 0;
        }
        .hero canvas, .page-hero canvas, .about-hero canvas, canvas#bg-canvas, body > canvas {
            max-width: none; width: 100% !important;
        }

        /* Fixed fade at the top and bottom of the screen: content fades out as it scrolls under the edge */
        .ft-edge-fade {
            position: fixed;
            left: 0; right: 0;
            z-index: 50;              /* above page content, below the navbar and WhatsApp button */
            pointer-events: none;
        }
        .ft-edge-top {
            top: 0;
            height: 150px;            /* top fade height */
            background: linear-gradient(to bottom, rgba(10,10,10,1) 0%, rgba(10,10,10,.85) 35%, rgba(10,10,10,0) 100%);
        }
        .ft-edge-bottom {
            bottom: 0;
            height: 100px;            /* bottom fade height */
            background: linear-gradient(to top, rgba(10,10,10,1) 0%, rgba(10,10,10,.8) 35%, rgba(10,10,10,0) 100%);
        }
        @media (max-width: 768px) {
            .ft-edge-top { height: 110px; }
            .ft-edge-bottom { height: 70px; }
        }
    </style>

    <style id="ft-pill-indicator">
        /* ===== Sliding liquid-glass pill behind the nav links (desktop) ===== */
        html body header.nav-liquid-pill #navPill .nav-pill-items { position: relative; }
        html body header.nav-liquid-pill #navPill .nav-pill-items .nav-pill-link { position: relative; z-index: 1; }

        .ft-pill-ind {
            position: absolute; left: 0; top: 0;
            width: 0; height: 0;
            border-radius: 999px;
            pointer-events: none;
            z-index: 0;
            opacity: 0;
            background:
                radial-gradient(120% 140% at 15% -20%, rgba(255,255,255,.45) 0%, rgba(255,255,255,0) 55%),
                linear-gradient(135deg, rgba(255,255,255,.26) 0%, rgba(255,255,255,.07) 55%, rgba(255,255,255,.16) 100%);
            box-shadow:
                inset 0 1.5px 1px rgba(255,255,255,.65),
                inset 0 -1.5px 1px rgba(255,255,255,.16),
                inset 0 0 16px rgba(255,255,255,.12),
                0 8px 22px rgba(0,0,0,.35),
                0 0 0 1px rgba(255,255,255,.10);
            transition:
                translate .55s cubic-bezier(.3, 1.45, .5, 1),
                width     .55s cubic-bezier(.3, 1.45, .5, 1),
                height    .55s cubic-bezier(.3, 1.45, .5, 1),
                opacity   .25s ease,
                scale     .25s ease;
            will-change: translate, width, height;
        }
        .ft-pill-ind::before {            /* top specular shine */
            content: ""; position: absolute; inset: 1px; border-radius: inherit;
            background: linear-gradient(to bottom, rgba(255,255,255,.38), rgba(255,255,255,0) 48%);
            opacity: .75;
        }
        .ft-pill-ind.no-trans { transition: none !important; }
        .ft-pill-ind.is-pressed { scale: 1.12 1.12; }

        /* When the glass pill is active, the links themselves stay flat */
        html[data-theme] body header.nav-liquid-pill #navPill .nav-pill-items.has-ind .nav-pill-link,
        html[data-theme] body header.nav-liquid-pill #navPill .nav-pill-items.has-ind .nav-pill-link:hover,
        html[data-theme] body header.nav-liquid-pill #navPill .nav-pill-items.has-ind .nav-pill-link.active {
            background: transparent !important;
            box-shadow: none !important;
            border-color: transparent !important;
        }
        html[data-theme] body header.nav-liquid-pill #navPill .nav-pill-items.has-ind .nav-pill-link:hover,
        html[data-theme] body header.nav-liquid-pill #navPill .nav-pill-items.has-ind .nav-pill-link.active {
            color: #FFFFFF !important;
        }

        /* drag mode: JS moves the pill every frame, so only size/opacity are eased */
        .ft-pill-ind.is-dragging { transition: width .22s ease, height .22s ease, opacity .25s ease !important; }
        html body header.nav-liquid-pill #navPill .nav-pill-items {
            user-select: none; -webkit-user-select: none; touch-action: none; cursor: grab;
        }
        html body header.nav-liquid-pill #navPill .nav-pill-items:active { cursor: grabbing; }
        html[data-theme] body header.nav-liquid-pill #navPill .nav-pill-items.has-ind .nav-pill-link.ft-near { color: #FFFFFF !important; }

        @media (max-width: 768px) { .ft-pill-ind { display: none; } }
        /* Mobile: hide the round Book a Call icon in the navbar (the menu already has the button) */
        @media (max-width: 768px) {
            html body header.nav-liquid-pill #navPill .nav-pill-cta { display: none !important; }
        }
        @media (prefers-reduced-motion: reduce) { .ft-pill-ind { transition: opacity .2s ease; } }
    </style>

    <?php if (trim((string)($__cust['custom_css'] ?? '')) !== ''): ?>
    <style id="cz-custom-css"><?= str_ireplace('</style', '<\/style', (string)$__cust['custom_css']) ?></style>
    <?php endif; ?>

    <?= $__cust['custom_head_html'] ?? '' ?>
</head>
<body class="theme-dark <?= e($pageBgClass) ?>"<?= $animOff ? ' data-anim="off"' : '' ?>>
<div class="ft-edge-fade ft-edge-top" aria-hidden="true"></div>
<div class="ft-edge-fade ft-edge-bottom" aria-hidden="true"></div>

<header class="nav-liquid-pill" id="siteNavbar">
    <nav class="nav-pill" id="navPill">

        <a href="<?= SITE_URL ?>/index.php" class="nav-pill-brand">
            <?php if (in_array($__cust['custom_logo_type'], ['image','both'], true) && !empty($__cust['custom_logo_image'])): ?>
                <img src="<?= e($__cust['custom_logo_image']) ?>" alt="Logo" style="height: <?= (int)$__cust['custom_logo_size'] ?>px; width:auto; display:block;">
            <?php else: ?>
                <span class="brand-mark">F</span>
            <?php endif; ?>
            <?php if (in_array($__cust['custom_logo_type'], ['text','both'], true)): ?>
                <span class="brand-text"><?= e($__cust['custom_logo_text'] ?: $site_name) ?></span>
            <?php endif; ?>
        </a>

        <ul class="nav-pill-items" id="navMain">
            <span class="ft-pill-ind" aria-hidden="true"></span>
            <?php foreach ($nav_links as $l): ?>
                <li><a href="<?= SITE_URL ?>/<?= $l[1] ?>" class="nav-pill-link <?= nav_active($current_page, $l[0]) ?>"><i class="bi <?= $l[2] ?>"></i><span><?= $l[3] ?></span></a></li>
            <?php endforeach; ?>
        </ul>

        <?php if ($__cust['custom_mode_toggle'] === '1'): ?>
            <button type="button" class="theme-toggle-btn" id="themeToggle" aria-label="Toggle theme" title="Toggle light/dark mode">
                <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
            </button>
        <?php endif; ?>

        <a href="<?= SITE_URL ?>/book-a-call.php" class="nav-pill-cta">
            <i class="bi bi-calendar-check"></i>
            <span>Book a Call</span>
        </a>

        <button type="button" class="nav-pill-toggle" id="ftMenuBtn" aria-label="Open menu" aria-expanded="false" aria-controls="ftMobileMenu">
            <i class="bi bi-list"></i>
        </button>

    </nav>
</header>

<div id="ftMenuBackdrop" aria-hidden="true"></div>
<div id="ftMobileMenu" role="dialog" aria-label="Site menu" aria-hidden="true">
    <ul>
        <?php foreach ($nav_links as $l): ?>
            <li>
                <a href="<?= SITE_URL ?>/<?= $l[1] ?>" class="ft-mm-link <?= $current_page === $l[0] ? 'is-active' : '' ?>">
                    <i class="bi <?= $l[2] ?>"></i><span><?= $l[3] ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
    <a href="<?= SITE_URL ?>/book-a-call.php" class="ft-mm-cta">
        <i class="bi bi-calendar-check"></i> Book a Free Call
    </a>
</div>

<script>
(function () {
    var btn  = document.getElementById('ftMenuBtn');
    var menu = document.getElementById('ftMobileMenu');
    var bd   = document.getElementById('ftMenuBackdrop');
    if (!btn || !menu || !bd) return;
    var root = document.documentElement;

    function setOpen(open) {
        menu.classList.toggle('is-open', open);
        bd.classList.toggle('is-open', open);
        root.classList.toggle('ft-lock', open);
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        btn.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
        menu.setAttribute('aria-hidden', open ? 'false' : 'true');
        var icon = btn.querySelector('i');
        if (icon) icon.className = open ? 'bi bi-x-lg' : 'bi bi-list';
    }

    btn.addEventListener('click', function (e) {
        e.preventDefault(); e.stopPropagation();
        setOpen(!menu.classList.contains('is-open'));
    });
    bd.addEventListener('click', function () { setOpen(false); });
    menu.addEventListener('click', function (e) {
        if (e.target.closest('a')) setOpen(false);
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') setOpen(false);
    });
    window.addEventListener('resize', function () {
        if (window.innerWidth > 768) setOpen(false);
    });
})();
</script>

<script>
/* Keep header constant: undo any scroll hide/show logic from main.js */
(function () {
    var els = [document.getElementById('siteNavbar'), document.getElementById('navPill')];
    var bad = /(^|[-_])(hide|hidden|hiding|unpinned|up|away|collapsed|offscreen)($|[-_])/i;
    var busy = false;
    function fix(el) {
        if (!el) return;
        Array.prototype.slice.call(el.classList).forEach(function (c) {
            if (bad.test(c)) el.classList.remove(c);
        });
        ['transform', 'translate', 'opacity', 'visibility', 'top'].forEach(function (p) {
            if (el.style[p] && p !== 'top') el.style.removeProperty(p);
        });
    }
    function run() {
        if (busy) return; busy = true;
        els.forEach(fix);
        busy = false;
    }
    run();
    var mo = new MutationObserver(run);
    els.forEach(function (el) {
        if (el) mo.observe(el, { attributes: true, attributeFilter: ['class', 'style'] });
    });
})();
</script>

<script>
/* Liquid-glass nav pill: slides to links, and can be dragged with mouse / finger */
(function () {
    var ul = document.getElementById('navMain');
    if (!ul) return;
    var ind = ul.querySelector('.ft-pill-ind');
    var links = Array.prototype.slice.call(ul.querySelectorAll('.nav-pill-link'));
    if (!ind || !links.length) return;

    ul.classList.add('has-ind');
    links.forEach(function (a) { a.setAttribute('draggable', 'false'); });

    var active = ul.querySelector('.nav-pill-link.active');
    var current = null;
    var down = null;          /* pointer is pressed */
    var drag = null;          /* pointer is being dragged */
    var suppressClick = false;

    function place(link, animate) {
        if (!link) { ind.style.opacity = '0'; current = null; return; }
        var u = ul.getBoundingClientRect();
        var r = link.getBoundingClientRect();
        if (!r.width) return;
        var jump = !animate || !current;
        var moved = current && current !== link;

        if (jump) ind.classList.add('no-trans');
        ind.style.width  = r.width + 'px';
        ind.style.height = r.height + 'px';
        ind.style.translate = (r.left - u.left) + 'px ' + (r.top - u.top) + 'px';
        ind.style.opacity = '1';
        if (jump) { void ind.offsetWidth; ind.classList.remove('no-trans'); }

        if (moved && ind.animate) {
            ind.animate(
                [{ scale: '1 1' }, { scale: '1.14 0.88', offset: 0.4 }, { scale: '1 1' }],
                { duration: 480, easing: 'ease-out' }
            );
        }
        current = link;
    }

    function measure() {
        var u = ul.getBoundingClientRect();
        return links.map(function (a) {
            var r = a.getBoundingClientRect();
            return { link: a, left: r.left - u.left, top: r.top - u.top, w: r.width, h: r.height,
                     cx: r.left - u.left + r.width / 2 };
        });
    }
    function nearestTo(items, x) {
        var best = items[0], d = Infinity;
        items.forEach(function (it) {
            var k = Math.abs(it.cx - x);
            if (k < d) { d = k; best = it; }
        });
        return best;
    }
    function markNear(link) {
        links.forEach(function (a) { a.classList.toggle('ft-near', a === link); });
    }

    /* smooth follow + stretch while dragging */
    function loop() {
        if (!drag) return;
        var dx = drag.tx - drag.x;
        drag.x += dx * 0.32;
        var s = Math.min(Math.abs(dx) / 60, 0.22);
        ind.style.translate = drag.x + 'px ' + drag.y + 'px';
        ind.style.scale = (1.1 + s) + ' ' + (1.1 - s * 0.7);
        requestAnimationFrame(loop);
    }

    /* hover: slide to link */
    links.forEach(function (a) {
        a.addEventListener('mouseenter', function () { if (!down && !drag) place(a, true); });
        a.addEventListener('focus',      function () { if (!down && !drag) place(a, true); });
        a.addEventListener('pointerdown', function () { ind.classList.add('is-pressed'); });
    });
    ul.addEventListener('mouseleave', function () { if (!drag && !down) place(active, true); });

    /* press + drag */
    ul.addEventListener('pointerdown', function (e) {
        if (e.button !== 0) return;
        down = { id: e.pointerId, x0: e.clientX };
    });

    ul.addEventListener('pointermove', function (e) {
        if (!down || e.pointerId !== down.id) return;
        var u = ul.getBoundingClientRect();
        var px = e.clientX - u.left;

        if (!drag) {
            if (Math.abs(e.clientX - down.x0) < 6) return;
            var items = measure();
            var start = null;
            items.forEach(function (it) { if (it.link === current) start = it; });
            start = start || nearestTo(items, px);
            drag = { items: items, near: start, x: start.left, tx: start.left, y: start.top, id: e.pointerId };
            try { ul.setPointerCapture(e.pointerId); } catch (err) {}
            ind.classList.add('is-dragging');
            ind.style.opacity = '1';
            ind.style.width  = start.w + 'px';
            ind.style.height = start.h + 'px';
            ind.style.translate = start.left + 'px ' + start.top + 'px';
            requestAnimationFrame(loop);
        }

        var near = nearestTo(drag.items, px);
        if (near !== drag.near) {
            drag.near = near;
            ind.style.width  = near.w + 'px';
            ind.style.height = near.h + 'px';
        }
        markNear(near.link);
        var first = drag.items[0];
        var last  = drag.items[drag.items.length - 1];
        var minX = first.left;
        var maxX = last.left + last.w - near.w;
        drag.tx = Math.max(minX, Math.min(maxX, px - near.w / 2));
        drag.y  = near.top;
    });

    function release(e) {
        if (!down || e.pointerId !== down.id) return;
        down = null;
        ind.classList.remove('is-pressed');
        if (!drag) return;

        var target = drag.near.link;
        drag = null;
        suppressClick = true;
        setTimeout(function () { suppressClick = false; }, 80);
        markNear(null);
        ind.classList.remove('is-dragging');
        ind.style.scale = '';
        try { ul.releasePointerCapture(e.pointerId); } catch (err) {}

        place(target, true);     /* snap with the spring animation */
        if (target !== active && target.href) {
            setTimeout(function () { window.location.href = target.href; }, 360);
        }
    }
    ul.addEventListener('pointerup', release);
    ul.addEventListener('pointercancel', release);
    document.addEventListener('pointerup', function () { ind.classList.remove('is-pressed'); });

    /* a drag must not also count as a click on a link */
    ul.addEventListener('click', function (e) {
        if (suppressClick) { e.preventDefault(); e.stopPropagation(); }
    }, true);

    function reset() { if (!drag) place(active, false); }
    window.addEventListener('resize', reset);
    window.addEventListener('load', reset);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(reset);
    requestAnimationFrame(reset);
})();
</script>