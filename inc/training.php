<?php
namespace FreshConsultant;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Key array = nama pendek (method, price, ...).
 * Meta key DB  = META_TRAINING_PREFIX . key   (mis. _fc_training_method)
 * Input admin  = INPUT_TRAINING_PREFIX . key  (mis. fc_training_method)
 */
function get_training_fields(): array {
    return [
        'method' => [
            'label'   => 'Metode Pelatihan',
            'type'    => 'select',
            'options' => ['Online' => 'Online', 'Offline' => 'Offline'],
        ],
        'certification' => [
            'label'   => 'Sertifikasi',
            'type'    => 'select',
            'options' => ['Bersertifikat' => 'Bersertifikat', 'Non Sertifikasi' => 'Non Sertifikasi'],
        ],
        'location' => ['label' => 'Lokasi',            'type' => 'text'],
        'date'     => ['label' => 'Tanggal Pelatihan', 'type' => 'date'],
        'duration' => ['label' => 'Durasi',            'type' => 'text'],
        'price'    => ['label' => 'Harga',             'type' => 'number', 'attrs' => ['min' => 0, 'step' => 1000]],
    ];
}

function sanitize_training_field(string $key, $raw) {
    $field = get_training_fields()[$key] ?? null;
    if (!$field || !is_scalar($raw)) {
        return '';
    }

    $value = sanitize_text_field(wp_unslash((string) $raw));

    switch ($field['type']) {
        case 'select':
            return array_key_exists($value, $field['options']) ? $value : '';
        case 'number':
            return $value === '' ? '' : absint($value);
        case 'date':
            return preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) ? $value : '';
        default:
            return $value;
    }
}

function render_training_control(string $name, array $field, $value = ''): void {
    if ($field['type'] === 'select') {
        printf('<select id="%1$s" name="%1$s">', esc_attr($name));
        foreach ($field['options'] as $val => $label) {
            printf(
                '<option value="%s"%s>%s</option>',
                esc_attr($val),
                selected($value, $val, false),
                esc_html($label)
            );
        }
        echo '</select>';
        return;
    }

    $attrs = '';
    foreach ($field['attrs'] ?? [] as $attr => $attr_value) {
        $attrs .= sprintf(' %s="%s"', esc_attr($attr), esc_attr($attr_value));
    }

    printf(
        '<input class="regular-text" type="%1$s" id="%2$s" name="%2$s" value="%3$s"%4$s>',
        esc_attr($field['type']),
        esc_attr($name),
        esc_attr($value),
        $attrs
    );
}

function add_training_meta_box(): void {
    add_meta_box(
        'fresh_consultant_training_details',
        __('Informasi Pelatihan', 'fresh-consultant'),
        __NAMESPACE__ . '\render_training_meta_box',
        POST_TRAINING,
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', __NAMESPACE__ . '\add_training_meta_box');

function render_training_meta_box(\WP_Post $post): void {
    wp_nonce_field('fresh_consultant_save_training_details', 'fresh_consultant_training_nonce');

    echo '<table class="form-table"><tbody>';
    foreach (get_training_fields() as $key => $field) {
        $name = INPUT_TRAINING_PREFIX . $key;
        echo '<tr><th><label for="' . esc_attr($name) . '">' . esc_html($field['label']) . '</label></th><td>';
        render_training_control($name, $field, get_post_meta($post->ID, META_TRAINING_PREFIX . $key, true));
        echo '</td></tr>';
    }
    echo '</tbody></table>';
}

function save_training_details(int $post_id): void {
    $nonce = isset($_POST['fresh_consultant_training_nonce'])
        ? sanitize_text_field(wp_unslash($_POST['fresh_consultant_training_nonce']))
        : '';

    if (
        !wp_verify_nonce($nonce, 'fresh_consultant_save_training_details') ||
        (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) ||
        !current_user_can('edit_post', $post_id)
    ) {
        return;
    }

    foreach (array_keys(get_training_fields()) as $key) {
        $input = INPUT_TRAINING_PREFIX . $key;
        if (!isset($_POST[$input])) {
            continue;
        }

        $value    = sanitize_training_field($key, $_POST[$input]);
        $meta_key = META_TRAINING_PREFIX . $key;

        if ($value === '') {
            delete_post_meta($post_id, $meta_key);
        } else {
            update_post_meta($post_id, $meta_key, $value);
        }
    }
}
add_action('save_post_' . POST_TRAINING, __NAMESPACE__ . '\save_training_details');

/**
 * Mengembalikan array data pelatihan (bukan objek post).
 */
function get_training_data(?int $post_id = null): array {
    $post_id = $post_id ?: get_the_ID();

    $data = [];
    foreach (array_keys(get_training_fields()) as $key) {
        $data[$key] = get_post_meta($post_id, META_TRAINING_PREFIX . $key, true);
    }

    $terms = get_the_terms($post_id, TAX_TRAINING_CATEGORY);
    $terms = ($terms && !is_wp_error($terms)) ? $terms : [];

    $data['categories']     = wp_list_pluck($terms, 'name');
    $data['category_slugs'] = wp_list_pluck($terms, 'slug');
    $data['price_label']    = $data['price'] !== ''
        ? 'Rp' . number_format((int) $data['price'], 0, ',', '.')
        : 'Hubungi kami';
    $data['date_label']     = $data['date']
        ? wp_date(get_option('date_format'), strtotime($data['date']))
        : 'Tanggal menyusul';

    return $data;
}

function get_training_locations(string $certification = ''): array {
    global $wpdb;

    $sql = "SELECT DISTINCT loc.meta_value
            FROM {$wpdb->postmeta} loc
            INNER JOIN {$wpdb->posts} p ON p.ID = loc.post_id
            WHERE loc.meta_key = %s
              AND loc.meta_value <> ''
              AND p.post_type = %s
              AND p.post_status = 'publish'";

    $params = [META_TRAINING_PREFIX . 'location', POST_TRAINING];

    if ($certification !== '') {
        $exists = $certification === 'Bersertifikat' ? 'EXISTS' : 'NOT EXISTS';
        $sql .= " AND {$exists} (
                    SELECT 1 FROM {$wpdb->postmeta} c
                    WHERE c.post_id = p.ID AND c.meta_key = %s AND c.meta_value = %s
                  )";
        $params[] = META_TRAINING_PREFIX . 'certification';
        $params[] = 'Bersertifikat';
    }

    $sql .= ' ORDER BY loc.meta_value ASC';

    return $wpdb->get_col($wpdb->prepare($sql, ...$params));
}