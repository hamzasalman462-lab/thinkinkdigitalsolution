<?php
/**
 * Appointment Handler
 * Location: includes/appointment-handler.php
 */

if (!defined('FORETHINK_APP')) {
    exit('Direct access not allowed.');
}

function process_appointment_form(PDO $pdo, array $data): array
{
    $result = ['success' => false, 'message' => '', 'errors' => []];

    if (!csrf_verify($data['csrf_token'] ?? null)) {
        $result['message'] = 'Your session expired. Please refresh and try again.';
        return $result;
    }

    if (!empty($data['website_url'])) {
        $result['success'] = true;
        $result['message'] = 'Thank you. We will confirm your appointment shortly.';
        return $result;
    }

    $full_name        = trim($data['full_name'] ?? '');
    $email            = trim($data['email'] ?? '');
    $phone            = trim($data['phone'] ?? '');
    $company          = trim($data['company'] ?? '');
    $country          = trim($data['country'] ?? ''); // Country/Timezone
    $service_interest = trim($data['service_interest'] ?? '');
    $budget_range     = trim($data['budget_range'] ?? '');
    $preferred_date   = trim($data['preferred_date'] ?? '');
    $preferred_time   = trim($data['preferred_time'] ?? '');
    $notes            = trim($data['notes'] ?? '');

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

    if ($country === '') {
        $result['errors']['country'] = 'Please select your country.';
    }

    if ($preferred_date === '') {
        $result['errors']['preferred_date'] = 'Please choose a preferred date.';
    } else {
        $d = DateTime::createFromFormat('Y-m-d', $preferred_date);
        if (!$d || $d->format('Y-m-d') !== $preferred_date) {
            $result['errors']['preferred_date'] = 'Invalid date format.';
        } else {
            $today   = new DateTime('today');
            $maxDate = new DateTime('+60 days');
            if ($d < $today) {
                $result['errors']['preferred_date'] = 'Date cannot be in the past.';
            } elseif ($d > $maxDate) {
                $result['errors']['preferred_date'] = 'Date must be within 60 days.';
            }
        }
    }

    if ($preferred_time === '') {
        $result['errors']['preferred_time'] = 'Please choose a preferred time.';
    } elseif (!preg_match('/^\d{2}:\d{2}$/', $preferred_time)) {
        $result['errors']['preferred_time'] = 'Invalid time format.';
    }

    if ($notes !== '' && mb_strlen($notes) > 3000) {
        $result['errors']['notes'] = 'Notes are too long (max 3000 characters).';
    }

    if (!empty($result['errors'])) {
        $result['message'] = 'Please fix the highlighted fields and try again.';
        return $result;
    }

    $ip = get_client_ip();
    try {
        $pdo->exec("DELETE FROM contact_rate_limit WHERE submitted_at < (NOW() - INTERVAL 1 HOUR)");
        $stmt = $pdo->prepare("SELECT COUNT(*) AS cnt FROM contact_rate_limit WHERE ip_address = ? AND submitted_at > (NOW() - INTERVAL 15 MINUTE)");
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
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("
            INSERT INTO leads
                (full_name, email, phone, company, service_interest, budget_range,
                 message, source, status, ip_address, user_agent, follow_up_date)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'appointment', 'new', ?, ?, ?)
        ");
        $leadMessage = 'Appointment request for ' . $preferred_date . ' at ' . $preferred_time . ' (' . $country . ').';
        if ($notes !== '') {
            $leadMessage .= "\n\nNotes: " . $notes;
        }
        $stmt->execute([
            $full_name,
            $email,
            $phone ?: null,
            $company ?: null,
            $service_interest ?: null,
            $budget_range ?: null,
            $leadMessage,
            $ip,
            mb_substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
            $preferred_date,
        ]);
        $lead_id = (int)$pdo->lastInsertId();

        $stmt = $pdo->prepare("
            INSERT INTO appointments
                (lead_id, full_name, email, phone, company,
                 preferred_date, preferred_time, timezone,
                 service_interest, budget_range, notes, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
        ");
        $stmt->execute([
            $lead_id,
            $full_name,
            $email,
            $phone ?: null,
            $company ?: null,
            $preferred_date,
            $preferred_time . ':00',
            $country, // Saves the exact country name (e.g., "United States (PST)")
            $service_interest ?: null,
            $budget_range ?: null,
            $notes ?: null,
        ]);
        $appointment_id = (int)$pdo->lastInsertId();

        $stmt = $pdo->prepare("INSERT INTO lead_notes (lead_id, note, note_type) VALUES (?, ?, 'note')");
        $noteText = "Appointment requested for {$preferred_date} at {$preferred_time} ({$country}). Appointment ID: {$appointment_id}.";
        $stmt->execute([$lead_id, $noteText]);

        $stmt = $pdo->prepare("INSERT INTO contact_rate_limit (ip_address, form_type) VALUES (?, 'appointment')");
        $stmt->execute([$ip]);

        $pdo->commit();

        $adminEmail = get_setting($pdo, 'contact_email', '');
        if ($adminEmail && filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
            send_appointment_notification($adminEmail, [
                'name'           => $full_name,
                'email'          => $email,
                'phone'          => $phone,
                'company'        => $company,
                'country'        => $country,
                'service'        => $service_interest,
                'budget'         => $budget_range,
                'preferred_date' => $preferred_date,
                'preferred_time' => $preferred_time,
                'notes'          => $notes,
                'appointment_id' => $appointment_id,
                'lead_id'        => $lead_id,
            ]);
        }

        $result['success'] = true;
        $result['message'] = 'Thank you, ' . $full_name . '. Your appointment request has been received. We will confirm shortly by email or WhatsApp.';

    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Appointment insert error: ' . $e->getMessage());
        $result['message'] = 'Sorry, something went wrong. Please try again or contact us directly.';
    }

    return $result;
}

function send_appointment_notification(string $to, array $info): void
{
    $siteName = 'FORETHINK AGENCY';
    $subject  = "[{$siteName}] New Appointment Request";

    $lines = [
        "New appointment request received.",
        "",
        "Name: " . $info['name'],
        "Email: " . $info['email'],
        "Phone: " . ($info['phone'] ?: '—'),
        "Company: " . ($info['company'] ?: '—'),
        "Country: " . ($info['country'] ?: '—'),
        "Service: " . ($info['service'] ?: '—'),
        "Budget: " . ($info['budget'] ?: '—'),
        "",
        "Preferred date: " . $info['preferred_date'],
        "Preferred time: " . $info['preferred_time'] . " (" . $info['country'] . ")",
        "",
        "Notes:",
        $info['notes'] ?: '—',
        "",
        "---",
        "Appointment ID: " . $info['appointment_id'],
        "Lead ID: " . $info['lead_id'],
    ];

    $body = implode("\n", $lines);

    $headers = [
        'From: ' . $siteName . ' <no-reply@' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . '>',
        'Reply-To: ' . $info['email'],
        'Content-Type: text/plain; charset=UTF-8',
        'X-Mailer: PHP/' . phpversion(),
    ];

    @mail($to, $subject, $body, implode("\r\n", $headers));
}