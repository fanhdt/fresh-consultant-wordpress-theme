<?php
use function FreshConsultant\get_training_data;

$t = get_training_data();
$placeholder = $t['categories'][0] ?? 'Pelatihan';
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
            <?php the_post_thumbnail('large'); ?>
        <?php else : ?>
            <span class="training-image-placeholder"><?php echo esc_html($placeholder); ?></span>
        <?php endif; ?>
    </a>

    <div class="training-card-content">
        <div class="training-meta">
            <?php foreach (array_filter([$t['method'], $t['certification']]) as $badge) : ?>
                <span><?php echo esc_html($badge); ?></span>
            <?php endforeach; ?>
        </div>

        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 18)); ?></p>

        <div class="training-info">
            <span><?php echo esc_html($t['date_label']); ?></span>
            <span><?php echo esc_html($t['duration'] ?: 'Durasi menyusul'); ?></span>
        </div>

        <div class="training-card-bottom">
            <strong><?php echo esc_html($t['price_label']); ?></strong>
            <a href="<?php the_permalink(); ?>">Lihat Detail →</a>
        </div>
    </div>
</article>