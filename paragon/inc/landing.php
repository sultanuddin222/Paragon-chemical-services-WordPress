<?php
/**
 * Ad landing pages (Google Ads): /roof-waterproofing-landing-page/ and -2/.
 *
 * Content lives in data/landing.json, keyed by page slug. The pages use the
 * "Ad landing page" template: no site menu, phone and WhatsApp calls to action,
 * a small footer. Their photos are the old site's own project photos; the importer
 * copies them into the Media Library (map in the pcs_landing_media option) and the
 * template falls back to the old URLs until then.
 *
 * The importer creates these pages only where they do not exist. An existing page
 * with the same slug that was built in Elementor (the live site) is never touched.
 *
 * @package Paragon
 */

defined( 'ABSPATH' ) || exit;

const PCS_LANDING_TEMPLATE  = 'page-templates/tpl-landing.php';
const PCS_LANDING_IMG_BATCH = 6;

/**
 * Landing page record for a post, by slug.
 *
 * @param int $post_id Post ID.
 * @return array|null
 */
function pcs_landing_record( $post_id = 0 ) {
	$post = get_post( $post_id ? $post_id : get_queried_object_id() );
	if ( ! $post ) {
		return null;
	}
	$data = pcs_data( 'landing' );
	return isset( $data[ $post->post_name ] ) ? $data[ $post->post_name ] : null;
}

/**
 * Every image URL the landing pages use, without duplicates.
 *
 * @return array url => alt
 */
function pcs_landing_images() {
	$out = array();
	foreach ( pcs_data( 'landing' ) as $rec ) {
		$out[ $rec['hero']['img'] ] = $rec['hero']['img_alt'];
		foreach ( array( 'gallery', 'clients' ) as $key ) {
			foreach ( $rec[ $key ]['items'] as $item ) {
				if ( ! isset( $out[ $item['src'] ] ) ) {
					$out[ $item['src'] ] = $item['alt'];
				}
			}
		}
	}
	return $out;
}

/**
 * Media Library copy of a landing image, if imported.
 *
 * @param string $src Original URL.
 * @return int
 */
function pcs_landing_attachment( $src ) {
	$map = get_option( 'pcs_landing_media', array() );
	$id  = isset( $map[ $src ] ) ? (int) $map[ $src ] : 0;
	return $id && wp_attachment_is_image( $id ) ? $id : 0;
}

/**
 * URL of a landing image at a size.
 *
 * @param string $src  Original URL.
 * @param string $size Image size.
 * @return string
 */
function pcs_landing_img_url( $src, $size = 'large' ) {
	$id  = pcs_landing_attachment( $src );
	$url = $id ? wp_get_attachment_image_url( $id, $size ) : '';
	return $url ? $url : $src;
}

/**
 * Print a landing image.
 *
 * @param string $src  Original URL.
 * @param string $alt  Alt text.
 * @param array  $args class, size, sizes, eager.
 */
