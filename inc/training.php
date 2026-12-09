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
        'date_end' => [
            'label' => 'Tanggal Selesai',
            'type'  => 'date',
            'help'  => 'Opsional. Isi jika pelatihan berlangsung lebih dari satu hari (tampil sebagai "2 - 4 September 2026").',
        ],
        'duration' => ['label' => 'Durasi',            'type' => 'text'],
        'price'    => ['label' => 'Harga',             'type' => 'number', 'attrs' => ['min' => 0, 'step' => 1000]],

        // Konten halaman detail
        'highlight' => [
            'label' => 'Keterangan Singkat',
            'type'  => 'text',
            'help'  => 'Tampil dengan ikon ceklis di bawah judul. Contoh: Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)',
        ],
        'curriculum' => [
            'label'       => 'Modul yang Dipelajari',
            'type'        => 'textarea',
            'help'        => 'Awali nama kelompok dengan tanda #, lalu tulis satu modul per baris.',
            'placeholder' => "# Kelompok Dasar\nPeraturan Perundang-Undangan K3 (1 JP)\n# Kelompok Penunjang\nUpaya Penyelamatan dalam Keadaan Darurat (2 JP)",
        ],
        'requirements' => [
            'label' => 'Persyaratan Peserta',
            'type'  => 'textarea',
            'help'  => 'Satu persyaratan per baris.',
        ],
        'facilities' => [
            'label' => 'Fasilitas',
            'type'  => 'textarea',
            'help'  => 'Satu fasilitas per baris.',
        ],
        'learning_methods' => [
            'label' => 'Training Method',
            'type'  => 'textarea',
            'help'  => 'Satu metode per baris (mis. Pre Test, Presentation, Discussion).',
        ],
        'schedule' => [
            'label'       => 'Jadwal Tersedia',
            'type'        => 'textarea',
            'help'        => 'Satu jadwal per baris dengan format: Tanggal | Tempat | Kota. Kosongkan untuk memakai tanggal dan lokasi di atas.',
            'placeholder' => '12 - 18 Agustus 2026 | Hotel Contoh | Yogyakarta',
        ],
    ];
}

function sanitize_training_field(string $key, $raw) {
    $field = get_training_fields()[$key] ?? null;
    if (!$field || !is_scalar($raw)) {
        return '';
    }

    // Textarea: pertahankan baris baru
    if ($field['type'] === 'textarea') {
        return trim(sanitize_textarea_field(wp_unslash((string) $raw)));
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

    if ($field['type'] === 'textarea') {
        printf(
            '<textarea class="large-text" rows="6" id="%1$s" name="%1$s" placeholder="%2$s">%3$s</textarea>',
            esc_attr($name),
            esc_attr($field['placeholder'] ?? ''),
            esc_textarea((string) $value)
        );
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
        if (!empty($field['help'])) {
            echo '<p class="description">' . esc_html($field['help']) . '</p>';
        }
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
    $data['date_label']     = format_training_date((string) $data['date'], (string) $data['date_end']);

    // Konten halaman detail (teks -> daftar)
    $data['curriculum_groups'] = parse_curriculum((string) $data['curriculum']);
    $data['requirement_items'] = parse_lines((string) $data['requirements']);
    $data['facility_items']    = parse_lines((string) $data['facilities']);
    $data['method_items']      = parse_lines((string) $data['learning_methods']);
    $data['schedule_rows']     = parse_schedule((string) $data['schedule']);

    // Belum ada jadwal khusus: pakai tanggal & lokasi utama
    if (!$data['schedule_rows'] && ($data['date'] || $data['location'])) {
        $data['schedule_rows'][] = [
            'date'  => $data['date_label'],
            'place' => '',
            'city'  => (string) $data['location'],
        ];
    }

    return $data;
}

/**
 * "2 - 4 September 2026", "30 Agustus - 2 September 2026", atau satu tanggal.
 */
function format_training_date(string $start, string $end = ''): string {
    if ($start === '') {
        return 'Tanggal menyusul';
    }

    // Tanggal tanpa jam diparse sebagai UTC, jadi diformat juga sebagai UTC agar tidak bergeser hari.
    $utc  = new \DateTimeZone('UTC');
    $from = strtotime($start);
    $to   = $end !== '' ? strtotime($end) : false;

    if (!$to || $to <= $from) {
        return wp_date(get_option('date_format'), $from, $utc);
    }

    if (wp_date('Y-m', $from, $utc) === wp_date('Y-m', $to, $utc)) {
        return wp_date('j', $from, $utc) . ' - ' . wp_date('j F Y', $to, $utc);
    }

    if (wp_date('Y', $from, $utc) === wp_date('Y', $to, $utc)) {
        return wp_date('j F', $from, $utc) . ' - ' . wp_date('j F Y', $to, $utc);
    }

    return wp_date('j F Y', $from, $utc) . ' - ' . wp_date('j F Y', $to, $utc);
}

/** Satu item per baris, baris kosong dibuang. */
function parse_lines(string $text): array {
    $lines = array_map('trim', preg_split('/\R/', $text));

    return array_values(array_filter($lines, 'strlen'));
}

/**
 * Baris berawalan # = judul kelompok, baris lain = modul di kelompok itu.
 *
 * @return array<int, array{title: string, items: string[]}>
 */
function parse_curriculum(string $text): array {
    $groups  = [];
    $current = null;

    foreach (parse_lines($text) as $line) {
        if ($line[0] === '#') {
            $groups[] = ['title' => trim(ltrim($line, '# ')), 'items' => []];
            $current  = array_key_last($groups);
            continue;
        }

        if ($current === null) {
            $groups[] = ['title' => '', 'items' => []];
            $current  = array_key_last($groups);
        }

        $groups[$current]['items'][] = $line;
    }

    return array_values(array_filter($groups, static fn(array $group): bool => !empty($group['items'])));
}

/**
 * "Tanggal | Tempat | Kota" per baris.
 *
 * @return array<int, array{date: string, place: string, city: string}>
 */
function parse_schedule(string $text): array {
    $rows = [];

    foreach (parse_lines($text) as $line) {
        $cols   = array_map('trim', explode('|', $line));
        $rows[] = [
            'date'  => $cols[0] ?? '',
            'place' => $cols[1] ?? '',
            'city'  => $cols[2] ?? '',
        ];
    }

    return $rows;
}

/**
 * Rekomendasi: kategori yang sama dulu, sisanya diisi pelatihan terbaru.
 *
 * @return \WP_Post[]
 */
function get_related_trainings(int $post_id, int $limit = 3): array {
    $base = [
        'post_type'      => POST_TRAINING,
        'post_status'    => 'publish',
        'posts_per_page' => $limit,
        'post__not_in'   => [$post_id],
        'orderby'        => 'date',
        'order'          => 'DESC',
    ];

    $posts    = [];
    $term_ids = wp_get_object_terms($post_id, TAX_TRAINING_CATEGORY, ['fields' => 'ids']);

    if (!is_wp_error($term_ids) && $term_ids) {
        $posts = get_posts($base + [
            'tax_query' => [[
                'taxonomy' => TAX_TRAINING_CATEGORY,
                'terms'    => $term_ids,
            ]],
        ]);
    }

    if (count($posts) < $limit) {
        $exclude = array_merge([$post_id], wp_list_pluck($posts, 'ID'));
        $posts   = array_merge($posts, get_posts(array_merge($base, [
            'posts_per_page' => $limit - count($posts),
            'post__not_in'   => $exclude,
        ])));
    }

    return $posts;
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