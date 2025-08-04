<?php
/**
 * Mercy Ships Theme Functions
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Theme setup
function mercy_ships_theme_setup() {
    // Add theme support for various features
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    
    // Add custom logo support
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ));
}
add_action('after_setup_theme', 'mercy_ships_theme_setup');

// Enqueue styles and scripts
function mercy_ships_enqueue_scripts() {
    // Enqueue style
    wp_enqueue_style('mercy-ships-style', get_stylesheet_uri());
    
    // Add custom CSS for better WordPress integration
    wp_add_inline_style('mercy-ships-style', '
        .aligncenter { display: block; margin: 0 auto; }
        .alignleft { float: left; margin-right: 20px; }
        .alignright { float: right; margin-left: 20px; }
        .screen-reader-text { display: none; }
    ');

    // Add in JS for button clicks
    wp_enqueue_script(
        'main-js',
        get_template_directory_uri() . '/main.js',
        null,
        '1.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'mercy_ships_enqueue_scripts');

// Security enhancements
function mercy_ships_remove_version() {
    return '';
}
add_filter('the_generator', 'mercy_ships_remove_version');

// Remove unnecessary WordPress features for landing page
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'rsd_link');

?>
