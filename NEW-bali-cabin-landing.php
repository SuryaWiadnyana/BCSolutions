<?php
/*
Template Name: Bali Cabin Landing (ACF)
Description: Landing page Bali Cabin — Revenue-Based Hospitality Management.
             Menggunakan ACF (Advanced Custom Fields) untuk semua konten dinamis.
             Referensi pola: NEW-our-products-template.php
*/

get_header();

// ─────────────────────────────────────────────────────────────────────────────
// ENQUEUE ASSETS
// ─────────────────────────────────────────────────────────────────────────────
// Google Fonts: Inter + Roboto Mono (sesuai bali-cabin/index.html)
wp_enqueue_style(
    'bali-cabin-google-fonts',
    'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Roboto+Mono:wght@400;500;700&display=swap',
    array(),
    null
);

// Theme stylesheet — pastikan bali-cabin/style.css (atau turunannya) sudah
// dimasukkan ke theme. Jika file style.css ini adalah theme style utama,
// WordPress sudah otomatis memuatnya via wp_head().
wp_enqueue_style(
    'bali-cabin-landing-style',
    get_stylesheet_directory_uri() . '/style.css',
    array(),
    '1.0.0'
);

// Typing animation CSS (hero headline) — dari codepen/css/typing.css
wp_enqueue_style(
    'bali-cabin-landing-typing-style',
    get_stylesheet_directory_uri() . '/codepen/css/typing.css',
    array(),
    '1.0.0'
);

// Main JS: scroll reveal, counter, calculator, services slider
wp_enqueue_script(
    'bali-cabin-landing-script',
    get_stylesheet_directory_uri() . '/script.js',
    array(),
    '1.0.0',
    true
);

// Typing animation JS (hero headline) — dari codepen/js/typing.js
wp_enqueue_script(
    'bali-cabin-landing-typing-script',
    get_stylesheet_directory_uri() . '/codepen/js/typing.js',
    array(),
    '1.0.0',
    true
);

// Portfolio Scroll JS: sticky horizontal gallery + hover tilt
wp_enqueue_script(
    'bali-cabin-landing-portfolio-scroll',
    get_stylesheet_directory_uri() . '/portfolio-scroll.js',
    array(),
    '1.0.0',
    true
);

// ─────────────────────────────────────────────────────────────────────────────
// ACF VARIABLES — Semua data ditarik ke array terlebih dahulu (pola referensi:
// $regions, $p_categories, $amenities_list, $map_properties, $amenity_icons)
// ─────────────────────────────────────────────────────────────────────────────
$page_id = get_the_ID();

// ── Default values (fallback jika ACF kosong) ────────────────────────────────
$defaults = array(
    // Hero
    'hero_line1'              => 'Beautiful stays.',
    'hero_line2'              => 'Smarter numbers.',
    'hero_description'        => 'Hospitality yang santai di permukaan, presisi di baliknya. Setiap cabin, setiap rupiah, terlacak.',
    'hero_description_bold'   => 'Smart Solution, Better Growth.',
    'hero_dashboard_label'    => 'LIVE PERFORMANCE',
    // Stats
    'stats_section_label'     => '',
    // How It Works
    'hiw_title'               => 'From Booking to Bottom Line',
    'hiw_description'         => 'Bagaimana ekosistem kami bekerja secara otomatis di belakang layar.',
    // Services
    'services_title'          => 'Layanan Utama Kami',
    'services_description'    => 'Solusi komprehensif untuk mengoptimalkan properti Anda dari segala sisi.',
    // Why Us
    'why_title'               => 'Why Bali Cabin?',
    'why_description'         => 'Alasan mengapa 25+ properti mempercayakan operasional dan pertumbuhan revenue mereka kepada kami.',
    // Portfolio
    'portfolio_title'         => 'Bukan Klaim, Tapi Bukti',
    'portfolio_description'   => 'Scroll untuk melihat hasil nyata dari sistem yang telah beroperasi.',
    'portfolio_hint_desktop'  => '— Scroll ke bawah untuk menelusuri —',
    'portfolio_hint_mobile'   => '— Geser untuk menelusuri —',
    // Calculator
    'calc_title'              => 'Berapa revenue yang Anda lewatkan?',
    'calc_description'        => 'Hitung potensi properti Anda jika dikelola dengan disiplin data Bali Cabin.',
    'calc_rooms_label'        => 'Jumlah Kamar / Unit',
    'calc_rooms_min'          => 1,
    'calc_rooms_max'          => 50,
    'calc_rooms_default'      => 5,
    'calc_adr_label'          => 'Estimasi Harga per Malam (Rp)',
    'calc_adr_min'            => 500000,
    'calc_adr_max'            => 10000000,
    'calc_adr_step'           => 100000,
    'calc_adr_default'        => 1500000,
    'calc_occupancy'          => 90,
    'calc_result_label'       => 'Potensi Revenue Bulanan',
    'calc_result_note'        => '*Asumsi rata-rata 90% occupancy dengan optimasi kami.',
    'calc_btn_text'           => 'Pelajari Sistem Kami',
    'calc_btn_url'            => '#',
);

