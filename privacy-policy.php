<?php
/**
 * Privacy Policy — Alive Edition
 * Location: privacy-policy.php
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$site_name         = get_setting($pdo, 'site_name', 'THINKINK Digital Solution');
$page_title        = 'Privacy Policy | ' . $site_name;
$page_description  = 'Privacy policy for ' . $site_name;
$current_page      = 'privacy';

require_once __DIR__ . '/includes/header.php';
?>

<!-- ============ PAGE HERO (LARGE & CENTERED) ============ -->
<style>
    .legal-hero {
        min-height: 60vh;
        display: flex;
        align-items: center;
        padding-top: 140px;
        padding-bottom: 60px;
        position: relative;
        text-align: center;
        background: transparent;
    }
    .legal-hero .page-hero-inner {
        max-width: 900px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .legal-hero .breadcrumb {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-bottom: 30px;
        color: #fff;
    }
    .legal-hero .breadcrumb a, 
    .legal-hero .breadcrumb span {
        color: #fff;
        opacity: 0.8;
    }
    .legal-hero .about-hero-badge {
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
    .legal-hero .about-hero-title {
        font-size: clamp(3rem, 6vw, 4.5rem);
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 24px;
        letter-spacing: -0.02em;
        color: #fff;
        text-shadow: 0 4px 20px rgba(0,0,0,0.5);
    }
    .legal-hero .about-hero-lead {
        font-size: 1.25rem;
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.85);
        max-width: 700px;
        margin: 0 auto;
        text-shadow: 0 2px 10px rgba(0,0,0,0.5);
    }
</style>

<section class="page-hero legal-hero">
    <div class="container-ft">
        <div class="page-hero-inner">
            <div class="breadcrumb">
                <a href="<?= SITE_URL ?>/index.php">Home</a>
                <span class="sep">/</span>
                <span>Privacy Policy</span>
            </div>

            <div class="about-hero-badge">Legal Information</div>

            <h1 class="about-hero-title" data-letter-reveal>Privacy Policy</h1>

            <p class="about-hero-lead">
                How we collect, use, and protect your information.
            </p>
        </div>
    </div>
</section>

<section class="section section-legal">
    <div class="container-ft">
        <div class="alive-legal-layout">
            
            <div class="alive-legal-sidebar">
                <div class="alive-nav-box">
                    <h4>Contents</h4>
                    <ul>
                        <li><a href="#intro" class="active" data-magnetic data-magnetic-strength="15">1. Introduction</a></li>
                        <li><a href="#collection" data-magnetic data-magnetic-strength="15">2. Information We Collect</a></li>
                        <li><a href="#usage" data-magnetic data-magnetic-strength="15">3. Use of Information</a></li>
                        <li><a href="#sharing" data-magnetic data-magnetic-strength="15">4. Information Sharing</a></li>
                        <li><a href="#protection" data-magnetic data-magnetic-strength="15">5. Data Protection</a></li>
                        <li><a href="#cookies" data-magnetic data-magnetic-strength="15">6. Cookies</a></li>
                        <li><a href="#rights" data-magnetic data-magnetic-strength="15">7. Your Rights</a></li>
                        <li><a href="#contact" data-magnetic data-magnetic-strength="15">8. Contact Us</a></li>
                    </ul>
                </div>
                
                <div class="alive-nav-box mt-4" style="text-align: center; padding: 20px;">
                    <i class="bi bi-shield-check" style="font-size: 32px; color: #8b5cf6; margin-bottom: 12px; display: block;"></i>
                    <p style="font-size: 0.85rem; color: #94a3b8; margin-bottom: 0;">Your data is encrypted and secured using enterprise-grade protocols.</p>
                </div>
            </div>

            <div class="alive-legal-content">

                <div class="alive-block" id="intro">
                    <div class="alive-block-icon"><i class="bi bi-info-circle"></i></div>
                    <h2>1. Introduction</h2>
                    <p><?= e($site_name) ?> ("we", "us", "our") respects your privacy. This policy provides information about what type of information we collect about you and how we use it.</p>
                </div>

                <div class="alive-block" id="collection">
                    <div class="alive-block-icon"><i class="bi bi-folder2-open"></i></div>
                    <h2>2. Information We Collect</h2>
                    <p>Contacting us and making an appointment with us, we may gather such information from you as follows:</p>
                    <ul class="alive-list">
                        <li data-magnetic><i class="bi bi-person"></i> <span>Hamza Salman</span></li>
                        <li data-magnetic><i class="bi bi-envelope"></i> <span>Thinkinksolution@gmail.com</span></li>
                        <li data-magnetic><i class="bi bi-telephone"></i> <span>+92 321-2933831</span></li>
                        <li data-magnetic><i class="bi bi-building"></i> <span><?= e($site_name) ?></span></li>
                        <li data-magnetic><i class="bi bi-chat-left-text"></i> <span>Information from your inquiry or message</span></li>
                    </ul>
                </div>

                <div class="alive-block" id="usage">
                    <div class="alive-block-icon"><i class="bi bi-gear"></i></div>
                    <h2>3. Use of Information</h2>
                    <p>Information is used for:</p>
                    <ul class="alive-list">
                        <li data-magnetic><i class="bi bi-check-circle"></i> <span>Answering your inquiries</span></li>
                        <li data-magnetic><i class="bi bi-check-circle"></i> <span>Organizing and conducting consultations</span></li>
                        <li data-magnetic><i class="bi bi-check-circle"></i> <span>Providing our services to you</span></li>
                        <li data-magnetic><i class="bi bi-check-circle"></i> <span>Giving information about the process of implementing your project</span></li>
                    </ul>
                </div>

                <div class="alive-block" id="sharing">
                    <div class="alive-block-icon"><i class="bi bi-share"></i></div>
                    <h2>4. Information Sharing</h2>
                    <p>We neither sell nor give out any information you provide to us to any other person. We may disclose information only under the legal requirement or upon your prior consent.</p>
                </div>

                <div class="alive-block" id="protection">
                    <div class="alive-block-icon"><i class="bi bi-shield-lock"></i></div>
                    <h2>5. Data Protection</h2>
                    <p>We take necessary measures to make sure that the information is kept safe. It is kept in a secure manner and can be accessed only by the relevant people.</p>
                </div>

                <div class="alive-block" id="cookies">
                    <div class="alive-block-icon"><i class="bi bi-cookie"></i></div>
                    <h2>6. Cookies</h2>
                    <p>Our website uses cookies to improve the user experience. If you want to turn off the cookies usage, you can change the settings in your browser.</p>
                </div>

                <div class="alive-block" id="rights">
                    <div class="alive-block-icon"><i class="bi bi-person-check"></i></div>
                    <h2>7. Your Rights</h2>
                    <p>You have the right to access, correct, or delete the provided personal data. Feel free to contact us anytime if you would like to use your rights.</p>
                </div>

                <div class="alive-block" id="contact">
                    <div class="alive-block-icon"><i class="bi bi-envelope-paper"></i></div>
                    <h2>8. Contact Us</h2>
                    <p>If you require more information concerning this Privacy Policy, please contact us:</p>
                    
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
<?php $faq_page = 'privacy'; ?>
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
.alive-legal-layout { display: grid; grid-template-columns: 280px 1fr; gap: 50px; align-items: start; }
.alive-legal-sidebar { position: sticky; top: 100px; }
.alive-nav-box { background: rgba(20, 20, 30, 0.6); backdrop-filter: blur(12px); border: 1px solid rgba(139, 92, 246, 0.2); border-radius: 16px; padding: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
.alive-nav-box h4 { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 2px; color: #64748b; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid rgba(255,255,255,0.08); }
.alive-nav-box ul { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 8px; }
.alive-nav-box a { display: block; color: #94a3b8; text-decoration: none; font-size: 0.9rem; padding: 8px 12px; border-radius: 8px; transition: all 0.3s ease; border-left: 2px solid transparent; }
.alive-nav-box a:hover, .alive-nav-box a.active { color: #fff; background: rgba(139, 92, 246, 0.15); border-left-color: #8b5cf6; transform: translateX(4px); }
.alive-legal-content { display: flex; flex-direction: column; gap: 24px; }
.alive-block { background: linear-gradient(145deg, rgba(30, 41, 59, 0.3) 0%, rgba(15, 23, 42, 0.6) 100%); border: 1px solid rgba(255, 255, 255, 0.05); border-radius: 20px; padding: 36px; position: relative; transition: border-color 0.3s ease, box-shadow 0.3s ease; scroll-margin-top: 120px; will-change: transform; }
.alive-block:hover { border-color: rgba(139, 92, 246, 0.4); box-shadow: 0 15px 35px rgba(0,0,0,0.4), inset 0 0 20px rgba(139, 92, 246, 0.05); }
.alive-block-icon { width: 44px; height: 44px; background: rgba(139, 92, 246, 0.1); border: 1px solid rgba(139, 92, 246, 0.3); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #c4b5fd; font-size: 1.2rem; margin-bottom: 20px; transition: all 0.3s ease; }
.alive-block:hover .alive-block-icon { background: #8b5cf6; color: #fff; box-shadow: 0 0 15px rgba(139, 92, 246, 0.5); }
.alive-block h2 { font-size: 1.3rem; color: #f8fafc; margin-bottom: 16px; font-weight: 700; display: flex; align-items: center; gap: 10px; }
.alive-block p { color: #94a3b8; line-height: 1.8; font-size: 1rem; margin-bottom: 0; }
.alive-list { list-style: none; padding: 0; margin: 20px 0 0 0; display: grid; grid-template-columns: 1fr; gap: 12px; }
.alive-list li { display: flex; align-items: center; gap: 12px; background: rgba(255,255,255,0.03); padding: 14px 18px; border-radius: 10px; color: #cbd5e1; font-size: 0.95rem; border: 1px solid rgba(255,255,255,0.02); transition: background 0.2s ease; }
.alive-list li:hover { background: rgba(255,255,255,0.06); }
.alive-list li i { color: #8b5cf6; font-size: 1.1rem; flex-shrink: 0; }
.alive-contact-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 24px; }
.alive-contact-card { display: flex; align-items: center; gap: 14px; background: rgba(139, 92, 246, 0.05); border: 1px solid rgba(139, 92, 246, 0.2); padding: 16px; border-radius: 14px; text-decoration: none; transition: border-color 0.3s ease, box-shadow 0.3s ease; will-change: transform; }
.alive-contact-card:hover { background: rgba(139, 92, 246, 0.15); border-color: #8b5cf6; }
.acc-icon { width: 40px; height: 40px; background: rgba(139, 92, 246, 0.2); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #c4b5fd; font-size: 1.1rem; }
.acc-text { display: flex; flex-direction: column; gap: 2px; }
.acc-text span { font-size: 0.75rem; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; }
.acc-text strong { color: #fff; font-size: 0.95rem; font-weight: 600; }

/* CTA spacing matching screenshot 2 */
.cta-banner { margin-top: 48px; margin-bottom: 24px; }
.cta-banner .cta-actions { margin-top: 24px; gap: 14px; }

@media (max-width: 900px) { .alive-legal-layout { grid-template-columns: 1fr; } .alive-legal-sidebar { display: none; } }
@media (max-width: 768px) { .cta-banner { margin-top: 32px; } }
@media (max-width: 600px) { .alive-contact-grid { grid-template-columns: 1fr; } .alive-block { padding: 24px; } }
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>