<?php
/**
 * Template Name: Walmart WFS Prep
 * Template Post Type: page
 *
 * Standalone Walmart WFS SEO / operations page.
 *
 * @package Advay_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$slug = 'walmart-wfs-prep';
$data = advay_marketplace_page_data( $slug, advay_walmart_page_defaults() );

get_header();
get_template_part( 'template-parts/marketplace-deep', null, array( 'data' => $data ) );
get_footer();
