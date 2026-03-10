<?php get_header(); ?>

<main id="main-content" class="container archive-programs">
    <header class="page-header text-center">
        <h1>Danh Sách Chương Trình Đào Tạo</h1>
        <p>Khám phá các khoa và chuyên ngành đa dạng tại trường.</p>
    </header>

    <div class="grid-layout mt-40">
        <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" class="card program-card">
                <?php if ( has_post_thumbnail() ) { ?>
                    <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('medium'); ?></a>
                <?php } ?>
                <div class="program-content">
                    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                    <div><?php the_excerpt(); ?></div>
                    <a href="<?php the_permalink(); ?>" class="btn-readmore">Xem chi tiết &rarr;</a>
                </div>
            </article>
        <?php endwhile;
            the_posts_pagination( array( 'mid_size' => 2, 'prev_text' => '&laquo; Trước', 'next_text' => 'Sau &raquo;' ) );
        else : echo '<p>Hệ thống đang cập nhật danh sách ngành học.</p>'; endif; ?>
    </div>
</main>

<?php get_footer(); ?>