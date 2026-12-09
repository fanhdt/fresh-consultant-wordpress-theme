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
 * Menu "Beranda" selalu mengarah ke alamat utama situs (mis. http://wordpress.test/),
 * apa pun URL yang tersimpan di Tampilan > Menu.
 */
function menu_home_link(array $items): array {
    foreach ($items as $item) {
        if (strtolower(trim($item->title)) === 'beranda') {
            $item->url = home_url('/');
        }
    }

    return $items;
}
add_filter('wp_nav_menu_objects', __NAMESPACE__ . '\menu_home_link');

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

/**
 * Gambar panel kiri halaman pendaftaran (Tampilan > Sesuaikan > Halaman Pendaftaran)
 */
function customize_registration(\WP_Customize_Manager $wp_customize): void {
    $wp_customize->add_section('fc_registration', [
        'title' => __('Halaman Pendaftaran', 'fresh-consultant'),
    ]);

    $wp_customize->add_setting('fc_registration_image', ['sanitize_callback' => 'esc_url_raw']);
    $wp_customize->add_control(new \WP_Customize_Image_Control($wp_customize, 'fc_registration_image', [
        'label'       => __('Gambar panel kiri', 'fresh-consultant'),
        'description' => __('Disarankan PNG tanpa latar (foto orang setengah badan), tinggi lebih besar dari lebar.', 'fresh-consultant'),
        'section'     => 'fc_registration',
    ]));
}
add_action('customize_register', __NAMESPACE__ . '\customize_registration');

/**
 * Informasi kontak di Tampilan > Sesuaikan > Informasi Kontak
 */
function customize_contact(\WP_Customize_Manager $wp_customize): void {
    $defaults = get_contact_defaults();

    $wp_customize->add_section('fc_contact', [
        'title'       => __('Informasi Kontak', 'fresh-consultant'),
        'description' => __('Tampil di footer. Kosongkan kolom untuk menyembunyikannya.', 'fresh-consultant'),
    ]);

    $fields = [
        'company' => ['Nama perusahaan', 'text',     'sanitize_text_field'],
        'address' => ['Alamat',          'textarea', 'sanitize_textarea_field'],
        'phone'   => ['Nomor telepon',   'text',     'sanitize_text_field'],
        'email'   => ['Email',           'email',    'sanitize_email'],
    ];

    foreach ($fields as $key => [$label, $type, $sanitize]) {
        $wp_customize->add_setting("fc_contact_{$key}", [
            'default'           => $defaults[$key] ?? '',
            'sanitize_callback' => $sanitize,
        ]);
        $wp_customize->add_control("fc_contact_{$key}", [
            'label'   => $label,
            'type'    => $type,
            'section' => 'fc_contact',
        ]);
    }
}
add_action('customize_register', __NAMESPACE__ . '\customize_contact');

/**
 * Pengaturan header, teks footer, dan alamat (slug) halaman pelatihan
 */
function customize_site_options(\WP_Customize_Manager $wp_customize): void {
    $defaults = get_setting_defaults();

    // Header
    $wp_customize->add_section('fc_header', ['title' => __('Header', 'fresh-consultant')]);

    $wp_customize->add_setting('fc_header_button_text', [
        'default'           => $defaults['header_button_text'],
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('fc_header_button_text', [
        'label'       => __('Teks tombol', 'fresh-consultant'),
        'description' => __('Kosongkan untuk menyembunyikan tombol.', 'fresh-consultant'),
        'type'        => 'text',
        'section'     => 'fc_header',
    ]);

    $wp_customize->add_setting('fc_header_button_url', [
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control('fc_header_button_url', [
        'label'       => __('Tautan tombol', 'fresh-consultant'),
        'description' => __('Kosongkan untuk memakai halaman dengan alamat "kontak".', 'fresh-consultant'),
        'type'        => 'url',
        'section'     => 'fc_header',
        'input_attrs' => ['placeholder' => 'https://'],
    ]);

    // Teks footer (ditambahkan ke section Footer)
    $footer_texts = [
        'footer_nav_title'        => ['Judul kolom navigasi',   ''],
        'footer_contact_title'    => ['Judul kolom kontak',     ''],
        'footer_registered_label' => ['Label logo "Terdaftar di"', ''],
        'footer_certified_label'  => ['Label logo "Tersertifikasi"', ''],
        'footer_hidden_menu'      => [
            'Menu yang disembunyikan di footer',
            __('Tulis judul menu, pisahkan dengan koma. Kosongkan jika semua menu ingin tampil.', 'fresh-consultant'),
        ],
    ];

    foreach ($footer_texts as $key => [$label, $description]) {
        $wp_customize->add_setting("fc_{$key}", [
            'default'           => $defaults[$key],
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        $wp_customize->add_control("fc_{$key}", [
            'label'       => $label,
            'description' => $description,
            'type'        => 'text',
            'section'     => 'fc_footer',
        ]);
    }

    // Alamat halaman pelatihan
    $wp_customize->add_section('fc_urls', [
        'title'       => __('Alamat Halaman Pelatihan', 'fresh-consultant'),
        'description' => __('Huruf kecil dan tanda hubung saja. Setelah diubah, tautan lama tidak berlaku lagi. Pastikan tidak sama dengan alamat halaman lain.', 'fresh-consultant'),
    ]);

    $urls = [
        'training_slug' => 'Awalan alamat pelatihan (mis. pelatihan, kursus, program)',
        'category_slug' => 'Awalan alamat kategori (mis. kategori-pelatihan)',
    ];

    foreach ($urls as $key => $label) {
        $wp_customize->add_setting("fc_{$key}", [
            'default'           => $defaults[$key],
            'sanitize_callback' => 'sanitize_title',
        ]);
        $wp_customize->add_control("fc_{$key}", [
            'label'   => $label,
            'type'    => 'text',
            'section' => 'fc_urls',
        ]);
    }
}
add_action('customize_register', __NAMESPACE__ . '\customize_site_options');