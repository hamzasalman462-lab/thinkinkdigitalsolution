<?php
/**
 * Site Footer + Scripts + Global Animations + Typing
 * Location: includes/footer.php
 */

if (!defined('FORETHINK_APP')) {
    exit('Direct access not allowed.');
}

$site_name     = get_setting($pdo, 'site_name', 'FORETHINK AGENCY');
$contact_email = get_setting($pdo, 'contact_email', '');
$contact_phone = get_setting($pdo, 'contact_phone', '');
$whatsapp      = get_setting($pdo, 'whatsapp_number', '');
$office_addr   = get_setting($pdo, 'office_address', '');
$office_hours  = get_setting($pdo, 'office_hours', '');

$facebook  = get_setting($pdo, 'facebook_url', '');
$instagram = get_setting($pdo, 'instagram_url', '');
$linkedin  = get_setting($pdo, 'linkedin_url', '');
$twitter   = get_setting($pdo, 'twitter_url', '');

if (!isset($__cust)) {
    require_once __DIR__ . '/../admin/includes/customizer-helper.php';
    $__cust = get_customizer($pdo);
}
?>

<!-- ========================================================= -->
<!-- GLOBAL CTA BANNER BUTTON FIX (Forces purple style on all pages) -->
<!-- ========================================================= -->
<style>
    /* Force Primary Button to be Purple by default */
    .cta-banner .btn-primary-ft {
        background: #8B5CF6 !important; 
        color: #ffffff !important;
        border: 1.5px solid #8B5CF6 !important;
        box-shadow: 0 4px 15px rgba(139, 92, 246, 0.4) !important;
    }
    /* Force Primary Button to turn White on Hover */
    .cta-banner .btn-primary-ft:hover {
        background: #ffffff !important;      
        border-color: #ffffff !important;    
        color: #4C1D95 !important;           
        transform: translateY(-2px);         
        box-shadow: 0 10px 40px rgba(255, 255, 255, 0.2) !important; 
    }

    /* Force Outline Button to be Transparent with White border */
    .cta-banner .btn-outline-ft {
        background: transparent !important; 
        color: #ffffff !important;
        border: 1.5px solid #ffffff !important;
        backdrop-filter: none !important;
    }
    /* Force Outline Button to turn White on Hover */
    .cta-banner .btn-outline-ft:hover {
        background: #ffffff !important;
        color: #4C1D95 !important;
        border-color: #ffffff !important;
        transform: translateY(-2px);
    }
</style>
<!-- ========================================================= -->

