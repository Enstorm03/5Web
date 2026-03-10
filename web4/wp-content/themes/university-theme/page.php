<?php get_header(); ?>

<main class="container page-content">
    <?php while (have_posts()) : the_post(); ?>
        <article id="page-<?php the_ID(); ?>">
            <header class="page-header text-center">
                <h1><?php the_title(); ?></h1>
            </header>
            
            <div class="entry-content mt-40">
                <?php if (has_post_thumbnail()) { the_post_thumbnail('large', ['class' => 'featured-img']); } ?>
                <?php the_content(); ?>
            </div>
        </article>
    <?php endwhile; ?>
</main>

<?php get_footer(); ?>