// ── HERO SECTION ─────────────────────────────────────────────────────────────
$hero_bg     = get_field( 'bc_hero_bg_image', $page_id );
$hero_line1  = get_field( 'bc_hero_headline_line1', $page_id ) ?: $defaults['hero_line1'];
$hero_line2  = get_field( 'bc_hero_headline_line2', $page_id ) ?: $defaults['hero_line2'];
$hero_desc   = get_field( 'bc_hero_description', $page_id ) ?: $defaults['hero_description'];
$hero_bold   = get_field( 'bc_hero_description_bold', $page_id ) ?: $defaults['hero_description_bold'];
$hero_dlabel = get_field( 'bc_hero_dashboard_label', $page_id ) ?: $defaults['hero_dashboard_label'];

// Hero dashboard stats → array. Tiap item: label, prefix, value, suffix,
// trend, full_width, highlight. (Dev lead: setiap kartu punya properti lengkap)
$hero_stats = array();
if ( have_rows( 'bc_hero_stats', $page_id ) ) {
    while ( have_rows( 'bc_hero_stats', $page_id ) ) {
        the_row();
        $hero_stats[] = array(
            'label'      => get_sub_field( 'label' ) ?: '',
            'prefix'     => get_sub_field( 'prefix' ) ?: '',
            'value'      => get_sub_field( 'value' ) !== '' ? get_sub_field( 'value' ) : 0,
            'suffix'     => get_sub_field( 'suffix' ) ?: '',
            'trend'      => get_sub_field( 'trend' ) ?: '',
            'full_width' => get_sub_field( 'full_width' ) ? true : false,
            'highlight'  => get_sub_field( 'highlight' ) ? true : false,
        );
    }
}

// ── STATS TICKER ─────────────────────────────────────────────────────────────
// Tiap item: prefix, number, suffix, is_float, label
$stat_ticker = array();
if ( have_rows( 'bc_stats_ticker', $page_id ) ) {
    while ( have_rows( 'bc_stats_ticker', $page_id ) ) {
        the_row();
        $stat_ticker[] = array(
            'prefix'   => get_sub_field( 'prefix' ) ?: '',
            'number'   => get_sub_field( 'number' ) ?: '0',
            'suffix'   => get_sub_field( 'suffix' ) ?: '',
            'is_float' => get_sub_field( 'is_float' ) ? true : false,
            'label'    => get_sub_field( 'label' ) ?: '',
        );
    }
}

// ── HOW IT WORKS (Timeline) ──────────────────────────────────────────────────
// Tiap item: title, description
$hiw_title   = get_field( 'bc_hiw_title', $page_id ) ?: $defaults['hiw_title'];
$hiw_desc    = get_field( 'bc_hiw_description', $page_id ) ?: $defaults['hiw_description'];
$hiw_steps   = array();
if ( have_rows( 'bc_hiw_steps', $page_id ) ) {
    while ( have_rows( 'bc_hiw_steps', $page_id ) ) {
        the_row();
        $hiw_steps[] = array(
            'title'       => get_sub_field( 'title' ) ?: '',
            'description' => get_sub_field( 'description' ) ?: '',
        );
    }
}

