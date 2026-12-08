<?php
use function FreshConsultant\get_training_data;

$t           = get_training_data();
$category    = $t['categories'][0] ?? '';
$placeholder = $category ?: 'Pelatihan';
$meta_line   = implode(' | ', array_filter([$category, $t['location']]));
?>
<article class="training-card"
    data-category="<?php echo esc_attr(implode(' ', $t['category_slugs'])); ?>"
    data-method="<?php echo esc_attr($t['method']); ?>"
    data-certification="<?php echo esc_attr($t['certification']); ?>"
    data-location="<?php echo esc_attr($t['location']); ?>"
    data-title="<?php echo esc_attr(get_the_title()); ?>">

    <a href="<?php the_permalink(); ?>" class="training-card-image"
       aria-label="<?php echo esc_attr(get_the_title()); ?>">
        <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('medium'); ?>
        <?php else : ?>
            <span class="training-image-placeholder"><?php echo esc_html($placeholder); ?></span>
        <?php endif; ?>

        <?php if ($t['method']) : ?>
            <span class="training-badge"><?php echo esc_html($t['method']); ?></span>
        <?php endif; ?>
    </a>

    <div class="training-card-body">
        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>

        <?php if ($meta_line) : ?>
            <p class="training-card-meta"><?php echo esc_html($meta_line); ?></p>
        <?php endif; ?>

        <p class="training-card-date">
            <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor"
                 stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="5" width="18" height="16" rx="2"></rect>
                <path d="M16 3v4M8 3v4M3 10h18"></path>
            </svg>
            <?php echo esc_html($t['date_label']); ?>
        </p>
    </div>
</article>