<?php
use function FreshConsultant\get_header_button;

$header_button = get_header_button();
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main-content">
    <?php esc_html_e('Skip to content', 'fresh-consultant'); ?>
</a>

<header class="site-header">
    <div class="container header-inner">

        <!-- LEFT: Logo + Navigation -->
        <div class="header-left">

            <div class="site-branding">
                <?php if (has_custom_logo()) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo">
                        <span class="site-title"><?php bloginfo('name'); ?></span>
                    </a>
                <?php endif; ?>
            </div>

                        <nav class="main-navigation" id="site-navigation"
                 aria-label="<?php esc_attr_e('Primary navigation', 'fresh-consultant'); ?>">
                <?php
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'primary-menu',
                    'fallback_cb'    => false,
                    'depth'          => 2,
                ]);
                ?>

                <?php if ($header_button['text'] !== '') : ?>
                <a href="<?php echo esc_url($header_button['url']); ?>" class="header-button nav-cta">
                    <?php echo esc_html($header_button['text']); ?>
                </a>
                <?php endif; ?>
                          
            </nav>
        </div>

        <!-- RIGHT: Search + CTA -->
        <div class="header-right">

            <details class="header-search">
                <summary aria-label="<?php esc_attr_e('Buka pencarian', 'fresh-consultant'); ?>">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none"
                         stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="m16 16 4 4"></path>
                    </svg>
                </summary>

                <div class="header-search-panel">
                    <?php get_search_form(); ?>
                </div>
            </details>

            <?php if ($header_button['text'] !== '') : ?>
                <a href="<?php echo esc_url($header_button['url']); ?>" class="header-button">
                    <?php echo esc_html($header_button['text']); ?>
                </a>
                <?php endif; ?>

            <button type="button" class="menu-toggle"
        aria-controls="site-navigation" aria-expanded="false"
        aria-label="<?php esc_attr_e('Menu', 'fresh-consultant'); ?>">
    <span></span>
    <span></span>
    <span></span>
</button>

        </div>

    </div>
</header>