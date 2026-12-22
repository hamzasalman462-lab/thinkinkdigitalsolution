<?php
/**
 * Admin — Add / Edit Client
 * Location: admin/client-edit.php
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

require_admin_login();

$client_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$is_edit = $client_id > 0;

$admin_page_title = $is_edit ? 'Edit Client' : 'Add New Client';
$admin_active     = 'clients';

$client = [
    'id'                 => 0,
    'lead_id'            => '',
    'company_name'       => '',
    'contact_person'     => '',
    'email'              => '',
    'phone'              => '',
    'address'            => '',
    'service_availed'    => '',
    'contract_start'     => '',
    'contract_end'       => '',
    'monthly_value_pkr'  => '',
    'status'             => 'active',
    'notes'              => '',
];

if ($is_edit) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM clients WHERE id = ? LIMIT 1");
        $stmt->execute([$client_id]);
        $row = $stmt->fetch();
        if ($row) {
            $client = array_merge($client, $row);
        } else {
            header('Location: ' . ADMIN_URL . '/clients.php');
            exit;
        }
    } catch (PDOException $e) {
        header('Location: ' . ADMIN_URL . '/clients.php');
        exit;
    }
}

// Load converted leads (for optional linking)
$convertedLeads = [];
try {
    $stmt = $pdo->query("
        SELECT id, full_name, email
        FROM leads
        WHERE status IN ('converted', 'qualified')
        ORDER BY created_at DESC
        LIMIT 50
    ");
    $convertedLeads = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Leads load error: ' . $e->getMessage());
}

$statuses = ['active', 'paused', 'completed', 'terminated'];

// Handle POST
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Session expired. Refresh and try again.';
    } else {
        $company_name       = trim($_POST['company_name'] ?? '');
        $contact_person     = trim($_POST['contact_person'] ?? '');
        $email              = trim($_POST['email'] ?? '');
        $phone              = trim($_POST['phone'] ?? '');
        $address            = trim($_POST['address'] ?? '');
        $service_availed    = trim($_POST['service_availed'] ?? '');
        $contract_start     = trim($_POST['contract_start'] ?? '');
        $contract_end       = trim($_POST['contract_end'] ?? '');
        $monthly_value_raw  = trim($_POST['monthly_value_pkr'] ?? '');
        $status             = trim($_POST['status'] ?? 'active');
        $notes              = trim($_POST['notes'] ?? '');
        $lead_id            = $_POST['lead_id'] !== '' ? (int)$_POST['lead_id'] : null;

        // Validate
        if ($company_name === '') $errors[] = 'Company name is required.';
        if (strlen($company_name) > 200) $errors[] = 'Company name too long.';
        if ($contact_person === '') $errors[] = 'Contact person is required.';
        if (strlen($contact_person) > 150) $errors[] = 'Contact person name too long.';

        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Invalid email address.';
        }

        if (!in_array($status, $statuses, true)) $status = 'active';

        // Dates
        if ($contract_start !== '') {
            $d = DateTime::createFromFormat('Y-m-d', $contract_start);
            if (!$d || $d->format('Y-m-d') !== $contract_start) {
                $errors[] = 'Invalid contract start date.';
            }
        }
        if ($contract_end !== '') {
            $d = DateTime::createFromFormat('Y-m-d', $contract_end);
            if (!$d || $d->format('Y-m-d') !== $contract_end) {
                $errors[] = 'Invalid contract end date.';
            }
        }

        // Monthly value
        $monthly_value_pkr = null;
        if ($monthly_value_raw !== '') {
            if (!is_numeric($monthly_value_raw) || (float)$monthly_value_raw < 0) {
                $errors[] = 'Monthly value must be a positive number.';
            } else {
                $monthly_value_pkr = (float)$monthly_value_raw;
            }
        }

        if (empty($errors)) {
            try {
                if ($is_edit) {
                    $stmt = $pdo->prepare("
                        UPDATE clients SET
                            lead_id = ?, company_name = ?, contact_person = ?, email = ?, phone = ?,
                            address = ?, service_availed = ?, contract_start = ?, contract_end = ?,
                            monthly_value_pkr = ?, status = ?, notes = ?
                        WHERE id = ?
                    ");
                    $stmt->execute([
                        $lead_id, $company_name, $contact_person, $email ?: null, $phone ?: null,
                        $address ?: null, $service_availed ?: null,
                        $contract_start ?: null, $contract_end ?: null,
                        $monthly_value_pkr, $status, $notes ?: null, $client_id
                    ]);
                } else {
                    $stmt = $pdo->prepare("
                        INSERT INTO clients
                            (lead_id, company_name, contact_person, email, phone,
                             address, service_availed, contract_start, contract_end,
                             monthly_value_pkr, status, notes)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        $lead_id, $company_name, $contact_person, $email ?: null, $phone ?: null,
                        $address ?: null, $service_availed ?: null,
                        $contract_start ?: null, $contract_end ?: null,
                        $monthly_value_pkr, $status, $notes ?: null
                    ]);
                }
                header('Location: ' . ADMIN_URL . '/clients.php?saved=1');
                exit;
            } catch (PDOException $e) {
                error_log('Client save error: ' . $e->getMessage());
                $errors[] = 'Database error while saving.';
            }
        }

        $client = array_merge($client, [
            'company_name' => $company_name, 'contact_person' => $contact_person,
            'email' => $email, 'phone' => $phone, 'address' => $address,
            'service_availed' => $service_availed,
            'contract_start' => $contract_start, 'contract_end' => $contract_end,
            'monthly_value_pkr' => $monthly_value_raw,
            'status' => $status, 'notes' => $notes, 'lead_id' => $lead_id,
        ]);
    }
}

require_once __DIR__ . '/includes/admin-header.php';
?>

<div class="admin-page-header" style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap;">
    <div>
        <h1><?= e($admin_page_title) ?></h1>
        <p><?= $is_edit ? 'Update client details.' : 'Add a new client to your records.' ?></p>
    </div>
    <a href="<?= ADMIN_URL ?>/clients.php" class="admin-btn admin-btn-outline">
        <i class="bi bi-arrow-left"></i> Back to Clients
    </a>
</div>

<?php if (!empty($errors)): ?>
    <div class="admin-alert error">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div>
            <?php foreach ($errors as $err): ?>
                <div><?= e($err) ?></div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<form method="post" action="<?= ADMIN_URL ?>/client-edit.php<?= $is_edit ? '?id=' . (int)$client_id : '' ?>">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

    <!-- COMPANY -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="bi bi-building"></i> Company &amp; Contact</h3>
        </div>
        <div class="admin-card-body">

            <div class="admin-form-row">
                <div class="admin-form-group">
                    <label for="company_name">Company Name <span class="req">*</span></label>
                    <input type="text" id="company_name" name="company_name" required maxlength="200"
                           value="<?= e($client['company_name']) ?>">
                </div>

                <div class="admin-form-group">
                    <label for="contact_person">Contact Person <span class="req">*</span></label>
                    <input type="text" id="contact_person" name="contact_person" required maxlength="150"
                           value="<?= e($client['contact_person']) ?>">
                </div>
            </div>

            <div class="admin-form-row">
                <div class="admin-form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" maxlength="200"
                           value="<?= e($client['email']) ?>">
                </div>

                <div class="admin-form-group">
                    <label for="phone">Phone</label>
                    <input type="text" id="phone" name="phone" maxlength="50"
                           value="<?= e($client['phone']) ?>">
                </div>
            </div>

            <div class="admin-form-row single">
                <div class="admin-form-group">
                    <label for="address">Address</label>
                    <input type="text" id="address" name="address" maxlength="300"
                           value="<?= e($client['address']) ?>">
                </div>
            </div>

        </div>
    </div>

    <!-- SERVICE & CONTRACT -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="bi bi-file-earmark-text"></i> Service &amp; Contract</h3>
        </div>
        <div class="admin-card-body">

            <div class="admin-form-row">
                <div class="admin-form-group">
                    <label for="service_availed">Service Availed</label>
                    <input type="text" id="service_availed" name="service_availed" maxlength="150"
                           placeholder="e.g., SEO, Social Media"
                           value="<?= e($client['service_availed']) ?>">
                </div>

                <div class="admin-form-group">
                    <label for="monthly_value_pkr">Monthly Value (PKR)</label>
                    <input type="text" id="monthly_value_pkr" name="monthly_value_pkr" maxlength="20"
                           placeholder="e.g., 40000"
                           value="<?= e($client['monthly_value_pkr']) ?>">
                </div>
            </div>

            <div class="admin-form-row">
                <div class="admin-form-group">
                    <label for="contract_start">Contract Start</label>
                    <input type="date" id="contract_start" name="contract_start"
                           value="<?= e($client['contract_start']) ?>">
                </div>

                <div class="admin-form-group">
                    <label for="contract_end">Contract End</label>
                    <input type="date" id="contract_end" name="contract_end"
                           value="<?= e($client['contract_end']) ?>">
                </div>
            </div>

            <div class="admin-form-row single">
                <div class="admin-form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <?php foreach ($statuses as $st): ?>
                            <option value="<?= e($st) ?>" <?= $client['status'] === $st ? 'selected' : '' ?>>
                                <?= e(ucfirst($st)) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

        </div>
    </div>

    <!-- LINK TO LEAD (optional) -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="bi bi-link-45deg"></i> Link To Lead (Optional)</h3>
        </div>
        <div class="admin-card-body">
            <div class="admin-form-group">
                <label for="lead_id">Related Lead</label>
                <select id="lead_id" name="lead_id">
                    <option value="">— None —</option>
                    <?php foreach ($convertedLeads as $lead): ?>
                        <option value="<?= (int)$lead['id'] ?>" <?= (int)$client['lead_id'] === (int)$lead['id'] ? 'selected' : '' ?>>
                            #<?= (int)$lead['id'] ?> — <?= e($lead['full_name']) ?> (<?= e($lead['email']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="admin-form-help">Link this client to the original lead inquiry if applicable.</div>
            </div>
        </div>
    </div>

    <!-- NOTES -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="bi bi-journal-text"></i> Notes</h3>
        </div>
        <div class="admin-card-body">
            <div class="admin-form-group">
                <label for="notes">Internal Notes</label>
                <textarea id="notes" name="notes" rows="4"
                          placeholder="Any notes about this client..."><?= e($client['notes']) ?></textarea>
            </div>
        </div>
    </div>

    <div class="admin-form-actions">
        <button type="submit" class="admin-btn admin-btn-primary">
            <i class="bi bi-check-lg"></i> <?= $is_edit ? 'Save Changes' : 'Create Client' ?>
        </button>
        <a href="<?= ADMIN_URL ?>/clients.php" class="admin-btn admin-btn-outline">
            <i class="bi bi-x-lg"></i> Cancel
        </a>
        <?php if ($is_edit): ?>
            <a href="<?= ADMIN_URL ?>/client-action.php?action=delete&id=<?= (int)$client_id ?>"
               class="admin-btn admin-btn-danger"
               onclick="return confirm('Delete this client?');"
               style="margin-left: auto;">
                <i class="bi bi-trash"></i> Delete Client
            </a>
        <?php endif; ?>
    </div>

</form>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>