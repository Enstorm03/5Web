<?php get_header(); ?>

<main class="container single-layout mt-40">
    
    <div class="single-main-content">
        <?php while (have_posts()) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                
                <header class="entry-header mb-20">
                    <h1 class="entry-title"><?php the_title(); ?></h1>
                    <div class="entry-meta">
                        <span><i class="far fa-calendar-alt"></i> <?php echo get_the_date(); ?></span>
                        <span><i class="far fa-user"></i> Đăng bởi: <?php the_author(); ?></span>
                        <span><i class="far fa-folder-open"></i> <?php the_category(', '); ?></span>
                    </div>
                </header>
                
                <?php if (has_post_thumbnail()) { ?>
                    <div class="entry-thumbnail mb-20">
                        <?php the_post_thumbnail('full', ['class' => 'featured-img']); ?>
                    </div>
                <?php } ?>
                
                <div class="entry-content">
                    <?php the_content(); ?>
                </div>

            </article>
        <?php endwhile; ?>
    </div>

    <aside class="single-sidebar">
        <div class="sidebar-widget">
            <h3 class="widget-title">Tin Tức Mới Nhất</h3>
            <ul class="recent-posts-list">
                <?php
                // Lấy 5 bài viết mới nhất (trừ bài đang đọc)
                $recent_posts = new WP_Query(array(
                    'post_type'      => 'post',
                    'posts_per_page' => 5,
                    'post__not_in'   => array(get_the_ID()) // Không hiển thị lại bài đang xem
                ));

                if ($recent_posts->have_posts()) :
                    while ($recent_posts->have_posts()) : $recent_posts->the_post(); ?>
                        <li>
                            <div class="recent-post-item">
                                <?php if (has_post_thumbnail()) { ?>
                                    <div class="recent-thumb">
                                        <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('thumbnail'); ?></a>
                                    </div>
                                <?php } ?>
                                <div class="recent-info">
                                    <h4><a href="<?php the_permalink(); ?>"><?php echo wp_trim_words(get_the_title(), 10); ?></a></h4>
                                    <span class="recent-date"><?php echo get_the_date('d/m/Y'); ?></span>
                                </div>
                            </div>
                        </li>
                    <?php endwhile;
                    wp_reset_postdata();
                endif;
                ?>
            </ul>
        </div>
        
        <div class="sidebar-widget widget-contact bg-light text-center">
            <h3>Hỗ Trợ Tuyển Sinh</h3>
            <p>Hotline: <strong>028 3850 5520</strong></p>
            <p>Email: contact@tech.edu.vn</p>
            <a href="#" class="btn btn-primary" style="width: 100%; box-sizing: border-box;">Nhắn tin tư vấn</a>
        </div>
    </aside>

</main>

<?php get_footer(); ?>