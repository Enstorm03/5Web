<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<header>
<div class="logo">
<a href="<?php echo home_url(); ?>" style="color:#fff;">
GLOBAL INTERNATIONAL UNIVERSITY
</a>
</div>

<nav>
<?php
wp_nav_menu(array(
'theme_location'=>'primary'
));
?>
</nav>
</header>