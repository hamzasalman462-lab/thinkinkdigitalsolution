<?php
/**
 * Admin — Manage Service FAQs
 * Location: admin/service-faqs.php
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

require_admin_login();

$admin_page_title = 'Service FAQs';
$admin_active     = 'services';

// Handle Add / Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_verify($_POST['csrf_token'] ?? null)) {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $service_id = (int)$_POST['service_id'];
        $question   = trim($_POST['question']);
        $answer     = trim($_POST['answer']);
        
        if ($service_id > 0 && $question && $answer) {
            $stmt = $pdo->prepare("INSERT INTO service_faqs (service_id, question, answer) VALUES (?, ?, ?)");
            $stmt->execute([$service_id, $question, $answer]);
            header('Location: ' . ADMIN_URL . '/service-faqs.php?saved=1');
            exit;
        }
    }
    
    if ($action === 'delete') {
        $id = (int)$_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM service_faqs WHERE id = ?");
        $stmt->execute([$id]);
        header('Location: ' . ADMIN_URL . '/service-faqs.php?deleted=1');
        exit;
    }
}

// Load all services for dropdown
$services = $pdo->query("SELECT id, title FROM services ORDER BY display_order ASC")->fetchAll();

// Load all FAQs
$faqs = [];
try {
    $stmt = $pdo->query("
        SELECT f.*, s.title AS service_title 
        FROM service_faqs f 
        JOIN services s ON s.id = f.service_id 
        ORDER BY s.display_order ASC, f.display_order ASC
    ");
    $faqs = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log($e->getMessage());
}

require_once __DIR__ . '/includes/admin-header.php';
?>

<div class="admin-page-header" style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap;">
    <div>
        <h1>Service FAQs</h1>
        <p>Manage the questions that appear at the bottom of each Service page.</p>
    </div>
    <a href="<?= ADMIN_URL ?>/services.php" class="admin-btn admin-btn-outline">
        <i class="bi bi-arrow-left"></i> Back to Services
    </a>
</div>

<?php if (isset($_GET['saved'])): ?>
    <div class="admin-alert success"><i class="bi bi-check-circle-fill"></i> FAQ added successfully.</div>
<?php endif; ?>
<?php if (isset($_GET['deleted'])): ?>
    <div class="admin-alert success"><i class="bi bi-check-circle-fill"></i> FAQ deleted.</div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-header"><h3><i class="bi bi-plus-circle"></i> Add New FAQ</h3></div>
    <div class="admin-card-body">
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="add">
            
            <div class="admin-form-row">
                <div class="admin-form-group">
                    <label>Select Service <span class="req">*</span></label>
                    <select name="service_id" required>
                        <option value="">— Choose Service —</option>
                        <?php foreach ($services as $s): ?>
                            <option value="<?= $s['id'] ?>"><?= e($s['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="admin-form-group">
                    <label>Question <span class="req">*</span></label>
                    <input type="text" name="question" required maxlength="255" placeholder="e.g., How long does this take?">
                </div>
            </div>
            
            <div class="admin-form-row single">
                <div class="admin-form-group">
                    <label>Answer <span class="req">*</span></label>
                    <textarea name="answer" required rows="3" placeholder="Provide a clear, concise answer..."></textarea>
                </div>
            </div>
            
            <div class="admin-form-actions">
                <button type="submit" class="admin-btn admin-btn-primary"><i class="bi bi-plus-lg"></i> Add FAQ</button>
            </div>
        </form>
    </div>
</div>

<div class="admin-card">
    <div class="admin-card-header"><h3><i class="bi bi-list-ul"></i> Existing FAQs (<?= count($faqs) ?>)</h3></div>
    <div class="admin-card-body">
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Service</th>
                        <th>Question</th>
                        <th>Answer</th>
                        <th style="width: 80px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($faqs as $faq): ?>
                        <tr>
                            <td><span class="admin-badge published"><?= e($faq['service_title']) ?></span></td>
                            <td class="cell-strong"><?= e($faq['question']) ?></td>
                            <td><span style="font-size: 13px; color: #B4B4C4;"><?= e(substr($faq['answer'], 0, 80)) ?>...</span></td>
                            <td>
                                <form method="post" onsubmit="return confirm('Delete this FAQ?');">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $faq['id'] ?>">
                                    <button type="submit" class="admin-btn admin-btn-danger admin-btn-sm"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>