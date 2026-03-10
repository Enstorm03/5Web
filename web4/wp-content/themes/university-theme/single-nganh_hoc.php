<?php get_header(); ?>

<main id="main-content" class="container single-program">
    <?php while ( have_posts() ) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <header class="program-header text-center">
                <h1 class="program-title"><?php the_title(); ?></h1>
                <div class="program-meta">
                    <span class="meta-item">🎓 <strong>Hệ đào tạo:</strong> Đại học chính quy</span>
                    <span class="meta-item">⏱️ <strong>Thời gian:</strong> 4 năm</span>
                    <span class="meta-item">📜 <strong>Bằng cấp:</strong> Cử nhân / Kỹ sư</span>
                </div>
            </header>

            <div class="program-hero-image mt-40">
                <?php if ( has_post_thumbnail() ) { the_post_thumbnail('full', ['class' => 'featured-img radius-8']); } ?>
            </div>

            <div class="program-content mt-40">
                <div class="content-section">
                    <h2>Tổng quan chương trình</h2>
                    <?php the_content(); ?>
                </div>
                
                <div class="program-actions mt-40 text-center">
                    <a href="#dang-ky" class="btn btn-primary">Đăng ký tư vấn ngay</a>
                    <a href="<?php echo get_post_type_archive_link('nganh_hoc'); ?>" class="btn btn-secondary">&larr; Xem các ngành khác</a>
                </div>
            </div>
        </article>
    <?php endwhile; ?>
</main>

<?php get_footer(); ?>