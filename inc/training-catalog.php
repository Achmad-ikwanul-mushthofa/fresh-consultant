<?php

$training_filters = [
    'category'      => ['Kategori', 'training_category'],
    'method'        => ['Metode', 'training_method'],
    'certification' => ['Sertifikasi', 'training_certification'],
    'location'      => ['Lokasi', 'training_location'],
];

$read_filter = static function ($key) {
    $value = $_GET[$key] ?? '';
    return is_string($value) ? sanitize_text_field(wp_unslash($value)) : '';
};

$search = $read_filter('training_search');
$sort = $read_filter('sort');
$certification = sanitize_title($read_filter('certification'));
$filter_values = [];
$filter_terms = [];
$tax_query = [];

foreach ($training_filters as $name => [, $taxonomy]) {
    $filter_values[$name] = sanitize_title($read_filter($name));
    $terms = get_terms(['taxonomy' => $taxonomy, 'hide_empty' => false]);
    $filter_terms[$name] = is_wp_error($terms) ? [] : $terms;

    if ($name !== 'certification' && $filter_values[$name] !== '') {
        $tax_query[] = [
            'taxonomy' => $taxonomy,
            'field'    => 'slug',
            'terms'    => $filter_values[$name],
        ];
    }
}

$sort_options = [
    'newest'       => ['date', 'DESC', 'Terbaru'],
    'oldest'       => ['date', 'ASC', 'Terlama'],
    'alphabetical' => ['title', 'ASC', 'A–Z'],
];
$sort = isset($sort_options[$sort]) ? $sort : 'newest';
[$orderby, $order] = $sort_options[$sort];

$catalog_groups = [
    'sertifikasi' => [
        'title'   => 'Sertifikasi',
        'page'    => 'sertifikasi_page',
        'terms'   => [],
        'empty'   => 'Belum ada pelatihan sertifikasi yang dipublikasikan.',
    ],
    'non-sertifikasi' => [
        'title'   => 'Non Sertifikasi',
        'page'    => 'non_sertifikasi_page',
        'terms'   => [],
        'empty'   => 'Belum ada pelatihan non sertifikasi yang dipublikasikan.',
    ],
    'pelatihan-lain' => [
        'title'   => 'Pelatihan lainnya',
        'page'    => 'pelatihan_lain_page',
        'terms'   => [],
        'empty'   => '',
    ],
];

$certification_groups = [];
$non_certified_slugs = ['non-sertifikasi', 'nonsertifikasi', 'tanpa-sertifikasi', 'non-certified'];

foreach ($filter_terms['certification'] as $term) {
    $classification = sanitize_title($term->name);
    $group = in_array($term->slug, $non_certified_slugs, true) || in_array($classification, $non_certified_slugs, true)
        ? 'non-sertifikasi'
        : 'sertifikasi';
    $catalog_groups[$group]['terms'][] = (int) $term->term_id;
    $certification_groups[$term->slug] = $group;
}

// Accept the catalog's previous certification shortcuts if a term does not use that exact slug.
$legacy_groups = ['certified' => 'sertifikasi', 'non-certified' => 'non-sertifikasi'];
$selected_group = $certification_groups[$certification] ?? $legacy_groups[$certification] ?? '';
$legacy_certification_filter = !isset($certification_groups[$certification]) && isset($legacy_groups[$certification]);

if ($certification !== '' && !$legacy_certification_filter) {
    $tax_query[] = [
        'taxonomy' => 'training_certification',
        'field'    => 'slug',
        'terms'    => $certification,
    ];
}

$training_tools_url = home_url('/#pelatihan');
$reset_filters_url = $search === ''
    ? $training_tools_url
    : add_query_arg('training_search', rawurlencode($search), $training_tools_url);
$active_filter_count = count(array_filter($filter_values, static fn($value) => $value !== '')) + (int) ($sort !== 'newest');
$criteria = array_filter([
    'training_search' => rawurlencode($search),
    'sort'            => $sort !== 'newest' ? $sort : '',
] + $filter_values, static fn($value) => $value !== '');
$has_criteria = $criteria !== [];
$found_trainings = 0;

$active_criteria = [];
if ($search !== '') {
    $active_criteria['training_search'] = 'Kata kunci: ' . $search;
}

foreach ($training_filters as $name => [$label]) {
    $value = $filter_values[$name];
    if ($value !== '') {
        $names_by_slug = wp_list_pluck($filter_terms[$name], 'name', 'slug');
        $display_value = $name === 'certification' && $legacy_certification_filter
            ? $catalog_groups[$selected_group]['title']
            : ($names_by_slug[$value] ?? $value);
        $active_criteria[$name] = $label . ': ' . $display_value;
    }
}

if ($sort !== 'newest') {
    $active_criteria['sort'] = 'Urutan: ' . $sort_options[$sort][2];
}

$training_args = [
    'post_type'      => 'training',
    'post_status'    => 'publish',
    'posts_per_page' => 6,
    'orderby'        => [$orderby => $order, 'ID' => $order],
    's'              => $search,
];

foreach ($catalog_groups as $id => &$group) {
    $group['query'] = null;
    $group['current_page'] = 1;

    if ($selected_group !== '' && $selected_group !== $id) {
        continue;
    }

    $group_tax_query = $tax_query;

    if ($id === 'pelatihan-lain') {
        $group_tax_query[] = ['taxonomy' => 'training_certification', 'operator' => 'NOT EXISTS'];
    } else {
        if ($group['terms'] === []) {
            continue;
        }

        $group_tax_query[] = [
            'taxonomy'         => 'training_certification',
            'terms'            => $group['terms'],
            'include_children' => false,
        ];

        // Avoid duplicate cards when browsing all groups. An exact term filter takes precedence.
        if ($id === 'non-sertifikasi' && ($certification === '' || $legacy_certification_filter) && $catalog_groups['sertifikasi']['terms'] !== []) {
            $group_tax_query[] = [
                'taxonomy'         => 'training_certification',
                'terms'            => $catalog_groups['sertifikasi']['terms'],
                'operator'         => 'NOT IN',
                'include_children' => false,
            ];
        }
    }

    $requested_page = $read_filter($group['page']);
    $page_number = ctype_digit($requested_page) ? max(1, (int) $requested_page) : 1;
    $args = $training_args + [
        'paged'     => $page_number,
        'tax_query' => $group_tax_query,
    ];
    $query = new WP_Query($args);

    if (!$query->have_posts() && $page_number > 1) {
        $page_number = 1;
        $args['paged'] = $page_number;
        $query = new WP_Query($args);
    }

    $group['query'] = $query;
    $group['current_page'] = $page_number;
    $found_trainings += (int) $query->found_posts;
}
unset($group);

$catalog_page_args = [];
foreach ($catalog_groups as $group) {
    if ($group['current_page'] > 1) {
        $catalog_page_args[$group['page']] = $group['current_page'];
    }
}