<!-- Removed 'reveal' class to fix the resizing glitch -->
<footer class="site-footer">
    <div class="container-ft">
        <div class="footer-grid">

            <div class="footer-brand">
                <a href="<?= SITE_URL ?>/index.php" class="brand-logo" style="display: inline-block; margin-bottom: 16px;">
                    <?php if (in_array($__cust['custom_logo_type'], ['image','both'], true) && !empty($__cust['custom_logo_image'])): ?>
                        <img src="<?= e($__cust['custom_logo_image']) ?>" alt="Logo" style="height: 48px; width: auto; max-width: 200px; object-fit: contain; display: block;">
                    <?php else: ?>
                        <span class="brand-logo-mark" style="display: inline-flex; align-items: center; justify-content: center; width: 42px; height: 42px; border-radius: 50%; background: linear-gradient(135deg, #8B5CF6, #4C1D95); color: white; font-weight: 800; font-size: 18px; margin-right: 8px;">F</span>
                        <span style="font-family: 'Space Grotesk', sans-serif; font-size: 18px; font-weight: 700; color: #F5F3FF; vertical-align: middle;"><?= e($site_name) ?></span>
                    <?php endif; ?>
                </a>

                <p>Digital marketing agency helping businesses in USA, UK, and worldwide grow with strategy, creativity, and measurable results.</p>
                <div class="social-links">
                    <?php if ($facebook): ?><a href="<?= e($facebook) ?>" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook"></i></a><?php endif; ?>
                    <?php if ($instagram): ?><a href="<?= e($instagram) ?>" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a><?php endif; ?>
                    <?php if ($linkedin): ?><a href="<?= e($linkedin) ?>" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a><?php endif; ?>
                    <?php if ($twitter): ?><a href="<?= e($twitter) ?>" target="_blank" rel="noopener" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a><?php endif; ?>
                </div>
            </div>

            <div>
                <h5 class="footer-heading">Services</h5>
                <ul class="footer-links">
                    <?php
                    $footerServices = [];
                    try {
                        $stmt = $pdo->query("
                            SELECT slug, title
                            FROM services
                            WHERE is_published = 1
                            ORDER BY display_order ASC, id ASC
                            LIMIT 5
                        ");
                        $footerServices = $stmt->fetchAll();
                    } catch (PDOException $e) {
                        error_log('Footer services load error: ' . $e->getMessage());
                    }

                    if (!empty($footerServices)):
                        foreach ($footerServices as $fsvc):
                    ?>
                        <li>
                            <a href="<?= SITE_URL ?>/service.php?slug=<?= urlencode($fsvc['slug']) ?>">
                                <?= e($fsvc['title']) ?>
                            </a>
                        </li>
                    <?php
                        endforeach;
                    else:
                    ?>
                        <li><a href="<?= SITE_URL ?>/services.php">View All Services</a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <div>
                <h5 class="footer-heading">Company</h5>
                <ul class="footer-links">
                    <li><a href="<?= SITE_URL ?>/about.php">About Us</a></li>
                    <li><a href="<?= SITE_URL ?>/portfolio.php">Portfolio</a></li>
                    <li><a href="<?= SITE_URL ?>/pricing.php">Pricing</a></li>
                    <li><a href="<?= SITE_URL ?>/blog.php">Blog</a></li>
                    <li><a href="<?= SITE_URL ?>/contact.php">Contact</a></li>
                </ul>
            </div>

            <div>
                <h5 class="footer-heading">Get in Touch</h5>
                <ul class="footer-links">
                    <?php if ($contact_phone): ?><li><a href="tel:<?= e($contact_phone) ?>"><i class="bi bi-telephone"></i><?= e($contact_phone) ?></a></li><?php endif; ?>
                    <?php if ($contact_email): ?><li><a href="mailto:<?= e($contact_email) ?>"><i class="bi bi-envelope"></i><?= e($contact_email) ?></a></li><?php endif; ?>
                    <?php if ($office_addr): ?><li><i class="bi bi-geo-alt"></i><?= e($office_addr) ?></li><?php endif; ?>
                    <?php if ($office_hours): ?><li><i class="bi bi-clock"></i><?= e($office_hours) ?></li><?php endif; ?>
                </ul>
            </div>

        </div>

        <div class="footer-bottom">
            <div>&copy; <?= date('Y') ?> <?= e($site_name) ?>. All rights reserved.</div>
            <div>
                <a href="<?= SITE_URL ?>/privacy-policy.php">Privacy Policy</a>
                &nbsp;•&nbsp;
                <a href="<?= SITE_URL ?>/terms.php">Terms</a>
            </div>
        </div>
    </div>
</footer>

<?php if ($whatsapp): ?>
    <a href="https://wa.me/<?= e($whatsapp) ?>?text=Hello%20<?= urlencode($site_name) ?>%2C%20I%20would%20like%20to%20know%20more%20about%20your%20services."
       class="whatsapp-float"
       target="_blank"
       rel="noopener"
       aria-label="Chat on WhatsApp">
        <i class="bi bi-whatsapp"></i>
    </a>
<?php endif; ?>

<!-- Mobile Menu Toggle Script -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var toggle = document.getElementById('mobileToggle');
        var nav = document.getElementById('navMain');

        if (toggle && nav) {
            toggle.addEventListener('click', function (e) {
                e.preventDefault();
                nav.classList.toggle('open');

                var icon = toggle.querySelector('i');
                if (icon) {
                    if (nav.classList.contains('open')) {
                        icon.classList.remove('bi-list');
                        icon.classList.add('bi-x');
                    } else {
                        icon.classList.remove('bi-x');
                        icon.classList.add('bi-list');
                    }
                }
            });

            var links = nav.querySelectorAll('a');
            links.forEach(function(link) {
                link.addEventListener('click', function() {
                    nav.classList.remove('open');
                    var icon = toggle.querySelector('i');
                    if (icon) {
                        icon.classList.remove('bi-x');
                        icon.classList.add('bi-list');
                    }
                });
            });

            document.addEventListener('click', function(e) {
                if (nav.classList.contains('open')) {
                    if (!nav.contains(e.target) && !toggle.contains(e.target)) {
                        nav.classList.remove('open');
                        var icon = toggle.querySelector('i');
                        if (icon) {
                            icon.classList.remove('bi-x');
                            icon.classList.add('bi-list');
                        }
                    }
                }
            });
        }
    });
</script>

