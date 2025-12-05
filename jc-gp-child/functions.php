<?php
/**
 * JC GP Child Theme Functions
 *
 * @package JC_GP_Child
 */

// Enqueue parent and child styles
function jc_gp_child_enqueue_styles() {
    wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
    wp_enqueue_style( 'child-style', get_stylesheet_directory_uri() . '/style.css', array( 'parent-style' ), wp_get_theme()->get('Version') );
}
add_action( 'wp_enqueue_scripts', 'jc_gp_child_enqueue_styles' );

// Enqueue mobile menu script
function jc_gp_child_enqueue_scripts() {
    wp_enqueue_script( 'jc-mobile-menu', get_stylesheet_directory_uri() . '/assets/mobile-menu.js', array(), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'jc_gp_child_enqueue_scripts' );

// Add theme support for custom features if needed
function jc_gp_child_setup() {
    // Add support for custom logo if needed
    add_theme_support( 'custom-logo' );
    
    // Add support for post thumbnails
    add_theme_support( 'post-thumbnails' );
}
add_action( 'after_setup_theme', 'jc_gp_child_setup' );