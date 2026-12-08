<?php
namespace FreshConsultant;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Menyalin satu pelatihan (isi, ringkasan, kolom info, gambar utama, kategori).
 *
 * @return int|\WP_Error ID salinan
 */
function duplicate_training(int $id) {
    $post = get_post($id);

    if (!$post || $post->post_type !== POST_TRAINING || !current_user_can('edit_post', $id)) {
        return new \WP_Error('forbidden', 'Pelatihan tidak dapat diduplikat.');
    }

    $new_id = wp_insert_post(wp_slash([
        'post_type'    => POST_TRAINING,
        'post_status'  => current_user_can('publish_posts') ? 'publish' : 'draft',
        'post_title'   => $post->post_title,
        'post_content' => $post->post_content,
        'post_excerpt' => $post->post_excerpt,
        'post_author'  => get_current_user_id(),
    ]), true);

    if (is_wp_error($new_id)) {
        return $new_id;
    }

    // Kolom Informasi Pelatihan
    foreach (array_keys(get_training_fields()) as $key) {
        $value = get_post_meta($id, META_TRAINING_PREFIX . $key, true);
        if ($value !== '') {
            update_post_meta($new_id, META_TRAINING_PREFIX . $key, $value);
        }
    }

    // Gambar utama
    $thumbnail = get_post_thumbnail_id($id);
    if ($thumbnail) {
        set_post_thumbnail($new_id, $thumbnail);
    }

    // Kategori
    $terms = wp_get_object_terms($id, TAX_TRAINING_CATEGORY, ['fields' => 'ids']);
    if (!is_wp_error($terms) && $terms) {
        wp_set_object_terms($new_id, $terms, TAX_TRAINING_CATEGORY);
    }

    return $new_id;
}

/**
 * Link "Duplikat" di bawah judul (satu pelatihan).
 */
function duplicate_training_link(array $actions, \WP_Post $post): array {
    if ($post->post_type === POST_TRAINING && current_user_can('edit_post', $post->ID)) {
        $url = wp_nonce_url(
            admin_url('admin.php?action=fc_duplicate_training&post=' . $post->ID),
            'fc_duplicate_' . $post->ID
        );
        $actions['fc_duplicate'] = '<a href="' . esc_url($url) . '">Duplikat</a>';
    }

    return $actions;
}
add_filter('post_row_actions', __NAMESPACE__ . '\duplicate_training_link', 10, 2);

/**
 * Duplikat satu pelatihan, lalu buka halaman edit salinannya.
 */
function handle_duplicate_training(): void {
    $id = isset($_GET['post']) ? absint($_GET['post']) : 0;
    check_admin_referer('fc_duplicate_' . $id);

    $new_id = duplicate_training($id);

    if (is_wp_error($new_id)) {
        wp_die(esc_html($new_id->get_error_message()));
    }

    wp_safe_redirect(admin_url('post.php?action=edit&post=' . $new_id));
    exit;
}
add_action('admin_action_fc_duplicate_training', __NAMESPACE__ . '\handle_duplicate_training');

/**
 * Aksi massal: tambah "Duplikat" ke dropdown Bulk actions.
 */
function add_bulk_duplicate(array $actions): array {
    $actions['fc_duplicate'] = 'Duplikat';
    return $actions;
}
add_filter('bulk_actions-edit-' . POST_TRAINING, __NAMESPACE__ . '\add_bulk_duplicate');

/**
 * Proses aksi massal: satu salinan untuk setiap pelatihan yang dicentang.
 */
function handle_bulk_duplicate(string $redirect_url, string $action, array $post_ids): string {
    if ($action !== 'fc_duplicate') {
        return $redirect_url;
    }

    $done = 0;
    foreach ($post_ids as $id) {
        if (!is_wp_error(duplicate_training((int) $id))) {
            $done++;
        }
    }

    return add_query_arg('fc_duplicated', $done, $redirect_url);
}
add_filter('handle_bulk_actions-edit-' . POST_TRAINING, __NAMESPACE__ . '\handle_bulk_duplicate', 10, 3);

/**
 * Pesan konfirmasi setelah aksi massal.
 */
function bulk_duplicate_notice(): void {
    if (!isset($_GET['fc_duplicated'])) {
        return;
    }

    $screen = get_current_screen();
    if (!$screen || $screen->id !== 'edit-' . POST_TRAINING) {
        return;
    }

    $count = absint($_GET['fc_duplicated']);
    printf(
        '<div class="notice notice-success is-dismissible"><p>%s</p></div>',
        esc_html(sprintf('%d pelatihan berhasil diduplikat.', $count))
    );
}
add_action('admin_notices', __NAMESPACE__ . '\bulk_duplicate_notice');