<?php
/**
 * Standalone Amazon FBA / Walmart WFS SEO pages — operator copy + floor photos.
 *
 * Hopstack screenshots can be dropped in via ACF step images. Warehouse photos
 * are the fallback until those uploads exist.
 *
 * @package Advay_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Amazon FBA prep page URL (/amazon-fba-prep/).
 *
 * @return string
 */
function advay_amazon_page_url() {
	$page = get_page_by_path( 'amazon-fba-prep' );
	if ( $page instanceof WP_Post ) {
		return get_permalink( $page );
	}
	return advay_amazon_fba_prep_guide_url();
}

/**
 * Walmart WFS prep page URL (/walmart-wfs-prep/).
 *
 * @return string
 */
function advay_walmart_page_url() {
	$page = get_page_by_path( 'walmart-wfs-prep' );
	if ( $page instanceof WP_Post ) {
		return get_permalink( $page );
	}
	return advay_walmart_wfs_prep_guide_url();
}

/**
 * Default warehouse / floor image for a step.
 *
 * @param int $index Step index (0-based).
 * @return string
 */
function advay_marketplace_step_fallback_image( $index ) {
	$files = array(
		'images/svc-warehouse.jpg',
		'images/client-success.jpg',
		'images/svc-warehouse.jpg',
		'images/client-success.jpg',
		'images/svc-warehouse.jpg',
		'images/client-success.jpg',
		'images/svc-warehouse.jpg',
		'images/client-success.jpg',
	);
	$file = isset( $files[ $index ] ) ? $files[ $index ] : 'images/svc-warehouse.jpg';
	return advay_theme_image( $file, advay_asset_uri( $file ) );
}

/**
 * Amazon FBA page defaults.
 *
 * @return array<string, mixed>
 */
