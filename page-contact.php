<?php
/**
 * Contact page — theme-native replacement for the old Elementor form page.
 *
 * Template Name: Contact
 * Template Post Type: page
 *
 * @package Advay_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$slug = 'contact-us';

$c_eyebrow  = advay_page_acf( $slug, 'contact_eyebrow', __( 'Get in touch', 'advay-theme' ) );
$c_title    = advay_page_acf( $slug, 'contact_title', __( 'Contact', 'advay-theme' ) );
$c_form_h   = advay_page_acf( $slug, 'contact_form_heading', __( 'Have a question?', 'advay-theme' ) );
$c_form_sub = advay_page_acf( $slug, 'contact_form_sub', __( 'Send us your details and we will reply with next steps.', 'advay-theme' ) );
$c_form_id  = (int) advay_page_acf( $slug, 'contact_form_id', '0' );

$c_loc_label = advay_page_acf( $slug, 'contact_location_label', __( 'Location', 'advay-theme' ) );
$c_address   = advay_page_acf( $slug, 'contact_address', __( '1736 Dutch Mill Road, Franklinville, New Jersey 08322', 'advay-theme' ) );
$c_email_l   = advay_page_acf( $slug, 'contact_email_label', __( 'Email', 'advay-theme' ) );

$email_display = advay_get_acf( 'site_email_label', 'info@eliteprepcenter.com', advay_acf_front_id() );
$email_url     = advay_intake_email_url();
$wa_url        = advay_whatsapp_url();
$wa_label      = advay_dock_whatsapp_label();
$sched_url     = advay_book_call_url();
$sched_label   = advay_page_acf( $slug, 'contact_schedule_label', __( 'Schedule a meeting', 'advay-theme' ) );
?>

<main id="main-content" class="contact-page">

	<section class="contact-hero">
		<div class="container">
			<h1><?php echo esc_html( $c_title ); ?></h1>
			<span class="contact-hero-rule" aria-hidden="true"></span>
		</div>
	</section>

	<section class="contact-body">
		<div class="container">
			<p class="contact-eyebrow"><?php echo esc_html( $c_eyebrow ); ?></p>

			<div class="contact-grid">

				<aside class="contact-info" aria-label="<?php esc_attr_e( 'Contact details', 'advay-theme' ); ?>">
					<div class="contact-info-row">
						<span class="contact-info-ico" aria-hidden="true">
							<svg viewBox="0 0 24 24" width="20" height="20" fill="none"><path d="M12 21s7-5.3 7-11a7 7 0 10-14 0c0 5.7 7 11 7 11z" stroke="#fff" stroke-width="1.7"/><circle cx="12" cy="10" r="2.4" stroke="#fff" stroke-width="1.7"/></svg>
						</span>
						<div>
							<strong><?php echo esc_html( $c_loc_label ); ?></strong>
							<p><?php echo esc_html( $c_address ); ?></p>
						</div>
					</div>

					<div class="contact-info-row">
						<span class="contact-info-ico" aria-hidden="true">
							<svg viewBox="0 0 24 24" width="20" height="20" fill="none"><path d="M3 6l9 6 9-6M4 5h16v14H4z" stroke="#fff" stroke-width="1.7"/></svg>
						</span>
						<div>
							<strong><?php echo esc_html( $c_email_l ); ?></strong>
							<p><a href="<?php echo esc_url( $email_url ); ?>"><?php echo esc_html( $email_display ); ?></a></p>
						</div>
					</div>

					<?php if ( '' !== trim( (string) $wa_url ) ) : ?>
						<div class="contact-info-row">
							<span class="contact-info-ico" aria-hidden="true">
								<svg viewBox="0 0 24 24" width="20" height="20" fill="none"><path d="M12 3a9 9 0 00-7.7 13.6L3 21l4.5-1.2A9 9 0 1012 3z" stroke="#fff" stroke-width="1.7"/></svg>
							</span>
							<div>
								<strong><?php echo esc_html( advay_get_acf( 'contact_whatsapp_label', __( 'WhatsApp', 'advay-theme' ), 'option' ) ); ?></strong>
								<p><a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $wa_label ); ?></a></p>
							</div>
						</div>
					<?php endif; ?>
				</aside>

				<div class="contact-form-card">
					<h2><?php echo esc_html( $c_form_h ); ?></h2>
					<?php if ( '' !== trim( (string) $c_form_sub ) ) : ?>
						<p class="contact-form-sub"><?php echo esc_html( $c_form_sub ); ?></p>
					<?php endif; ?>

					<div class="contact-form-holder">
						<?php
						if ( $c_form_id > 0 && function_exists( 'gravity_form' ) ) {
							gravity_form( $c_form_id, false, false, false, null, true );
						} elseif ( $c_form_id > 0 && shortcode_exists( 'gravityform' ) ) {
							echo do_shortcode( '[gravityform id="' . $c_form_id . '" title="false" ajax="true"]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						} else {
							?>
							<p class="contact-form-fallback">
								<?php echo esc_html( advay_get_acf( 'contact_email_fallback', __( 'Prefer email? Reach us directly:', 'advay-theme' ), 'option' ) ); ?>
								<a href="<?php echo esc_url( $email_url ); ?>"><?php echo esc_html( $email_display ); ?></a>
							</p>
							<?php
						}
						?>
					</div>
				</div>

			</div>

			<div class="contact-schedule">
				<a class="button button-primary" href="<?php echo esc_url( $sched_url ); ?>">
					<?php echo esc_html( $sched_label ); ?>
					<span class="btn-arrow" aria-hidden="true"></span>
				</a>
			</div>
		</div>
	</section>

	<?php get_template_part( 'template-parts/editor-zone' ); ?>

</main>

<?php
get_footer();
