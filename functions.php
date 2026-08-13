<?php
/**
 * Functions and definitions for BC Photography Elementor Theme
 *
 * Mengikuti pola bali-cabin-elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

// ─── 1. Basic Theme Setup ─────────────────────────────────────────────────────
function bc_photography_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array(
        'search-form', 'comment-form', 'comment-list', 'gallery', 'caption',
    ) );
}
add_action( 'after_setup_theme', 'bc_photography_theme_setup' );

// ─── 2. Enqueue Scripts and Styles ───────────────────────────────────────────
function bc_photography_theme_scripts() {
    // Google Fonts: Inter + Playfair Display
    wp_enqueue_style(
        'bc-photography-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500&family=Playfair+Display:wght@400&display=swap',
        array(),
        null
    );

    // Google Material Symbols
    wp_enqueue_style(
        'bc-photography-material-symbols',
        'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap',
        array(),
        null
    );

    // Main Stylesheet
    wp_enqueue_style(
        'bc-photography-main-style',
        get_stylesheet_directory_uri() . '/style.css',
        array(),
        '1.0.0'
    );

    // Main JavaScript
    wp_enqueue_script(
        'bc-photography-main-script',
        get_stylesheet_directory_uri() . '/main.js',
        array(),
        '1.0.0',
        true
    );
}
add_action( 'wp_enqueue_scripts', 'bc_photography_theme_scripts' );

// ─── 3. Register Custom Elementor Widgets ────────────────────────────────────
function bc_photography_register_elementor_widgets() {
    if ( defined( 'ELEMENTOR_PATH' ) && class_exists( 'Elementor\Widget_Base' ) ) {
        
        $widgets = [
            'bc-collections.php' => '\BC_Collections_Widget',
            'bc-header.php'      => '\BC_Header_Widget',
            'bc-footer.php'      => '\BC_Footer_Widget',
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
add_action( 'elementor/widgets/register', 'bc_photography_register_elementor_widgets' );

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
function bc_photography_allow_svg_uploads( $mimes ) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter( 'upload_mimes', 'bc_photography_allow_svg_uploads' );
