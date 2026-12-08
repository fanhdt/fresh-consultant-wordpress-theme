<?php
namespace FreshConsultant;

if (!defined('ABSPATH')) {
    exit;
}

require_once get_theme_file_path('/inc/helpers.php');
require_once get_theme_file_path('/inc/post-types.php');
require_once get_theme_file_path('/inc/training.php');
require_once get_theme_file_path('/inc/registration.php');
require_once get_theme_file_path('/inc/duplicate.php');

/**
 * Theme setup
 */
function theme_setup(): void {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');

    add_theme_support('custom-logo', [
        'height'      => 80,
        'width'       => 220,
        'flex-height' => true,
        'flex-width'  => true,
    ]);

    add_theme_support('html5', [
        'search-form', 'comment-form', 'comment-list',
        'gallery', 'caption', 'style', 'script',
    ]);

    register_nav_menus([
        'primary' => __('Primary Menu', 'fresh-consultant'),
        'footer'  => __('Footer Menu', 'fresh-consultant'),
    ]);
}
add_action('after_setup_theme', __NAMESPACE__ . '\theme_setup');

/**
 * Load theme assets
 */
function enqueue_assets(): void {
    wp_enqueue_style(
        'fresh-consultant-font',
        'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap',
        [],
        null
    );
    wp_enqueue_style(
        'fresh-consultant-style',
        get_stylesheet_uri(),
        [],
        wp_get_theme()->get('Version')
    );

    $script_path = get_theme_file_path('/assets/js/main.js');

    if (file_exists($script_path)) {
        wp_enqueue_script(
            'fresh-consultant-script',
            get_theme_file_uri('/assets/js/main.js'),
            [],
            filemtime($script_path),
            true
        );
    }

    // Ionicons (ikon telepon, email, dan media sosial di footer)
    wp_enqueue_script(
        'ionicons',
        'https://cdn.jsdelivr.net/npm/ionicons@7.4.0/dist/ionicons/ionicons.esm.js',
        [],
        '7.4.0',
        true
    );
}
add_action('wp_enqueue_scripts', __NAMESPACE__ . '\enqueue_assets');

/**
 * Ionicons harus dimuat sebagai module
 */
function ionicons_as_module(string $tag, string $handle): string {
    if ($handle !== 'ionicons') {
        return $tag;
    }

    $tag = preg_replace('/\stype=([\'"])text\/javascript\1/', '', $tag);

    return str_replace('<script ', '<script type="module" ', $tag);
}
add_filter('script_loader_tag', __NAMESPACE__ . '\ionicons_as_module', 10, 2);

/**
 * Pengaturan hero halaman depan
 */
function customize_hero(\WP_Customize_Manager $wp_customize): void {
    $wp_customize->add_section('fc_hero', [
        'title' => __('Hero Halaman Depan', 'fresh-consultant'),
    ]);

    $wp_customize->add_setting('fc_hero_image', ['sanitize_callback' => 'esc_url_raw']);
    $wp_customize->add_control(new \WP_Customize_Image_Control($wp_customize, 'fc_hero_image', [
        'label'   => __('Foto latar', 'fresh-consultant'),
        'section' => 'fc_hero',
    ]));

    $wp_customize->add_setting('fc_hero_eyebrow', [
        'default'           => 'Program Pelatihan',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('fc_hero_eyebrow', [
        'label'   => __('Teks kecil', 'fresh-consultant'),
        'section' => 'fc_hero',
    ]);

    $wp_customize->add_setting('fc_hero_title', [
        'default'           => "Kembangkan Kompetensi, Siapkan\nDiri untuk Tantangan Profesional",
        'sanitize_callback' => 'sanitize_textarea_field',
    ]);
    $wp_customize->add_control('fc_hero_title', [
        'label'   => __('Judul', 'fresh-consultant'),
        'type'    => 'textarea',
        'section' => 'fc_hero',
    ]);
}
add_action('customize_register', __NAMESPACE__ . '\customize_hero');

/**
 * Pengaturan footer di Tampilan > Sesuaikan > Footer
 */
function customize_footer(\WP_Customize_Manager $wp_customize): void {
    $wp_customize->add_section('fc_footer', [
        'title' => __('Footer', 'fresh-consultant'),
    ]);

    $images = [
        'fc_footer_registration_1' => 'Logo "Terdaftar di" 1 (mis. ALPK3 Indonesia)',
        'fc_footer_registration_2' => 'Logo "Terdaftar di" 2 (opsional)',
        'fc_footer_cert_1'         => 'Logo "Tersertifikasi" 1 (ISO)',
        'fc_footer_cert_2'         => 'Logo "Tersertifikasi" 2 (ISO)',
    ];

    foreach ($images as $id => $label) {
        $wp_customize->add_setting($id, ['sanitize_callback' => 'esc_url_raw']);
        $wp_customize->add_control(new \WP_Customize_Image_Control($wp_customize, $id, [
            'label'   => $label,
            'section' => 'fc_footer',
        ]));
    }

    $socials = [
        'linkedin'  => 'LinkedIn',
        'instagram' => 'Instagram',
        'facebook'  => 'Facebook',
        'youtube'   => 'YouTube',
        'tiktok'    => 'TikTok',
    ];

    foreach ($socials as $key => $label) {
        $wp_customize->add_setting("fc_footer_{$key}", ['sanitize_callback' => 'esc_url_raw']);
        $wp_customize->add_control("fc_footer_{$key}", [
            'label'       => "URL {$label}",
            'type'        => 'url',
            'section'     => 'fc_footer',
            'input_attrs' => ['placeholder' => 'https://'],
        ]);
    }
}
add_action('customize_register', __NAMESPACE__ . '\customize_footer');