// ── SERVICES ─────────────────────────────────────────────────────────────────
// Tiap item: icon_image (array), title, description
$services_title   = get_field( 'bc_services_title', $page_id ) ?: $defaults['services_title'];
$services_desc    = get_field( 'bc_services_description', $page_id ) ?: $defaults['services_description'];
$services_list    = array();
if ( have_rows( 'bc_services_list', $page_id ) ) {
    while ( have_rows( 'bc_services_list', $page_id ) ) {
        the_row();
        $icon = get_sub_field( 'icon_image' );
        $services_list[] = array(
            'icon_url'    => ! empty( $icon['url'] ) ? $icon['url'] : '',
            'icon_alt'    => ! empty( $icon['alt'] ) ? $icon['alt'] : '',
            'title'       => get_sub_field( 'title' ) ?: '',
            'description' => get_sub_field( 'description' ) ?: '',
        );
    }
}

// ── WHY US ───────────────────────────────────────────────────────────────────
// Tiap item: badge_text
$why_title   = get_field( 'bc_why_title', $page_id ) ?: $defaults['why_title'];
$why_desc    = get_field( 'bc_why_description', $page_id ) ?: $defaults['why_description'];
$why_badges  = array();
if ( have_rows( 'bc_why_badges', $page_id ) ) {
    while ( have_rows( 'bc_why_badges', $page_id ) ) {
        the_row();
        $why_badges[] = array(
            'badge_text' => get_sub_field( 'badge_text' ) ?: '',
        );
    }
}

// ── PORTFOLIO ────────────────────────────────────────────────────────────────
// Tiap item: image (array), title, stat1_label, stat1_value, stat2_label, stat2_value
$portfolio_title        = get_field( 'bc_portfolio_title', $page_id ) ?: $defaults['portfolio_title'];
$portfolio_desc         = get_field( 'bc_portfolio_description', $page_id ) ?: $defaults['portfolio_description'];
$portfolio_hint_desktop = get_field( 'bc_portfolio_hint_desktop', $page_id ) ?: $defaults['portfolio_hint_desktop'];
$portfolio_hint_mobile  = get_field( 'bc_portfolio_hint_mobile', $page_id ) ?: $defaults['portfolio_hint_mobile'];
$portfolio_cards        = array();
if ( have_rows( 'bc_portfolio_cards', $page_id ) ) {
    while ( have_rows( 'bc_portfolio_cards', $page_id ) ) {
        the_row();
        $pimg = get_sub_field( 'image' );
        $portfolio_cards[] = array(
            'image_url'    => ! empty( $pimg['url'] ) ? $pimg['url'] : '',
            'image_alt'    => ! empty( $pimg['alt'] ) ? $pimg['alt'] : '',
            'title'        => get_sub_field( 'title' ) ?: '',
            'stat1_label'  => get_sub_field( 'stat1_label' ) ?: 'Occupancy',
            'stat1_value'  => get_sub_field( 'stat1_value' ) ?: '',
            'stat2_label'  => get_sub_field( 'stat2_label' ) ?: 'Margin',
            'stat2_value'  => get_sub_field( 'stat2_value' ) ?: '',
        );
    }
}

