<?php
/**
 * THINKINK Digital Solution — Book a Call (Ultra-Premium Split Layout)
 * Location: book-a-call.php
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/appointment-handler.php';

$page_title       = 'Book a Free Call | ' . get_setting($pdo, 'site_name', 'THINKINK Digital Solution');$page_description = 'Schedule a free 30-minute consultation with THINKINK Digital Solution. Discuss your digital marketing goals and get expert advice.';
$current_page     = 'book-a-call';

$formResult = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {$formResult = process_appointment_form($pdo,$_POST);
}

$preselect_service = isset($_GET['service']) ? trim($_GET['service']) : '';$preselect_package = isset($_GET['package']) ? trim($_GET['package']) : '';

$servicesList = [];
try {
    $stmt =$pdo->query("SELECT slug, title FROM services WHERE is_published = 1 ORDER BY display_order ASC");
    $servicesList =$stmt->fetchAll();
} catch (PDOException $e) {}

$packagesList = [];
try {
    $stmt =$pdo->query("
        SELECT pp.name, pp.price_pkr, s.title AS service_title 
        FROM pricing_packages pp
        LEFT JOIN services s ON s.id = pp.service_id
        WHERE pp.is_published = 1
        ORDER BY pp.price_pkr ASC
    ");
    $packagesList =$stmt->fetchAll();
} catch (PDOException $e) {}

$timeSlots = [
    ['10:00', '10:00 AM'], ['11:00', '11:00 AM'], ['12:00', '12:00 PM'],
    ['14:00', '2:00 PM'], ['15:00', '3:00 PM'], ['16:00', '4:00 PM'],
    ['17:00', '5:00 PM'], ['18:00', '6:00 PM'],
];

$minDate = date('Y-m-d', strtotime('+1 day'));$maxDate = date('Y-m-d', strtotime('+30 days'));

require_once __DIR__ . '/includes/header.php';
?>

<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/booking.css?v=<?= filemtime(__DIR__ . '/assets/css/booking.css') ?>">

<!-- ============ PAGE HERO (MATCHING ABOUT PAGE SIZE) ============ -->
<style>
    /* Hero overrides to match About page scale */
    .booking-hero {
        min-height: 75vh;
        display: flex;
        align-items: center;
        padding-top: 140px;
        padding-bottom: 80px;
        position: relative;
        text-align: center;
        background: radial-gradient(circle at top right, rgba(99, 102, 241, 0.16), transparent 50%),
                    radial-gradient(circle at bottom left, rgba(168, 85, 247, 0.16), transparent 50%);
    }
    .booking-hero .page-hero-inner {
        max-width: 900px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .booking-hero .breadcrumb {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-bottom: 30px;
    }
    .booking-hero .about-hero-badge {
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
    .booking-hero .about-hero-title {
        font-size: clamp(3rem, 6vw, 5rem);
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 24px;
        letter-spacing: -0.02em;
        color: #fff;
    }
    .booking-hero .about-hero-lead {
        font-size: 1.25rem;
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.8);
        max-width: 700px;
        margin: 0 auto;
    }

    /* =========================================
       SCROLL REVEAL ANIMATIONS
       ========================================= */
    .booking-scroll-reveal {
        opacity: 0;
        transform: translateY(28px);
        transition: opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1),
                    transform 0.65s cubic-bezier(0.22, 1, 0.36, 1),
                    border-color 0.3s ease,
                    box-shadow 0.3s ease;
        transition-delay: var(--reveal-delay, 0ms);
        will-change: opacity, transform;
    }
    .booking-scroll-reveal.is-visible {
        opacity: 1;
        transform: translateY(0);
    }
</style>

<section class="page-hero booking-hero">
    <div class="container-ft">
        <div class="page-hero-inner booking-scroll-reveal" style="--reveal-delay: 0ms;">
            <div class="breadcrumb">
                <a href="<?= SITE_URL ?>/index.php">Home</a>
                <span class="sep">/</span>
                <span>Book a Call</span>
            </div>

            <div class="about-hero-badge">Free 30-Minute Strategy Session</div>

            <h1 class="about-hero-title" data-letter-reveal>
                Book a Free Call
            </h1>

            <p class="about-hero-lead">
                Pick a time that works for you. We'll talk through your goals and
                share honest advice — no pressure, no obligation.
            </p>
        </div>
    </div>
