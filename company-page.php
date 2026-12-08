<?php
$company_page = fresh_consultant_company_page();
$company_title = fresh_consultant_company_pages()[$company_page];
$company_contacts = fresh_consultant_company_contacts();
$catalog_url = home_url('/#pelatihan');

get_header();
?>

<main id="main-content" class="company-page" tabindex="-1">
    <div class="company-page-inner site-container">
        <header class="company-page-intro">
            <nav aria-label="Jejak navigasi">
                <a href="<?php echo esc_url(home_url('/')); ?>">Beranda</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page"><?php echo esc_html($company_title); ?></span>
            </nav>
            <h1><?php echo esc_html($company_title); ?></h1>
        </header>

        <?php if ($company_page === 'tentang-kami') : ?>
            <div class="company-profile">
                <div class="company-profile-copy">
                    <h2>Pelatihan untuk kebutuhan kerja</h2>
                    <p>Fresh Consultant adalah layanan pelatihan dan konsultasi dari PT Fresh Galang Mandiri. Sejak 2006, kami membantu organisasi mengembangkan keterampilan karyawan di sektor industri, pertambangan, pemerintahan, dan swasta.</p>
                    <p>Peserta dapat mengikuti pelatihan publik, sementara perusahaan bisa mendiskusikan program in-house sesuai kebutuhan tim.</p>
                    <div class="company-actions">
                        <a class="company-button" href="<?php echo esc_url($catalog_url); ?>">Lihat program</a>
                        <a class="company-inline-link" href="<?php echo esc_url(fresh_consultant_company_url('kontak')); ?>">Diskusikan kebutuhan tim</a>
                    </div>
                </div>
                <img
                    src="<?php echo esc_url(get_theme_file_uri('/assets/images/hero-workers.png')); ?>"
                    alt="Dua pekerja melihat area proyek konstruksi"
                    width="1774"
                    height="887"
                    decoding="async"
                >
            </div>
        <?php elseif ($company_page === 'kontak') : ?>
            <div class="company-contact-layout">
                <div class="company-contact-panel">
                    <h2>Hubungi tim kami</h2>
                    <p>Untuk pertanyaan seputar jadwal, pendaftaran, atau pelatihan khusus perusahaan, hubungi tim Fresh Consultant.</p>
                    <dl class="company-contact-list">
                        <div>
                            <dt><?php fresh_consultant_icon('phone'); ?> Telepon kantor</dt>
                            <dd><a href="<?php echo esc_url($company_contacts['phone_uri']); ?>"><?php echo esc_html($company_contacts['phone']); ?></a></dd>
                        </div>
                        <div>
                            <dt><?php fresh_consultant_icon('mail'); ?> Email</dt>
                            <dd>
                                <a href="<?php echo esc_url('mailto:' . $company_contacts['email']); ?>"><?php echo esc_html($company_contacts['email']); ?></a>
                                <button type="button" class="company-copy-button" data-company-copy="<?php echo esc_attr($company_contacts['email']); ?>" hidden>
                                    <?php fresh_consultant_icon('copy'); ?>
                                    Salin email
                                </button>
                            </dd>
                        </div>
                        <div>
                            <dt><?php fresh_consultant_icon('external-link'); ?> Situs perusahaan</dt>
                            <dd><a href="<?php echo esc_url($company_contacts['website']); ?>">freshconsultant.co.id</a></dd>
                        </div>
                    </dl>
                    <p class="site-notice" data-tone="info" data-company-copy-status role="status" hidden></p>
                </div>
                <div class="company-contact-panel company-office">
                    <h2>Kantor Yogyakarta</h2>
                    <p><?php echo esc_html($company_contacts['name']); ?></p>
                    <address><?php echo esc_html($company_contacts['address']); ?></address>
                    <a class="company-inline-link" href="<?php echo esc_url($company_contacts['directions']); ?>">
                        <?php fresh_consultant_icon('map-pin'); ?>
                        Buka petunjuk arah
                    </a>
                </div>
            </div>
        <?php elseif ($company_page === 'artikel') : ?>
            <?php
            $page_number = max(1, absint(get_query_var('halaman_artikel')));
            $article_args = [
                'post_type'           => 'post',
                'post_status'         => 'publish',
                'posts_per_page'      => 9,
                'paged'               => $page_number,
                'ignore_sticky_posts' => true,
                'has_password'        => false,
            ];
            $sample = get_page_by_path('hello-world', OBJECT, 'post');

            if ($sample && $sample->post_title === 'Hello world!' &&
                str_contains($sample->post_content, 'Welcome to WordPress. This is your first post.')) {
                $article_args['post__not_in'] = [$sample->ID];
            }

            $articles = new WP_Query($article_args);
            ?>
            <?php if ($articles->have_posts()) : ?>
                <div class="company-article-grid">
                    <?php while ($articles->have_posts()) : $articles->the_post(); ?>
                        <article class="company-article">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('medium_large', ['class' => 'company-article-image', 'loading' => 'lazy']); ?>
                            <?php endif; ?>
                            <div class="company-article-body">
                                <time datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>"><?php echo esc_html(get_the_date()); ?></time>
                                <h2><a href="<?php echo esc_url(get_permalink()); ?>"><?php the_title(); ?></a></h2>
                                <?php if (get_the_excerpt() !== '') : ?>
                                    <p><?php echo esc_html(wp_trim_words(wp_strip_all_tags(get_the_excerpt()), 28)); ?></p>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
                <?php
                $page_links = paginate_links([
                    'base'      => fresh_consultant_company_url('artikel') . '%_%',
                    'format'    => '&halaman_artikel=%#%',
                    'current'   => $page_number,
                    'total'     => $articles->max_num_pages,
                    'type'      => 'list',
                    'prev_text' => 'Sebelumnya',
                    'next_text' => 'Berikutnya',
                ]);
                if ($page_links) : ?>
                    <nav class="training-pagination" aria-label="Halaman artikel"><?php echo wp_kses_post($page_links); ?></nav>
                <?php endif; ?>
                <?php wp_reset_postdata(); ?>
            <?php elseif ($page_number > 1) : ?>
                <div class="site-notice" data-tone="info">
                    <div>
                        <h2 class="site-notice-title">Halaman artikel ini kosong</h2>
                        <a class="company-inline-link" href="<?php echo esc_url(fresh_consultant_company_url('artikel')); ?>">Kembali ke daftar artikel</a>
                    </div>
                </div>
            <?php else : ?>
                <div class="site-notice" data-tone="info">
                    <div>
                        <h2 class="site-notice-title">Belum ada artikel yang diterbitkan</h2>
                        <a class="company-inline-link" href="<?php echo esc_url($catalog_url); ?>">Jelajahi program pelatihan</a>
                    </div>
                </div>
            <?php endif; ?>
        <?php elseif ($company_page === 'aktivitas') : ?>
            <?php
            $today = wp_date('Y-m-d');
            $schedule = new WP_Query([
                'post_type'      => 'training',
                'post_status'    => 'publish',
                'posts_per_page' => 12,
                'has_password'   => false,
                'no_found_rows'  => true,
                'meta_key'       => 'training_start_date',
                'orderby'        => 'meta_value',
                'order'          => 'ASC',
                'meta_query'     => [
                    'relation' => 'OR',
                    ['key' => 'training_start_date', 'value' => $today, 'compare' => '>=', 'type' => 'DATE'],
                    ['key' => 'training_end_date', 'value' => $today, 'compare' => '>=', 'type' => 'DATE'],
                ],
            ]);
            ?>
            <h2 class="company-section-title">Jadwal pelatihan</h2>
            <?php if ($schedule->have_posts()) : ?>
                <div class="training-card-grid">
                    <?php while ($schedule->have_posts()) : $schedule->the_post(); ?>
                        <?php get_template_part('template-parts/training/card'); ?>
                    <?php endwhile; ?>
                </div>
                <?php wp_reset_postdata(); ?>
            <?php else : ?>
                <div class="site-notice" data-tone="info">
                    <div>
                        <h3 class="site-notice-title">Belum ada jadwal mendatang yang dipublikasikan</h3>
                        <a class="company-inline-link" href="<?php echo esc_url($catalog_url); ?>">Lihat semua program</a>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>
