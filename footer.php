<?php
use function FreshConsultant\get_contact;
use function FreshConsultant\get_setting;

$c = get_contact();

// Ambil dari Customizer (Tampilan > Sesuaikan > Footer); kalau kosong pakai data lama dari get_contact().
$mod = static fn(string $key, string $fallback = ''): string => (string) (get_theme_mod($key) ?: $fallback);

// Urutan sosmed: LinkedIn, Instagram, Facebook, YouTube, TikTok
$social_networks = [
    'linkedin'  => ['label' => 'LinkedIn',  'icon' => 'logo-linkedin'],
    'instagram' => ['label' => 'Instagram', 'icon' => 'logo-instagram'],
    'facebook'  => ['label' => 'Facebook',  'icon' => 'logo-facebook'],
    'youtube'   => ['label' => 'YouTube',   'icon' => 'logo-youtube'],
    'tiktok'    => ['label' => 'TikTok',    'icon' => 'logo-tiktok'],
];

$social_links = [];
foreach ($social_networks as $key => $network) {
    $url = $mod("fc_footer_{$key}", $c[$key] ?? '');
    if ($url) {
        $social_links[$key] = $network + ['url' => $url];
    }
}

// "Terdaftar di" — bisa diganti/ditambah logo lain
$registration_logos = array_filter([
    $mod('fc_footer_registration_1', $c['registration_logo'] ?? ''),
    $mod('fc_footer_registration_2'),
]);

// "Tersertifikasi" — ISO dll.
$certification_logos = array_filter([
    $mod('fc_footer_cert_1', $c['certification_logo_1'] ?? ''),
    $mod('fc_footer_cert_2', $c['certification_logo_2'] ?? ''),
]);

// Menu footer = menu utama. Judul menu yang disembunyikan diatur di Tampilan > Sesuaikan > Footer
// (pisahkan dengan koma). Item lain juga bisa disembunyikan dengan CSS class "footer-hide" di Tampilan > Menu.
$hidden_titles = array_filter(array_map(
    static fn(string $title): string => strtolower(trim($title)),
    explode(',', get_setting('footer_hidden_menu'))
));

$footer_menu_filter = static function (array $items, $args) use ($hidden_titles): array {
    if (($args->menu_class ?? '') !== 'footer-menu') {
        return $items;
    }

    return array_values(array_filter($items, static function ($item) use ($hidden_titles): bool {
        $hidden = in_array('footer-hide', (array) $item->classes, true)
            || in_array(strtolower(trim($item->title)), $hidden_titles, true);

        return !$hidden;
    }));
};
?>

<footer class="site-footer">

    <div class="container footer-main">

        <!-- COMPANY INFORMATION -->
        <div class="footer-company">

            <div class="footer-logo">
                <?php if (has_custom_logo()) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>">
                        <span><?php bloginfo('name'); ?></span>
                    </a>
                <?php endif; ?>
            </div>

            <h3 class="footer-company-name"><?php echo esc_html($c['company']); ?></h3>

            <div class="footer-company-divider"></div>

            <?php if (!empty($c['address'])) : ?>
                <address class="footer-address"><?php echo nl2br(esc_html($c['address'])); ?></address>
            <?php endif; ?>

            <?php if ($registration_logos || $certification_logos) : ?>
                <div class="footer-company-divider"></div>

                <div class="footer-credentials">

                    <?php if ($registration_logos) : ?>
                        <div class="footer-credential">
                            <span><?php echo esc_html(get_setting('footer_registered_label')); ?></span>
                            <div class="footer-registration-list">
                                <?php foreach ($registration_logos as $logo) : ?>
                                    <img src="<?php echo esc_url($logo); ?>"
                                         alt="Logo registrasi" loading="lazy">
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($certification_logos) : ?>
                        <div class="footer-credential">
                            <span><?php echo esc_html(get_setting('footer_certified_label')); ?></span>
                            <div class="footer-certification-list">
                                <?php foreach ($certification_logos as $logo) : ?>
                                    <img src="<?php echo esc_url($logo); ?>"
                                         alt="Logo sertifikasi" loading="lazy">
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                </div>
            <?php endif; ?>

        </div>

        <!-- FOOTER NAVIGATION (sama dengan menu utama, tanpa Pelatihan) -->
        <div class="footer-navigation">
            <h3><?php echo esc_html(get_setting('footer_nav_title')); ?></h3>
            <?php
            add_filter('wp_nav_menu_objects', $footer_menu_filter, 10, 2);
            add_filter('nav_menu_item_id', '__return_empty_string'); // hindari id ganda dengan header

            wp_nav_menu([
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'footer-menu',
                'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
                'fallback_cb'    => false,
                'depth'          => 1,
            ]);

            remove_filter('wp_nav_menu_objects', $footer_menu_filter, 10);
            remove_filter('nav_menu_item_id', '__return_empty_string');
            ?>
        </div>

        <!-- CONTACT PERSON -->
        <div class="footer-contact">

            <h3><?php echo esc_html(get_setting('footer_contact_title')); ?></h3>

            <?php if (!empty($c['phone'])) : ?>
                <div class="footer-contact-item">
                    <span class="footer-contact-icon" aria-hidden="true">
                        <ion-icon name="call-outline"></ion-icon>
                    </span>
                    <div class="footer-contact-text">
                        <span>Kontak</span>
                        <a href="tel:<?php echo esc_attr(preg_replace('/[^\d+]/', '', $c['phone'])); ?>">
                            <?php echo esc_html($c['phone']); ?>
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($c['email'])) : ?>
                <div class="footer-contact-item">
                    <span class="footer-contact-icon" aria-hidden="true">
                        <ion-icon name="mail-outline"></ion-icon>
                    </span>
                    <div class="footer-contact-text">
                        <span>Email</span>
                        <a href="mailto:<?php echo esc_attr($c['email']); ?>">
                            <?php echo esc_html($c['email']); ?>
                        </a>
                    </div>
                </div>
            <?php endif; ?>

        </div>

    </div>

    <!-- FOOTER BOTTOM -->
    <div class="footer-bottom">
        <div class="container footer-bottom-inner">

            <p class="footer-copyright">
                Copyright <?php echo esc_html(wp_date('Y')); ?>.
                <?php echo esc_html($c['company']); ?>
            </p>

            <?php if ($social_links) : ?>
                <div class="footer-socials">
                    <?php foreach ($social_links as $network) : ?>
                        <a href="<?php echo esc_url($network['url']); ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="<?php echo esc_attr($network['label']); ?>">
                            <ion-icon name="<?php echo esc_attr($network['icon']); ?>" aria-hidden="true"></ion-icon>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </div>
    </div>

</footer>

<?php wp_footer(); ?>

</body>
</html>