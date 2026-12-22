<?php
/**
 * Lead Handler
 * Location: includes/lead-handler.php
 */

if (!defined('FORETHINK_APP')) {
    exit('Direct access not allowed.');
}

function process_lead_form(PDO $pdo, array $data, string $source = 'contact_form'): array
{
    $result = [
        'success' => false,
        'message' => '',
        'errors'  => [],
    ];

    if (!csrf_verify($data['csrf_token'] ?? null)) {
        $result['message'] = 'Your session expired. Please refresh the page and try again.';
        return $result;
    }

    if (!empty($data['website_url'])) {
        $result['success'] = true;
        $result['message'] = 'Thank you. We will be in touch.';
        return $result;
    }

    $full_name        = trim($data['full_name'] ?? '');
    $email            = trim($data['email'] ?? '');
    $phone            = trim($data['phone'] ?? '');
    $company          = trim($data['company'] ?? '');
    $service_interest = trim($data['service_interest'] ?? '');
    $budget_range     = trim($data['budget_range'] ?? '');
    $message          = trim($data['message'] ?? '');

    if ($full_name === '' || mb_strlen($full_name) < 2) {
        $result['errors']['full_name'] = 'Please enter your full name.';
    } elseif (mb_strlen($full_name) > 150) {
        $result['errors']['full_name'] = 'Name is too long.';
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $result['errors']['email'] = 'Please enter a valid email address.';
    } elseif (mb_strlen($email) > 200) {
        $result['errors']['email'] = 'Email is too long.';
    }

    if ($phone !== '' && mb_strlen($phone) > 50) {
        $result['errors']['phone'] = 'Phone number is too long.';
    }

    if ($company !== '' && mb_strlen($company) > 150) {
        $result['errors']['company'] = 'Company name is too long.';
    }

    if ($message !== '' && mb_strlen($message) > 5000) {
        $result['errors']['message'] = 'Message is too long (max 5000 characters).';
    }

    if (!empty($result['errors'])) {
        $result['message'] = 'Please fix the highlighted fields and try again.';
        return $result;
    }

    $ip = get_client_ip();
    try {
        $pdo->exec("DELETE FROM contact_rate_limit WHERE submitted_at < (NOW() - INTERVAL 1 HOUR)");

        $stmt = $pdo->prepare("
            SELECT COUNT(*) AS cnt FROM contact_rate_limit
            WHERE ip_address = ? AND submitted_at > (NOW() - INTERVAL 15 MINUTE)
        ");
        $stmt->execute([$ip]);
        $row = $stmt->fetch();

        if ((int)$row['cnt'] >= 3) {
            $result['message'] = 'Too many submissions. Please wait a few minutes before trying again.';
            return $result;
        }
    } catch (PDOException $e) {
        error_log('Rate limit check error: ' . $e->getMessage());
    }

    try {
        $stmt = $pdo->prepare("
            INSERT INTO leads
                (full_name, email, phone, company, service_interest, budget_range,
                 message, source, status, ip_address, user_agent)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'new', ?, ?)
        ");
        $stmt->execute([
            $full_name,
            $email,
            $phone ?: null,
            $company ?: null,
            $service_interest ?: null,
            $budget_range ?: null,
            $message ?: null,
            $source,
            $ip,
            mb_substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
        ]);

        $lead_id = (int)$pdo->lastInsertId();

        $stmt = $pdo->prepare("INSERT INTO contact_rate_limit (ip_address, form_type) VALUES (?, ?)");
        $stmt->execute([$ip, $source]);

        $stmt = $pdo->prepare("INSERT INTO lead_notes (lead_id, note, note_type) VALUES (?, ?, 'note')");
        $stmt->execute([$lead_id, 'Lead submitted via ' . $source . ' form.']);

        $result['success'] = true;
        $result['message'] = 'Thank you, ' . $full_name . '. Your message has been received. We will be in touch soon.';

    } catch (PDOException $e) {
        error_log('Lead insert error: ' . $e->getMessage());
        $result['message'] = 'Sorry, something went wrong. Please try again or contact us directly via WhatsApp.';
    }

    return $result;
}