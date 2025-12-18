<?php
/**
 * Mobile First E-commerce Theme functions and definitions
 */

if (!defined('_S_VERSION')) {
    define('_S_VERSION', '1.0.0');
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function mobile_first_ecommerce_setup() {
    // Add default posts and comments RSS feed links to head.
    add_theme_support('automatic-feed-links');
    
    // Let WordPress manage the document title.
    add_theme_support('title-tag');
    
    // Enable support for Post Thumbnails on posts and pages.
    add_theme_support('post-thumbnails');
    
    // Register navigation menus.
    register_nav_menus(
        array(
            'primary' => esc_html__('Primary Menu', 'mobile-first-ecommerce'),
        )
    );
    
    // Add theme support for selective refresh for widgets.
    add_theme_support('customize-selective-refresh-widgets');
    
    // Add support for core custom logo.
    add_theme_support(
        'custom-logo',
        array(
            'height'      => 40,
            'width'       => 200,
            'flex-width'  => true,
            'flex-height' => true,
        )
    );
    
    // Add support for WooCommerce
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
}
add_action('after_setup_theme', 'mobile_first_ecommerce_setup');

/**
 * Enqueue scripts and styles.
 */
function mobile_first_ecommerce_scripts() {
    // Theme stylesheet
    wp_enqueue_style('mobile-first-ecommerce-style', get_stylesheet_uri(), array(), _S_VERSION);
    
    // Google Fonts
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap', array(), null);
    
    // Theme JavaScript
    wp_enqueue_script('mobile-first-ecommerce-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true);
    
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'mobile_first_ecommerce_scripts');

/**
 * Register ACF fields if ACF is active
 */
if (class_exists('ACF')) {
    // Include ACF fields
    require get_template_directory() . '/inc/acf-fields.php';
}

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';
