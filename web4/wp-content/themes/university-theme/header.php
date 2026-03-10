<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    
    <div class="top-bar">
        <div class="container">
            <div class="top-bar-links">
                <a href="#">Cựu sinh viên</a>
                <a href="#">Tuyển dụng</a>
                <span>📞 Hotline: 028 3850 5520</span>
            </div>
        </div>
    </div>

    <header class="main-header">
        <div class="container">
            <div class="logo">
                <img src="<?php echo get_template_directory_uri(); ?>/Enstorm.jpg" alt="Logo ENSTORM" class="enstorm-logo">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                    ĐẠI HỌC <span>E</span>
                </a>
            </div>
            
            <nav class="main-navigation">
                <?php
                // Hiển thị Menu Chính đã đăng ký ở functions.php
                wp_nav_menu( array(
                    'theme_location' => 'primary_menu',
                    'container'      => false,
                    'fallback_cb'    => false
                ) );
                ?>
            </nav>
        </div>
    </header>