<?php
namespace FreshConsultant;

if (!defined('ABSPATH')) {
    exit;
}

function register_training_post_type(): void {
    register_post_type(POST_TRAINING, [
        'labels' => [
            'name'          => __('Pelatihan', 'fresh-consultant'),
            'singular_name' => __('Pelatihan', 'fresh-consultant'),
            'add_new'       => __('Tambah Pelatihan', 'fresh-consultant'),
            'add_new_item'  => __('Tambah Pelatihan Baru', 'fresh-consultant'),
            'edit_item'     => __('Edit Pelatihan', 'fresh-consultant'),
            'new_item'      => __('Pelatihan Baru', 'fresh-consultant'),
            'view_item'     => __('Lihat Pelatihan', 'fresh-consultant'),
            'search_items'  => __('Cari Pelatihan', 'fresh-consultant'),
            'not_found'     => __('Pelatihan tidak ditemukan', 'fresh-consultant'),
            'menu_name'     => __('Pelatihan', 'fresh-consultant'),
        ],
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => ['slug' => get_training_slug(), 'with_front' => false],
        'menu_icon'    => 'dashicons-welcome-learn-more',
        'supports'     => ['title', 'editor', 'thumbnail', 'excerpt'],
        'show_in_rest' => true,
    ]);
}
add_action('init', __NAMESPACE__ . '\register_training_post_type');

function register_training_taxonomy(): void {
    register_taxonomy(TAX_TRAINING_CATEGORY, [POST_TRAINING], [
        'labels' => [
            'name'          => __('Kategori Pelatihan', 'fresh-consultant'),
            'singular_name' => __('Kategori', 'fresh-consultant'),
            'add_new_item'  => __('Tambah Kategori', 'fresh-consultant'),
            'edit_item'     => __('Edit Kategori', 'fresh-consultant'),
        ],
        'hierarchical'      => true,
        'public'            => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => ['slug' => get_training_category_slug()],
    ]);
}
add_action('init', __NAMESPACE__ . '\register_training_taxonomy');

function register_registration_post_type(): void {
    register_post_type(POST_REGISTRATION, [
        'labels' => [
            'name'          => __('Data Pendaftaran', 'fresh-consultant'),
            'singular_name' => __('Pendaftaran', 'fresh-consultant'),
            'menu_name'     => __('Data Pendaftaran', 'fresh-consultant'),
            'view_item'     => __('Lihat Pendaftaran', 'fresh-consultant'),
            'search_items'  => __('Cari Pendaftaran', 'fresh-consultant'),
            'not_found'     => __('Belum ada pendaftaran', 'fresh-consultant'),
        ],
        'public'          => false,
        'show_ui'         => true,
        'show_in_menu'    => true,
        'show_in_rest'    => false,
        'supports'        => ['title'],
        'menu_icon'       => 'dashicons-clipboard',
        'capability_type' => 'post',
        'map_meta_cap'    => true,
    ]);
}
add_action('init', __NAMESPACE__ . '\register_registration_post_type');

add_action('after_switch_theme', function () {
    register_training_post_type();
    register_training_taxonomy();
    register_registration_post_type();
    flush_rewrite_rules();
});

/**
 * Alamat (slug) bisa diubah di Customizer. Aturan URL disegarkan otomatis
 * sekali setiap kali slug berubah, jadi tidak perlu menyimpan ulang Permalink.
 */
function maybe_flush_rewrite_rules(): void {
    if (is_customize_preview()) {
        return;
    }

    $hash = md5(get_training_slug() . '|' . get_training_category_slug());

    if (get_option('fresh_consultant_rewrite_hash') !== $hash) {
        flush_rewrite_rules(false);
        update_option('fresh_consultant_rewrite_hash', $hash);
    }
}
add_action('init', __NAMESPACE__ . '\maybe_flush_rewrite_rules', 99);