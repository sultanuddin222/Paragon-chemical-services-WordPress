<?php
/**
 * 301 redirects from old live URLs, read from data/redirects.json.
 *
 * - Runs before WordPress renders anything, so it works even while the old page still exists.
 * - Paths are matched relative to the site's home path, so the same file works on /dev and live.
 * - The query string is passed on (keeps gclid and utm tags from ads).
 * - Old pages that redirect are left out of the Yoast XML sitemap.
 *
 * @package Paragon
 */

defined( 'ABSPATH' ) || exit;

/**
 * Redirect map: normalized old path => target URL.
 *
 * @return array
 */
function pcs_redirect_map() {
	static $map = null;
	if ( null !== $map ) {
		return $map;
	}
	$map  = array();
	$data = pcs_data( 'redirects' );
	foreach ( isset( $data['redirects'] ) ? $data['redirects'] : array() as $r ) {
		if ( empty( $r['from'] ) || empty( $r['to'] ) ) {
			continue;
		}
		$from = '/' . trim( strtolower( $r['from'] ), '/' ) . '/';
		$to   = preg_match( '#^https?://#i', $r['to'] ) ? $r['to'] : home_url( '/' . ltrim( $r['to'], '/' ) );
		if ( '/' !== $from ) {
			$map[ $from ] = $to;
		}
	}
	return $map;
}

/**
 * The requested path relative to the home path, normalized with slashes on both ends.
 *
 * @return string
 */
function pcs_request_path() {
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/'; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$path = (string) wp_parse_url( $uri, PHP_URL_PATH );
	$home = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	$home = '/' . trim( $home, '/' );
	if ( '/' !== $home && 0 === strpos( $path, $home . '/' ) ) {
		$path = substr( $path, strlen( $home ) );
	}
	return '/' . trim( strtolower( rawurldecode( $path ) ), '/' ) . '/';
}

add_action(
	'template_redirect',
	function () {
		if ( is_admin() || is_preview() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
			return;
		}
		$map  = pcs_redirect_map();
		$path = pcs_request_path();
		if ( ! isset( $map[ $path ] ) ) {
			return;
		}
		$to    = $map[ $path ];
		$query = isset( $_SERVER['QUERY_STRING'] ) ? wp_unslash( $_SERVER['QUERY_STRING'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		if ( '' !== $query ) {
			$to .= ( false === strpos( $to, '?' ) ? '?' : '&' ) . $query;
		}
		wp_redirect( $to, 301, 'Paragon' ); // phpcs:ignore WordPress.Security.SafeRedirect.wp_redirect_wp_redirect -- Targets come from the theme's own data file.
		exit;
	},
	1
);

/**
 * Keep redirected old pages out of the Yoast XML sitemap.
 */
add_filter(
	'wpseo_exclude_from_sitemap_by_post_ids',
	function ( $ids ) {
		foreach ( array_keys( pcs_redirect_map() ) as $from ) {
			$page = get_page_by_path( trim( $from, '/' ) );
			if ( $page ) {
				$ids[] = $page->ID;
			}
		}
		return array_values( array_unique( array_map( 'intval', (array) $ids ) ) );
	}
);
