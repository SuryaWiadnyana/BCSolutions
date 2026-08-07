<?php
/**
 * Functions and definitions for Bali Cabin Elementor Theme
 *
 * Mengikuti pola nawanglangit-theme/functions.php
 * Mendaftarkan 7 custom Elementor widgets untuk halaman Bali Cabin.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

// ─── 1. Basic Theme Setup ─────────────────────────────────────────────────────
function bali_cabin_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array(
        'search-form', 'comment-form', 'comment-list', 'gallery', 'caption',
    ) );
}
add_action( 'after_setup_theme', 'bali_cabin_theme_setup' );

// ─── 2. Enqueue Scripts and Styles ───────────────────────────────────────────
function bali_cabin_theme_scripts() {

    // Google Fonts: Inter + Roboto Mono (sesuai bali-cabin/index.html)
    wp_enqueue_style(
        'bali-cabin-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Roboto+Mono:wght@400;500;700&display=swap',
        array(),
        null
    );

    // Main Stylesheet (semua CSS dari bali-cabin/style.css)
    wp_enqueue_style(
        'bali-cabin-main-style',
        get_stylesheet_directory_uri() . '/style.css',
        array(),
        '1.0.0'
    );

    // Main JavaScript (counter, reveal, calculator, services slider)
    wp_enqueue_script(
        'bali-cabin-main-script',
        get_stylesheet_directory_uri() . '/main.js',
        array(),
        '1.0.0',
        true
    );

    // Portfolio Scroll JS (sticky horizontal gallery + hover tilt)
    wp_enqueue_script(
        'bali-cabin-portfolio-scroll',
        get_stylesheet_directory_uri() . '/portfolio-scroll.js',
        array(),
        '1.0.0',
        true
    );
}
add_action( 'wp_enqueue_scripts', 'bali_cabin_theme_scripts' );

// ─── 3. Register Custom Elementor Widgets ────────────────────────────────────
function bali_cabin_register_elementor_widgets() {
    if ( defined( 'ELEMENTOR_PATH' ) && class_exists( 'Elementor\Widget_Base' ) ) {

        $widgets = [
            'bc-hero.php'           => '\BC_Hero_Section',
            'bc-stats.php'          => '\BC_Stats_Ticker',
            'bc-how-it-works.php'   => '\BC_How_It_Works',
            'bc-services.php'       => '\BC_Services',
            'bc-why-us.php'         => '\BC_Why_Us',
            'bc-portfolio.php'      => '\BC_Portfolio',
            'bc-calculator.php'     => '\BC_Calculator',
        ];

        foreach ( $widgets as $file => $class ) {
            $file_path = __DIR__ . '/elementor/' . $file;
            if ( file_exists( $file_path ) ) {
                require_once( $file_path );
                if ( class_exists( $class ) ) {
                    \Elementor\Plugin::instance()->widgets_manager->register( new $class() );
                }
            }
        }
    }
}
add_action( 'elementor/widgets/widgets_registered', 'bali_cabin_register_elementor_widgets' );

// ─── 4. Hide default post title on Elementor pages ───────────────────────────
add_filter( 'the_title', function ( $title, $id ) {
    if ( is_singular() && in_the_loop() && is_main_query() && did_action( 'elementor/loaded' ) && $id === get_queried_object_id() ) {
        $document = \Elementor\Plugin::$instance->documents->get( $id );
        if ( $document && $document->is_built_with_elementor() ) {
            return '';
        }
    }
    return $title;
}, 10, 2 );

// ─── 5. Allow SVG Uploads ────────────────────────────────────────────────────
function bali_cabin_allow_svg_uploads( $mimes ) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter( 'upload_mimes', 'bali_cabin_allow_svg_uploads' );
