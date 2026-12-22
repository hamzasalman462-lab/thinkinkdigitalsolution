<?php
/**
 * Customizer Helper
 * Location: admin/includes/customizer-helper.php
 */

if (!defined('FORETHINK_APP')) {
    exit('Direct access not allowed.');
}

function get_customizer(PDO $pdo): array
{
    static $cache = null;
    if ($cache !== null) return $cache;

    $defaults = [
        'custom_logo_type' => 'text',
        'custom_logo_image' => '',
        'custom_logo_text' => 'FORETHINK AGENCY',
        'custom_logo_size' => '48',
        'custom_favicon' => '',
        'custom_og_image' => '',

        'custom_color_primary' => '#8B5CF6',
        'custom_color_primary_dark' => '#4C1D95',
        'custom_color_primary_light' => '#C4B5FD',
        'custom_color_bg_black' => '#0A0A0A',
        'custom_color_bg_dark' => '#13131A',
        'custom_color_bg_card' => '#1A1A24',
        'custom_color_text_primary' => '#F5F3FF',
        'custom_color_text_secondary' => '#B4B4C4',
        'custom_color_text_muted' => '#6B6B7B',

        'custom_font_heading' => 'Space Grotesk',
        'custom_font_body' => 'DM Sans',
        'custom_font_google_url' => 'https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=DM+Sans:wght@400;500;600;700&display=swap',
        'custom_font_base_size' => '16',
        'custom_font_heading_weight' => '700',

        'custom_bg_hero' => '',
        'custom_bg_hero_overlay' => '0.55',
        'custom_bg_page_about' => '',
        'custom_bg_page_services' => '',
        'custom_bg_page_service_detail' => '',
        'custom_bg_page_portfolio' => '',
        'custom_bg_page_project' => '',
        'custom_bg_page_blog' => '',
        'custom_bg_page_blog_post' => '',
        'custom_bg_page_pricing' => '',
        'custom_bg_page_contact' => '',
        'custom_bg_page_book_call' => '',
        'custom_bg_page_terms' => '',
        'custom_bg_page_privacy_policy' => '',
        'custom_bg_cta' => '',
        'custom_bg_cta_overlay' => '0.55',
        'custom_bg_footer' => '',
        'custom_bg_footer_overlay' => '0.75',
        'custom_bg_admin_sidebar' => '',
        'custom_bg_admin_topbar' => '',

        'custom_anim_enabled' => '1',
        'custom_anim_speed' => '1.0',
        'custom_anim_letter_reveal' => '1',
        'custom_anim_reveal' => '1',
        'custom_anim_typing' => '1',
        'custom_anim_float' => '1',
        'custom_anim_hover_lift' => '1',
        'custom_anim_hero_3d' => '1',
        'custom_anim_magnetic' => '1',
        'custom_anim_liquid_glass' => '1',

        'custom_mode_default' => 'dark',
        'custom_mode_toggle' => '0',
        'custom_mode_light_bg' => '#F8F7FF',
        'custom_mode_light_card' => '#FFFFFF',
        'custom_mode_light_text' => '#1A1A24',
        'custom_mode_light_muted' => '#6B6B7B',
        'custom_active_preset' => 'purple',
        'custom_gradient_enabled' => '0',
        'custom_gradient_angle' => '135',
        'custom_gradient_color_1' => '#8B5CF6',
        'custom_gradient_color_2' => '#4C1D95',
        'custom_gradient_hero' => '0',
        'custom_gradient_hero_c1' => '#8B5CF6',
        'custom_gradient_hero_c2' => '#4C1D95',
        'custom_gradient_hero_angle' => '135',
        'custom_gradient_btn' => '0',
        'custom_gradient_btn_c1' => '#8B5CF6',
        'custom_gradient_btn_c2' => '#6D28D9',
        'custom_gradient_btn_angle' => '135',
        'custom_css' => '',
        'custom_js' => '',
        'custom_head_html' => '',
    ];

    $cache = $defaults;

    try {
        $stmt = $pdo->query("SELECT setting_key, setting_value FROM settings WHERE setting_group = 'customizer'");
        while ($row = $stmt->fetch()) {
            if (array_key_exists($row['setting_key'], $defaults)) {
                $cache[$row['setting_key']] = $row['setting_value'];
            }
        }
    } catch (PDOException $e) {
        error_log('Customizer load error: ' . $e->getMessage());
    }

    return $cache;
}

function customizer(PDO $pdo, string $key, $default = null)
{
    $all = get_customizer($pdo);
    return $all[$key] ?? $default;
}