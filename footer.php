<?php
use function FreshConsultant\get_contact;

$c = get_contact();

$social_links = [
    'linkedin'  => $c['linkedin'] ?? '',
    'instagram' => $c['instagram'] ?? '',
    'facebook'  => $c['facebook'] ?? '',
    'youtube'   => $c['youtube'] ?? '',
    'tiktok'    => $c['tiktok'] ?? '',
];

$social_labels = [
    'linkedin'  => 'in',
    'instagram' => '◎',
    'facebook'  => 'f',
    'youtube'   => '▶',
    'tiktok'    => '♪',
];

$registration_logo = $c['registration_logo'] ?? '';

$certification_logos = array_filter([
    $c['certification_logo_1'] ?? '',
    $c['certification_logo_2'] ?? '',
]);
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

            <address class="footer-address"><?php echo esc_html($c['address']); ?></address>

            <div class="footer-company-divider"></div>

            <!-- REGISTRATION AND CERTIFICATION -->
            <?php if ($registration_logo || $certification_logos) : ?>
                <div class="footer-credentials">

                    <?php if ($registration_logo) : ?>
                        <div class="footer-credential">
                            <span>Terdaftar di</span>
                            <img src="<?php echo esc_url($registration_logo); ?>"
                                 alt="Logo registrasi perusahaan" loading="lazy">
                        </div>
                    <?php endif; ?>

                    <?php if ($certification_logos) : ?>
                        <div class="footer-credential">
                            <span>Tersertifikasi</span>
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

        <!-- FOOTER NAVIGATION -->
        <div class="footer-navigation">
            <h3>Navigasi</h3>
            <?php
            wp_nav_menu([
                'theme_location' => 'footer',
                'container'      => false,
                'menu_class'     => 'footer-menu',
                'fallback_cb'    => false,
                'depth'          => 1,
            ]);
            ?>
        </div>

        <!-- CONTACT INFORMATION -->
        <div class="footer-contact">

            <h3>Butuh bantuan?</h3>

            <?php if (!empty($c['phone'])) : ?>
                <div class="footer-contact-item">
                    <span class="footer-contact-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.96.36 1.9.7 2.8a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.84.58 2.8.7A2 2 0 0 1 22 16.92z"/>
                        </svg>
                    </span>
                    <div class="footer-contact-text">
                        <span>Kontak</span>
                        <a href="tel:<?php echo esc_attr(preg_replace('/\D/', '', $c['phone'])); ?>">
                            <?php echo esc_html($c['phone']); ?>
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($c['email'])) : ?>
                <div class="footer-contact-item">
                    <span class="footer-contact-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="m3 7 9 6 9-6"/>
                        </svg>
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

            <div class="footer-socials">
                <?php foreach ($social_links as $platform => $url) : ?>
                    <?php if (!empty($url)) : ?>
                        <a href="<?php echo esc_url($url); ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="<?php echo esc_attr(ucfirst($platform)); ?>">
                            <?php echo esc_html($social_labels[$platform]); ?>
                        </a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>

        </div>
    </div>

</footer>

<?php wp_footer(); ?>

</body>
</html>