function advay_amazon_page_defaults() {
	return array(
		'channel'     => 'amazon',
		'slug'        => 'amazon-fba-prep',
		'eyebrow'     => __( 'Amazon FBA prep — Franklinville, NJ', 'advay-theme' ),
		'heading'     => __( 'Amazon FBA prep the way the dock actually works.', 'advay-theme' ),
		'lead'        => __( 'Amazon stopped fixing your inbound mistakes. If the FNSKU is crooked, the polybag is the wrong mil, or the expiration date does not match the ASN, the pallet sits — or gets refused. This is the floor-level path every shipment takes at Elite Prep Center before it rolls to an Amazon fulfillment center.', 'advay-theme' ),
		'spn_label'   => __( 'Amazon Service Provider Network', 'advay-theme' ),
		'problem_h'   => __( 'The problem sellers live with every week', 'advay-theme' ),
		'problem'     => array(
			__( 'A carton label that does not match the inbound plan. Amazon scans the pallet, the counts disagree, and your inventory is “received” into a problem queue instead of sellable stock.', 'advay-theme' ),
			__( 'Expiration-dated supplements and food that look fine on the shelf but fail Amazon’s remaining-life and date-format rules. That inventory does not come back as a polite email — it gets disposed.', 'advay-theme' ),
			__( 'Removals that were supposed to save stranded units. They land at the wrong door, nobody inspects them, and the relabel cycle wastes the freight you already paid.', 'advay-theme' ),
		),
		'guide_label' => __( 'Prep Work For Amazon FBA', 'advay-theme' ),
		'guide_url'   => advay_amazon_fba_prep_guide_url(),
		'guide_note'  => __( 'Need the written spec sheet? The original guide still lives here — this page is the operational walkthrough.', 'advay-theme' ),
		'steps_h'     => __( 'What happens to your units, step by step', 'advay-theme' ),
		'steps_lead'  => __( 'This is the conversation we have on the floor — not a marketing funnel. Hopstack is the system of record for receipts, tasks, and photos. Drop live screenshots in WP admin when you want the exact UI next to each step.', 'advay-theme' ),
		'steps'       => array(
			array(
				'num'   => '01',
				'title' => __( 'Inbound plan, carton IDs, and the ASN', 'advay-theme' ),
				'body'  => __( 'Before a truck is booked, we need the shipment ID, SKU list, and expected carton count. If Seller Central says 42 cartons and the BOL says 40, we catch it here — not after Amazon has already scanned a short pallet. Carton labels (FBA shipment + box ID) have to match the plan. We will not invent a box ID on the dock to “make it work.”', 'advay-theme' ),
				'note'  => __( 'Hopstack: inbound / ASN screen', 'advay-theme' ),
			),
			array(
				'num'   => '02',
				'title' => __( 'Freight lands at Franklinville', 'advay-theme' ),
				'body'  => __( 'We are 17 miles from Amazon — not a cross-country hop. Truck, LTL, or small parcel: we book a receiving window so your freight is not sitting in a yard hoping someone has a door. Photos start at the seal and the first pallet off the truck. If freight is wet, crushed, or short, that is documented before anyone opens a carton.', 'advay-theme' ),
				'note'  => __( 'Warehouse: inbound dock', 'advay-theme' ),
			),
			array(
				'num'   => '03',
				'title' => __( 'Receive against the ASN — count, then argue', 'advay-theme' ),
				'body'  => __( 'Every carton is checked in against what you said was coming. Overages and shortages are flagged with photos, not a vague “we think we are missing two.” If a SKU is mixed in a carton that the plan called single-SKU, we stop and ask. Guessing is how you get a chargeback two weeks later.', 'advay-theme' ),
				'note'  => __( 'Hopstack: receiving / count exception', 'advay-theme' ),
			),
			array(
				'num'   => '04',
				'title' => __( 'Inspect, photo, and quarantine exceptions', 'advay-theme' ),
				'body'  => __( 'Damaged units, missing inner packs, and unlabeled product do not go onto a prep station. They go into exception with a photo trail so you can decide: prep anyway, return to vendor, or dispose. You should not find out about a crushed case after it has already been labeled and billed.', 'advay-theme' ),
				'note'  => __( 'Hopstack: exception photos', 'advay-theme' ),
			),
			array(
				'num'   => '05',
				'title' => __( 'FNSKU, polybag, and expiration work', 'advay-theme' ),
				'body'  => __( 'This is the work Amazon no longer does for you. FNSKUs have to scan, sit in the right place, and not cover another barcode. Polybags need the right thickness and suffocation warning when required. Expiration dates need the format Amazon wants, on the unit and the master carton, with enough remaining life to clear the FC. We run this as a station checklist — not “whatever the last person remembered.”', 'advay-theme' ),
				'note'  => __( 'Warehouse: labeling station', 'advay-theme' ),
			),
			array(
				'num'   => '06',
				'title' => __( 'Kitting, inserts, and carton rebuilds', 'advay-theme' ),
				'body'  => __( 'Bundles, thank-you cards, and multipacks are built to your spec, then treated as a new SKU with its own FNSKU. Cartons that arrived as a mess get rebuilt so box content in Seller Central is true. A pretty kit that does not match the inbound plan is still a problem carton.', 'advay-theme' ),
				'note'  => __( 'Warehouse: kitting bench', 'advay-theme' ),
			),
			array(
				'num'   => '07',
				'title' => __( 'Box content, pallet, and the handoff to Amazon', 'advay-theme' ),
				'body'  => __( 'We confirm box content, apply Amazon shipment labels, and palletize to the FC that the plan named. Stretch wrap, corner boards, and weight limits are not optional theater — they are how a pallet survives the last 20 minutes of the lane. Then it leaves. You get confirmation that it left, not a shrug.', 'advay-theme' ),
				'note'  => __( 'Warehouse: outbound staging', 'advay-theme' ),
			),
			array(
				'num'   => '08',
				'title' => __( 'Removals, returns, and the second pass', 'advay-theme' ),
				'body'  => __( 'When you pull inventory out of Amazon — removals, customer returns, or a failed inbound — it comes back here. We inspect, relabel with a new FNSKU if needed, re-prep to the current rule set, and send it on a new inbound plan. Removals are not a junk pile. They are recoverable units if someone treats them like inventory.', 'advay-theme' ),
				'note'  => __( 'Warehouse: reverse / removals', 'advay-theme' ),
			),
		),
		'cta_h'       => __( 'Send the next inbound with a receiving plan, not a hope.', 'advay-theme' ),
		'cta_copy'    => __( 'Share SKU counts, marketplace, and timing. We will tell you if we have capacity — and what the first dock appointment looks like.', 'advay-theme' ),
	);
}

/**
 * Walmart WFS page defaults.
 *
 * @return array<string, mixed>
 */
