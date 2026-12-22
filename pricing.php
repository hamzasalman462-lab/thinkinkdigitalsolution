<?php
/**
 * THINKINK Digital Solution — Pricing Page
 * Location: pricing.php
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$page_title       = 'Pricing | ' . get_setting($pdo, 'site_name', 'THINKINK Digital Solution');
$page_description = 'Transparent pricing for digital marketing services. Starter, Growth, and Enterprise plans built to fit every business stage.';
$current_page     = 'pricing';

$servicesWithPlans = [];
try {
    $stmt = $pdo->prepare("
        SELECT id, title, slug, icon, short_description, display_order
        FROM services
        WHERE is_published = 1
        ORDER BY display_order ASC, id ASC
    ");
    $stmt->execute();
    $servicesWithPlans = $stmt->fetchAll();

    if (!empty($servicesWithPlans)) {
        $stmt = $pdo->prepare("
            SELECT service_id, name, description, price_pkr, billing_period, features, is_featured
            FROM pricing_packages
            WHERE is_published = 1
            ORDER BY price_pkr ASC
        ");
        $stmt->execute();
        $allPlans = $stmt->fetchAll();
        
        $groupedPlans = [];
        foreach ($allPlans as $plan) {
            $serviceKey = (string)($plan['service_id'] ?? '');
            $groupedPlans[$serviceKey][] = $plan;
        }
        
        foreach ($servicesWithPlans as &$svc) {
            $svcKey = (string)($svc['id'] ?? '');
            $svc['plans'] = $groupedPlans[$svcKey] ?? [];
        }
        unset($svc);
    }
} catch (PDOException $e) {
    error_log('Pricing load error: ' . $e->getMessage());
}

$waNumber     = get_setting($pdo, 'whatsapp_number', '');
$contactEmail = get_setting($pdo, 'contact_email', '');

require_once __DIR__ . '/includes/header.php';
?>

<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/pricing.css?v=<?= filemtime(__DIR__ . '/assets/css/pricing.css') ?>">

<style>
.page-hero { padding: 135px 0 95px; min-height: 440px; display: flex; align-items: center; }
.service-plan-group { background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); margin-bottom: 20px; overflow: hidden; transition: var(--transition); }
.service-plan-group:hover { border-color: var(--border-strong); }
.service-plan-header { padding: 24px 30px; display: flex; justify-content: space-between; align-items: center; cursor: pointer; user-select: none; background: rgba(139, 92, 246, 0.03); }
.service-plan-header h3 { margin: 0; font-size: 20px; display: flex; align-items: center; gap: 16px; color: var(--off-white); }
.service-plan-header h3 i { color: var(--electric-purple); font-size: 24px; }
.service-plan-toggle { display: inline-flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 600; color: var(--electric-purple); }
.service-plan-toggle i { transition: transform 0.3s ease; }
.service-plan-group.open .service-plan-toggle i { transform: rotate(180deg); }
.service-plan-body { display: none; padding: 0 30px 30px; border-top: 1px solid rgba(139, 92, 246, 0.1); }
.service-plan-group.open .service-plan-body { display: block; animation: fadeInDropdown 0.3s ease forwards; }

.mini-pricing-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; padding-top: 24px; align-items: start; }
.mini-pricing-card { background: #0A0A0A; border: 1px solid rgba(139, 92, 246, 0.2); border-radius: 12px; padding: 24px; position: relative; display: flex; flex-direction: column; }
.mini-pricing-card.featured { border-color: var(--electric-purple); box-shadow: 0 0 20px rgba(139, 92, 246, 0.15); }
.mini-pricing-card h4 { font-size: 18px; margin: 0 0 8px; color: var(--off-white); }
.mini-price { font-size: 32px; font-family: 'Space Grotesk', sans-serif; font-weight: 700; color: var(--off-white); margin-bottom: 16px; display: flex; align-items: baseline; gap: 4px; }
.mini-price span { font-size: 14px; color: var(--text-muted); font-weight: 400; }

.mini-features { list-style: none; padding: 0; margin: 0 0 24px; }
.mini-features li { font-size: 13.5px; color: var(--text-secondary); margin-bottom: 8px; display: flex; gap: 8px; align-items: flex-start; }
.mini-features li i { color: var(--electric-purple); font-size: 14px; margin-top: 3px; }
@keyframes fadeInDropdown { from { opacity: 0; transform: translateY(-5px); } to { opacity: 1; transform: translateY(0); } }

@media (max-width: 768px) {
    .page-hero { padding: 115px 0 75px; min-height: 360px; }
    .mini-pricing-grid { grid-template-columns: 1fr; }
}
</style>

<section class="page-hero">
    <div class="container-ft">
        <div class="page-hero-inner">
            <div class="breadcrumb">
                <a href="<?= SITE_URL ?>/index.php">Home</a>
                <span class="sep">/</span>
                <span>Pricing</span>
            </div>
            <h1>Transparent Pricing</h1>
            <p>No hidden fees. No surprises. Select a service below to view its plans.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-ft">
        <?php if (empty($servicesWithPlans)): ?>
            <div class="portfolio-empty-state">
                <i class="bi bi-tags"></i>
                <h3>Pricing Coming Soon</h3>
                <p>Our pricing packages are being finalized. Contact us for a custom quote tailored to your business needs.</p>
                <a href="<?= SITE_URL ?>/contact.php" class="btn-ft btn-primary-ft"><i class="bi bi-envelope"></i> Request a Quote</a>
            </div>
        <?php else: ?>
            <div style="max-width: 900px; margin: 0 auto;">
                <?php foreach ($servicesWithPlans as $index => $svc): ?>
                    <div class="service-plan-group <?= $index === 0 ? 'open' : '' ?>">
                        <div class="service-plan-header" onclick="this.parentElement.classList.toggle('open')">
                            <h3>
                                <i class="bi <?= e($svc['icon'] ?: 'bi-briefcase') ?>"></i>
                                <?= e($svc['title']) ?>
                            </h3>
                            <div class="service-plan-toggle">
                                <span>View Plans</span>
                                <i class="bi bi-chevron-down"></i>
                            </div>
                        </div>

                        <div class="service-plan-body">
                            <?php if (empty($svc['plans'])): ?>
                                <div style="padding: 40px 30px; text-align: center; background: rgba(10,10,10,0.5); border: 1px dashed rgba(139, 92, 246, 0.3); border-radius: 12px; margin-top: 24px;">
                                    <i class="bi bi-tag" style="font-size: 32px; color: var(--electric-purple); opacity: 0.5; display: block; margin-bottom: 12px;"></i>
                                    <p style="color: var(--text-secondary); margin-bottom: 20px; font-size: 15px;">Custom pricing is available for this service based on your specific requirements.</p>
                                    <a href="<?= SITE_URL ?>/contact.php?service=<?= urlencode($svc['slug']) ?>" class="btn-ft btn-primary-ft">
                                        <i class="bi bi-envelope"></i> Request a Custom Quote
                                    </a>
                                </div>
                            <?php else: ?>
                                <div class="mini-pricing-grid">
                                    <?php foreach ($svc['plans'] as $plan): ?>
                                        <?php 
                                        $isFeatured = (int)$plan['is_featured'] === 1;
                                        $featuresRaw = (string)($plan['features'] ?? '');
                                        $features = array_filter(array_map('trim', explode("\n", $featuresRaw)));
                                        $isCustom = ($plan['billing_period'] === 'custom' || empty($plan['price_pkr']));
                                        
                                        $emailBody = "Hello THINKINK Digital Solution,\n\nI am interested in the {$plan['name']} plan for {$svc['title']}.\n\nCould you please share more details regarding this package, what is included, and the next steps to get started?\n\nThank you,\n[Your Name]\n[Your Phone Number]";
                                        $emailSubject = "Inquiry: {$plan['name']} Plan - {$svc['title']}";
                                        
                                        $waText = "Hello THINKINK Digital Solution! 👋\n\nI am interested in the *{$plan['name']}* plan for *{$svc['title']}*.\n\nCould you please share more details?";
                                                
                                        $waLink = $waNumber ? 'https://wa.me/' . $waNumber . '?text=' . rawurlencode($waText) : '#';
                                        $mailLink = $contactEmail ? 'mailto:' . $contactEmail . '?subject=' . rawurlencode($emailSubject) . '&body=' . rawurlencode($emailBody) : '#';
                                        ?>
                                        
                                        <div class="mini-pricing-card <?= $isFeatured ? 'featured' : '' ?>">
                                            <?php if ($isFeatured): ?>
                                                <span style="position: absolute; top: 0; left: 50%; transform: translate(-50%, -50%); background: #8B5CF6; color: white; font-size: 10px; font-weight: 700; padding: 4px 12px; border-radius: 99px; text-transform: uppercase; letter-spacing: 1px;">Most Popular</span>
                                            <?php endif; ?>

                                            <h4><?= e($plan['name']) ?></h4>
                                            <div class="mini-price">
                                                <?php if ($isCustom): ?> Custom
                                                <?php else: ?>
                                                    <?= format_pkr($plan['price_pkr']) ?>
                                                    <?php if ($plan['billing_period'] === 'monthly'): ?><span>/mo</span>
                                                    <?php elseif ($plan['billing_period'] === 'yearly'): ?><span>/yr</span>
                                                    <?php elseif ($plan['billing_period'] === 'one_time'): ?><span>one-time</span><?php endif; ?>
                                                <?php endif; ?>
                                            </div>

                                            <?php if (!empty($plan['description'])): ?>
                                                <p style="font-size: 13px; color: #6B6B7B; margin-bottom: 16px;"><?= e($plan['description']) ?></p>
                                            <?php endif; ?>

                                            <ul class="mini-features">
                                                <?php foreach ($features as $feature): ?>
                                                    <li><i class="bi bi-check-circle-fill"></i> <?= e($feature) ?></li>
                                                <?php endforeach; ?>
                                            </ul>

                                            <a href="<?= SITE_URL ?>/contact.php?package=<?= urlencode($plan['name']) ?>&service=<?= urlencode($svc['slug']) ?>" class="btn-ft <?= $isFeatured ? 'btn-primary-ft' : 'btn-outline-ft' ?>" style="width: 100%; justify-content: center; margin-bottom: 12px;">
                                                Get Started
                                            </a>

                                            <div style="display: flex; gap: 8px;">
                                                <?php if ($waNumber): ?>
                                                    <a href="<?= e($waLink) ?>" target="_blank" rel="noopener" style="flex: 1; display: flex; align-items: center; justify-content: center; gap: 6px; background: rgba(37, 211, 102, 0.1); border: 1px solid rgba(37, 211, 102, 0.3); color: #86EFAC; padding: 10px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; transition: 0.3s;" onmouseover="this.style.background='rgba(37, 211, 102, 0.2)'" onmouseout="this.style.background='rgba(37, 211, 102, 0.1)'">
                                                        <i class="bi bi-whatsapp"></i> WhatsApp
                                                    </a>
                                                <?php endif; ?>
                                                
                                                <?php if ($contactEmail): ?>
                                                    <a href="<?= e($mailLink) ?>" style="flex: 1; display: flex; align-items: center; justify-content: center; gap: 6px; background: rgba(139, 92, 246, 0.1); border: 1px solid rgba(139, 92, 246, 0.3); color: #C4B5FD; padding: 10px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; transition: 0.3s;" onmouseover="this.style.background='rgba(139, 92, 246, 0.2)'" onmouseout="this.style.background='rgba(139, 92, 246, 0.1)'">
                                                        <i class="bi bi-envelope"></i> Email
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- ============ COMPARISON TABLE ============ -->
<?php require_once __DIR__ . '/includes/comparison-table.php'; ?>

<!-- ============ FAQ ============ -->
<?php $faq_page = 'pricing'; ?>
<?php require_once __DIR__ . '/includes/faq-widget.php'; ?>

<!-- ============ CTA ============ -->
<section class="section-sm">
    <div class="container-ft">
        <div class="cta-banner">
            <h2>Not Sure Which Plan to Choose?</h2>
            <p>Let's talk it through. Book a free consultation and we'll help you pick the perfect fit for your goals and budget.</p>
            <div class="cta-actions">
                <a href="<?= SITE_URL ?>/book-a-call.php" class="btn-ft btn-primary-ft">
                    <i class="bi bi-calendar-check"></i> Book a Free Call
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>