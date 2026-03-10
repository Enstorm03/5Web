<?php get_header(); ?>

<section class="hero-section" style="background-image: url('https://images.unsplash.com/photo-1541339907198-e08756dedf3f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80')">
    <div class="container">
        <div class="hero-content text-center">
            <h1>Phát triển tư duy, <br>Kiến tạo tương lai</h1>
            <p>Môi trường học tập tiêu chuẩn quốc tế với các ngành công nghệ mũi nhọn.</p>
            <a href="dang-ky-xet-tuyen-truc-tuyen/" class="btn btn-primary">Xem Thông Tin Tuyển Sinh</a>
        </div>
    </div>
</section>
<section class="programs-section mb-20">
        <div class="section-title text-center mb-20">
            <h2>CHƯƠNG TRÌNH ĐÀO TẠO</h2>
            <p>Khám phá các khối ngành công nghệ mũi nhọn tại Đại học TECH</p>
        </div>
        
        <div class="programs-grid">
            <?php
            // Lấy 6 ngành học mới nhất để đưa ra trang chủ
            $programs = new WP_Query(array(
                'post_type'      => 'nganh_hoc',
                'posts_per_page' => 6
            ));

            if ($programs->have_posts()) :
                while ($programs->have_posts()) : $programs->the_post(); ?>
                    <div class="program-card card text-center">
                        <div class="program-icon">
                            <?php 
                            // Nếu có ảnh đại diện thì hiện ảnh, không thì hiện icon mặc định
                            if (has_post_thumbnail()) {
                                echo '<div class="program-thumb-wrap">';
                                the_post_thumbnail('thumbnail');
                                echo '</div>';
                            } else {
                                echo '<i class="fas fa-laptop-code"></i>';
                            } 
                            ?>
                        </div>
                        <h3 class="card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <div class="card-excerpt">
                            <?php echo wp_trim_words(get_the_excerpt(), 15); ?>
                        </div>
                        <a href="<?php the_permalink(); ?>" class="btn-readmore">Xem chi tiết <i class="fas fa-arrow-right"></i></a>
                    </div>
                <?php endwhile;
                wp_reset_postdata();
            else :
                echo '<p class="text-center" style="grid-column: 1/-1;">Đang cập nhật chương trình học...</p>';
            endif;
            ?>
        </div>
        
        <div class="text-center mt-40">
             <a href="<?php echo get_post_type_archive_link('nganh_hoc'); ?>" class="btn btn-primary">Xem Tất Cả Các Ngành</a>
        </div>
    </section>

<main class="container main-content mt-40">
    <div class="section-title text-center mb-20">
        <h2>TIN TỨC & SỰ KIỆN</h2>
    </div>
    
    <?php
    // Vòng lặp lấy 3 bài viết mới nhất
    $news_query = new WP_Query( array(
        'post_type'      => 'post',
        'posts_per_page' => 3
    ) );

    if ( $news_query->have_posts() ) :
        echo '<div class="news-grid">';
        while ( $news_query->have_posts() ) : $news_query->the_post(); ?>
            <article class="news-card card">
                <?php if ( has_post_thumbnail() ) { the_post_thumbnail('medium'); } ?>
                <div class="entry-meta"><?php echo get_the_date(); ?></div>
                <h3 class="card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                <div class="card-excerpt"><?php the_excerpt(); ?></div>
            </article>
        <?php endwhile;
        echo '</div>';
        wp_reset_postdata();
    else :
        echo '<p>Chưa có tin tức mới.</p>';
    endif;
    ?>
</main>

<?php get_footer(); ?>