function advay_walmart_page_defaults() {
	return array(
		'channel'     => 'walmart',
		'slug'        => 'walmart-wfs-prep',
		'eyebrow'     => __( 'Walmart WFS prep — Franklinville, NJ', 'advay-theme' ),
		'heading'     => __( 'Walmart WFS prep is not “FBA with a different sticker.”', 'advay-theme' ),
		'lead'        => __( 'Walmart still offers paid prep. Amazon does not. That does not mean you can treat the two inbound programs as interchangeable. Barcodes, pallet rules, and what happens when a carton is wrong are different. This page is the WFS path we run at Elite Prep Center — written like the people who open the cartons.', 'advay-theme' ),
		'spn_label'   => __( 'Walmart Marketplace approved partner', 'advay-theme' ),
		'problem_h'   => __( 'Where WFS shipments actually break', 'advay-theme' ),
		'problem'     => array(
			__( 'Sellers slap an FNSKU on a WFS unit because “it is still a barcode.” Walmart wants a GTIN / UPC that identifies the product — not an Amazon seller-owned label. Wrong barcode, refused receipt.', 'advay-theme' ),
			__( 'Pallets built to Amazon’s habit (overhang, mixed SKUs, no Walmart-facing labels) get rejected or delayed at WFS receiving. The freight already left your building.', 'advay-theme' ),
			__( 'Returns and removals from Walmart sit unlabeled next to Amazon work. Without a separate reverse path, units get prepped for the wrong marketplace.', 'advay-theme' ),
		),
		'guide_label' => __( 'Walmart WFS prep requirements', 'advay-theme' ),
		'guide_url'   => advay_walmart_wfs_prep_guide_url(),
		'guide_note'  => __( 'The original requirements write-up is still the spec. This page is the operational walkthrough we run next to it.', 'advay-theme' ),
		'steps_h'     => __( 'What a WFS inbound looks like on our floor', 'advay-theme' ),
		'steps_lead'  => __( 'Same warehouse as Amazon. Different checklist. Hopstack screenshots can sit on any step — upload them in the page editor when you want the exact UI.', 'advay-theme' ),
		'steps'       => array(
			array(
				'num'   => '01',
				'title' => __( 'WFS inbound plan, not an FBA clone', 'advay-theme' ),
				'body'  => __( 'We start from the Walmart shipment / PO, not a reused Amazon inbound. SKU list, expected cartons, and the FC you are shipping to have to match what Walmart issued. If you send us an FBA shipment ID and hope we “convert it,” we will send it back to you as a question — not a guess on the dock.', 'advay-theme' ),
				'note'  => __( 'Hopstack: WFS inbound', 'advay-theme' ),
			),
			array(
				'num'   => '02',
				'title' => __( 'GTIN / UPC first — then everything else', 'advay-theme' ),
				'body'  => __( 'Every sellable unit needs a scannable GTIN or UPC that Walmart recognizes. We do not cover it with an FNSKU “just in case.” If a unit only has an Amazon label, that is an exception, not a 30-second relabel we hide in the count.', 'advay-theme' ),
				'note'  => __( 'Warehouse: barcode check', 'advay-theme' ),
			),
			array(
				'num'   => '03',
				'title' => __( 'Receive, count, and photograph the door', 'advay-theme' ),
				'body'  => __( 'Same discipline as Amazon: carton counts against the plan, photos on damage, no silent shorts. WFS receiving is unforgiving when the pallet ticket and the physical stack disagree. We would rather pause than send a pretty lie to Walmart.', 'advay-theme' ),
				'note'  => __( 'Hopstack: receiving exception', 'advay-theme' ),
			),
			array(
				'num'   => '04',
				'title' => __( 'Packaging that survives WFS, not just the truck', 'advay-theme' ),
				'body'  => __( 'Sealed, damage-resistant inner packs. Polybag and dunnage when the item will scuff or leak. Walmart’s own prep service exists for a reason — if you outsource to us instead, we still follow WFS packaging, not “whatever we did for FBA last Tuesday.”', 'advay-theme' ),
				'note'  => __( 'Warehouse: prep station', 'advay-theme' ),
			),
			array(
				'num'   => '05',
				'title' => __( 'Carton labels and mixed-SKU honesty', 'advay-theme' ),
				'body'  => __( 'Master cartons get the labels Walmart expects, facing the right way, with contents that match the ASN. Mixed SKUs are called mixed. We do not hide a second SKU in the bottom layer because it “fit.”', 'advay-theme' ),
				'note'  => __( 'Hopstack: carton / SKU map', 'advay-theme' ),
			),
			array(
				'num'   => '06',
				'title' => __( 'Palletize to WFS — height, wrap, and tickets', 'advay-theme' ),
				'body'  => __( 'Pallet height, overhang, and label placement follow Walmart’s inbound, not Amazon muscle memory. Stretch wrap and corner protection are part of the job. A pallet that looks like an FBA stack will get treated like one — badly — at a WFS door.', 'advay-theme' ),
				'note'  => __( 'Warehouse: pallet build', 'advay-theme' ),
			),
			array(
				'num'   => '07',
				'title' => __( 'Appointment, lane, and confirmation it left', 'advay-theme' ),
				'body'  => __( 'We stage for the WFS FC on the plan, book the outbound, and confirm departure. You should be able to see that the freight left Franklinville — not infer it from silence.', 'advay-theme' ),
				'note'  => __( 'Warehouse: outbound dock', 'advay-theme' ),
			),
			array(
				'num'   => '08',
				'title' => __( 'Returns, removals, and keep-the-channels-apart', 'advay-theme' ),
				'body'  => __( 'Walmart returns and removals get their own reverse path. We inspect, restock, or dispose — and we do not let those units drift onto an Amazon prep bench. If a unit can go back to WFS, it is prepped to WFS rules again.', 'advay-theme' ),
				'note'  => __( 'Warehouse: reverse logistics', 'advay-theme' ),
			),
		),
		'cta_h'       => __( 'If you already ship FBA, WFS still needs its own plan.', 'advay-theme' ),
		'cta_copy'    => __( 'Tell us the SKUs and whether this is a first WFS inbound or a split from Amazon. We will answer with capacity and a receiving window.', 'advay-theme' ),
	);
}

