<?php
/**
 * Widget: BC Why Us
 * Section: Why Bali Cabin — badge-badge keunggulan dengan checkmark
 * Dark green background, badge pill-shaped dengan glassmorphism effect
 *
 * Mengikuti pola nawanglangit-theme/elementor/nl-benefits.php
 */

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class BC_Why_Us extends Widget_Base {

    public function get_name() {
        return 'bc-why-us';
    }

    public function get_title() {
        return 'BC Why Us';
    }

    public function get_icon() {
        return 'eicon-check-circle';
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
                'default' => 'Why Bali Cabin?',
            ]
        );

        $this->add_control(
            'section_description',
            [
                'label'   => 'Deskripsi Section',
                'type'    => Controls_Manager::TEXTAREA,
                'default' => 'Alasan mengapa 25+ properti mempercayakan operasional dan pertumbuhan revenue mereka kepada kami.',
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'badge_text',
            [
                'label'   => 'Teks Badge',
                'type'    => Controls_Manager::TEXT,
                'default' => 'Keunggulan Kami',
            ]
        );

        $this->add_control(
            'badges',
            [
                'label'       => 'Daftar Badge',
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [ 'badge_text' => 'Fast ROI' ],
                    [ 'badge_text' => 'E-Commerce Management' ],
                    [ 'badge_text' => 'Personalized Service' ],
                    [ 'badge_text' => 'Adaptability & Innovation' ],
                    [ 'badge_text' => 'Transparent Ledger' ],
                ],
                'title_field' => '{{{ badge_text }}}',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <div class="bc-wrap">
            <section class="bc-why-us-section">
                <div class="bc-container">

                    <div class="bc-section-heading bc-text-center">
                        <h2><?php echo esc_html( $settings['section_title'] ); ?></h2>
                        <?php if ( ! empty( $settings['section_description'] ) ) : ?>
                            <p><?php echo esc_html( $settings['section_description'] ); ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="bc-why-grid bc-reveal">
                        <?php foreach ( $settings['badges'] as $item ) : ?>
                            <div class="bc-why-badge">
                                <span class="bc-check-icon">✓</span>
                                <?php echo esc_html( $item['badge_text'] ); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>

                </div>
            </section>
        </div>
        <?php
    }
}
