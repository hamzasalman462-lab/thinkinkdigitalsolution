<?php
/**
 * Customizer Page
 * Location: admin/customizer.php
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

// The helper and save handler refuse to run unless this is defined
if (!defined('FORETHINK_APP')) {
    define('FORETHINK_APP', true);
}

if (!is_admin_logged_in()) {
    header('Location: ' . ADMIN_URL . '/login.php');
    exit;
}

require_once __DIR__ . '/includes/customizer-helper.php';
require_once __DIR__ . '/includes/customizer-save.php';

// Set to false if your header/footer includes break this page
$USE_PANEL_LAYOUT = true;

// ---------- Handle save (then redirect so a refresh doesn't re-submit) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $saveErrors = handle_customizer_save($pdo);
    $_SESSION['cz_errors'] = $saveErrors;
    header('Location: ' . ADMIN_URL . '/customizer.php?saved=1');
    exit;
}

$flashErrors = $_SESSION['cz_errors'] ?? [];
unset($_SESSION['cz_errors']);
$justSaved = isset($_GET['saved']);

$c = get_customizer($pdo);

// Normalize favicon URL so relative paths never break on nested admin routes
$rawFavicon = trim((string)($c['custom_favicon'] ?? ''));
if ($rawFavicon !== '') {
    if (preg_match('#^(https?://|/)#i', $rawFavicon)) {
        $tabIconUrl = $rawFavicon;
    } else {
        $tabIconUrl = rtrim((string)SITE_URL, '/') . '/' . ltrim($rawFavicon, '/');
    }
} else {
    $tabIconUrl = rtrim((string)SITE_URL, '/') . '/assets/img/favicon.ico';
}

// ---------- Field helpers ----------
function cz_text(array $c, string $key, string $label, string $type = 'text', string $attrs = ''): void
{
    echo '<div class="cz-field"><label for="' . e($key) . '">' . e($label) . '</label>';
    echo '<input type="' . e($type) . '" id="' . e($key) . '" name="' . e($key) . '" value="' . e($c[$key] ?? '') . '" ' . $attrs . '></div>';
}

function cz_color(array $c, string $key, string $label): void
{
    echo '<div class="cz-field cz-color"><label for="' . e($key) . '">' . e($label) . '</label>';
    echo '<input type="color" id="' . e($key) . '" name="' . e($key) . '" value="' . e($c[$key] ?? '#000000') . '"></div>';
}

function cz_select(array $c, string $key, string $label, array $options): void
{
    echo '<div class="cz-field"><label for="' . e($key) . '">' . e($label) . '</label><select id="' . e($key) . '" name="' . e($key) . '">';
    foreach ($options as $val => $text) {
        $sel = ((string)($c[$key] ?? '') === (string)$val) ? ' selected' : '';
        echo '<option value="' . e((string)$val) . '"' . $sel . '>' . e($text) . '</option>';
    }
    echo '</select></div>';
}

function cz_check(array $c, string $key, string $label): void
{
    $checked = !empty($c[$key]) && $c[$key] !== '0' ? ' checked' : '';
    echo '<label class="cz-check"><input type="checkbox" name="' . e($key) . '" value="1"' . $checked . '> ' . e($label) . '</label>';
}

function cz_image(array $c, string $key, string $label): void
{
    $val = $c[$key] ?? '';
    echo '<div class="cz-field"><label>' . e($label) . '</label>';
    if ($val) {
        echo '<div class="cz-prev"><img src="' . e($val) . '" alt=""></div>';
        echo '<label class="cz-check"><input type="checkbox" name="' . e($key) . '_remove" value="1"> Remove current image</label>';
    }
    echo '<input type="file" name="' . e($key) . '" accept="image/*"></div>';
}

$pageBackgrounds = [
    'custom_bg_page_about'          => 'About page',
    'custom_bg_page_services'       => 'Services page',
    'custom_bg_page_service_detail' => 'Service detail page',
    'custom_bg_page_portfolio'      => 'Portfolio page',
    'custom_bg_page_project'        => 'Portfolio project page',
    'custom_bg_page_blog'           => 'Blog page',
    'custom_bg_page_blog_post'      => 'Blog post page',
    'custom_bg_page_pricing'        => 'Pricing page',
    'custom_bg_page_contact'        => 'Contact page',
    'custom_bg_page_book_call'      => 'Book a call page',
    'custom_bg_page_terms'          => 'Terms page',
    'custom_bg_page_privacy_policy' => 'Privacy policy page',
];

// ---------- Layout ----------
$page_title = $pageTitle = 'Customizer';
$headerFile = __DIR__ . '/includes/header.php';
$footerFile = __DIR__ . '/includes/footer.php';
$useLayout  = $USE_PANEL_LAYOUT && is_file($headerFile) && is_file($footerFile);

if ($useLayout) {
    require $headerFile;
} else {
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customizer — Admin</title>
    <link rel="icon" href="<?= e($tabIconUrl) ?>">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/admin.css">
    <meta name="robots" content="noindex, nofollow">
</head>
<body class="admin-body" style="padding:24px;">
<p><a href="<?= ADMIN_URL ?>/index.php" style="color:#8B5CF6;">&larr; Back to dashboard</a></p>
<?php } ?>

<link rel="icon" href="<?= e($tabIconUrl) ?>">

<style>
.cz-wrap{max-width:980px;margin:0 auto;color:#F5F3FF}
.cz-wrap h1{margin:0 0 6px}
.cz-tabs{display:flex;flex-wrap:wrap;gap:6px;margin:20px 0;border-bottom:1px solid rgba(139,92,246,.3);padding-bottom:10px}
.cz-tab{background:#13131A;color:#B4B4C4;border:1px solid rgba(139,92,246,.25);padding:9px 16px;border-radius:8px;cursor:pointer;font-size:14px}
.cz-tab.active{background:#8B5CF6;color:#fff;border-color:#8B5CF6}
.cz-panel{display:none;background:#13131A;border:1px solid rgba(139,92,246,.25);border-radius:12px;padding:22px}
.cz-panel.active{display:block}
.cz-panel h3{margin:22px 0 10px;color:#C4B5FD;font-size:15px}
.cz-panel h3:first-child{margin-top:0}
.cz-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:16px}
.cz-field label{display:block;font-size:13px;margin-bottom:6px;color:#B4B4C4}
.cz-field input[type=text],.cz-field input[type=number],.cz-field input[type=url],.cz-field select,.cz-field textarea{
    width:100%;padding:10px 12px;border-radius:8px;border:1px solid #2f2f40;background:#0a0a0f;color:#fff;box-sizing:border-box;font-family:inherit}
.cz-field textarea{min-height:160px;font-family:Consolas,monospace;font-size:13px}
.cz-field input[type=file]{color:#B4B4C4;font-size:13px}
.cz-color input{width:100%;height:42px;border:1px solid #2f2f40;border-radius:8px;background:#0a0a0f;padding:3px}
.cz-check{display:flex;align-items:center;gap:8px;font-size:14px;color:#F5F3FF;margin:8px 0;cursor:pointer}
.cz-prev img{max-width:200px;max-height:90px;border-radius:8px;border:1px solid #2f2f40;margin-bottom:6px;background:#000}
.cz-presets{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:8px}
.cz-preset{border:2px solid transparent;border-radius:10px;padding:8px 14px;background:#0a0a0f;color:#fff;cursor:pointer;display:flex;align-items:center;gap:8px;font-size:13px}
.cz-preset.active{border-color:#fff}
.cz-dot{width:16px;height:16px;border-radius:50%;display:inline-block}
.cz-save{position:sticky;bottom:0;background:#0A0A0A;padding:14px 0;margin-top:20px;border-top:1px solid rgba(139,92,246,.3)}
.cz-btn{background:#8B5CF6;color:#fff;border:0;padding:13px 30px;border-radius:10px;font-size:15px;font-weight:600;cursor:pointer}
.cz-btn:hover{background:#7c3aed}
.cz-msg{padding:12px 16px;border-radius:8px;margin-bottom:10px;font-size:14px}
.cz-ok{background:rgba(34,197,94,.12);border:1px solid rgba(34,197,94,.4);color:#86EFAC}
.cz-err{background:rgba(239,68,68,.12);border:1px solid rgba(239,68,68,.4);color:#FCA5A5}
.cz-hint{font-size:12px;color:#6B6B7B;margin-top:4px}
</style>

<div class="cz-wrap">
    <h1>Customizer</h1>
    <p style="color:#B4B4C4;margin:0;">Change logo, colors, fonts, backgrounds, animations and custom code for your whole website.</p>

    <?php if ($justSaved && empty($flashErrors)): ?>
        <div class="cz-msg cz-ok" style="margin-top:16px;">Saved. Refresh your website to see the changes.</div>
    <?php endif; ?>
    <?php foreach ($flashErrors as $err): ?>
        <div class="cz-msg cz-err" style="margin-top:10px;"><?= e($err) ?></div>
    <?php endforeach; ?>

    <form method="post" action="<?= ADMIN_URL ?>/customizer.php" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="custom_active_preset" id="custom_active_preset" value="<?= e($c['custom_active_preset']) ?>">

        <div class="cz-tabs">
            <button type="button" class="cz-tab active" data-tab="brand">Branding</button>
            <button type="button" class="cz-tab" data-tab="fonts">Typography</button>
            <button type="button" class="cz-tab" data-tab="backgrounds">Backgrounds</button>
            <button type="button" class="cz-tab" data-tab="anim">Animations</button>
            <button type="button" class="cz-tab" data-tab="code">Custom Code</button>
        </div>

        <!-- BRANDING -->
        <div class="cz-panel active" id="tab-brand">
            <h3>Logo</h3>
            <div class="cz-grid">
                <?php cz_select($c, 'custom_logo_type', 'Logo type', ['text' => 'Text only', 'image' => 'Image only', 'both' => 'Image + text']); ?>
                <?php cz_text($c, 'custom_logo_text', 'Logo text'); ?>
                <?php cz_text($c, 'custom_logo_size', 'Logo size (px)', 'number', 'min="16" max="200"'); ?>
                <?php cz_image($c, 'custom_logo_image', 'Logo image'); ?>
            </div>
            <h3>Icons &amp; sharing</h3>
            <div class="cz-grid">
                <?php cz_image($c, 'custom_favicon', 'Favicon'); ?>
                <?php cz_image($c, 'custom_og_image', 'Social share image (OG)'); ?>
            </div>
        </div>

        <!-- TYPOGRAPHY -->
        <div class="cz-panel" id="tab-fonts">
            <div class="cz-grid">
                <?php cz_text($c, 'custom_font_heading', 'Heading font name'); ?>
                <?php cz_text($c, 'custom_font_body', 'Body font name'); ?>
                <?php cz_text($c, 'custom_font_base_size', 'Base font size (px)', 'number', 'min="12" max="24"'); ?>
                <?php cz_select($c, 'custom_font_heading_weight', 'Heading weight', [
                    '300' => 'Light (300)', '400' => 'Regular (400)', '500' => 'Medium (500)', '600' => 'Semi-bold (600)',
                    '700' => 'Bold (700)', '800' => 'Extra bold (800)', '900' => 'Black (900)',
                ]); ?>
            </div>
            <div class="cz-field" style="margin-top:16px;">
                <label for="custom_font_google_url">Google Fonts URL</label>
                <input type="url" id="custom_font_google_url" name="custom_font_google_url" value="<?= e($c['custom_font_google_url']) ?>">
                <div class="cz-hint">Must start with https://fonts.googleapis.com/. Include both fonts, weights 400&ndash;700.</div>
            </div>
        </div>

        <!-- BACKGROUNDS -->
        <div class="cz-panel" id="tab-backgrounds">
            <h3>Hero</h3>
            <div class="cz-grid">
                <?php cz_image($c, 'custom_bg_hero', 'Hero background'); ?>
                <?php cz_text($c, 'custom_bg_hero_overlay', 'Hero overlay darkness (0 to 0.95)', 'number', 'min="0" max="0.95" step="0.05"'); ?>
            </div>
            <h3>Call to action section</h3>
            <div class="cz-grid">
                <?php cz_image($c, 'custom_bg_cta', 'CTA background'); ?>
                <?php cz_text($c, 'custom_bg_cta_overlay', 'CTA overlay darkness', 'number', 'min="0" max="0.95" step="0.05"'); ?>
            </div>
            <h3>Footer</h3>
            <div class="cz-grid">
                <?php cz_image($c, 'custom_bg_footer', 'Footer background'); ?>
                <?php cz_text($c, 'custom_bg_footer_overlay', 'Footer overlay darkness', 'number', 'min="0" max="0.95" step="0.05"'); ?>
            </div>
            <h3>Page headers</h3>
            <div class="cz-grid">
                <?php foreach ($pageBackgrounds as $key => $label) { cz_image($c, $key, $label); } ?>
            </div>
            <h3>Admin panel</h3>
            <div class="cz-grid">
                <?php cz_image($c, 'custom_bg_admin_sidebar', 'Admin sidebar background'); ?>
                <?php cz_image($c, 'custom_bg_admin_topbar', 'Admin top bar background'); ?>
            </div>
        </div>

        <!-- ANIMATIONS -->
        <div class="cz-panel" id="tab-anim">
            <?php cz_check($c, 'custom_anim_enabled', 'Enable animations (master switch)'); ?>
            <div class="cz-grid" style="margin:12px 0;">
                <?php cz_text($c, 'custom_anim_speed', 'Speed (0.3 slow to 3 fast)', 'number', 'min="0.3" max="3" step="0.1"'); ?>
            </div>
            <?php
            cz_check($c, 'custom_anim_letter_reveal', 'Letter-by-letter heading reveal');
            cz_check($c, 'custom_anim_reveal', 'Scroll reveal');
            cz_check($c, 'custom_anim_typing', 'Typing effect');
            cz_check($c, 'custom_anim_float', 'Floating elements');
            cz_check($c, 'custom_anim_hover_lift', 'Hover lift on cards');
            cz_check($c, 'custom_anim_hero_3d', '3D hero effect');
            cz_check($c, 'custom_anim_magnetic', 'Magnetic buttons');
            cz_check($c, 'custom_anim_liquid_glass', 'Liquid glass effect');
            ?>
        </div>

        <!-- CUSTOM CODE -->
        <div class="cz-panel" id="tab-code">
            <div class="cz-field">
                <label for="custom_css">Custom CSS</label>
                <textarea id="custom_css" name="custom_css" spellcheck="false"><?= e($c['custom_css']) ?></textarea>
            </div>
            <div class="cz-field" style="margin-top:16px;">
                <label for="custom_js">Custom JavaScript</label>
                <textarea id="custom_js" name="custom_js" spellcheck="false"><?= e($c['custom_js']) ?></textarea>
            </div>
            <div class="cz-field" style="margin-top:16px;">
                <label for="custom_head_html">Extra HTML for &lt;head&gt;</label>
                <textarea id="custom_head_html" name="custom_head_html" spellcheck="false"><?= e($c['custom_head_html']) ?></textarea>
                <div class="cz-hint">For analytics, verification tags, etc. Only paste code you trust.</div>
            </div>
        </div>

        <div class="cz-save">
            <button type="submit" class="cz-btn">Save Changes</button>
        </div>
    </form>
</div>

<script>
(function () {
    // Tabs
    var tabs = document.querySelectorAll('.cz-tab');
    tabs.forEach(function (t) {
        t.addEventListener('click', function () {
            tabs.forEach(function (x) { x.classList.remove('active'); });
            document.querySelectorAll('.cz-panel').forEach(function (p) { p.classList.remove('active'); });
            t.classList.add('active');
            document.getElementById('tab-' + t.dataset.tab).classList.add('active');
            try { location.hash = t.dataset.tab; } catch (e) {}
        });
    });
    var start = (location.hash || '').replace('#', '');
    if (start) {
        var st = document.querySelector('.cz-tab[data-tab="' + start + '"]');
        if (st) st.click();
    }
})();
</script>

<?php
if ($useLayout) {
    require $footerFile;
} else {
    echo '</body></html>';
}