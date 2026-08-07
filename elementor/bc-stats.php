<?php
/**
 * Widget: BC Stats Ticker
 * Section: Stats Ticker — 3 angka statistik besar dengan counter animasi
 *
 * Mengikuti pola nawanglangit-theme/elementor/nl-benefits.php (repeater pattern)
 */

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class BC_Stats_Ticker extends Widget_Base {

    public function get_name() {
        return 'bc-stats';
    }

    public function get_title() {
        return 'BC Stats Ticker';
    }

    public function get_icon() {
        return 'eicon-counter';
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

        $repeater = new Repeater();

        $repeater->add_control(
            'prefix',
            [
                'label'   => 'Prefix (misal: Rp)',
                'type'    => Controls_Manager::TEXT,
                'default' => '',
            ]
        );

        $repeater->add_control(
            'number',
            [
                'label'   => 'Angka Target',
                'type'    => Controls_Manager::TEXT,
                'default' => '100',
                'description' => 'Untuk desimal gunakan titik, misal: 4.2',
            ]
        );

        $repeater->add_control(
            'suffix',
            [
                'label'   => 'Suffix (misal: M+, %, +)',
                'type'    => Controls_Manager::TEXT,
                'default' => '+',
            ]
        );

        $repeater->add_control(
            'is_float',
            [
                'label'        => 'Angka Desimal?',
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => 'Ya',
                'label_off'    => 'Tidak',
                'return_value' => 'yes',
                'default'      => '',
                'description'  => 'Aktifkan jika angka memiliki desimal (misal: 4.2)',
            ]
        );

        $repeater->add_control(
            'label',
            [
                'label'   => 'Label',
                'type'    => Controls_Manager::TEXT,
                'default' => 'Statistik Label',
            ]
        );

        $this->add_control(
            'stats',
            [
                'label'       => 'Daftar Statistik',
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'prefix'   => 'Rp',
                        'number'   => '4.2',
                        'suffix'   => 'M+',
                        'is_float' => 'yes',
                        'label'    => 'Generated YTD',
                    ],
                    [
                        'prefix'   => '',
                        'number'   => '25',
                        'suffix'   => '+',
                        'is_float' => '',
                        'label'    => 'Properties Managed Since 2022',
                    ],
                    [
                        'prefix'   => '',
                        'number'   => '28',
                        'suffix'   => '%',
                        'is_float' => '',
                        'label'    => 'Avg. Margin Increase',
                    ],
                ],
                'title_field' => '{{{ label }}}',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <div class="bc-wrap">
            <section class="bc-stats-ticker">
                <div class="bc-ticker-container">
                    <?php foreach ( $settings['stats'] as $item ) :
                        $is_float = ( $item['is_float'] === 'yes' );
                        $counter_class = 'bc-counter' . ( $is_float ? ' bc-float-counter' : '' );
                    ?>
                        <div class="bc-stat-item">
                            <div class="bc-stat-number">
                                <?php echo esc_html( $item['prefix'] ); ?><span class="<?php echo esc_attr( $counter_class ); ?>" data-target="<?php echo esc_attr( $item['number'] ); ?>">0</span><?php echo esc_html( $item['suffix'] ); ?>
                            </div>
                            <div class="bc-stat-label"><?php echo esc_html( $item['label'] ); ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        </div>
        <?php
    }
}
