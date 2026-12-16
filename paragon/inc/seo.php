<?php
/**
 * Yoast SEO requirement and automatic SEO fields.
 *
 * - Shows an admin notice with an install link while Yoast SEO is not active.
 * - When a page or post is saved with empty Yoast fields, fills the SEO title,
 *   meta description and focus keyword from data/seo.json (matched by URL),
 *   or from the title and excerpt for new content.
 * - When an image is uploaded without alt text, fills alt text and title from the file name.
 *
 * @package Paragon
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether Yoast SEO is active.
 *
 * @return bool
 */
function pcs_yoast_active() {
	return defined( 'WPSEO_VERSION' );
}

add_action(
	'admin_notices',
	function () {
		if ( pcs_yoast_active() || ! current_user_can( 'install_plugins' ) ) {
			return;
		}
		$url = wp_nonce_url( self_admin_url( 'update.php?action=install-plugin&plugin=wordpress-seo' ), 'install-plugin_wordpress-seo' );
		if ( file_exists( WP_PLUGIN_DIR . '/wordpress-seo/wp-seo.php' ) ) {
			$url   = wp_nonce_url( self_admin_url( 'plugins.php?action=activate&plugin=wordpress-seo/wp-seo.php' ), 'activate-plugin_wordpress-seo/wp-seo.php' );
			$label = __( 'Activate Yoast SEO', 'paragon' );
		} else {
			$label = __( 'Install Yoast SEO', 'paragon' );
		}
		printf(
			'<div class="notice notice-error"><p><strong>%s</strong> %s</p><p><a class="button button-primary" href="%s">%s</a></p></div>',
			esc_html__( 'The Paragon theme needs Yoast SEO.', 'paragon' ),
			esc_html__( 'Page titles, meta descriptions, focus keywords, the XML sitemap and breadcrumbs depend on it. The content importer stays locked until it is active.', 'paragon' ),
			esc_url( $url ),
			esc_html( $label )
		);
	}
);

/**
 * Basic meta description when Yoast is missing, so pages are never left without one.
 */
add_action(
	'wp_head',
	function () {
		if ( pcs_yoast_active() || ! is_singular() ) {
			return;
		}
		$rec = pcs_seo_record( get_queried_object_id() );
		if ( $rec ) {
			echo '<meta name="description" content="' . esc_attr( $rec['desc'] ) . '">' . "\n";
		}
	},
	1
);

/**
 * SEO record from data/seo.json for a post, matched by its path.
 *
 * @param int $post_id Post ID.
 * @return array|null
 */
function pcs_seo_record( $post_id ) {
	$seo  = pcs_data( 'seo' );
	$path = pcs_post_path( $post_id );
	if ( (int) get_option( 'page_on_front' ) === (int) $post_id ) {
		$path = '/';
	}
	if ( isset( $seo[ $path ] ) ) {
		return $seo[ $path ];
	}
	$landing = pcs_data( 'landing' );
	$slug    = trim( $path, '/' );
	return isset( $landing[ $slug ] ) ? $landing[ $slug ]['seo'] : null;
}

/**
 * Write Yoast fields for a post. Empty fields only, unless $force.
 *
 * @param int   $post_id Post ID.
 * @param array $rec     title, desc, focus.
 * @param bool  $force   Overwrite existing values.
 */
function pcs_set_yoast_meta( $post_id, $rec, $force = false ) {
	$map = array(
		'_yoast_wpseo_title'    => 'title',
		'_yoast_wpseo_metadesc' => 'desc',
		'_yoast_wpseo_focuskw'  => 'focus',
	);
	foreach ( $map as $meta => $key ) {
		if ( empty( $rec[ $key ] ) ) {
			continue;
		}
		if ( $force || '' === (string) get_post_meta( $post_id, $meta, true ) ) {
			update_post_meta( $post_id, $meta, $rec[ $key ] );
		}
	}
}

