
<?php get_header(); ?>

<main id="main-content" class="site-content" tabindex="-1">
    <div class="site-container">
        <?php if (is_singular()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                <article class="site-content-article">
                    <?php if (is_singular('post')) : ?>
                        <p class="site-content-date"><time datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>"><?php echo esc_html(get_the_date()); ?></time></p>
                    <?php endif; ?>
                    <h1 class="site-content-title"><?php the_title(); ?></h1>
                    <div class="site-post-content mt-6">
                        <?php the_content(); ?>
                        <?php wp_link_pages(); ?>
                    </div>
                </article>
            <?php endwhile; ?>
        <?php elseif (have_posts()) : ?>
            <h1 class="site-content-title">
                <?php echo is_archive() ? esc_html(wp_strip_all_tags(get_the_archive_title())) : 'Artikel'; ?>
            </h1>
            <?php if (is_post_type_archive('training') || is_tax(['training_category', 'training_method', 'training_certification', 'training_location'])) : ?>
                <p><a class="training-text-link" href="<?php echo esc_url(home_url('/#pelatihan')); ?>">Cari dan filter pelatihan</a></p>
                <div class="training-card-grid mt-6">
                    <?php while (have_posts()) : the_post(); ?>
                        <?php get_template_part('template-parts/training/card'); ?>
                    <?php endwhile; ?>
                </div>
            <?php else : ?>
                <div class="site-content-list">
                    <?php while (have_posts()) : the_post(); ?>
                        <article>
                            <h2>
                                <a href="<?php echo esc_url(get_permalink()); ?>"><?php the_title(); ?></a>
                            </h2>
                            <div class="site-post-content"><?php the_excerpt(); ?></div>
                        </article>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
            <?php the_posts_pagination(); ?>
        <?php else : ?>
            <div class="site-notice" data-tone="info">
                <div>
                    <h1 class="site-notice-title"><?php echo is_404() ? 'Halaman tidak ditemukan' : 'Konten belum tersedia'; ?></h1>
                    <p class="site-notice-body">Anda masih dapat melihat katalog atau kembali ke beranda.</p>
                    <a class="training-text-link" href="<?php echo esc_url(home_url('/')); ?>">Kembali ke beranda</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>
