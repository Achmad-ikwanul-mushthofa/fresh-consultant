<?php
$training_id = get_the_ID();
$title_id = 'training-card-title-' . $training_id;
$heading = ($args['heading_level'] ?? 'h3') === 'h4' ? 'h4' : 'h3';
$compact = !empty($args['compact']);
$training_terms = [];

foreach (['category', 'method', 'location'] as $type) {
    $terms = get_the_terms($training_id, 'training_' . $type);
    $training_terms[$type] = is_array($terms) ? implode(', ', wp_list_pluck($terms, 'name')) : '';
}

$start_date = get_post_meta($training_id, 'training_start_date', true);
$date = is_string($start_date) && preg_match('/^\d{4}-\d{2}-\d{2}$/D', $start_date)
    ? DateTimeImmutable::createFromFormat('!Y-m-d', $start_date, wp_timezone())
    : false;
$date_label = $date && $date->format('Y-m-d') === $start_date ? wp_date('j M Y', $date->getTimestamp()) : '';
?>

<article class="training-card<?php echo $compact ? ' training-card--compact' : ''; ?>">
    <a href="<?php echo esc_url(get_permalink($training_id)); ?>" aria-labelledby="<?php echo esc_attr($title_id); ?>" class="training-card-link">
        <div class="training-card-media">
            <?php if (has_post_thumbnail($training_id)) : ?>
                <?php echo get_the_post_thumbnail($training_id, 'medium_large', ['alt' => '', 'loading' => 'lazy']); ?>
            <?php else : ?>
                <img
                    src="<?php echo esc_url(get_theme_file_uri('/assets/images/hero-workers.png')); ?>"
                    width="1774" height="887" alt="" loading="lazy" decoding="async"
                >
            <?php endif; ?>
        </div>

        <div class="training-card-content">
            <?php if ($training_terms['category'] !== '') : ?>
                <p class="training-card-category"><?php echo esc_html($training_terms['category']); ?></p>
            <?php endif; ?>

            <<?php echo $heading; ?> id="<?php echo esc_attr($title_id); ?>" class="training-card-title">
                <?php echo esc_html(get_the_title($training_id)); ?>
            </<?php echo $heading; ?>>

            <ul class="training-card-facts">
                <li>
                    <?php fresh_consultant_icon('calendar-days'); ?>
                    <?php if ($date_label !== '') : ?>
                        <time datetime="<?php echo esc_attr($start_date); ?>"><?php echo esc_html($date_label); ?></time>
                    <?php else : ?>
                        <span>Jadwal menyusul</span>
                    <?php endif; ?>
                </li>
                <?php if ($training_terms['location'] !== '') : ?>
                    <li>
                        <?php fresh_consultant_icon('map-pin'); ?>
                        <span><?php echo esc_html($training_terms['location']); ?></span>
                    </li>
                <?php endif; ?>
                <?php if ($training_terms['method'] !== '') : ?>
                    <li>
                        <?php fresh_consultant_icon('laptop'); ?>
                        <span><?php echo esc_html($training_terms['method']); ?></span>
                    </li>
                <?php endif; ?>
            </ul>

            <span class="training-card-action" aria-hidden="true">
                Lihat detail
                <?php fresh_consultant_icon('arrow-right'); ?>
            </span>
        </div>
    </a>
</article>