function pcs_landing_img( $src, $alt, $args = array() ) {
	$args  = wp_parse_args(
		$args,
		array(
			'class' => '',
			'size'  => 'large',
			'sizes' => '(max-width: 820px) 100vw, 50vw',
			'eager' => false,
		)
	);
	$attrs = array(
		'alt'      => $alt,
		'class'    => $args['class'],
		'loading'  => $args['eager'] ? 'eager' : 'lazy',
		'decoding' => 'async',
		'sizes'    => $args['sizes'],
	);
	if ( $args['eager'] ) {
		$attrs['fetchpriority'] = 'high';
	}
	$id = pcs_landing_attachment( $src );
	if ( $id ) {
		echo wp_get_attachment_image( $id, $args['size'], false, $attrs ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		return;
	}
	printf(
		'<img src="%s" alt="%s" class="%s" loading="%s" decoding="async"%s>',
		esc_url( $src ),
		esc_attr( $alt ),
		esc_attr( $args['class'] ),
		esc_attr( $attrs['loading'] ),
		$args['eager'] ? ' fetchpriority="high"' : ''
	);
}

/**
 * Importer: copy one batch of landing images into the Media Library.
 *
 * @param int $offset Start index.
 * @return array
 */
function pcs_import_landing_images( $offset ) {
	$images = pcs_landing_images();
	$urls   = array_keys( $images );
	$map    = get_option( 'pcs_landing_media', array() );
	$batch  = array_slice( $urls, $offset, PCS_LANDING_IMG_BATCH );
	$log    = array();
	foreach ( $batch as $url ) {
		if ( ! empty( $map[ $url ] ) && get_post( (int) $map[ $url ] ) ) {
			continue;
		}
		// Reuse an attachment copied by an earlier run whose map was lost.
		$found = get_posts(
			array(
				'post_type'      => 'attachment',
				'post_status'    => 'inherit',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'meta_key'       => '_pcs_landing_source', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'meta_value'     => $url, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			)
		);
		if ( $found ) {
			$map[ $url ] = (int) $found[0];
			continue;
		}
		$id = media_sideload_image( $url, 0, $images[ $url ], 'id' );
		if ( is_wp_error( $id ) ) {
			$log[] = 'Could not copy ' . basename( $url ) . ' (the page shows it from the old site instead): ' . $id->get_error_message();
			continue;
		}
		update_post_meta( $id, '_wp_attachment_image_alt', $images[ $url ] );
		update_post_meta( $id, '_pcs_landing_source', $url );
		$map[ $url ] = (int) $id;
	}
	update_option( 'pcs_landing_media', $map, false );
	$next  = $offset + PCS_LANDING_IMG_BATCH;
	$log[] = sprintf( 'Landing page photos %d to %d of %d ready.', $offset + 1, min( $next, count( $urls ) ), count( $urls ) );
	return array(
		'count' => count( $batch ),
		'next'  => $next < count( $urls ) ? $next : null,
		'log'   => $log,
	);
}

/**
 * Importer: create the landing pages where missing.
 *
 * @param bool $overwrite Overwrite Yoast fields.
 * @return array
 */
function pcs_import_landing_pages( $overwrite ) {
	$log = array();
	foreach ( pcs_data( 'landing' ) as $slug => $rec ) {
		$existing = get_page_by_path( $slug );
		if ( $existing && get_post_meta( $existing->ID, '_elementor_edit_mode', true ) ) {
			$log[] = 'Kept the existing Elementor page /' . $slug . '/ as it is.';
			continue;
		}
		if ( $existing ) {
			pcs_backup_post( $existing->ID );
			$id     = $existing->ID;
			$action = 'Updated';
			if ( 'publish' !== $existing->post_status ) {
				wp_update_post(
					array(
						'ID'          => $id,
						'post_status' => 'publish',
					)
				);
			}
		} else {
			$id     = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => $rec['title'],
					'post_name'    => $slug,
					'post_content' => '',
				),
				true
			);
			$action = 'Created';
			if ( ! is_wp_error( $id ) ) {
				pcs_backup_created( $id );
			}
		}
		if ( is_wp_error( $id ) ) {
			$log[] = 'Could not save /' . $slug . '/: ' . $id->get_error_message();
			continue;
		}
		update_post_meta( $id, '_wp_page_template', PCS_LANDING_TEMPLATE );
		pcs_set_yoast_meta( $id, $rec['seo'], $overwrite || 'Created' === $action );
		$log[] = $action . ' /' . $slug . '/ (ad landing page)';
	}
	return array(
		'count' => count( pcs_data( 'landing' ) ),
		'next'  => null,
		'log'   => $log,
	);
}

/**
 * Tracking code box for the landing pages (Google Ads, Meta pixel, Tag Manager).
 */
add_action(
	'customize_register',
	function ( $wp_customize ) {
		$wp_customize->add_section(
			'pcs_landing',
			array(
				'title'    => __( 'Paragon ad landing pages', 'paragon' ),
				'priority' => 31,
			)
		);
		$wp_customize->add_setting(
			'pcs_landing_head_code',
			array(
				'default'           => '',
				'capability'        => 'unfiltered_html',
				'sanitize_callback' => function ( $value ) {
					return current_user_can( 'unfiltered_html' ) ? $value : '';
				},
			)
		);
		$wp_customize->add_control(
			'pcs_landing_head_code',
			array(
				'label'       => __( 'Tracking code for the ad landing pages', 'paragon' ),
				'description' => __( 'Paste the Google Ads, Google Tag Manager or Meta pixel code here. It is added to the head of the ad landing pages only.', 'paragon' ),
				'section'     => 'pcs_landing',
				'type'        => 'textarea',
			)
		);
	}
);

add_action(
	'wp_head',
	function () {
		if ( ! is_page_template( PCS_LANDING_TEMPLATE ) ) {
			return;
		}
		$code = get_theme_mod( 'pcs_landing_head_code', '' );
		if ( $code ) {
			echo "\n" . $code . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- admin-entered tracking code.
		}
	},
	20
);