// ── CALCULATOR ───────────────────────────────────────────────────────────────
$calc_title        = get_field( 'bc_calc_title', $page_id ) ?: $defaults['calc_title'];
$calc_desc         = get_field( 'bc_calc_description', $page_id ) ?: $defaults['calc_description'];
$calc_rooms_label  = get_field( 'bc_calc_rooms_label', $page_id ) ?: $defaults['calc_rooms_label'];
$calc_rooms_min    = get_field( 'bc_calc_rooms_min', $page_id ) !== '' ? intval( get_field( 'bc_calc_rooms_min', $page_id ) ) : $defaults['calc_rooms_min'];
$calc_rooms_max    = get_field( 'bc_calc_rooms_max', $page_id ) !== '' ? intval( get_field( 'bc_calc_rooms_max', $page_id ) ) : $defaults['calc_rooms_max'];
$calc_rooms_default= get_field( 'bc_calc_rooms_default', $page_id ) !== '' ? intval( get_field( 'bc_calc_rooms_default', $page_id ) ) : $defaults['calc_rooms_default'];
$calc_adr_label    = get_field( 'bc_calc_adr_label', $page_id ) ?: $defaults['calc_adr_label'];
$calc_adr_min      = get_field( 'bc_calc_adr_min', $page_id ) !== '' ? intval( get_field( 'bc_calc_adr_min', $page_id ) ) : $defaults['calc_adr_min'];
$calc_adr_max      = get_field( 'bc_calc_adr_max', $page_id ) !== '' ? intval( get_field( 'bc_calc_adr_max', $page_id ) ) : $defaults['calc_adr_max'];
$calc_adr_step     = get_field( 'bc_calc_adr_step', $page_id ) !== '' ? intval( get_field( 'bc_calc_adr_step', $page_id ) ) : $defaults['calc_adr_step'];
$calc_adr_default  = get_field( 'bc_calc_adr_default', $page_id ) !== '' ? intval( get_field( 'bc_calc_adr_default', $page_id ) ) : $defaults['calc_adr_default'];
$calc_occupancy    = get_field( 'bc_calc_occupancy', $page_id ) !== '' ? floatval( get_field( 'bc_calc_occupancy', $page_id ) ) : $defaults['calc_occupancy'];
$calc_result_label = get_field( 'bc_calc_result_label', $page_id ) ?: $defaults['calc_result_label'];
$calc_result_note  = get_field( 'bc_calc_result_note', $page_id ) ?: $defaults['calc_result_note'];
$calc_btn_text     = get_field( 'bc_calc_btn_text', $page_id ) ?: $defaults['calc_btn_text'];
$calc_btn_url      = get_field( 'bc_calc_btn_url', $page_id ) ?: $defaults['calc_btn_url'];

// Hitung default revenue untuk output awal
$calc_occupancy_decimal = $calc_occupancy / 100;
$default_revenue        = number_format( round( $calc_rooms_default * $calc_adr_default * 30 * $calc_occupancy_decimal ) );

// ── GLOBAL SETTINGS (opsional) ───────────────────────────────────────────────
// Misal: WhatsApp CTA number, dsb.
$wa_number = get_field( 'bc_global_whatsapp', 'option' );
?>

<!-- ============================================================
     HERO SPLIT (Ide 1 — "Split Reality")
     ============================================================ -->
<header class="hero-split">
    <div class="hero-panel left-panel"
        <?php if ( ! empty( $hero_bg['url'] ) ) : ?>
            style="background: linear-gradient(rgba(17, 56, 43, 0.85), rgba(17, 56, 43, 0.95)), url('<?php echo esc_url( $hero_bg['url'] ); ?>') center/cover;"
        <?php else : ?>
            style="background: linear-gradient(rgba(17, 56, 43, 0.85), rgba(17, 56, 43, 0.95)), url('<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/referensi-design.webp') center/cover;"
        <?php endif; ?>
    >
        <div class="hero-content">
            <div class="type-js headline">
                <h1 class="text-js">
                    <span class="line-1"><?php echo esc_html( $hero_line1 ); ?></span><br />
                    <span class="line-2"><?php echo esc_html( $hero_line2 ); ?></span>
                </h1>
            </div>
            <p>
                <?php echo esc_html( $hero_desc ); ?>
                <?php if ( $hero_bold ) : ?>
                    <strong><?php echo esc_html( $hero_bold ); ?></strong>
                <?php endif; ?>
            </p>
        </div>
    </div>
    <div class="hero-panel right-panel">
        <div class="dashboard-preview">
            <div class="dashboard-header">
                <span><?php echo esc_html( $hero_dlabel ); ?></span>
                <span class="status-dot"></span>
            </div>
            <div class="dashboard-grid">
                <?php if ( ! empty( $hero_stats ) ) : ?>
                    <?php foreach ( $hero_stats as $stat ) : ?>
                        <?php
                        $card_classes = 'dash-card';
                        if ( ! empty( $stat['full_width'] ) ) $card_classes .= ' full-width';
                        $value_classes = 'dash-value';
                        if ( ! empty( $stat['highlight'] ) ) $value_classes .= ' highlight';
                        ?>
                        <div class="<?php echo esc_attr( $card_classes ); ?>">
                            <span class="dash-label"><?php echo esc_html( $stat['label'] ); ?></span>
                            <div class="<?php echo esc_attr( $value_classes ); ?>">
                                <?php echo esc_html( $stat['prefix'] ); ?><span class="counter" data-target="<?php echo esc_attr( $stat['value'] ); ?>">0</span><?php echo esc_html( $stat['suffix'] ); ?>
                            </div>
                            <?php if ( ! empty( $stat['trend'] ) ) : ?>
                                <span class="dash-trend positive"><?php echo esc_html( $stat['trend'] ); ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else : ?>
                    <!-- Fallback stat cards -->
                    <div class="dash-card">
                        <span class="dash-label">Occupancy Rate</span>
                        <div class="dash-value"><span class="counter" data-target="92">0</span>%</div>
                        <span class="dash-trend positive">↑ 4.2% vs last month</span>
                    </div>
                    <div class="dash-card">
                        <span class="dash-label">Average Daily Rate</span>
                        <div class="dash-value">Rp<span class="counter" data-target="1850">0</span>K</div>
                        <span class="dash-trend positive">↑ 12% vs last month</span>
                    </div>
                    <div class="dash-card full-width">
                        <span class="dash-label">Revenue Per Available Room (RevPAR)</span>
                        <div class="dash-value highlight">Rp<span class="counter" data-target="1702">0</span>K</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>

