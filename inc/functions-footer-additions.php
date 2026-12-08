<?php
/**
 * TAMBAHKAN ke functions.php (file sudah ber-namespace FreshConsultant).
 */

// 1) Di DALAM fungsi enqueue_assets(), tambahkan sebelum kurung tutup:
wp_enqueue_script(
    'ionicons',
    'https://cdn.jsdelivr.net/npm/ionicons@7.4.0/dist/ionicons/ionicons.esm.js',
    [],
    '7.4.0',
    true
);

// 2) Di bawah enqueue_assets(): Ionicons harus dimuat sebagai module
function ionicons_as_module(string $tag, string $handle): string {
    if ($handle !== 'ionicons') {
        return $tag;
    }

    $tag = preg_replace('/\stype=([\'"])text\/javascript\1/', '', $tag);

    return str_replace('<script ', '<script type="module" ', $tag);
}
add_filter('script_loader_tag', __NAMESPACE__ . '\ionicons_as_module', 10, 2);

// 3) Pengaturan footer di Tampilan > Sesuaikan > Footer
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