<?php
/**
 * Template Name: Training Registration
 */

use function FreshConsultant\get_registration_fields;
use function FreshConsultant\process_registration;
use function FreshConsultant\render_registration_field;

$registration_error = '';

if ('POST' === $_SERVER['REQUEST_METHOD'] && isset($_POST['fresh_consultant_registration_submit'])) {
    $result = process_registration($_POST);

    if (is_wp_error($result)) {
        $registration_error = $result->get_error_message();
    } else {
        wp_safe_redirect(add_query_arg('registered', '1', get_permalink()));
        exit; // Post/Redirect/Get
    }
}

$registration_success = isset($_GET['registered']);
get_header();

$registration_fields = get_registration_fields();
$panel_image         = get_theme_mod('fc_registration_image');

$registration_steps = [
    1 => ['title' => 'Informasi Pelatihan',    'name' => 'Kebutuhan Pelatihan'],
    2 => ['title' => 'Data Penanggung Jawab',  'name' => 'Data Penanggung Jawab'],
    3 => ['title' => 'Konfirmasi Data',        'name' => 'Konfirmasi'],
];
?>

<main id="main-content" class="registration-page">
    <div class="container">

        <div class="registration-card">

            <!-- KIRI: gambar + judul -->
            <aside class="registration-panel">
                <div class="registration-panel-text">
                    <h1>Pendaftaran Pelatihan</h1>
                    <p>Lengkapi data secara bertahap</p>
                </div>

                <?php if ($panel_image) : ?>
                    <img class="registration-panel-image"
                         src="<?php echo esc_url($panel_image); ?>" alt="">
                <?php endif; ?>
            </aside>

            <!-- KANAN: form bertahap -->
            <div class="registration-content">

                <?php if ($registration_success) : ?>

                    <div class="registration-success">
                        <div class="success-icon">✓</div>
                        <h2>Pendaftaran Berhasil!</h2>
                        <p>
                            Terima kasih. Data pendaftaran Anda telah berhasil
                            disimpan. Tim kami akan menghubungi Anda.
                        </p>
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="registration-button">
                            Kembali ke Beranda
                        </a>
                    </div>

                <?php else : ?>

                    <h2 class="registration-title">Daftarkan kebutuhan pelatihan Anda</h2>

                    <div class="registration-progress">
                        <div class="registration-bars" aria-hidden="true">
                            <?php foreach ($registration_steps as $n => $step) : ?>
                                <span class="registration-bar<?php echo $n === 1 ? ' is-active' : ''; ?>"
                                      data-progress="<?php echo (int) $n; ?>"></span>
                            <?php endforeach; ?>
                        </div>
                        <div class="registration-progress-meta" aria-live="polite">
                            <span data-step-count>Langkah 1 dari 3</span>
                            <span data-step-name><?php echo esc_html($registration_steps[1]['name']); ?></span>
                        </div>
                    </div>

                    <?php if ($registration_error) : ?>
                        <div class="registration-alert" role="alert">
                            <?php echo esc_html($registration_error); ?>
                        </div>
                    <?php endif; ?>

                    <form
                        id="registration-form"
                        method="POST"
                        action="<?php echo esc_url(get_permalink()); ?>"
                    >
                        <?php wp_nonce_field(
                            'fresh_consultant_submit_registration',
                            'registration_nonce'
                        ); ?>

                        <!-- Penanda pengiriman (tidak bergantung pada tombol, yang bisa di-disable JS) -->
                        <input type="hidden" name="fresh_consultant_registration_submit" value="1">

                        <!-- Langkah 1 & 2 -->
                        <?php foreach ([1, 2] as $n) : ?>
                            <div class="registration-step<?php echo $n === 1 ? ' active' : ''; ?>"
                                 data-step="<?php echo (int) $n; ?>"
                                 data-step-name="<?php echo esc_attr($registration_steps[$n]['name']); ?>"
                                 <?php echo $n > 1 ? 'hidden' : ''; ?>>
                                <h3 class="registration-step-title">
                                    <?php echo esc_html($registration_steps[$n]['title']); ?>
                                </h3>

                                <div class="registration-fields">
                                    <?php foreach ($registration_fields as $key => $field) {
                                        if ($field['step'] === $n) {
                                            render_registration_field($key, $field);
                                        }
                                    } ?>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <!-- Langkah 3 -->
                        <div class="registration-step" data-step="3"
                             data-step-name="<?php echo esc_attr($registration_steps[3]['name']); ?>" hidden>
                            <h3 class="registration-step-title">
                                <?php echo esc_html($registration_steps[3]['title']); ?>
                            </h3>

                            <div class="registration-review">
                                <?php foreach ($registration_fields as $field) : ?>
                                    <div<?php echo !empty($field['full']) ? ' class="is-full"' : ''; ?>>
                                        <span><?php echo esc_html($field['label']); ?></span>
                                        <strong id="review-<?php echo esc_attr($field['review']); ?>">-</strong>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="registration-navigation">
                            <button type="button" id="registration-back" class="registration-back" hidden>
                                Kembali
                            </button>

                            <button type="button" id="registration-next" class="registration-next">
                                Selanjutnya
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor"
                                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m9 6 6 6-6 6"></path>
                                </svg>
                            </button>

                            <button
                                type="submit"
                                id="registration-submit"
                                class="registration-next"
                                hidden
                            >
                                Kirim Pendaftaran
                            </button>
                        </div>

                    </form>

                <?php endif; ?>

            </div>
        </div>

    </div>
</main>

<?php get_footer(); ?>