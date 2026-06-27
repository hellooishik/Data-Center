<?php
/**
 * Xnetwork functions and definitions
 */

function xnetwork_scripts() {
    // Enqueue the main stylesheet
    wp_enqueue_style( 'xnetwork-style', get_stylesheet_uri() );
    
    // Enqueue Google Fonts
    wp_enqueue_style( 'xnetwork-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap', array(), null );

    // Enqueue the main script
    wp_enqueue_script( 'xnetwork-script', get_template_directory_uri() . '/script.js', array(), '1.0', true );
}
add_action( 'wp_enqueue_scripts', 'xnetwork_scripts' );

function xnetwork_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
}
add_action( 'after_setup_theme', 'xnetwork_setup' );
