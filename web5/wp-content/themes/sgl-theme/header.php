<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php wp_title('|', true, 'right'); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    
    <div class="top-bar">
        <div class="container">
            <div class="top-bar-left">
                <span><i class="fas fa-phone-alt"></i> 1900 1234</span>
                <span><i class="fas fa-envelope"></i> thietkesanvuon@demo.123</span>
            </div>
            <div class="top-bar-right">
                <span><i class="far fa-calendar-alt"></i> 8:00 – 18:00 hàng ngày</span>
            </div>
        </div>
    </div>

    <header class="site-header">
        <div class="container">
            <div class="logo">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <h1 style="color: var(--sgl-green); margin: 0; font-size: 2.5em; font-weight: 900; letter-spacing: 2px;">Enstorm</h1>
                </a>
            </div>
            
            <nav class="main-navigation">
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'primary_menu',
                    'container'      => false,
                    'fallback_cb'    => false
                ) );
                ?>
            </nav>
        </div>
    </header>