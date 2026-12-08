<?php

function fresh_consultant_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');

    register_nav_menus([
        'primary' => 'Primary Menu',
        'footer' => 'Footer Menu',
    ]);
}

add_action('after_setup_theme', 'fresh_consultant_setup');


function fresh_consultant_enqueue_assets() {

    $css_path = get_template_directory() . '/assets/dist/app.css';
    $js_path  = get_template_directory() . '/assets/dist/main.js';

    if (file_exists($css_path)) {
        wp_enqueue_style(
            'fresh-consultant-style',
            get_template_directory_uri() . '/assets/dist/app.css',
            [],
            filemtime($css_path)
        );
    }

    if (file_exists($js_path)) {
        $script_id = 'fresh-consultant-script';
        $script_url = get_template_directory_uri() . '/assets/dist/main.js';
        $script_version = filemtime($js_path);

        if (function_exists('wp_enqueue_script_module')) {
            wp_enqueue_script_module($script_id, $script_url, [], $script_version);
        } else {
            wp_enqueue_script($script_id, $script_url, [], $script_version, true);
            add_filter('script_loader_tag', static function ($tag, $handle, $src) use ($script_id) {
                if ($handle !== $script_id) {
                    return $tag;
                }

                return wp_get_script_tag([
                    'id'   => $script_id . '-js',
                    'type' => 'module',
                    'src'  => $src,
                ]);
            }, 10, 3);
        }
    }
}

add_action('wp_enqueue_scripts', 'fresh_consultant_enqueue_assets');
require_once get_template_directory() . '/inc/post-types.php';
require_once get_template_directory() . '/inc/training-fields.php';
require_once get_template_directory() . '/inc/training-registration.php';
require_once get_template_directory() . '/inc/company.php';
require_once get_template_directory() . '/inc/icons.php';
