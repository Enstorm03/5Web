<?php
/*
Template Name: Trang Liên Hệ SGL
*/
get_header(); 
?>

<main class="container" style="padding: 50px 0; min-height: 600px;">
    
    <h1 class="page-title" style="text-transform: uppercase; font-size: 2em; margin-bottom: 40px; color: var(--text-color);">
        <?php the_title(); ?>
    </h1>

    <div class="contact-wrapper">
        
        <div class="contact-info">
            <h2 class="company-name">SGL – SaiGon Landscape</h2>
            <p><strong>Địa chỉ:</strong> Thanh Xuân – Hà Nội</p>
            <p><strong>Hotline:</strong> 0123 456 789</p>
            <p><strong>Email:</strong> demo123@gmail.com</p>
            <p><strong>Thời gian làm việc:</strong> Thứ 2 – thứ 7 hàng tuần | 07:00 – 17:00</p>
        </div>

        <div class="contact-form-area">
            <form action="#" method="post" class="sgl-contact-form">
                <div class="form-group">
                    <input type="text" name="ho_ten" placeholder="Họ và tên*" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" placeholder="Email của bạn">
                </div>
                <div class="form-group">
                    <input type="tel" name="so_dien_thoai" placeholder="Số điện thoại*" required>
                </div>
                <div class="form-group">
                    <input type="text" name="dia_chi" placeholder="Địa chỉ*">
                </div>
                <div class="form-group">
                    <input type="text" name="dien_tich" placeholder="Diện tích sân vườn*">
                </div>
                <div class="form-group">
                    <select name="dich_vu">
                        <option value="">Chọn dịch vụ</option>
                        <option value="thac_nuoc">Thiết kế thi công thác nước</option>
                        <option value="ho_koi">Thiết kế thi công hồ cá Koi</option>
                        <option value="san_vuon">Thiết kế cảnh quan sân vườn</option>
                    </select>
                </div>
                <div class="form-group">
                    <textarea name="noi_dung" rows="5" placeholder="Nội dung yêu cầu"></textarea>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn-submit">GỬI YÊU CẦU</button>
                </div>
            </form>
        </div>

    </div>

</main>

<?php get_footer(); ?>