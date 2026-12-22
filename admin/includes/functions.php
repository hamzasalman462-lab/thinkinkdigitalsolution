<?php
/**
 * Helper Functions
 * Location: includes/functions.php
 */

if (!defined('FORETHINK_APP')) {
    exit('Direct access not allowed.');
}

/**
 * Get a setting value from the settings table.
 */
function get_setting(PDO $pdo, string $key, $default = null)
{
    static $cache = null;

    if ($cache === null) {
        $cache = [];
        try {
            $stmt = $pdo->query("SELECT setting_key, setting_value FROM settings");
            while ($row = $stmt->fetch()) {
                $cache[$row['setting_key']] = $row['setting_value'];
            }
        } catch (PDOException $e) {
            error_log('Settings load error: ' . $e->getMessage());
        }
    }

    return $cache[$key] ?? $default;
}

/**
 * Escape output to prevent XSS attacks.
 */
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Generate or retrieve the CSRF token for the current session.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify a submitted CSRF token.
 */
function csrf_verify(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Format a price in USD.
 */
function format_pkr($amount): string
{
    if ($amount === null || $amount === '') {
        return '—';
    }
    // Show the exact number without dividing
    return '$' . number_format((float)$amount, 0);
}

/**
 * Get the visitor's IP address safely.
 */
function get_client_ip(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

/**
 * Redirect to a URL and stop execution.
 */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/**
 * Generate a URL-safe slug from a string.
 */
function make_slug(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9-]+/', '-', $text);
    $text = preg_replace('/-+/', '-', $text);
    return trim($text, '-');
}

/**
 * Truncate a string to a given length with an ellipsis.
 */
function str_limit(string $text, int $limit = 100, string $end = '...'): string
{
    $text = trim($text);
    if (mb_strlen($text) <= $limit) {
        return $text;
    }
    return mb_substr($text, 0, $limit) . $end;
}

/**
 * Format a datetime string into a friendly format.
 */
function format_date(?string $datetime, string $format = 'M d, Y'): string
{
    if (empty($datetime)) {
        return '—';
    }
    $ts = strtotime($datetime);
    return $ts ? date($format, $ts) : '—';
}

/**
 * Basic validation: is this a valid email?
 */
function is_valid_email(string $email): bool
{
    return (bool) filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Get a status badge color class (used in admin panel).
 */
function status_badge_class(string $status): string
{
    $allowed = ['new','contacted','qualified','converted','lost',
                'pending','confirmed','completed','cancelled','rescheduled',
                'active','paused','terminated'];

    return in_array($status, $allowed, true) ? $status : 'new';
}