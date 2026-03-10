<?php get_header(); ?>

<section class="section">
<h1>University News</h1>

<div class="blog-grid">

<?php if(have_posts()):
while(have_posts()):the_post(); ?>

<div class="blog-card">
<?php if(has_post_thumbnail()) the_post_thumbnail('medium'); ?>
<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
<p><?php the_excerpt(); ?></p>
</div>

<?php endwhile; endif; ?>

</div>
</section>

<?php get_footer(); ?>