</section>

<style>
/* Premium Split Layout */
.premium-split-layout {
    display: grid;
    grid-template-columns: 1fr 1.1fr;
    gap: 60px;
    align-items: start;
}

/* Left Side: Sticky Info */
.premium-sticky-info {
    position: sticky;
    top: 120px;
}

.premium-sticky-info h1 {
    font-size: clamp(2rem, 4vw, 3rem);
    line-height: 1.1;
    margin-bottom: 24px;
    font-family: 'Space Grotesk', sans-serif;
}

.premium-sticky-info p.lead {
    font-size: 1.1rem;
    color: #94a3b8;
    line-height: 1.7;
    margin-bottom: 36px;
}

.premium-feature-card {
    background: linear-gradient(145deg, rgba(30, 41, 59, 0.45) 0%, rgba(15, 23, 42, 0.72) 100%);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 20px;
    padding: 32px;
    margin-bottom: 20px;
    backdrop-filter: blur(10px);
    transition: border-color 0.3s ease, box-shadow 0.3s ease, transform 0.3s ease;
}

.premium-feature-card:hover {
    border-color: rgba(139, 92, 246, 0.52);
    box-shadow: 0 14px 34px rgba(0, 0, 0, 0.36), 0 0 24px rgba(139, 92, 246, 0.12);
    transform: translateY(-3px);
}

.premium-feature-card h3 {
    font-size: 1.1rem;
    color: #f8fafc;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-family: 'Space Grotesk', sans-serif;
}

