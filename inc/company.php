<?php

function fresh_consultant_company_pages() {
    return [
        'tentang-kami' => 'Tentang Kami',
        'artikel'      => 'Artikel',
        'aktivitas'    => 'Aktivitas',
        'kontak'       => 'Kontak',
    ];
}

function fresh_consultant_company_url($page) {
    return add_query_arg('perusahaan', $page, home_url('/'));
}

function fresh_consultant_company_page() {
    $page = get_query_var('perusahaan');
    return is_string($page) && isset(fresh_consultant_company_pages()[$page]) && !fresh_consultant_is_registration_page()
        ? $page
        : '';
}

function fresh_consultant_company_contacts() {
    // Published at https://freshconsultant.co.id/.
    $address = 'No. 41/B1, Perum Nitikan Jaya Residence, Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162';

    return [
        'name'        => 'PT Fresh Galang Mandiri',
        'phone'       => '(0274) 422-1986',
        'phone_uri'   => 'tel:+622744221986',
        'email'       => 'fresh_consultant@yahoo.com',
        'address'     => $address,
        'directions'  => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode('PT Fresh Galang Mandiri, ' . $address),
        'website'     => 'https://freshconsultant.co.id/',
    ];
}

add_filter('query_vars', static function ($vars) {
    $vars[] = 'perusahaan';
    $vars[] = 'halaman_artikel';
    return $vars;
});

add_filter('template_include', static function ($template) {
    return fresh_consultant_company_page() !== ''
        ? get_theme_file_path('/company-page.php')
        : $template;
});

add_filter('redirect_canonical', static function ($redirect) {
    return fresh_consultant_company_page() !== '' ? false : $redirect;
});

add_filter('document_title_parts', static function ($parts) {
    $page = fresh_consultant_company_page();

    if ($page !== '') {
        $parts['title'] = fresh_consultant_company_pages()[$page];
    }

    return $parts;
});
