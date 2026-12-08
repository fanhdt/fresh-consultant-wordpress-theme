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
const META_TRAINING_PREFIX  = '_fc_training_';   // meta key di database
const INPUT_TRAINING_PREFIX = 'fc_training_';    // name/id input di admin

/**
 * Data kontak perusahaan.
 * Bisa ditimpa lewat filter 'fresh_consultant_contact'.
 */
function get_contact(): array {
    static $contact = null;

    if ($contact === null) {
        $contact = (array) apply_filters('fresh_consultant_contact', [
            'company'              => 'PT FRESH GALANG MANDIRI',
            'address'              => 'No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162',
            'phone'                => '(0274) 422-1986',
            'email'                => 'fresh_consultant@yahoo.com',
            // Dipakai footer.php. Isi URL jika ingin tampil.
            'linkedin'             => '',
            'instagram'            => '',
            'facebook'             => '',
            'youtube'              => '',
            'tiktok'               => '',
            'registration_logo'    => '',
            'certification_logo_1' => '',
            'certification_logo_2' => '',
        ]);
    }

    return $contact;
}

function get_page_url(string $slug): string {
    $page = get_page_by_path($slug);
    return $page ? get_permalink($page) : home_url("/{$slug}/");
}