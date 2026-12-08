<?php if (has_custom_logo()) : ?>
    <?php the_custom_logo(); ?>
<?php else : ?>
    <a class="site-default-brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Fresh Consultant, beranda">
        <img
            class="site-brand-color"
            src="<?php echo esc_url(get_theme_file_uri('/assets/images/logo-fresh-consultant.svg')); ?>"
            width="262"
            height="134"
            alt=""
        >
        <img
            class="site-brand-white"
            src="<?php echo esc_url(get_theme_file_uri('/assets/images/logo-fresh-consultant-white.svg')); ?>"
            width="717"
            height="364"
            alt=""
        >
    </a>
<?php endif; ?>
