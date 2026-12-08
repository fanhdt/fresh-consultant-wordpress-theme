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
?>

<main id="main-content">

    <section class="registration-hero">
        <div class="container">
            <span class="section-eyebrow">FRESH CONSULTANT</span>
            <h1>Formulir Pendaftaran Pelatihan</h1>
            <p>Lengkapi informasi berikut untuk mendaftarkan peserta.</p>
        </div>
    </section>

    <section class="registration-section">
        <div class="container">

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

                <div class="registration-wrapper">

                    <div class="registration-progress">
                        <div class="progress-step active" data-progress="1">
                            <span>1</span>
                            <small>Informasi</small>
                        </div>

                        <div class="progress-line"></div>

                        <div class="progress-step" data-progress="2">
                            <span>2</span>
                            <small>Data Peserta</small>
                        </div>

                        <div class="progress-line"></div>

                        <div class="progress-step" data-progress="3">
                            <span>3</span>
                            <small>Konfirmasi</small>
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

                        <!-- Step 1 & 2 -->
                        <?php foreach ([1 => 'Informasi Pendaftaran', 2 => 'Data Penanggung Jawab'] as $n => $title) : ?>
                            <div class="registration-step<?php echo $n === 1 ? ' active' : ''; ?>"
                                 data-step="<?php echo (int) $n; ?>"
                                 <?php echo $n > 1 ? 'hidden' : ''; ?>>
                                <h2><?php echo esc_html($title); ?></h2>
                                <?php foreach ($registration_fields as $key => $field) {
                                    if ($field['step'] === $n) {
                                        render_registration_field($key, $field);
                                    }
                                } ?>
                            </div>
                        <?php endforeach; ?>

                        <!-- Step 3 -->
                        <div class="registration-step" data-step="3" hidden>
                            <h2>Konfirmasi Data</h2>

                            <div class="registration-review">
                                <?php foreach ($registration_fields as $field) : ?>
                                    <div>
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
                            </button>

                            <button
                                type="submit"
                                name="fresh_consultant_registration_submit"
                                value="1"
                                id="registration-submit"
                                class="registration-next"
                                hidden
                            >
                                Kirim Pendaftaran
                            </button>
                        </div>

                    </form>
                </div>

            <?php endif; ?>

        </div>
    </section>

</main>

<?php get_footer(); ?>