<?php
/**
 * ACF Free field groups for Phase 4 marketing pages.
 *
 * Attached via Page Template. Editors must create the WP Page (matching slug)
 * and assign the corresponding template — the theme never auto-creates Pages.
 *
 * @package Advay_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Location rule: show the field group on the right page.
 *
 * Matches EITHER the assigned Page Template OR the actual page (by slug),
 * so the fields appear even when a page was left on the Default template
 * (which is the case for most pages that render via slug routing).
 *
 * @param string $template Relative template file (e.g. page-receiving.php).
 * @return array<int, array<int, array<string, string>>>
 */
function advay_acf_location_page_template( $template ) {
	/*
	 * All page content is edited from the ElitePrep Content screen so the
	 * fields always show (a page's assigned template no longer matters).
	 * $template is kept only for backward-compatible call signatures.
	 */
	unset( $template );

	return array(
		array(
			array(
				'param'    => 'options_page',
				'operator' => '==',
				'value'    => 'advay-site-content',
			),
		),
	);
}

/**
 * Register Phase 4 page field groups.
 */
function advay_register_marketing_page_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	/* ---------- Receiving ---------- */
	$recv = array(
		array( 'key' => 'field_recv_tab_intro', 'label' => 'Receiving ▸ Intro', 'type' => 'tab' ),
		advay_acf_text_field( 'field_recv_eyebrow', 'Eyebrow', 'receiving_eyebrow' ),
		advay_acf_text_field( 'field_recv_heading', 'Heading', 'receiving_heading' ),
		advay_acf_text_field( 'field_recv_lede', 'Description', 'receiving_lede', 'textarea', 3 ),
		advay_acf_text_field( 'field_recv_scroll_hint', 'Scroll hint', 'receiving_scroll_hint' ),
		advay_acf_text_field( 'field_recv_video', 'Intro video URL', 'receiving_video_url', 'url' ),
		array( 'key' => 'field_recv_tab_stations', 'label' => 'Receiving ▸ Stations', 'type' => 'tab' ),
	);
	for ( $i = 1; $i <= 5; $i++ ) {
		$recv[] = advay_acf_text_field( 'field_recv_st_' . $i . '_tag', 'Station ' . $i . ' — label', 'receiving_station_' . $i . '_tag' );
		$recv[] = advay_acf_text_field( 'field_recv_st_' . $i . '_title', 'Station ' . $i . ' — title', 'receiving_station_' . $i . '_title' );
		$recv[] = advay_acf_text_field( 'field_recv_st_' . $i . '_description', 'Station ' . $i . ' — description', 'receiving_station_' . $i . '_description', 'textarea', 3 );
	}
	$recv[] = array( 'key' => 'field_recv_tab_cta', 'label' => 'Receiving ▸ CTA', 'type' => 'tab' );
	$recv[] = advay_acf_text_field( 'field_recv_cta_heading', 'CTA heading', 'receiving_cta_heading' );
	$recv[] = advay_acf_text_field( 'field_recv_cta_copy', 'CTA copy', 'receiving_cta_copy', 'textarea', 2 );
	$recv[] = array(
		'key'           => 'field_recv_cta_primary',
		'label'         => 'Primary CTA',
		'name'          => 'receiving_cta_primary',
		'type'          => 'link',
		'return_format' => 'array',
	);
	$recv[] = array(
		'key'           => 'field_recv_cta_secondary',
		'label'         => 'Secondary CTA',
		'name'          => 'receiving_cta_secondary',
		'type'          => 'link',
		'return_format' => 'array',
	);

	acf_add_local_field_group(
		array(
			'key'      => 'group_advay_receiving',
			'title'    => 'Receiving Page Content',
			'fields'   => $recv,
			'location' => advay_acf_location_page_template( 'page-receiving.php' ),
			'active'   => true,
		)
	);

	/* ---------- Onboarding ---------- */
	$ob = array(
		array( 'key' => 'field_ob_tab_hero', 'label' => 'Onboarding ▸ Hero', 'type' => 'tab' ),
		advay_acf_text_field( 'field_ob_eyebrow', 'Eyebrow', 'onboarding_eyebrow' ),
		advay_acf_text_field( 'field_ob_heading', 'Heading', 'onboarding_heading' ),
		advay_acf_text_field( 'field_ob_lead', 'Lead', 'onboarding_lead', 'textarea', 3 ),
		array( 'key' => 'field_ob_tab_steps', 'label' => 'Onboarding ▸ Steps', 'type' => 'tab' ),
	);
	for ( $i = 1; $i <= 4; $i++ ) {
		$ob[] = advay_acf_text_field( 'field_ob_step_' . $i . '_label', 'Step ' . $i . ' — short label', 'onboarding_step_' . $i . '_label' );
		$ob[] = advay_acf_text_field( 'field_ob_step_' . $i . '_title', 'Step ' . $i . ' — title', 'onboarding_step_' . $i . '_title' );
		$ob[] = advay_acf_text_field( 'field_ob_step_' . $i . '_text', 'Step ' . $i . ' — description', 'onboarding_step_' . $i . '_text', 'textarea', 3 );
		$ob[] = advay_acf_text_field( 'field_ob_step_' . $i . '_drawer', 'Step ' . $i . ' — drawer label', 'onboarding_step_' . $i . '_drawer_label' );
		for ( $j = 1; $j <= 3; $j++ ) {
			$ob[] = advay_acf_text_field( 'field_ob_step_' . $i . '_item_' . $j, 'Step ' . $i . ' — drawer item ' . $j, 'onboarding_step_' . $i . '_item_' . $j, 'textarea', 2 );
		}
	}
	/* Step 1 contact pill labels (URLs from global contact helpers). */
	$ob[] = array( 'key' => 'field_ob_tab_pills', 'label' => 'Onboarding ▸ Step 1 contact pills', 'type' => 'tab' );
	$ob[] = advay_acf_text_field( 'field_ob_pill_email', 'Email pill label', 'onboarding_pill_email_label' );
	$ob[] = advay_acf_text_field( 'field_ob_pill_wa', 'WhatsApp pill label', 'onboarding_pill_whatsapp_label' );
	$ob[] = advay_acf_text_field( 'field_ob_pill_form', 'Form pill label', 'onboarding_pill_form_label' );
	$ob[] = advay_acf_text_field( 'field_ob_pill_book', 'Book MD pill label', 'onboarding_pill_book_label' );
	$ob[] = array( 'key' => 'field_ob_tab_pills234', 'label' => 'Onboarding ▸ Steps 2–4 pills', 'type' => 'tab' );
	$ob[] = advay_acf_text_field( 'field_ob_s2_pill1', 'Step 2 — pill 1 label', 'onboarding_step_2_pill_1_label' );
	$ob[] = advay_acf_text_field( 'field_ob_s2_pill2', 'Step 2 — pill 2 label', 'onboarding_step_2_pill_2_label' );
	$ob[] = advay_acf_text_field( 'field_ob_s3_pill1', 'Step 3 — pill 1 label', 'onboarding_step_3_pill_1_label' );
	$ob[] = advay_acf_text_field( 'field_ob_s4_pill1', 'Step 4 — pill 1 label', 'onboarding_step_4_pill_1_label' );
	$ob[] = array( 'key' => 'field_ob_tab_final', 'label' => 'Onboarding ▸ Final CTA', 'type' => 'tab' );
	$ob[] = advay_acf_text_field( 'field_ob_final_heading', 'Final heading', 'onboarding_final_heading' );
	$ob[] = advay_acf_text_field( 'field_ob_final_copy', 'Final copy', 'onboarding_final_copy', 'textarea', 2 );
	$ob[] = array(
		'key'           => 'field_ob_final_primary',
		'label'         => 'Primary CTA',
		'name'          => 'onboarding_final_primary',
		'type'          => 'link',
		'return_format' => 'array',
	);
	$ob[] = array(
		'key'           => 'field_ob_final_secondary',
		'label'         => 'Secondary CTA',
		'name'          => 'onboarding_final_secondary',
		'type'          => 'link',
		'return_format' => 'array',
	);

	acf_add_local_field_group(
		array(
			'key'      => 'group_advay_onboarding',
			'title'    => 'Onboarding Page Content',
			'fields'   => $ob,
			'location' => advay_acf_location_page_template( 'page-onboarding.php' ),
			'active'   => true,
		)
	);

	/* ---------- Our Story ---------- */
	$os = array(
		array( 'key' => 'field_os_tab_intro', 'label' => 'Our Story ▸ Intro', 'type' => 'tab' ),
		advay_acf_text_field( 'field_os_eyebrow', 'Eyebrow', 'our_story_eyebrow' ),
		advay_acf_text_field( 'field_os_heading', 'Heading (before accent)', 'our_story_heading' ),
		advay_acf_text_field( 'field_os_heading_accent', 'Heading accent', 'our_story_heading_accent' ),
		advay_acf_text_field( 'field_os_heading_after', 'Heading (after accent)', 'our_story_heading_after' ),
		advay_acf_text_field( 'field_os_aside', 'Intro aside', 'our_story_aside', 'textarea', 4 ),
		array( 'key' => 'field_os_tab_values', 'label' => 'Our Story ▸ Values', 'type' => 'tab' ),
		advay_acf_text_field( 'field_os_values_kicker', 'Values kicker', 'our_story_values_kicker' ),
	);
	for ( $i = 1; $i <= 3; $i++ ) {
		$os[] = advay_acf_text_field( 'field_os_value_' . $i . '_title', 'Value ' . $i . ' — title', 'our_story_value_' . $i . '_title' );
		$os[] = advay_acf_text_field( 'field_os_value_' . $i . '_text', 'Value ' . $i . ' — text', 'our_story_value_' . $i . '_text', 'textarea', 2 );
	}
	$os[] = array( 'key' => 'field_os_tab_mv', 'label' => 'Our Story ▸ Mission & Vision', 'type' => 'tab' );
	$os[] = advay_acf_text_field( 'field_os_mission_label', 'Mission label', 'our_story_mission_label' );
	$os[] = advay_acf_text_field( 'field_os_mission', 'Mission text', 'our_story_mission', 'textarea', 4 );
	$os[] = advay_acf_text_field( 'field_os_vision_label', 'Vision label', 'our_story_vision_label' );
	$os[] = advay_acf_text_field( 'field_os_vision', 'Vision text', 'our_story_vision', 'textarea', 4 );
	$os[] = array( 'key' => 'field_os_tab_timeline', 'label' => 'Our Story ▸ Timeline', 'type' => 'tab' );
	$os[] = advay_acf_text_field( 'field_os_tl_eyebrow', 'Timeline eyebrow', 'our_story_timeline_eyebrow' );
	$os[] = advay_acf_text_field( 'field_os_tl_heading', 'Timeline heading', 'our_story_timeline_heading' );
	$os[] = advay_acf_text_field( 'field_os_tl_lead', 'Timeline lead', 'our_story_timeline_lead', 'textarea', 3 );
	for ( $i = 1; $i <= 5; $i++ ) {
		$os[] = advay_acf_text_field( 'field_os_ms_' . $i . '_year', 'Milestone ' . $i . ' — year', 'our_story_milestone_' . $i . '_year' );
		$os[] = advay_acf_text_field( 'field_os_ms_' . $i . '_title', 'Milestone ' . $i . ' — title', 'our_story_milestone_' . $i . '_title' );
		$os[] = advay_acf_text_field( 'field_os_ms_' . $i . '_text', 'Milestone ' . $i . ' — text', 'our_story_milestone_' . $i . '_text', 'textarea', 3 );
	}
	$os[] = array( 'key' => 'field_os_tab_gallery', 'label' => 'Our Story ▸ Gallery', 'type' => 'tab' );
	$os[] = advay_acf_text_field( 'field_os_gal_heading', 'Gallery heading', 'our_story_gallery_heading' );
	$os[] = advay_acf_text_field( 'field_os_gal_lead', 'Gallery lead', 'our_story_gallery_lead', 'textarea', 2 );
	for ( $i = 1; $i <= 6; $i++ ) {
		$os[] = advay_acf_image_field( 'field_os_gal_' . $i, 'Gallery image ' . $i, 'our_story_gallery_' . $i );
	}
	$os[] = array( 'key' => 'field_os_tab_cta', 'label' => 'Our Story ▸ CTA', 'type' => 'tab' );
	$os[] = advay_acf_text_field( 'field_os_cta_heading', 'CTA heading', 'our_story_cta_heading' );
	$os[] = array(
		'key'           => 'field_os_cta_primary',
		'label'         => 'Primary CTA',
		'name'          => 'our_story_cta_primary',
		'type'          => 'link',
		'return_format' => 'array',
	);
	$os[] = array(
		'key'           => 'field_os_cta_secondary',
		'label'         => 'Secondary CTA',
		'name'          => 'our_story_cta_secondary',
		'type'          => 'link',
		'return_format' => 'array',
	);

	acf_add_local_field_group(
		array(
			'key'      => 'group_advay_our_story',
			'title'    => 'Our Story Page Content',
			'fields'   => $os,
			'location' => advay_acf_location_page_template( 'page-our-story.php' ),
			'active'   => true,
		)
	);

	/* ---------- Managing Director ---------- */
	$md = array(
		array( 'key' => 'field_md_tab_hero', 'label' => 'Managing Director ▸ Hero', 'type' => 'tab' ),
		advay_acf_text_field( 'field_md_kicker', 'Kicker', 'md_kicker' ),
		advay_acf_text_field( 'field_md_heading', 'Heading', 'md_heading', 'textarea', 2 ),
		advay_acf_text_field( 'field_md_lead', 'Lead', 'md_lead', 'textarea', 3 ),
		advay_acf_image_field( 'field_md_hero_image', 'Hero portrait', 'md_hero_image' ),
		array(
			'key'           => 'field_md_hero_cta_1',
			'label'         => 'Hero CTA 1',
			'name'          => 'md_hero_cta_1',
			'type'          => 'link',
			'return_format' => 'array',
		),
		array(
			'key'           => 'field_md_hero_cta_2',
			'label'         => 'Hero CTA 2',
			'name'          => 'md_hero_cta_2',
			'type'          => 'link',
			'return_format' => 'array',
		),
		array( 'key' => 'field_md_tab_about', 'label' => 'Managing Director ▸ About', 'type' => 'tab' ),
		advay_acf_text_field( 'field_md_about_heading', 'About heading', 'md_about_heading' ),
		advay_acf_text_field( 'field_md_about_p1', 'About paragraph 1', 'md_about_p1', 'textarea', 4 ),
		advay_acf_text_field( 'field_md_about_closer', 'About closer', 'md_about_closer' ),
		advay_acf_image_field( 'field_md_about_image', 'About image', 'md_about_image' ),
		array( 'key' => 'field_md_tab_journey', 'label' => 'Managing Director ▸ Journey', 'type' => 'tab' ),
		advay_acf_text_field( 'field_md_journey_heading', 'Journey heading', 'md_journey_heading' ),
	);
	for ( $i = 1; $i <= 5; $i++ ) {
		$md[] = advay_acf_text_field( 'field_md_ms_' . $i . '_year', 'Milestone ' . $i . ' — year', 'md_milestone_' . $i . '_year' );
		$md[] = advay_acf_text_field( 'field_md_ms_' . $i . '_title', 'Milestone ' . $i . ' — title', 'md_milestone_' . $i . '_title' );
		$md[] = advay_acf_text_field( 'field_md_ms_' . $i . '_text', 'Milestone ' . $i . ' — text', 'md_milestone_' . $i . '_text', 'textarea', 3 );
		$md[] = advay_acf_image_field( 'field_md_ms_' . $i . '_image', 'Milestone ' . $i . ' — image', 'md_milestone_' . $i . '_image' );
	}
	$md[] = array( 'key' => 'field_md_tab_brand', 'label' => 'Managing Director ▸ Brand', 'type' => 'tab' );
	$md[] = advay_acf_text_field( 'field_md_brand_heading', 'Brand heading', 'md_brand_heading' );
	$md[] = advay_acf_text_field( 'field_md_brand_text', 'Brand text', 'md_brand_text', 'textarea', 4 );
	$md[] = advay_acf_image_field( 'field_md_brand_image', 'Brand image', 'md_brand_image' );
	$md[] = array(
		'key'           => 'field_md_brand_cta',
		'label'         => 'Brand CTA',
		'name'          => 'md_brand_cta',
		'type'          => 'link',
		'return_format' => 'array',
	);
	$md[] = array( 'key' => 'field_md_tab_chain', 'label' => 'Managing Director ▸ Business chain', 'type' => 'tab' );
	$md[] = advay_acf_text_field( 'field_md_chain_heading', 'Chain heading', 'md_chain_heading' );
	$md[] = advay_acf_text_field( 'field_md_chain_lead', 'Chain lead', 'md_chain_lead', 'textarea', 2 );
	for ( $i = 1; $i <= 6; $i++ ) {
		$md[] = advay_acf_text_field( 'field_md_chain_' . $i, 'Chain step ' . $i . ' label', 'md_chain_' . $i . '_label' );
	}
	$md[] = array( 'key' => 'field_md_tab_numbers', 'label' => 'Managing Director ▸ Numbers', 'type' => 'tab' );
	$md[] = advay_acf_text_field( 'field_md_numbers_heading', 'Numbers heading', 'md_numbers_heading' );
	$md[] = advay_acf_text_field( 'field_md_numbers_footer', 'Numbers footer text', 'md_numbers_footer', 'textarea', 3 );
	for ( $i = 1; $i <= 4; $i++ ) {
		$md[] = advay_acf_text_field( 'field_md_stat_' . $i . '_value', 'Stat ' . $i . ' — value', 'md_stat_' . $i . '_value' );
		$md[] = advay_acf_text_field( 'field_md_stat_' . $i . '_label', 'Stat ' . $i . ' — label', 'md_stat_' . $i . '_label' );
	}
	$md[] = array( 'key' => 'field_md_tab_philosophy', 'label' => 'Managing Director ▸ Philosophy', 'type' => 'tab' );
	$md[] = advay_acf_text_field( 'field_md_phil_heading', 'Philosophy heading', 'md_philosophy_heading' );
	$md[] = advay_acf_text_field( 'field_md_phil_quote', 'Philosophy quote', 'md_philosophy_quote', 'textarea', 3 );
	for ( $i = 1; $i <= 4; $i++ ) {
		$md[] = advay_acf_text_field( 'field_md_phil_' . $i . '_title', 'Value ' . $i . ' — title', 'md_philosophy_' . $i . '_title' );
		$md[] = advay_acf_text_field( 'field_md_phil_' . $i . '_text', 'Value ' . $i . ' — text', 'md_philosophy_' . $i . '_text' );
	}
	$md[] = array( 'key' => 'field_md_tab_legacy', 'label' => 'Managing Director ▸ Legacy', 'type' => 'tab' );
	$md[] = advay_acf_text_field( 'field_md_legacy_heading', 'Legacy heading', 'md_legacy_heading' );
	$md[] = advay_acf_text_field( 'field_md_legacy_text', 'Legacy text', 'md_legacy_text', 'textarea', 2 );
	for ( $i = 1; $i <= 3; $i++ ) {
		$md[] = advay_acf_text_field( 'field_md_legacy_p_' . $i, 'Legacy pillar ' . $i, 'md_legacy_pillar_' . $i );
		$md[] = advay_acf_image_field( 'field_md_legacy_img_' . $i, 'Legacy photo ' . $i, 'md_legacy_photo_' . $i );
	}
	$md[] = array( 'key' => 'field_md_tab_future', 'label' => 'Managing Director ▸ Future', 'type' => 'tab' );
	$md[] = advay_acf_text_field( 'field_md_future_heading', 'Future heading', 'md_future_heading' );
	$md[] = advay_acf_text_field( 'field_md_future_lead', 'Future lead', 'md_future_lead', 'textarea', 2 );
	for ( $i = 1; $i <= 3; $i++ ) {
		$md[] = advay_acf_text_field( 'field_md_future_' . $i, 'Future card ' . $i . ' title', 'md_future_' . $i . '_title' );
	}
	$md[] = array( 'key' => 'field_md_tab_connect', 'label' => 'Managing Director ▸ Connect', 'type' => 'tab' );
	$md[] = advay_acf_text_field( 'field_md_connect_heading', 'Connect heading', 'md_connect_heading' );
	$md[] = advay_acf_text_field( 'field_md_connect_text', 'Connect text', 'md_connect_text', 'textarea', 3 );
	$md[] = array(
		'key'           => 'field_md_connect_cta',
		'label'         => 'Connect CTA',
		'name'          => 'md_connect_cta',
		'type'          => 'link',
		'return_format' => 'array',
	);

	acf_add_local_field_group(
		array(
			'key'      => 'group_advay_managing_director',
			'title'    => 'Managing Director Page Content',
			'fields'   => $md,
			'location' => advay_acf_location_page_template( 'page-managing-director.php' ),
			'active'   => true,
		)
	);

	/* ---------- Quote (Instant Quote) ---------- */
	$quote = array(
		array( 'key' => 'field_quote_tab_hero', 'label' => 'Quote ▸ Hero', 'type' => 'tab' ),
		advay_acf_text_field( 'field_quote_eyebrow', 'Eyebrow', 'quote_eyebrow' ),
		advay_acf_text_field( 'field_quote_heading', 'Heading (H1)', 'quote_heading' ),
		advay_acf_text_field( 'field_quote_lead', 'Supporting line', 'quote_lead', 'textarea', 3 ),
		array( 'key' => 'field_quote_tab_points', 'label' => 'Quote ▸ Reassurance points', 'type' => 'tab' ),
	);
	for ( $i = 1; $i <= 3; $i++ ) {
		$quote[] = advay_acf_text_field( 'field_quote_pt_' . $i . '_value', 'Point ' . $i . ' — headline', 'quote_point_' . $i . '_value' );
		$quote[] = advay_acf_text_field( 'field_quote_pt_' . $i . '_label', 'Point ' . $i . ' — label', 'quote_point_' . $i . '_label' );
		$quote[] = advay_acf_text_field( 'field_quote_pt_' . $i . '_note', 'Point ' . $i . ' — note', 'quote_point_' . $i . '_note' );
	}
	$quote[] = array( 'key' => 'field_quote_tab_form', 'label' => 'Quote ▸ Form', 'type' => 'tab' );
	$quote[] = advay_acf_text_field( 'field_quote_form_intro', 'Form intro line', 'quote_form_intro', 'textarea', 2 );
	$quote[] = array( 'key' => 'field_quote_tab_alt', 'label' => 'Quote ▸ Talk instead', 'type' => 'tab' );
	$quote[] = advay_acf_text_field( 'field_quote_alt_heading', 'Alternate path heading', 'quote_alt_heading' );
	$quote[] = advay_acf_text_field( 'field_quote_alt_lead', 'Alternate path lead', 'quote_alt_lead', 'textarea', 2 );

	acf_add_local_field_group(
		array(
			'key'      => 'group_advay_quote',
			'title'    => 'Quote Page Content',
			'fields'   => $quote,
			'location' => advay_acf_location_page_template( 'page-quote.php' ),
			'active'   => true,
		)
	);

	$pricing_fields = array(
		array(
			'key'   => 'field_pricing_hl_tab',
			'label' => 'Pricing ▸ Hero highlights',
			'type'  => 'tab',
		),
		array(
			'key'   => 'field_pricing_hl_note',
			'label' => 'Note',
			'type'  => 'message',
			'message' => 'These four cards sit above the rate table. Leave a field empty to keep the current hardcoded default. Does not change Pricing Rates CPT rows.',
		),
	);

	for ( $i = 1; $i <= 4; $i++ ) {
		$pricing_fields[] = array(
			'key'   => 'field_pricing_hl_' . $i . '_value',
			'label' => 'Highlight ' . $i . ' value',
			'name'  => 'pricing_highlight_' . $i . '_value',
			'type'  => 'text',
			'instructions' => 'Large figure (e.g. $1.00).',
		);
		$pricing_fields[] = array(
			'key'   => 'field_pricing_hl_' . $i . '_label',
			'label' => 'Highlight ' . $i . ' eyebrow',
			'name'  => 'pricing_highlight_' . $i . '_label',
			'type'  => 'text',
			'instructions' => 'Small label above the figure (e.g. Item prep from).',
		);
		$pricing_fields[] = array(
			'key'   => 'field_pricing_hl_' . $i . '_note',
			'label' => 'Highlight ' . $i . ' note',
			'name'  => 'pricing_highlight_' . $i . '_note',
			'type'  => 'text',
			'instructions' => 'Supporting line under the figure.',
		);
	}

	/* Hero copy, rate-group headings, empty-state and bottom CTA. */
	$pricing_fields[] = array( 'key' => 'field_pricing_copy_tab', 'label' => 'Pricing ▸ Hero & labels', 'type' => 'tab' );
	$pricing_fields[] = advay_acf_text_field( 'field_pricing_hero_eyebrow', 'Hero eyebrow', 'pricing_hero_eyebrow' );
	$pricing_fields[] = advay_acf_text_field( 'field_pricing_hero_heading', 'Hero heading (H1)', 'pricing_hero_heading' );
	$pricing_fields[] = advay_acf_text_field( 'field_pricing_hero_lead', 'Hero description', 'pricing_hero_lead', 'textarea', 3 );
	$pricing_fields[] = advay_acf_text_field( 'field_pricing_group_prep', 'Section heading — Prep', 'pricing_group_prep' );
	$pricing_fields[] = advay_acf_text_field( 'field_pricing_group_inbound', 'Section heading — Inbound', 'pricing_group_inbound' );
	$pricing_fields[] = advay_acf_text_field( 'field_pricing_group_storage', 'Section heading — Storage', 'pricing_group_storage' );
	$pricing_fields[] = advay_acf_text_field( 'field_pricing_group_outbound', 'Section heading — Outbound', 'pricing_group_outbound' );
	$pricing_fields[] = advay_acf_text_field( 'field_pricing_group_labor', 'Section heading — Labor & extras', 'pricing_group_labor' );
	$pricing_fields[] = advay_acf_text_field( 'field_pricing_empty', 'No-results message', 'pricing_empty' );
	$pricing_fields[] = advay_acf_text_field( 'field_pricing_cta_copy', 'Bottom CTA — text', 'pricing_cta_copy', 'textarea', 2 );
	$pricing_fields[] = advay_acf_text_field( 'field_pricing_cta_button', 'Bottom CTA — button label', 'pricing_cta_button' );

	acf_add_local_field_group(
		array(
			'key'      => 'group_advay_pricing_page',
			'title'    => 'Pricing Page Highlights',
			'fields'   => $pricing_fields,
			'location' => advay_acf_location_page_template( 'page-pricing.php' ),
			'active'   => true,
		)
	);

	/* ---------- Services (default template, slug: services) ---------- */
	$img = function ( $key, $label, $name ) {
		return array(
			'key'           => $key,
			'label'         => $label,
			'name'          => $name,
			'type'          => 'image',
			'return_format' => 'array',
			'preview_size'  => 'medium',
			'library'       => 'all',
			'instructions'  => 'Leave empty to keep the built-in image.',
		);
	};

	$svc = array(
		array( 'key' => 'field_svc_tab_hero', 'label' => 'Services ▸ Hero', 'type' => 'tab' ),
		advay_acf_text_field( 'field_svc_pill', 'Hero pill', 'services_pill' ),
		advay_acf_text_field( 'field_svc_h1', 'Hero heading', 'services_heading', 'textarea', 2 ),
		advay_acf_text_field( 'field_svc_lead', 'Hero description', 'services_lead', 'textarea', 3 ),
		advay_acf_text_field( 'field_svc_cta', 'Hero button label', 'services_hero_cta_label' ),
		advay_acf_text_field( 'field_svc_seelink', 'Hero "see how" link text', 'services_see_link' ),

		array( 'key' => 'field_svc_tab_why', 'label' => 'Services ▸ Why section', 'type' => 'tab' ),
		advay_acf_text_field( 'field_svc_why_h2', 'Heading', 'services_why_heading', 'textarea', 2 ),
		advay_acf_text_field( 'field_svc_why_intro', 'Intro', 'services_why_intro', 'textarea', 2 ),
	);
	for ( $i = 1; $i <= 4; $i++ ) {
		$svc[] = advay_acf_text_field( 'field_svc_why_' . $i . '_t', 'Card ' . $i . ' — title', 'services_why_card_' . $i . '_title' );
		$svc[] = advay_acf_text_field( 'field_svc_why_' . $i . '_d', 'Card ' . $i . ' — description', 'services_why_card_' . $i . '_desc', 'textarea', 2 );
	}

	$svc[] = array( 'key' => 'field_svc_tab_market', 'label' => 'Services ▸ Market section', 'type' => 'tab' );
	$svc[] = advay_acf_text_field( 'field_svc_mkt_h2', 'Heading', 'services_market_heading', 'textarea', 2 );
	$svc[] = $img( 'field_svc_mkt_img1', 'Photo 1', 'services_market_photo_1' );
	$svc[] = advay_acf_text_field( 'field_svc_mkt_cap1', 'Photo 1 caption', 'services_market_caption_1' );
	$svc[] = $img( 'field_svc_mkt_img2', 'Photo 2', 'services_market_photo_2' );
	$svc[] = advay_acf_text_field( 'field_svc_mkt_cap2', 'Photo 2 caption', 'services_market_caption_2' );
	for ( $i = 1; $i <= 4; $i++ ) {
		$svc[] = advay_acf_text_field( 'field_svc_mkt_b' . $i, 'Benefit ' . $i, 'services_market_benefit_' . $i, 'textarea', 2 );
	}
	$svc[] = advay_acf_text_field( 'field_svc_mkt_ready', 'Sub-CTA text', 'services_market_ready' );
	$svc[] = advay_acf_text_field( 'field_svc_mkt_rlabel', 'Sub-CTA button label', 'services_market_ready_label' );

	$svc[] = array( 'key' => 'field_svc_tab_steps', 'label' => 'Services ▸ Steps section', 'type' => 'tab' );
	$svc[] = advay_acf_text_field( 'field_svc_steps_h2', 'Heading', 'services_steps_heading', 'textarea', 2 );
	$svc[] = advay_acf_text_field( 'field_svc_steps_btn', 'Onboarding button label', 'services_steps_btn_label' );
	for ( $i = 1; $i <= 3; $i++ ) {
		$svc[] = advay_acf_text_field( 'field_svc_step_' . $i . '_h', 'Step ' . $i . ' — heading', 'services_step_' . $i . '_heading' );
		$svc[] = advay_acf_text_field( 'field_svc_step_' . $i . '_d', 'Step ' . $i . ' — description', 'services_step_' . $i . '_desc', 'textarea', 3 );
		$svc[] = $img( 'field_svc_step_' . $i . '_img', 'Step ' . $i . ' — image', 'services_step_' . $i . '_image' );
	}

	$svc[] = array( 'key' => 'field_svc_tab_final', 'label' => 'Services ▸ Final CTA', 'type' => 'tab' );
	$svc[] = advay_acf_text_field( 'field_svc_final_h2', 'Heading', 'services_final_heading', 'textarea', 2 );
	$svc[] = advay_acf_text_field( 'field_svc_final_btn', 'Button label', 'services_final_btn_label' );

	$svc[] = array( 'key' => 'field_svc_tab_tiles', 'label' => 'Services ▸ Platform tiles', 'type' => 'tab' );
	$svc[] = advay_acf_text_field( 'field_svc_tile_amazon', 'Amazon tile — label', 'services_tile_amazon' );
	$svc[] = advay_acf_text_field( 'field_svc_tile_walmart', 'Walmart tile — label', 'services_tile_walmart' );
	$svc[] = advay_acf_text_field( 'field_svc_tile_tiktok', 'TikTok tile — label', 'services_tile_tiktok' );
	$svc[] = advay_acf_text_field( 'field_svc_tile_dtc_name', 'DTC tile — name', 'services_tile_dtc_name' );
	$svc[] = advay_acf_text_field( 'field_svc_tile_dtc_more', 'DTC tile — label', 'services_tile_dtc_more' );

	acf_add_local_field_group(
		array(
			'key'      => 'group_advay_services_page',
			'title'    => 'Services Page Content',
			'fields'   => $svc,
			'location' => advay_acf_location_page_template( 'page-services.php' ),
			'active'   => true,
		)
	);

	/* ---------- Join Our Team ---------- */
	$jt = array(
		array( 'key' => 'field_jt_tab_intro', 'label' => 'Join Team ▸ Intro', 'type' => 'tab' ),
		advay_acf_text_field( 'field_jt_eyebrow', 'Eyebrow', 'jt_eyebrow' ),
		advay_acf_text_field( 'field_jt_h1', 'Heading', 'jt_heading', 'textarea', 2 ),
		advay_acf_text_field( 'field_jt_aside', 'Intro paragraph', 'jt_aside', 'textarea', 4 ),
		array( 'key' => 'field_jt_tab_vm', 'label' => 'Join Team ▸ Vision & Mission', 'type' => 'tab' ),
		advay_acf_text_field( 'field_jt_vlabel', 'Vision label', 'jt_vision_label' ),
		advay_acf_text_field( 'field_jt_vtext', 'Vision text', 'jt_vision_text', 'textarea', 3 ),
		advay_acf_text_field( 'field_jt_mlabel', 'Mission label', 'jt_mission_label' ),
		advay_acf_text_field( 'field_jt_mtext', 'Mission text', 'jt_mission_text', 'textarea', 4 ),
		array( 'key' => 'field_jt_tab_cta', 'label' => 'Join Team ▸ CTA', 'type' => 'tab' ),
		advay_acf_text_field( 'field_jt_cta_h', 'CTA heading', 'jt_cta_heading', 'textarea', 2 ),
		advay_acf_text_field( 'field_jt_cta_email', 'Email button label', 'jt_cta_email_label' ),
		advay_acf_text_field( 'field_jt_cta_talk', 'Secondary button label', 'jt_cta_talk_label' ),
	);

	/* ---------- Contact ---------- */
	$ct = array(
		array( 'key' => 'field_ct_tab_intro', 'label' => 'Contact ▸ Header', 'type' => 'tab' ),
		advay_acf_text_field( 'field_ct_eyebrow', 'Eyebrow', 'contact_eyebrow' ),
		advay_acf_text_field( 'field_ct_title', 'Hero title', 'contact_title' ),
		array( 'key' => 'field_ct_tab_info', 'label' => 'Contact ▸ Contact details', 'type' => 'tab' ),
		advay_acf_text_field( 'field_ct_loc_label', 'Location label', 'contact_location_label' ),
		advay_acf_text_field( 'field_ct_address', 'Address', 'contact_address', 'textarea', 2 ),
		advay_acf_text_field( 'field_ct_email_label', 'Email label', 'contact_email_label' ),
		array( 'key' => 'field_ct_tab_form', 'label' => 'Contact ▸ Form', 'type' => 'tab' ),
		advay_acf_text_field( 'field_ct_form_heading', 'Form heading', 'contact_form_heading' ),
		advay_acf_text_field( 'field_ct_form_sub', 'Form subtext', 'contact_form_sub', 'textarea', 2 ),
		array(
			'key'          => 'field_ct_form_id',
			'label'        => 'Gravity Form ID',
			'name'         => 'contact_form_id',
			'type'         => 'number',
			'instructions' => 'The Gravity Forms ID to embed (Forms list shows each ID). Leave 0 to show an email fallback.',
		),
		array( 'key' => 'field_ct_tab_cta', 'label' => 'Contact ▸ Schedule CTA', 'type' => 'tab' ),
		advay_acf_text_field( 'field_ct_sched_label', 'Schedule button label', 'contact_schedule_label' ),
	);

	acf_add_local_field_group(
		array(
			'key'      => 'group_advay_contact_page',
			'title'    => 'Contact Page Content',
			'fields'   => $ct,
			'location' => advay_acf_location_page_template( 'page-contact.php' ),
			'active'   => true,
		)
	);

	acf_add_local_field_group(
		array(
			'key'      => 'group_advay_jointeam_page',
			'title'    => 'Join Our Team Content',
			'fields'   => $jt,
			'location' => advay_acf_location_page_template( 'page-join-team.php' ),
			'active'   => true,
		)
	);

	/* ---------- Amazon / Walmart standalone pages ---------- */
	$mp = array(
		array( 'key' => 'field_mp_tab_hero', 'label' => 'Amazon / Walmart ▸ Hero', 'type' => 'tab' ),
		advay_acf_text_field( 'field_mp_eyebrow', 'Eyebrow', 'mp_eyebrow' ),
		advay_acf_text_field( 'field_mp_heading', 'Heading', 'mp_heading', 'textarea', 2 ),
		advay_acf_text_field( 'field_mp_lead', 'Lead', 'mp_lead', 'textarea', 4 ),
		array( 'key' => 'field_mp_tab_problem', 'label' => 'Amazon / Walmart ▸ Problem', 'type' => 'tab' ),
		advay_acf_text_field( 'field_mp_problem_heading', 'Problem heading', 'mp_problem_heading' ),
		advay_acf_text_field( 'field_mp_problem_1', 'Problem bullet 1', 'mp_problem_1', 'textarea', 3 ),
		advay_acf_text_field( 'field_mp_problem_2', 'Problem bullet 2', 'mp_problem_2', 'textarea', 3 ),
		advay_acf_text_field( 'field_mp_problem_3', 'Problem bullet 3', 'mp_problem_3', 'textarea', 3 ),
		advay_acf_text_field( 'field_mp_guide_label', 'Guide button label', 'mp_guide_label' ),
		advay_acf_text_field( 'field_mp_guide_note', 'Guide note', 'mp_guide_note', 'textarea', 2 ),
		array( 'key' => 'field_mp_tab_steps', 'label' => 'Amazon / Walmart ▸ Steps', 'type' => 'tab' ),
		advay_acf_text_field( 'field_mp_steps_heading', 'Steps heading', 'mp_steps_heading' ),
		advay_acf_text_field( 'field_mp_steps_lead', 'Steps intro', 'mp_steps_lead', 'textarea', 3 ),
	);
	for ( $i = 1; $i <= 8; $i++ ) {
		$mp[] = advay_acf_text_field( 'field_mp_step_' . $i . '_title', 'Step ' . $i . ' — title', 'mp_step_' . $i . '_title' );
		$mp[] = advay_acf_text_field( 'field_mp_step_' . $i . '_body', 'Step ' . $i . ' — copy', 'mp_step_' . $i . '_body', 'textarea', 4 );
		$mp[] = advay_acf_image_field( 'field_mp_step_' . $i . '_image', 'Step ' . $i . ' — Hopstack / warehouse photo', 'mp_step_' . $i . '_image' );
		$mp[] = advay_acf_text_field( 'field_mp_step_' . $i . '_note', 'Step ' . $i . ' — photo caption', 'mp_step_' . $i . '_note' );
	}
	$mp[] = array( 'key' => 'field_mp_tab_cta', 'label' => 'Amazon / Walmart ▸ CTA', 'type' => 'tab' );
	$mp[] = advay_acf_text_field( 'field_mp_cta_heading', 'CTA heading', 'mp_cta_heading' );
	$mp[] = advay_acf_text_field( 'field_mp_cta_copy', 'CTA copy', 'mp_cta_copy', 'textarea', 2 );

	acf_add_local_field_group(
		array(
			'key'      => 'group_advay_marketplace_pages',
			'title'    => 'Amazon / Walmart Page Content',
			'fields'   => $mp,
			'location' => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'page-amazon.php',
					),
				),
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'page-walmart.php',
					),
				),
			),
			'active'   => true,
		)
	);

	/* ---------- Blogs mega-menu (header dropdown) ---------- */
	$bm = array(
		array(
			'key'   => 'field_bm_tab_cards',
			'label' => 'Blogs Menu ▸ Dropdown images',
			'type'  => 'tab',
		),
		array(
			'key'     => 'field_bm_intro',
			'label'   => '',
			'name'    => '',
			'type'    => 'message',
			'message' => 'These images show ONLY in the "Blogs" dropdown at the top of the site. They are separate from the cover image on each blog post — changing one here does not change the blog post itself. Leave a box empty to use that post\'s own cover image.',
		),
	);
	for ( $i = 1; $i <= 3; $i++ ) {
		$bm[] = advay_acf_image_field( 'field_bm_card_' . $i . '_image', 'Dropdown card ' . $i . ' — image', 'blogs_menu_card_' . $i . '_image' );
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_advay_blogs_menu',
			'title'    => 'Blogs Menu (header dropdown)',
			'fields'   => $bm,
			'location' => advay_acf_location_page_template( 'blogs-menu' ),
			'active'   => true,
		)
	);

	/* ---------- Global labels (blog listing, success-story pages, misc) ---------- */
	$gl = array(
		array( 'key' => 'field_gl_tab_blog', 'label' => 'Blog listing ▸ Header', 'type' => 'tab' ),
		advay_acf_text_field( 'field_gl_blog_heading', 'Blog listing — heading', 'blog_index_heading' ),
		advay_acf_text_field( 'field_gl_blog_lead', 'Blog listing — description', 'blog_index_lead', 'textarea', 2 ),
		advay_acf_text_field( 'field_gl_blog_all', "Blog listing — 'All topics' label", 'blog_index_all_topics' ),
		advay_acf_text_field( 'field_gl_blog_empty', 'Blog listing — empty message', 'blog_index_empty' ),

		array( 'key' => 'field_gl_tab_ss', 'label' => 'Success story pages ▸ Labels', 'type' => 'tab' ),
		array( 'key' => 'field_gl_ss_msg', 'label' => '', 'name' => '', 'type' => 'message', 'message' => 'These are the fixed labels/CTA on EVERY success-story page. The story content itself is edited under the Success Stories menu.' ),
		advay_acf_text_field( 'field_gl_ss_eyebrow', "Eyebrow ('Success story')", 'ss_chrome_eyebrow' ),
		advay_acf_text_field( 'field_gl_ss_watch', "'Watch their story' label", 'ss_chrome_watch' ),
		advay_acf_text_field( 'field_gl_ss_results', "'The results' heading", 'ss_chrome_results' ),
		advay_acf_text_field( 'field_gl_ss_watchfull', "'Watch the full testimonial' label", 'ss_chrome_watch_full' ),
		advay_acf_text_field( 'field_gl_ss_transform', "'The transformation' heading", 'ss_chrome_transformation' ),
		advay_acf_text_field( 'field_gl_ss_before', "'Before' column label", 'ss_chrome_before' ),
		advay_acf_text_field( 'field_gl_ss_after', "'After' column label", 'ss_chrome_after' ),
		advay_acf_text_field( 'field_gl_ss_cta_h', 'CTA heading', 'ss_chrome_cta_heading', 'textarea', 2 ),
		advay_acf_text_field( 'field_gl_ss_cta_copy', 'CTA copy', 'ss_chrome_cta_copy', 'textarea', 2 ),
		advay_acf_text_field( 'field_gl_ss_cta_btn', 'CTA button label', 'ss_chrome_cta_button' ),

		array( 'key' => 'field_gl_tab_misc', 'label' => 'Misc labels', 'type' => 'tab' ),
		advay_acf_text_field( 'field_gl_trust_watch', "Homepage trust ▸ 'Watch the review' label", 'trust_watch_review' ),
		advay_acf_text_field( 'field_gl_contact_wa', 'Contact page ▸ WhatsApp label', 'contact_whatsapp_label' ),
		advay_acf_text_field( 'field_gl_contact_email', 'Contact page ▸ form fallback line', 'contact_email_fallback' ),

		array( 'key' => 'field_gl_tab_footer', 'label' => 'Footer ▸ Columns & links', 'type' => 'tab' ),
		array( 'key' => 'field_gl_footer_msg', 'label' => '', 'name' => '', 'type' => 'message', 'message' => 'The words in the footer columns. The links stay the same — only the words change. Leave a box empty to keep the default.' ),
		advay_acf_text_field( 'field_gl_ft_col_explore', "Column heading — 'Explore'", 'footer_col_explore' ),
		advay_acf_text_field( 'field_gl_ft_ex_what', "Explore — 'What we do'", 'footer_ex_what' ),
		advay_acf_text_field( 'field_gl_ft_ex_stories', "Explore — 'Success stories'", 'footer_ex_stories' ),
		advay_acf_text_field( 'field_gl_ft_ex_learn', "Explore — 'Learn'", 'footer_ex_learn' ),
		advay_acf_text_field( 'field_gl_ft_ex_quote', "Explore — 'Get an Instant Quote'", 'footer_ex_quote' ),
		advay_acf_text_field( 'field_gl_ft_ex_contact', "Explore — 'Contact'", 'footer_ex_contact' ),
		advay_acf_text_field( 'field_gl_ft_ex_company', "Explore — 'Company'", 'footer_ex_company' ),
		advay_acf_text_field( 'field_gl_ft_col_services', "Column heading — 'Services'", 'footer_col_services' ),
		advay_acf_text_field( 'field_gl_ft_svc_amazon', "Services — 'Amazon FBA prep'", 'footer_svc_amazon' ),
		advay_acf_text_field( 'field_gl_ft_svc_walmart', "Services — 'Walmart WFS prep'", 'footer_svc_walmart' ),
		advay_acf_text_field( 'field_gl_ft_svc_tiktok', "Services — 'TikTok Shop prep'", 'footer_svc_tiktok' ),
		advay_acf_text_field( 'field_gl_ft_svc_receiving', "Services — 'Receiving, labeling & forwarding'", 'footer_svc_receiving' ),
		advay_acf_text_field( 'field_gl_ft_col_company', "Column heading — 'Company'", 'footer_col_company' ),
		advay_acf_text_field( 'field_gl_ft_co_pricing', "Company — 'Pricing'", 'footer_co_pricing' ),
		advay_acf_text_field( 'field_gl_ft_co_onboarding', "Company — 'Onboarding'", 'footer_co_onboarding' ),
		advay_acf_text_field( 'field_gl_ft_co_how', "Company — 'How it works'", 'footer_co_how' ),
		advay_acf_text_field( 'field_gl_ft_co_stories', "Company — 'Success stories'", 'footer_co_stories' ),
		advay_acf_text_field( 'field_gl_ft_co_contact', "Company — 'Contact'", 'footer_co_contact' ),
		advay_acf_text_field( 'field_gl_ft_col_contact', "Column heading — 'Contact'", 'footer_col_contact' ),
		advay_acf_text_field( 'field_gl_ft_rights', "Bottom line — 'All rights reserved.'", 'footer_rights' ),
		advay_acf_text_field( 'field_gl_ft_meta', "Bottom line — 'Amazon FBA · Walmart WFS · TikTok Shop'", 'footer_meta' ),

		array( 'key' => 'field_gl_tab_ui', 'label' => 'Menu & button labels', 'type' => 'tab' ),
		advay_acf_text_field( 'field_gl_nav_company', "Top menu — 'Company'", 'nav_label_company' ),
		advay_acf_text_field( 'field_gl_nav_what', "Top menu — 'What we do'", 'nav_label_what' ),
		advay_acf_text_field( 'field_gl_nav_stories', "Top menu — 'Success stories'", 'nav_label_stories' ),
		advay_acf_text_field( 'field_gl_nav_blogs', "Top menu — 'Blogs'", 'nav_label_blogs' ),
		advay_acf_text_field( 'field_gl_read_more', "'Read More' (blog & story cards)", 'label_read_more' ),
		advay_acf_text_field( 'field_gl_view_all_blogs', "Blogs menu — 'View all blogs'", 'label_view_all_blogs' ),
		advay_acf_text_field( 'field_gl_all_blogs', "Blog post — 'All blogs' back link", 'label_all_blogs' ),
		advay_acf_text_field( 'field_gl_blog_search', "Blog listing — search box hint ('Search')", 'label_blog_search' ),
		advay_acf_text_field( 'field_gl_mp_quote', "Amazon / Walmart — 'Get a custom quote' button", 'label_mp_quote' ),
		advay_acf_text_field( 'field_gl_mp_steps', "Amazon / Walmart — 'See every step' link", 'label_mp_steps' ),
		advay_acf_text_field( 'field_gl_pr_all', "Pricing filter — 'All'", 'pricing_filter_all' ),
		advay_acf_text_field( 'field_gl_pr_standard', "Pricing filter — 'Standard'", 'pricing_filter_standard' ),
		advay_acf_text_field( 'field_gl_pr_addon', "Pricing filter — 'Add-on'", 'pricing_filter_addon' ),
		advay_acf_text_field( 'field_gl_pr_search', "Pricing — 'Search' label", 'pricing_search_label' ),
		advay_acf_text_field( 'field_gl_pr_search_hint', "Pricing — search box hint ('Prep, storage, container…')", 'pricing_search_hint' ),
		advay_acf_text_field( 'field_gl_map_from', "Map — 'from EPC'", 'map_label_from' ),
		advay_acf_text_field( 'field_gl_map_drive', "Map — 'drive time'", 'map_label_drive' ),
		advay_acf_text_field( 'field_gl_map_addr', "Map — 'Address'", 'map_label_address' ),
		advay_acf_text_field( 'field_gl_map_tz', "Map — 'Time zone'", 'map_label_tz' ),
		advay_acf_text_field( 'field_gl_map_time', "Map — 'Local time now'", 'map_label_local_time' ),
		advay_acf_text_field( 'field_gl_map_expand', "Map — 'Click to expand'", 'map_label_expand' ),
	);

	acf_add_local_field_group(
		array(
			'key'      => 'group_advay_global_labels',
			'title'    => 'Global Labels (blog, success stories, misc)',
			'fields'   => $gl,
			'location' => advay_acf_location_page_template( 'global-labels' ),
			'active'   => true,
		)
	);

	/* ---------- Logos, photos & videos that used to be fixed theme files ---------- */
	$url_field = function ( $key, $label, $name, $help ) {
		return array( 'key' => $key, 'label' => $label, 'name' => $name, 'type' => 'url', 'instructions' => $help );
	};
	$img_field = function ( $key, $label, $name, $help ) {
		$f                 = advay_acf_image_field( $key, $label, $name );
		$f['instructions'] = $help;
		return $f;
	};
	$md = array(
		array( 'key' => 'field_media_tab_logos', 'label' => 'Logos ▸ Site logo & partner badges', 'type' => 'tab' ),
		array( 'key' => 'field_media_logos_msg', 'label' => '', 'name' => '', 'type' => 'message', 'message' => 'Leave a box empty to keep the logo that is on the website now. Use a PNG or SVG with a see-through background.' ),
		$img_field( 'field_media_site_logo', 'Site logo (header & footer)', 'site_logo', 'The Elite Prep logo at the top-left and in the footer. About 340×96 pixels.' ),
		$img_field( 'field_media_badge_amazon', 'Amazon SPN badge', 'badge_amazon_spn', 'Shows in the header, on the Services page and on the Amazon page.' ),
		$img_field( 'field_media_badge_walmart', 'Walmart Marketplace badge', 'badge_walmart_marketplace', 'Shows in the header, on the Services page and on the Walmart page.' ),
		$img_field( 'field_media_logo_amazon', 'Amazon logo (homepage tabs & Services page)', 'logo_amazon', '' ),
		$img_field( 'field_media_logo_walmart', 'Walmart logo (homepage tabs & Services page)', 'logo_walmart', '' ),
		$img_field( 'field_media_logo_tiktok', 'TikTok Shop logo (homepage tabs & Services page)', 'logo_tiktok', '' ),
		$img_field( 'field_media_pin_amazon', 'Map pin logo — Amazon', 'map_pin_amazon', 'Small logo on the homepage map.' ),
		$img_field( 'field_media_pin_walmart', 'Map pin logo — Walmart', 'map_pin_walmart', 'Small logo on the homepage map.' ),
		$img_field( 'field_media_pin_tiktok', 'Map pin logo — TikTok', 'map_pin_tiktok', 'Small logo on the homepage map.' ),

		array( 'key' => 'field_media_tab_videos', 'label' => 'Videos ▸ Managing Director & Services', 'type' => 'tab' ),
		$url_field( 'field_media_md_video', 'Managing Director video URL', 'md_video_url', 'MP4 link. Plays on the homepage and at the top of the Managing Director page.' ),
		$url_field( 'field_media_svc_video', 'Services page top video URL', 'services_hero_video_url', 'MP4 link. The moving background at the top of the Services page.' ),

		array( 'key' => 'field_media_tab_photos', 'label' => 'Photos ▸ Background photos', 'type' => 'tab' ),
		$img_field( 'field_media_mission_bg', 'Mission / Vision background photo', 'mission_bg_image', 'Dark background behind Mission & Vision on the Our Story and Join Our Team pages. Wide photo, about 1920 pixels.' ),
	);

	acf_add_local_field_group(
		array(
			'key'      => 'group_advay_site_media',
			'title'    => 'Logos, Photos & Videos',
			'fields'   => $md,
			'location' => advay_acf_location_page_template( 'site-media' ),
			'active'   => true,
		)
	);
}
add_action( 'acf/init', 'advay_register_marketing_page_acf_fields' );
