<?php
/**
 * Theme functions for Theon.
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

require_once get_template_directory() . '/inc/ajax-posts.php';

function Theon_setup()
{
    // Add support for various features.
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
}

add_action('after_setup_theme', 'Theon_setup');

/**--------------------------------------------------------------------------------------------- */

function theon_enqueue_scripts()
{

    // Load Bootstrap CSS first.
    wp_enqueue_style(
        'bootstrap-css',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
        array(),
        '5.3.3'
    );

    // Load theme style.css after Bootstrap.
    wp_enqueue_style(
        'theon-style',
        get_stylesheet_uri(),
        array('bootstrap-css'),
        '1.0'
    );

    // Load Bootstrap JavaScript bundle.
    wp_enqueue_script(
        'bootstrap-js',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
        array(),
        '5.3.3',
        true
    );
}
add_action('wp_enqueue_scripts', 'theon_enqueue_scripts');