.premium-feature-card h3 i { color: #8b5cf6; font-size: 1.2rem; }

.premium-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.premium-list li {
    display: flex;
    gap: 12px;
    font-size: 0.95rem;
    color: #cbd5e1;
    line-height: 1.5;
}

.premium-list li i { color: #8b5cf6; margin-top: 4px; }

/* Right Side: Form Panel */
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

.premium-form-section {
    background: rgba(255, 255, 255, 0.02);
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 24px;
    transition: border-color 0.25s ease, background 0.25s ease;
}

.premium-form-section:hover {
    border-color: rgba(139, 92, 246, 0.25);
    background: rgba(139, 92, 246, 0.025);
}

.premium-form-section h4 {
    font-size: 1rem;
    color: #c4b5fd;
    margin-bottom: 20px;
    text-transform: uppercase;
    letter-spacing: 1px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.premium-form-section h4 span {
    background: #8b5cf6;
    color: #fff;
    width: 24px;
    height: 24px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    font-size: 0.8rem;
}

/* Form Overrides */
.premium-form-panel .form-group label {
    color: #cbd5e1;
    font-size: 0.9rem;
}

.premium-form-panel .form-group input,
.premium-form-panel .form-group select,
.premium-form-panel .form-group textarea {
    background: rgba(0, 0, 0, 0.42);
    border-color: rgba(255, 255, 255, 0.1);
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

@media (max-width: 992px) {
    .premium-split-layout { grid-template-columns: 1fr; gap: 40px; }
    .premium-sticky-info { position: static; }
    .premium-form-panel { padding: 28px 20px; }
}
@media (prefers-reduced-motion: reduce) {
    .booking-scroll-reveal {
        opacity: 1;
        transform: none;
        transition: none;
    }
}
</style>

<!-- ============ PREMIUM SPLIT LAYOUT ============ -->
<section class="section">
    <div class="container-ft">
        <div class="premium-split-layout">

            <!-- LEFT COLUMN: Trust & Info -->
            <div class="premium-sticky-info">
                <div class="booking-scroll-reveal" style="--reveal-delay: 0ms;">
                    <h2 style="font-size: 2rem; color: #fff; margin-bottom: 20px; font-family: 'Space Grotesk', sans-serif;">Let's Map Out Your Growth.</h2>
                    <p class="lead">
                        Schedule a free 30-minute strategy session. We'll audit your current marketing, 
                        identify bottlenecks, and give you a clear action plan — whether we work together or not.
                    </p>
                </div>

                <div class="premium-feature-card tilt-box booking-scroll-reveal" style="--reveal-delay: 100ms;">
                    <h3><i class="bi bi-clock-history"></i> What to Expect</h3>
                    <ul class="premium-list">
                        <li><i class="bi bi-check-circle-fill"></i> <span><strong>30-Minute Deep Dive:</strong> No filler, no sales pitch. Just strategy.</span></li>
                        <li><i class="bi bi-check-circle-fill"></i> <span><strong>Competitor Analysis:</strong> We'll look at what your competitors are doing right.</span></li>
                        <li><i class="bi bi-check-circle-fill"></i> <span><strong>Actionable Roadmap:</strong> You leave with clear next steps you can implement immediately.</span></li>
                    </ul>
                </div>

                <div class="premium-feature-card tilt-box booking-scroll-reveal" style="--reveal-delay: 200ms;">
                    <h3><i class="bi bi-shield-check"></i> Why Book With Us</h3>
                    <ul class="premium-list">
                        <li><i class="bi bi-check-circle-fill"></i> <span>Direct access to senior strategists, not junior account managers.</span></li>
                        <li><i class="bi bi-check-circle-fill"></i> <span>Transparent pricing and zero long-term lock-in contracts.</span></li>
                        <li><i class="bi bi-check-circle-fill"></i> <span>100% confidential. We respect your data and your business.</span></li>
                    </ul>
                </div>
            </div>

            <!-- RIGHT COLUMN: The Form -->
            <div class="premium-form-panel booking-scroll-reveal" style="--reveal-delay: 120ms;">
                
                <?php if ($formResult): ?>
                    <?php if ($formResult['success']): ?>
                        <div class="form-alert success" style="margin-bottom: 24px;">
                            <i class="bi bi-check-circle-fill"></i>
                            <div><strong>Booking Requested!</strong><br><?= e($formResult['message']) ?></div>
                        </div>
                    <?php else: ?>
                        <div class="form-alert error" style="margin-bottom: 24px;">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <div><?= e($formResult['message']) ?></div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <h2>Schedule Your Session</h2>
                <p>Fill out the details below to lock in your preferred time.</p>

                <form method="post" action="<?= SITE_URL ?>/book-a-call.php" data-validate="true" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <div class="hp-field"><label>Website (leave blank)</label><input type="text" name="website_url" tabindex="-1" autocomplete="off"></div>

                    <!-- Step 1 -->
                    <div class="premium-form-section booking-scroll-reveal" style="--reveal-delay: 160ms;">
                        <h4><span>1</span> Your Details</h4>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="full_name">Full Name <span class="req">*</span></label>
                                <input type="text" id="full_name" name="full_name" required maxlength="150" placeholder="John Doe" value="<?= e($_POST['full_name'] ?? '') ?>">
                                <?php if (isset($formResult['errors']['full_name'])): ?><div class="form-error"><?= e($formResult['errors']['full_name']) ?></div><?php endif; ?>
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address <span class="req">*</span></label>
                                <input type="email" id="email" name="email" required maxlength="200" placeholder="john@company.com" value="<?= e($_POST['email'] ?? '') ?>">
                                <?php if (isset($formResult['errors']['email'])): ?><div class="form-error"><?= e($formResult['errors']['email']) ?></div><?php endif; ?>
                            </div>
                        </div>

                        <div class="form-row" style="margin-bottom: 0;">
                            <div class="form-group">
                                <label for="phone">Phone / WhatsApp</label>
                                <input type="text" id="phone" name="phone" maxlength="50" placeholder="+1 234 567 8900" value="<?= e($_POST['phone'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label for="company">Company (Optional)</label>
                                <input type="text" id="company" name="company" maxlength="150" placeholder="Company Name" value="<?= e($_POST['company'] ?? '') ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="premium-form-section booking-scroll-reveal" style="--reveal-delay: 220ms;">
                        <h4><span>2</span> Your Goals</h4>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="country">Country / Timezone <span class="req">*</span></label>
                                <select id="country" name="country" required>
                                    <option value="">— Select Region —</option>
                                    <option value="United States (EST)" <?= (isset($_POST['country']) &&$_POST['country'] == 'United States (EST)') ? 'selected' : '' ?>>United States (EST)</option>
                                    <option value="United States (PST)" <?= (isset($_POST['country']) &&$_POST['country'] == 'United States (PST)') ? 'selected' : '' ?>>United States (PST)</option>
                                    <option value="United Kingdom (GMT)" <?= (isset($_POST['country']) &&$_POST['country'] == 'United Kingdom (GMT)') ? 'selected' : '' ?>>United Kingdom (GMT)</option>
                                    <option value="Pakistan (PKT)" <?= (isset($_POST['country']) &&$_POST['country'] == 'Pakistan (PKT)') ? 'selected' : '' ?>>Pakistan (PKT)</option>
                                    <option value="UAE (GST)" <?= (isset($_POST['country']) &&$_POST['country'] == 'UAE (GST)') ? 'selected' : '' ?>>UAE (GST)</option>
                                    <option value="Australia (AEST)" <?= (isset($_POST['country']) &&$_POST['country'] == 'Australia (AEST)') ? 'selected' : '' ?>>Australia (AEST)</option>
                                    <option value="Other" <?= (isset($_POST['country']) &&$_POST['country'] == 'Other') ? 'selected' : '' ?>>Other</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="serviceSelect">Service of Interest</label>
                                <select id="serviceSelect" name="service_interest">
                                    <option value="">— Select a service —</option>
                                    <?php foreach ($servicesList as$svc): ?>
                                        <?php
                                        $selected = '';
                                        if ($preselect_service === $svc['slug'] ||$preselect_service === $svc['title']) {$selected = 'selected'; }
                                        if (isset($_POST['service_interest']) &&$_POST['service_interest'] === $svc['slug']) {$selected = 'selected'; }
                                        ?>
                                        <option value="<?= e($svc['slug']) ?>" <?= $selected ?>><?= e($svc['title']) ?></option>
                                    <?php endforeach; ?>
                                    <option value="multiple" <?= (isset($_POST['service_interest']) &&$_POST['service_interest'] === 'multiple') ? 'selected' : '' ?>>Multiple Services</option>
                                    <option value="not-sure" <?= (isset($_POST['service_interest']) &&$_POST['service_interest'] === 'not-sure') ? 'selected' : '' ?>>Not sure yet</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="premium-form-section booking-scroll-reveal" style="--reveal-delay: 280ms;">
                        <h4><span>3</span> Date & Time</h4>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="preferred_date">Preferred Date <span class="req">*</span></label>
                                <input type="date" id="preferred_date" name="preferred_date" required min="<?= e($minDate) ?>" max="<?= e($maxDate) ?>" value="<?= e($_POST['preferred_date'] ?? $minDate) ?>">
                                <?php if (isset($formResult['errors']['preferred_date'])): ?><div class="form-error"><?= e($formResult['errors']['preferred_date']) ?></div><?php endif; ?>
                            </div>
                            <div class="form-group">
                                <label>Preferred Time <span class="req">*</span></label>
                                <div class="time-slots" style="grid-template-columns: repeat(4, 1fr); gap: 6px;">
                                    <?php
                                    $selectedTime =$_POST['preferred_time'] ?? '';
                                    foreach ($timeSlots as $slot):$val = $slot[0];$label = $slot[1];$checked = ($selectedTime ===$val) ? 'checked' : '';
                                    ?>
                                        <div class="time-slot">
                                            <input type="radio" name="preferred_time" id="time_<?= e(str_replace(':', '', $val)) ?>" value="<?= e($val) ?>" <?= $checked ?> required>
                                            <label for="time_<?= e(str_replace(':', '', $val)) ?>" style="padding: 8px 4px; font-size: 12px;"><?= e($label) ?></label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <?php if (isset($formResult['errors']['preferred_time'])): ?><div class="form-error"><?= e($formResult['errors']['preferred_time']) ?></div><?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Step 4 -->
                    <div class="premium-form-section booking-scroll-reveal" style="--reveal-delay: 340ms; margin-bottom: 32px;">
                        <h4><span>4</span> Final Details</h4>
                        <div class="form-group">
                            <label for="notes">Notes or Questions</label>
                            <textarea id="notes" name="notes" maxlength="3000" placeholder="What are your main goals for this call?" style="min-height: 90px;"><?= e($_POST['notes'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <button type="submit" class="btn-ft btn-primary-ft" data-magnetic style="width: 100%; justify-content: center; padding: 18px; font-size: 1.1rem;">
                        <i class="bi bi-calendar-check"></i> Confirm Booking Request
                    </button>
                </form>

            </div>

        </div>
    </div>
</section>

<!-- ============ FAQ ============ -->
<div class="booking-scroll-reveal" style="--reveal-delay: 80ms;">
    <?php $faq_page = 'book-a-call'; ?>
    <?php require_once __DIR__ . '/includes/faq-widget.php'; ?>
</div>

<!-- ============ CTA BANNER ============ -->
<style>
    /* CTA spacing matching screenshot 2 */
    .cta-banner {
        margin-top: 48px;
        margin-bottom: 24px;
    }
    .cta-banner .cta-actions {
        margin-top: 24px;
        gap: 14px;
    }
    @media (max-width: 768px) {
        .cta-banner {
            margin-top: 32px;
        }
    }

    /* FORCE PAGE CTA BUTTONS TO MATCH HOME PAGE PURPLE STYLE */
    .cta-banner .btn-primary-ft {
        background: #8B5CF6 !important; 
        color: #ffffff !important;
        border: 1.5px solid #8B5CF6 !important;
        box-shadow: 0 4px 15px rgba(139, 92, 246, 0.4) !important;
    }
    .cta-banner .btn-primary-ft:hover {
        background: #ffffff !important;      
        border-color: #ffffff !important;    
        color: #4C1D95 !important;           
        transform: translateY(-2px);         
        box-shadow: 0 10px 40px rgba(255, 255, 255, 0.2) !important; 
    }
    .cta-banner .btn-outline-ft {
        background: transparent !important; 
        color: #ffffff !important;
        border: 1.5px solid #ffffff !important;
        backdrop-filter: none !important;
    }
    .cta-banner .btn-outline-ft:hover {
        background: #ffffff !important;
        color: #4C1D95 !important;
        border-color: #ffffff !important;
        transform: translateY(-2px);
    }
</style>

<section class="section-sm" style="padding-top: 0;">
    <div class="container-ft">
        <div class="cta-banner reveal booking-scroll-reveal" style="--reveal-delay: 120ms;">
            <h2>Prefer to Talk on a Call?</h2>
            <p>
                Book a free 30-minute consultation and let's discuss your goals in detail.
            </p>
            <div class="cta-actions">
                <a href="<?= SITE_URL ?>/contact.php" class="btn-ft btn-primary-ft" data-magnetic>
                    <i class="bi bi-envelope"></i> Send a Message Instead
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
    const revealEls = document.querySelectorAll('.booking-scroll-reveal');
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
    const allPackages = Array.from(packageSelect.options);
    function filterPackages() {
        const selectedServiceText = serviceSelect.options[serviceSelect.selectedIndex]?.text || '';
        packageSelect.innerHTML = '';
        packageSelect.appendChild(allPackages[0]);
        allPackages.forEach(function(option) {
            if (option.value === '') return; 
            const pkgService = option.getAttribute('data-service');
            if (selectedServiceText === '' || selectedServiceText.includes('Other') || selectedServiceText.includes('Select a service')) {
                packageSelect.appendChild(option);
            } else if (pkgService === selectedServiceText) {
                packageSelect.appendChild(option);
            }
        });
    }
    filterPackages();
    serviceSelect.addEventListener('change', filterPackages);
});
</script>

<script src="<?= SITE_URL ?>/assets/js/forms.js"></script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>