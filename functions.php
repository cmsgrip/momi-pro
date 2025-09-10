<?php
/**
 * Momi Pro functions and definitions
 *
 * @package Momi Pro
 */

if (!defined('MOMI_PRO_VERSION')) {
    define('MOMI_PRO_VERSION', '1.0.0');
}

if (!function_exists('momi_pro_setup')) :
    function momi_pro_setup() {
        load_theme_textdomain('momi-pro', get_template_directory() . '/languages');
        add_theme_support('automatic-feed-links');
        add_theme_support('title-tag');
        add_theme_support('post-thumbnails');
        
        register_nav_menus(array(
            'menu-1' => esc_html__('Primary', 'momi-pro'),
        ));
        
        add_theme_support('html5', array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        ));
        
        // Add WooCommerce support
        add_theme_support('woocommerce');
        add_theme_support('wc-product-gallery-zoom');
        add_theme_support('wc-product-gallery-lightbox');
        add_theme_support('wc-product-gallery-slider');
    }
endif;
add_action('after_setup_theme', 'momi_pro_setup');

function momi_pro_scripts() {
    wp_enqueue_style('momi-pro-style', get_stylesheet_uri(), array(), MOMI_PRO_VERSION);
    wp_enqueue_style('momi-pro-woocommerce', get_template_directory_uri() . '/assets/css/woocommerce.css', array(), MOMI_PRO_VERSION);
    
    // Enqueue Font Awesome
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');
    
    // Enqueue custom JavaScript
    wp_enqueue_script('momi-pro-custom', get_template_directory_uri() . '/assets/js/custom.js', array('jquery'), MOMI_PRO_VERSION, true);
    
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'momi_pro_scripts');

// Add widget support
function momi_pro_widgets_init() {
    register_sidebar(array(
        'name'          => esc_html__('Sidebar', 'momi-pro'),
        'id'            => 'sidebar-1',
        'description'   => esc_html__('Add widgets here.', 'momi-pro'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ));
    
    // Footer widgets
    register_sidebar(array(
        'name'          => esc_html__('Footer 1', 'momi-pro'),
        'id'            => 'footer-1',
        'description'   => esc_html__('Add widgets here for footer column 1.', 'momi-pro'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
    
    register_sidebar(array(
        'name'          => esc_html__('Footer 2', 'momi-pro'),
        'id'            => 'footer-2',
        'description'   => esc_html__('Add widgets here for footer column 2.', 'momi-pro'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
    
    register_sidebar(array(
        'name'          => esc_html__('Footer 3', 'momi-pro'),
        'id'            => 'footer-3',
        'description'   => esc_html__('Add widgets here for footer column 3.', 'momi-pro'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
    
    register_sidebar(array(
        'name'          => esc_html__('Footer 4', 'momi-pro'),
        'id'            => 'footer-4',
        'description'   => esc_html__('Add widgets here for footer column 4.', 'momi-pro'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'momi_pro_widgets_init');

// WooCommerce cart count update
function momi_pro_cart_count_fragments($fragments) {
    $fragments['.cart-count'] = '<span class="cart-count">' . WC()->cart->get_cart_contents_count() . '</span>';
    return $fragments;
}
add_filter('woocommerce_add_to_cart_fragments', 'momi_pro_cart_count_fragments');

// Customizer additions
// require get_template_directory() . '/inc/customizer.php';
