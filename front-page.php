<?php
use function FreshConsultant\get_training_locations;
use const FreshConsultant\POST_TRAINING;
use const FreshConsultant\TAX_TRAINING_CATEGORY;

get_header();

// -1 = ambil semua pelatihan, supaya filter/pencarian (JS) mencakup seluruh data
$training_query = new WP_Query([
    'post_type'      => POST_TRAINING,
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'orderby'        => 'date',
    'order'          => 'DESC',
]);

$training_categories = get_terms([
    'taxonomy'   => TAX_TRAINING_CATEGORY,
    'hide_empty' => false,
]);
?>

<main id="main-content">

    <section class="training-hero">
        <div class="container">
            <span class="section-eyebrow">FRESH CONSULTANT TRAINING</span>

            <h1>Tingkatkan Kompetensi,<br>Raih Potensi Terbaik Anda</h1>

            <p>
                Temukan program pelatihan profesional yang dirancang
                untuk mendukung perkembangan karier dan bisnis Anda.
            </p>

            <form class="training-search" id="training-search">
                <input
                    type="search"
                    id="training-keyword"
                    placeholder="Cari program pelatihan..."
                    aria-label="Cari program pelatihan"
                >
                <button type="submit">Cari Pelatihan</button>
            </form>
        </div>
    </section>

    <section class="training-section">
        <div class="container">

            <div class="section-heading">
                <div>
                    <span class="section-eyebrow">PROGRAM KAMI</span>
                    <h2>Temukan Pelatihan Terbaik</h2>
                    <p>Pilih program yang sesuai dengan kebutuhan Anda.</p>
                </div>

                <span class="training-count" id="training-count">
                    <?php echo esc_html($training_query->found_posts); ?> Pelatihan
                </span>
            </div>

            <div class="training-layout">

                <aside class="training-filters">
                    <h3>Filter Pelatihan</h3>

                    <label for="filter-category">Kategori</label>
                    <select id="filter-category">
                        <option value="">Semua Kategori</option>
                        <?php if (!is_wp_error($training_categories)) : ?>
                            <?php foreach ($training_categories as $category) : ?>
                                <option value="<?php echo esc_attr($category->slug); ?>">
                                    <?php echo esc_html($category->name); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>

                    <label for="filter-method">Metode</label>
                    <select id="filter-method">
                        <option value="">Semua Metode</option>
                        <option value="Online">Online</option>
                        <option value="Offline">Offline</option>
                    </select>

                    <label for="filter-certification">Sertifikasi</label>
                    <select id="filter-certification">
                        <option value="">Semua Sertifikasi</option>
                        <option value="Bersertifikat">Bersertifikat</option>
                        <option value="Non Sertifikasi">Non Sertifikasi</option>
                    </select>

                    <label for="filter-location">Lokasi</label>
                    <select id="filter-location">
                        <option value="">Semua Lokasi</option>
                        <?php foreach (get_training_locations() as $loc) : ?>
                            <option value="<?php echo esc_attr($loc); ?>"><?php echo esc_html($loc); ?></option>
                        <?php endforeach; ?>
                    </select>

                    <button type="button" id="reset-filters" class="reset-filter">
                        Reset Filter
                    </button>
                </aside>

                <div class="training-results">

                    <div class="training-toolbar">
                        <span>Daftar Program Pelatihan</span>

                        <select id="filter-sort" aria-label="Urutkan pelatihan">
                            <option value="default">Urutan Terbaru</option>
                            <option value="az">Nama A - Z</option>
                            <option value="za">Nama Z - A</option>
                        </select>
                    </div>

                    <div class="training-grid" id="training-grid">

                        <?php if ($training_query->have_posts()) : ?>

                            <?php while ($training_query->have_posts()) : $training_query->the_post(); ?>
                                <?php get_template_part('template-parts/training-card'); ?>
                            <?php endwhile; ?>

                        <?php else : ?>

                            <div class="training-empty">
                                <h3>Belum Ada Pelatihan</h3>
                                <p>
                                    Program pelatihan akan ditampilkan di halaman ini
                                    setelah ditambahkan melalui dashboard.
                                </p>
                            </div>

                        <?php endif; ?>

                        <?php wp_reset_postdata(); ?>

                    </div>

                    <div class="training-empty" id="training-empty" hidden>
                        <h3>Pelatihan tidak ditemukan</h3>
                        <p>Coba ubah kata kunci atau filter pencarian Anda.</p>
                    </div>

                </div>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>