<!-- ============================================================
     STATS TICKER (Ide 2 — Counter Stats)
     ============================================================ -->
<section class="stats-ticker">
    <div class="ticker-container">
        <?php if ( ! empty( $stat_ticker ) ) : ?>
            <?php foreach ( $stat_ticker as $stat ) : ?>
                <div class="stat-item">
                    <div class="stat-number">
                        <?php echo esc_html( $stat['prefix'] ); ?><span class="counter<?php echo $stat['is_float'] ? ' float-counter' : ''; ?>" data-target="<?php echo esc_attr( $stat['number'] ); ?>">0</span><?php echo esc_html( $stat['suffix'] ); ?>
                    </div>
                    <div class="stat-label"><?php echo esc_html( $stat['label'] ); ?></div>
                </div>
            <?php endforeach; ?>
        <?php else : ?>
            <!-- Fallback stats -->
            <div class="stat-item">
                <div class="stat-number">Rp<span class="counter float-counter" data-target="4.2">0</span>M+</div>
                <div class="stat-label">Generated YTD</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><span class="counter" data-target="25">0</span>+</div>
                <div class="stat-label">Properties Managed Since 2022</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><span class="counter" data-target="28">0</span>%</div>
                <div class="stat-label">Avg. Margin Increase</div>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- ============================================================
     NARRATIVE SCROLL — HOW IT WORKS (Ide 3)
     ============================================================ -->
<section id="how-it-works" class="narrative-section">
    <div class="container">
        <div class="section-heading">
            <h2><?php echo esc_html( $hiw_title ); ?></h2>
            <?php if ( $hiw_desc ) : ?>
                <p><?php echo esc_html( $hiw_desc ); ?></p>
            <?php endif; ?>
        </div>

        <div class="timeline">
            <?php if ( ! empty( $hiw_steps ) ) : ?>
                <?php $step_num = 1; ?>
                <?php foreach ( $hiw_steps as $step ) : ?>
                    <div class="timeline-item reveal">
                        <div class="timeline-marker"><?php echo esc_html( $step_num ); ?></div>
                        <div class="timeline-content">
                            <h3><?php echo esc_html( $step['title'] ); ?></h3>
                            <p><?php echo esc_html( $step['description'] ); ?></p>
                        </div>
                    </div>
                    <?php $step_num++; ?>
                <?php endforeach; ?>
            <?php else : ?>
                <!-- Fallback timeline -->
                <div class="timeline-item reveal">
                    <div class="timeline-marker">1</div>
                    <div class="timeline-content">
                        <h3>Booking & Yield Management</h3>
                        <p>Harga beradaptasi secara real-time berdasarkan demand, cuaca, dan tren historis untuk memaksimalkan RevPAR.</p>
                    </div>
                </div>
                <div class="timeline-item reveal">
                    <div class="timeline-marker">2</div>
                    <div class="timeline-content">
                        <h3>Frictionless Operations</h3>
                        <p>Check-in mandiri dan operasional harian yang dilacak ketat untuk meminimalisir overhead dan interaksi manual.</p>
                    </div>
                </div>
                <div class="timeline-item reveal">
                    <div class="timeline-marker">3</div>
                    <div class="timeline-content">
                        <h3>Expense & Waste Tracking</h3>
                        <p>Pengeluaran utilitas dan maintenance dipantau, mendeteksi inefisiensi yang sering terlewat oleh manajemen tradisional.</p>
                    </div>
                </div>
                <div class="timeline-item reveal">
                    <div class="timeline-marker">4</div>
                    <div class="timeline-content">
                        <h3>Transparent Ledger</h3>
                        <p>Laporan margin dan net revenue instan. Anda melihat apa yang sistem kami lihat, hingga ke rupiah terakhir.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ============================================================
     SERVICES (Layanan Utama — 4 Kartu Flip)
     ============================================================ -->
