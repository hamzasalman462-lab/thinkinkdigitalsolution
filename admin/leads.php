<?php
/**
 * Admin — Leads List (Full Version)
 * Location: admin/leads.php
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

require_admin_login();

$admin_page_title = 'Leads';
$admin_active     = 'leads';

$status_filter = isset($_GET['status']) ? trim($_GET['status']) : '';
$source_filter = isset($_GET['source']) ? trim($_GET['source']) : '';
$search_query  = isset($_GET['q']) ? trim($_GET['q']) : '';

$statuses = ['new', 'contacted', 'qualified', 'converted', 'lost'];
$sources  = ['contact_form', 'appointment', 'service_form', 'whatsapp', 'other'];

$leads = [];
$counts = ['all' => 0, 'new' => 0, 'contacted' => 0, 'qualified' => 0, 'converted' => 0, 'lost' => 0];

try {
    $stmt = $pdo->query("SELECT status, COUNT(*) AS cnt FROM leads GROUP BY status");
    while ($row = $stmt->fetch()) {
        $counts[$row['status']] = (int)$row['cnt'];
        $counts['all'] += (int)$row['cnt'];
    }

    $where = [];
    $params = [];

    if ($status_filter !== '' && in_array($status_filter, $statuses, true)) {
        $where[] = "status = ?";
        $params[] = $status_filter;
    }
    if ($source_filter !== '' && in_array($source_filter, $sources, true)) {
        $where[] = "source = ?";
        $params[] = $source_filter;
    }
    if ($search_query !== '') {
        $where[] = "(full_name LIKE ? OR email LIKE ? OR phone LIKE ? OR company LIKE ?)";
        $like = '%' . $search_query . '%';
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
    }

    $whereSql = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

    $stmt = $pdo->prepare("
        SELECT id, full_name, email, phone, company, service_interest, status, source, follow_up_date, created_at
        FROM leads
        $whereSql
        ORDER BY created_at DESC
        LIMIT 200
    ");
    $stmt->execute($params);
    $leads = $stmt->fetchAll();

} catch (PDOException $e) {
    error_log('Leads load error: ' . $e->getMessage());
}

require_once __DIR__ . '/includes/admin-header.php';
?>

<div class="admin-page-header">
    <h1>Leads</h1>
    <p>All inquiries received through your website — from contact forms and appointment bookings.</p>
</div>

<!-- Status Tabs -->
<div class="admin-card" style="margin-bottom: 24px;">
    <div class="admin-card-body" style="padding: 16px 20px;">
        <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
            <a href="<?= ADMIN_URL ?>/leads.php" class="admin-btn <?= $status_filter === '' ? 'admin-btn-primary' : 'admin-btn-outline' ?> admin-btn-sm">
                All (<?= $counts['all'] ?>)
            </a>
            <?php foreach ($statuses as $st): ?>
                <a href="<?= ADMIN_URL ?>/leads.php?status=<?= urlencode($st) ?><?= $source_filter ? '&source=' . urlencode($source_filter) : '' ?>"
                   class="admin-btn <?= $status_filter === $st ? 'admin-btn-primary' : 'admin-btn-outline' ?> admin-btn-sm">
                    <?= ucfirst($st) ?> (<?= $counts[$st] ?>)
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Search + Filters -->
<div class="admin-card" style="margin-bottom: 24px;">
    <div class="admin-card-body" style="padding: 16px 20px;">
        <form method="get" action="<?= ADMIN_URL ?>/leads.php" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
            <?php if ($status_filter): ?>
                <input type="hidden" name="status" value="<?= e($status_filter) ?>">
            <?php endif; ?>

            <input type="text" name="q" value="<?= e($search_query) ?>"
                   placeholder="Search by name, email, phone, company..."
                   style="flex: 1; min-width: 220px; padding: 10px 14px; background: #0A0A0A; border: 1px solid rgba(139, 92, 246, 0.2); border-radius: 8px; color: #F5F3FF; font-size: 14px;">

            <select name="source" style="padding: 10px 14px; background: #0A0A0A; border: 1px solid rgba(139, 92, 246, 0.2); border-radius: 8px; color: #F5F3FF; font-size: 14px;">
                <option value="">All Sources</option>
                <?php foreach ($sources as $src): ?>
                    <option value="<?= e($src) ?>" <?= $source_filter === $src ? 'selected' : '' ?>>
                        <?= e(str_replace('_', ' ', ucfirst($src))) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="admin-btn admin-btn-primary admin-btn-sm">
                <i class="bi bi-search"></i> Search
            </button>

            <?php if ($search_query !== '' || $source_filter !== ''): ?>
                <a href="<?= ADMIN_URL ?>/leads.php<?= $status_filter ? '?status=' . urlencode($status_filter) : '' ?>" class="admin-btn admin-btn-outline admin-btn-sm">
                    <i class="bi bi-x-lg"></i> Clear
                </a>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Leads Table -->
<div class="admin-card">
    <div class="admin-card-header">
        <h3><i class="bi bi-inbox"></i> <?= count($leads) ?> Lead<?= count($leads) !== 1 ? 's' : '' ?></h3>
    </div>

    <?php if (empty($leads)): ?>
        <div class="admin-card-body">
            <div class="admin-empty">
                <i class="bi bi-inbox"></i>
                <h4>No leads found</h4>
                <p>
                    <?php if ($search_query !== '' || $status_filter !== '' || $source_filter !== ''): ?>
                        Try clearing the filters to see all leads.
                    <?php else: ?>
                        Once visitors submit your contact form, they will appear here.
                    <?php endif; ?>
                </p>
            </div>
        </div>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>Service</th>
                        <th>Source</th>
                        <th>Status</th>
                        <th>Follow-up</th>
                        <th>Received</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($leads as $lead): ?>
                        <tr>
                            <td class="cell-strong">
                                <?= e($lead['full_name']) ?>
                                <?php if ($lead['company']): ?>
                                    <div style="font-size: 12px; color: #6B6B7B; font-weight: 400; margin-top: 2px;"><?= e($lead['company']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div style="font-size: 13.5px;"><?= e($lead['email']) ?></div>
                                <?php if ($lead['phone']): ?>
                                    <div style="font-size: 12.5px; color: #6B6B7B; margin-top: 2px;"><?= e($lead['phone']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td><?= e($lead['service_interest'] ? ucwords(str_replace('-', ' ', $lead['service_interest'])) : '—') ?></td>
                            <td>
                                <span style="font-size: 12px; color: #B4B4C4; text-transform: capitalize;">
                                    <?= e(str_replace('_', ' ', $lead['source'])) ?>
                                </span>
                            </td>
                            <td><span class="admin-badge <?= e($lead['status']) ?>"><?= e($lead['status']) ?></span></td>
                            <td>
                                <?php if ($lead['follow_up_date']): ?>
                                    <span style="color: #FCD34D; font-size: 13px;">
                                        <i class="bi bi-calendar-event"></i>
                                        <?= date('M d, Y', strtotime($lead['follow_up_date'])) ?>
                                    </span>
                                <?php else: ?>
                                    <span style="color: #6B6B7B; font-size: 13px;">—</span>
                                <?php endif; ?>
                            </td>
                            <td><span style="font-size: 12.5px; color: #6B6B7B;"><?= date('M d, Y', strtotime($lead['created_at'])) ?></span></td>
                            <td>
                                <a href="<?= ADMIN_URL ?>/lead-view.php?id=<?= (int)$lead['id'] ?>" class="admin-btn admin-btn-primary admin-btn-sm">
                                    <i class="bi bi-eye"></i> View
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>