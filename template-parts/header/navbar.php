<?php
$home_url = home_url('/');
$catalog_url = home_url('/#pelatihan');
$registration_url = fresh_consultant_registration_url();
$company_page = fresh_consultant_company_page();
$contact_url = fresh_consultant_company_url('kontak');
$registration_is_current = fresh_consultant_is_registration_page();
$training_is_current = $registration_is_current || is_singular('training') || is_post_type_archive('training');
$home_is_current = is_front_page() && $company_page === '' && !$registration_is_current;
?>
<a class="site-skip-link" href="#main-content">Langsung ke konten</a>

<header class="site-header<?php echo $home_is_current ? ' site-header--on-hero' : ''; ?>">
    <div class="site-header-bar site-container">
        <div class="site-brand">
            <?php get_template_part('template-parts/brand'); ?>
        </div>

        <button
            class="site-menu-toggle"
            type="button"
            aria-label="Buka menu navigasi"
            aria-controls="site-primary-navigation"
            aria-expanded="false"
            hidden
        >
            <?php fresh_consultant_icon('menu', 'site-menu-open-icon'); ?>
            <?php fresh_consultant_icon('x', 'site-menu-close-icon'); ?>
        </button>

        <nav id="site-primary-navigation" class="site-primary-nav" aria-label="Navigasi utama">
            <?php if (has_nav_menu('primary')) : ?>
                <?php
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'site-nav-list',
                    'fallback_cb'    => false,
                ]);
                ?>
            <?php else : ?>
                <ul class="site-nav-list">
                    <li>
                        <a href="<?php echo esc_url($home_url); ?>" <?php echo $home_is_current ? 'aria-current="page"' : ''; ?>>
                            Beranda
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(fresh_consultant_company_url('tentang-kami')); ?>" <?php echo $company_page === 'tentang-kami' ? 'aria-current="page"' : ''; ?>>Tentang Kami</a>
                    </li>
                    <li>
                        <details class="site-training-menu">
                            <summary<?php echo $training_is_current ? ' data-current' : ''; ?>>
                                Pelatihan
                                <?php fresh_consultant_icon('chevron-down', 'site-training-chevron'); ?>
                            </summary>
                            <ul class="site-training-links">
                                <li><a href="<?php echo esc_url($catalog_url); ?>">Katalog pelatihan</a></li>
                                <li><a href="<?php echo esc_url($registration_url); ?>" <?php echo $registration_is_current ? 'aria-current="page"' : ''; ?>>Pendaftaran</a></li>
                            </ul>
                        </details>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(fresh_consultant_company_url('artikel')); ?>" <?php echo $company_page === 'artikel' || is_singular('post') ? 'aria-current="page"' : ''; ?>>Artikel</a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(fresh_consultant_company_url('aktivitas')); ?>" <?php echo $company_page === 'aktivitas' ? 'aria-current="page"' : ''; ?>>Aktivitas</a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url($contact_url); ?>" <?php echo $company_page === 'kontak' ? 'aria-current="page"' : ''; ?>>Kontak</a>
                    </li>
                </ul>
            <?php endif; ?>
        </nav>

        <div class="site-header-actions">
            <a
                class="site-search-shortcut"
                href="<?php echo esc_url($catalog_url); ?>"
                aria-label="Cari pelatihan"
                data-site-training-search
            >
                <?php fresh_consultant_icon('search'); ?>
            </a>
            <button class="site-theme-toggle" type="button" aria-label="Pakai mode gelap" data-site-theme-toggle hidden>
                <?php fresh_consultant_icon('moon', 'site-theme-dark-icon'); ?>
                <?php fresh_consultant_icon('sun', 'site-theme-light-icon'); ?>
            </button>
            <a class="site-contact-button" href="<?php echo esc_url($contact_url); ?>">Hubungi Kami</a>
        </div>
    </div>
</header>
