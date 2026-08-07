<?php
/**
 * Widget: BC Hero Section
 * Section: Hero Split — panel kiri (headline + deskripsi) + panel kanan (dashboard preview)
 *
 * Mengikuti pola nawanglangit-theme/elementor/nl-hero.php
 */

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Utils;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class BC_Hero_Section extends Widget_Base {

    public function get_name() {
        return 'bc-hero';
    }

    public function get_title() {
        return 'BC Hero Section';
    }

    public function get_icon() {
        return 'eicon-hero';
    }

    public function get_categories() {
        return [ 'general' ];
    }

    protected function register_controls() {

        // ── Panel Kiri ──────────────────────────────────────────────────────
        $this->start_controls_section(
            'left_panel_section',
            [
                'label' => 'Panel Kiri — Headline',
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'bg_image',
            [
                'label'   => 'Background Image (Panel Kiri)',
                'type'    => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'description' => 'Gambar akan dioverlay dengan warna gelap (Forest Green). Gunakan foto cabin/villa.',
            ]
        );

        $this->add_control(
            'headline_line1',
            [
                'label'   => 'Headline Baris 1',
                'type'    => Controls_Manager::TEXT,
                'default' => 'Beautiful stays.',
            ]
        );

        $this->add_control(
            'headline_line2',
            [
                'label'   => 'Headline Baris 2',
                'type'    => Controls_Manager::TEXT,
                'default' => 'Smarter numbers.',
            ]
        );

        $this->add_control(
            'description',
            [
                'label'   => 'Deskripsi',
                'type'    => Controls_Manager::TEXTAREA,
                'default' => 'Hospitality yang santai di permukaan, presisi di baliknya. Setiap cabin, setiap rupiah, terlacak.',
            ]
        );

        $this->add_control(
            'description_bold',
            [
                'label'   => 'Teks Tebal di Akhir Deskripsi',
                'type'    => Controls_Manager::TEXT,
                'default' => 'Smart Solution, Better Growth.',
            ]
        );

        $this->end_controls_section();

        // ── Panel Kanan: Dashboard Preview ──────────────────────────────────
        $this->start_controls_section(
            'dashboard_section',
            [
                'label' => 'Panel Kanan — Dashboard Preview',
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'dashboard_label',
            [
                'label'   => 'Label Header Dashboard',
                'type'    => Controls_Manager::TEXT,
                'default' => 'LIVE PERFORMANCE',
            ]
        );

        // Stat Card 1
        $this->add_control(
            'stat1_heading',
            [
                'label'     => 'Stat Card 1',
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'stat1_label',
            [
                'label'   => 'Label',
                'type'    => Controls_Manager::TEXT,
                'default' => 'Occupancy Rate',
            ]
        );

        $this->add_control(
            'stat1_prefix',
            [
                'label'   => 'Prefix (misal: Rp)',
                'type'    => Controls_Manager::TEXT,
                'default' => '',
            ]
        );

        $this->add_control(
            'stat1_value',
            [
                'label'   => 'Nilai (angka saja)',
                'type'    => Controls_Manager::NUMBER,
                'default' => 92,
            ]
        );

        $this->add_control(
            'stat1_suffix',
            [
                'label'   => 'Suffix (misal: %, K)',
                'type'    => Controls_Manager::TEXT,
                'default' => '%',
            ]
        );

        $this->add_control(
            'stat1_trend',
            [
                'label'   => 'Trend Text',
                'type'    => Controls_Manager::TEXT,
                'default' => '↑ 4.2% vs last month',
            ]
        );

        // Stat Card 2
        $this->add_control(
            'stat2_heading',
            [
                'label'     => 'Stat Card 2',
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'stat2_label',
            [
                'label'   => 'Label',
                'type'    => Controls_Manager::TEXT,
                'default' => 'Average Daily Rate',
            ]
        );

        $this->add_control(
            'stat2_prefix',
            [
                'label'   => 'Prefix',
                'type'    => Controls_Manager::TEXT,
                'default' => 'Rp',
            ]
        );

        $this->add_control(
            'stat2_value',
            [
                'label'   => 'Nilai (angka saja)',
                'type'    => Controls_Manager::NUMBER,
                'default' => 1850,
            ]
        );

        $this->add_control(
            'stat2_suffix',
            [
                'label'   => 'Suffix',
                'type'    => Controls_Manager::TEXT,
                'default' => 'K',
            ]
        );

        $this->add_control(
            'stat2_trend',
            [
                'label'   => 'Trend Text',
                'type'    => Controls_Manager::TEXT,
                'default' => '↑ 12% vs last month',
            ]
        );

        // Stat Card 3 (Full Width — RevPAR)
        $this->add_control(
            'stat3_heading',
            [
                'label'     => 'Stat Card 3 (Full Width — RevPAR)',
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'stat3_label',
            [
                'label'   => 'Label',
                'type'    => Controls_Manager::TEXT,
                'default' => 'Revenue Per Available Room (RevPAR)',
            ]
        );

        $this->add_control(
            'stat3_prefix',
            [
                'label'   => 'Prefix',
                'type'    => Controls_Manager::TEXT,
                'default' => 'Rp',
            ]
        );

        $this->add_control(
            'stat3_value',
            [
                'label'   => 'Nilai (angka saja)',
                'type'    => Controls_Manager::NUMBER,
                'default' => 1702,
            ]
        );

        $this->add_control(
            'stat3_suffix',
            [
                'label'   => 'Suffix',
                'type'    => Controls_Manager::TEXT,
                'default' => 'K',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        $bg_url = !empty( $settings['bg_image']['url'] ) ? $settings['bg_image']['url'] : '';
        $bg_style = $bg_url
            ? 'style="background-image: linear-gradient(rgba(17, 56, 43, 0.85), rgba(17, 56, 43, 0.95)), url(\'' . esc_url( $bg_url ) . '\');"'
            : '';
        ?>
        <div class="bc-wrap">
            <header class="bc-hero-split">

                <!-- Panel Kiri: Headline -->
                <div class="bc-hero-panel bc-left-panel" <?php echo $bg_style; ?>>
                    <div class="bc-hero-content">
                        <div class="bc-headline">
                            <h1 class="bc-text-js">
                                <span class="bc-line-1"><?php echo esc_html( $settings['headline_line1'] ); ?></span><br />
                                <span class="bc-line-2"><?php echo esc_html( $settings['headline_line2'] ); ?></span>
                            </h1>
                        </div>
                        <p>
                            <?php echo esc_html( $settings['description'] ); ?>
                            <?php if ( ! empty( $settings['description_bold'] ) ) : ?>
                                <strong><?php echo esc_html( $settings['description_bold'] ); ?></strong>
                            <?php endif; ?>
                        </p>
                    </div>
                </div>

                <!-- Panel Kanan: Dashboard Preview -->
                <div class="bc-hero-panel bc-right-panel">
                    <div class="bc-dashboard-preview">
                        <div class="bc-dashboard-header">
                            <span><?php echo esc_html( $settings['dashboard_label'] ); ?></span>
                            <span class="bc-status-dot"></span>
                        </div>
                        <div class="bc-dashboard-grid">

                            <!-- Stat 1 -->
                            <div class="bc-dash-card">
                                <span class="bc-dash-label"><?php echo esc_html( $settings['stat1_label'] ); ?></span>
                                <div class="bc-dash-value">
                                    <?php echo esc_html( $settings['stat1_prefix'] ); ?><span class="bc-counter" data-target="<?php echo esc_attr( $settings['stat1_value'] ); ?>">0</span><?php echo esc_html( $settings['stat1_suffix'] ); ?>
                                </div>
                                <?php if ( ! empty( $settings['stat1_trend'] ) ) : ?>
                                    <span class="bc-dash-trend bc-positive"><?php echo esc_html( $settings['stat1_trend'] ); ?></span>
                                <?php endif; ?>
                            </div>

                            <!-- Stat 2 -->
                            <div class="bc-dash-card">
                                <span class="bc-dash-label"><?php echo esc_html( $settings['stat2_label'] ); ?></span>
                                <div class="bc-dash-value">
                                    <?php echo esc_html( $settings['stat2_prefix'] ); ?><span class="bc-counter" data-target="<?php echo esc_attr( $settings['stat2_value'] ); ?>">0</span><?php echo esc_html( $settings['stat2_suffix'] ); ?>
                                </div>
                                <?php if ( ! empty( $settings['stat2_trend'] ) ) : ?>
                                    <span class="bc-dash-trend bc-positive"><?php echo esc_html( $settings['stat2_trend'] ); ?></span>
                                <?php endif; ?>
                            </div>

                            <!-- Stat 3 (Full Width — RevPAR) -->
                            <div class="bc-dash-card bc-full-width-card">
                                <span class="bc-dash-label"><?php echo esc_html( $settings['stat3_label'] ); ?></span>
                                <div class="bc-dash-value bc-highlight">
                                    <?php echo esc_html( $settings['stat3_prefix'] ); ?><span class="bc-counter" data-target="<?php echo esc_attr( $settings['stat3_value'] ); ?>">0</span><?php echo esc_html( $settings['stat3_suffix'] ); ?>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </header>
        </div>
        <?php
    }
}
