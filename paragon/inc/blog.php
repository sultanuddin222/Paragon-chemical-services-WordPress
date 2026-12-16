<?php
/**
 * Blog on the main site at /blogs/ (the address the old, separate blog used).
 *
 * The importer sets the permalink structure to /blogs/%postname%/ and makes the "Blogs"
 * page the posts page, so every old post and category URL stays the same:
 *   /blogs/                         blog index
 *   /blogs/<post-slug>/             post
 *   /blogs/category/<cat-slug>/     category
 * This file fixes the two URLs WordPress gets wrong when the posts page sits at the
 * permalink base, and sets the number of posts per page.
 *
 * @package Paragon
 */

defined( 'ABSPATH' ) || exit;

/**
 * Path of the posts page when it equals the permalink base (for example "blogs"), else ''.
 *
 * @return string
 */
function pcs_blog_base() {
	global $wp_rewrite;
	$id = (int) get_option( 'page_for_posts' );
	if ( ! $id || ! $wp_rewrite || empty( $wp_rewrite->front ) ) {
		return '';
	}
	$front = trim( $wp_rewrite->front, '/' );
	return ( '' !== $front && get_page_uri( $id ) === $front ) ? $front : '';
}

/**
 * Add the rewrite rules for the blog index at the permalink base.
 */
function pcs_blog_rewrite_rules() {
	$base = pcs_blog_base();
	if ( '' === $base ) {
		return;
	}
	$q = preg_quote( $base, '#' );
	// Without these, /blogs/page/2/ shows page 2 of the home page and /blogs/feed/ the comments
	// feed of the Blogs page, because WordPress treats "blogs/" as the base of every post URL.
	add_rewrite_rule( '^' . $q . '/page/?([0-9]{1,})/?$', 'index.php?pagename=' . $base . '&paged=$matches[1]', 'top' );
	add_rewrite_rule( '^' . $q . '/feed/?$', 'index.php?feed=rss2', 'top' );
	add_rewrite_rule( '^' . $q . '/feed/(feed|rdf|rss|rss2|atom)/?$', 'index.php?feed=$matches[1]', 'top' );
}
add_action( 'init', 'pcs_blog_rewrite_rules' );

/**
 * Rebuild the rewrite rules once after the blog import changed the permalink base.
 */
add_action(
	'init',
	function () {
		if ( get_option( 'pcs_blog_flush' ) ) {
			delete_option( 'pcs_blog_flush' );
			flush_rewrite_rules();
		}
	},
	999
);

/**
 * Twelve posts per page on the blog index and category pages (fills the 3-column grid).
 */
add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( ! is_admin() && $q->is_main_query() && ( $q->is_home() || $q->is_category() ) ) {
			$q->set( 'posts_per_page', 12 );
		}
	}
);
