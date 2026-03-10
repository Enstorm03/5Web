<footer class="site-footer">
        <div class="container footer-grid">
            
            <div class="footer-col">
                <h3>THÔNG TIN LIÊN HỆ</h3>
                <p><strong>Enstorm Design Landscape</strong></p>
                <p>Địa chỉ: Thanh Xuân – Hà Nội</p>
                <p>Hotline: 0123 456 789</p>
                <p>Email: demo123@gmail.com</p>
                <p>Thời gian làm việc: Thứ 2 – thứ 7 hàng tuần | 07:00 – 17:00</p>
            </div>
            
            <div class="footer-col">
                <h3>DỊCH VỤ CHÍNH</h3>
                <?php
                // Gọi Menu Footer đã đăng ký
                wp_nav_menu( array(
                    'theme_location' => 'footer_menu',
                    'container'      => false,
                    'menu_class'     => 'footer-links-list', // Bạn có thể thêm class để CSS
                    'fallback_cb'    => false
                ) );
                ?>
            </div>
            
            <div class="footer-col">
                <h3>BẢN ĐỒ</h3>
                <div style="background: #fff; padding: 5px;">
                    <iframe src="https://www.google.com/maps/embed?pb=..." width="100%" height="150" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>

        </div>
    </footer>

    <div class="floating-contact">
        <a href="tel:0886055166" class="btn-phone">
            <span class="icon"><i class="fas fa-phone-alt"></i></span>
            0886055166
        </a>
        <a href="https://zalo.me/0886055166" class="btn-zalo" target="_blank">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/9/91/Icon_of_Zalo.svg/1200px-Icon_of_Zalo.svg.png" alt="Chat Zalo">
        </a>
    </div>

    <?php wp_footer(); ?>
</body>
</html>