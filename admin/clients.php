<?php
/**
 * Admin — Clients List
 * Location: admin/clients.php
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

require_admin_login();

$admin_page_title = 'Clients';
$admin_active     = 'clients';

$flash = isset($_GET['saved']) ? 'Changes saved.' : (isset($_GET['deleted']) ? 'Client deleted.' : '');

$clients = [];
$counts = ['all' => 0, 'active' => 0, 'paused' => 0, 'completed' => 0, 'terminated' => 0];

try {
    // Counts
    $stmt = $pdo->query("SELECT status, COUNT(*) AS cnt FROM clients GROUP BY status");
    while ($row = $stmt->fetch()) {
        $counts[$row['status']] = (int)$row['cnt'];
        $counts['all'] += (int)$row['cnt'];
    }

    // All clients
    $stmt = $pdo->query("
        SELECT id, company_name, contact_person, email, phone,
               service_availed, contract_start, contract_end,
               monthly_value_pkr, status, created_at
        FROM clients
        ORDER BY created_at DESC
    ");
    $clients = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Clients load error: ' . $e->getMessage());
}

require_once __DIR__ . '/includes/admin-header.php';
?>

<div class="admin-page-header" style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap;">
    <div>
        <h1>Clients</h1>
        <p>Manage your active, paused, and past clients.</p>
    </div>
    <a href="<?= ADMIN_URL ?>/client-edit.php" class="admin-btn admin-btn-primary">
        <i class="bi bi-plus-lg"></i> Add New Client
    </a>
</div>

<?php if ($flash): ?>
    <div class="admin-alert success">
        <i class="bi bi-check-circle-fill"></i>
        <div><?= e($flash) ?></div>
    </div>
<?php endif; ?>

<!-- Status summary -->
<div class="admin-card" style="margin-bottom: 24px;">
    <div class="admin-card-body" style="padding: 16px 20px;">
        <div style="display: flex; gap: 24px; flex-wrap: wrap;">
            <div><span style="color: #6B6B7B; font-size: 12.5px; text-transform: uppercase; letter-spacing: 1px;">Total</span> <strong style="color: #F5F3FF; margin-left: 8px; font-size: 18px;"><?= $counts['all'] ?></strong></div>
            <div><span class="admin-badge active">Active</span> <strong style="color: #F5F3FF; margin-left: 8px; font-size: 18px;"><?= $counts['active'] ?></strong></div>
            <div><span class="admin-badge paused">Paused</span> <strong style="color: #F5F3FF; margin-left: 8px; font-size: 18px;"><?= $counts['paused'] ?></strong></div>
            <div><span class="admin-badge completed">Completed</span> <strong style="color: #F5F3FF; margin-left: 8px; font-size: 18px;"><?= $counts['completed'] ?></strong></div>
            <div><span class="admin-badge cancelled">Terminated</span> <strong style="color: #F5F3FF; margin-left: 8px; font-size: 18px;"><?= $counts['terminated'] ?></strong></div>
        </div>
    </div>
</div>

<div class="admin-card">
    <div class="admin-card-header">
        <h3><i class="bi bi-people"></i> <?= count($clients) ?> Client<?= count($clients) !== 1 ? 's' : '' ?></h3>
    </div>

    <?php if (empty($clients)): ?>
        <div class="admin-card-body">
            <div class="admin-empty">
                <i class="bi bi-people"></i>
                <h4>No clients yet</h4>
                <p>Add clients when a lead converts and signs up.</p>
                <a href="<?= ADMIN_URL ?>/client-edit.php" class="admin-btn admin-btn-primary" style="margin-top: 20px;">
                    <i class="bi bi-plus-lg"></i> Add Client
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Company</th>
                        <th>Contact</th>
                        <th>Service</th>
                        <th>Contract</th>
                        <th>Monthly Value</th>
                        <th>Status</th>
                        <th style="width: 180px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($clients as $c): ?>
                        <tr>
                            <td class="cell-strong"><?= e($c['company_name']) ?></td>
                            <td>
                                <div style="font-size: 13.5px; color: #F5F3FF;"><?= e($c['contact_person']) ?></div>
                                <?php if ($c['email']): ?>
                                    <div style="font-size: 12.5px; color: #6B6B7B; margin-top: 2px;"><?= e($c['email']) ?></div>
                                <?php endif; ?>
                                <?php if ($c['phone']): ?>
                                    <div style="font-size: 12.5px; color: #6B6B7B;"><?= e($c['phone']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td><?= e($c['service_availed'] ?: '—') ?></td>
                            <td>
                                <?php if ($c['contract_start']): ?>
                                    <div style="font-size: 12.5px; color: #B4B4C4;">
                                        <?= date('M d, Y', strtotime($c['contract_start'])) ?>
                                        <?php if ($c['contract_end']): ?>
                                            <br>→ <?= date('M d, Y', strtotime($c['contract_end'])) ?>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <span style="color: #6B6B7B;">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($c['monthly_value_pkr']): ?>
                                    <span style="color: #8B5CF6; font-weight: 600;"><?= format_pkr($c['monthly_value_pkr']) ?></span>
                                <?php else: ?>
                                    <span style="color: #6B6B7B;">—</span>
                                <?php endif; ?>
                            </td>
                            <td><span class="admin-badge <?= e($c['status']) ?>"><?= e($c['status']) ?></span></td>
                            <td>
                                <div style="display: flex; gap: 6px;">
                                    <a href="<?= ADMIN_URL ?>/client-edit.php?id=<?= (int)$c['id'] ?>" class="admin-btn admin-btn-primary admin-btn-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <a href="<?= ADMIN_URL ?>/client-action.php?action=delete&id=<?= (int)$c['id'] ?>"
                                       class="admin-btn admin-btn-danger admin-btn-sm"
                                       onclick="return confirm('Delete this client? This cannot be undone.');">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>