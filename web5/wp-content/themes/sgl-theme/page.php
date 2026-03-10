<?php get_header(); ?>

<main class="container" style="min-height: 400px; padding: 50px 0;">
    <?php
    // Vòng lặp thần thánh của WordPress để lấy dữ liệu từ Admin
    while ( have_posts() ) : the_post(); ?>
        
        <h1 class="page-title" style="margin-bottom: 30px; color: var(--text-color); text-transform: uppercase; font-size: 2em;">
            <?php the_title(); ?>
        </h1>
        
        <div class="page-content" style="line-height: 1.8; font-size: 1.05em;">
            <?php the_content(); ?>
        </div>

    <?php endwhile; ?>
</main>

<?php get_footer(); ?>