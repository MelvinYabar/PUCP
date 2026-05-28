<?php

function pucp_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'gallery', 'caption'));
    register_nav_menus(array(
        'primary' => 'Menu principal',
        'footer' => 'Menu footer',
    ));
}
add_action('after_setup_theme', 'pucp_theme_setup');

function pucp_enqueue_assets() {
    wp_enqueue_style('pucp-style', get_stylesheet_uri(), array(), '1.0');
}
add_action('wp_enqueue_scripts', 'pucp_enqueue_assets');
