<?php
namespace FreshConsultant;

if (!defined('ABSPATH')) {
    exit;
}

function get_registration_fields(): array {
    return [
        'training_id'       => ['step' => 1, 'label' => 'Program Pelatihan', 'type' => 'training_select', 'sanitize' => 'absint', 'meta' => '_fc_registered_training_id', 'review' => 'training'],
        'participant_count' => ['step' => 1, 'label' => 'Jumlah Peserta',    'type' => 'number', 'attrs' => ['min' => 1, 'max' => 100, 'value' => 1], 'sanitize' => 'absint', 'meta' => '_fc_participant_count', 'review' => 'count'],
        'company'           => ['step' => 1, 'label' => 'Nama Perusahaan',   'type' => 'text',  'placeholder' => 'Masukkan nama perusahaan', 'sanitize' => 'sanitize_text_field', 'meta' => '_fc_company',          'review' => 'company'],
        'contact_name'      => ['step' => 2, 'label' => 'Nama Lengkap',      'type' => 'text',  'placeholder' => 'Nama lengkap',             'sanitize' => 'sanitize_text_field', 'meta' => '_fc_contact_name',     'review' => 'name'],
        'email'             => ['step' => 2, 'label' => 'Alamat Email',      'type' => 'email', 'placeholder' => 'nama@email.com',           'sanitize' => 'sanitize_email',      'meta' => '_fc_contact_email',    'review' => 'email'],
        'phone'             => ['step' => 2, 'label' => 'Nomor Telepon',     'type' => 'tel',   'placeholder' => 'Contoh: 081234567890',     'sanitize' => 'sanitize_text_field', 'meta' => '_fc_contact_phone',    'review' => 'phone'],
        'position'          => ['step' => 2, 'label' => 'Jabatan',           'type' => 'text',  'placeholder' => 'Contoh: HR Manager',       'sanitize' => 'sanitize_text_field', 'meta' => '_fc_contact_position', 'review' => 'position'],
    ];
}

/** @return int|\WP_Error */
function process_registration(array $post) {
    $nonce = sanitize_text_field(wp_unslash($post['registration_nonce'] ?? ''));
    if (!wp_verify_nonce($nonce, 'fresh_consultant_submit_registration')) {
        return new \WP_Error('nonce', 'Sesi formulir tidak valid. Silakan muat ulang halaman.');
    }

    $clean = $meta = [];
    foreach (get_registration_fields() as $key => $field) {
        $raw = $post[$key] ?? '';
        $value = call_user_func($field['sanitize'], is_scalar($raw) ? wp_unslash((string) $raw) : '');
        if ($value === '' || $value === 0) {
            return new \WP_Error('invalid', 'Mohon lengkapi semua data dengan benar.');
        }
        $clean[$key]          = $value;
        $meta[$field['meta']] = $value;
    }

    if (!is_email($clean['email'])) {
        return new \WP_Error('invalid', 'Alamat email tidak valid.');
    }
    if ($clean['participant_count'] > 100) {
        return new \WP_Error('invalid', 'Jumlah peserta harus antara 1 sampai 100.');
    }

    $training = get_post($clean['training_id']);
    if (!$training || $training->post_type !== POST_TRAINING || $training->post_status !== 'publish') {
        return new \WP_Error('invalid', 'Silakan pilih pelatihan yang valid.');
    }

    $id = wp_insert_post([
        'post_type'   => POST_REGISTRATION,
        'post_status' => 'private',
        'post_title'  => sprintf('%s - %s', $clean['contact_name'], $training->post_title),
        'meta_input'  => $meta,
    ], true);

    return is_wp_error($id)
        ? new \WP_Error('save', 'Pendaftaran gagal disimpan. Silakan coba kembali.')
        : $id;
}

/** Satu helper untuk semua .form-group */
function render_registration_field(string $key, array $field): void {
    echo '<div class="form-group">';
    printf('<label for="%s">%s *</label>', esc_attr($key), esc_html($field['label']));

    if ($field['type'] === 'training_select') {
        $selected = isset($_GET['training_id']) ? absint($_GET['training_id']) : 0;
        printf('<select id="%1$s" name="%1$s" required><option value="">Pilih Pelatihan</option>', esc_attr($key));
        $trainings = get_posts([
            'post_type'   => POST_TRAINING,
            'numberposts' => -1,
            'orderby'     => 'title',
            'order'       => 'ASC',
        ]);
        foreach ($trainings as $p) {
            printf('<option value="%d"%s>%s</option>', $p->ID, selected($selected, $p->ID, false), esc_html($p->post_title));
        }
        echo '</select>';
    } else {
        $attrs = '';
        foreach ($field['attrs'] ?? [] as $a => $v) {
            $attrs .= sprintf(' %s="%s"', esc_attr($a), esc_attr($v));
        }
        printf(
            '<input type="%1$s" id="%2$s" name="%2$s" placeholder="%3$s"%4$s required>',
            esc_attr($field['type']), esc_attr($key), esc_attr($field['placeholder'] ?? ''), $attrs
        );
    }
    echo '</div>';
}