<?php get_header(); ?>

<main class="container" style="min-height: 400px; padding: 50px 0;">
    <div class="single-post-wrapper" style="max-width: 900px; margin: 0 auto;">
        
        <?php while ( have_posts() ) : the_post(); ?>
            
            <h1 class="post-title" style="color: var(--sgl-green); margin-bottom: 15px; font-size: 2.2em; text-transform: uppercase;">
                <?php the_title(); ?>
            </h1>

            <div class="post-meta" style="color: #888; font-size: 0.95em; margin-bottom: 30px; border-bottom: 1px solid #eee; padding-bottom: 15px;">
                <i class="far fa-calendar-alt"></i> Ngày đăng: <?php echo get_the_date(); ?>
            </div>
            
            <div class="post-content" style="line-height: 1.8; font-size: 1.1em; color: var(--text-color);">
                <?php the_content(); ?>
            </div>

        <?php endwhile; ?>
        
    </div>
</main>

<?php get_footer(); ?>