<?php
namespace FreshConsultant;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Field pendaftaran.
 * step     : langkah form (1-2). Langkah 3 = konfirmasi.
 * full     : true = selebar penuh (default dua kolom).
 * required : default true.
 */
function get_registration_fields(): array {
    return [
        'training_id'       => ['step' => 1, 'label' => 'Judul Pelatihan', 'type' => 'training_select', 'sanitize' => 'absint', 'meta' => '_fc_registered_training_id', 'review' => 'training'],
        'participant_count' => ['step' => 1, 'label' => 'Jumlah Peserta',  'type' => 'number', 'attrs' => ['min' => 1, 'max' => 100], 'placeholder' => 'Contoh: 10 Peserta', 'sanitize' => 'absint', 'meta' => '_fc_participant_count', 'review' => 'count'],
        'company'           => ['step' => 1, 'label' => 'Nama Perusahaan', 'type' => 'text',  'full' => true, 'placeholder' => 'Masukkan nama perusahaan', 'sanitize' => 'sanitize_text_field', 'meta' => '_fc_company',          'review' => 'company'],
        'contact_name'      => ['step' => 2, 'label' => 'Nama Lengkap',    'type' => 'text',  'placeholder' => 'Nama lengkap',             'sanitize' => 'sanitize_text_field', 'meta' => '_fc_contact_name',     'review' => 'name'],
        'email'             => ['step' => 2, 'label' => 'Alamat Email',    'type' => 'email', 'placeholder' => 'nama@email.com',           'sanitize' => 'sanitize_email',      'meta' => '_fc_contact_email',    'review' => 'email'],
        'phone'             => ['step' => 2, 'label' => 'Nomor Telepon',   'type' => 'tel',   'placeholder' => 'Contoh: 081234567890',     'sanitize' => 'sanitize_text_field', 'meta' => '_fc_contact_phone',    'review' => 'phone'],
        'position'          => ['step' => 2, 'label' => 'Jabatan',         'type' => 'text',  'placeholder' => 'Contoh: HR Manager',       'sanitize' => 'sanitize_text_field', 'meta' => '_fc_contact_position', 'review' => 'position'],
        'message'           => ['step' => 2, 'label' => 'Pesan',           'type' => 'textarea', 'full' => true, 'required' => false, 'placeholder' => 'Tulis pesan Anda', 'sanitize' => 'sanitize_textarea_field', 'meta' => '_fc_message', 'review' => 'message'],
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
        $raw   = $post[$key] ?? '';
        $value = call_user_func($field['sanitize'], is_scalar($raw) ? wp_unslash((string) $raw) : '');
        $empty = $value === '' || $value === 0;

        if ($empty && ($field['required'] ?? true)) {
            return new \WP_Error('invalid', 'Mohon lengkapi semua data dengan benar.');
        }

        $clean[$key] = $value;
        if (!$empty) {
            $meta[$field['meta']] = $value;
        }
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

/**
 * Nilai awal field: dari data yang dikirim halaman detail pelatihan (POST),
 * atau dari form ini sendiri jika terjadi kesalahan. training_id juga boleh lewat URL.
 */
function get_registration_old_value(string $key): string {
    if (isset($_POST[$key]) && is_scalar($_POST[$key])) {
        return (string) wp_unslash($_POST[$key]);
    }

    if ($key === 'training_id' && isset($_GET['training_id'])) {
        return (string) absint($_GET['training_id']);
    }

    return '';
}

/** Satu helper untuk semua .form-group */
function render_registration_field(string $key, array $field): void {
    $required = $field['required'] ?? true;
    $value    = get_registration_old_value($key);

    printf('<div class="form-group%s">', !empty($field['full']) ? ' form-group--full' : '');
    printf(
        '<label for="%s">%s%s</label>',
        esc_attr($key),
        esc_html($field['label']),
        $required ? ' <span class="required" aria-hidden="true">*</span>' : ' <small>(opsional)</small>'
    );

    if ($field['type'] === 'training_select') {
        $selected = absint($value);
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
    } elseif ($field['type'] === 'textarea') {
        printf(
            '<textarea id="%1$s" name="%1$s" rows="3" placeholder="%2$s"%3$s>%4$s</textarea>',
            esc_attr($key),
            esc_attr($field['placeholder'] ?? ''),
            $required ? ' required' : '',
            esc_textarea($value)
        );
    } else {
        $attrs = '';
        foreach ($field['attrs'] ?? [] as $a => $v) {
            $attrs .= sprintf(' %s="%s"', esc_attr($a), esc_attr($v));
        }
        printf(
            '<input type="%1$s" id="%2$s" name="%2$s" placeholder="%3$s" value="%4$s"%5$s%6$s>',
            esc_attr($field['type']),
            esc_attr($key),
            esc_attr($field['placeholder'] ?? ''),
            esc_attr($value),
            $attrs,
            $required ? ' required' : ''
        );
    }
    echo '</div>';
}