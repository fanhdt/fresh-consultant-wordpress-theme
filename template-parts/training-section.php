<?php
/**
 * Section daftar pelatihan — SATU search bar + filter untuk semua pelatihan.
 *
 * Pelatihan otomatis dikelompokkan berdasarkan nilai "Sertifikasi" (meta certification):
 * Bersertifikat, Non Sertifikasi, dan jenis lain yang dibuat nanti (mis. Bootcamp).
 * Setiap kelompok mendapat judul pemisah sendiri.
 *
 * Argumen: id
 */

use function FreshConsultant\get_training_data;
use const FreshConsultant\POST_TRAINING;
use const FreshConsultant\TAX_TRAINING_CATEGORY;

global $post;

$args = wp_parse_args($args ?? [], [
    'id' => 'pelatihan',
]);

// Urutan kelompok yang diutamakan; jenis baru otomatis muncul setelahnya.
$group_order    = ['Bersertifikat', 'Non Sertifikasi'];
$default_group  = 'Non Sertifikasi'; // pelatihan lama yang belum diisi

$training_query = new WP_Query([
    'post_type'      => POST_TRAINING,
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'orderby'        => 'date',
    'order'          => 'DESC',
]);

$groups    = [];
$locations = [];

foreach ($training_query->posts as $training_post) {
    $data  = get_training_data($training_post->ID);
    $label = trim((string) ($data['certification'] ?? '')) ?: $default_group;

    $groups[$label][] = $training_post;

    if (!empty($data['location'])) {
        $locations[$data['location']] = true;
    }
}

uksort($groups, function ($a, $b) use ($group_order) {
    $pa = array_search($a, $group_order, true);
    $pb = array_search($b, $group_order, true);
    $pa = $pa === false ? count($group_order) : $pa;
    $pb = $pb === false ? count($group_order) : $pb;

    return $pa === $pb ? strnatcasecmp($a, $b) : $pa <=> $pb;
});

$locations = array_keys($locations);
sort($locations, SORT_NATURAL | SORT_FLAG_CASE);

$training_categories = get_terms([
    'taxonomy'   => TAX_TRAINING_CATEGORY,
    'hide_empty' => false,
]);
?>

<section class="training-section"
         id="<?php echo esc_attr($args['id']); ?>"
         data-training-section>
    <div class="container">

        <form class="training-search" data-role="search-form" role="search">
            <label class="training-search-field">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"></circle>
                    <path d="m16 16 4 4"></path>
                </svg>
                <input type="search" data-role="keyword"
                       placeholder="Cari pelatihan atau kompetensi..."
                       aria-label="Cari pelatihan atau kompetensi">
            </label>
            <button type="submit" class="training-search-button">Cari Pelatihan</button>
        </form>

        <div class="training-filters">
            <div class="filter-select">
                <select data-filter="category" aria-label="Kategori">
                    <option value="">Kategori</option>
                    <?php if (!is_wp_error($training_categories)) : ?>
                        <?php foreach ($training_categories as $category) : ?>
                            <option value="<?php echo esc_attr($category->slug); ?>">
                                <?php echo esc_html($category->name); ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <div class="filter-select">
                <select data-filter="method" aria-label="Metode">
                    <option value="">Metode</option>
                    <option value="Online">Online</option>
                    <option value="Offline">Offline</option>
                </select>
            </div>

            <div class="filter-select">
                <select data-filter="location" aria-label="Lokasi">
                    <option value="">Lokasi</option>
                    <?php foreach ($locations as $loc) : ?>
                        <option value="<?php echo esc_attr($loc); ?>"><?php echo esc_html($loc); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-select">
                <select data-filter="sort" aria-label="Urutkan">
                    <option value="default">Urutkan</option>
                    <option value="az">Nama A - Z</option>
                    <option value="za">Nama Z - A</option>
                </select>
            </div>

            <button type="button" data-role="reset" class="reset-filter" hidden>Reset</button>
        </div>

        <?php if ($groups) : ?>

            <?php foreach ($groups as $label => $items) : ?>
                <div class="training-group"
                     id="<?php echo esc_attr(sanitize_title($label)); ?>"
                     data-group>

                    <div class="training-heading">
                        <h2><?php echo esc_html($label); ?></h2>
                        <span class="training-count" data-role="group-count">
                            <?php echo esc_html(count($items)); ?> Pelatihan
                        </span>
                    </div>

                    <div class="training-grid" data-role="grid">
                        <?php foreach ($items as $post) : setup_postdata($post); ?>
                            <?php get_template_part('template-parts/training-card'); ?>
                        <?php endforeach; ?>
                    </div>

                    <nav class="training-pagination" data-role="pagination"
                         aria-label="Navigasi halaman <?php echo esc_attr($label); ?>" hidden></nav>
                </div>
            <?php endforeach; ?>

            <div class="training-empty" data-role="empty" hidden>
                <h3>Pelatihan tidak ditemukan</h3>
                <p>Coba ubah kata kunci atau filter pencarian Anda.</p>
            </div>

        <?php else : ?>

            <div class="training-empty">
                <h3>Belum Ada Pelatihan</h3>
                <p>Program pelatihan akan ditampilkan di sini setelah ditambahkan melalui dashboard.</p>
            </div>

        <?php endif; ?>

        <?php wp_reset_postdata(); ?>

    </div>
</section>