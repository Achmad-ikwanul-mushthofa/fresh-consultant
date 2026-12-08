
<?php

/**
 * Training Detail Fields
 */

// Register meta box
function fresh_training_add_meta_box() {

    add_meta_box(
        'fresh_training_details',
        'Informasi Detail Pelatihan',
        'fresh_training_meta_box_callback',
        'training',
        'normal',
        'high'
    );

}

add_action('add_meta_boxes', 'fresh_training_add_meta_box');


// Meta box fields
function fresh_training_meta_box_callback($post) {

    wp_nonce_field(
        'fresh_training_save',
        'fresh_training_nonce'
    );

    $fields = [
        'training_start_date' => [
            'label' => 'Tanggal Mulai',
            'type'  => 'date',
        ],
        'training_end_date' => [
            'label' => 'Tanggal Selesai',
            'type'  => 'date',
        ],
        'training_duration' => [
            'label' => 'Durasi Pelatihan',
            'type'  => 'text',
            'placeholder' => 'Contoh: 5 Hari',
        ],
        'training_venue' => [
            'label' => 'Tempat Pelatihan',
            'type'  => 'text',
            'placeholder' => 'Contoh: Yogyakarta',
        ],
        'training_curriculum' => [
            'label' => 'Modul / Kurikulum',
            'type'  => 'textarea',
            'description' => 'Satu modul per baris.',
        ],
        'training_requirements' => [
            'label' => 'Persyaratan Peserta',
            'type'  => 'textarea',
            'description' => 'Satu persyaratan per baris.',
        ],
        'training_facilities' => [
            'label' => 'Fasilitas',
            'type'  => 'textarea',
            'description' => 'Satu fasilitas per baris.',
        ],
        'training_steps' => [
            'label' => 'Training Method',
            'type'  => 'textarea',
            'description' => 'Satu tahapan per baris.',
        ],
    ];

    echo '<div style="display:grid;gap:20px;">';

    foreach ($fields as $key => $field) {

        $value = get_post_meta(
            $post->ID,
            $key,
            true
        );

        echo '<div>';

        echo '<label style="display:block;font-weight:600;margin-bottom:8px;">';
        echo esc_html($field['label']);
        echo '</label>';

        if ($field['type'] === 'textarea') {

            echo '<textarea
                name="' . esc_attr($key) . '"
                rows="5"
                style="width:100%;"
            >' . esc_textarea($value) . '</textarea>';

        } elseif ($field['type'] === 'date') {

            echo '<input
                type="date"
                name="' . esc_attr($key) . '"
                value="' . esc_attr($value) . '"
                style="width:100%;"
            >';

        } else {

            echo '<input
                type="text"
                name="' . esc_attr($key) . '"
                value="' . esc_attr($value) . '"
                placeholder="' . esc_attr($field['placeholder'] ?? '') . '"
                style="width:100%;"
            >';

        }

        if (!empty($field['description'])) {

            echo '<p style="color:#646970;font-size:12px;">';
            echo esc_html($field['description']);
            echo '</p>';

        }

        echo '</div>';

    }

    echo '</div>';

}


// Save meta box data
function fresh_training_save_meta($post_id) {

    if (
        !isset($_POST['fresh_training_nonce']) ||
        !wp_verify_nonce(
            sanitize_text_field(wp_unslash($_POST['fresh_training_nonce'])),
            'fresh_training_save'
        )
    ) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (
        !isset($_POST['post_type']) ||
        $_POST['post_type'] !== 'training'
    ) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $fields = [
        'training_start_date',
        'training_end_date',
        'training_duration',
        'training_venue',
        'training_curriculum',
        'training_requirements',
        'training_facilities',
        'training_steps',
    ];

    foreach ($fields as $field) {

        if (!isset($_POST[$field])) {
            continue;
        }

        $value = wp_unslash($_POST[$field]);

        if (in_array($field, [
            'training_curriculum',
            'training_requirements',
            'training_facilities',
            'training_steps',
        ], true)) {

            $value = sanitize_textarea_field($value);

        } elseif (in_array($field, [
            'training_start_date',
            'training_end_date',
        ], true)) {

            $value = sanitize_text_field($value);

            if (
                $value !== '' &&
                !preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)
            ) {
                continue;
            }

        } else {

            $value = sanitize_text_field($value);

        }

        update_post_meta(
            $post_id,
            $field,
            $value
        );

    }

}

add_action('save_post_training', 'fresh_training_save_meta');
