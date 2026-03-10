<?php get_header(); ?>

<main id="main-content" class="container mt-40">
    <div class="grid-layout">
        <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" class="card">
                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                <div class="entry-content"><?php the_excerpt(); ?></div>
            </article>
        <?php endwhile; else : echo '<p>Chưa có nội dung nào được tìm thấy.</p>'; endif; ?>
    </div>
</main>

<?php get_footer(); ?>