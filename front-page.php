<?php
get_header();

$hero_image = get_theme_mod('fc_hero_image');
$hero_title = get_theme_mod('fc_hero_title', "Kembangkan Kompetensi, Siapkan\nDiri untuk Tantangan Profesional");
?>

<main id="main-content">

    <section class="page-hero"
        <?php if ($hero_image) : ?>
            style="background-image: linear-gradient(rgba(16, 30, 55, .65), rgba(16, 30, 55, .65)), url('<?php echo esc_url($hero_image); ?>');"
        <?php endif; ?>>
        <div class="container">
            <p class="page-hero-eyebrow">
                <?php echo esc_html(get_theme_mod('fc_hero_eyebrow', 'Program Pelatihan')); ?>
            </p>
            <h1><?php echo nl2br(esc_html($hero_title)); ?></h1>
        </div>
    </section>

    <?php
    // Satu section: search + filter di atas, kelompok (Sertifikasi, Non Sertifikasi, dst.) otomatis di bawahnya.
    get_template_part('template-parts/training-section', null, [
        'id' => 'pelatihan',
    ]);
    ?>

</main>

<?php get_footer(); ?>