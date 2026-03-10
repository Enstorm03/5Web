<?php
function giu_theme_setup(){
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    register_nav_menus(array(
        'primary' => 'Primary Menu'
    ));
}
add_action('after_setup_theme','giu_theme_setup');

function giu_enqueue(){
    wp_enqueue_style('google-font','https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600&display=swap');
    wp_enqueue_style('style',get_stylesheet_uri());
}
add_action('wp_enqueue_scripts','giu_enqueue');