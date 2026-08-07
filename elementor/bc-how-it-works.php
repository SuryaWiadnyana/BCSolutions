<?php
/**
 * Widget: BC How It Works (Narrative / Timeline)
 * Section: Timeline 4 langkah — "From Booking to Bottom Line"
 *
 * Mengikuti pola nawanglangit-theme/elementor/nl-how-to-use.php
 */

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class BC_How_It_Works extends Widget_Base {

    public function get_name() {
        return 'bc-how-it-works';
    }

    public function get_title() {
        return 'BC How It Works';
    }

    public function get_icon() {
        return 'eicon-flow';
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
                'default' => 'From Booking to Bottom Line',
            ]
        );

        $this->add_control(
            'section_description',
            [
                'label'   => 'Deskripsi Section',
                'type'    => Controls_Manager::TEXTAREA,
                'default' => 'Bagaimana ekosistem kami bekerja secara otomatis di belakang layar.',
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'title',
            [
                'label'   => 'Judul Langkah',
                'type'    => Controls_Manager::TEXT,
                'default' => 'Judul Langkah',
            ]
        );

        $repeater->add_control(
            'description',
            [
                'label'   => 'Deskripsi Langkah',
                'type'    => Controls_Manager::TEXTAREA,
                'default' => 'Deskripsi langkah ini.',
            ]
        );

        $this->add_control(
            'steps',
            [
                'label'       => 'Daftar Langkah (Timeline)',
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'title'       => 'Booking & Yield Management',
                        'description' => 'Harga beradaptasi secara real-time berdasarkan demand, cuaca, dan tren historis untuk memaksimalkan RevPAR.',
                    ],
                    [
                        'title'       => 'Frictionless Operations',
                        'description' => 'Check-in mandiri dan operasional harian yang dilacak ketat untuk meminimalisir overhead dan interaksi manual.',
                    ],
                    [
                        'title'       => 'Expense & Waste Tracking',
                        'description' => 'Pengeluaran utilitas dan maintenance dipantau, mendeteksi inefisiensi yang sering terlewat oleh manajemen tradisional.',
                    ],
                    [
                        'title'       => 'Transparent Ledger',
                        'description' => 'Laporan margin dan net revenue instan. Anda melihat apa yang sistem kami lihat, hingga ke rupiah terakhir.',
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
            <section id="how-it-works" class="bc-narrative-section">
                <div class="bc-container">

                    <div class="bc-section-heading">
                        <h2><?php echo esc_html( $settings['section_title'] ); ?></h2>
                        <?php if ( ! empty( $settings['section_description'] ) ) : ?>
                            <p><?php echo esc_html( $settings['section_description'] ); ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="bc-timeline">
                        <?php
                        $step_number = 1;
                        foreach ( $settings['steps'] as $item ) :
                        ?>
                            <div class="bc-timeline-item bc-reveal">
                                <div class="bc-timeline-marker"><?php echo $step_number; ?></div>
                                <div class="bc-timeline-content">
                                    <h3><?php echo esc_html( $item['title'] ); ?></h3>
                                    <p><?php echo esc_html( $item['description'] ); ?></p>
                                </div>
                            </div>
                        <?php
                            $step_number++;
                        endforeach;
                        ?>
                    </div>

                </div>
            </section>
        </div>
        <?php
    }
}
