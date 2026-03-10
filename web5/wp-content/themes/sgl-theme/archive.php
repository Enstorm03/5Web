<?php get_header(); ?>

<main class="container" style="padding: 50px 0; min-height: 500px;">
    
    <header class="archive-header" style="margin-bottom: 40px; border-bottom: 2px solid var(--sgl-green); padding-bottom: 10px;">
        <h1 class="archive-title" style="text-transform: uppercase; font-size: 1.8em; color: var(--text-color); margin: 0;">
            CHUYÊN MỤC: <?php single_cat_title(); ?>
        </h1>
    </header>

    <div class="archive-list">
        <?php if ( have_posts() ) : ?>
            <?php while ( have_posts() ) : the_post(); ?>
                
                <article class="service-list-item">
                    <div class="service-thumb">
                        <a href="<?php the_permalink(); ?>">
                            <?php 
                            if (has_post_thumbnail()) {
                                the_post_thumbnail('medium');
                            } else {
                                echo '<img src="https://via.placeholder.com/350x220?text=SGL+Image" alt="SGL">';
                            } 
                            ?>
                        </a>
                    </div>
                    
                    <div class="service-content">
                        <h2 class="service-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h2>
                        <div class="service-excerpt">
                            <?php echo wp_trim_words(get_the_excerpt(), 45, '...'); ?>
                        </div>
                        <a href="<?php the_permalink(); ?>" class="btn-readmore">Read more</a>
                    </div>
                </article>

            <?php endwhile; ?>
            
            <div class="pagination">
                <?php echo paginate_links( array(
                    'prev_text' => '« Trước',
                    'next_text' => 'Sau »',
                ) ); ?>
            </div>

        <?php else : ?>
            <p>Chưa có bài viết nào trong chuyên mục này.</p>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>