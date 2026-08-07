<?php
/**
 * Widget: BC Calculator
 * Section: Revenue Calculator Interaktif
 * Range slider untuk Jumlah Kamar + Harga per Malam → kalkulasi otomatis via JS
 *
 * Mengikuti pola nawanglangit-theme (self-contained widget dengan inline logic)
 */

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class BC_Calculator extends Widget_Base {

    public function get_name() {
        return 'bc-calculator';
    }

    public function get_title() {
        return 'BC Revenue Calculator';
    }

    public function get_icon() {
        return 'eicon-slider-device';
    }

    public function get_categories() {
        return [ 'general' ];
    }

    protected function register_controls() {

        // ── Content ─────────────────────────────────────────────────────────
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
                'label'   => 'Judul',
                'type'    => Controls_Manager::TEXT,
                'default' => 'Berapa revenue yang Anda lewatkan?',
            ]
        );

        $this->add_control(
            'section_description',
            [
                'label'   => 'Deskripsi',
                'type'    => Controls_Manager::TEXTAREA,
                'default' => 'Hitung potensi properti Anda jika dikelola dengan disiplin data Bali Cabin.',
            ]
        );

        $this->add_control(
            'btn_text',
            [
                'label'   => 'Teks Tombol',
                'type'    => Controls_Manager::TEXT,
                'default' => 'Pelajari Sistem Kami',
            ]
        );

        $this->add_control(
            'btn_url',
            [
                'label'   => 'URL Tombol',
                'type'    => Controls_Manager::URL,
                'default' => [
                    'url'         => '#',
                    'is_external' => false,
                ],
            ]
        );

        $this->end_controls_section();

        // ── Slider Settings ─────────────────────────────────────────────────
        $this->start_controls_section(
            'slider_section',
            [
                'label' => 'Pengaturan Slider',
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'rooms_label',
            [
                'label'   => 'Label Slider Kamar',
                'type'    => Controls_Manager::TEXT,
                'default' => 'Jumlah Kamar / Unit',
            ]
        );

        $this->add_control(
            'rooms_min',
            [
                'label'   => 'Minimum Kamar',
                'type'    => Controls_Manager::NUMBER,
                'default' => 1,
                'min'     => 1,
            ]
        );

        $this->add_control(
            'rooms_max',
            [
                'label'   => 'Maksimum Kamar',
                'type'    => Controls_Manager::NUMBER,
                'default' => 50,
                'min'     => 2,
            ]
        );

        $this->add_control(
            'rooms_default',
            [
                'label'   => 'Default Kamar',
                'type'    => Controls_Manager::NUMBER,
                'default' => 5,
                'min'     => 1,
            ]
        );

        $this->add_control(
            'adr_label',
            [
                'label'   => 'Label Slider Harga per Malam',
                'type'    => Controls_Manager::TEXT,
                'default' => 'Estimasi Harga per Malam (Rp)',
            ]
        );

        $this->add_control(
            'adr_min',
            [
                'label'   => 'Minimum ADR (Rp)',
                'type'    => Controls_Manager::NUMBER,
                'default' => 500000,
                'min'     => 100000,
                'step'    => 100000,
            ]
        );

        $this->add_control(
            'adr_max',
            [
                'label'   => 'Maksimum ADR (Rp)',
                'type'    => Controls_Manager::NUMBER,
                'default' => 10000000,
                'min'     => 500000,
                'step'    => 100000,
            ]
        );

        $this->add_control(
            'adr_step',
            [
                'label'   => 'Step ADR (Rp)',
                'type'    => Controls_Manager::NUMBER,
                'default' => 100000,
                'min'     => 10000,
            ]
        );

        $this->add_control(
            'adr_default',
            [
                'label'   => 'Default ADR (Rp)',
                'type'    => Controls_Manager::NUMBER,
                'default' => 1500000,
                'min'     => 100000,
                'step'    => 100000,
            ]
        );

        $this->add_control(
            'occupancy',
            [
                'label'       => 'Asumsi Occupancy (%)',
                'type'        => Controls_Manager::NUMBER,
                'default'     => 90,
                'min'         => 1,
                'max'         => 100,
                'description' => 'Persentase occupancy yang diasumsikan. Default: 90%',
            ]
        );

        $this->add_control(
            'result_label',
            [
                'label'   => 'Label Hasil Kalkulasi',
                'type'    => Controls_Manager::TEXT,
                'default' => 'Potensi Revenue Bulanan',
            ]
        );

        $this->add_control(
            'result_note',
            [
                'label'   => 'Catatan Hasil',
                'type'    => Controls_Manager::TEXT,
                'default' => '*Asumsi rata-rata 90% occupancy dengan optimasi kami.',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        $btn_url    = ! empty( $settings['btn_url']['url'] ) ? $settings['btn_url']['url'] : '#';
        $btn_target = $settings['btn_url']['is_external'] ? ' target="_blank" rel="noopener noreferrer"' : '';

        // Hitung default revenue untuk display awal
        $default_rooms   = intval( $settings['rooms_default'] );
        $default_adr     = intval( $settings['adr_default'] );
        $occupancy_rate  = floatval( $settings['occupancy'] ) / 100;
        $default_revenue = number_format( round( $default_rooms * $default_adr * 30 * $occupancy_rate ) );

        // Kirim occupancy ke JS via data attribute
        $occupancy_decimal = $occupancy_rate;
        ?>
        <div class="bc-wrap">
            <section id="calculator" class="bc-calculator-section" data-occupancy="<?php echo esc_attr( $occupancy_decimal ); ?>">
                <div class="bc-container">
                    <div class="bc-calc-wrapper bc-reveal">

                        <!-- Teks Kiri -->
                        <div class="bc-calc-text">
                            <h2><?php echo esc_html( $settings['section_title'] ); ?></h2>
                            <?php if ( ! empty( $settings['section_description'] ) ) : ?>
                                <p><?php echo esc_html( $settings['section_description'] ); ?></p>
                            <?php endif; ?>
                        </div>

                        <!-- Widget Kalkulator -->
                        <div class="bc-calc-widget">

                            <!-- Slider: Jumlah Kamar -->
                            <div class="bc-input-group">
                                <label for="bc-rooms"><?php echo esc_html( $settings['rooms_label'] ); ?></label>
                                <input
                                    type="range"
                                    id="bc-rooms"
                                    class="bc-rooms-input"
                                    min="<?php echo esc_attr( $settings['rooms_min'] ); ?>"
                                    max="<?php echo esc_attr( $settings['rooms_max'] ); ?>"
                                    value="<?php echo esc_attr( $settings['rooms_default'] ); ?>"
                                />
                                <span class="bc-range-val bc-rooms-val"><?php echo esc_html( $default_rooms ); ?></span>
                            </div>

                            <!-- Slider: Harga per Malam -->
                            <div class="bc-input-group">
                                <label for="bc-adr"><?php echo esc_html( $settings['adr_label'] ); ?></label>
                                <input
                                    type="range"
                                    id="bc-adr"
                                    class="bc-adr-input"
                                    min="<?php echo esc_attr( $settings['adr_min'] ); ?>"
                                    max="<?php echo esc_attr( $settings['adr_max'] ); ?>"
                                    step="<?php echo esc_attr( $settings['adr_step'] ); ?>"
                                    value="<?php echo esc_attr( $settings['adr_default'] ); ?>"
                                />
                                <span class="bc-range-val bc-adr-val"><?php echo number_format( $default_adr ); ?></span>
                            </div>

                            <!-- Hasil Kalkulasi -->
                            <div class="bc-calc-result">
                                <div class="bc-result-label"><?php echo esc_html( $settings['result_label'] ); ?></div>
                                <div class="bc-result-value">
                                    Rp <span class="bc-total-revenue"><?php echo $default_revenue; ?></span>
                                </div>
                                <?php if ( ! empty( $settings['result_note'] ) ) : ?>
                                    <p class="bc-result-note"><?php echo esc_html( $settings['result_note'] ); ?></p>
                                <?php endif; ?>
                            </div>

                            <!-- Tombol CTA -->
                            <a href="<?php echo esc_url( $btn_url ); ?>"<?php echo $btn_target; ?> class="bc-btn-primary bc-full-width">
                                <?php echo esc_html( $settings['btn_text'] ); ?>
                            </a>

                        </div>
                    </div>
                </div>
            </section>
        </div>
        <?php
    }
}
