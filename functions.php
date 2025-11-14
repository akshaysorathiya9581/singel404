<?php
/**
 * Singel 404 Theme Functions
 * 
 * @package Singel404
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}


function fix_mime_types($mime)
{
	$mime['svg'] = 'image/svg+xml';
	return $mime;
}
add_filter('upload_mimes', 'fix_mime_types');

/**
 * Theme Setup
 */
function singel404_setup() {
    // Add theme support for title tag
    add_theme_support('title-tag');
    
    // Add theme support for post thumbnails
    add_theme_support('post-thumbnails');
    
    // Add theme support for custom logo
    add_theme_support('custom-logo', array(
        'height'      => 175,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    
    // Add theme support for HTML5 markup
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'singel404'),
    ));
    
    // Set content width
    if (!isset($content_width)) {
        $content_width = 1440;
    }
}
add_action('after_setup_theme', 'singel404_setup');

/**
 * Enqueue Scripts and Styles
 */
function singel404_scripts() {
    // Enqueue main stylesheet
    wp_enqueue_style('singel404-style', get_stylesheet_uri(), array(), '1.0.0');
    
    // Enqueue fonts stylesheet
    wp_enqueue_style('singel404-fonts', get_template_directory_uri() . '/assets/fonts/stylesheet.css', array(), '1.0.0');
    
    // Enqueue custom CSS
    wp_enqueue_style('singel404-custom', get_template_directory_uri() . '/assets/css/custom.css', array('singel404-style'), '1.0.0');
    
    // Enqueue custom JavaScript (if needed)
    wp_enqueue_script('singel404-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), '1.0.0', true);
    
    // Localize script for AJAX (if needed)
    wp_localize_script('singel404-main', 'singel404Ajax', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('singel404_nonce'),
    ));
}
add_action('wp_enqueue_scripts', 'singel404_scripts');

/**
 * ACF Helper Functions
 */

/**
 * Get ACF field value with fallback
 * 
 * @param string $field_name Field name
 * @param mixed  $default     Default value if field is empty
 * @param int    $post_id     Post ID (optional)
 * @return mixed Field value or default
 */
function singel404_get_field($field_name, $default = '', $post_id = null) {
    if (function_exists('get_field')) {
        $value = get_field($field_name, $post_id);
        return !empty($value) ? $value : $default;
    }
    return $default;
}

/**
 * Display ACF field value
 * 
 * @param string $field_name Field name
 * @param mixed  $default     Default value if field is empty
 * @param int    $post_id     Post ID (optional)
 */
function singel404_the_field($field_name, $default = '', $post_id = null) {
    echo singel404_get_field($field_name, $default, $post_id);
}

/**
 * Get ACF image with proper WordPress image handling
 * 
 * @param string $field_name Field name
 * @param string $size       Image size
 * @param int    $post_id    Post ID (optional)
 * @return string Image URL or empty string
 */
function singel404_get_image($field_name, $size = 'full', $post_id = null) {
    if (function_exists('get_field')) {
        $image = get_field($field_name, $post_id);
        
        if (is_array($image)) {
            // ACF returns array with image data
            return isset($image['sizes'][$size]) ? $image['sizes'][$size] : $image['url'];
        } elseif (is_numeric($image)) {
            // ACF returns attachment ID
            $image_url = wp_get_attachment_image_src($image, $size);
            return $image_url ? $image_url[0] : '';
        } elseif (is_string($image)) {
            // ACF returns URL string
            return $image;
        }
    }
    return '';
}

/**
 * Get ACF repeater field
 * 
 * @param string $field_name Field name
 * @param int    $post_id    Post ID (optional)
 * @return array Repeater rows or empty array
 */
function singel404_get_repeater($field_name, $post_id = null) {
    if (function_exists('have_rows')) {
        $rows = array();
        if (have_rows($field_name, $post_id)) {
            while (have_rows($field_name, $post_id)) {
                the_row();
                $row = array();
                foreach (get_row() as $key => $value) {
                    $row[$key] = $value;
                }
                $rows[] = $row;
            }
        }
        return $rows;
    }
    return array();
}

/**
 * Check if ACF is active
 * 
 * @return bool True if ACF is active
 */
function singel404_acf_active() {
    return function_exists('get_field');
}

/**
 * Register ACF Options Page (if ACF Pro is active)
 */
if (function_exists('acf_add_options_page')) {
    acf_add_options_page(array(
        'page_title' => 'Theme Settings',
        'menu_title' => 'Theme Settings',
        'menu_slug'  => 'theme-settings',
        'capability' => 'edit_posts',
        'redirect'   => false,
    ));
}

/**
 * Add custom body classes
 */
function singel404_body_classes($classes) {
    // Add page slug to body class
    if (is_singular()) {
        global $post;
        $classes[] = 'page-' . $post->post_name;
    }
    
    return $classes;
}
add_filter('body_class', 'singel404_body_classes');

/**
 * Custom excerpt length
 */
function singel404_excerpt_length($length) {
    return 30;
}
add_filter('excerpt_length', 'singel404_excerpt_length');

/**
 * Custom excerpt more
 */
function singel404_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'singel404_excerpt_more');

/**
 * Register widget areas
 */
function singel404_widgets_init() {
    register_sidebar(array(
        'name'          => __('Footer Widget Area', 'singel404'),
        'id'            => 'footer-widget-area',
        'description'   => __('Add widgets here to appear in your footer.', 'singel404'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'singel404_widgets_init');


