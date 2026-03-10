<?php
// 1. Cài đặt các chức năng cơ bản cho theme
function sgl_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' ); // Hỗ trợ ảnh đại diện
    
    // Đăng ký vị trí Menu chính
    register_nav_menus( array(
        'primary_menu' => __( 'Menu Chính (Header)', 'sgl-theme' )
    ) );
    register_nav_menus( array(
        'primary_menu' => __( 'Menu Chính (Header)', 'sgl-theme' ),
        'footer_menu'  => __( 'Menu Dịch Vụ (Footer)', 'sgl-theme' ) // Thêm dòng này
    ) );
}
add_action( 'after_setup_theme', 'sgl_theme_setup' );

// 2. Load file style.css để web nhận diện màu sắc
function sgl_enqueue_scripts() {
    wp_enqueue_style( 'sgl-main-style', get_stylesheet_uri(), array(), '1.0' );
}
add_action( 'wp_enqueue_scripts', 'sgl_enqueue_scripts' );

?>
