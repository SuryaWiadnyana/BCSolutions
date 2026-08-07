<?php
/**
 * Bali Cabin Landing — ACF Field Groups
 *
 * Registrasi field group ACF untuk template NEW-bali-cabin-landing.php
 * Semua field memakai prefix `bc_` agar konsisten antar section.
 *
 * Cara pakai: include file ini di functions.php theme:
 *   require_once get_template_directory() . '/bali-cabin-acf-fields.php';
 *
 * Atau upload ke wp-content/plugins/ sebagai plugin terpisah.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'acf_add_local_field_group' ) ) {
    return;
}

// ─────────────────────────────────────────────────────────────────────────────
// 1. HERO SECTION — Split Reality
// ─────────────────────────────────────────────────────────────────────────────
acf_add_local_field_group( array(
    'key'      => 'group_bc_hero',
    'title'    => 'BC — Hero Section',
    'fields'   => array(
        array(
            'key'           => 'field_bc_hero_bg_image',
            'label'         => 'Background Image (Panel Kiri)',
            'name'          => 'bc_hero_bg_image',
            'type'          => 'image',
            'return_format' => 'array',
            'preview_size'  => 'thumbnail',
            'instructions'  => 'Gambar hero panel kiri. Akan dioverlay gradien hijau gelap.',
        ),
        array(
            'key'           => 'field_bc_hero_headline_line1',
            'label'         => 'Headline Baris 1',
            'name'          => 'bc_hero_headline_line1',
            'type'          => 'text',
            'default_value' => 'Beautiful stays.',
        ),
        array(
            'key'           => 'field_bc_hero_headline_line2',
            'label'         => 'Headline Baris 2',
            'name'          => 'bc_hero_headline_line2',
            'type'          => 'text',
            'default_value' => 'Smarter numbers.',
        ),
        array(
            'key'           => 'field_bc_hero_description',
            'label'         => 'Deskripsi',
            'name'          => 'bc_hero_description',
            'type'          => 'textarea',
            'default_value' => 'Hospitality yang santai di permukaan, presisi di baliknya. Setiap cabin, setiap rupiah, terlacak.',
        ),
        array(
            'key'           => 'field_bc_hero_description_bold',
            'label'         => 'Teks Tebal di Akhir Deskripsi',
            'name'          => 'bc_hero_description_bold',
            'type'          => 'text',
            'default_value' => 'Smart Solution, Better Growth.',
        ),
        array(
            'key'           => 'field_bc_hero_dashboard_label',
            'label'         => 'Label Header Dashboard',
            'name'          => 'bc_hero_dashboard_label',
            'type'          => 'text',
            'default_value' => 'LIVE PERFORMANCE',
        ),
        array(
            'key'          => 'field_bc_hero_stats',
            'label'        => 'Dashboard Stat Cards',
            'name'         => 'bc_hero_stats',
            'type'         => 'repeater',
            'layout'       => 'table',
            'button_label' => 'Tambah Stat Card',
            'sub_fields'   => array(
                array(
                    'key'   => 'field_bc_hero_stat_label',
                    'label' => 'Label',
                    'name'  => 'label',
                    'type'  => 'text',
                ),
                array(
                    'key'   => 'field_bc_hero_stat_prefix',
                    'label' => 'Prefix (misal: Rp)',
                    'name'  => 'prefix',
                    'type'  => 'text',
                ),
                array(
                    'key'   => 'field_bc_hero_stat_value',
                    'label' => 'Nilai Angka',
                    'name'  => 'value',
                    'type'  => 'number',
                ),
                array(
                    'key'   => 'field_bc_hero_stat_suffix',
                    'label' => 'Suffix (misal: %, K)',
                    'name'  => 'suffix',
                    'type'  => 'text',
                ),
                array(
                    'key'   => 'field_bc_hero_stat_trend',
                    'label' => 'Trend Text (misal: ↑ 4.2%)',
                    'name'  => 'trend',
                    'type'  => 'text',
                ),
                array(
                    'key'           => 'field_bc_hero_stat_full_width',
                    'label'         => 'Full Width Card',
                    'name'          => 'full_width',
                    'type'          => 'true_false',
                    'ui'            => 1,
                    'default_value' => 0,
                ),
                array(
                    'key'           => 'field_bc_hero_stat_highlight',
                    'label'         => 'Highlight (warna accent)',
                    'name'          => 'highlight',
                    'type'          => 'true_false',
                    'ui'            => 1,
                    'default_value' => 0,
                ),
            ),
        ),
    ),
    'location' => array(
        array(
            array(
                'param'    => 'page_template',
                'operator' => '==',
                'value'    => 'NEW-bali-cabin-landing.php',
            ),
        ),
    ),
) );

// ─────────────────────────────────────────────────────────────────────────────
// 2. STATS TICKER
// ─────────────────────────────────────────────────────────────────────────────
acf_add_local_field_group( array(
    'key'      => 'group_bc_stats',
    'title'    => 'BC — Stats Ticker',
    'fields'   => array(
        array(
            'key'          => 'field_bc_stats_ticker',
            'label'        => 'Daftar Statistik',
            'name'         => 'bc_stats_ticker',
            'type'         => 'repeater',
            'layout'       => 'table',
            'button_label' => 'Tambah Statistik',
            'sub_fields'   => array(
                array(
                    'key'   => 'field_bc_stat_prefix',
                    'label' => 'Prefix (misal: Rp)',
                    'name'  => 'prefix',
                    'type'  => 'text',
                ),
                array(
                    'key'   => 'field_bc_stat_number',
                    'label' => 'Angka Target',
                    'name'  => 'number',
                    'type'  => 'text',
                    'instructions' => 'Untuk desimal gunakan titik, misal: 4.2',
                ),
                array(
                    'key'   => 'field_bc_stat_suffix',
                    'label' => 'Suffix (misal: M+, %, +)',
                    'name'  => 'suffix',
                    'type'  => 'text',
                ),
                array(
                    'key'           => 'field_bc_stat_is_float',
                    'label'         => 'Angka Desimal?',
                    'name'          => 'is_float',
                    'type'          => 'true_false',
                    'ui'            => 1,
                    'default_value' => 0,
                ),
                array(
                    'key'   => 'field_bc_stat_label',
                    'label' => 'Label',
                    'name'  => 'label',
                    'type'  => 'text',
                ),
            ),
        ),
    ),
    'location' => array(
        array(
            array(
                'param'    => 'page_template',
                'operator' => '==',
                'value'    => 'NEW-bali-cabin-landing.php',
            ),
        ),
    ),
) );

// ─────────────────────────────────────────────────────────────────────────────
// 3. HOW IT WORKS — Timeline Narrative
// ─────────────────────────────────────────────────────────────────────────────
acf_add_local_field_group( array(
    'key'      => 'group_bc_hiw',
    'title'    => 'BC — How It Works (Timeline)',
    'fields'   => array(
        array(
            'key'           => 'field_bc_hiw_title',
            'label'         => 'Judul Section',
            'name'          => 'bc_hiw_title',
            'type'          => 'text',
            'default_value' => 'From Booking to Bottom Line',
        ),
        array(
            'key'           => 'field_bc_hiw_description',
            'label'         => 'Deskripsi Section',
            'name'          => 'bc_hiw_description',
            'type'          => 'textarea',
            'default_value' => 'Bagaimana ekosistem kami bekerja secara otomatis di belakang layar.',
        ),
        array(
            'key'          => 'field_bc_hiw_steps',
            'label'        => 'Daftar Langkah (Timeline)',
            'name'         => 'bc_hiw_steps',
            'type'         => 'repeater',
            'layout'       => 'block',
            'button_label' => 'Tambah Langkah',
            'sub_fields'   => array(
                array(
                    'key'   => 'field_bc_hiw_step_title',
                    'label' => 'Judul Langkah',
                    'name'  => 'title',
                    'type'  => 'text',
                ),
                array(
                    'key'   => 'field_bc_hiw_step_description',
                    'label' => 'Deskripsi Langkah',
                    'name'  => 'description',
                    'type'  => 'textarea',
                ),
            ),
        ),
    ),
    'location' => array(
        array(
            array(
                'param'    => 'page_template',
                'operator' => '==',
                'value'    => 'NEW-bali-cabin-landing.php',
            ),
        ),
    ),
) );

// ─────────────────────────────────────────────────────────────────────────────
// 4. SERVICES — 4 Kartu Flip
// ─────────────────────────────────────────────────────────────────────────────
acf_add_local_field_group( array(
    'key'      => 'group_bc_services',
    'title'    => 'BC — Layanan Utama',
    'fields'   => array(
        array(
            'key'           => 'field_bc_services_title',
            'label'         => 'Judul Section',
            'name'          => 'bc_services_title',
            'type'          => 'text',
            'default_value' => 'Layanan Utama Kami',
        ),
        array(
            'key'           => 'field_bc_services_description',
            'label'         => 'Deskripsi Section',
            'name'          => 'bc_services_description',
            'type'          => 'textarea',
            'default_value' => 'Solusi komprehensif untuk mengoptimalkan properti Anda dari segala sisi.',
        ),
        array(
            'key'          => 'field_bc_services_list',
            'label'        => 'Daftar Layanan',
            'name'         => 'bc_services_list',
            'type'         => 'repeater',
            'layout'       => 'block',
            'button_label' => 'Tambah Layanan',
            'sub_fields'   => array(
                array(
                    'key'           => 'field_bc_service_icon',
                    'label'         => 'Ikon (SVG/PNG)',
                    'name'          => 'icon_image',
                    'type'          => 'image',
                    'return_format' => 'array',
                    'preview_size'  => 'medium',
                    'instructions'  => 'Upload ikon SVG/PNG. Tampil di sisi depan kartu.',
                ),
                array(
                    'key'   => 'field_bc_service_title',
                    'label' => 'Judul Layanan',
                    'name'  => 'title',
                    'type'  => 'text',
                ),
                array(
                    'key'   => 'field_bc_service_description',
                    'label' => 'Deskripsi Layanan',
                    'name'  => 'description',
                    'type'  => 'textarea',
                ),
            ),
        ),
    ),
    'location' => array(
        array(
            array(
                'param'    => 'page_template',
                'operator' => '==',
                'value'    => 'NEW-bali-cabin-landing.php',
            ),
        ),
    ),
) );

// ─────────────────────────────────────────────────────────────────────────────
// 5. WHY US — Badge Keunggulan
// ─────────────────────────────────────────────────────────────────────────────
acf_add_local_field_group( array(
    'key'      => 'group_bc_why',
    'title'    => 'BC — Why Bali Cabin',
    'fields'   => array(
        array(
            'key'           => 'field_bc_why_title',
            'label'         => 'Judul Section',
            'name'          => 'bc_why_title',
            'type'          => 'text',
            'default_value' => 'Why Bali Cabin?',
        ),
        array(
            'key'           => 'field_bc_why_description',
            'label'         => 'Deskripsi Section',
            'name'          => 'bc_why_description',
            'type'          => 'textarea',
            'default_value' => 'Alasan mengapa 25+ properti mempercayakan operasional dan pertumbuhan revenue mereka kepada kami.',
        ),
        array(
            'key'          => 'field_bc_why_badges',
            'label'        => 'Daftar Badge',
            'name'         => 'bc_why_badges',
            'type'         => 'repeater',
            'layout'       => 'table',
            'button_label' => 'Tambah Badge',
            'sub_fields'   => array(
                array(
                    'key'   => 'field_bc_why_badge_text',
                    'label' => 'Teks Badge',
                    'name'  => 'badge_text',
                    'type'  => 'text',
                ),
            ),
        ),
    ),
    'location' => array(
        array(
            array(
                'param'    => 'page_template',
                'operator' => '==',
                'value'    => 'NEW-bali-cabin-landing.php',
            ),
        ),
    ),
) );

// ─────────────────────────────────────────────────────────────────────────────
// 6. PORTFOLIO — Sticky Horizontal Gallery Cards
// ─────────────────────────────────────────────────────────────────────────────
acf_add_local_field_group( array(
    'key'      => 'group_bc_portfolio',
    'title'    => 'BC — Portfolio Gallery',
    'fields'   => array(
        array(
            'key'           => 'field_bc_portfolio_title',
            'label'         => 'Judul Section',
            'name'          => 'bc_portfolio_title',
            'type'          => 'text',
            'default_value' => 'Bukan Klaim, Tapi Bukti',
        ),
        array(
            'key'           => 'field_bc_portfolio_description',
            'label'         => 'Deskripsi Section',
            'name'          => 'bc_portfolio_description',
            'type'          => 'textarea',
            'default_value' => 'Scroll untuk melihat hasil nyata dari sistem yang telah beroperasi.',
        ),
        array(
            'key'           => 'field_bc_portfolio_hint_desktop',
            'label'         => 'Scroll Hint (Desktop)',
            'name'          => 'bc_portfolio_hint_desktop',
            'type'          => 'text',
            'default_value' => '— Scroll ke bawah untuk menelusuri —',
        ),
        array(
            'key'           => 'field_bc_portfolio_hint_mobile',
            'label'         => 'Scroll Hint (Mobile)',
            'name'          => 'bc_portfolio_hint_mobile',
            'type'          => 'text',
            'default_value' => '— Geser untuk menelusuri —',
        ),
        array(
            'key'          => 'field_bc_portfolio_cards',
            'label'        => 'Daftar Properti Portfolio',
            'name'         => 'bc_portfolio_cards',
            'type'         => 'repeater',
            'layout'       => 'block',
            'button_label' => 'Tambah Properti',
            'sub_fields'   => array(
                array(
                    'key'           => 'field_bc_portfolio_image',
                    'label'         => 'Foto Properti',
                    'name'          => 'image',
                    'type'          => 'image',
                    'return_format' => 'array',
                    'preview_size'  => 'medium',
                    'instructions'  => 'Ukuran ideal: 800×1100px (potrait).',
                ),
                array(
                    'key'   => 'field_bc_portfolio_title',
                    'label' => 'Nama Properti',
                    'name'  => 'title',
                    'type'  => 'text',
                ),
                array(
                    'key'   => 'field_bc_portfolio_stat1_label',
                    'label' => 'Stat 1 — Label',
                    'name'  => 'stat1_label',
                    'type'  => 'text',
                    'default_value' => 'Occupancy',
                ),
                array(
                    'key'   => 'field_bc_portfolio_stat1_value',
                    'label' => 'Stat 1 — Nilai',
                    'name'  => 'stat1_value',
                    'type'  => 'text',
                    'default_value' => '89%',
                ),
                array(
                    'key'   => 'field_bc_portfolio_stat2_label',
                    'label' => 'Stat 2 — Label',
                    'name'  => 'stat2_label',
                    'type'  => 'text',
                    'default_value' => 'Margin',
                ),
                array(
                    'key'   => 'field_bc_portfolio_stat2_value',
                    'label' => 'Stat 2 — Nilai',
                    'name'  => 'stat2_value',
                    'type'  => 'text',
                    'default_value' => '42%',
                ),
            ),
        ),
    ),
    'location' => array(
        array(
            array(
                'param'    => 'page_template',
                'operator' => '==',
                'value'    => 'NEW-bali-cabin-landing.php',
            ),
        ),
    ),
) );

// ─────────────────────────────────────────────────────────────────────────────
// 7. CALCULATOR — Revenue Calculator
// ─────────────────────────────────────────────────────────────────────────────
acf_add_local_field_group( array(
    'key'      => 'group_bc_calc',
    'title'    => 'BC — Revenue Calculator',
    'fields'   => array(
        array(
            'key'           => 'field_bc_calc_title',
            'label'         => 'Judul',
            'name'          => 'bc_calc_title',
            'type'          => 'text',
            'default_value' => 'Berapa revenue yang Anda lewatkan?',
        ),
        array(
            'key'           => 'field_bc_calc_description',
            'label'         => 'Deskripsi',
            'name'          => 'bc_calc_description',
            'type'          => 'textarea',
            'default_value' => 'Hitung potensi properti Anda jika dikelola dengan disiplin data Bali Cabin.',
        ),
        array(
            'key'           => 'field_bc_calc_rooms_label',
            'label'         => 'Label Slider Kamar',
            'name'          => 'bc_calc_rooms_label',
            'type'          => 'text',
            'default_value' => 'Jumlah Kamar / Unit',
        ),
        array(
            'key'           => 'field_bc_calc_rooms_min',
            'label'         => 'Minimum Kamar',
            'name'          => 'bc_calc_rooms_min',
            'type'          => 'number',
            'default_value' => 1,
            'min'           => 1,
        ),
        array(
            'key'           => 'field_bc_calc_rooms_max',
            'label'         => 'Maksimum Kamar',
            'name'          => 'bc_calc_rooms_max',
            'type'          => 'number',
            'default_value' => 50,
            'min'           => 2,
        ),
        array(
            'key'           => 'field_bc_calc_rooms_default',
            'label'         => 'Default Kamar',
            'name'          => 'bc_calc_rooms_default',
            'type'          => 'number',
            'default_value' => 5,
            'min'           => 1,
        ),
        array(
            'key'           => 'field_bc_calc_adr_label',
            'label'         => 'Label Slider Harga per Malam',
            'name'          => 'bc_calc_adr_label',
            'type'          => 'text',
            'default_value' => 'Estimasi Harga per Malam (Rp)',
        ),
        array(
            'key'           => 'field_bc_calc_adr_min',
            'label'         => 'Minimum ADR (Rp)',
            'name'          => 'bc_calc_adr_min',
            'type'          => 'number',
            'default_value' => 500000,
            'min'           => 100000,
            'step'          => 100000,
        ),
        array(
            'key'           => 'field_bc_calc_adr_max',
            'label'         => 'Maksimum ADR (Rp)',
            'name'          => 'bc_calc_adr_max',
            'type'          => 'number',
            'default_value' => 10000000,
            'min'           => 500000,
            'step'          => 100000,
        ),
        array(
            'key'           => 'field_bc_calc_adr_step',
            'label'         => 'Step ADR (Rp)',
            'name'          => 'bc_calc_adr_step',
            'type'          => 'number',
            'default_value' => 100000,
            'min'           => 10000,
        ),
        array(
            'key'           => 'field_bc_calc_adr_default',
            'label'         => 'Default ADR (Rp)',
            'name'          => 'bc_calc_adr_default',
            'type'          => 'number',
            'default_value' => 1500000,
            'min'           => 100000,
            'step'          => 100000,
        ),
        array(
            'key'           => 'field_bc_calc_occupancy',
            'label'         => 'Asumsi Occupancy (%)',
            'name'          => 'bc_calc_occupancy',
            'type'          => 'number',
            'default_value' => 90,
            'min'           => 1,
            'max'           => 100,
            'instructions'  => 'Persentase occupancy yang diasumsikan. Default: 90%',
        ),
        array(
            'key'           => 'field_bc_calc_result_label',
            'label'         => 'Label Hasil Kalkulasi',
            'name'          => 'bc_calc_result_label',
            'type'          => 'text',
            'default_value' => 'Potensi Revenue Bulanan',
        ),
        array(
            'key'           => 'field_bc_calc_result_note',
            'label'         => 'Catatan Hasil',
            'name'          => 'bc_calc_result_note',
            'type'          => 'text',
            'default_value' => '*Asumsi rata-rata 90% occupancy dengan optimasi kami.',
        ),
        array(
            'key'           => 'field_bc_calc_btn_text',
            'label'         => 'Teks Tombol',
            'name'          => 'bc_calc_btn_text',
            'type'          => 'text',
            'default_value' => 'Pelajari Sistem Kami',
        ),
        array(
            'key'           => 'field_bc_calc_btn_url',
            'label'         => 'URL Tombol',
            'name'          => 'bc_calc_btn_url',
            'type'          => 'url',
            'default_value' => '#',
        ),
    ),
    'location' => array(
        array(
            array(
                'param'    => 'page_template',
                'operator' => '==',
                'value'    => 'NEW-bali-cabin-landing.php',
            ),
        ),
    ),
) );

// ─────────────────────────────────────────────────────────────────────────────
// 8. GLOBAL SETTINGS (option page)
// ─────────────────────────────────────────────────────────────────────────────
if ( function_exists( 'acf_add_options_page' ) ) {
    acf_add_options_page( array(
        'page_title' => 'Bali Cabin Settings',
        'menu_title' => 'BC Settings',
        'menu_slug'  => 'bc-settings',
        'capability' => 'edit_posts',
        'icon_url'   => 'dashicons-admin-settings',
        'position'   => 58,
    ) );
}

acf_add_local_field_group( array(
    'key'      => 'group_bc_global',
    'title'    => 'BC — Global Settings',
    'fields'   => array(
        array(
            'key'           => 'field_bc_global_whatsapp',
            'label'         => 'Nomor WhatsApp (CTA)',
            'name'          => 'bc_global_whatsapp',
            'type'          => 'text',
            'instructions'  => 'Format: 6281234567890 (tanpa +, tanpa spasi)',
            'placeholder'   => '6281234567890',
        ),
    ),
    'location' => array(
        array(
            array(
                'param'    => 'options_page',
                'operator' => '==',
                'value'    => 'bc-settings',
            ),
        ),
    ),
) );