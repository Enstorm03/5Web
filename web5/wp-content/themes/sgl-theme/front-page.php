<?php get_header(); ?>

<main class="site-main">

    <section class="home-hero" style="background: url('http://mau101.thuvienwebqcv.vn/wp-content/uploads/2020/12/thiet-ke-thi-cong-thac-nuoc-3-san-vuon-a-dong.jpg') no-repeat center center/cover;">
        <div class="hero-overlay">
            <h2 class="hero-title">Thiết kế sân vườn</h2>
        </div>
    </section>

    <section class="home-stats-cta">
        <div class="cta-top-bg">
            <div class="container cta-flex">
                <div class="cta-text">
                    <h3>Hãy để Enstorm<br>xây dựng sân vườn trong mơ của bạn !</h3>
                </div>
                <div class="cta-contact">
                    <p>Gọi ngay</p>
                    <p class="phone">1900 1234</p>
                    <p>Hoặc</p>
                    <a href="#" class="btn-outline-white">Đăng Kí Tư Vấn</a>
                </div>
            </div>
        </div>
        <div class="container relative-stats">
            <div class="stats-box">
                <div class="stat-item">
                    <h4>5+</h4>
                    <p>Năm kinh nghiệm</p>
                </div>
                <div class="stat-item">
                    <h4>55</h4>
                    <p>Khách hàng hài lòng</p>
                </div>
                <div class="stat-item">
                    <h4>58+</h4>
                    <p>Công trình đã thực hiện</p>
                </div>
                <div class="stat-item">
                    <h4>28+</h4>
                    <p>Đội ngũ chuyên môn</p>
                </div>
            </div>
        </div>
    </section>

    <section class="home-about-v2 container" style="padding: 80px 15px;">
        <div class="about-flex">
            <div class="about-text-col">
                <span class="sub-heading">Về chúng tôi</span>
                <h2 class="section-title">THIẾT KẾ SÂN VƯỜN ENSTORM</h2>
                <div class="title-leaf-divider"></div>
                <p>Enstorm chuyên thiết kế cảnh quan, thiết kế sân vườn, thiết kế vườn Nhật, thiết kế hồ cá Koi, thi công cảnh quan, thi công sân vườn...</p>
                <p>Chúng tôi hoạt động trong lĩnh vực tư vấn <strong>thiết kế cảnh quan, thiết kế sân vườn, thi công sân vườn biệt thự, thiết kế vườn Nhật...</strong></p>
                <p>Với nhiều năm kinh nghiệm về thiết kế và thi công cảnh quan đặc biệt là thiết kế sân vườn biệt thự... chúng tôi đã thi công cảnh quan cho nhiều dự án lớn trên khắp cả nước.</p>
                <div class="quote-box">
                    <i class="fas fa-quote-left"></i>
                    <p><strong>"Luôn đem lại cho khách hàng sự sáng tạo trong thiết kế cảnh quan, thi công cảnh quan chuyên nghiệp và hậu mãi"</strong></p>
                </div>
            </div>
            <div class="about-img-col">
                <img src="https://images.unsplash.com/photo-1584622650111-993a426fbf0a?q=80&w=800" alt="Về chúng tôi Enstorm">
            </div>
        </div>
    </section>
