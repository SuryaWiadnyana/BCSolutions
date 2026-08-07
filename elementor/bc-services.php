<?php
/**
 * Widget: BC Services
 * Section: Layanan Utama — 4 kartu flip 3D dengan ikon SVG
 * Front face: ikon besar | Back face: judul + deskripsi (dark green background)
 *
 * Mengikuti pola nawanglangit-theme/elementor/nl-benefits.php (repeater pattern)
 */

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Utils;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class BC_Services extends Widget_Base {

    public function get_name() {
        return 'bc-services';
    }

    public function get_title() {
        return 'BC Services';
    }

    public function get_icon() {
        return 'eicon-flip-box';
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
                'default' => 'Layanan Utama Kami',
            ]
        );

        $this->add_control(
            'section_description',
            [
                'label'   => 'Deskripsi Section',
                'type'    => Controls_Manager::TEXTAREA,
                'default' => 'Solusi komprehensif untuk mengoptimalkan properti Anda dari segala sisi.',
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'icon_image',
            [
                'label'       => 'Ikon (Upload SVG/PNG)',
                'type'        => Controls_Manager::MEDIA,
                'default'     => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'description' => 'Upload ikon SVG atau PNG. Akan ditampilkan di sisi depan kartu.',
            ]
        );

        $repeater->add_control(
            'title',
            [
                'label'   => 'Judul Layanan',
                'type'    => Controls_Manager::TEXT,
                'default' => 'Judul Layanan',
            ]
        );

        $repeater->add_control(
            'description',
            [
                'label'   => 'Deskripsi Layanan',
                'type'    => Controls_Manager::TEXTAREA,
                'default' => 'Deskripsi layanan ini.',
            ]
        );

        $this->add_control(
            'services',
            [
                'label'       => 'Daftar Layanan',
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'title'       => 'Full Property Management',
                        'description' => 'Solusi end-to-end untuk pemilik properti individu, investor, developer, dan builder.',
                    ],
                    [
                        'title'       => 'Revenue Management',
                        'description' => 'Optimalisasi pricing harian, demand forecasting, dan manajemen sumber daya secara real-time.',
                    ],
                    [
                        'title'       => 'Digital Activation',
                        'description' => 'Strategi marketing lengkap untuk Villa, Guest House, Apartment, maupun Cabin Anda.',
                    ],
                    [
                        'title'       => 'Hospitality Consultant',
                        'description' => 'Konsultasi mendalam mengenai standar operasional, guest experience, dan profitabilitas jangka panjang.',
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
            <section id="services" class="bc-services-section">
                <div class="bc-container">

                    <div class="bc-section-heading bc-text-center">
                        <h2><?php echo esc_html( $settings['section_title'] ); ?></h2>
                        <?php if ( ! empty( $settings['section_description'] ) ) : ?>
                            <p><?php echo esc_html( $settings['section_description'] ); ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Kartu Services (desktop: flip 3D, tablet/mobile: slider stacked) -->
                    <div class="bc-services-grid" id="bc-servicesGrid">
                        <?php foreach ( $settings['services'] as $item ) :
                            $icon_url = !empty( $item['icon_image']['url'] ) ? $item['icon_image']['url'] : '';
                        ?>
                            <div class="bc-service-card bc-reveal">
                                <div class="bc-card-inner">

                                    <!-- Sisi Depan: Ikon -->
                                    <div class="bc-card-front">
                                        <span class="bc-service-logo">
                                            <?php if ( $icon_url ) : ?>
                                                <img src="<?php echo esc_url( $icon_url ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" />
                                            <?php else : ?>
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#0a7b63" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="width:80px;height:80px;"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>
                                            <?php endif; ?>
                                        </span>
                                    </div>

                                    <!-- Sisi Belakang: Judul + Deskripsi -->
                                    <div class="bc-card-back">
                                        <h3><?php echo esc_html( $item['title'] ); ?></h3>
                                        <p><?php echo esc_html( $item['description'] ); ?></p>
                                    </div>

                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Dots indicator (hanya muncul di tablet/mobile via CSS) -->
                    <div class="bc-services-dots" id="bc-servicesDots" aria-hidden="true"></div>

                </div>
            </section>
        </div>
        <?php
    }
}
