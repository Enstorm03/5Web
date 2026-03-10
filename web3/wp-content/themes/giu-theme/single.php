<?php get_header(); ?>

<section class="section">
<?php if(have_posts()):
while(have_posts()):the_post(); ?>

<h1><?php the_title(); ?></h1>
<p><?php the_date(); ?> | <?php the_author(); ?></p>

<?php if(has_post_thumbnail()) the_post_thumbnail('large'); ?>

<div>
<?php the_content(); ?>
</div>

<?php endwhile; endif; ?>
</section>

<?php get_footer(); ?>