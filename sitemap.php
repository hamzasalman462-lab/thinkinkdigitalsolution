<?php
/**
 * Dynamic Sitemap Generator
 * Location: sitemap.php
 *
 * Outputs XML sitemap of all pages.
 * Access at: /sitemap.php OR rewrite to /sitemap.xml
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

header('Content-Type: application/xml; charset=utf-8');

// Static pages
$staticPages = [
    ''                      => ['priority' => '1.0', 'changefreq' => 'weekly'],
    'about.php'             => ['priority' => '0.8', 'changefreq' => 'monthly'],
    'services.php'          => ['priority' => '0.9', 'changefreq' => 'weekly'],
    'portfolio.php'         => ['priority' => '0.9', 'changefreq' => 'weekly'],
    'pricing.php'           => ['priority' => '0.8', 'changefreq' => 'monthly'],
    'blog.php'              => ['priority' => '0.8', 'changefreq' => 'daily'],
    'contact.php'           => ['priority' => '0.7', 'changefreq' => 'monthly'],
    'book-a-call.php'       => ['priority' => '0.8', 'changefreq' => 'monthly'],
    'privacy-policy.php'    => ['priority' => '0.3', 'changefreq' => 'yearly'],
    'terms.php'             => ['priority' => '0.3', 'changefreq' => 'yearly'],
];

// Static service pages (only published services)
$services = [];
try {
    $stmt = $pdo->query("SELECT slug FROM services WHERE is_published = 1 ORDER BY display_order ASC");
    $services = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Sitemap services error: ' . $e->getMessage());
}

// Portfolio projects
$projects = [];
try {
    $stmt = $pdo->query("SELECT slug, updated_at FROM portfolio_projects WHERE is_published = 1 ORDER BY updated_at DESC");
    $projects = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Sitemap projects error: ' . $e->getMessage());
}

// Blog posts
$posts = [];
try {
    $stmt = $pdo->query("SELECT slug, updated_at FROM blog_posts WHERE status = 'published' ORDER BY updated_at DESC");
    $posts = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Sitemap posts error: ' . $e->getMessage());
}

echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($staticPages as $path => $meta): ?>
    <url>
        <loc><?= htmlspecialchars(SITE_URL . '/' . $path) ?></loc>
        <lastmod><?= date('Y-m-d') ?></lastmod>
        <changefreq><?= $meta['changefreq'] ?></changefreq>
        <priority><?= $meta['priority'] ?></priority>
    </url>
<?php endforeach; ?>

<?php foreach ($services as $svc): ?>
    <url>
        <loc><?= htmlspecialchars(SITE_URL . '/' . $svc['slug'] . '.php') ?></loc>
        <lastmod><?= date('Y-m-d') ?></lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
<?php endforeach; ?>

<?php foreach ($projects as $proj): ?>
    <url>
        <loc><?= htmlspecialchars(SITE_URL . '/project.php?slug=' . urlencode($proj['slug'])) ?></loc>
        <lastmod><?= date('Y-m-d', strtotime($proj['updated_at'])) ?></lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
<?php endforeach; ?>

<?php foreach ($posts as $post): ?>
    <url>
        <loc><?= htmlspecialchars(SITE_URL . '/blog-post.php?slug=' . urlencode($post['slug'])) ?></loc>
        <lastmod><?= date('Y-m-d', strtotime($post['updated_at'])) ?></lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.6</priority>
    </url>
<?php endforeach; ?>
</urlset>