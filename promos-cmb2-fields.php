<?php
/**
 * Bali Cabin Promos — CMB2 Field Groups
 *
 * Registrasi field group CMB2 untuk template promos-page-template.php
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function bc_show_metabox_for_promos($cmb) {
    $post_id = $cmb->object_id;
    if (!$post_id) return false;
    $template = get_page_template_slug($post_id);
    return $template === 'promos-page-template.php';
}

function register_bali_cabin_promos_cmb2_fields() {

    // ─────────────────────────────────────────────────────────────────────────────
    // 1. HERO SECTION
    // ─────────────────────────────────────────────────────────────────────────────
    $cmb_hero = new_cmb2_box( array(
        'id'           => 'bc_promo_hero_metabox',
        'title'        => 'Promo — Hero Section',
        'object_types' => array( 'page' ),
        'show_on_cb'   => 'bc_show_metabox_for_promos',
    ) );

    $cmb_hero->add_field( array(
        'name' => 'Background Image',
        'id'   => 'bc_promo_hero_bg',
        'type' => 'file',
        'options' => array('url' => false),
    ) );

    $cmb_hero->add_field( array(
        'name'    => 'Badge Icon (Material Symbols)',
        'id'      => 'bc_promo_hero_badge_icon',
        'type'    => 'text_small',
        'default' => 'stars',
        'desc'    => 'Misal: stars, auto_awesome, dll.'
    ) );

    $cmb_hero->add_field( array(
        'name'    => 'Badge Text',
        'id'      => 'bc_promo_hero_badge_text',
        'type'    => 'text',
        'default' => 'Best Rates for Direct Booking',
    ) );

    $cmb_hero->add_field( array(
        'name'    => 'Title',
        'id'      => 'bc_promo_hero_title',
        'type'    => 'text',
        'default' => 'PROMOS',
    ) );

    $cmb_hero->add_field( array(
        'name'    => 'Description',
        'id'      => 'bc_promo_hero_desc',
        'type'    => 'textarea_small',
        'default' => 'Special offers for hotel rooms, villas, or apartments with exclusive discounts you won\'t find at any other time.',
    ) );


    // ─────────────────────────────────────────────────────────────────────────────
    // 2. PROMO CARDS
    // ─────────────────────────────────────────────────────────────────────────────
    $cmb_cards = new_cmb2_box( array(
        'id'           => 'bc_promo_cards_metabox',
        'title'        => 'Promo — Cards',
        'object_types' => array( 'page' ),
        'show_on_cb'   => 'bc_show_metabox_for_promos',
    ) );

    $cards_group = $cmb_cards->add_field( array(
        'id'          => 'bc_promo_cards',
        'type'        => 'group',
        'options'     => array(
            'group_title'   => 'Promo Card {#}',
            'add_button'    => 'Tambah Promo',
            'remove_button' => 'Hapus Promo',
            'sortable'      => true,
            'closed'        => true,
        ),
    ) );

    $cmb_cards->add_group_field( $cards_group, array(
        'name' => 'Image',
        'id'   => 'image',
        'type' => 'file',
        'options' => array('url' => false),
    ) );

    $cmb_cards->add_group_field( $cards_group, array(
        'name'    => 'Badge Style',
        'id'      => 'badge_style',
        'type'    => 'select',
        'options' => array(
            'gold' => 'Gold Border (Long Term Rental Style)',
            'red'  => 'Red Solid (Flash Deal Style)',
            'none' => 'No Badge'
        ),
        'default' => 'gold',
    ) );

    $cmb_cards->add_group_field( $cards_group, array(
        'name' => 'Badge Text',
        'id'   => 'badge_text',
        'type' => 'text',
        'desc' => 'Teks yang muncul di dalam badge pada gambar.',
    ) );

    $cmb_cards->add_group_field( $cards_group, array(
        'name' => 'Badge Icon (Hanya untuk Gold Style)',
        'id'   => 'badge_icon',
        'type' => 'text_small',
        'desc' => 'Material Symbol icon name (misal: auto_awesome)',
    ) );

    $cmb_cards->add_group_field( $cards_group, array(
        'name'    => 'Category Text',
        'id'      => 'category',
        'type'    => 'text',
        'desc'    => 'Misal: Festive Season, Check out our latest',
    ) );

    $cmb_cards->add_group_field( $cards_group, array(
        'name'    => 'Category Color',
        'id'      => 'category_color',
        'type'    => 'select',
        'options' => array(
            'teal' => 'Teal (Bali Teal)',
            'red'  => 'Red (Error)',
        ),
        'default' => 'teal',
    ) );

    $cmb_cards->add_group_field( $cards_group, array(
        'name' => 'Title',
        'id'   => 'title',
        'type' => 'text',
        'desc' => 'Judul Promo (misal: Long Term Rental, Flash Deal)',
    ) );

    $cmb_cards->add_group_field( $cards_group, array(
        'name' => 'Period / Description',
        'id'   => 'description',
        'type' => 'text',
        'desc' => 'Misal: Stay Period Dec 2024 - Jan 2025',
    ) );
    
    $cmb_cards->add_group_field( $cards_group, array(
        'name'    => 'Terms Text',
        'id'      => 'terms',
        'type'    => 'text',
        'default' => '*Terms and Conditions apply',
    ) );

    $cmb_cards->add_group_field( $cards_group, array(
        'name' => 'Button Text',
        'id'   => 'button_text',
        'type' => 'text',
        'default' => 'Book Now'
    ) );

    $cmb_cards->add_group_field( $cards_group, array(
        'name' => 'Button URL',
        'id'   => 'button_url',
        'type' => 'text_url',
    ) );

    $cmb_cards->add_group_field( $cards_group, array(
        'name'    => 'Button Style',
        'id'      => 'button_style',
        'type'    => 'select',
        'options' => array(
            'dark' => 'Dark Forest (Deep Forest)',
            'lime' => 'Electric Lime',
        ),
        'default' => 'dark',
    ) );

}
add_action( 'cmb2_admin_init', 'register_bali_cabin_promos_cmb2_fields' );
