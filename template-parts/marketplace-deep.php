<?php
/**
 * Shared Amazon / Walmart deep-dive layout.
 *
 * Expects $args['data'] from advay_marketplace_page_data().
 *
 * @package Advay_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$data    = isset( $args['data'] ) && is_array( $args['data'] ) ? $args['data'] : array();
$channel = ! empty( $data['channel'] ) ? $data['channel'] : 'amazon';
$is_amz  = 'amazon' === $channel;

$badge_src = $is_amz
	? advay_media_image( 'badge_amazon_spn', advay_asset_uri( 'images/logo-amazon-spn.png' ) )
	: advay_media_image( 'badge_walmart_marketplace', advay_asset_uri( 'images/logo-walmart-marketplace.png' ) );
$badge_alt = $is_amz
	? __( 'Amazon SPN', 'advay-theme' )
	: __( 'Walmart Marketplace Approved Solution Provider', 'advay-theme' );
?>
<main id="main-content" class="mp-page mp-page--<?php echo esc_attr( $channel ); ?>">
	<section class="mp-hero">
		<div class="container mp-hero-inner">
			<div class="mp-partner-badges" aria-label="<?php esc_attr_e( 'Partner certification', 'advay-theme' ); ?>">
				<span class="mp-partner-badge <?php echo $is_amz ? 'is-amazon' : 'is-walmart'; ?>">
					<img
						src="<?php echo esc_url( $badge_src ); ?>"
						alt="<?php echo esc_attr( $badge_alt ); ?>"
						width="168"
						height="44"
						decoding="async"
					>
					<?php if ( ! empty( $data['spn_label'] ) ) : ?>
						<strong><?php echo esc_html( $data['spn_label'] ); ?></strong>
					<?php endif; ?>
				</span>
			</div>
			<p class="mp-eyebrow"><?php echo esc_html( $data['eyebrow'] ); ?></p>
			<h1><?php echo esc_html( $data['heading'] ); ?></h1>
			<p class="mp-lead"><?php echo esc_html( $data['lead'] ); ?></p>
			<div class="mp-hero-actions">
				<a class="button button-primary" href="<?php echo esc_url( advay_quote_url() ); ?>">
					<?php echo esc_html( advay_label( 'label_mp_quote', __( 'Get a custom quote', 'advay-theme' ) ) ); ?>
				</a>
				<a class="mp-text-link" href="#mp-steps">
					<?php echo esc_html( advay_label( 'label_mp_steps', __( 'See every step', 'advay-theme' ) ) ); ?>
				</a>
			</div>
		</div>
	</section>

	<section class="mp-problem" aria-labelledby="mp-problem-heading">
		<div class="container">
			<h2 id="mp-problem-heading"><?php echo esc_html( $data['problem_h'] ); ?></h2>
			<ul class="mp-problem-list">
				<?php foreach ( $data['problem'] as $item ) : ?>
					<li><?php echo esc_html( $item ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<section class="mp-guide" aria-label="<?php esc_attr_e( 'Related guide', 'advay-theme' ); ?>">
		<div class="container mp-guide-inner">
			<p><?php echo esc_html( $data['guide_note'] ); ?></p>
			<a class="button button-ghost mp-guide-btn" href="<?php echo esc_url( $data['guide_url'] ); ?>">
				<?php echo esc_html( $data['guide_label'] ); ?>
				<span class="btn-arrow" aria-hidden="true"></span>
			</a>
		</div>
	</section>

	<section class="mp-steps" id="mp-steps" aria-labelledby="mp-steps-heading">
		<div class="container">
			<header class="mp-steps-head">
				<h2 id="mp-steps-heading"><?php echo esc_html( $data['steps_h'] ); ?></h2>
				<p><?php echo esc_html( $data['steps_lead'] ); ?></p>
			</header>
			<ol class="mp-step-list">
				<?php foreach ( $data['steps'] as $step ) : ?>
					<li class="mp-step">
						<figure class="mp-step-media">
							<img
								src="<?php echo esc_url( $step['image'] ); ?>"
								alt=""
								loading="lazy"
								decoding="async"
							>
							<figcaption><?php echo esc_html( $step['note'] ); ?></figcaption>
						</figure>
						<div class="mp-step-copy">
							<span class="mp-step-num"><?php echo esc_html( $step['num'] ); ?></span>
							<h3><?php echo esc_html( $step['title'] ); ?></h3>
							<p><?php echo esc_html( $step['body'] ); ?></p>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</section>

	<section class="mp-cta">
		<div class="container mp-cta-inner">
			<h2><?php echo esc_html( $data['cta_h'] ); ?></h2>
			<p><?php echo esc_html( $data['cta_copy'] ); ?></p>
			<div class="mp-cta-actions">
				<a class="button button-primary" href="<?php echo esc_url( advay_quote_url() ); ?>">
					<?php echo esc_html( advay_label( 'label_mp_quote', __( 'Get a custom quote', 'advay-theme' ) ) ); ?>
					<span class="btn-arrow" aria-hidden="true"></span>
				</a>
				<a class="button button-ghost" href="<?php echo esc_url( $data['guide_url'] ); ?>">
					<?php echo esc_html( $data['guide_label'] ); ?>
				</a>
			</div>
		</div>
	</section>
</main>
