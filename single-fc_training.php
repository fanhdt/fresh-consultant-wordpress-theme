<?php
use function FreshConsultant\get_page_url;
use function FreshConsultant\get_training_data;
use const FreshConsultant\POST_TRAINING;

get_header();

while (have_posts()) : the_post();

    $post_id          = get_the_ID();
    $t                = get_training_data($post_id);
    $registration_url = add_query_arg(
        'training_id',
        $post_id,
        get_page_url('pendaftaran')
    );

    $info_items = [
        'method'        => 'Metode',
        'certification' => 'Sertifikasi',
        'duration'      => 'Durasi',
        'location'      => 'Lokasi',
    ];
?>

<main id="main-content">

    <section class="detail-hero">
        <div class="container">

            <div class="detail-breadcrumb">
                <a href="<?php echo esc_url(home_url('/')); ?>">Beranda</a>
                <span>/</span>
                <span>Detail Pelatihan</span>
            </div>

            <?php if ($t['categories']) : ?>
                <span class="section-eyebrow">
                    <?php echo esc_html(implode(' / ', $t['categories'])); ?>
                </span>
            <?php endif; ?>

            <h1><?php the_title(); ?></h1>
            <p><?php echo esc_html(get_the_excerpt()); ?></p>

            <div class="detail-hero-meta">
                <?php if ($t['date']) : ?>
                    <span><strong>Tanggal:</strong> <?php echo esc_html($t['date_label']); ?></span>
                <?php endif; ?>
                <?php if ($t['method']) : ?>
                    <span><strong>Metode:</strong> <?php echo esc_html($t['method']); ?></span>
                <?php endif; ?>
                <?php if ($t['location']) : ?>
                    <span><strong>Lokasi:</strong> <?php echo esc_html($t['location']); ?></span>
                <?php endif; ?>
            </div>

        </div>
    </section>

    <section class="detail-section">
        <div class="container">

            <div class="detail-layout">

                <div class="detail-main">

                    <?php if (has_post_thumbnail()) : ?>
                        <div class="detail-featured-image">
                            <?php the_post_thumbnail('large'); ?>
                        </div>
                    <?php endif; ?>

                    <div class="detail-tabs" role="tablist">
                        <button type="button" class="detail-tab active" data-tab="description" role="tab" aria-selected="true">
                            Deskripsi
                        </button>
                        <button type="button" class="detail-tab" data-tab="materials" role="tab" aria-selected="false">
                            Materi Pelatihan
                        </button>
                        <button type="button" class="detail-tab" data-tab="requirements" role="tab" aria-selected="false">
                            Persyaratan
                        </button>
                    </div>

                    <div class="detail-tab-content active" id="tab-description">
                        <h2>Tentang Pelatihan</h2>
                        <div class="training-description">
                            <?php the_content(); ?>
                        </div>
                    </div>

                    <div class="detail-tab-content" id="tab-materials" hidden>
                        <h2>Materi Pelatihan</h2>
                        <p>
                            Informasi materi pelatihan dapat ditambahkan
                            melalui deskripsi program oleh administrator.
                        </p>
                    </div>

                    <div class="detail-tab-content" id="tab-requirements" hidden>
                        <h2>Persyaratan Peserta</h2>
                        <ul>
                            <li>Memiliki minat pada bidang pelatihan.</li>
                            <li>Bersedia mengikuti seluruh rangkaian kegiatan.</li>
                            <li>Melakukan pendaftaran sesuai prosedur.</li>
                        </ul>
                    </div>

                    <div class="detail-information">
                        <h2>Informasi Program</h2>

                        <div class="detail-information-grid">
                            <?php foreach ($info_items as $key => $label) : ?>
                                <div>
                                    <span><?php echo esc_html($label); ?></span>
                                    <strong><?php echo esc_html($t[$key] ?: 'Belum ditentukan'); ?></strong>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                </div>

                <aside class="detail-sidebar">

                    <div class="registration-card">
                        <span class="section-eyebrow">PENDAFTARAN</span>

                        <h2>Ikuti Pelatihan Ini</h2>

                        <p>
                            Daftarkan diri Anda dan tingkatkan kompetensi
                            bersama Fresh Consultant.
                        </p>

                        <div class="registration-price">
                            <span>Biaya Pelatihan</span>
                            <strong><?php echo esc_html($t['price_label']); ?></strong>
                        </div>

                        <ul class="registration-summary">
                            <li>
                                <span>Tanggal</span>
                                <strong><?php echo esc_html($t['date_label']); ?></strong>
                            </li>
                            <li>
                                <span>Durasi</span>
                                <strong><?php echo esc_html($t['duration'] ?: '-'); ?></strong>
                            </li>
                            <li>
                                <span>Metode</span>
                                <strong><?php echo esc_html($t['method'] ?: '-'); ?></strong>
                            </li>
                        </ul>

                        <a href="<?php echo esc_url($registration_url); ?>" class="registration-button">
                            Daftar Sekarang
                        </a>
                    </div>

                </aside>

            </div>

            <?php
            $related_query = new WP_Query([
                'post_type'      => POST_TRAINING,
                'post_status'    => 'publish',
                'posts_per_page' => 3,
                'post__not_in'   => [$post_id],
                'orderby'        => 'date',
                'order'          => 'DESC',
            ]);
            ?>

            <?php if ($related_query->have_posts()) : ?>

                <section class="related-training">
                    <h2>Pelatihan Lainnya</h2>

                    <div class="training-grid">
                        <?php while ($related_query->have_posts()) : $related_query->the_post(); ?>
                            <?php get_template_part('template-parts/training-card'); ?>
                        <?php endwhile; ?>
                    </div>
                </section>

            <?php endif; ?>

            <?php wp_reset_postdata(); ?>

        </div>
    </section>

</main>

<?php
endwhile;

get_footer();