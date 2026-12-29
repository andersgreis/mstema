<?php
/**
 * Momentus Shift theme functions
 */

if (!defined('ABSPATH')) {
    exit;
}

// Include custom functions
require_once get_template_directory() . '/inc/menu.php';

// Theme setup
function momentus_shift_setup() {
    // Add theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array(
        'height'      => 36,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'momentus-shift'),
        'footer'  => __('Footer Menu', 'momentus-shift'),
    ));
}
add_action('after_setup_theme', 'momentus_shift_setup');

// Enqueue scripts and styles
function momentus_shift_scripts() {
    // Google Fonts - Inter + Source Serif 4
    wp_enqueue_style(
        'momentus-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Source+Serif+4:opsz,wght@8..60,400;8..60,600;8..60,700&display=swap',
        array(),
        null
    );
    
    // Main stylesheet
    wp_enqueue_style(
        'momentus-style',
        get_stylesheet_uri(),
        array('momentus-fonts'),
        wp_get_theme()->get('Version')
    );
    
    // Main JS
    wp_enqueue_script(
        'momentus-script',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        wp_get_theme()->get('Version'),
        true
    );
}
add_action('wp_enqueue_scripts', 'momentus_shift_scripts');

// Excerpt length
function momentus_shift_excerpt_length($length) {
    return 25;
}
add_filter('excerpt_length', 'momentus_shift_excerpt_length');

// Add custom image sizes
add_image_size('card-thumb', 400, 250, true);
add_image_size('hero-thumb', 600, 400, true);
