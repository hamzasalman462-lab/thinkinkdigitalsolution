<?php
/**
 * Customizer Save Handler
 * Location: admin/includes/customizer-save.php
 */

if (!defined('FORETHINK_APP')) {
    exit('Direct access not allowed.');
}

require_once __DIR__ . '/customizer-helper.php';

function customizer_upload_error_message(int $code, string $label): string
{
    switch ($code) {
        case UPLOAD_ERR_INI_SIZE:
            return "$label: file is larger than upload_max_filesize (" . ini_get('upload_max_filesize') . ").";
        case UPLOAD_ERR_FORM_SIZE:
            return "$label: file is larger than the form allows.";
        case UPLOAD_ERR_PARTIAL:
            return "$label: file was only partially uploaded. Try again.";
        case UPLOAD_ERR_NO_TMP_DIR:
            return "$label: server has no temporary upload folder.";
        case UPLOAD_ERR_CANT_WRITE:
            return "$label: server could not write the file to disk.";
        case UPLOAD_ERR_EXTENSION:
            return "$label: upload was blocked by a PHP extension.";
        default:
            return "$label: upload failed (error code $code).";
    }
}

function handle_customizer_save(PDO $pdo): array
{
    $errors = [];

    // PHP empties $_POST when the request is bigger than post_max_size
    if (empty($_POST) && !empty($_SERVER['CONTENT_LENGTH'])) {
        return [
            'The upload was too large (' . round($_SERVER['CONTENT_LENGTH'] / 1048576, 1) . ' MB). '
            . 'Server limits: post_max_size = ' . ini_get('post_max_size')
            . ', upload_max_filesize = ' . ini_get('upload_max_filesize')
            . '. Upload fewer or smaller images at once, or raise these in php.ini and restart Apache.'
        ];
    }

    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        return ['Session expired. Please refresh and try again.'];
    }

    $valuesToSave = [];

    // ---------- Text / number / enum fields ----------
    $textFields = [
        'custom_logo_type'           => ['enum', ['text', 'image', 'both']],
        'custom_logo_text'           => ['text', null],
        'custom_logo_size'           => ['int', [16, 200]],
        'custom_font_base_size'      => ['int', [12, 24]],
        'custom_font_heading_weight' => ['enum', ['300', '400', '500', '600', '700', '800', '900']],
        'custom_bg_hero_overlay'     => ['float', [0, 0.95]],
        'custom_bg_cta_overlay'      => ['float', [0, 0.95]],
        'custom_bg_footer_overlay'   => ['float', [0, 0.95]],
        'custom_anim_speed'          => ['float', [0.3, 3.0]],
        'custom_mode_default'        => ['enum', ['dark', 'light']],
        'custom_gradient_angle'      => ['int', [0, 360]],
        'custom_gradient_hero_angle' => ['int', [0, 360]],
        'custom_gradient_btn_angle'  => ['int', [0, 360]],
        'custom_css'                 => ['raw', null],
        'custom_js'                  => ['raw', null],
        'custom_head_html'           => ['raw', null],
    ];

    foreach ($textFields as $key => [$type, $rule]) {
        if (!array_key_exists($key, $_POST)) continue;
        $raw = (string)$_POST[$key];

        switch ($type) {
            case 'text': $raw = trim($raw); break;
            case 'enum':
                $raw = trim($raw);
                if ($rule && !in_array($raw, $rule, true)) $raw = $rule[0];
                break;
            case 'int':
                $raw = (string)(int)$raw;
                if ($rule) $raw = (string)max($rule[0], min($rule[1], (int)$raw));
                break;
            case 'float':
                $raw = (string)round((float)$raw, 2);
                if ($rule) $raw = (string)max($rule[0], min($rule[1], (float)$raw));
                break;
            case 'raw': break;
        }
        $valuesToSave[$key] = $raw;
    }

    // ---------- Hex color fields ----------
    $colorFields = [
        'custom_color_primary', 'custom_color_primary_dark', 'custom_color_primary_light',
        'custom_color_bg_black', 'custom_color_bg_dark', 'custom_color_bg_card',
        'custom_color_text_primary', 'custom_color_text_secondary', 'custom_color_text_muted',
        'custom_mode_light_bg', 'custom_mode_light_card', 'custom_mode_light_text', 'custom_mode_light_muted',
        'custom_gradient_color_1', 'custom_gradient_color_2',
        'custom_gradient_hero_c1', 'custom_gradient_hero_c2',
        'custom_gradient_btn_c1', 'custom_gradient_btn_c2',
    ];
    foreach ($colorFields as $key) {
        if (!isset($_POST[$key])) continue;
        $val = trim((string)$_POST[$key]);
        if (preg_match('/^#[0-9a-fA-F]{6}$/', $val)) {
            $valuesToSave[$key] = strtoupper($val);
        }
    }

    // ---------- Fonts (validated to prevent CSS injection) ----------
    foreach (['custom_font_heading', 'custom_font_body'] as $key) {
        if (!isset($_POST[$key])) continue;
        $val = trim((string)$_POST[$key]);
        if ($val !== '' && preg_match('/^[A-Za-z0-9 \-]{1,60}$/', $val)) {
            $valuesToSave[$key] = $val;
        }
    }
    if (isset($_POST['custom_font_google_url'])) {
        $val = trim((string)$_POST['custom_font_google_url']);
        if ($val === '' || preg_match('#^https://fonts\.googleapis\.com/#', $val)) {
            $valuesToSave['custom_font_google_url'] = $val;
        }
    }

    // ---------- Preset ----------
    if (isset($_POST['custom_active_preset'])) {
        $val = trim((string)$_POST['custom_active_preset']);
        if (preg_match('/^[a-z0-9_-]{1,30}$/', $val)) {
            $valuesToSave['custom_active_preset'] = $val;
        }
    }

    // ---------- Checkboxes ----------
    $boolFields = [
        'custom_anim_enabled', 'custom_anim_letter_reveal', 'custom_anim_reveal',
        'custom_anim_typing', 'custom_anim_float', 'custom_anim_hover_lift',
        'custom_anim_hero_3d', 'custom_anim_magnetic', 'custom_anim_liquid_glass',
        'custom_mode_toggle',
        'custom_gradient_enabled', 'custom_gradient_hero', 'custom_gradient_btn',
    ];
    foreach ($boolFields as $key) {
        $valuesToSave[$key] = !empty($_POST[$key]) ? '1' : '0';
    }

    // ---------- Image uploads ----------
    $uploads = [
        'custom_logo_image'             => 'logo',
        'custom_favicon'                => 'favicon',
        'custom_og_image'               => 'og',
        'custom_bg_hero'                => 'bg-hero',
        'custom_bg_page_about'          => 'bg-about',
        'custom_bg_page_services'       => 'bg-services',
        'custom_bg_page_service_detail' => 'bg-service-detail',
        'custom_bg_page_portfolio'      => 'bg-portfolio',
        'custom_bg_page_project'        => 'bg-project',
        'custom_bg_page_blog'           => 'bg-blog',
        'custom_bg_page_blog_post'      => 'bg-blog-post',
        'custom_bg_page_pricing'        => 'bg-pricing',
        'custom_bg_page_contact'        => 'bg-contact',
        'custom_bg_page_book_call'      => 'bg-book-call',
        'custom_bg_page_terms'          => 'bg-terms',
        'custom_bg_page_privacy_policy' => 'bg-privacy-policy',
        'custom_bg_cta'                 => 'bg-cta',
        'custom_bg_footer'              => 'bg-footer',
        'custom_bg_admin_sidebar'       => 'bg-admin-side',
        'custom_bg_admin_topbar'        => 'bg-admin-top',
    ];

    $uploadDir = UPLOAD_DIR . '/customizer';
    if (!is_dir($uploadDir) && !@mkdir($uploadDir, 0755, true)) {
        $errors[] = 'Could not create upload folder: ' . $uploadDir;
    } elseif (!is_writable($uploadDir)) {
        $errors[] = 'Upload folder is not writable: ' . $uploadDir;
    }

    $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml', 'image/gif', 'image/x-icon', 'image/vnd.microsoft.icon'];
    $extMap = [
        'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp',
        'image/svg+xml' => 'svg', 'image/gif' => 'gif',
        'image/x-icon' => 'ico', 'image/vnd.microsoft.icon' => 'ico',
    ];

    $uploadErrors = [];

    foreach ($uploads as $field => $prefix) {
        $label = ucwords(str_replace('_', ' ', preg_replace('/^custom_/', '', $field)));

        if (!empty($_POST[$field . '_remove'])) {
            $old = customizer($pdo, $field, '');
            if ($old && strpos($old, UPLOAD_URL) === 0) {
                $file = $uploadDir . '/' . basename($old);
                if (file_exists($file)) @unlink($file);
            }
            $valuesToSave[$field] = '';
            continue;
        }

        if (!isset($_FILES[$field])) continue;

        $err = (int)$_FILES[$field]['error'];
        if ($err === UPLOAD_ERR_NO_FILE) continue;

        if ($err !== UPLOAD_ERR_OK) {
            $uploadErrors[] = customizer_upload_error_message($err, $label);
            continue;
        }

        $tmp = $_FILES[$field]['tmp_name'];
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($tmp);

        if (!in_array($mime, $allowed, true)) {
            $uploadErrors[] = "$label: invalid file type ($mime).";
            continue;
        }

        if ($mime === 'image/svg+xml') {
            $svg = (string)file_get_contents($tmp);
            if (preg_match('/<script|\son\w+\s*=|javascript:|<foreignObject/i', $svg)) {
                $uploadErrors[] = "$label: SVG contains scripts and was rejected.";
                continue;
            }
        }

        $ext = $extMap[$mime] ?? 'png';
        $filename = $prefix . '-' . date('Ymd-His') . '-' . bin2hex(random_bytes(3)) . '.' . $ext;
        $target = $uploadDir . '/' . $filename;

        if (!move_uploaded_file($tmp, $target)) {
            $uploadErrors[] = "$label: failed to save the file to $uploadDir.";
            continue;
        }

        $old = customizer($pdo, $field, '');
        if ($old && strpos($old, UPLOAD_URL) === 0) {
            $oldFile = $uploadDir . '/' . basename($old);
            if (file_exists($oldFile)) @unlink($oldFile);
        }

        $valuesToSave[$field] = UPLOAD_URL . '/customizer/' . $filename;
    }

    // ---------- Save ----------
    try {
        $stmt = $pdo->prepare("
            INSERT INTO settings (setting_key, setting_value, setting_group)
            VALUES (?, ?, 'customizer')
            ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), setting_group = 'customizer'
        ");
        foreach ($valuesToSave as $k => $v) {
            $stmt->execute([$k, $v]);
        }
    } catch (PDOException $e) {
        error_log('Customizer save error: ' . $e->getMessage());
        $errors[] = 'Database error: ' . $e->getMessage();
    }

    if ($uploadErrors) {
        $errors[] = 'Settings were saved, but some images were not:';
        $errors = array_merge($errors, $uploadErrors);
    }

    return $errors;
}