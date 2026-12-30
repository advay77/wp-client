<?php
/**
 * Template Name: Amazon FBA Prep
 * Template Post Type: page
 *
 * Standalone Amazon FBA SEO / operations page.
 *
 * @package Advay_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$slug = 'amazon-fba-prep';
$data = advay_marketplace_page_data( $slug, advay_amazon_page_defaults() );

get_header();
get_template_part( 'template-parts/marketplace-deep', null, array( 'data' => $data ) );
get_footer();
