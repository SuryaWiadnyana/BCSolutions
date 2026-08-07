<?php
/**
 * Widget: BC Portfolio
 * Section: Portfolio Horizontal Sticky Gallery
 * Desktop: scroll-driven horizontal translateX + hover tilt (via JS)
 * Tablet/Mobile: native CSS horizontal swipe dengan scroll-snap
 *
 * Mengikuti pola nawanglangit-theme/elementor/nl-products.php (repeater + media)
 */

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Utils;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class BC_Portfolio extends Widget_Base {

    public function get_name() {
        return 'bc-portfolio';
    }

    public function get_title() {
        return 'BC Portfolio Gallery';
    }

    public function get_icon() {
        return 'eicon-gallery-grid';
    }

    public function get_categories() {
        return [ 'general' ];
    }

    protected function register_controls() {
        $this->start_controls_section(
            'content_section',
            [
                'label' => 'Content',
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'section_title',
            [
                'label'   => 'Judul Section',
                'type'    => Controls_Manager::TEXT,
                'default' => 'Bukan Klaim, Tapi Bukti',
            ]
        );

        $this->add_control(
            'section_description',
            [
                'label'   => 'Deskripsi Section',
                'type'    => Controls_Manager::TEXTAREA,
                'default' => 'Scroll untuk melihat hasil nyata dari sistem yang telah beroperasi.',
            ]
        );

        $this->add_control(
            'scroll_hint_desktop',
            [
                'label'   => 'Scroll Hint (Desktop)',
                'type'    => Controls_Manager::TEXT,
                'default' => '— Scroll ke bawah untuk menelusuri —',
            ]
        );

        $this->add_control(
            'scroll_hint_mobile',
            [
                'label'   => 'Scroll Hint (Mobile)',
                'type'    => Controls_Manager::TEXT,
                'default' => '— Geser untuk menelusuri —',
            ]
        );

        // ── Portfolio Cards Repeater ─────────────────────────────────────────
        $repeater = new Repeater();

        $repeater->add_control(
            'image',
            [
                'label'       => 'Foto Properti',
                'type'        => Controls_Manager::MEDIA,
                'default'     => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'description' => 'Upload foto properti. Ukuran ideal: 800×1100px (portrait).',
            ]
        );

        $repeater->add_control(
            'title',
            [
                'label'   => 'Nama Properti',
                'type'    => Controls_Manager::TEXT,
                'default' => 'Villa Nama',
            ]
        );

        $repeater->add_control(
            'stat1_label',
            [
                'label'   => 'Stat 1 — Label',
                'type'    => Controls_Manager::TEXT,
                'default' => 'Occupancy',
            ]
        );

        $repeater->add_control(
            'stat1_value',
            [
                'label'   => 'Stat 1 — Nilai',
                'type'    => Controls_Manager::TEXT,
                'default' => '89%',
            ]
        );

        $repeater->add_control(
            'stat2_label',
            [
                'label'   => 'Stat 2 — Label',
                'type'    => Controls_Manager::TEXT,
                'default' => 'Margin',
            ]
        );

        $repeater->add_control(
            'stat2_value',
            [
                'label'   => 'Stat 2 — Nilai',
                'type'    => Controls_Manager::TEXT,
                'default' => '42%',
            ]
        );

        $this->add_control(
            'cards',
            [
                'label'       => 'Daftar Properti Portfolio',
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'title'       => 'Villa Nanas',
                        'stat1_label' => 'Occupancy',
                        'stat1_value' => '89%',
                        'stat2_label' => 'Margin',
                        'stat2_value' => '42%',
                    ],
                    [
                        'title'       => 'Alvarendra Villa',
                        'stat1_label' => 'Occupancy',
                        'stat1_value' => '91%',
                        'stat2_label' => 'Margin',
                        'stat2_value' => '40%',
                    ],
                    [
                        'title'       => 'Pondok Di Uma',
                        'stat1_label' => 'Occupancy',
                        'stat1_value' => '95%',
                        'stat2_label' => 'Margin',
                        'stat2_value' => '50%',
                    ],
                    [
                        'title'       => 'Bella Belly',
                        'stat1_label' => 'Occupancy',
                        'stat1_value' => '88%',
                        'stat2_label' => 'Margin',
                        'stat2_value' => '46%',
                    ],
                    [
                        'title'       => 'Casa Residence',
                        'stat1_label' => 'Occupancy',
                        'stat1_value' => '86%',
                        'stat2_label' => 'Margin',
                        'stat2_value' => '43%',
                    ],
                    [
                        'title'       => 'Canggu Loop',
                        'stat1_label' => 'Occupancy',
                        'stat1_value' => '85%',
                        'stat2_label' => 'Margin',
                        'stat2_value' => '45%',
                    ],
                ],
                'title_field' => '{{{ title }}}',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <div class="bc-wrap">

            <!--
                Outer wrapper: 350vh tinggi agar scroll vertikal punya "ruang" untuk
                menggerakkan sticky gallery secara horizontal via JS (desktop only).
                Di tablet/mobile, CSS mengubah ini menjadi layout normal + native swipe.
            -->
            <div id="bc-portfolioScrollWrapper" class="bc-portfolio-h-wrapper">
                <div class="bc-portfolio-sticky-viewport" id="bc-portfolioSticky">
                    <div class="bc-portfolio-inner" id="bc-portfolio">

                        <!-- Header -->
                        <div class="bc-portfolio-header bc-container">
                            <h2><?php echo esc_html( $settings['section_title'] ); ?></h2>
                            <?php if ( ! empty( $settings['section_description'] ) ) : ?>
                                <p><?php echo esc_html( $settings['section_description'] ); ?></p>
                            <?php endif; ?>
                        </div>

                        <!-- Horizontal Track -->
                        <div class="bc-portfolio-h-overflow">
                            <div class="bc-portfolio-h-track" id="bc-portfolioGalleryTrack">
                                <?php foreach ( $settings['cards'] as $item ) :
                                    $img_url = !empty( $item['image']['url'] ) ? $item['image']['url'] : '';
                                    $img_style = $img_url
                                        ? 'background-image: url(\'' . esc_url( $img_url ) . '\');'
                                        : 'background-color: #2a5c4a;';
                                ?>
                                    <div class="bc-portfolio-card bc-sd-card">
                                        <div class="bc-card-image" style="<?php echo $img_style; ?>"></div>
                                        <div class="bc-card-overlay">
                                            <h3><?php echo esc_html( $item['title'] ); ?></h3>
                                            <div class="bc-card-stats">
                                                <div class="bc-c-stat">
                                                    <span><?php echo esc_html( $item['stat1_label'] ); ?></span>
                                                    <strong><?php echo esc_html( $item['stat1_value'] ); ?></strong>
                                                </div>
                                                <div class="bc-c-stat">
                                                    <span><?php echo esc_html( $item['stat2_label'] ); ?></span>
                                                    <strong><?php echo esc_html( $item['stat2_value'] ); ?></strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Scroll Hint -->
                        <div class="bc-portfolio-scroll-hint">
                            <span class="bc-hint-desktop"><?php echo esc_html( $settings['scroll_hint_desktop'] ); ?></span>
                            <span class="bc-hint-mobile"><?php echo esc_html( $settings['scroll_hint_mobile'] ); ?></span>
                        </div>

                    </div>
                </div>
            </div>

        </div>
        <?php
    }
}
