<?php
/**
 * THINKINK Digital Solution — Contact Page (Ultra-Premium Split Layout)
 * Location: contact.php
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/lead-handler.php';

$page_title       = 'Contact Us | ' . get_setting($pdo, 'site_name', 'THINKINK Digital Solution');
$page_description = 'Get in touch with THINKINK Digital Solution. Send us a message, call, or WhatsApp us directly to discuss your digital marketing needs.';
$current_page     = 'contact';

$preselect_service = isset($_GET['service']) ? trim($_GET['service']) : '';
$preselect_package = isset($_GET['package']) ? trim($_GET['package']) : '';

$formResult = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formResult = process_lead_form($pdo, $_POST, 'contact_form');
}

$servicesList = [];
try {
    $stmt = $pdo->query("SELECT slug, title FROM services WHERE is_published = 1 ORDER BY display_order ASC");
    $servicesList = $stmt->fetchAll();
} catch (PDOException $e) {}

$packagesList = [];
try {
    $stmt = $pdo->query("
        SELECT pp.name, pp.price_pkr, s.title AS service_title 
        FROM pricing_packages pp
        LEFT JOIN services s ON s.id = pp.service_id
        WHERE pp.is_published = 1
        ORDER BY pp.price_pkr ASC
    ");
    $packagesList = $stmt->fetchAll();
} catch (PDOException $e) {}

$contact_email = get_setting($pdo, 'contact_email', '');
$contact_phone = get_setting($pdo, 'contact_phone', '');
$whatsapp      = get_setting($pdo, 'whatsapp_number', '');
$office_addr   = get_setting($pdo, 'office_address', '');
$office_hours  = get_setting($pdo, 'office_hours', '');
$facebook      = get_setting($pdo, 'facebook_url', '');
$instagram     = get_setting($pdo, 'instagram_url', '');
$linkedin      = get_setting($pdo, 'linkedin_url', '');

require_once __DIR__ . '/includes/header.php';
?>

<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/contact.css?v=<?= filemtime(__DIR__ . '/assets/css/contact.css') ?>">

<!-- ============ PAGE HERO (LARGE & CENTERED) ============ -->
<style>
    .contact-hero {
        min-height: 75vh;
        display: flex;
        align-items: center;
        padding-top: 140px;
        padding-bottom: 80px;
        position: relative;
        text-align: center;
        background: radial-gradient(circle at 20% 25%, rgba(139, 92, 246, 0.16), transparent 45%),
                    radial-gradient(circle at 80% 70%, rgba(99, 102, 241, 0.12), transparent 50%);
    }
    .contact-hero .page-hero-inner {
        max-width: 900px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .contact-hero .breadcrumb {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-bottom: 30px;
        color: #fff;
    }
    .contact-hero .breadcrumb a, 
    .contact-hero .breadcrumb span {
        color: #fff;
        opacity: 0.8;
    }
    .contact-hero .about-hero-badge {
        display: inline-block;
        padding: 8px 20px;
        background: rgba(139, 92, 246, 0.08);
        border: 1px solid rgba(139, 92, 246, 0.28);
        border-radius: 50px;
        font-size: 0.85rem;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: #e9d5ff;
        margin-bottom: 24px;
        backdrop-filter: blur(10px);
        box-shadow: 0 0 24px rgba(139, 92, 246, 0.14);
    }
    .contact-hero .about-hero-title {
        font-size: clamp(3rem, 6vw, 5rem);
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 24px;
        letter-spacing: -0.02em;
        color: #fff;
        text-shadow: 0 4px 20px rgba(0,0,0,0.5);
    }
    .contact-hero .about-hero-lead {
        font-size: 1.25rem;
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.85);
        max-width: 700px;
        margin: 0 auto;
        text-shadow: 0 2px 10px rgba(0,0,0,0.5);
    }

    /* =========================================
       SCROLL REVEAL ANIMATIONS
       ========================================= */
    .contact-scroll-reveal {
        opacity: 0;
        transform: translateY(28px);
        transition: opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1),
                    transform 0.65s cubic-bezier(0.22, 1, 0.36, 1),
                    border-color 0.3s ease,
                    box-shadow 0.3s ease;
        transition-delay: var(--reveal-delay, 0ms);
        will-change: opacity, transform;
    }
    .contact-scroll-reveal.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    /* =========================================
       DARK MODE FORMS & CARDS
       ========================================= */
    .premium-split-layout {
        display: grid;
        grid-template-columns: 1fr 1.1fr;
        gap: 60px;
        align-items: start;
    }

    .premium-sticky-info {
        position: sticky;
        top: 120px;
    }

    .premium-sticky-info h2 {
        font-size: clamp(2rem, 4vw, 2.5rem);
        line-height: 1.1;
        margin-bottom: 20px;
        font-family: 'Space Grotesk', sans-serif;
        color: #fff;
    }

    .premium-sticky-info p.lead {
        font-size: 1.1rem;
        color: #94a3b8;
        line-height: 1.7;
        margin-bottom: 32px;
    }

    .premium-contact-card {
        display: flex;
        align-items: center;
        gap: 20px;
        background: linear-gradient(145deg, rgba(30, 41, 59, 0.45) 0%, rgba(15, 23, 42, 0.72) 100%);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 20px;
        padding: 22px 24px;
        margin-bottom: 16px;
        text-decoration: none;
        backdrop-filter: blur(10px);
        transition: border-color 0.3s ease, box-shadow 0.3s ease, transform 0.3s ease;
    }

    .premium-contact-card:hover {
        border-color: rgba(139, 92, 246, 0.55);
        box-shadow: 0 14px 34px rgba(0, 0, 0, 0.38), 0 0 24px rgba(139, 92, 246, 0.14);
        transform: translateY(-3px);
    }

    .pcc-icon {
        width: 50px;
        height: 50px;
        background: rgba(139, 92, 246, 0.15);
        border: 1px solid rgba(139, 92, 246, 0.32);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #c4b5fd;
        font-size: 1.4rem;
        flex-shrink: 0;
        transition: transform 0.3s ease, background 0.3s ease, color 0.3s ease;
    }

    .premium-contact-card:hover .pcc-icon {
        transform: scale(1.06);
        background: rgba(139, 92, 246, 0.25);
        color: #fff;
    }

    .pcc-details {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .pcc-details span {
        font-size: 0.78rem;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .pcc-details strong {
        color: #f8fafc;
        font-size: 1.08rem;
        font-family: 'Space Grotesk', sans-serif;
    }

    .premium-form-panel {
        background: linear-gradient(145deg, rgba(30, 41, 59, 0.55) 0%, rgba(15, 23, 42, 0.85) 100%);
        border: 1px solid rgba(139, 92, 246, 0.18);
        border-radius: 24px;
        padding: 40px;
        backdrop-filter: blur(12px);
        box-shadow: 0 24px 56px rgba(0, 0, 0, 0.5), 0 0 40px rgba(139, 92, 246, 0.08);
    }

    .premium-form-panel h2 {
        font-size: 1.8rem;
        color: #fff;
        margin-bottom: 10px;
        font-family: 'Space Grotesk', sans-serif;
    }

    .premium-form-panel p {
        color: #94a3b8;
        margin-bottom: 30px;
        font-size: 0.95rem;
    }

    .premium-form-panel .form-group label {
        color: #cbd5e1;
        font-size: 0.9rem;
    }

    .premium-form-panel .form-group input,
    .premium-form-panel .form-group select,
    .premium-form-panel .form-group textarea {
        background: rgba(0, 0, 0, 0.42);
        border-color: rgba(255, 255, 255, 0.1);
        color: #fff;
        transition: border-color 0.25s ease, background 0.25s ease, box-shadow 0.25s ease;
    }

    .premium-form-panel .form-group input:focus,
    .premium-form-panel .form-group select:focus,
    .premium-form-panel .form-group textarea:focus {
        border-color: #8b5cf6;
        background: rgba(139, 92, 246, 0.07);
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.16);
    }

    /* Fix for dropdown options appearing white */
    .premium-form-panel .form-group select option {
        background-color: #0A0A0A;
        color: #F5F3FF;
        padding: 10px;
    }

    /* CTA spacing matching screenshot 2 */
    .cta-banner {
        margin-top: 48px;
        margin-bottom: 24px;
    }
    .cta-banner .cta-actions {
        margin-top: 24px;
        gap: 14px;
    }

    @media (max-width: 992px) {
        .premium-split-layout { grid-template-columns: 1fr; gap: 40px; }
        .premium-sticky-info { position: static; }
        .premium-form-panel { padding: 28px 20px; }
    }
    @media (max-width: 768px) {
        .cta-banner {
            margin-top: 32px;
        }
    }
    @media (prefers-reduced-motion: reduce) {
        .contact-scroll-reveal {
            opacity: 1;
            transform: none;
            transition: none;
        }
    }
</style>

<!-- ============ HERO SECTION ============ -->
<section class="page-hero contact-hero">
    <div class="container-ft">
        <div class="page-hero-inner contact-scroll-reveal" style="--reveal-delay: 0ms;">
            <div class="breadcrumb">
                <a href="<?= SITE_URL ?>/index.php">Home</a>
                <span class="sep">/</span>
                <span>Contact</span>
            </div>

            <div class="about-hero-badge">We're Here to Help</div>

            <h1 class="about-hero-title" data-letter-reveal>
                Let's Talk
            </h1>

            <p class="about-hero-lead">
                Have a question or a project in mind? Fill out the form below or reach
                out directly — we usually respond within a few hours.
            </p>
        </div>
    </div>
</section>

<!-- ============ PREMIUM SPLIT LAYOUT ============ -->
<section class="section">
    <div class="container-ft">
        <div class="premium-split-layout">

            <!-- LEFT COLUMN: Trust & Info -->
            <div class="premium-sticky-info">
                <div class="contact-scroll-reveal" style="--reveal-delay: 0ms;">
                    <h2>Let's Start a Conversation.</h2>
                    <p class="lead">
                        Whether you have a specific project in mind, need help scaling your current operations, or just want to explore possibilities — we're here to help.
                    </p>
                </div>

                <?php if ($contact_phone): ?>
                    <a href="tel:<?= e($contact_phone) ?>" class="premium-contact-card tilt-box contact-scroll-reveal" style="--reveal-delay: 80ms;">
                        <div class="pcc-icon"><i class="bi bi-telephone-fill"></i></div>
                        <div class="pcc-details">
                            <span>Call Us Directly</span>
                            <strong><?= e($contact_phone) ?></strong>
                        </div>
                    </a>
                <?php endif; ?>

                <?php if ($contact_email): ?>
                    <a href="mailto:<?= e($contact_email) ?>" class="premium-contact-card tilt-box contact-scroll-reveal" style="--reveal-delay: 160ms;">
                        <div class="pcc-icon"><i class="bi bi-envelope-fill"></i></div>
                        <div class="pcc-details">
                            <span>Email Our Team</span>
                            <strong><?= e($contact_email) ?></strong>
                        </div>
                    </a>
                <?php endif; ?>

                <?php if ($office_addr): ?>
                    <div class="premium-contact-card tilt-box contact-scroll-reveal" style="--reveal-delay: 240ms;">
                        <div class="pcc-icon"><i class="bi bi-geo-alt-fill"></i></div>
                        <div class="pcc-details">
                            <span>Our Office</span>
                            <strong><?= e($office_addr) ?></strong>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($whatsapp): ?>
                    <a href="https://wa.me/<?= e($whatsapp) ?>?text=Hello%20THINKINK%20Digital%20Solution%2C%20I%27d%20like%20to%20know%20more%20about%20your%20services." target="_blank" rel="noopener" class="premium-contact-card tilt-box contact-scroll-reveal" style="--reveal-delay: 320ms; background: rgba(37, 211, 102, 0.08); border-color: rgba(37, 211, 102, 0.25);">
                        <div class="pcc-icon" style="background: #25D366; color: white; border-color: #25D366;"><i class="bi bi-whatsapp"></i></div>
                        <div class="pcc-details">
                            <span>Fastest Response</span>
                            <strong>Message on WhatsApp</strong>
                        </div>
                    </a>
                <?php endif; ?>
            </div>

            <!-- RIGHT COLUMN: The Form -->
            <div class="premium-form-panel tilt-box contact-scroll-reveal" style="--reveal-delay: 120ms;">
                
                <?php if ($formResult): ?>
                    <?php if ($formResult['success']): ?>
                        <div class="form-alert success" style="margin-bottom: 24px; padding: 16px; background: rgba(16, 185, 129, 0.1); border: 1px solid #10b981; border-radius: 12px; color: #34d399; display: flex; gap: 12px; align-items: flex-start;">
                            <i class="bi bi-check-circle-fill" style="font-size: 1.2rem;"></i>
                            <div><strong>Message Sent!</strong><br><?= e($formResult['message']) ?></div>
                        </div>
                    <?php else: ?>
                        <div class="form-alert error" style="margin-bottom: 24px; padding: 16px; background: rgba(239, 68, 68, 0.1); border: 1px solid #ef4444; border-radius: 12px; color: #f87171; display: flex; gap: 12px; align-items: flex-start;">
                            <i class="bi bi-exclamation-triangle-fill" style="font-size: 1.2rem;"></i>
                            <div><?= e($formResult['message']) ?></div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <h2>Send Us a Message</h2>
                <p>Fill out the form and our team will get back to you within 24 hours.</p>

                <form method="post" action="<?= SITE_URL ?>/contact.php" data-validate="true" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <div class="hp-field"><label>Website URL (leave blank)</label><input type="text" name="website_url" tabindex="-1" autocomplete="off"></div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="full_name">Full Name <span class="req">*</span></label>
                            <input type="text" id="full_name" name="full_name" value="<?= e($_POST['full_name'] ?? '') ?>" placeholder="John Doe" required maxlength="150">
                            <?php if (isset($formResult['errors']['full_name'])): ?><div class="form-error" style="color: #ef4444; font-size: 0.85rem; margin-top: 4px;"><?= e($formResult['errors']['full_name']) ?></div><?php endif; ?>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address <span class="req">*</span></label>
                            <input type="email" id="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" placeholder="john@company.com" required maxlength="200">
                            <?php if (isset($formResult['errors']['email'])): ?><div class="form-error" style="color: #ef4444; font-size: 0.85rem; margin-top: 4px;"><?= e($formResult['errors']['email']) ?></div><?php endif; ?>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone / WhatsApp</label>
                            <input type="text" id="phone" name="phone" value="<?= e($_POST['phone'] ?? '') ?>" placeholder="+1 234 567 8900" maxlength="50">
                        </div>
                        <div class="form-group">
                            <label for="company">Company (Optional)</label>
                            <input type="text" id="company" name="company" value="<?= e($_POST['company'] ?? '') ?>" placeholder="Company Name" maxlength="150">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="serviceSelect">Service of Interest</label>
                            <select id="serviceSelect" name="service_interest">
                                <option value="">— Select a service —</option>
                                <?php foreach ($servicesList as $svc): ?>
                                    <?php
                                    $selected = '';
                                    if ($preselect_service === $svc['slug'] || $preselect_service === $svc['title']) { $selected = 'selected'; }
                                    if (isset($_POST['service_interest']) && $_POST['service_interest'] === $svc['slug']) { $selected = 'selected'; }
                                    ?>
                                    <option value="<?= e($svc['slug']) ?>" <?= $selected ?>><?= e($svc['title']) ?></option>
                                <?php endforeach; ?>
                                <option value="other" <?= (isset($_POST['service_interest']) && $_POST['service_interest'] === 'other') ? 'selected' : '' ?>>Other / Multiple Services</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="packageSelect">Specific Package (Optional)</label>
                            <select id="packageSelect" name="package_interest">
                                <option value="">— No specific package —</option>
                                <?php foreach ($packagesList as $pkg): ?>
                                    <?php 
                                        $pkgLabel = $pkg['name'] . ' - ' . format_pkr($pkg['price_pkr']);
                                        if ($pkg['service_title']) { $pkgLabel .= ' (' . $pkg['service_title'] . ')'; }
                                        $isPkgSelected = '';
                                        if ($preselect_package === $pkg['name'] || (isset($_POST['package_interest']) && $_POST['package_interest'] === $pkg['name'])) { $isPkgSelected = 'selected'; }
                                        $serviceMatch = $pkg['service_title'] ? $pkg['service_title'] : '';
                                    ?>
                                    <option value="<?= e($pkg['name']) ?>" data-service="<?= e($serviceMatch) ?>" <?= $isPkgSelected ?>><?= e($pkgLabel) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-row single" style="margin-bottom: 24px;">
                        <div class="form-group">
                            <label for="message">Your Message <span class="req">*</span></label>
                            <textarea id="message" name="message" required placeholder="Tell us about your business and what you need help with..." maxlength="5000" style="min-height: 120px;"><?= e($_POST['message'] ?? '') ?></textarea>
                            <?php if (isset($formResult['errors']['message'])): ?><div class="form-error" style="color: #ef4444; font-size: 0.85rem; margin-top: 4px;"><?= e($formResult['errors']['message']) ?></div><?php endif; ?>
                        </div>
                    </div>

                    <button type="submit" class="btn-ft btn-primary-ft" data-magnetic style="width: 100%; justify-content: center; padding: 18px; font-size: 1.1rem;">
                        <i class="bi bi-send"></i> Send Message
                    </button>
                </form>

            </div>

        </div>
    </div>
</section>

<!-- ============ FAQ ============ -->
<div class="contact-scroll-reveal" style="--reveal-delay: 80ms;">
    <?php $faq_page = 'contact'; ?>
    <?php require_once __DIR__ . '/includes/faq-widget.php'; ?>
</div>

<!-- ============ CTA BANNER ============ -->
<section class="section-sm" style="padding-top: 0;">
    <div class="container-ft">
        <div class="cta-banner reveal contact-scroll-reveal" style="--reveal-delay: 120ms;">
            <h2>Prefer to Talk on a Call?</h2>
            <p>
                Book a free 30-minute consultation and let's discuss your goals in detail.
            </p>
            <div class="cta-actions">
                <a href="<?= SITE_URL ?>/book-a-call.php" class="btn-ft btn-primary-ft" data-magnetic>
                    <i class="bi bi-calendar-check"></i> Book a Free Call
                </a>
                <a href="<?= SITE_URL ?>/services.php" class="btn-ft btn-outline-ft" data-magnetic>
                    <i class="bi bi-grid"></i> Explore Services
                </a>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Scroll reveal observer for contact elements
    const revealEls = document.querySelectorAll('.contact-scroll-reveal');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });

        revealEls.forEach(function (el) {
            observer.observe(el);
        });
    } else {
        revealEls.forEach(function (el) {
            el.classList.add('is-visible');
        });
    }

    const serviceSelect = document.getElementById('serviceSelect');
    const packageSelect = document.getElementById('packageSelect');
    
    if (!serviceSelect || !packageSelect) return;

    const urlParams = new URLSearchParams(window.location.search);
    const preselectPackage = urlParams.get('package');
    const preselectService = urlParams.get('service');

    if (preselectService) {
        for (let i = 0; i < serviceSelect.options.length; i++) {
            if (serviceSelect.options[i].value === preselectService) {
                serviceSelect.selectedIndex = i;
                break;
            }
        }
    }

    const allPackages = Array.from(packageSelect.options);

    function filterPackages() {
        const selectedServiceText = serviceSelect.options[serviceSelect.selectedIndex]?.text || '';
        const currentSelectedValue = packageSelect.value;
        
        packageSelect.innerHTML = '';
        
        const defaultOption = allPackages[0];
        packageSelect.appendChild(defaultOption);

        allPackages.forEach(function(option) {
            if (option.value === '') return; 
            const pkgService = option.getAttribute('data-service');
            
            if (selectedServiceText === '' || selectedServiceText.includes('Other') || selectedServiceText.includes('Select a service')) {
                packageSelect.appendChild(option);
            } 
            else if (pkgService === selectedServiceText) {
                packageSelect.appendChild(option);
            }
        });

        if (preselectPackage) {
            for (let i = 0; i < packageSelect.options.length; i++) {
                if (packageSelect.options[i].value === preselectPackage) {
                    packageSelect.selectedIndex = i;
                    break;
                }
            }
        } else if (currentSelectedValue) {
            for (let i = 0; i < packageSelect.options.length; i++) {
                if (packageSelect.options[i].value === currentSelectedValue) {
                    packageSelect.selectedIndex = i;
                    break;
                }
            }
        }
    }

    filterPackages();
    serviceSelect.addEventListener('change', filterPackages);
});
</script>

<script src="<?= SITE_URL ?>/assets/js/forms.js"></script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>