<?php
/**
 * Terms & Conditions — Alive Edition
 * Location: terms.php
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$site_name        = get_setting($pdo, 'site_name', 'THINKINK Digital Solution');
$page_title       = 'Terms & Conditions | ' . $site_name;
$page_description = 'Terms and conditions for using ' . $site_name . ' services.';
$current_page     = '';

require_once __DIR__ . '/includes/header.php';
?>

<!-- ============ PAGE HERO (LARGE & CENTERED) ============ -->
<style>
    .terms-hero {
        min-height: 60vh;
        display: flex;
        align-items: center;
        padding-top: 140px;
        padding-bottom: 60px;
        position: relative;
        text-align: center;
        background: transparent;
    }
    .terms-hero .page-hero-inner {
        max-width: 900px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .terms-hero .breadcrumb {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-bottom: 30px;
        color: #fff;
    }
    .terms-hero .breadcrumb a, 
    .terms-hero .breadcrumb span {
        color: #fff;
        opacity: 0.8;
    }
    .terms-hero .about-hero-badge {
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
    .terms-hero .about-hero-title {
        font-size: clamp(2.5rem, 5vw, 4rem);
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 24px;
        letter-spacing: -0.02em;
        color: #fff;
        text-shadow: 0 4px 20px rgba(0,0,0,0.5);
    }
    .terms-hero .about-hero-lead {
        font-size: 1.25rem;
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.85);
        max-width: 700px;
        margin: 0 auto;
        text-shadow: 0 2px 10px rgba(0,0,0,0.5);
    }
</style>

<section class="page-hero terms-hero">
    <div class="container-ft">
        <div class="page-hero-inner">
            <div class="breadcrumb">
                <a href="<?= SITE_URL ?>/index.php">Home</a>
                <span class="sep">/</span>
                <span>Terms</span>
            </div>

            <div class="about-hero-badge">Legal Information</div>

            <h1 class="about-hero-title" data-letter-reveal>Terms &amp; Conditions</h1>

            <p class="about-hero-lead">
                Please read these terms carefully before using our services.
            </p>
        </div>
    </div>
</section>

<section class="section section-legal">
    <div class="container-ft">
        <div class="alive-legal-layout">
            
            <!-- Sticky Sidebar Navigation -->
            <div class="alive-legal-sidebar">
                <div class="alive-nav-box">
                    <h4>Contents</h4>
                    <ul>
                        <li><a href="#acceptance" class="active" data-magnetic data-magnetic-strength="15">1. Acceptance of Terms</a></li>
                        <li><a href="#services" data-magnetic data-magnetic-strength="15">2. Services</a></li>
                        <li><a href="#payments" data-magnetic data-magnetic-strength="15">3. Payments</a></li>
                        <li><a href="#obligations" data-magnetic data-magnetic-strength="15">4. Obligations of Client</a></li>
                        <li><a href="#ip" data-magnetic data-magnetic-strength="15">5. Intellectual Property</a></li>
                        <li><a href="#liability" data-magnetic data-magnetic-strength="15">6. Limitation of Liability</a></li>
                        <li><a href="#termination" data-magnetic data-magnetic-strength="15">7. Termination</a></li>
                        <li><a href="#modification" data-magnetic data-magnetic-strength="15">8. Modification of Terms</a></li>
                        <li><a href="#contact" data-magnetic data-magnetic-strength="15">9. Contact Information</a></li>
                    </ul>
                </div>
                
                <div class="alive-nav-box mt-4" style="text-align: center; padding: 20px;">
                    <i class="bi bi-file-earmark-text" style="font-size: 32px; color: #8b5cf6; margin-bottom: 12px; display: block;"></i>
                    <p style="font-size: 0.85rem; color: #94a3b8; margin-bottom: 0;">By using our website, you agree to these legally binding terms.</p>
                </div>
            </div>

            <!-- Main Content -->
            <div class="alive-legal-content">

                <div class="alive-block" id="acceptance">
                    <div class="alive-block-icon"><i class="bi bi-check-circle"></i></div>
                    <h2>1. Acceptance of Terms</h2>
                    <p>By accessing or utilizing the services of our website or services, you hereby agree to be bound by these Terms. In case you disagree, please refrain from using our services.</p>
                </div>

                <div class="alive-block" id="services">
                    <div class="alive-block-icon"><i class="bi bi-briefcase"></i></div>
                    <h2>2. Services</h2>
                    <p>We provide online marketing services like SEO, social media management, paid marketing, web development, and consultation on those topics. Deliverables and timeframes of deliverables shall be defined in individual contracts.</p>
                </div>

                <div class="alive-block" id="payments">
                    <div class="alive-block-icon"><i class="bi bi-credit-card"></i></div>
                    <h2>3. Payments</h2>
                    <p>The terms of payment shall be determined in your contract with us. The invoice is due as mentioned therein. Our services might be suspended in case of late payment.</p>
                </div>

                <div class="alive-block" id="obligations">
                    <div class="alive-block-icon"><i class="bi bi-person-check"></i></div>
                    <h2>4. Obligations of Client</h2>
                    <p>You agree to:</p>
                    <ul class="alive-list">
                        <li data-magnetic><i class="bi bi-check2"></i> <span>Provision of correct information</span></li>
                        <li data-magnetic><i class="bi bi-check2"></i> <span>Quick response to our communication</span></li>
                        <li data-magnetic><i class="bi bi-check2"></i> <span>Provision of access, materials, or content for services</span></li>
                    </ul>
                </div>

                <div class="alive-block" id="ip">
                    <div class="alive-block-icon"><i class="bi bi-c-circle"></i></div>
                    <h2>5. Intellectual Property Rights</h2>
                    <p>Except for cases where it is specifically agreed upon, all deliverables (designs, content, code) will be your property upon completion of your full payment. Our proprietary techniques, tools, and procedures will be our intellectual property.</p>
                </div>

                <div class="alive-block" id="liability">
                    <div class="alive-block-icon"><i class="bi bi-exclamation-triangle"></i></div>
                    <h2>6. Limitation of Liability</h2>
                    <p>We provide our services with reasonable care and skill. But we cannot assure specific results from the marketing campaign. We will not have any liability beyond the fees that you have paid for the concerned service.</p>
                </div>

                <div class="alive-block" id="termination">
                    <div class="alive-block-icon"><i class="bi bi-x-circle"></i></div>
                    <h2>7. Termination</h2>
                    <p>We can terminate the services with your written notice in accordance with your contract. Fees of services provided till the termination date will be due.</p>
                </div>

                <div class="alive-block" id="modification">
                    <div class="alive-block-icon"><i class="bi bi-arrow-repeat"></i></div>
                    <h2>8. Modification of Terms of Service</h2>
                    <p>We may modify these terms at any time. Continued usage of services after modification shall be an acceptance of modified terms of service.</p>
                </div>

                <div class="alive-block" id="contact">
                    <div class="alive-block-icon"><i class="bi bi-envelope-paper"></i></div>
                    <h2>9. Contact Information</h2>
                    <p>To contact us regarding these terms:</p>
                    
                    <div class="alive-contact-grid">
                        <a href="mailto:Thinkinksolution@gmail.com" class="alive-contact-card">
                            <div class="acc-icon"><i class="bi bi-envelope-fill"></i></div>
                            <div class="acc-text">
                                <span>Email Us</span>
                                <strong>Thinkinksolution@gmail.com</strong>
                            </div>
                        </a>
                        <a href="tel:0321-2933831" class="alive-contact-card">
                            <div class="acc-icon"><i class="bi bi-telephone-fill"></i></div>
                            <div class="acc-text">
                                <span>Call Us</span>
                                <strong>+92 321-2933831</strong>
                            </div>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- ============ FAQ ============ -->
<?php $faq_page = 'legal'; ?>
<?php require_once __DIR__ . '/includes/faq-widget.php'; ?>

<!-- ============ CTA BANNER ============ -->
<section class="section-sm" style="padding-top: 0;">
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Smooth Scroll for Sidebar
    var sidebarLinks = document.querySelectorAll('.alive-nav-box a');
    sidebarLinks.forEach(function(link) {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            var targetId = this.getAttribute('href');
            var targetBlock = document.querySelector(targetId);
            if (targetBlock) {
                window.scrollTo({
                    top: targetBlock.offsetTop - 120,
                    behavior: 'smooth'
                });
            }
        });
    });

    // 2. Active State on Scroll
    var blocks = document.querySelectorAll('.alive-block');
    window.addEventListener('scroll', function() {
        var current = '';
        blocks.forEach(function(block) {
            var blockTop = block.offsetTop - 200;
            if (window.scrollY >= blockTop) {
                current = block.getAttribute('id');
            }
        });
        
        sidebarLinks.forEach(function(link) {
            link.classList.remove('active');
            if (link.getAttribute('href') === '#' + current) {
                link.classList.add('active');
            }
        });
    });
});
</script>

<style>
.alive-legal-layout {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 50px;
    align-items: start;
}

.alive-legal-sidebar {
    position: sticky;
    top: 100px;
}

.alive-nav-box {
    background: rgba(20, 20, 30, 0.6);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(139, 92, 246, 0.2);
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}

.alive-nav-box h4 {
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 2px;
    color: #64748b;
    margin-bottom: 16px;
    padding-bottom: 12px;
    border-bottom: 1px solid rgba(255,255,255,0.08);
}

.alive-nav-box ul {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.alive-nav-box a {
    display: block;
    color: #94a3b8;
    text-decoration: none;
    font-size: 0.9rem;
    padding: 8px 12px;
    border-radius: 8px;
    transition: all 0.3s ease;
    border-left: 2px solid transparent;
}

.alive-nav-box a:hover,
.alive-nav-box a.active {
    color: #fff;
    background: rgba(139, 92, 246, 0.15);
    border-left-color: #8b5cf6;
    transform: translateX(4px);
}

.alive-legal-content {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

.alive-block {
    background: linear-gradient(145deg, rgba(30, 41, 59, 0.3) 0%, rgba(15, 23, 42, 0.6) 100%);
    border: 1px solid rgba(255, 255, 255, 0.05);
    border-radius: 20px;
    padding: 36px;
    position: relative;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
    scroll-margin-top: 120px;
    will-change: transform;
}

.alive-block:hover {
    border-color: rgba(139, 92, 246, 0.4);
    box-shadow: 0 15px 35px rgba(0,0,0,0.4), inset 0 0 20px rgba(139, 92, 246, 0.05);
}

.alive-block-icon {
    width: 44px;
    height: 44px;
    background: rgba(139, 92, 246, 0.1);
    border: 1px solid rgba(139, 92, 246, 0.3);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #c4b5fd;
    font-size: 1.2rem;
    margin-bottom: 20px;
    transition: all 0.3s ease;
}

.alive-block:hover .alive-block-icon {
    background: #8b5cf6;
    color: #fff;
    box-shadow: 0 0 15px rgba(139, 92, 246, 0.5);
}

.alive-block h2 {
    font-size: 1.3rem;
    color: #f8fafc;
    margin-bottom: 16px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 10px;
}

.alive-block p {
    color: #94a3b8;
    line-height: 1.8;
    font-size: 1rem;
    margin-bottom: 0;
}

.alive-list {
    list-style: none;
    padding: 0;
    margin: 20px 0 0 0;
    display: grid;
    grid-template-columns: 1fr;
    gap: 12px;
}

.alive-list li {
    display: flex;
    align-items: center;
    gap: 12px;
    background: rgba(255,255,255,0.03);
    padding: 14px 18px;
    border-radius: 10px;
    color: #cbd5e1;
    font-size: 0.95rem;
    border: 1px solid rgba(255,255,255,0.02);
    transition: background 0.2s ease;
}

.alive-list li:hover {
    background: rgba(255,255,255,0.06);
}

.alive-list li i {
    color: #8b5cf6;
    font-size: 1.1rem;
    flex-shrink: 0;
}

.alive-contact-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    margin-top: 24px;
}

.alive-contact-card {
    display: flex;
    align-items: center;
    gap: 14px;
    background: rgba(139, 92, 246, 0.05);
    border: 1px solid rgba(139, 92, 246, 0.2);
    padding: 16px;
    border-radius: 14px;
    text-decoration: none;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
    will-change: transform;
}

.alive-contact-card:hover {
    background: rgba(139, 92, 246, 0.15);
    border-color: #8b5cf6;
}

.acc-icon {
    width: 40px;
    height: 40px;
    background: rgba(139, 92, 246, 0.2);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #c4b5fd;
    font-size: 1.1rem;
}

.acc-text {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.acc-text span {
    font-size: 0.75rem;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.acc-text strong {
    color: #fff;
    font-size: 0.95rem;
    font-weight: 600;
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

@media (max-width: 900px) {
    .alive-legal-layout {
        grid-template-columns: 1fr;
    }
    .alive-legal-sidebar {
        display: none;
    }
}

@media (max-width: 768px) {
    .cta-banner {
        margin-top: 32px;
    }
}

@media (max-width: 600px) {
    .alive-contact-grid {
        grid-template-columns: 1fr;
    }
    .alive-block {
        padding: 24px;
    }
}
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>