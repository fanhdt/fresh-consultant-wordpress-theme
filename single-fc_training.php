<?php
use function FreshConsultant\get_registration_page_url;
use function FreshConsultant\get_related_trainings;
use function FreshConsultant\get_training_data;

get_header();

while (have_posts()) : the_post();

    global $post;

    $post_id = get_the_ID();
    $t       = get_training_data($post_id);

    // Ikon (path SVG statis, aman di-echo)
    $icons = [
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"></rect><path d="M16 3v4M8 3v4M3 10h18"></path>',
        'online'   => '<rect x="3" y="4" width="18" height="12" rx="2"></rect><path d="M8 20h8M12 16v4"></path>',
        'offline'  => '<circle cx="9" cy="8" r="3.2"></circle><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"></path><circle cx="17" cy="9" r="2.4"></circle><path d="M17 14.2c2.4.2 4 2.2 4 5.8"></path>',
        'pin'      => '<path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21Z"></path><circle cx="12" cy="9.5" r="2.5"></circle>',
        'check'    => '<circle cx="12" cy="12" r="9"></circle><path d="m8 12.5 2.8 2.8L16 9.5"></path>',
        'chevron'  => '<path d="m6 15 6-6 6 6"></path>',
    ];
    $icon = static fn(string $name, int $size = 22): string => sprintf(
        '<svg viewBox="0 0 24 24" width="%1$d" height="%1$d" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">%2$s</svg>',
        $size,
        $icons[$name]
    );

    // Baris info di bawah hero
    $facts = [
        ['calendar', $t['date_label']],
        [
            $t['method'] === 'Online' ? 'online' : 'offline',
            $t['method'] === 'Offline' ? 'Tatap Muka (Offline)' : ($t['method'] ?: '-'),
        ],
        ['pin', $t['location'] ?: '-'],
    ];

    // Menu tab: hanya bagian yang ada isinya. Urutan harus sama dengan urutan section di bawah.
    $nav = ['overview' => 'Overview'];
    if ($t['curriculum_groups'])  { $nav['kurikulum']       = 'Kurikulum'; }
    if ($t['requirement_items'])  { $nav['persyaratan']     = 'Persyaratan'; }
    if ($t['facility_items'])     { $nav['fasilitas']       = 'Fasilitas'; }
    if ($t['method_items'])       { $nav['training-method'] = 'Training Method'; }
    if ($t['schedule_rows'])      { $nav['jadwal']          = 'Jadwal'; }

    // Daftar sederhana (kartu dengan ceklis)
    $list_sections = [
        'persyaratan'     => ['Persyaratan Peserta', $t['requirement_items']],
        'fasilitas'       => ['Fasilitas',           $t['facility_items']],
        'training-method' => ['Training Method',     $t['method_items']],
    ];
?>

