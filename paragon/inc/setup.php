<?php
/**
 * Theme supports, assets and front-end clean-up.
 *
 * @package Paragon
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'custom-logo' );
		register_nav_menus( array( 'footer' => __( 'Footer extra links', 'paragon' ) ) );
		add_image_size( 'pcs-card', 640, 480, true );
		add_image_size( 'pcs-thumb', 160, 160, true );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'pcs-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
		wp_enqueue_style( 'pcs-main', PCS_URI . '/assets/css/main.css', array(), PCS_VERSION . '.' . filemtime( PCS_DIR . '/assets/css/main.css' ) );
		wp_enqueue_script( 'pcs-main', PCS_URI . '/assets/js/main.js', array(), PCS_VERSION . '.' . filemtime( PCS_DIR . '/assets/js/main.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	}
);

add_filter(
	'wp_resource_hints',
	function ( $urls, $type ) {
		if ( 'preconnect' === $type ) {
			$urls[] = 'https://fonts.googleapis.com';
			$urls[] = array(
				'href'        => 'https://fonts.gstatic.com',
				'crossorigin' => 'anonymous',
			);
		}
		return $urls;
	},
	10,
	2
);

// Remove the emoji script and style that WordPress adds to every page.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );

// Block editor styles are not used by these templates; keep them only where post content is shown.
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! is_singular( 'post' ) && ! is_page_template( 'default' ) ) {
			wp_dequeue_style( 'global-styles' );
			wp_dequeue_style( 'classic-theme-styles' );
		}
	},
	100
);

/**
 * Body class per Paragon template, for styling.
 */
add_filter(
	'body_class',
	function ( $classes ) {
		$classes[] = 'pcs';
		return $classes;
	}
);

/**
 * Excerpt length for blog cards.
 */
add_filter(
	'excerpt_length',
	function () {
		return 24;
	}
);
add_filter(
	'excerpt_more',
	function () {
		return '...';
	}
);

/**
 * Favicons from the Paragon logo mark. Skipped when a Site Icon is set in
 * Appearance > Customize > Site Identity, so an icon chosen there wins.
 */
function pcs_favicons() {
	if ( has_site_icon() ) {
		return;
	}
	$base = PCS_URI . '/assets/icons/';
	printf( '<link rel="icon" href="%s" sizes="any">' . "\n", esc_url( $base . 'favicon.ico' ) );
	printf( '<link rel="icon" type="image/png" sizes="32x32" href="%s">' . "\n", esc_url( $base . 'favicon-32.png' ) );
	printf( '<link rel="icon" type="image/png" sizes="16x16" href="%s">' . "\n", esc_url( $base . 'favicon-16.png' ) );
	printf( '<link rel="icon" type="image/png" sizes="192x192" href="%s">' . "\n", esc_url( $base . 'icon-192.png' ) );
	printf( '<link rel="apple-touch-icon" sizes="180x180" href="%s">' . "\n", esc_url( $base . 'apple-touch-icon.png' ) );
	printf( '<link rel="manifest" href="%s">' . "\n", esc_url( $base . 'site.webmanifest' ) );
}
add_action( 'wp_head', 'pcs_favicons', 5 );
add_action( 'admin_head', 'pcs_favicons' );
add_action( 'login_head', 'pcs_favicons' );

/**
 * After each deploy (theme version change), clear WP Rocket's page cache once, so visitors do
 * not keep seeing pages built with the previous version of the theme. Without a page-cache
 * plugin nothing happens. It does not preload: pages rebuild as they are visited.
 */
add_action(
	'init',
	function () {
		if ( get_option( 'pcs_deployed_version' ) === PCS_VERSION ) {
			return;
		}
		update_option( 'pcs_deployed_version', PCS_VERSION, true );
		if ( function_exists( 'rocket_clean_domain' ) ) {
			rocket_clean_domain();
		}
	},
	99
);