<section id="services" class="services-section">
    <div class="container">
        <div class="section-heading text-center">
            <h2><?php echo esc_html( $services_title ); ?></h2>
            <?php if ( $services_desc ) : ?>
                <p><?php echo esc_html( $services_desc ); ?></p>
            <?php endif; ?>
        </div>
        <div class="services-grid" id="servicesGrid">
            <?php if ( ! empty( $services_list ) ) : ?>
                <?php foreach ( $services_list as $service ) : ?>
                    <div class="service-card reveal">
                        <div class="card-inner">
                            <div class="card-front">
                                <span class="service-logo">
                                    <?php if ( ! empty( $service['icon_url'] ) ) : ?>
                                        <img src="<?php echo esc_url( $service['icon_url'] ); ?>" alt="<?php echo esc_attr( $service['icon_alt'] ?: $service['title'] ); ?>" />
                                    <?php else : ?>
                                        <!-- Default icon fallback -->
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#0a7b63" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="width:80px;height:80px;"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>
                                    <?php endif; ?>
                                </span>
                            </div>
                            <div class="card-back">
                                <h3><?php echo esc_html( $service['title'] ); ?></h3>
                                <p><?php echo esc_html( $service['description'] ); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <!-- Fallback services -->
                <div class="service-card reveal">
                    <div class="card-inner">
                        <div class="card-front">
                            <span class="service-logo"><img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/icons/desktop_cloud.svg" alt="" /></span>
                        </div>
                        <div class="card-back">
                            <h3>Full Property Management</h3>
                            <p>Solusi end-to-end untuk pemilik properti individu, investor, developer, dan builder.</p>
                        </div>
                    </div>
                </div>
                <div class="service-card reveal">
                    <div class="card-inner">
                        <div class="card-front">
                            <span class="service-logo"><img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/icons/money.svg" alt="" /></span>
                        </div>
                        <div class="card-back">
                            <h3>Revenue Management</h3>
                            <p>Optimalisasi pricing harian, demand forecasting, dan manajemen sumber daya secara real-time.</p>
                        </div>
                    </div>
                </div>
                <div class="service-card reveal">
                    <div class="card-inner">
                        <div class="card-front">
                            <span class="service-logo"><img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/icons/cognition_2.svg" alt="" /></span>
                        </div>
                        <div class="card-back">
                            <h3>Digital Activation</h3>
                            <p>Strategi marketing lengkap untuk Villa, Guest House, Apartment, maupun Cabin Anda.</p>
                        </div>
                    </div>
                </div>
                <div class="service-card reveal">
                    <div class="card-inner">
                        <div class="card-front">
                            <span class="service-logo"><img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/icons/support_agent.svg" alt="" /></span>
                        </div>
                        <div class="card-back">
                            <h3>Hospitality Consultant</h3>
                            <p>Konsultasi mendalam mengenai standar operasional, guest experience, dan profitabilitas jangka panjang.</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <div class="services-dots" id="servicesDots" aria-hidden="true"></div>
    </div>
</section>

<!-- ============================================================
     WHY BALI CABIN
     ============================================================ -->
