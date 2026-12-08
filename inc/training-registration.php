<?php

function fresh_consultant_registration_url($training_id = 0) {
    $args = ['pendaftaran' => '1'];

    if ($training_id > 0) {
        $args['training_id'] = absint($training_id);
    }

    return add_query_arg($args, home_url('/'));
}

function fresh_consultant_is_registration_page() {
    return get_query_var('pendaftaran') === '1';
}

add_filter('query_vars', function ($vars) {
    return array_merge($vars, ['pendaftaran', 'konfirmasi']);
});

add_filter('request', function ($vars) {
    if (($vars['pendaftaran'] ?? '') !== '1') {
        return $vars;
    }

    // Registration's name field is also a public WordPress query variable.
    return array_intersect_key($vars, array_flip(['pendaftaran', 'konfirmasi']));
});

add_filter('template_include', function ($template) {
    return fresh_consultant_is_registration_page()
        ? get_theme_file_path('/training-registration.php')
        : $template;
});

add_filter('document_title_parts', function ($parts) {
    if (fresh_consultant_is_registration_page()) {
        $parts['title'] = 'Pendaftaran Pelatihan';
    }

    return $parts;
});

add_filter('wp_robots', function ($robots) {
    return fresh_consultant_is_registration_page() ? wp_robots_no_robots($robots) : $robots;
});

add_action('init', function () {
    $admin_capabilities = array_fill_keys([
        'edit_post', 'read_post', 'delete_post', 'edit_posts', 'edit_others_posts',
        'delete_posts', 'delete_private_posts', 'delete_published_posts', 'delete_others_posts',
        'edit_private_posts', 'edit_published_posts', 'read_private_posts',
    ], 'manage_options');

    register_post_type('training_enrollment', [
        'labels' => [
            'name' => 'Pendaftaran Pelatihan',
            'singular_name' => 'Pendaftaran Pelatihan',
            'menu_name' => 'Pendaftaran',
            'all_items' => 'Semua Pendaftaran',
            'edit_item' => 'Detail Pendaftaran',
            'not_found' => 'Belum ada pendaftaran.',
        ],
        'public' => false,
        'show_ui' => true,
        'show_in_rest' => false,
        'menu_icon' => 'dashicons-clipboard',
        'supports' => ['title'],
        'capabilities' => $admin_capabilities + [
            'create_posts' => 'do_not_allow',
            'publish_posts' => 'do_not_allow',
        ],
        'map_meta_cap' => false,
    ]);
});

function fresh_consultant_registration_fields() {
    return [
        'training_id'    => ['label' => 'Program pelatihan', 'step' => 1, 'required' => true],
        'participants'   => ['label' => 'Jumlah peserta', 'step' => 1, 'required' => true],
        'company'        => ['label' => 'Nama perusahaan', 'max' => 150, 'step' => 1, 'required' => true],
        'name'           => ['label' => 'Nama lengkap', 'max' => 150, 'step' => 2, 'required' => true],
        'email'          => ['label' => 'Email', 'max' => 254, 'step' => 2, 'required' => true],
        'phone'          => ['label' => 'Nomor HP', 'max' => 32, 'step' => 2, 'required' => true],
        'message'        => ['label' => 'Pesan', 'max' => 2000, 'step' => 2],
    ];
}

add_action('add_meta_boxes_training_enrollment', function () {
    add_meta_box('fresh_registration_details', 'Data Pendaftaran', function ($post) {
        $entry = json_decode($post->post_content, true);

        if (!is_array($entry)) {
            echo '<p>Data pendaftaran tidak tersedia.</p>';
            return;
        }

        echo '<dl>';
        echo '<dt><strong>Referensi</strong></dt><dd>' . esc_html(fresh_consultant_registration_reference($post->ID)) . '</dd>';

        foreach (fresh_consultant_registration_fields() as $key => $field) {
            $entry_key = $key === 'training_id' ? 'training_title' : $key;
            echo '<dt><strong>' . esc_html($field['label']) . '</strong></dt>';
            echo '<dd>' . nl2br(esc_html($entry[$entry_key] ?? '—')) . '</dd>';
        }

        echo '</dl>';
    }, 'training_enrollment');
});

function fresh_consultant_registration_reference($post_id) {
    return 'FC-' . strtoupper(base_convert((string) $post_id, 10, 36));
}

function fresh_consultant_registration_post_value($key) {
    return isset($_POST[$key]) && is_string($_POST[$key]) ? wp_unslash($_POST[$key]) : '';
}

