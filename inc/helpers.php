<?php
namespace FreshConsultant;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Identifier terpusat. Ubah di sini saja jika perlu.
 */
const POST_TRAINING         = 'fc_training';
const POST_REGISTRATION     = 'fc_registration';
const TAX_TRAINING_CATEGORY = 'fc_training_category';
const META_TRAINING_PREFIX  = '_fc_training_';   
const INPUT_TRAINING_PREFIX = 'fc_training_';   

/**
 * Nilai awal data kontak. Dipakai sebagai isi awal kolom di
 * Tampilan > Sesuaikan > Informasi Kontak. Ganti di sini jika tema dipakai situs lain.
 */
function get_contact_defaults(): array {
    return [
        'company'              => 'PT FRESH GALANG MANDIRI',
        'address'              => 'No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162',
        'phone'                => '(0274) 422-1986',
        'email'                => 'fresh_consultant@yahoo.com',
        // Cadangan untuk footer.php (utamanya diatur lewat Customizer > Footer)
        'linkedin'             => '',
        'instagram'            => '',
        'facebook'             => '',
        'youtube'              => '',
        'tiktok'               => '',
        'registration_logo'    => '',
        'certification_logo_1' => '',
        'certification_logo_2' => '',
    ];
}

/**
 * Data kontak perusahaan: dari Tampilan > Sesuaikan > Informasi Kontak.
 * Kolom yang dikosongkan di sana tidak ditampilkan di footer.
 * Masih bisa ditimpa lewat filter 'fresh_consultant_contact'.
 */
function get_contact(): array {
    static $contact = null;

    if ($contact === null) {
        $contact = get_contact_defaults();

        foreach (['company', 'address', 'phone', 'email'] as $key) {
            $contact[$key] = trim((string) get_theme_mod("fc_contact_{$key}", $contact[$key]));
        }

        $contact = (array) apply_filters('fresh_consultant_contact', $contact);
    }

    return $contact;
}

function get_page_url(string $slug): string {
    $page = get_page_by_path($slug);
    return $page ? get_permalink($page) : home_url("/{$slug}/");
}

/**
 * Halaman pendaftaran = halaman ber-template "Training Registration",
 * apa pun slug-nya. Cadangan: halaman dengan slug "pendaftaran".
 */
function get_registration_page_url(): string {
    $pages = get_pages([
        'meta_key'    => '_wp_page_template',
        'meta_value'  => 'page-registration.php',
        'post_status' => 'publish',
        'number'      => 1,
    ]);

    return $pages ? get_permalink($pages[0]) : get_page_url('pendaftaran');
}

/**
 * Pengaturan teks & alamat yang bisa diubah di Tampilan > Sesuaikan.
 * Satu tempat untuk semua nilai awal.
 */
function get_setting_defaults(): array {
    return [
        'training_slug'          => 'pelatihan',
        'category_slug'          => 'kategori-pelatihan',
        'header_button_text'     => 'Hubungi Kami',
        'footer_nav_title'       => 'Navigasi',
        'footer_contact_title'   => 'Butuh bantuan?',
        'footer_registered_label' => 'Terdaftar di',
        'footer_certified_label' => 'Tersertifikasi',
        'footer_hidden_menu'     => 'Pelatihan',
    ];
}

function get_setting(string $key): string {
    $defaults = get_setting_defaults();

    return (string) get_theme_mod("fc_{$key}", $defaults[$key] ?? '');
}

/** Awalan URL pelatihan, mis. "pelatihan" -> situs.com/pelatihan/nama-pelatihan/ */
function get_training_slug(): string {
    return sanitize_title(get_setting('training_slug')) ?: 'pelatihan';
}

/** Awalan URL kategori. Tidak boleh sama dengan awalan pelatihan. */
function get_training_category_slug(): string {
    $slug = sanitize_title(get_setting('category_slug')) ?: 'kategori-pelatihan';

    return $slug === get_training_slug() ? $slug . '-kategori' : $slug;
}

/**
 * Tombol di header. Teks dikosongkan = tombol disembunyikan.
 * URL kosong = halaman dengan slug "kontak".
 */
function get_header_button(): array {
    $url = trim((string) get_theme_mod('fc_header_button_url', ''));

    return [
        'text' => trim(get_setting('header_button_text')),
        'url'  => $url !== '' ? $url : get_page_url('kontak'),
    ];
}