<?php

$state = get_query_var('fresh_registration_state');
$programs = $state['programs'];
$selected_program = $programs[(int) $state['values']['training_id']] ?? null;
$fields = fresh_consultant_registration_fields();
$contact_url = function_exists('fresh_consultant_company_url') ? fresh_consultant_company_url('kontak') : home_url('/#kontak');
$steps = [
    1 => ['Pilih pelatihan', 'Pelatihan'],
    2 => ['Kontak pendaftar', 'Kontak'],
    3 => ['Tinjau pendaftaran', 'Tinjau'],
];
$control_options = [
    'participants' => ['type' => 'text', 'placeholder' => 'Misalnya 10'],
    'company'      => ['type' => 'text', 'autocomplete' => 'organization'],
    'name'         => ['type' => 'text', 'autocomplete' => 'name'],
    'email'        => ['type' => 'email', 'placeholder' => 'nama@perusahaan.com', 'autocomplete' => 'email'],
    'phone'        => ['type' => 'tel', 'placeholder' => '0812 3456 7890', 'autocomplete' => 'tel'],
];

get_header();
?>

<main id="main-content" class="registration-page" tabindex="-1">
    <header class="registration-heading mx-auto max-w-7xl">
        <a class="registration-breadcrumb" href="<?php echo esc_url(home_url('/#pelatihan')); ?>">
            <?php fresh_consultant_icon('arrow-left'); ?>
            Kembali ke katalog
        </a>
        <h1>Pendaftaran Pelatihan</h1>
        <p>Pilih program, lengkapi kontak, lalu periksa pengajuan Anda.</p>
    </header>

    <div class="registration-layout mx-auto max-w-7xl">
        <div class="registration-card">
            <?php if ($state['confirmation'] !== '') : ?>
                <div class="registration-success" role="status">
                    <h2 class="registration-accepted"><?php fresh_consultant_icon('circle-check'); ?> Pendaftaran diterima</h2>
                    <p>Tim kami akan meninjau pengajuan Anda. Simpan nomor referensi ini untuk tindak lanjut.</p>

                    <div class="registration-reference">
                        <div>Nomor referensi <strong data-registration-reference><?php echo esc_html($state['confirmation']); ?></strong></div>
                        <button class="registration-secondary" type="button" data-registration-copy hidden>
                            <?php fresh_consultant_icon('copy'); ?>
                            Salin
                        </button>
                    </div>
                </div>
                <div class="registration-notice site-notice" role="status" data-tone="info" data-registration-copy-status hidden></div>
                <a class="registration-primary" href="<?php echo esc_url(home_url('/#pelatihan')); ?>">Kembali ke katalog</a>
            <?php elseif ($programs === []) : ?>
                <div class="registration-notice site-notice" data-tone="info">
                    <?php fresh_consultant_icon('info'); ?>
                    <div>
                        <h2 class="site-notice-title">Belum ada program untuk didaftarkan</h2>
                        <p class="site-notice-body">Hubungi tim kami untuk menanyakan program atau jadwal berikutnya.</p>
                    </div>
                </div>
                <a class="registration-primary" href="<?php echo esc_url($contact_url); ?>">Hubungi kami</a>
            <?php else : ?>
                <form
                    action="<?php echo esc_url(fresh_consultant_registration_url()); ?>"
                    method="post"
                    data-registration-form
                    data-registration-initial-step="<?php echo esc_attr($state['step']); ?>"
                >
                    <?php wp_nonce_field($state['nonce_action'], 'registration_nonce', false); ?>
                    <input type="hidden" name="registration_action" value="submit">
                    <input type="hidden" name="registration_request" value="<?php echo esc_attr($state['request']); ?>">

                    <ol class="registration-progress" aria-label="Tahapan pendaftaran" data-registration-progress hidden>
                        <?php foreach ($steps as $number => [$heading, $short_label]) : ?>
                            <li data-registration-indicator="<?php echo esc_attr($number); ?>">
                                <span class="registration-step-number"><?php echo esc_html($number); ?></span>
                                <span><?php echo esc_html($short_label); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ol>

                    <div
                        class="registration-notice site-notice"
                        role="<?php echo $state['notice_tone'] === 'info' ? 'status' : 'alert'; ?>"
                        data-tone="<?php echo esc_attr($state['notice_tone']); ?>"
                        tabindex="-1"
                        data-registration-notice
                        <?php if ($state['notice'] === '') : ?>hidden<?php endif; ?>
                    >
                        <?php fresh_consultant_icon('info', 'site-notice-info'); ?>
                        <?php fresh_consultant_icon('circle-alert', 'site-notice-error'); ?>
                        <div>
                            <p class="site-notice-title" data-registration-notice-title><?php echo $state['notice_tone'] === 'info' ? 'Pilih program' : 'Pendaftaran perlu diperiksa'; ?></p>
                            <p class="site-notice-body" data-registration-notice-message><?php echo esc_html($state['notice']); ?></p>
                        </div>
                    </div>

                    <?php foreach ($steps as $number => [$heading]) : ?>
                        <section class="registration-step" data-registration-step="<?php echo esc_attr($number); ?>" aria-labelledby="registration-heading-<?php echo esc_attr($number); ?>">
                            <h2 id="registration-heading-<?php echo esc_attr($number); ?>" tabindex="-1"><?php echo esc_html($heading); ?></h2>

                            <?php if ($number === 3) : ?>
                                <p class="registration-review-hint">Pastikan program, jumlah peserta, dan kontak sudah sesuai sebelum mengirim.</p>
                                <dl class="registration-review" data-registration-review hidden>
                                    <?php foreach ($fields as $key => $field) : ?>
                                        <div<?php if ($key === 'training_id' || $key === 'message') : ?> class="registration-field-wide"<?php endif; ?>>
                                            <dt><?php echo esc_html($field['label']); ?></dt>
                                            <dd data-registration-value="<?php echo esc_attr($key); ?>"></dd>
                                        </div>
                                    <?php endforeach; ?>
                                </dl>
                            <?php else : ?>
                                <div class="registration-fields">
                                    <?php foreach ($fields as $key => $field) : ?>
                                        <?php
                                        if ($field['step'] !== $number) {
                                            continue;
                                        }

                                        $id = 'registration-' . $key;
                                        $error = $state['errors'][$key] ?? '';
                                        $full_width = in_array($key, ['training_id', 'name', 'message'], true);
                                        ?>
                                        <div class="registration-field<?php echo $full_width ? ' registration-field-wide' : ''; ?>">
                                            <label for="<?php echo esc_attr($id); ?>">
                                                <?php echo esc_html($field['label']); ?>
                                                <?php if (empty($field['required'])) : ?><span class="registration-optional">Opsional</span><?php endif; ?>
                                            </label>

                                            <?php if ($key === 'training_id') : ?>
                                                <select
                                                    id="<?php echo esc_attr($id); ?>"
                                                    name="training_id"
                                                    required
                                                    <?php if ($error !== '') : ?>aria-invalid="true" aria-describedby="<?php echo esc_attr($id . '-error'); ?>"<?php endif; ?>
                                                >
                                                    <option value="">Pilih program</option>
                                                    <?php foreach ($programs as $program_id => $program) : ?>
                                                        <option value="<?php echo esc_attr($program_id); ?>" <?php selected($state['values'][$key], $program_id); ?>>
                                                            <?php echo esc_html($program); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            <?php elseif ($key === 'message') : ?>
                                                <textarea
                                                    id="<?php echo esc_attr($id); ?>"
                                                    name="message"
                                                    rows="3"
                                                    placeholder="Kebutuhan khusus atau pertanyaan"
                                                    maxlength="<?php echo esc_attr($field['max']); ?>"
                                                    <?php if ($error !== '') : ?>aria-invalid="true" aria-describedby="<?php echo esc_attr($id . '-error'); ?>"<?php endif; ?>
                                                ><?php echo esc_textarea($state['values'][$key]); ?></textarea>
                                            <?php else : ?>
                                                <?php $control = $control_options[$key]; ?>
                                                <input
                                                    id="<?php echo esc_attr($id); ?>"
                                                    name="<?php echo esc_attr($key); ?>"
                                                    type="<?php echo esc_attr($control['type']); ?>"
                                                    value="<?php echo esc_attr($state['values'][$key]); ?>"
                                                    <?php if (isset($control['placeholder'])) : ?>placeholder="<?php echo esc_attr($control['placeholder']); ?>"<?php endif; ?>
                                                    <?php if (isset($field['max'])) : ?>maxlength="<?php echo esc_attr($field['max']); ?>"<?php endif; ?>
                                                    <?php if (isset($control['autocomplete'])) : ?>autocomplete="<?php echo esc_attr($control['autocomplete']); ?>"<?php endif; ?>
                                                    required
                                                    <?php if ($key === 'participants') : ?>inputmode="numeric" pattern="[1-9][0-9]*"<?php endif; ?>
                                                    <?php if ($error !== '') : ?>aria-invalid="true" aria-describedby="<?php echo esc_attr($id . '-error'); ?>"<?php endif; ?>
                                                >
                                            <?php endif; ?>

                                            <p class="registration-field-error" id="<?php echo esc_attr($id . '-error'); ?>" <?php if ($error === '') : ?>hidden<?php endif; ?>><?php echo esc_html($error); ?></p>
                                            <?php if ($key === 'training_id') : ?>
                                                <p class="registration-selected-training" aria-live="polite" data-registration-selected <?php if (!$selected_program) : ?>hidden<?php endif; ?>><?php echo esc_html($selected_program ?? ''); ?></p>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </section>
                    <?php endforeach; ?>

                    <div class="registration-actions">
                        <button type="button" class="registration-secondary" data-registration-back hidden>
                            <?php fresh_consultant_icon('arrow-left'); ?>
                            Kembali
                        </button>
                        <button type="button" class="registration-primary" data-registration-next hidden>
                            Lanjutkan
                            <?php fresh_consultant_icon('arrow-right'); ?>
                        </button>
                        <button type="submit" class="registration-primary" data-registration-submit>Kirim pendaftaran</button>
                    </div>
                    <p class="registration-send-status" role="status" data-registration-send-status hidden>Pengajuan Anda sedang disimpan.</p>
                </form>
            <?php endif; ?>
        </div>

        <aside class="registration-aside" aria-label="Bantuan pendaftaran">
            <img src="<?php echo esc_url(get_theme_file_uri('/assets/images/hero-workers.png')); ?>" alt="" width="1774" height="887">
            <div class="registration-assistance">
                <h2>Butuh bantuan?</h2>
                <p>Tim Fresh Consultant dapat membantu memilih program dan menjawab pertanyaan jadwal.</p>
                <a href="<?php echo esc_url($contact_url); ?>">Kontak tim pelatihan</a>
            </div>
        </aside>
    </div>
</main>

<?php get_footer(); ?>