<section class="why-us-section">
    <div class="container">
        <div class="section-heading text-center">
            <h2><?php echo esc_html( $why_title ); ?></h2>
            <?php if ( $why_desc ) : ?>
                <p><?php echo esc_html( $why_desc ); ?></p>
            <?php endif; ?>
        </div>
        <div class="why-grid reveal">
            <?php if ( ! empty( $why_badges ) ) : ?>
                <?php foreach ( $why_badges as $badge ) : ?>
                    <div class="why-badge">
                        <span class="check-icon">✓</span>
                        <?php echo esc_html( $badge['badge_text'] ); ?>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="why-badge"><span class="check-icon">✓</span> Fast ROI</div>
                <div class="why-badge"><span class="check-icon">✓</span> E-Commerce Management</div>
                <div class="why-badge"><span class="check-icon">✓</span> Personalized Service</div>
                <div class="why-badge"><span class="check-icon">✓</span> Adaptability & Innovation</div>
                <div class="why-badge"><span class="check-icon">✓</span> Transparent Ledger</div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ============================================================
     PORTFOLIO — Sticky Horizontal Scroll Gallery
     ============================================================ -->
<div id="portfolioScrollWrapper" class="portfolio-h-wrapper">
    <div class="portfolio-sticky-viewport" id="portfolioSticky">
        <section id="portfolio">
            <div class="portfolio-header container">
                <h2><?php echo esc_html( $portfolio_title ); ?></h2>
                <?php if ( $portfolio_desc ) : ?>
                    <p><?php echo esc_html( $portfolio_desc ); ?></p>
                <?php endif; ?>
            </div>
            <div class="portfolio-h-overflow">
                <div class="portfolio-h-track" id="portfolioGalleryTrack">
                    <?php if ( ! empty( $portfolio_cards ) ) : ?>
                        <?php foreach ( $portfolio_cards as $card ) : ?>
                            <?php
                            $bg_style = ! empty( $card['image_url'] )
                                ? 'background-image: url(\'' . esc_url( $card['image_url'] ) . '\');'
                                : 'background-color: #2a5c4a;';
                            ?>
                            <div class="portfolio-card sd-card">
                                <div class="card-image" style="<?php echo $bg_style; ?>"></div>
                                <div class="card-overlay">
                                    <h3><?php echo esc_html( $card['title'] ); ?></h3>
                                    <div class="card-stats">
                                        <div class="c-stat">
                                            <span><?php echo esc_html( $card['stat1_label'] ); ?></span>
                                            <strong><?php echo esc_html( $card['stat1_value'] ); ?></strong>
                                        </div>
                                        <div class="c-stat">
                                            <span><?php echo esc_html( $card['stat2_label'] ); ?></span>
                                            <strong><?php echo esc_html( $card['stat2_value'] ); ?></strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <!-- Fallback portfolio cards -->
                        <div class="portfolio-card sd-card">
                            <div class="card-image" style="background-image: url('https://images.unsplash.com/photo-1587061949409-02df41d5e562?auto=format&fit=crop&w=800&q=80');"></div>
                            <div class="card-overlay">
                                <h3>Villa Nanas</h3>
                                <div class="card-stats">
                                    <div class="c-stat"><span>Occupancy</span><strong>89%</strong></div>
                                    <div class="c-stat"><span>Margin</span><strong>42%</strong></div>
                                </div>
                            </div>
                        </div>
                        <div class="portfolio-card sd-card">
                            <div class="card-image" style="background-image: url('https://images.unsplash.com/photo-1499793983690-e29da59ef1c2?auto=format&fit=crop&w=800&q=80');"></div>
                            <div class="card-overlay">
                                <h3>Alvarendra Villa</h3>
                                <div class="card-stats">
                                    <div class="c-stat"><span>Occupancy</span><strong>91%</strong></div>
                                    <div class="c-stat"><span>Margin</span><strong>40%</strong></div>
                                </div>
                            </div>
                        </div>
                        <div class="portfolio-card sd-card">
                            <div class="card-image" style="background-image: url('https://images.unsplash.com/photo-1510798831971-661eb04b3739?auto=format&fit=crop&w=800&q=80');"></div>
                            <div class="card-overlay">
                                <h3>Pondok Di Uma</h3>
                                <div class="card-stats">
                                    <div class="c-stat"><span>Occupancy</span><strong>95%</strong></div>
                                    <div class="c-stat"><span>Margin</span><strong>50%</strong></div>
                                </div>
                            </div>
                        </div>
                        <div class="portfolio-card sd-card">
                            <div class="card-image" style="background-image: url('https://images.unsplash.com/photo-1518780664697-55e3ad937233?auto=format&fit=crop&w=800&q=80');"></div>
                            <div class="card-overlay">
                                <h3>Bella Belly</h3>
                                <div class="card-stats">
                                    <div class="c-stat"><span>Occupancy</span><strong>88%</strong></div>
                                    <div class="c-stat"><span>Margin</span><strong>46%</strong></div>
                                </div>
                            </div>
                        </div>
                        <div class="portfolio-card sd-card">
                            <div class="card-image" style="background-image: url('https://images.unsplash.com/photo-1542314831-c5a4dbb338ce?auto=format&fit=crop&w=800&q=80');"></div>
                            <div class="card-overlay">
                                <h3>Casa Residence</h3>
                                <div class="card-stats">
                                    <div class="c-stat"><span>Occupancy</span><strong>86%</strong></div>
                                    <div class="c-stat"><span>Margin</span><strong>43%</strong></div>
                                </div>
                            </div>
                        </div>
                        <div class="portfolio-card sd-card">
                            <div class="card-image" style="background-image: url('https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=800&q=80');"></div>
                            <div class="card-overlay">
                                <h3>Canggu Loop</h3>
                                <div class="card-stats">
                                    <div class="c-stat"><span>Occupancy</span><strong>85%</strong></div>
                                    <div class="c-stat"><span>Margin</span><strong>45%</strong></div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="portfolio-scroll-hint">
                <span class="hint-desktop"><?php echo esc_html( $portfolio_hint_desktop ); ?></span>
                <span class="hint-mobile"><?php echo esc_html( $portfolio_hint_mobile ); ?></span>
            </div>
        </section>
    </div>
