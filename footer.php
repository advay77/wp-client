<?php
$footer_call = advay_footer_call_warehouse_cta();
$footer_cta  = advay_footer_cta();
?>
<footer class="site-footer" id="site-footer">
	<div class="container">
		<div class="footer-top">
			<div class="footer-brand">
				<a class="footer-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<img src="<?php echo esc_url( advay_logo_url() ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="168" height="48">
				</a>
				<p class="footer-tagline">
					<?php echo esc_html( advay_footer_tagline() ); ?>
				</p>
			</div>
			<div class="footer-top-actions">
				<a class="button button-light footer-cta footer-cta--call" href="<?php echo esc_url( $footer_call['url'] ); ?>">
					<?php echo esc_html( $footer_call['label'] ); ?>
					<span class="btn-arrow" aria-hidden="true"></span>
				</a>
				<a class="button button-light footer-cta" href="<?php echo esc_url( $footer_cta['url'] ); ?>">
					<?php echo esc_html( $footer_cta['label'] ); ?>
					<span class="btn-arrow" aria-hidden="true"></span>
				</a>
			</div>
		</div>

		<div class="footer-grid">
			<div class="footer-col">
				<h2 class="footer-heading"><?php echo esc_html( advay_label( 'footer_col_explore', __( 'Explore', 'advay-theme' ) ) ); ?></h2>
				<nav aria-label="<?php esc_attr_e( 'Footer', 'advay-theme' ); ?>">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_class'     => 'footer-menu',
							'fallback_cb'    => 'advay_footer_menu_fallback',
							'depth'          => 1,
						)
					);
					?>
				</nav>
			</div>

			<div class="footer-col">
				<h2 class="footer-heading"><?php echo esc_html( advay_label( 'footer_col_services', __( 'Services', 'advay-theme' ) ) ); ?></h2>
				<ul class="footer-menu">
					<li><a href="<?php echo esc_url( advay_services_url( 'amazon' ) ); ?>"><?php echo esc_html( advay_label( 'footer_svc_amazon', __( 'Amazon FBA prep', 'advay-theme' ) ) ); ?></a></li>
					<li><a href="<?php echo esc_url( advay_services_url( 'walmart' ) ); ?>"><?php echo esc_html( advay_label( 'footer_svc_walmart', __( 'Walmart WFS prep', 'advay-theme' ) ) ); ?></a></li>
					<li><a href="<?php echo esc_url( advay_services_url( 'tiktok' ) ); ?>"><?php echo esc_html( advay_label( 'footer_svc_tiktok', __( 'TikTok Shop prep', 'advay-theme' ) ) ); ?></a></li>
					<li><a href="<?php echo esc_url( advay_receiving_url() ); ?>"><?php echo esc_html( advay_label( 'footer_svc_receiving', __( 'Receiving, labeling & forwarding', 'advay-theme' ) ) ); ?></a></li>
				</ul>
			</div>

			<div class="footer-col">
				<h2 class="footer-heading"><?php echo esc_html( advay_label( 'footer_col_company', __( 'Company', 'advay-theme' ) ) ); ?></h2>
				<ul class="footer-menu">
					<li><a href="<?php echo esc_url( advay_pricing_url() ); ?>"><?php echo esc_html( advay_label( 'footer_co_pricing', __( 'Pricing', 'advay-theme' ) ) ); ?></a></li>
					<li><a href="<?php echo esc_url( advay_onboarding_url() ); ?>"><?php echo esc_html( advay_label( 'footer_co_onboarding', __( 'Onboarding', 'advay-theme' ) ) ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/#how-it-works' ) ); ?>"><?php echo esc_html( advay_label( 'footer_co_how', __( 'How it works', 'advay-theme' ) ) ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/#testimonials' ) ); ?>"><?php echo esc_html( advay_label( 'footer_co_stories', __( 'Success stories', 'advay-theme' ) ) ); ?></a></li>
					<li><a href="<?php echo esc_url( advay_contact_page_url() ); ?>"><?php echo esc_html( advay_label( 'footer_co_contact', __( 'Contact', 'advay-theme' ) ) ); ?></a></li>
				</ul>
			</div>

			<div class="footer-col">
				<h2 class="footer-heading"><?php echo esc_html( advay_label( 'footer_col_contact', __( 'Contact', 'advay-theme' ) ) ); ?></h2>
				<ul class="footer-menu footer-contact">
					<li>
						<a href="<?php echo esc_url( advay_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer">
							<?php echo esc_html( advay_dock_whatsapp_label() ); ?>
						</a>
					</li>
					<li>
						<a href="<?php echo esc_url( advay_dock_email_url() ); ?>">
							<?php echo esc_html( advay_dock_email_label() ); ?>
						</a>
					</li>
					<li><?php echo esc_html( advay_footer_contact_line() ); ?></li>
				</ul>
			</div>
		</div>

		<div class="footer-bottom">
			<p class="copyright">
				&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
				<?php echo esc_html( get_bloginfo( 'name' ) ); ?>.
				<?php echo esc_html( advay_label( 'footer_rights', __( 'All rights reserved.', 'advay-theme' ) ) ); ?>
			</p>
			<p class="footer-meta"><?php echo esc_html( advay_label( 'footer_meta', __( 'Amazon FBA · Walmart WFS · TikTok Shop', 'advay-theme' ) ) ); ?></p>
			<nav class="legal-nav" aria-label="<?php esc_attr_e( 'Legal', 'advay-theme' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'legal',
						'container'      => false,
						'menu_class'     => 'legal-menu',
						'fallback_cb'    => '__return_false',
						'depth'          => 1,
					)
				);
				?>
			</nav>
		</div>
	</div>
</footer>

<?php
get_template_part( 'template-parts/contact-dock' );

if ( is_front_page() ) {
	get_template_part( 'template-parts/welcome-popup' );
}
wp_footer();
?>
</body>
</html>
