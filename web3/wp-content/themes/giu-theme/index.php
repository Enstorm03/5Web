<?php get_header(); ?>

<section class="hero">
<div>
<h1>Shaping Global Leaders</h1>
<p>World-class education. Research excellence.</p>
</div>
</section>

<section class="section">
<h2>Latest News</h2>

<div class="blog-grid">

<?php
$query = new WP_Query(array('posts_per_page'=>3));
if($query->have_posts()):
while($query->have_posts()):$query->the_post();
?>

<div class="blog-card">
<?php if(has_post_thumbnail()) the_post_thumbnail('medium'); ?>
<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
<p><?php echo wp_trim_words(get_the_excerpt(),20); ?></p>
</div>

<?php endwhile; endif; wp_reset_postdata(); ?>

</div>
</section>

<?php get_footer(); ?>