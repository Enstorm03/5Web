<?php
/**
 * Add Theme info Page
 */

function milkylush_fse_menu() {
	add_theme_page( esc_html__( 'MilkyLush FSE', 'milkylush-fse' ), esc_html__( 'About MilkyLush FSE', 'milkylush-fse' ), 'edit_theme_options', 'about-milkylush-fse', 'milkylush_fse_theme_page_display' );
}
add_action( 'admin_menu', 'milkylush_fse_menu' );

function milkylush_fse_admin_theme_style() {
	wp_enqueue_style('milkylush-fse-custom-admin-style', esc_url(get_template_directory_uri()) . '/assets/css/admin-styles.css');
}
add_action('admin_enqueue_scripts', 'milkylush_fse_admin_theme_style');

/**
 * Display About page
 */
function milkylush_fse_theme_page_display() {
	$theme = wp_get_theme();

	if ( is_child_theme() ) {
		$theme = wp_get_theme()->parent();
	} ?>

		<div class="Grace-wrapper">
			<div class="Grcae-info-holder">
				<div class="Grcae-info-holder-content">
					<div class="Grace-Welcome">
						<h1 class="welcomeTitle"><?php esc_html_e( 'About Theme Info', 'milkylush-fse' ); ?></h1>                        
						<div class="featureDesc">
							<?php echo esc_html__( 'The MilkyLush FSE is a free milk products WordPress theme for Dairy Farm, Eco Milk, Milk Production Company, Cheese Production, Dairy Market, and any other related business.', 'milkylush-fse' ); ?>
						</div>
						
                        <h1 class="welcomeTitle"><?php esc_html_e( 'Theme Features', 'milkylush-fse' ); ?></h1>

                        <h2><?php esc_html_e( 'Block Compatibale', 'milkylush-fse' ); ?></h2>
                        <div class="featureDesc">
                            <?php echo esc_html__( 'The built-in customizer panel quickly change aspects of the design and display changes live before saving them.', 'milkylush-fse' ); ?>
                        </div>
                        
                        <h2><?php esc_html_e( 'Responsive Ready', 'milkylush-fse' ); ?></h2>
                        <div class="featureDesc">
                            <?php echo esc_html__( 'The themes layout will automatically adjust and fit on any screen resolution and looks great on any device. Fully optimized for iPhone and iPad.', 'milkylush-fse' ); ?>
                        </div>
                        
                        <h2><?php esc_html_e( 'Cross Browser Compatible', 'milkylush-fse' ); ?></h2>
                        <div class="featureDesc">
                            <?php echo esc_html__( 'Our themes are tested in all mordern web browsers and compatible with the latest version including Chrome,Firefox, Safari, Opera, IE11 and above.', 'milkylush-fse' ); ?>
                        </div>
                        
                        <h2><?php esc_html_e( 'E-commerce', 'milkylush-fse' ); ?></h2>
                        <div class="featureDesc">
                            <?php echo esc_html__( 'Fully compatible with WooCommerce plugin. Just install the plugin and turn your site into a full featured online shop and start selling products.', 'milkylush-fse' ); ?>
                        </div>

					</div> <!-- .Grace-Welcome -->
				</div> <!-- .Grcae-info-holder-content -->
				
				
				<div class="Grcae-info-holder-sidebar">
                        <div class="sidebarBX">
                            <h2 class="sidebarBX-title"><?php echo esc_html__( 'Get MilkyLush PRO', 'milkylush-fse' ); ?></h2>
                            <p><?php echo esc_html__( 'More features availbale on Premium version', 'milkylush-fse' ); ?></p>
                            <a href="<?php echo esc_url( 'https://gracethemes.com/themes/dairy-farm-wordpress-theme/' ); ?>" target="_blank" class="button"><?php esc_html_e( 'Get the PRO Version &rarr;', 'milkylush-fse' ); ?></a>
                        </div>


						<div class="sidebarBX">
							<h2 class="sidebarBX-title"><?php echo esc_html__( 'Important Links', 'milkylush-fse' ); ?></h2>

							<ul class="themeinfo-links">
                                <li>
									<a href="<?php echo esc_url( 'https://gracethemesdemo.com/milkylush/' ); ?>" target="_blank"><?php echo esc_html__( 'Demo Preview', 'milkylush-fse' ); ?></a>
								</li>                               
								<li>
									<a href="<?php echo esc_url( 'https://gracethemesdemo.com/documentation/milkylush/#homepage-lite' ); ?>" target="_blank"><?php echo esc_html__( 'Documentation', 'milkylush-fse' ); ?></a>
								</li>
								
								<li>
									<a href="<?php echo esc_url( 'https://gracethemes.com/wordpress-themes/' ); ?>" target="_blank"><?php echo esc_html__( 'View Our Premium Themes', 'milkylush-fse' ); ?></a>
								</li>
							</ul>
						</div>

						<div class="sidebarBX">
							<h2 class="sidebarBX-title"><?php echo esc_html__( 'Leave us a review', 'milkylush-fse' ); ?></h2>
							<p><?php echo esc_html__( 'If you are satisfied with MilkyLush FSE, please give your feedback.', 'milkylush-fse' ); ?></p>
							<a href="https://wordpress.org/support/theme/milkylush-fse/reviews/" class="button" target="_blank"><?php esc_html_e( 'Submit a review', 'milkylush-fse' ); ?></a>
						</div>

				</div><!-- .Grcae-info-holder-sidebar -->	

			</div> <!-- .Grcae-info-holder -->
		</div><!-- .Grace-wrapper -->
<?php } ?>