<?php
/**
 * THINKINK Digital Solution — About Page (Ultra-Premium Edition)
 * Location: about.php
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$site_name = get_setting($pdo, 'site_name', 'THINKINK Digital Solution');

$page_title       = 'About Us | ' . $site_name;
$page_description = 'Learn about ' . $site_name . ' — a global digital marketing agency serving businesses in USA, UK, Pakistan and worldwide with strategy, creativity, and measurable results.';
$current_page     = 'about';

require_once __DIR__ . '/includes/header.php';
?>

<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/about.css?v=<?= filemtime(__DIR__ . '/assets/css/about.css') ?>">

<style>
    .about-hero {
        position: relative;
        overflow: hidden;
    }
    .about-hero::before,
    .about-hero::after {
        opacity: 0.25 !important;
        filter: brightness(1.25) contrast(1.05);
    }
    /* Remove the thin separator line above the stats row (150+ / $50M+ / 12+) */
    .about-hero .hero-metrics,
    .about-hero .about-hero-lead {
        border-top: 0 !important;
        border-bottom: 0 !important;
        box-shadow: none !important;
    }
    .about-hero .hero-metrics::before,
    .about-hero .hero-metrics::after {
        display: none !important;
    }
    #about-hero-3d-canvas {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        z-index: 1;
        pointer-events: none;
        background: transparent;
        opacity: 0.22;
    }
    .about-hero > .container-ft {
        position: relative;
        z-index: 2;
    }
    @media (prefers-reduced-motion: reduce) {
        #about-hero-3d-canvas {
            opacity: 0.12;
        }
    }
</style>

<!-- ============ PAGE HERO ============ -->
<section class="page-hero about-hero">
    <canvas id="about-hero-3d-canvas" aria-hidden="true"></canvas>
    <div class="container-ft">
        <div class="page-hero-inner">
            <div class="breadcrumb">
                <a href="<?= SITE_URL ?>/index.php">Home</a>
                <span class="sep">/</span>
                <span>About Us</span>
            </div>
            
            <div class="about-hero-badge">Est. 2018 — Global Impact</div>
            
            <h1 class="about-hero-title" data-letter-reveal>
                We Don't Build Campaigns.<br>
                <span class="text-gradient">We Engineer Growth.</span>
            </h1>
            
            <p class="about-hero-lead">
                <?= e($site_name) ?> is a full-stack digital growth partner for ambitious brands. 
                We blend data-driven strategy, world-class design, and relentless optimization 
                to turn your online presence into a revenue engine.
            </p>
            
            <div class="hero-metrics">
                <div class="hm-item">
                    <span class="hm-num">150+</span>
                    <span class="hm-label">Brands Scaled</span>
                </div>
                <div class="hm-item">
                    <span class="hm-num">$50M+</span>
                    <span class="hm-label">Revenue Generated</span>
                </div>
                <div class="hm-item">
                    <span class="hm-num">12+</span>
                    <span class="hm-label">Countries Served</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============ THE MANIFESTO ============ -->
<section class="section">
    <div class="container-ft">
        <div class="manifesto-grid">
            
            <div class="manifesto-left">
                <span class="section-eyebrow">The Manifesto</span>
                <h2 class="editorial-heading">Tired of agencies that promise the world and deliver nothing?</h2>
            </div>
            
            <div class="manifesto-right">
                <p class="editorial-lead">
                    So were we. That's why we built <?= e($site_name) ?> differently.
                </p>
                <p class="editorial-body">
                    Most agencies sell you "impressions" and "likes." We sell you pipeline, revenue, and market dominance. 
                    We operate as an extension of your team — not an external vendor.
                </p>
                <p class="editorial-body">
                    We don't hide behind jargon or vanity metrics. We show you exactly where every dollar goes, 
                    what it returned, and how we're scaling it next. If a strategy doesn't perform, we pivot immediately.
                </p>
                
                <div class="manifesto-highlight">
                    <div class="mh-icon"><i class="bi bi-lightning-charge-fill"></i></div>
                    <div class="mh-text">
                        <strong>Our promise is simple:</strong> If we don't believe we can beat your current results, we'll tell you on the first call.
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</section>

