<?php
namespace FreshConsultant;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Migrasi SEKALI JALAN dari nama lama ke nama baru.
 * Backup database dulu. Aktifkan lewat require di functions.php,
 * buka dashboard admin sekali, lalu hapus file ini dan require-nya.
 */
function migrate_legacy_names(): void {
    if (get_option('fresh_consultant_names_migrated') || !current_user_can('manage_options')) {
        return;
    }

    global $wpdb;

    // Post type & taxonomy
    $wpdb->update($wpdb->posts, ['post_type' => POST_TRAINING],     ['post_type' => 'training']);
    $wpdb->update($wpdb->posts, ['post_type' => POST_REGISTRATION], ['post_type' => 'training_registration']);
    $wpdb->update($wpdb->term_taxonomy, ['taxonomy' => TAX_TRAINING_CATEGORY], ['taxonomy' => 'training_category']);

    // Meta pelatihan: training_method -> _fc_training_method, dst.
    foreach (array_keys(get_training_fields()) as $key) {
        $wpdb->update(
            $wpdb->postmeta,
            ['meta_key' => META_TRAINING_PREFIX . $key],
            ['meta_key' => 'training_' . $key]
        );
    }

    // Meta pendaftaran (dibatasi ke post type pendaftaran agar key umum seperti "company" aman)
    $map = [
        'registered_training_id' => '_fc_registered_training_id',
        'participant_count'      => '_fc_participant_count',
        'company'                => '_fc_company',
        'contact_name'           => '_fc_contact_name',
        'contact_email'          => '_fc_contact_email',
        'contact_phone'          => '_fc_contact_phone',
        'contact_position'       => '_fc_contact_position',
    ];
    foreach ($map as $old => $new) {
        $wpdb->query($wpdb->prepare(
            "UPDATE {$wpdb->postmeta} pm
             INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
             SET pm.meta_key = %s
             WHERE pm.meta_key = %s AND p.post_type = %s",
            $new, $old, POST_REGISTRATION
        ));
    }

    wp_cache_flush();
    flush_rewrite_rules();
    update_option('fresh_consultant_names_migrated', 1);
}
add_action('admin_init', __NAMESPACE__ . '\migrate_legacy_names');