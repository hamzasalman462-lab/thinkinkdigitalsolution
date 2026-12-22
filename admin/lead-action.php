<?php
/**
 * Admin — Lead Action Handler
 * Location: admin/lead-action.php
 * Handles: update_status, add_note, delete
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

require_admin_login();

$action  = $_REQUEST['action'] ?? '';
$lead_id = isset($_REQUEST['lead_id']) ? (int)$_REQUEST['lead_id'] : (isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0);

// DELETE
if ($action === 'delete' && $lead_id > 0) {
    try {
        $stmt = $pdo->prepare("DELETE FROM leads WHERE id = ?");
        $stmt->execute([$lead_id]);
    } catch (PDOException $e) {
        error_log('Lead delete error: ' . $e->getMessage());
    }
    header('Location: ' . ADMIN_URL . '/leads.php');
    exit;
}

// POST actions
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . ADMIN_URL . '/leads.php');
    exit;
}

if (!csrf_verify($_POST['csrf_token'] ?? null)) {
    header('Location: ' . ADMIN_URL . '/leads.php');
    exit;
}

if ($lead_id <= 0) {
    header('Location: ' . ADMIN_URL . '/leads.php');
    exit;
}

$admin_id = (int)($_SESSION['admin_id'] ?? 0);

// UPDATE STATUS
if ($action === 'update_status') {
    $newStatus = trim($_POST['status'] ?? '');
    $followUp  = trim($_POST['follow_up_date'] ?? '');

    $validStatuses = ['new', 'contacted', 'qualified', 'converted', 'lost'];
    if (!in_array($newStatus, $validStatuses, true)) {
        header('Location: ' . ADMIN_URL . '/lead-view.php?id=' . $lead_id);
        exit;
    }

    if ($followUp !== '') {
        $d = DateTime::createFromFormat('Y-m-d', $followUp);
        if (!$d || $d->format('Y-m-d') !== $followUp) {
            $followUp = null;
        }
    } else {
        $followUp = null;
    }

    try {
        $stmt = $pdo->prepare("SELECT status FROM leads WHERE id = ? LIMIT 1");
        $stmt->execute([$lead_id]);
        $oldStatus = $stmt->fetchColumn();

        $stmt = $pdo->prepare("UPDATE leads SET status = ?, follow_up_date = ? WHERE id = ?");
        $stmt->execute([$newStatus, $followUp, $lead_id]);

        if ($oldStatus && $oldStatus !== $newStatus) {
            $stmt = $pdo->prepare("
                INSERT INTO lead_notes (lead_id, admin_id, note, note_type)
                VALUES (?, ?, ?, 'status_change')
            ");
            $stmt->execute([$lead_id, $admin_id, "Status changed from '{$oldStatus}' to '{$newStatus}'."]);
        }
    } catch (PDOException $e) {
        error_log('Lead status update error: ' . $e->getMessage());
    }

    header('Location: ' . ADMIN_URL . '/lead-view.php?id=' . $lead_id . '&saved=1');
    exit;
}

// ADD NOTE
if ($action === 'add_note') {
    $note     = trim($_POST['note'] ?? '');
    $noteType = trim($_POST['note_type'] ?? 'note');

    $validTypes = ['note', 'call', 'email', 'meeting', 'status_change'];
    if (!in_array($noteType, $validTypes, true)) {
        $noteType = 'note';
    }

    if ($note === '' || mb_strlen($note) > 5000) {
        header('Location: ' . ADMIN_URL . '/lead-view.php?id=' . $lead_id);
        exit;
    }

    try {
        $stmt = $pdo->prepare("
            INSERT INTO lead_notes (lead_id, admin_id, note, note_type)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$lead_id, $admin_id, $note, $noteType]);
    } catch (PDOException $e) {
        error_log('Lead note add error: ' . $e->getMessage());
    }

    header('Location: ' . ADMIN_URL . '/lead-view.php?id=' . $lead_id . '&saved=1');
    exit;
}

header('Location: ' . ADMIN_URL . '/leads.php');
exit;