<!-- ============ THE PILLARS (BENTO BOX) ============ -->
<section class="section why-us">
    <div class="container-ft">
        
        <div class="section-header text-center">
            <span class="section-eyebrow">The Four Pillars</span>
            <h2 class="section-title">The Framework Behind Every Win</h2>
            <p class="section-sub">Every campaign, website, and ad we build is rooted in these four unbreakable principles.</p>
        </div>

        <div class="bento-grid">
            <div class="bento-card bento-large">
                <div class="bento-icon"><i class="bi bi-graph-up-arrow"></i></div>
                <h3>Relentless ROI Focus</h3>
                <p>We measure success in one currency: return on investment. Every click, impression, and dollar is tracked against your bottom line. If it doesn't drive revenue, we kill it.</p>
                <div class="bento-visual-chart">
                    <div class="chart-bar" style="height: 20%"></div>
                    <div class="chart-bar" style="height: 40%"></div>
                    <div class="chart-bar" style="height: 65%"></div>
                    <div class="chart-bar" style="height: 85%"></div>
                    <div class="chart-bar active" style="height: 100%"></div>
                </div>
            </div>
            <div class="bento-card">
                <div class="bento-icon"><i class="bi bi-shield-lock"></i></div>
                <h3>Radical Transparency</h3>
                <p>No hidden fees, no black-box reporting. You get live dashboards, clear communication, and full ownership of all assets we create.</p>
            </div>
            <div class="bento-card">
                <div class="bento-icon"><i class="bi bi-cpu"></i></div>
                <h3>Data Over Ego</h3>
                <p>We let the numbers decide. If our favorite ad creative flops and a wild new idea wins, we scale the winner and kill our ego.</p>
            </div>
            <div class="bento-card bento-wide">
                <div class="bento-icon"><i class="bi bi-people-fill"></i></div>
                <h3>True Partnership</h3>
                <p>We don't operate like a vendor. We act as your in-house growth team. We celebrate your wins as our own because we are fully invested in your long-term success.</p>
                <div class="bento-avatars">
                    <div class="avatar">H</div>
                    <div class="avatar">S</div>
                    <div class="avatar">R</div>
                    <div class="avatar">+5</div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- ============ THE TIMELINE ============ -->
<section class="section">
    <div class="container-ft">
        
        <div class="section-header">
            <span class="section-eyebrow">The Journey</span>
            <h2 class="section-title">From Startup to Global Agency</h2>
        </div>

        <div class="timeline">
            <div class="timeline-line"></div>
            <div class="timeline-item left">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <span class="timeline-year">2018</span>
                    <h4>The Spark</h4>
                    <p>Started as a two-person team in a small apartment with a simple goal: prove that ethical, data-driven marketing beats the old agency model.</p>
                </div>
            </div>
            <div class="timeline-item right">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <span class="timeline-year">2020</span>
                    <h4>Going Global</h4>
                    <p>Expanded operations to serve clients in the UK and USA. Adapted our strategies to handle multi-currency, global scaling, and international ad networks.</p>
                </div>
            </div>
            <div class="timeline-item left">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <span class="timeline-year">2023</span>
                    <h4>The Full-Stack Shift</h4>
                    <p>Realized that marketing alone isn't enough. We built a specialized in-house team to handle Web Development, SEO, and custom Analytics dashboards.</p>
                </div>
            </div>
            <div class="timeline-item right">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <span class="timeline-year">Today</span>
                    <h4>A Global Growth Partner</h4>
                    <p>Now managing millions in ad spend across 12+ countries, helping brands scale predictably through our proprietary Growth Framework.</p>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- ============ FAQ ============ -->
<?php $faq_page = 'about'; ?>
<?php require_once __DIR__ . '/includes/faq-widget.php'; ?>

<!-- ============ CTA ============ -->
<section class="section-sm">
    <div class="container-ft">
        <div class="cta-banner reveal">
            <h2>Let's Build Your Growth Engine</h2>
            <p>
                Book a free strategy call. We'll audit your current setup, identify immediate 
                opportunities, and show you exactly how we'd scale your brand.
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

<script type="module">
import * as THREE from 'https://cdn.jsdelivr.net/npm/three@0.187.0/build/three.module.min.js';

