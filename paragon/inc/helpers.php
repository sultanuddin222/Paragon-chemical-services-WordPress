<?php
/**
 * Shared helpers: data files, images, contact details, WhatsApp links, service lookup.
 *
 * @package Paragon
 */

defined( 'ABSPATH' ) || exit;

/**
 * Load a JSON data file from /data, cached per request.
 *
 * @param string $name File name without extension.
 * @return array
 */
function pcs_data( $name ) {
	static $cache = array();
	if ( ! isset( $cache[ $name ] ) ) {
		$file           = PCS_DIR . '/data/' . $name . '.json';
		$cache[ $name ] = file_exists( $file ) ? json_decode( file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	}
	return $cache[ $name ];
}

/**
 * Contact settings (editable in Appearance > Customize > Paragon contact details).
 *
 * @param string $key Setting key.
 * @return string
 */
function pcs_opt( $key ) {
	$defaults = array(
		'whatsapp'      => '923132012042',
		'whatsapp_show' => '0313-2012042',
		'phone1'        => '+92 313 2012042',
		'phone2'        => '+92 336 5202062',
		'email'         => 'info@paragonchemicalservices.pk',
		'address'       => 'G/50, AL HAQ Pride, Saba Akhtar Road, Block 13 D/1, Gulshan-e-Iqbal, Karachi',
		'facebook'      => 'https://www.facebook.com/paragonchems.services/',
		'maps'          => 'https://www.google.com/maps/search/?api=1&query=AL+HAQ+Pride+Saba+Akhtar+Road+Gulshan-e-Iqbal+Karachi',
	);
	$value = get_theme_mod( 'pcs_' . $key, '' );
	return '' !== $value ? $value : ( isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

/**
 * Digits-only phone for tel: links.
 *
 * @param string $phone Display phone.
 * @return string
 */
function pcs_tel( $phone ) {
	return 'tel:+' . preg_replace( '/\D+/', '', $phone );
}

/**
 * WhatsApp link with a prefilled message.
 *
 * @param string $text Full message.
 * @return string
 */
function pcs_wa_text( $text = '' ) {
	$url = 'https://wa.me/' . preg_replace( '/\D+/', '', pcs_opt( 'whatsapp' ) );
	return $text ? $url . '?text=' . rawurlencode( $text ) : $url;
}

/**
 * WhatsApp link asking for a quote on a service.
 *
 * @param string $what What the visitor needs, lower case.
 * @return string
 */
function pcs_wa( $what = 'roof waterproofing' ) {
	return pcs_wa_text( 'Hi Paragon, I need ' . $what . '. Can you share a quote?' );
}

/**
 * Media library attachment ID for a theme image, once the importer has run.
 *
 * @param string $file Image file name in assets/img.
 * @return int
 */
function pcs_attachment_id( $file ) {
	$map = get_option( 'pcs_media_map', array() );
	return isset( $map[ $file ] ) ? (int) $map[ $file ] : 0;
}

/**
 * URL of a theme image (media library copy when imported).
 *
 * @param string $file Image file name.
 * @param string $size Image size.
 * @return string
 */
function pcs_img_url( $file, $size = 'large' ) {
	$id = pcs_attachment_id( $file );
	if ( $id ) {
		$src = wp_get_attachment_image_url( $id, $size );
		if ( $src ) {
			return $src;
		}
	}
	return PCS_URI . '/assets/img/' . rawurlencode( $file );
}

/**
 * Alt text for a theme image: media library alt first, then the manifest.
 *
 * @param string $file Image file name.
 * @return string
 */
function pcs_img_alt( $file ) {
	$id = pcs_attachment_id( $file );
	if ( $id ) {
		$alt = get_post_meta( $id, '_wp_attachment_image_alt', true );
		if ( $alt ) {
			return $alt;
		}
	}
	$images = pcs_data( 'images' );
	return isset( $images[ $file ]['alt'] ) ? $images[ $file ]['alt'] : '';
}

/**
 * Print an <img> for a theme image.
 *
 * @param string $file  Image file name.
 * @param array  $args  alt (string, '' for decorative), class, size, eager (bool), sizes.
 */
function pcs_img( $file, $args = array() ) {
	$args  = wp_parse_args(
		$args,
		array(
			'alt'   => null,
			'class' => '',
			'size'  => 'large',
			'eager' => false,
			'sizes' => '(max-width: 820px) 100vw, 50vw',
		)
	);
	$alt   = null === $args['alt'] ? pcs_img_alt( $file ) : $args['alt'];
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
	$id = pcs_attachment_id( $file );
	if ( $id && wp_attachment_is_image( $id ) ) {
		echo wp_get_attachment_image( $id, $args['size'], false, $attrs ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		return;
	}
	$images = pcs_data( 'images' );
	$w      = isset( $images[ $file ]['w'] ) ? (int) $images[ $file ]['w'] : 0;
	$h      = isset( $images[ $file ]['h'] ) ? (int) $images[ $file ]['h'] : 0;
	printf(
		'<img src="%s" alt="%s"%s%s class="%s" loading="%s" decoding="async"%s>',
		esc_url( pcs_img_url( $file ) ),
		esc_attr( $alt ),
		$w ? ' width="' . $w . '"' : '',
		$h ? ' height="' . $h . '"' : '',
		esc_attr( $args['class'] ),
		esc_attr( $attrs['loading'] ),
		$args['eager'] ? ' fetchpriority="high"' : ''
	);
}

/**
 * Inline SVG icons.
 *
 * @param string $name Icon name.
 * @param int    $size Pixel size.
 * @return string
 */
function pcs_icon( $name, $size = 20 ) {
	$paths = array(
		'wa'      => '<path fill="currentColor" stroke="none" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.2-.4.6-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4c1.7.7 2.3.8 3.2.6a2.7 2.7 0 0 0 1.8-1.3 2.2 2.2 0 0 0 .2-1.3c-.1-.1-.3-.2-.5-.3z"/>',
		'phone'   => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/>',
		'mail'    => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'check'   => '<path d="M20 6 9 17l-5-5"/>',
		'arrow'   => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'left'    => '<path d="M15 18l-6-6 6-6"/>',
		'right'   => '<path d="M9 18l6-6-6-6"/>',
		'down'    => '<path d="m6 9 6 6 6-6"/>',
		'plus'    => '<path d="M12 5v14M5 12h14"/>',
		'menu'    => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'   => '<path d="M6 6l12 12M18 6 6 18"/>',
		'shield'  => '<path d="M9 12l2 2 4-4M12 3l7 3v5c0 4.5-3 8.5-7 10-4-1.5-7-5.5-7-10V6z"/>',
		'pin'     => '<path d="M12 22s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/>',
		'star'    => '<path d="M12 2l3 6 6 1-4.5 4 1 6-5.5-3-5.5 3 1-6L3 9l6-1z"/>',
		'drop'    => '<path d="M12 3s6 6.5 6 11a6 6 0 0 1-12 0c0-4.5 6-11 6-11z"/>',
		'list'    => '<path d="M4 6h16M4 12h10M4 18h6"/>',
		'team'    => '<path d="M16 19v-1a4 4 0 0 0-8 0v1M12 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM20 19v-1a3 3 0 0 0-2-2.8M4 19v-1a3 3 0 0 1 2-2.8"/>',
		'home'    => '<path d="M3 10l9-7 9 7v10H3zM9 20v-6h6v6"/>',
		'fb'      => '<path fill="currentColor" stroke="none" d="M14 8h3V4h-3a4 4 0 0 0-4 4v2H8v4h2v8h4v-8h3l1-4h-4V8z"/>',
		'search'  => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		'copy'    => '<rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/>',
	);
	$p = isset( $paths[ $name ] ) ? $paths[ $name ] : '';
	return '<svg class="ico ico-' . esc_attr( $name ) . '" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $p . '</svg>';
}

/**
 * Title case a keyword ("roof waterproofing" to "Roof Waterproofing").
 *
 * @param string $text Text.
 * @return string
 */
function pcs_tc( $text ) {
	return preg_replace_callback(
		'/\b([a-z])/',
		function ( $m ) {
			return strtoupper( $m[1] );
		},
		$text
	);
}

/**
 * Site URL for a path such as /services/roof-waterproofing/.
 *
 * @param string $path Path.
 * @return string
 */
function pcs_url( $path ) {
	return home_url( $path );
}

/**
 * All service data.
 *
 * @return array
 */
function pcs_services() {
	return pcs_data( 'services' );
}

/**
 * URL of the main page for service index $si.
 *
 * @param int $si Service index.
 * @return string
 */
function pcs_service_url( $si ) {
	$s = pcs_services();
	return pcs_url( '/services/' . $s['services'][ $si ]['slug'] . '/' );
}

/**
 * Find the service page record for the current request path.
 *
 * @param int $post_id Optional post ID.
 * @return array|null
 */
function pcs_current_service_page( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_queried_object_id();
	$path    = pcs_post_path( $post_id );
	foreach ( pcs_services()['pages'] as $p ) {
		if ( $p['url'] === $path ) {
			return $p;
		}
	}
	return null;
}

/**
 * Site-relative path of a post, without any subfolder the site lives in (such as /dev).
 *
 * @param int $post_id Post ID.
 * @return string
 */
function pcs_post_path( $post_id ) {
	$path = wp_make_link_relative( get_permalink( $post_id ) );
	$home = untrailingslashit( wp_make_link_relative( home_url( '/' ) ) );
	if ( $home && 0 === strpos( $path, $home ) ) {
		$path = substr( $path, strlen( $home ) );
	}
	return trailingslashit( '/' . ltrim( $path, '/' ) );
}

/**
 * Page record for service $si, variation $v (-1 = main service page).
 *
 * @param int $si Service index.
 * @param int $v  Variation index.
 * @return array|null
 */
function pcs_service_page( $si, $v ) {
	foreach ( pcs_services()['pages'] as $p ) {
		if ( (int) $p['si'] === (int) $si && (int) $p['v'] === (int) $v ) {
			return $p;
		}
	}
	return null;
}

/**
 * Template part with variables.
 *
 * @param string $slug Part slug in template-parts.
 * @param array  $args Variables.
 */
function pcs_part( $slug, $args = array() ) {
	get_template_part( 'template-parts/' . $slug, null, $args );
}

/**
 * FAQs for a service page: a cost question with its own keyword, then the service's other FAQs.
 *
 * @param array $p Service page record.
 * @return array
 */
function pcs_service_faqs( $p ) {
	$s    = pcs_services()['services'][ $p['si'] ];
	$faqs = array(
		array(
			'q' => 'How much does ' . $p['kw'] . ' cost?',
			'a' => 'It depends on the area, the surface and the system we recommend. Send photos and the rough size on WhatsApp and we reply with a free estimate, then confirm the price after a visit.',
		),
	);
	return array_merge( $faqs, array_slice( $s['faq'], 1 ) );
}

/**
 * Product record for the current page (pages under /products/).
 *
 * @return array|null
 */
function pcs_product_for_page() {
	if ( ! is_page() ) {
		return null;
	}
	$slug     = get_post_field( 'post_name', get_queried_object_id() );
	$products = pcs_data( 'pages' )['products'];
	return isset( $products[ $slug ] ) ? $products[ $slug ] : null;
}

/**
 * Page URL by path, falling back to the path itself.
 *
 * @param string $slug Page slug such as about-us.
 * @return string
 */
function pcs_page_url( $slug ) {
	return home_url( '/' . trim( $slug, '/' ) . '/' );
}

/**
 * URL of the blog index: the posts page (/blogs/), which also keeps the old blog's URLs.
 *
 * @return string
 */
function pcs_blog_url() {
	$id = (int) get_option( 'page_for_posts' );
	return $id ? get_permalink( $id ) : home_url( '/blogs/' );
}
