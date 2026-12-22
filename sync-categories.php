<?php
/**
 * Two-Way Category Sync Tool
 * Location: sync-categories.php
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

echo "<!DOCTYPE html><html><head><meta charset='utf-8'><title>Sync Categories</title>";
echo "<style>
body{font-family:-apple-system,sans-serif;background:#0A0A0A;color:#F5F3FF;padding:40px;max-width:900px;margin:0 auto;line-height:1.7}
h1{color:#8B5CF6;margin-bottom:8px}
h2{color:#8B5CF6;margin-top:32px;font-size:18px;border-bottom:1px solid rgba(139,92,246,0.3);padding-bottom:8px}
.box{background:#13131A;border:1px solid rgba(139,92,246,0.25);border-radius:12px;padding:20px;margin-bottom:16px}
.ok{color:#86EFAC;font-weight:600}
.del{color:#FCA5A5;font-weight:600}
.btn{background:#8B5CF6;color:white;border:none;padding:16px 32px;border-radius:10px;font-size:16px;font-weight:600;cursor:pointer;display:inline-block;margin-top:16px;text-decoration:none}
.btn:hover{background:#4C1D95}
.delete-warning{background:rgba(239,68,68,0.15);border:1px solid rgba(239,68,68,0.4);padding:16px;border-radius:10px;margin-top:24px;color:#FCA5A5;font-weight:600;text-align:center}
ul{margin:12px 0;padding-left:24px}
li{margin-bottom:6px}
</style></head><body>";

echo "<h1>⚡ Two-Way Category Sync</h1>";
echo "<p>This tool syncs <strong>Blog</strong> and <strong>Portfolio</strong> categories to exactly match your Services.</p>";

if (isset($_POST['run'])) {
    $blogCreated = 0; $blogDeleted = 0;
    $portCreated = 0; $portDeleted = 0;
    
    try {
        // Get all valid service slugs
        $stmt = $pdo->query("SELECT slug, title FROM services");
        $services = $stmt->fetchAll();
        $validSlugs = array_column($services, 'slug');
        
        // --- 1. ADD MISSING ---
        foreach ($services as $s) {
            // Blog
            $stmt2 = $pdo->prepare("SELECT id FROM blog_categories WHERE slug = ? LIMIT 1");
            $stmt2->execute([$s['slug']]);
            if (!$stmt2->fetch()) {
                $stmt2 = $pdo->prepare("INSERT INTO blog_categories (name, slug) VALUES (?, ?)");
                $stmt2->execute([$s['title'], $s['slug']]);
                $blogCreated++;
            }
            // Portfolio
            $stmt2 = $pdo->prepare("SELECT id FROM portfolio_categories WHERE slug = ? LIMIT 1");
            $stmt2->execute([$s['slug']]);
            if (!$stmt2->fetch()) {
                $stmt2 = $pdo->prepare("INSERT INTO portfolio_categories (name, slug) VALUES (?, ?)");
                $stmt2->execute([$s['title'], $s['slug']]);
                $portCreated++;
            }
        }

        // --- 2. DELETE ORPHANS ---
        // Blog orphans
        $stmt = $pdo->query("SELECT id, slug FROM blog_categories");
        foreach ($stmt->fetchAll() as $cat) {
            if (!in_array($cat['slug'], $validSlugs)) {
                $del = $pdo->prepare("DELETE FROM blog_categories WHERE id = ?");
                $del->execute([$cat['id']]);
                $blogDeleted++;
            }
        }
        // Portfolio orphans
        $stmt = $pdo->query("SELECT id, slug FROM portfolio_categories");
        foreach ($stmt->fetchAll() as $cat) {
            if (!in_array($cat['slug'], $validSlugs)) {
                $del = $pdo->prepare("DELETE FROM portfolio_categories WHERE id = ?");
                $del->execute([$cat['id']]);
                $portDeleted++;
            }
        }

        echo "<div class='box'>";
        echo "<h2>✅ Sync Complete</h2>";
        echo "<p><strong>Blog Categories:</strong> Added <span class='ok'>{$blogCreated}</span>, Removed Orphans <span class='del'>{$blogDeleted}</span></p>";
        echo "<p><strong>Portfolio Categories:</strong> Added <span class='ok'>{$portCreated}</span>, Removed Orphans <span class='del'>{$portDeleted}</span></p>";
        echo "<p>Check your Admin panels to verify everything looks perfect now.</p>";
        echo "</div>";

    } catch (PDOException $e) {
        echo "<div class='box' style='border-color:#EF4444'>";
        echo "<p style='color:#FCA5A5'><strong>❌ Error:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
        echo "</div>";
    }
} else {
    echo "<form method='post'>";
    echo "<button type='submit' name='run' value='1' class='btn'>⚡ Sync & Clean Now</button>";
    echo "</form>";
}

echo "<div class='delete-warning'>⚠️ Delete <code>sync-categories.php</code> after use!</div>";
echo "</body></html>";