const canvas = document.getElementById('about-hero-3d-canvas');
const heroSection = canvas ? canvas.closest('.about-hero') : null;
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (canvas && heroSection && !prefersReducedMotion) {
    let renderer;
    try {
        renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true });
    } catch (err) {
        renderer = null;
    }

    if (renderer) {
        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(50, 1, 0.1, 100);
        camera.position.set(0, 0, 7.5);

        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
        renderer.setClearColor(0x000000, 0);

        const ambientLight = new THREE.AmbientLight(0xc4b5fd, 0.7);
        scene.add(ambientLight);

        const violetLight = new THREE.PointLight(0x8b5cf6, 2.2, 25);
        violetLight.position.set(4, 3, 5);
        scene.add(violetLight);

        const cyanLight = new THREE.PointLight(0x6366f1, 1.8, 25);
        cyanLight.position.set(-4, -3, 4);
        scene.add(cyanLight);

        // Ambient Particle Cloud (wireframe ball + ring removed)
        const particleCount = 360;
        const positions = new Float32Array(particleCount * 3);
        for (let i = 0; i < particleCount; i++) {
            const i3 = i * 3;
            const radius = 3.2 + Math.random() * 5.5;
            const theta = Math.random() * Math.PI * 2;
            const phi = Math.acos(2 * Math.random() - 1);
            positions[i3]     = radius * Math.sin(phi) * Math.cos(theta);
            positions[i3 + 1] = radius * Math.sin(phi) * Math.sin(theta) * 0.75;
            positions[i3 + 2] = radius * Math.cos(phi) - 1.2;
        }
        const particleGeo = new THREE.BufferGeometry();
        particleGeo.setAttribute('position', new THREE.BufferAttribute(positions, 3));
        const particleMat = new THREE.PointsMaterial({
            color: 0xddd6fe,
            size: 0.04,
            transparent: true,
            opacity: 0.32
        });
        const particles = new THREE.Points(particleGeo, particleMat);
        scene.add(particles);

        function resizeScene() {
            const rect = heroSection.getBoundingClientRect();
            const width = Math.max(rect.width, 1);
            const height = Math.max(rect.height, 1);
            camera.aspect = width / height;
            camera.updateProjectionMatrix();
            renderer.setSize(width, height, false);
        }

        resizeScene();
        window.addEventListener('resize', resizeScene, { passive: true });

        const pointer = { x: 0, y: 0, targetX: 0, targetY: 0 };
        window.addEventListener('pointermove', (e) => {
            const rect = heroSection.getBoundingClientRect();
            if (rect.height <= 0) return;
            pointer.targetX = (e.clientX / Math.max(rect.width, 1)) * 2 - 1;
            pointer.targetY = -((e.clientY - rect.top) / rect.height) * 2 + 1;
        }, { passive: true });

        let scrollProgress = 0;
        window.addEventListener('scroll', () => {
            const rect = heroSection.getBoundingClientRect();
            scrollProgress = Math.min(Math.max(-rect.top / Math.max(rect.height, 1), 0), 1);
        }, { passive: true });

        let isVisible = true;
        if ('IntersectionObserver' in window) {
            const io = new IntersectionObserver((entries) => {
                isVisible = entries[0]?.isIntersecting ?? true;
            }, { threshold: 0.05 });
            io.observe(heroSection);
        }

        const clock = new THREE.Clock();
        let rafId = 0;

        function animate() {
            rafId = requestAnimationFrame(animate);
            if (!isVisible) return;

            const elapsed = clock.getElapsedTime();
            pointer.x += (pointer.targetX - pointer.x) * 0.05;
            pointer.y += (pointer.targetY - pointer.y) * 0.05;

            particles.rotation.y = elapsed * 0.03 + pointer.x * 0.12;
            particles.rotation.x = pointer.y * 0.08;

            camera.position.x = pointer.x * 0.55;
            camera.position.y = pointer.y * 0.4;
            camera.position.z = 7.5 + scrollProgress * 1.4;
            camera.lookAt(0, 0, -0.4);

            renderer.render(scene, camera);
        }

        animate();

        window.addEventListener('pagehide', () => {
            cancelAnimationFrame(rafId);
            renderer.dispose();
        }, { once: true });
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>