<?php
function my_theme_scripts() {

    wp_enqueue_style(
        'theme-style',
        get_template_directory_uri() . '/assets/css/style.css',
        array(),
        filemtime(get_template_directory() . '/assets/css/style.css'),
        'all'
    );

    // Bootstrap CSS
    wp_enqueue_style(
        'bootstrap-css',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css',
        array(),
        '5.3.2'
    );

    wp_enqueue_style(
        'responsive-style',
        get_template_directory_uri() . '/assets/css/responsive.css',
        array('theme-style'),
        filemtime(get_template_directory() . '/assets/css/responsive.css'),
        'all'
    );

    wp_enqueue_style(
        'icons',
        get_template_directory_uri() . '/assets/css/custom-icon.css',
        array('theme-style'),
        filemtime(get_template_directory() . '/assets/css/custom-icon.css'),
        'all'
    );

    // Main JS
    wp_enqueue_script(
        'theme-main-js',
        get_template_directory_uri() . '/assets/js/main.js',
        array('jquery'),
        filemtime(get_template_directory() . '/assets/js/main.js'),
        true
    );

    // Bootstrap JS (required for offcanvas)
    wp_enqueue_script(
        'bootstrap-js',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js',
        array('jquery'),
        '5.3.2',
        true
    );
}
add_action('wp_enqueue_scripts', 'my_theme_scripts');

// functions.php

if ( ! function_exists( 'fetch_parks_data' ) ) {
    function fetch_parks_data( $type = '' ) {
        // Example dummy return (replace with real logic)
        return array();
    }
}



function mytheme_supports() {
    add_theme_support( 'custom-logo', array(
        'height'      => 100,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
}
add_action( 'after_setup_theme', 'mytheme_supports' );


function my_theme_menus(){
    register_nav_menus([
        'top-menu'      => 'Top Menu',
        'primary-menu'  => 'Primary Menu',
        'footer-menu'   => 'Footer Menu'
    ]);
}
add_action('init', 'my_theme_menus');

add_theme_support('post-thumbnails');


// add_action('acf/init', function() {
//     require get_template_directory() . '/blocks/blocks-list.php';
// });

add_action('init', function () {
    register_block_type( get_template_directory() . '/blocks/an-hero-block' );
});
add_action('init', function () {
    register_block_type( get_template_directory() . '/blocks/an-image-text-block' );
});
add_action('init', function () {
    register_block_type( get_template_directory() . '/blocks/an-news-stories-block' );
});
add_action('init', function () {
    register_block_type( get_template_directory() . '/blocks/an-fap-block' );
});
add_action('init', function () {
    register_block_type( get_template_directory() . '/blocks/an-access-calendar-block' );
});