function fresh_consultant_registration_programs() {
    $programs = get_posts([
        'post_type'      => 'training',
        'post_status'    => 'publish',
        'has_password'   => false,
        'posts_per_page' => -1,
        'orderby'       => ['title' => 'ASC', 'ID' => 'ASC'],
    ]);

    $options = [];
    foreach ($programs as $program) {
        $title = get_the_title($program);
        if ($title !== '') {
            $options[$program->ID] = $title;
        }
    }

    return $options;
}

function fresh_consultant_registration_program_id($value, $programs) {
    if (!is_string($value) || !preg_match('/^[1-9][0-9]*$/D', $value)) {
        return 0;
    }

    $id = filter_var($value, FILTER_VALIDATE_INT);
    return $id && isset($programs[$id]) ? $id : 0;
}

function fresh_consultant_registration_session() {
    $cookie_name = 'fresh_registration_session';
    $existing = $_COOKIE[$cookie_name] ?? '';

    if (is_string($existing) && preg_match('/^[A-Za-z0-9]{32}$/D', $existing)) {
        return [$existing, true];
    }

    $session = wp_generate_password(32, false, false);
    setcookie($cookie_name, $session, [
        'path' => COOKIEPATH ?: '/',
        'secure' => is_ssl(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    return [$session, false];
}

function fresh_consultant_registration_validate($values, $training_id) {
    $errors = [];

    foreach (fresh_consultant_registration_fields() as $key => $field) {
        $value = $values[$key];

        if ($key === 'training_id') {
            if (!$training_id) {
                $errors[$key] = 'Pilih program pelatihan yang tersedia.';
            }
        } elseif ($value === '' && !empty($field['required'])) {
            $errors[$key] = 'Isi ' . strtolower($field['label']) . '.';
        } elseif (isset($field['max'])) {
            $length = function_exists('mb_strlen') ? mb_strlen($value) : strlen($value);
            if ($length > $field['max']) {
                $errors[$key] = 'Maksimal ' . $field['max'] . ' karakter.';
            }
        }
    }

    if ($values['participants'] !== '' && (
        !preg_match('/^[1-9][0-9]*$/D', $values['participants']) ||
        !filter_var($values['participants'], FILTER_VALIDATE_INT)
    )) {
        $errors['participants'] = 'Masukkan jumlah peserta sebagai angka bulat, minimal 1.';
    }

    if ($values['email'] !== '' && !is_email($values['email'])) {
        $errors['email'] = 'Gunakan alamat email yang valid.';
    }

    $phone_digits = preg_replace('/[^0-9]/', '', $values['phone']);

    if ($values['phone'] !== '' && (
        !preg_match('/^\+?(?:\([0-9]+\)|[0-9])(?:[0-9 -]|\([0-9]+\))*$/D', $values['phone']) ||
        strlen($phone_digits) < 7 ||
        strlen($phone_digits) > 16
    )) {
        $errors['phone'] = 'Gunakan nomor HP yang valid dengan 7 hingga 16 angka.';
    }

    return $errors;
}

function fresh_consultant_store_registration($values, $session, $request) {
    $request_hash = hash_hmac('sha256', $request, $session);
    $slug = 'pendaftaran-' . $request_hash;
    $lock = 'fresh_registration_' . $request_hash;

    if (!add_option($lock, 'processing', '', false)) {
        return new WP_Error('registration_in_progress', 'Pendaftaran sedang diproses. Tunggu sebentar lalu coba lagi.');
    }

    try {
        $existing = get_page_by_path($slug, OBJECT, 'training_enrollment');

        if ($existing && $existing->post_status === 'private') {
            return $existing->ID;
        }

        $content = wp_json_encode($values, JSON_HEX_TAG | JSON_HEX_AMP);

        if ($content === false) {
            return new WP_Error('registration_encoding_failed', 'Data belum tersimpan. Periksa isian lalu coba lagi.');
        }

        return wp_insert_post(wp_slash([
            'post_type' => 'training_enrollment',
            'post_status' => 'private',
            'post_name' => $slug,
            'post_title' => $values['training_title'],
            'post_content' => $content,
        ]), true);
    } finally {
        delete_option($lock);
    }
}

function fresh_consultant_registration_confirmation($session) {
    $confirmation = get_query_var('konfirmasi');

    if (!is_string($confirmation) || !preg_match('/^([1-9][0-9]*)\.([a-f0-9]{64})$/D', $confirmation, $matches)) {
        return '';
    }

    [, $post_id, $signature] = $matches;

    if (!hash_equals(hash_hmac('sha256', $post_id . '|' . $session, wp_salt('auth')), $signature)) {
        return '';
    }

    $post = get_post((int) $post_id);

    return $post && $post->post_type === 'training_enrollment' && $post->post_status === 'private'
        ? fresh_consultant_registration_reference($post->ID)
        : '';
}

add_action('template_redirect', function () {
    if (!fresh_consultant_is_registration_page()) {
        return;
    }

    nocache_headers();
    remove_action('template_redirect', 'redirect_canonical');

    [$session, $existing_session] = fresh_consultant_registration_session();
    $values = [];
    $errors = [];
    $notice = '';
    $notice_tone = 'error';
    $step = 1;
    $request = wp_generate_password(24, false, false);
    $nonce_action = 'fresh_registration_submit_' . $session;
    $confirmation = fresh_consultant_registration_confirmation($session);
    $operation = fresh_consultant_registration_post_value('registration_action');

    foreach (fresh_consultant_registration_fields() as $key => $field) {
        $value = fresh_consultant_registration_post_value($key);
        if ($key === 'message') {
            $values[$key] = sanitize_textarea_field($value);
        } elseif ($key === 'email' || $key === 'participants' || $key === 'phone') {
            $values[$key] = trim($value);
        } else {
            $values[$key] = sanitize_text_field($value);
        }
    }

    $programs = $confirmation === '' ? fresh_consultant_registration_programs() : [];
    $linked_id = $_GET['training_id'] ?? null;
    $requested_id = $operation === 'submit'
        ? fresh_consultant_registration_post_value('training_id')
        : (is_string($linked_id) ? wp_unslash($linked_id) : '');
    $training_id = fresh_consultant_registration_program_id($requested_id, $programs);
    $values['training_id'] = $training_id ? (string) $training_id : '';

    if ($operation === '' && $linked_id !== null && !$training_id && $confirmation === '') {
        $notice = 'Pelatihan dari tautan ini sudah tidak tersedia. Silakan pilih program lain dari daftar.';
        $notice_tone = 'info';
    }

    if ($operation === 'prefill') {
        if (!wp_verify_nonce(fresh_consultant_registration_post_value('registration_nonce'), 'fresh_consultant_registration_prefill')) {
            status_header(403);
            $notice = 'Sesi formulir detail berakhir. Periksa kembali data sebelum melanjutkan.';
        }
    } elseif ($operation === 'submit') {
        $posted_request = fresh_consultant_registration_post_value('registration_request');

        if (!$existing_session || !wp_verify_nonce(fresh_consultant_registration_post_value('registration_nonce'), $nonce_action)) {
            status_header(403);
            $notice = 'Sesi formulir berakhir. Pastikan cookie aktif, periksa kembali data, dan coba lagi.';
        } elseif (preg_match('/^[A-Za-z0-9]{24}$/D', $posted_request)) {
            $request = $posted_request;
            $errors = fresh_consultant_registration_validate($values, $training_id);

            if ($errors) {
                status_header(422);
                $step = min(array_map(function ($key) {
                    return fresh_consultant_registration_fields()[$key]['step'];
                }, array_keys($errors)));
                $notice = 'Periksa kembali bagian yang ditandai.';
            } else {
                $entry = $values;
                $entry['training_id'] = $training_id;
                $entry['training_title'] = $programs[$training_id];
                $post_id = fresh_consultant_store_registration($entry, $session, $request);

                if (!is_wp_error($post_id) && $post_id > 0) {
                    $token = $post_id . '.' . hash_hmac('sha256', $post_id . '|' . $session, wp_salt('auth'));
                    wp_safe_redirect(add_query_arg('konfirmasi', $token, fresh_consultant_registration_url()), 303);
                    exit;
                }

                status_header(503);
                $notice = is_wp_error($post_id) && $post_id->get_error_code() === 'registration_in_progress'
                    ? $post_id->get_error_message()
                    : 'Pendaftaran belum tersimpan. Coba lagi dalam beberapa saat.';
                $step = 3;
            }
        } else {
            status_header(400);
            $notice = 'Formulir perlu diperbarui. Periksa kembali data lalu coba lagi.';
        }
    }

    set_query_var('fresh_registration_state', compact(
        'programs', 'values', 'errors', 'notice', 'notice_tone', 'step', 'request', 'nonce_action', 'confirmation'
    ));
}, 1);