<section class="home-services" style="background: #f9f9f9; padding: 60px 0;">
        <div class="container">
            <div class="text-center" style="text-align: center; margin-bottom: 40px;">
                <h2 class="section-title">DỊCH VỤ CHÍNH CỦA ENSTORM</h2>
                <div class="title-leaf-divider mx-auto"></div>
                <p style="color: #666; margin-top: 15px;">Với hơn 8 năm kinh nghiệm, Enstorm tự tin mang đến cho khách hàng những dịch vụ, giải pháp hoàn hảo và phù hợp nhất</p>
            </div>
            
            <div class="services-grid">
                <?php
                // Gọi 3 bài viết mới nhất từ chuyên mục có slug là 'dich-vu'
                $services_query = new WP_Query(array(
                    'category_name'  => 'dich-vu', // CHÚ Ý: Đảm bảo đường dẫn (slug) chuyên mục của bạn là 'dich-vu'
                    'posts_per_page' => 3
                ));

                if ($services_query->have_posts()) :
                    while ($services_query->have_posts()) : $services_query->the_post(); ?>
                        
                        <div class="service-card">
                            <a href="<?php the_permalink(); ?>">
                                <?php 
                                if (has_post_thumbnail()) {
                                    the_post_thumbnail('medium_large');
                                } else {
                                    echo '<img src="https://via.placeholder.com/600x400?text=ENSTORM+Dich+Vu" alt="Dịch vụ Enstorm">';
                                } 
                                ?>
                            </a>
                            <div class="service-card-body">
                                <h3><a href="<?php the_permalink(); ?>" style="color: inherit;"><?php the_title(); ?></a></h3>
                                <a href="<?php the_permalink(); ?>" class="btn-gradient">Chi tiết dịch vụ</a>
                            </div>
                        </div>

                    <?php endwhile;
                    wp_reset_postdata();
                else :
                    echo '<p style="text-align:center; width: 100%;">Đang cập nhật dịch vụ...</p>';
                endif;
                ?>
            </div>
        </div>
    </section>

    <section class="home-projects-v2 container" style="padding: 60px 15px;">
        <div class="projects-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; flex-wrap: wrap; gap: 20px;">
            <div class="proj-title">
                <h2 class="section-title">Dự Án Nổi Bật</h2>
                <div class="title-leaf-divider"></div>
            </div>
            <div class="proj-desc" style="max-width: 400px; color: #555;">
                <p>Chúng tôi đã hoàn thành hơn 50 dự án lớn nhỏ. Bao gồm lên ý tưởng, thiết kế concept và thi công, bàn giao công trình.</p>
            </div>
            <a href="<?php echo get_category_link(get_category_by_slug('du-an')->term_id); ?>" class="btn-readmore" style="border-radius: 4px;">Xem toàn bộ dự án</a>
        </div>
        
        <?php
        // Gọi 3 bài viết mới nhất từ chuyên mục 'du-an'
        $projects_query = new WP_Query(array(
            'category_name'  => 'du-an', // CHÚ Ý: Đảm bảo đường dẫn (slug) chuyên mục của bạn là 'du-an'
            'posts_per_page' => 3
        ));

        if ($projects_query->have_posts()) :
            echo '<div class="projects-custom-grid">';
            $count = 0;
            
            while ($projects_query->have_posts()) : $projects_query->the_post();
                
                // Bài viết ĐẦU TIÊN (hiển thị to bên trái)
                if ($count == 0) { ?>
                    <div class="proj-large">
                        <a href="<?php the_permalink(); ?>" style="display: block; width: 100%; height: 100%;">
                            <?php 
                            if (has_post_thumbnail()) {
                                the_post_thumbnail('large');
                            } else {
                                echo '<img src="https://via.placeholder.com/800x600?text=ENSTORM+Du+An" alt="Dự án Enstorm">';
                            } 
                            ?>
                            <div class="proj-tag-overlay">
                                <span class="tag">Dự án</span>
                                <h4><?php the_title(); ?></h4>
                            </div>
                        </a>
                    </div>
                    <div class="proj-small-list"> <?php 
                } 
                // Bài viết THỨ 2 và 3 (hiển thị nhỏ bên phải)
                else { ?>
                    <div class="proj-small-item">
                        <a href="<?php the_permalink(); ?>" style="display: flex; gap: 20px; text-decoration: none;">
                            <?php 
                            if (has_post_thumbnail()) {
                                the_post_thumbnail('medium');
                            } else {
                                echo '<img src="https://via.placeholder.com/400x300?text=ENSTORM+Du+An">';
                            } 
                            ?>
                            <div class="proj-info">
                                <div><span class="tag">Dự án</span></div>
                                <h4 style="color: #333; transition: 0.3s;"><?php the_title(); ?></h4>
                            </div>
                        </a>
                    </div>
                <?php 
                }
                
                $count++;
            endwhile;
            
            if ($count > 0) {
                echo '</div>'; // Đóng cột bên phải (proj-small-list)
            }
            echo '</div>'; // Đóng projects-custom-grid
            
            wp_reset_postdata();
        else :
            echo '<p>Đang cập nhật dự án...</p>';
        endif;
        ?>
    </section>

    <section class="home-process" style="padding: 60px 0; background: #fff;">
        <div class="container text-center">
            <h2 class="section-title">Quy Trình Thực Hiện</h2>
            <div class="title-leaf-divider mx-auto"></div>
            <p style="color: #666; margin-bottom: 50px;">Enstorm luôn đưa ra một quy trình đơn giản, đầy đủ và chi tiết nhất cho khách hàng</p>
            
            <div class="process-grid">
                <div class="process-step">
                    <div class="icon-box"><i class="fas fa-comments"></i></div>
                    <h3>Lên ý tưởng</h3>
                    <p>Chúng tôi tư vấn concept cảnh quan dựa vào ý tưởng, mong muốn của khách hàng...</p>
                </div>
                <div class="process-step">
                    <div class="icon-box"><i class="fas fa-file-signature"></i></div>
                    <h3>Kí kết hợp đồng</h3>
                    <p>Khách hàng hài lòng với bản thảo chúng tôi đề xuất sẽ tiến hành kí kết hợp đồng...</p>
                </div>
                <div class="process-step">
                    <div class="icon-box"><i class="fas fa-hard-hat"></i></div>
                    <h3>Thi công</h3>
                    <p>Sau ký kết hợp đồng. Kiến trúc sư của Enstorm sẽ thiết kế và chỉnh sửa bản vẽ...</p>
                </div>
                <div class="process-step">
                    <div class="icon-box"><i class="fas fa-shield-alt"></i></div>
                    <h3>Bàn giao & bảo hành</h3>
                    <p>Sau khi hoàn tất thi công, Enstorm tiếp tục theo dõi, bảo dưỡng công trình...
                </div>
            </div>
        </div>
    </section>

    <section class="home-contact-why-section" style="display: flex; flex-wrap: wrap;">
        <div class="form-col" style="flex: 1; padding: 60px 5%; background: #f9f9f9; min-width: 320px;">
            <h2 style="font-size: 2em; margin-bottom: 30px;">Yêu cầu tư vấn báo giá</h2>
            <form class="sgl-contact-form">
                <div class="form-group"><input type="text" placeholder="Họ và tên*"></div>
                <div class="form-group"><input type="email" placeholder="Email của bạn"></div>
                <div class="form-group"><input type="tel" placeholder="Số điện thoại*"></div>
                <div class="form-group"><input type="text" placeholder="Địa chỉ*"></div>
                <div class="form-group"><input type="text" placeholder="Diện tích sân vườn*"></div>
                <div class="form-group">
                    <select><option>Chọn dịch vụ</option></select>
                </div>
                <div class="form-group"><textarea rows="4" placeholder="Nội dung yêu cầu"></textarea></div>
                <button type="submit" class="btn-readmore" style="border-radius: 4px;">Gửi yêu cầu</button>
            </form>
        </div>
        
        <div class="why-col" style="flex: 1; padding: 60px 5%; background: var(--sgl-dark-green); color: #fff; min-width: 320px;">
            <h2 style="font-size: 2.2em; text-align: center; margin-bottom: 15px;">Tại Sao Chọn Chúng Tôi?</h2>
            <div style="width: 50px; height: 2px; background: #fff; margin: 0 auto 30px;"></div>
            <p style="line-height: 1.8; margin-bottom: 30px;">Enstorm là một trong những công ty hàng đầu cung cấp dịch vụ toàn diện trong lĩnh vực thiết kế và thi công cảnh quan – sân vườn...</p>
            
            <div class="why-item">
                <h4><i class="fas fa-check"></i> Bảo hành – Bảo trì trọn đời</h4>
                <p>Chăm sóc công trình cẩn thận, nhiệt tình. Hỗ trợ bảo hành – bảo trì trọn đời sản phẩm.</p>
            </div>
            <div class="why-item">
                <h4><i class="fas fa-check"></i> Thi công chuyên nghiệp</h4>
                <p>Đem đến cho khách hàng phương án thi công chuyên nghiệp, đúng tiến độ.</p>
            </div>
            <div class="why-item">
                <h4><i class="fas fa-check"></i> Chất lượng hàng đầu</h4>
                <p>Tất cả các sản phẩm đều có chứng chỉ về chất lượng và an toàn sức khỏe.</p>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>