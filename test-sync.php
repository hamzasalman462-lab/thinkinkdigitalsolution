<?php
/**
 * Test Service → Category Sync
 * Location: test-sync.php
 *
 * Upload to root, open in browser, then DELETE.
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

echo "<!DOCTYPE html><html><head><meta charset='utf-8'><title>Sync Test</title>";
echo "<style>
body{font-family:-apple-system,'Segoe UI',sans-serif;background:#0A0A0A;color:#F5F3FF;padding:24px;line-height:1.6;max-width:1200px;margin:0 auto}
h1{color:#8B5CF6;margin-bottom:24px}
h2{color:#8B5CF6;margin-top:32px;margin-bottom:12px;font-size:20px;border-bottom:1px solid rgba(139,92,246,0.3);padding-bottom:8px}
table{border-collapse:collapse;width:100%;margin-bottom:16px;font-family:monospace;font-size:13px}
th{background:rgba(139,92,246,0.2);color:#F5F3FF;padding:10px;text-align:left;border:1px solid rgba(139,92,246,0.3)}
td{padding:8px 10px;border:1px solid rgba(139,92,246,0.15);color:#B4B4C4}
tr:hover td{background:rgba(139,92,246,0.05)}
.ok{color:#86EFAC}
.miss{color:#FCA5A5}
.warn{color:#FCD34D}
.tip{background:rgba(139,92,246,0.1);border:1px solid rgba(139,92,246,0.3);padding:16px;border-radius:10px;margin-top:24px;color:#C4B5FD}
.delete-warning{background:rgba(239,68,68,0.15);border:1px solid rgba(239,68,68,0.4);padding:16px;border-radius:10px;margin-top:24px;color:#FCA5A5;font-weight:600;text-align:center}
</style></head><body>";

echo "<h1>🔍 Service → Category Sync Test</h1>";

// ==================================================
// 1. SERVICES
// ==================================================
echo "<h2>📋 Services in Database</h2>";
try {
    $stmt = $pdo->query("SELECT id, slug, title, is_published FROM services ORDER BY id ASC");
    $services = $stmt->fetchAll();

    if (empty($services)) {
        echo "<p class='warn'>No services found.</p>";
    } else {
        echo "<table>";
        echo "<tr><th>ID</th><th>Slug</th><th>Title</th><th>Published</th></tr>";
        foreach ($services as $s) {
            $pub = $s['is_published'] ? "<span class='ok'>✅ Yes</span>" : "<span class='miss'>❌ No</span>";
            echo "<tr>";
            echo "<td>{$s['id']}</td>";
            echo "<td>" . htmlspecialchars($s['slug']) . "</td>";
            echo "<td>" . htmlspecialchars($s['title']) . "</td>";
            echo "<td>{$pub}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (PDOException $e) {
    echo "<p class='miss'>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}

// ==================================================
// 2. BLOG CATEGORIES
// ==================================================
echo "<h2>📝 Blog Categories</h2>";
try {
    $stmt = $pdo->query("SELECT id, name, slug FROM blog_categories ORDER BY id ASC");
    $cats = $stmt->fetchAll();

    if (empty($cats)) {
        echo "<p class='warn'>No blog categories found.</p>";
    } else {
        echo "<table>";
        echo "<tr><th>ID</th><th>Name</th><th>Slug</th></tr>";
        foreach ($cats as $c) {
            echo "<tr>";
            echo "<td>{$c['id']}</td>";
            echo "<td>" . htmlspecialchars($c['name']) . "</td>";
            echo "<td>" . htmlspecialchars($c['slug']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (PDOException $e) {
    echo "<p class='miss'>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}

// ==================================================
// 3. PORTFOLIO CATEGORIES
// ==================================================
echo "<h2>💼 Portfolio Categories</h2>";
try {
    $stmt = $pdo->query("SELECT id, name, slug FROM portfolio_categories ORDER BY id ASC");
    $cats = $stmt->fetchAll();

    if (empty($cats)) {
        echo "<p class='warn'>No portfolio categories found.</p>";
    } else {
        echo "<table>";
        echo "<tr><th>ID</th><th>Name</th><th>Slug</th></tr>";
        foreach ($cats as $c) {
            echo "<tr>";
            echo "<td>{$c['id']}</td>";
            echo "<td>" . htmlspecialchars($c['name']) . "</td>";
            echo "<td>" . htmlspecialchars($c['slug']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (PDOException $e) {
    echo "<p class='miss'>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}

// ==================================================
// 4. MATCHING CHECK
// ==================================================
echo "<h2>🔎 Which Services Have Matching Categories?</h2>";
try {
    $stmt = $pdo->query("
        SELECT s.id, s.slug, s.title,
               (SELECT COUNT(*) FROM blog_categories bc WHERE bc.slug = s.slug) AS has_blog,
               (SELECT COUNT(*) FROM portfolio_categories pc WHERE pc.slug = s.slug) AS has_portfolio
        FROM services s
        ORDER BY s.id ASC
    ");
    $rows = $stmt->fetchAll();

    if (empty($rows)) {
        echo "<p class='warn'>No services to compare.</p>";
    } else {
        echo "<table>";
        echo "<tr><th>ID</th><th>Service Slug</th><th>Blog Category?</th><th>Portfolio Category?</th></tr>";
        foreach ($rows as $r) {
            $blogStatus = $r['has_blog'] ? "<span class='ok'>✅ Yes</span>" : "<span class='miss'>❌ MISSING</span>";
            $portStatus = $r['has_portfolio'] ? "<span class='ok'>✅ Yes</span>" : "<span class='miss'>❌ MISSING</span>";
            echo "<tr>";
            echo "<td>{$r['id']}</td>";
            echo "<td>" . htmlspecialchars($r['slug']) . "</td>";
            echo "<td>{$blogStatus}</td>";
            echo "<td>{$portStatus}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (PDOException $e) {
    echo "<p class='miss'>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}

// ==================================================
// 5. MANUAL SYNC BUTTON
// ==================================================
echo "<h2>⚡ Quick Manual Sync</h2>";
echo "<p>If categories are missing, click this button to create them for every service.</p>";

if (isset($_POST['sync'])) {
    $created_blog = 0;
    $created_port = 0;
    $errors = [];

    try {
        $stmt = $pdo->query("SELECT slug, title FROM services ORDER BY id ASC");
        $allServices = $stmt->fetchAll();

        foreach ($allServices as $s) {
            $slug = $s['slug'];
            $title = $s['title'];

            // Create blog category
            try {
                $stmt2 = $pdo->prepare("SELECT id FROM blog_categories WHERE slug = ? LIMIT 1");
                $stmt2->execute([$slug]);
                if (!$stmt2->fetch()) {
                    $stmt2 = $pdo->prepare("INSERT INTO blog_categories (name, slug) VALUES (?, ?)");
                    $stmt2->execute([$title, $slug]);
                    $created_blog++;
                }
            } catch (PDOException $e) {
                $errors[] = "Blog: " . $e->getMessage();
            }

            // Create portfolio category
            try {
                $stmt2 = $pdo->prepare("SELECT id FROM portfolio_categories WHERE slug = ? LIMIT 1");
                $stmt2->execute([$slug]);
                if (!$stmt2->fetch()) {
                    $stmt2 = $pdo->prepare("INSERT INTO portfolio_categories (name, slug) VALUES (?, ?)");
                    $stmt2->execute([$title, $slug]);
                    $created_port++;
                }
            } catch (PDOException $e) {
                $errors[] = "Portfolio: " . $e->getMessage();
            }
        }

        echo "<div class='tip'>";
        echo "<strong>✅ Sync complete!</strong><br>";
        echo "Blog categories created: <strong>{$created_blog}</strong><br>";
        echo "Portfolio categories created: <strong>{$created_port}</strong><br>";
        if (!empty($errors)) {
            echo "<br><strong class='miss'>Errors:</strong><br>";
            foreach ($errors as $e) {
                echo "• " . htmlspecialchars($e) . "<br>";
            }
        }
        echo "<br><a href='test-sync.php' style='color:#8B5CF6'>← Reload page to see updated tables</a>";
        echo "</div>";
    } catch (PDOException $e) {
        echo "<p class='miss'>Sync error: " . htmlspecialchars($e->getMessage()) . "</p>";
    }
}

echo "<form method='post' style='margin-top:16px'>";
echo "<button type='submit' name='sync' value='1' style='background:#8B5CF6;color:white;border:none;padding:14px 28px;border-radius:10px;font-size:15px;font-weight:600;cursor:pointer'>";
echo "⚡ Sync All Services → Categories";
echo "</button>";
echo "</form>";

// ==================================================
// Footer
// ==================================================
echo "<div class='delete-warning'>";
echo "⚠️ Delete <code>test-sync.php</code> after you're done!";
echo "</div>";

echo "</body></html>";