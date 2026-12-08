<?php
namespace FreshConsultant;

if (!defined('ABSPATH')) {
    exit;
}

require_once get_theme_file_path('/inc/helpers.php');
require_once get_theme_file_path('/inc/post-types.php');
require_once get_theme_file_path('/inc/training.php');
require_once get_theme_file_path('/inc/registration.php');

// Hanya aktifkan jika Anda sudah punya data lama (training / training_registration).
// Jalan sekali, lalu bisa dihapus.
// require_once get_theme_file_path('/inc/migrate-legacy-names.php');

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
}
add_action('wp_enqueue_scripts', __NAMESPACE__ . '\enqueue_assets');