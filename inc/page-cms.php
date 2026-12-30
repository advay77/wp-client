<?php
/**
 * Marketing page CMS helpers (ACF Free on native Pages).
 *
 * Does not create Pages. Reads ACF from a published Page matching $slug
 * when present; otherwise returns the provided fallback.
 *
 * @package Advay_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Published Page ID for a path slug, or 0 if missing.
 *
 * @param string $slug Page path (e.g. receiving).
 * @return int
 */
function advay_cms_page_id( $slug ) {
	$slug = sanitize_title( $slug );
	if ( '' === $slug ) {
		return 0;
	}

	$page = get_page_by_path( $slug );
	if ( ! $page instanceof WP_Post ) {
		return 0;
	}
	if ( 'publish' !== $page->post_status ) {
		return 0;
	}

	return (int) $page->ID;
}

/**
 * ACF field for a marketing page slug with hardcoded fallback.
 *
 * @param string $slug     Page path slug.
 * @param string $key      Field name.
 * @param mixed  $fallback Default when page missing or field empty.
 * @return mixed
 */
function advay_page_acf( $slug, $key, $fallback = '' ) {
	/*
	 * Prefer a value saved on the page itself (legacy), then the value saved
	 * on the ElitePrep Content options screen, then the built-in default.
	 * Page field groups now live on the options page so they always show,
	 * regardless of a page's assigned template.
	 */
	$post_id = advay_cms_page_id( $slug );
	if ( $post_id ) {
		$val = advay_get_acf( $key, '', $post_id );
		if ( is_string( $val ) ? '' !== trim( $val ) : ! empty( $val ) ) {
			return $val;
		}
	}

	return advay_get_acf( $key, $fallback, advay_acf_front_id() );
}

/**
 * WhatsApp URL — defined in functions.php (advay_whatsapp_url).
 */