<main id="main-content">

    <!-- HERO: judul + keterangan + tombol (kiri), foto layanan (kanan) -->
    <section class="training-hero">
        <div class="container training-hero-inner">

            <div class="training-hero-text">
                <h1><?php the_title(); ?></h1>

                <?php if ($t['highlight']) : ?>
                    <p class="training-highlight">
                        <?php echo $icon('check', 18); ?>
                        <span><?php echo esc_html($t['highlight']); ?></span>
                    </p>
                <?php endif; ?>

                <a href="#form-pendaftaran" class="training-hero-cta">Daftar Pelatihan Sekarang</a>
            </div>

            <div class="training-hero-media">
                <?php if (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail('large'); ?>
                <?php else : ?>
                    <span class="training-image-placeholder">
                        <?php echo esc_html($t['categories'][0] ?? 'Pelatihan'); ?>
                    </span>
                <?php endif; ?>
            </div>

        </div>
    </section>

    <!-- INFO: tanggal, metode, lokasi -->
    <section class="detail-facts" aria-label="Ringkasan pelatihan">
        <div class="container">
            <ul class="detail-facts-list">
                <?php foreach ($facts as [$icon_name, $text]) : ?>
                    <li>
                        <?php echo $icon($icon_name); ?>
                        <span><?php echo esc_html($text); ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>

    <div class="detail-body">

        <?php if (count($nav) > 1) : ?>
            <nav class="detail-nav" data-detail-nav aria-label="Bagian halaman pelatihan">
                <div class="container">
                    <div class="detail-nav-list">
                        <?php foreach ($nav as $id => $label) : ?>
                            <a href="#<?php echo esc_attr($id); ?>"<?php echo $id === 'overview' ? ' class="is-active" aria-current="true"' : ''; ?>>
                                <?php echo esc_html($label); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </nav>
        <?php endif; ?>

        <section class="detail-section">
            <div class="container">
                <div class="detail-layout">

                    <!-- KIRI: penjelasan -->
                    <div class="detail-main">

                        <section class="detail-block" id="overview">
                            <h2>Tentang Pelatihan</h2>
                            <div class="training-description">
                                <?php the_content(); ?>
                            </div>
                        </section>

                        <?php if ($t['curriculum_groups']) : ?>
                            <section class="detail-block" id="kurikulum">
                                <h2>Modul yang Dipelajari</h2>
                                <div class="accordion-list">
                                    <?php foreach ($t['curriculum_groups'] as $group) : ?>
                                        <details class="accordion" open>
                                            <summary>
                                                <span><?php echo esc_html($group['title'] ?: 'Materi'); ?></span>
                                                <?php echo $icon('chevron', 18); ?>
                                            </summary>
                                            <ul class="check-list">
                                                <?php foreach ($group['items'] as $item) : ?>
                                                    <li><?php echo esc_html($item); ?></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </details>
                                    <?php endforeach; ?>
                                </div>
                            </section>
                        <?php endif; ?>

                        <?php foreach ($list_sections as $id => [$title, $items]) : ?>
                            <?php if ($items) : ?>
                                <section class="detail-block" id="<?php echo esc_attr($id); ?>">
                                    <h2><?php echo esc_html($title); ?></h2>
                                    <ul class="check-list list-card">
                                        <?php foreach ($items as $item) : ?>
                                            <li><?php echo esc_html($item); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </section>
                            <?php endif; ?>
                        <?php endforeach; ?>

                        <?php if ($t['schedule_rows']) : ?>
                            <section class="detail-block" id="jadwal">
                                <h2>Jadwal Pelatihan Tersedia</h2>
                                <div class="schedule-wrap">
                                    <table class="schedule-table">
                                        <thead>
                                            <tr>
                                                <th scope="col">Tanggal</th>
                                                <th scope="col">Tempat</th>
                                                <th scope="col">Kota</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($t['schedule_rows'] as $row) : ?>
                                                <tr>
                                                    <td><?php echo esc_html($row['date'] ?: '-'); ?></td>
                                                    <td><?php echo esc_html($row['place'] ?: '-'); ?></td>
                                                    <td><?php echo esc_html($row['city'] ?: '-'); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </section>
                        <?php endif; ?>

                    </div>

                    <!-- KANAN: form pendaftaran -->
                    <aside class="detail-sidebar">
                        <div class="enquiry-card" id="form-pendaftaran">

                            <!-- Dikirim ke halaman pendaftaran, datanya terisi otomatis di sana -->
                            <form class="enquiry-form" method="post"
                                  action="<?php echo esc_url(get_registration_page_url()); ?>">

                                <input type="hidden" name="training_id" value="<?php echo (int) $post_id; ?>">

                                <?php
                                $enquiry_fields = [
                                    ['contact_name', 'Nama Lengkap',    'text',  'Masukkan nama lengkap Anda', 'name'],
                                    ['company',      'Nama Perusahaan', 'text',  'Masukkan nama perusahaan',   'organization'],
                                    ['email',        'Email',           'email', 'Masukkan email Anda',        'email'],
                                    ['phone',        'No Hp',           'tel',   'Masukkan nomor HP Anda',     'tel'],
                                ];
                                foreach ($enquiry_fields as [$name, $label, $type, $placeholder, $autocomplete]) : ?>
                                    <div class="enquiry-field">
                                        <label for="enq-<?php echo esc_attr($name); ?>">
                                            <?php echo esc_html($label); ?> <span aria-hidden="true">*</span>
                                        </label>
                                        <input type="<?php echo esc_attr($type); ?>"
                                               id="enq-<?php echo esc_attr($name); ?>"
                                               name="<?php echo esc_attr($name); ?>"
                                               placeholder="<?php echo esc_attr($placeholder); ?>"
                                               autocomplete="<?php echo esc_attr($autocomplete); ?>"
                                               required>
                                    </div>
                                <?php endforeach; ?>

                                <div class="enquiry-field">
                                    <label for="enq-training">
                                        Judul Pelatihan <span aria-hidden="true">*</span>
                                    </label>
                                    <input type="text" id="enq-training"
                                           value="<?php echo esc_attr(get_the_title()); ?>" readonly>
                                </div>

                                <div class="enquiry-field">
                                    <label for="enq-message">
                                        Pesan <span aria-hidden="true">*</span>
                                    </label>
                                    <textarea id="enq-message" name="message" rows="3"
                                              placeholder="Tulis pesan Anda" required></textarea>
                                </div>

                                <button type="submit" class="enquiry-submit">Daftar Pelatihan Sekarang</button>
                            </form>

                        </div>
                    </aside>

                </div>
            </div>
        </section>

    </div>

    <?php $related = get_related_trainings($post_id, 3); ?>

    <?php if ($related) : ?>
        <section class="related-training">
            <div class="container">
                <h2>Pelatihan yang Mungkin Anda Butuhkan</h2>

                <div class="training-grid">
                    <?php foreach ($related as $post) : setup_postdata($post); ?>
                        <?php get_template_part('template-parts/training-card'); ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php wp_reset_postdata(); ?>

</main>

<?php
endwhile;

get_footer();