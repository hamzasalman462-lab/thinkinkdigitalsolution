<?php
/**
 * 404 - Page Not Found
 * Location: 404.php
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

http_response_code(404);

$page_title       = 'Page Not Found | ' . get_setting($pdo, 'site_name', 'FORETHINK AGENCY');
$page_description = 'The page you are looking for does not exist.';
$current_page     = '';

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero" style="min-height: 60vh; display: flex; align-items: center;">
    <div class="container-ft">
        <div class="page-hero-inner">
            <div style="font-family: 'Space Grotesk', sans-serif; font-size: 120px; font-weight: 700; color: var(--electric-purple); line-height: 1; margin-bottom: 24px;">
                404
            </div>
            <h1 data-letter-reveal>Page Not Found</h1>
            <p>The page you're looking for doesn't exist or has been moved.</p>

            <div style="display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; margin-top: 40px;">
                <a href="<?= SITE_URL ?>/index.php" class="btn-ft btn-primary-ft">
                    <i class="bi bi-house"></i> Back to Home
                </a>
                <a href="<?= SITE_URL ?>/contact.php" class="btn-ft btn-outline-ft">
                    <i class="bi bi-envelope"></i> Contact Us
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>