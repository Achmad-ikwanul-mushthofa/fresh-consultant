
<?php
require get_theme_file_path('/inc/training-catalog.php');
$contact_url = function_exists('fresh_consultant_company_url')
    ? fresh_consultant_company_url('kontak')
    : home_url('/#kontak');
get_header();
?>

<main id="main-content" tabindex="-1">

    <section
        class="hero-section"
        style="--hero-image: url('<?php echo esc_url(get_theme_file_uri('/assets/images/hero-workers.png')); ?>');"
    >
        <div class="site-container hero-content">
            <h1>Pelatihan K3 dan pengembangan kompetensi</h1>
            <p>Temukan program untuk individu atau tim, cek jadwal, dan ajukan pendaftaran secara online.</p>
            <a class="hero-action" href="#pelatihan">
                Lihat program
                <?php fresh_consultant_icon('arrow-down'); ?>
            </a>
        </div>
    </section>

    <section id="pelatihan" class="training-catalog" aria-labelledby="training-catalog-title" tabindex="-1">
        <div class="site-container">
            <div class="training-catalog-heading">
                <h2 id="training-catalog-title">Katalog pelatihan</h2>
                <p><?php echo esc_html(number_format_i18n($found_trainings)); ?> pelatihan <?php echo $has_criteria ? 'ditemukan' : 'tersedia'; ?></p>
            </div>

            <form
                action="<?php echo esc_url($training_tools_url); ?>"
                method="get"
                role="search"
                aria-label="Cari pelatihan"
                class="training-search-form"
                data-training-search-form
            >

                <div class="training-search-field">
                    <label class="sr-only" for="training-search">Cari pelatihan atau kompetensi</label>
                    <input
                        id="training-search"
                        type="search"
                        name="training_search"
                        value="<?php echo esc_attr($search); ?>"
                        placeholder="Cari pelatihan"
                        enterkeyhint="search"
                    >
                    <button type="submit" class="training-search-submit" aria-label="Cari pelatihan">
                        <?php fresh_consultant_icon('search'); ?>
                        Cari
                    </button>
                </div>

                <details class="training-filters">
                    <summary class="training-filter-toggle">
                        <?php fresh_consultant_icon('sliders-horizontal'); ?>
                        Filter
                        <?php if ($active_filter_count > 0) : ?>
                            <span class="training-filter-count" aria-hidden="true"><?php echo esc_html($active_filter_count); ?></span>
                            <span class="sr-only"><?php echo esc_html($active_filter_count); ?> pengaturan aktif</span>
                        <?php endif; ?>
                    </summary>

                    <div class="training-filter-panel">
                        <div class="training-filter-fields">
                            <?php foreach ($training_filters as $name => [$label]) : ?>
                                <label>
                                    <?php echo esc_html($label); ?>
                                    <select name="<?php echo esc_attr($name); ?>">
                                        <option value="">Semua</option>
                                        <?php if ($name === 'certification' && $legacy_certification_filter) : ?>
                                            <option value="<?php echo esc_attr($certification); ?>" selected>
                                                <?php echo esc_html($catalog_groups[$selected_group]['title']); ?>
                                            </option>
                                        <?php endif; ?>
                                        <?php foreach ($filter_terms[$name] as $term) : ?>
                                            <option value="<?php echo esc_attr($term->slug); ?>" <?php selected($filter_values[$name], $term->slug); ?>>
                                                <?php echo esc_html($term->name); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </label>
                            <?php endforeach; ?>

                            <label class="training-sort-field">
                                Urutkan
                                <select name="sort">
                                    <?php foreach ($sort_options as $key => [, , $label]) : ?>
                                        <option value="<?php echo esc_attr($key); ?>" <?php selected($sort, $key); ?>><?php echo esc_html($label); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </label>
                        </div>

                        <div class="training-filter-actions">
                            <?php if ($active_filter_count > 0) : ?>
                                <a href="<?php echo esc_url($reset_filters_url); ?>">Reset filter</a>
                            <?php endif; ?>
                            <button type="submit" class="training-search-submit">Terapkan</button>
                        </div>
                        <p class="training-filter-status" role="status" data-training-filter-status></p>
                    </div>
                </details>

            </form>

            <?php if ($active_criteria !== []) : ?>
                <ul class="training-active-criteria" aria-label="Pencarian dan filter aktif">
                    <?php foreach ($active_criteria as $key => $label) : ?>
                        <li>
                            <a href="<?php echo esc_url(add_query_arg(array_diff_key($criteria, [$key => true]), $training_tools_url)); ?>">
                                <?php echo esc_html($label); ?>
                                <span class="sr-only"> (hapus pilihan)</span>
                                <?php fresh_consultant_icon('x'); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <?php if ($found_trainings === 0) : ?>
                <div class="site-notice training-catalog-empty" data-tone="info" role="status">
                    <?php fresh_consultant_icon('info'); ?>
                    <div>
                        <?php if ($has_criteria) : ?>
                            <h3 class="site-notice-title">Tidak ada program yang cocok</h3>
                            <p class="site-notice-body">Coba kata kunci lain atau hapus salah satu filter.</p>
                            <a class="training-text-link" href="<?php echo esc_url($training_tools_url); ?>">Lihat semua pelatihan</a>
                        <?php else : ?>
                            <h3 class="site-notice-title">Program baru belum dipublikasikan</h3>
                            <p class="site-notice-body">Hubungi tim kami untuk menanyakan jadwal yang akan datang.</p>
                            <a class="training-text-link" href="<?php echo esc_url($contact_url); ?>">Hubungi tim kami</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php else : ?>
                <?php foreach ($catalog_groups as $group_id => $group) : ?>
                    <?php
                    $query = $group['query'];
                    $has_trainings = $query && $query->have_posts();

                    if (!$has_trainings && ($has_criteria || $group['empty'] === '')) {
                        continue;
                    }
                    ?>

                    <section
                        id="catalog-<?php echo esc_attr($group_id); ?>"
                        aria-labelledby="catalog-title-<?php echo esc_attr($group_id); ?>"
                        class="training-catalog-group"
                    >
                        <div class="training-catalog-group-heading">
                            <h3 id="catalog-title-<?php echo esc_attr($group_id); ?>"><?php echo esc_html($group['title']); ?></h3>
                            <?php if ($has_trainings) : ?>
                                <span><?php echo esc_html(number_format_i18n($query->found_posts)); ?> program</span>
                            <?php endif; ?>
                        </div>

                        <?php if ($has_trainings) : ?>
                            <div class="training-card-grid">
                                <?php while ($query->have_posts()) : ?>
                                    <?php $query->the_post(); ?>
                                    <?php get_template_part('template-parts/training/card', null, ['heading_level' => 'h4']); ?>
                                <?php endwhile; ?>
                            </div>
                            <?php wp_reset_postdata(); ?>

                            <?php if ($query->max_num_pages > 1) : ?>
                                <?php
                                $page_args = $catalog_page_args;
                                unset($page_args[$group['page']]);
                                $links = paginate_links([
                                    'base'         => home_url('/%_%'),
                                    'format'       => '?' . $group['page'] . '=%#%',
                                    'current'      => $group['current_page'],
                                    'total'        => $query->max_num_pages,
                                    'end_size'     => 1,
                                    'mid_size'     => 1,
                                    'prev_text'    => 'Sebelumnya',
                                    'next_text'    => 'Berikutnya',
                                    'type'         => 'list',
                                    'add_args'     => $criteria + $page_args,
                                    'add_fragment' => '#catalog-' . $group_id,
                                ]);
                                ?>
                                <nav class="training-pagination" aria-label="<?php echo esc_attr('Halaman ' . $group['title']); ?>">
                                    <?php echo wp_kses_post($links); ?>
                                </nav>
                            <?php endif; ?>
                        <?php else : ?>
                            <p class="training-catalog-group-empty"><?php echo esc_html($group['empty']); ?></p>
                        <?php endif; ?>
                    </section>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <section class="training-company">
        <div class="site-container training-company-inner">
            <div>
                <h2>Butuh pelatihan untuk tim?</h2>
                <p>Diskusikan kebutuhan peserta dan jadwal perusahaan dengan tim Fresh Consultant.</p>
            </div>
            <a class="training-company-action" href="<?php echo esc_url($contact_url); ?>">
                Hubungi tim kami
            </a>
        </div>
    </section>

</main>

<?php get_footer(); ?>
