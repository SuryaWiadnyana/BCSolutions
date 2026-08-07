<?php
/**
 * Functions and definitions for Bali Cabin ACF Theme
 *
 * Theme ini menggunakan pendekatan ACF (Advanced Custom Fields)
 * dengan Page Template: NEW-bali-cabin-landing.php
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

// ─── 1. Load ACF Field Groups ────────────────────────────────────────────────
// INI BARIS YANG SAYA MAKSUD — cukup 1 baris require, tapi file functions.php
// tetap berisi banyak hal lain di bawahnya.
require_once get_template_directory() . '/bali-cabin-acf-fields.php';

// ─── 2. Basic Theme Setup ────────────────────────────────────────────────────
function bali_cabin_acf_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array(
        'search-form', 'comment-form', 'comment-list', 'gallery', 'caption',
    ) );
}
add_action( 'after_setup_theme', 'bali_cabin_acf_theme_setup' );

// ─── 3. Enqueue Scripts and Styles ───────────────────────────────────────────
function bali_cabin_acf_theme_scripts() {

    // Google Fonts: Inter + Roboto Mono
    wp_enqueue_style(
        'bali-cabin-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Roboto+Mono:wght@400;500;700&display=swap',
        array(),
        null
    );

    // Main Stylesheet (dari bali-cabin/style.css)
    wp_enqueue_style(
        'bali-cabin-main-style',
        get_stylesheet_directory_uri() . '/style.css',
        array(),
        '1.0.0'
    );

    // Typing animation CSS (dari bali-cabin/codepen/css/typing.css)
    wp_enqueue_style(
        'bali-cabin-typing-style',
        get_stylesheet_directory_uri() . '/codepen/css/typing.css',
        array(),
        '1.0.0'
    );

    // Main JavaScript (dari bali-cabin/script.js)
    wp_enqueue_script(
        'bali-cabin-main-script',
        get_stylesheet_directory_uri() . '/script.js',
        array(),
        '1.0.0',
        true
    );

    // Typing animation JS (dari bali-cabin/codepen/js/typing.js)
    wp_enqueue_script(
        'bali-cabin-typing-script',
        get_stylesheet_directory_uri() . '/codepen/js/typing.js',
        array(),
        '1.0.0',
        true
    );

    // Portfolio Scroll JS (dari bali-cabin/portfolio-scroll.js)
    wp_enqueue_script(
        'bali-cabin-portfolio-scroll',
        get_stylesheet_directory_uri() . '/portfolio-scroll.js',
        array(),
        '1.0.0',
        true
    );
}
add_action( 'wp_enqueue_scripts', 'bali_cabin_acf_theme_scripts' );

// ─── 4. Allow SVG Uploads ────────────────────────────────────────────────────
function bali_cabin_acf_allow_svg_uploads( $mimes ) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter( 'upload_mimes', 'bali_cabin_acf_allow_svg_uploads' );