</div>

<!-- ============================================================
     INTERACTIVE CALCULATOR (Ide 6 — CTA Utama)
     ============================================================ -->
<section id="calculator" class="calculator-section">
    <div class="container">
        <div class="calc-wrapper reveal">
            <div class="calc-text">
                <h2><?php echo esc_html( $calc_title ); ?></h2>
                <?php if ( $calc_desc ) : ?>
                    <p><?php echo esc_html( $calc_desc ); ?></p>
                <?php endif; ?>
            </div>
            <div class="calc-widget" data-occupancy="<?php echo esc_attr( $calc_occupancy_decimal ); ?>">
                <div class="input-group">
                    <label for="rooms"><?php echo esc_html( $calc_rooms_label ); ?></label>
                    <input type="range" id="rooms" min="<?php echo esc_attr( $calc_rooms_min ); ?>" max="<?php echo esc_attr( $calc_rooms_max ); ?>" value="<?php echo esc_attr( $calc_rooms_default ); ?>" />
                    <span class="range-val" id="rooms-val"><?php echo esc_html( $calc_rooms_default ); ?></span>
                </div>
                <div class="input-group">
                    <label for="adr"><?php echo esc_html( $calc_adr_label ); ?></label>
                    <input
                        type="range"
                        id="adr"
                        min="<?php echo esc_attr( $calc_adr_min ); ?>"
                        max="<?php echo esc_attr( $calc_adr_max ); ?>"
                        step="<?php echo esc_attr( $calc_adr_step ); ?>"
                        value="<?php echo esc_attr( $calc_adr_default ); ?>"
                    />
                    <span class="range-val" id="adr-val"><?php echo esc_html( number_format( $calc_adr_default ) ); ?></span>
                </div>

                <div class="calc-result">
                    <div class="result-label"><?php echo esc_html( $calc_result_label ); ?></div>
                    <div class="result-value">
                        Rp <span id="total-revenue"><?php echo esc_html( $default_revenue ); ?></span>
                    </div>
                    <?php if ( $calc_result_note ) : ?>
                        <p class="result-note"><?php echo esc_html( $calc_result_note ); ?></p>
                    <?php endif; ?>
                </div>
                <a href="<?php echo esc_url( $calc_btn_url ); ?>" class="btn-primary full-width">
                    <?php echo esc_html( $calc_btn_text ); ?>
                </a>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
?>