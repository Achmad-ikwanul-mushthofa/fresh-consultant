
<?php

/**
 * Register Training Post Type
 */

function fresh_consultant_register_training_post_type() {

    $labels = [
        'name'               => 'Pelatihan',
        'singular_name'      => 'Pelatihan',
        'menu_name'          => 'Pelatihan',
        'add_new'            => 'Tambah Pelatihan',
        'add_new_item'       => 'Tambah Pelatihan Baru',
        'edit_item'          => 'Edit Pelatihan',
        'new_item'           => 'Pelatihan Baru',
        'view_item'          => 'Lihat Pelatihan',
        'search_items'       => 'Cari Pelatihan',
        'not_found'          => 'Pelatihan tidak ditemukan',
        'not_found_in_trash' => 'Tidak ada pelatihan di trash',
        'all_items'          => 'Semua Pelatihan',
    ];

    $args = [
        'labels'             => $labels,
        'public'             => true,
        'show_in_rest'       => true,
        'menu_icon'          => 'dashicons-welcome-learn-more',
        'menu_position'      => 5,
        'supports'           => [
            'title',
            'editor',
            'thumbnail',
            'excerpt',
        ],
        'has_archive'        => true,
        'rewrite'            => [
            'slug' => 'pelatihan',
        ],
    ];

    register_post_type('training', $args);
}

add_action(
    'init',
    'fresh_consultant_register_training_post_type'
);


/**
 * Register Training Taxonomies
 */

function fresh_consultant_register_training_taxonomies() {

    // Kategori Pelatihan
    register_taxonomy('training_category', ['training'], [
        'labels' => [
            'name'          => 'Kategori Pelatihan',
            'singular_name' => 'Kategori',
            'add_new_item'  => 'Tambah Kategori',
        ],
        'hierarchical'    => true,
        'show_in_rest'    => true,
        'show_admin_column' => true,
        'rewrite'         => [
            'slug' => 'kategori-pelatihan',
        ],
    ]);


    // Metode Pelatihan
    register_taxonomy('training_method', ['training'], [
        'labels' => [
            'name'          => 'Metode Pelatihan',
            'singular_name' => 'Metode',
            'add_new_item'  => 'Tambah Metode',
        ],
        'hierarchical'    => true,
        'show_in_rest'    => true,
        'show_admin_column' => true,
    ]);


    // Sertifikasi
    register_taxonomy('training_certification', ['training'], [
        'labels' => [
            'name'          => 'Sertifikasi',
            'singular_name' => 'Sertifikasi',
            'add_new_item'  => 'Tambah Jenis Sertifikasi',
        ],
        'hierarchical'    => true,
        'show_in_rest'    => true,
        'show_admin_column' => true,
    ]);


    // Lokasi
    register_taxonomy('training_location', ['training'], [
        'labels' => [
            'name'          => 'Lokasi Pelatihan',
            'singular_name' => 'Lokasi',
            'add_new_item'  => 'Tambah Lokasi',
        ],
        'hierarchical'    => true,
        'show_in_rest'    => true,
        'show_admin_column' => true,
    ]);

}

add_action(
    'init',
    'fresh_consultant_register_training_taxonomies'
);
