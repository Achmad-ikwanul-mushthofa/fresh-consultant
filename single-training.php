<?php get_header(); ?>

<main id="main-content" class="training-detail" tabindex="-1">

    <?php while (have_posts()) : the_post(); ?>
        <?php
        $training_id = get_the_ID();
        $training_title = get_the_title();
        $registration_url = fresh_consultant_registration_url($training_id);
        $catalog_url = home_url('/#pelatihan');
        $contact_url = function_exists('fresh_consultant_company_url')
            ? fresh_consultant_company_url('kontak')
            : home_url('/#kontak');
        $can_register = get_post_status($training_id) === 'publish' && get_post_field('post_password', $training_id) === '';

        $term_names = static function ($taxonomy) use ($training_id) {
            $terms = get_the_terms($training_id, $taxonomy);
            return $terms && !is_wp_error($terms) ? implode(', ', wp_list_pluck($terms, 'name')) : '';
        };

        $category = $term_names('training_category');
        $certification = $term_names('training_certification');
        $method = $term_names('training_method');
        $location = $term_names('training_location');
        $duration = get_post_meta($training_id, 'training_duration', true);
        $venue = get_post_meta($training_id, 'training_venue', true);

        $parse_date = static function ($value) {
            if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $value)) {
                return null;
            }

            $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value, wp_timezone());
            return $date && $date->format('Y-m-d') === $value ? $date : null;
        };

        $start_date = $parse_date(get_post_meta($training_id, 'training_start_date', true));
        $end_date = $parse_date(get_post_meta($training_id, 'training_end_date', true));
        $date_label = $start_date ? wp_date('j F Y', $start_date->getTimestamp()) : '';
        $last_date = $start_date;

        if ($start_date && $end_date && $end_date > $start_date) {
            $last_date = $end_date;
            $same_month = $start_date->format('Y-m') === $end_date->format('Y-m');
            $date_label = wp_date($same_month ? 'j' : 'j F Y', $start_date->getTimestamp())
                . '–' . wp_date('j F Y', $end_date->getTimestamp());
        }
        $schedule_ended = $last_date && $last_date < new DateTimeImmutable('today', wp_timezone());

        $facts = array_filter([
            'calendar-days' => [$schedule_ended ? 'Jadwal terakhir' : 'Tanggal', $date_label ?: 'Menunggu jadwal'],
            'laptop'        => ['Metode', $method],
            'map-pin'       => ['Lokasi', $location ?: $venue],
            'clock'         => ['Durasi', $duration],
        ], static fn ($fact) => $fact[1] !== '');

        $sections = [
            'overview'        => 'Ringkasan',
            'kurikulum'       => 'Kurikulum',
            'persyaratan'     => 'Persyaratan',
            'fasilitas'       => 'Fasilitas',
            'training-method' => 'Metode pelatihan',
            'jadwal'          => 'Jadwal',
        ];

        $split_lines = static function ($value) {
            $lines = preg_split('/\r\n|\r|\n/', (string) $value);
            return array_values(array_filter(array_map('trim', $lines), static fn ($line) => $line !== ''));
        };

        $modules = [];
        $module_title = 'Materi pelatihan';
        $module_items = [];

        foreach ($split_lines(get_post_meta($training_id, 'training_curriculum', true)) as $line) {
            if (preg_match('/^#{1,3}\s+(.+)$/u', $line, $heading) || preg_match('/^(Kelompok (?:Dasar|Inti|Penunjang))\s*:?$/iu', $line, $heading)) {
                if ($module_items) {
                    $modules[] = [$module_title, $module_items];
                }

                $module_title = $heading[1];
                $module_items = [];
                continue;
            }

            $module_items[] = $line;
        }

        if ($module_items) {
            $modules[] = [$module_title, $module_items];
        }

        $checklists = [
            'persyaratan'     => ['Persyaratan peserta', 'training_requirements'],
            'fasilitas'       => ['Fasilitas', 'training_facilities'],
            'training-method' => ['Metode pelatihan', 'training_steps'],
        ];

        $render_checklist = static function ($items) {
            if (!$items) {
                echo '<p class="training-detail-muted">Informasi belum tersedia.</p>';
                return;
            }
            ?>
            <ul class="training-detail-checklist">
                <?php foreach ($items as $item) : ?>
                    <li><?php echo esc_html($item); ?></li>
                <?php endforeach; ?>
            </ul>
            <?php
        };

        $registration_fields = fresh_consultant_registration_fields();
        $quick_fields = [
            'name'    => ['text', 'name'],
            'company' => ['text', 'organization'],
            'email'   => ['email', 'email'],
            'phone'   => ['tel', 'tel'],
        ];
        ?>

        <section class="training-detail-hero">
            <div class="site-container">
                <a class="training-detail-back" href="<?php echo esc_url($catalog_url); ?>">
                    <?php fresh_consultant_icon('arrow-left'); ?>
                    Kembali ke katalog
                </a>

                <div class="training-detail-hero-grid">
                    <div class="training-detail-hero-copy">
                        <?php if ($category !== '') : ?>
                            <p class="training-detail-category"><?php echo esc_html($category); ?></p>
                        <?php endif; ?>

                        <h1><?php echo esc_html($training_title); ?></h1>

                        <?php if (has_excerpt()) : ?>
                            <p class="training-detail-intro"><?php echo esc_html(wp_strip_all_tags(get_the_excerpt())); ?></p>
                        <?php endif; ?>

                        <?php if ($certification !== '') : ?>
                            <p class="training-detail-certification"><?php echo esc_html($certification); ?></p>
                        <?php endif; ?>

                        <div class="training-detail-hero-actions">
                            <?php if ($can_register) : ?>
                                <a class="training-detail-button" href="<?php echo esc_url($registration_url); ?>">
                                    <?php echo esc_html($schedule_ended ? 'Ajukan jadwal berikutnya' : 'Daftar pelatihan'); ?>
                                    <?php fresh_consultant_icon('arrow-right'); ?>
                                </a>
                            <?php endif; ?>
                            <a class="training-detail-text-button" href="#jadwal">Lihat jadwal</a>
                        </div>
                    </div>

                    <div class="training-detail-image">
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('large', ['sizes' => '(min-width: 80rem) 520px, (min-width: 54rem) 42vw, 100vw']); ?>
                        <?php else : ?>
                            <img src="<?php echo esc_url(get_theme_file_uri('/assets/images/hero-workers.png')); ?>" alt="" width="1774" height="887">
                        <?php endif; ?>
                    </div>
                </div>

                <dl class="training-detail-facts">
                    <?php foreach ($facts as $icon => [$label, $value]) : ?>
                        <div>
                            <dt>
                                <?php fresh_consultant_icon($icon); ?>
                                <span><?php echo esc_html($label); ?></span>
                            </dt>
                            <dd><?php echo esc_html($value); ?></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
            </div>
        </section>

        <div class="training-detail-section-links">
            <nav aria-label="Bagian detail pelatihan" class="site-container">
                <?php foreach ($sections as $id => $label) : ?>
                    <a href="#<?php echo esc_attr($id); ?>"><?php echo esc_html($label); ?></a>
                <?php endforeach; ?>
            </nav>
        </div>

        <div class="site-container training-detail-layout">
            <div class="training-detail-content">
                <section id="overview" class="training-detail-panel" aria-labelledby="training-overview-title">
                    <h2 id="training-overview-title">Tentang pelatihan</h2>
                    <div class="training-detail-rich-text">
                        <?php if (trim(get_the_content()) !== '') : ?>
                            <?php the_content(); ?>
                        <?php else : ?>
                            <p>Deskripsi pelatihan belum tersedia.</p>
                        <?php endif; ?>
                    </div>
                </section>

                <section id="kurikulum" class="training-detail-panel" aria-labelledby="training-curriculum-title">
                    <h2 id="training-curriculum-title">Modul yang dipelajari</h2>
                    <?php if (!$modules) : ?>
                        <p class="training-detail-muted">Kurikulum belum tersedia.</p>
                    <?php endif; ?>

                    <?php foreach ($modules as $index => [$title, $items]) : ?>
                        <details class="training-detail-module"<?php echo $index === 0 ? ' open' : ''; ?>>
                            <summary>
                                <?php echo esc_html($title); ?>
                                <?php fresh_consultant_icon('chevron-down', 'training-detail-chevron'); ?>
                            </summary>
                            <?php $render_checklist($items); ?>
                        </details>
                    <?php endforeach; ?>
                </section>

                <?php foreach ($checklists as $id => [$title, $meta_key]) : ?>
                    <section id="<?php echo esc_attr($id); ?>" class="training-detail-panel" aria-labelledby="<?php echo esc_attr('training-title-' . $id); ?>">
                        <h2 id="<?php echo esc_attr('training-title-' . $id); ?>"><?php echo esc_html($title); ?></h2>
                        <?php $render_checklist($split_lines(get_post_meta($training_id, $meta_key, true))); ?>
                    </section>
                <?php endforeach; ?>

                <section id="jadwal" class="training-detail-panel" aria-labelledby="training-schedule-title">
                    <h2 id="training-schedule-title">Jadwal pelatihan</h2>

                    <?php if ($start_date) : ?>
                        <table class="training-detail-schedule" aria-labelledby="training-schedule-title">
                            <thead>
                                <tr>
                                    <th scope="col">Tanggal</th>
                                    <th scope="col">Tempat</th>
                                    <th scope="col">Lokasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?php echo esc_html($date_label); ?></td>
                                    <td><?php echo esc_html($venue ?: 'Belum ditentukan'); ?></td>
                                    <td><?php echo esc_html($location ?: 'Belum ditentukan'); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    <?php endif; ?>

                    <?php if (!$start_date || $schedule_ended) : ?>
                        <div class="site-notice training-detail-notice" data-tone="info">
                            <p class="site-notice-title"><?php echo esc_html($schedule_ended ? 'Jadwal ini sudah berlalu' : 'Jadwal belum diumumkan'); ?></p>
                            <p class="site-notice-body">
                                <?php echo esc_html($schedule_ended ? 'Tanyakan jadwal angkatan berikutnya kepada tim kami.' : 'Hubungi tim kami untuk mengetahui rencana jadwal pelatihan.'); ?>
                            </p>
                            <a class="training-detail-text-button" href="<?php echo esc_url($contact_url); ?>">Tanya jadwal</a>
                        </div>
                    <?php endif; ?>
                </section>
            </div>

            <?php if ($can_register) : ?>
                <aside class="training-detail-registration" aria-labelledby="training-quick-title">
                    <h2 id="training-quick-title">Pendaftaran</h2>
                    <p class="training-detail-enroll-copy">
                        <?php echo esc_html($schedule_ended
                            ? 'Ajukan pendaftaran untuk jadwal berikutnya dengan mengisi jumlah peserta dan kontak.'
                            : 'Siapkan jumlah peserta dan kontak yang bisa dihubungi.'); ?>
                    </p>

                    <a class="training-detail-button" href="<?php echo esc_url($registration_url); ?>">
                        Mulai pendaftaran
                        <?php fresh_consultant_icon('arrow-right'); ?>
                    </a>

                    <details class="training-detail-quick">
                        <summary>
                            Isi kontak lebih dulu
                            <?php fresh_consultant_icon('chevron-down', 'training-detail-chevron'); ?>
                        </summary>

                        <form id="training-quick-registration" method="post" action="<?php echo esc_url($registration_url); ?>">
                            <input type="hidden" name="registration_action" value="prefill">
                            <?php wp_nonce_field('fresh_consultant_registration_prefill', 'registration_nonce', false); ?>

                            <?php foreach ($quick_fields as $name => [$type, $autocomplete]) : ?>
                                <label>
                                    <?php echo esc_html($registration_fields[$name]['label']); ?>
                                    <input type="<?php echo esc_attr($type); ?>" name="<?php echo esc_attr($name); ?>" autocomplete="<?php echo esc_attr($autocomplete); ?>" maxlength="<?php echo esc_attr($registration_fields[$name]['max']); ?>" required>
                                </label>
                            <?php endforeach; ?>

                            <label>
                                Pesan <span>(opsional)</span>
                                <textarea name="message" rows="3" maxlength="<?php echo esc_attr($registration_fields['message']['max']); ?>"></textarea>
                            </label>

                            <button class="training-detail-button" type="submit">Lanjutkan pendaftaran</button>
                        </form>
                    </details>
                </aside>
            <?php endif; ?>
        </div>

        <?php
        $related_args = [
            'post_type'      => 'training',
            'post_status'    => 'publish',
            'has_password'   => false,
            'posts_per_page' => 3,
            'post__not_in'   => [$training_id],
            'no_found_rows'  => true,
        ];
        $category_ids = wp_get_post_terms($training_id, 'training_category', ['fields' => 'ids']);
        $related = null;

        if ($category_ids && !is_wp_error($category_ids)) {
            $related = new WP_Query($related_args + [
                'tax_query' => [[
                    'taxonomy' => 'training_category',
                    'terms'    => $category_ids,
                ]],
            ]);
        }

        if (!$related || !$related->have_posts()) {
            $related = new WP_Query($related_args);
        }
        ?>

        <?php if ($related->have_posts()) : ?>
            <section class="training-detail-related" aria-labelledby="training-related-title">
                <div class="site-container">
                    <div class="training-detail-related-heading">
                        <h2 id="training-related-title">Pelatihan terkait</h2>
                        <a class="training-detail-text-button" href="<?php echo esc_url($catalog_url); ?>">Lihat semua pelatihan</a>
                    </div>

                    <div class="training-card-grid">
                        <?php while ($related->have_posts()) : $related->the_post(); ?>
                            <?php get_template_part('template-parts/training/card', null, ['compact' => true]); ?>
                        <?php endwhile; ?>
                    </div>
                </div>
            </section>
            <?php wp_reset_postdata(); ?>
        <?php endif; ?>

    <?php endwhile; ?>

</main>

<?php get_footer(); ?>
