<?php
// 1. Khai báo các tính năng theme hỗ trợ
function university_tech_setup() {
    // Cho phép WordPress quản lý thẻ <title>
    add_theme_support( 'title-tag' );
    
    // Hỗ trợ ảnh đại diện (Thumbnail) cho bài viết
    add_theme_support( 'post-thumbnails' );
    
    // Đăng ký các vị trí Menu (Header, Footer)
    register_nav_menus( array(
        'primary_menu' => __( 'Menu Chính (Header)', 'university-tech' ),
        'footer_menu_top'  => __( 'Menu Chân trang 1 (Khoa)', 'university-tech' ),
        'footer_menu_bottom'  => __( 'Menu Chân trang 2 (Tuyển sinh)', 'university-tech' ),
    ) );
}
add_action( 'after_setup_theme', 'university_tech_setup' );

// 2. Load file style.css và script
function university_tech_enqueue_scripts() {
    // Load file style.css chính
    wp_enqueue_style( 'university-tech-main-style', get_stylesheet_uri(), array(), '1.0' );
    
    // Load font chữ chuyên nghiệp (ví dụ: 'Open Sans')
    
    wp_enqueue_style( 'university-tech-fonts', 'https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap', array(), '1.0' );
    wp_enqueue_style( 'font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0' );
}
add_action( 'wp_enqueue_scripts', 'university_tech_enqueue_scripts' );
// Đăng ký Custom Post Type: Ngành Học
function university_tech_custom_post_types() {
    register_post_type('nganh_hoc', array(
        'labels' => array(
            'name'          => 'Các Ngành Học',
            'singular_name' => 'Ngành Học',
            'add_new_item'  => 'Thêm Ngành Học Mới',
            'edit_item'     => 'Sửa Ngành Học',
            'all_items'     => 'Tất cả Ngành Học'
        ),
        'public'       => true,
        'has_archive'  => true,
        'menu_icon'    => 'dashicons-welcome-learn-more', // Icon chiếc mũ cử nhân
        'supports'     => array('title', 'editor', 'thumbnail', 'excerpt'),
        'rewrite'      => array('slug' => 'nganh-hoc'), // Đường dẫn url
    ));
}
add_action('init', 'university_tech_custom_post_types');