<!-- Global Animations + Typing -->
<script>
(function () {
    'use strict';

    function initReveal() {
        var els = document.querySelectorAll('.reveal');
        if (!els.length) return;
        if ('IntersectionObserver' in window) {
            var obs = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
            els.forEach(function (el) { obs.observe(el); });
        } else {
            els.forEach(function (el) { el.classList.add('is-visible'); });
        }
    }

    function initLetters() {
        var headings = document.querySelectorAll('[data-letter-reveal]');
        if (!headings.length) return;
        headings.forEach(function (h) {
            if (h.dataset.lettersDone === '1') return;
            h.dataset.lettersDone = '1';
            var originalHTML = h.innerHTML;
            var tmp = document.createElement('div');
            tmp.innerHTML = originalHTML;
            var frag = document.createDocumentFragment();
            var idx = 0;
            function walk(node, target) {
                if (node.nodeType === 3) {
                    var text = node.textContent;
                    for (var i = 0; i < text.length; i++) {
                        var ch = text[i];
                        if (ch === ' ' || ch === '\n' || ch === '\t') {
                            target.appendChild(document.createTextNode(ch === ' ' ? ' ' : ch));
                        } else {
                            var span = document.createElement('span');
                            span.className = 'letter-reveal';
                            span.textContent = ch;
                            span.style.animationDelay = (idx * 0.03) + 's';
                            target.appendChild(span);
                            idx++;
                        }
                    }
                } else if (node.nodeType === 1) {
                    var clone = node.cloneNode(false);
                    target.appendChild(clone);
                    var children = Array.prototype.slice.call(node.childNodes);
                    children.forEach(function (child) { walk(child, clone); });
                }
            }
            Array.prototype.slice.call(tmp.childNodes).forEach(function (n) { walk(n, frag); });
            h.innerHTML = '';
            h.appendChild(frag);
        });
    }

    function initTyping() {
        var containers = document.querySelectorAll('.service-detail-body');
        if (!containers.length) return;
        containers.forEach(function (container) {
            if (container.dataset.typingDone === '1') return;
            container.dataset.typingDone = '1';
            var children = Array.prototype.slice.call(container.children);
            if (!children.length) return;
            container.classList.add('typing-container', 'typing-active');
            children.forEach(function (el) { el.classList.add('typing-block'); });
            var delay = 150;
            var stagger = 350;
            children.forEach(function (el, i) {
                setTimeout(function () { el.classList.add('is-revealed'); }, delay + (i * stagger));
            });
            var totalTime = delay + (children.length * stagger) + 800;
            setTimeout(function () {
                container.classList.remove('typing-active');
                container.classList.add('typing-done');
            }, totalTime);
        });
    }

    function autoTag() {
        document.querySelectorAll('.page-hero h1:not([data-letter-reveal])').forEach(function (h) {
            h.setAttribute('data-letter-reveal', '');
        });
        document.querySelectorAll('.cta-banner h2:not([data-letter-reveal])').forEach(function (h) {
            h.setAttribute('data-letter-reveal', '');
        });
        var revealSelectors = [
            '.section-header', '.service-card', '.service-full-card',
            '.why-card', '.value-card', '.blog-card', '.portfolio-card',
            '.portfolio-item', '.process-step', '.pricing-card',
            '.pricing-info-card', '.faq-item', '.story-card',
            '.cta-banner', '.mission-vision .mv-card', '.detail-block',
            '.contact-card', '.contact-form-panel', '.booking-form-panel',
            '.booking-summary .summary-card', '.whatsapp-cta-block',
            '.blog-empty', '.portfolio-empty', '.portfolio-empty-state',
            '.admin-empty', '.service-pricing-row'
            // Note: '.site-footer' removed from reveal list to fix glitch
        ];
        revealSelectors.forEach(function (sel) {
            document.querySelectorAll(sel).forEach(function (el) {
                if (!el.classList.contains('reveal')) el.classList.add('reveal');
            });
        });
    }

    function run() {
        autoTag();
        initReveal();
        initLetters();
        initTyping();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', run);
    } else {
        run();
    }
    window.addEventListener('load', run);
})();
</script>

<!-- Theme Toggle -->
<?php if ($__cust['custom_mode_toggle'] === '1'): ?>
<script>
(function() {
    var toggle = document.getElementById('themeToggle');
    var icon = document.getElementById('themeIcon');
    if (!toggle || !icon) return;
    function updateIcon() {
        var mode = document.documentElement.getAttribute('data-theme');
        icon.className = mode === 'light' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
    }
    updateIcon();
    toggle.addEventListener('click', function() {
        var current = document.documentElement.getAttribute('data-theme');
        var next = current === 'light' ? 'dark' : 'light';
        document.documentElement.setAttribute('data-theme', next);
        try { localStorage.setItem('ft-theme', next); } catch(e) {}
        updateIcon();
    });
})();
</script>
<?php endif; ?>

<!-- Hero 3D Cursor Effect -->
<script src="<?= SITE_URL ?>/assets/js/hero-3d.js?v=<?= @filemtime(__DIR__ . '/../assets/js/hero-3d.js') ?>" defer></script>

<!-- Pure 3D Tilt for the Boxes -->
<script src="<?= SITE_URL ?>/assets/js/tilt-3d.js?v=<?= @filemtime(__DIR__ . '/../assets/js/tilt-3d.js') ?>" defer></script>

<!-- Magnetic Snap for Footer & Buttons (excluding pricing) -->
<script src="<?= SITE_URL ?>/assets/js/magnetic-master.js?v=<?= @filemtime(__DIR__ . '/../assets/js/magnetic-master.js') ?>" defer></script>

<!-- Form UX -->
<script src="<?= SITE_URL ?>/assets/js/forms.js?v=<?= @filemtime(__DIR__ . '/../assets/js/forms.js') ?>" defer></script>

<?php if (!empty($__cust['custom_js'])): ?>
<script><?= $__cust['custom_js'] ?></script>
<?php endif; ?>

</body>
</html>