/**
 * Merge ACF overrides onto marketplace page defaults.
 *
 * @param string $slug     Page slug.
 * @param array  $defaults Channel defaults.
 * @return array<string, mixed>
 */
function advay_marketplace_page_data( $slug, $defaults ) {
	$data              = $defaults;
	$data['eyebrow']   = advay_page_acf( $slug, 'mp_eyebrow', $defaults['eyebrow'] );
	$data['heading']   = advay_page_acf( $slug, 'mp_heading', $defaults['heading'] );
	$data['lead']      = advay_page_acf( $slug, 'mp_lead', $defaults['lead'] );
	$data['problem_h'] = advay_page_acf( $slug, 'mp_problem_heading', $defaults['problem_h'] );
	$data['steps_h']   = advay_page_acf( $slug, 'mp_steps_heading', $defaults['steps_h'] );
	$data['steps_lead'] = advay_page_acf( $slug, 'mp_steps_lead', $defaults['steps_lead'] );
	$data['cta_h']     = advay_page_acf( $slug, 'mp_cta_heading', $defaults['cta_h'] );
	$data['cta_copy']  = advay_page_acf( $slug, 'mp_cta_copy', $defaults['cta_copy'] );
	$data['guide_label'] = advay_page_acf( $slug, 'mp_guide_label', $defaults['guide_label'] );
	$data['guide_note']  = advay_page_acf( $slug, 'mp_guide_note', $defaults['guide_note'] );

	foreach ( $defaults['problem'] as $i => $item ) {
		$data['problem'][ $i ] = advay_page_acf( $slug, 'mp_problem_' . ( $i + 1 ), $item );
	}

	foreach ( $defaults['steps'] as $i => $step ) {
		$n = $i + 1;
		$title = advay_page_acf( $slug, 'mp_step_' . $n . '_title', $step['title'] );
		$body  = advay_page_acf( $slug, 'mp_step_' . $n . '_body', $step['body'] );
		$img   = advay_page_acf( $slug, 'mp_step_' . $n . '_image', '' );
		$note  = advay_page_acf( $slug, 'mp_step_' . $n . '_note', isset( $step['note'] ) ? $step['note'] : '' );
		$data['steps'][ $i ]['title'] = $title;
		$data['steps'][ $i ]['body']  = $body;
		$data['steps'][ $i ]['image'] = advay_acf_image_url( $img, advay_marketplace_step_fallback_image( $i ) );
		$data['steps'][ $i ]['note']  = $note;
	}

	return $data;
}
