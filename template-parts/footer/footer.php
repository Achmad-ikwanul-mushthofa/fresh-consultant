<?php
$registration_url = fresh_consultant_registration_url();
$company_contacts = fresh_consultant_company_contacts();
?>
<footer id="kontak" class="site-footer" tabindex="-1">
    <div class="site-footer-inner site-container">
        <div class="site-footer-grid">
            <div>
                <div class="site-brand">
                    <?php get_template_part('template-parts/brand'); ?>
                </div>
                <p class="site-footer-company"><?php echo esc_html($company_contacts['name']); ?></p>
                <address><?php echo esc_html($company_contacts['address']); ?></address>
                <a class="site-footer-directions" href="<?php echo esc_url($company_contacts['directions']); ?>">
                    <?php fresh_consultant_icon('map-pin'); ?>
                    Petunjuk arah
                </a>
            </div>

            <nav aria-labelledby="footer-nav-heading">
                <h2 id="footer-nav-heading">Navigasi</h2>
                <?php if (has_nav_menu('footer')) : ?>
                    <?php
                    wp_nav_menu([
                        'theme_location' => 'footer',
                        'container'      => false,
                        'menu_class'     => 'site-footer-links',
                        'fallback_cb'    => false,
                    ]);
                    ?>
                <?php else : ?>
                    <ul class="site-footer-links">
                        <li><a href="<?php echo esc_url(home_url('/')); ?>">Beranda</a></li>
                        <li><a href="<?php echo esc_url(fresh_consultant_company_url('tentang-kami')); ?>">Tentang Kami</a></li>
                        <li><a href="<?php echo esc_url(home_url('/#pelatihan')); ?>">Pelatihan</a></li>
                        <li><a href="<?php echo esc_url($registration_url); ?>">Pendaftaran</a></li>
                        <li><a href="<?php echo esc_url(fresh_consultant_company_url('artikel')); ?>">Artikel</a></li>
                        <li><a href="<?php echo esc_url(fresh_consultant_company_url('aktivitas')); ?>">Aktivitas</a></li>
                    </ul>
                <?php endif; ?>
            </nav>

            <section aria-labelledby="footer-contact-heading">
                <h2 id="footer-contact-heading">Kontak</h2>
                <div class="site-footer-contact">
                    <a href="<?php echo esc_url($company_contacts['phone_uri']); ?>">
                        <?php fresh_consultant_icon('phone'); ?>
                        <span><strong>Telepon kantor</strong> <?php echo esc_html($company_contacts['phone']); ?></span>
                    </a>
                    <a href="<?php echo esc_url('mailto:' . $company_contacts['email']); ?>">
                        <?php fresh_consultant_icon('mail'); ?>
                        <span><strong>Email</strong> <?php echo esc_html($company_contacts['email']); ?></span>
                    </a>
                    <a class="site-footer-contact-page" href="<?php echo esc_url(fresh_consultant_company_url('kontak')); ?>">Informasi kontak</a>
                </div>
            </section>
        </div>

        <p class="site-footer-copy">
            &copy; <?php echo esc_html(wp_date('Y') . ' ' . $company_contacts['name']); ?>
        </p>
    </div>
</footer>
