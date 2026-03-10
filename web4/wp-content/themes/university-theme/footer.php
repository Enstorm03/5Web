<footer class="main-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-column footer-contact">
                    <div class="logo footer-logo">ĐẠI HỌC <span>E</span></div>
                    <p>Địa chỉ: 180 Cao Lỗ, Phường 4, Quận 8, TP.HCM</p>
                    <p>Điện thoại: (028) 3850 5520</p>
                    <p>Email: contact@tech.edu.vn</p>
                </div>
               
                <div class="footer-column">
                    <h3>Các Khoa</h3>
                    <?php wp_nav_menu( array( 'theme_location' => 'footer_menu_top', 'container' => false ) ); ?>
                </div>
                
                <div class="footer-column">
                    <h3>Tuyển sinh</h3>
                    <?php wp_nav_menu( array( 'theme_location' => 'footer_menu_bottom', 'container' => false ) ); ?>
                </div>
                
                <div class="footer-column footer-social">
                    <h3>Kết nối</h3>
                    <div class="social-links">
                        <a href="#" class="social-fb"><i class="fab fa-facebook-f"></i> Facebook</a>
                        <a href="#" class="social-yt"><i class="fab fa-youtube"></i> YouTube</a>
                        <a href="#" class="social-ig"><i class="fab fa-instagram"></i> Instagram</a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="footer-copyright">
            <div class="container">
                <p>&copy; 2026 ĐẠI HỌC TECH. All rights reserved. <span>(Site: <?php bloginfo( 'name' ); ?>)</span></p>
            </div>
        </div>
    </footer>

    <?php wp_footer(); ?>
</body>
</html>