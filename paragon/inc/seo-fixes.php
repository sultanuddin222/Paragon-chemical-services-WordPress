<?php
/**
 * Unique SEO titles and descriptions for blog posts, ad pages and blog archives.
 *
 * Applied through Yoast's filters, so nothing is written to the database and
 * removing a line from data/seo-fixes.json restores the stored Yoast value.
 *
 * @package Paragon
 */

defined( 'ABSPATH' ) || exit;

/**
 * Fix for the current singular post or page, if any.
 *
 * @return array|null Array with title and desc.
 */
function pcs_seo_fix_for_current() {
	if ( ! is_singular() ) {
		return null;
	}
	$data = pcs_data( 'seo-fixes' );
	$slug = get_post_field( 'post_name', get_queried_object_id() );
	$type = is_page() ? 'pages' : 'posts';
	return isset( $data[ $type ][ $slug ] ) ? $data[ $type ][ $slug ] : null;
}

/**
 * Category descriptions for the blog archives.
 *
 * @return array slug => array( title, desc ).
 */
function pcs_archive_seo_map() {
	return array(
		'roof-waterproofing'       => array( 'Roof Waterproofing Guides', 'Guides on roof waterproofing in Pakistan: how it works, materials, methods and how to choose a contractor, from the Paragon team.' ),
		'roof-repairs'             => array( 'Roof Repair Guides', 'Roof repair and leakage guides from Paragon: warning signs, repair methods and when a local fix is not enough.' ),
		'heat-proofing'            => array( 'Roof Heat Proofing Guides', 'Roof heat proofing guides from Paragon: how heat treatments work, materials to compare and how to keep your home cooler.' ),
		'bitumen-membrane'         => array( 'Bitumen Membrane Guides', 'Bitumen membrane sheet guides from Paragon: what the sheets are, where they are used and what affects price and installation.' ),
		'waterproofing-in-karachi' => array( 'Waterproofing in Karachi Guides', 'Waterproofing in Karachi explained by Paragon: why it matters, what to ask a contractor and how to protect your building.' ),
	);
}

/**
 * Page suffix for paginated archives.
 *
 * @return string
 */
function pcs_archive_page_suffix() {
	$paged = (int) get_query_var( 'paged' );
	return $paged > 1 ? ' - Page ' . $paged : '';
}

add_filter(
	'wpseo_title',
	function ( $title ) {
		$fix = pcs_seo_fix_for_current();
		if ( $fix ) {
			return $fix['title'];
		}
		if ( is_category() ) {
			$map = pcs_archive_seo_map();
			$t   = get_queried_object();
			if ( $t && isset( $map[ $t->slug ] ) ) {
				return $map[ $t->slug ][0] . pcs_archive_page_suffix() . ' | Paragon';
			}
		}
		if ( is_home() && ! is_front_page() && pcs_archive_page_suffix() ) {
			return preg_replace( '/ \| /', pcs_archive_page_suffix() . ' | ', $title, 1 );
		}
		return $title;
	},
	20
);

add_filter(
	'wpseo_metadesc',
	function ( $desc ) {
		$fix = pcs_seo_fix_for_current();
		if ( $fix ) {
			return $fix['desc'];
		}
		if ( is_category() ) {
			$map = pcs_archive_seo_map();
			$t   = get_queried_object();
			if ( $t && isset( $map[ $t->slug ] ) ) {
				return $map[ $t->slug ][1] . pcs_archive_page_suffix();
			}
		}
		if ( is_home() && ! is_front_page() && pcs_archive_page_suffix() && $desc ) {
			return $desc . pcs_archive_page_suffix();
		}
		return $desc;
	},
	20
);

add_filter(
	'wpseo_opengraph_title',
	function ( $t ) {
		$fix = pcs_seo_fix_for_current();
		return $fix ? $fix['title'] : $t;
	},
	20
);
add_filter(
	'wpseo_opengraph_desc',
	function ( $d ) {
		$fix = pcs_seo_fix_for_current();
		return $fix ? $fix['desc'] : $d;
	},
	20
);