/**
 * Generated SEO fields for content that is not in seo.json (new posts and pages).
 *
 * @param WP_Post $post Post.
 * @return array
 */
function pcs_generated_seo( $post ) {
	$title = wp_strip_all_tags( get_the_title( $post ) );
	$brand = ' | Paragon Chemical';
	$t     = strlen( $title . $brand ) <= 60 ? $title . $brand : $title;
	// Block tags become spaces, so sentences from separate paragraphs and headings do not run together.
	$text  = $post->post_excerpt ? $post->post_excerpt : wp_strip_all_tags( preg_replace( '#</(p|h[1-6]|li|div|td|blockquote)>|<br\s*/?>#i', ' ', strip_shortcodes( $post->post_content ) ) );
	$text  = trim( preg_replace( '/\s+/', ' ', $text ) );
	$desc  = '';
	foreach ( preg_split( '/(?<=[.!?])\s+/', $text ) as $sentence ) {
		if ( strlen( $desc . ' ' . $sentence ) > 155 ) {
			break;
		}
		$desc = trim( $desc . ' ' . $sentence );
	}
	if ( strlen( $desc ) < 70 ) {
		$desc = wp_html_excerpt( $text, 150, '...' );
	}
	// Focus keyword: the title without a leading question word, lower case, up to five words.
	$kw = strtolower( preg_replace( '/^(how to|how|what|why|which|where|when|is|are|can|do|does)\s+/i', '', $title ) );
	$kw = implode( ' ', array_slice( preg_split( '/\s+/', preg_replace( '/[^a-z0-9\s-]/', '', $kw ) ), 0, 5 ) );
	return array(
		'title' => $t,
		'desc'  => $desc,
		'focus' => $kw,
	);
}

add_action(
	'save_post',
	function ( $post_id, $post ) {
		if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) || ! in_array( $post->post_type, array( 'page', 'post' ), true ) ) {
			return;
		}
		if ( 'publish' !== $post->post_status && 'draft' !== $post->post_status ) {
			return;
		}
		$rec = pcs_seo_record( $post_id );
		pcs_set_yoast_meta( $post_id, $rec ? $rec : pcs_generated_seo( $post ) );
	},
	99,
	2
);

/**
 * Alt text and title from the file name for new uploads with no alt text.
 */
add_action(
	'add_attachment',
	function ( $attachment_id ) {
		if ( ! wp_attachment_is_image( $attachment_id ) || get_post_meta( $attachment_id, '_wp_attachment_image_alt', true ) ) {
			return;
		}
		$name = pathinfo( get_attached_file( $attachment_id ), PATHINFO_FILENAME );
		$name = preg_replace( '/(-\d+x\d+|-scaled|-\d+)$/', '', $name );
		$text = ucfirst( trim( preg_replace( '/[-_]+/', ' ', $name ) ) );
		if ( preg_match( '/^(img|dsc|pxl|image|whatsapp image|screenshot)\b/i', $text ) ) {
			$text = 'Paragon Chemical Services waterproofing project';
		}
		update_post_meta( $attachment_id, '_wp_attachment_image_alt', $text );
		wp_update_post(
			array(
				'ID'         => $attachment_id,
				'post_title' => $text,
			)
		);
	}
);

/**
 * Visible breadcrumb trail. Yoast adds the matching BreadcrumbList schema to its graph.
 *
 * @param array $fallback Array of [label, url] pairs, last one current.
 */
function pcs_breadcrumbs( $fallback ) {
	echo '<nav class="crumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'paragon' ) . '">';
	$last = count( $fallback ) - 1;
	foreach ( $fallback as $i => $c ) {
		if ( $i < $last ) {
			echo '<a href="' . esc_url( $c[1] ) . '">' . esc_html( $c[0] ) . '</a><span aria-hidden="true">/</span>';
		} else {
			echo '<span aria-current="page">' . esc_html( $c[0] ) . '</span>';
		}
	}
	echo '</nav>';
}
