<?php
/**
 * Blog import: copies every post of the old, separate blog (its own WordPress at /blogs/)
 * into this site, as part of Appearance > Paragon setup.
 *
 * - Reads the old blog through its public REST API (wp-json/wp/v2), so nothing needs to be
 *   installed there. Posts keep their slug, date, last-updated date and categories.
 * - Featured images and images inside posts are downloaded into this site's Media Library
 *   (with their alt text), so nothing breaks when the old blog is switched off.
 * - Yoast SEO: copies each post's SEO title, meta description, canonical, social titles and
 *   descriptions, social image and noindex settings as the old blog shows them. Yoast keeps the
 *   focus keyword private, so it is copied only from an optional WordPress export file of the
 *   old blog (Tools > Export > Posts there), which also carries Yoast's exact stored values.
 *   Categories keep their Yoast title and description too.
 * - Safe to run again: posts are matched by their old address and slug, images by their old URL.
 *
 * @package Paragon
 */

defined( 'ABSPATH' ) || exit;

const PCS_BLOG_BATCH  = 3;
const PCS_BLOG_SOURCE = 'https://paragonchemicalservices.pk/blogs/';

/**
 * Fields on the Paragon setup screen.
 */
function pcs_blog_import_fields() {
	$imported = count(
		get_posts(
			array(
				'post_type'   => 'post',
				'post_status' => 'any',
				'numberposts' => -1,
				'fields'      => 'ids',
				'meta_key'    => '_pcs_blog_source', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			)
		)
	);
	$raw = get_option( 'pcs_blog_yoast_raw', array() );
	?>
	<fieldset style="border:1px solid #dcdcde;background:#fff;padding:4px 14px 10px;margin:0 0 16px">
		<legend style="font-weight:600;padding:0 6px"><?php esc_html_e( 'Blog posts from the old blog', 'paragon' ); ?></legend>
		<p><label><input type="checkbox" name="blog" value="1" checked> <?php esc_html_e( 'Copy all posts, their images, categories and Yoast SEO data from the old blog, and move the blog to /blogs/ on this site so every post keeps its address.', 'paragon' ); ?></label></p>
		<p><label><?php esc_html_e( 'Old blog address', 'paragon' ); ?><br><input type="url" name="blog_source" class="regular-text" value="<?php echo esc_attr( PCS_BLOG_SOURCE ); ?>"></label></p>
		<p><label><?php esc_html_e( 'Optional: export file of the old blog, for the Yoast focus keywords (in the old blog: Tools > Export > Posts > Download Export File)', 'paragon' ); ?><br><input type="file" name="blog_wxr" accept=".xml,text/xml"></label></p>
		<p class="description">
			<?php
			/* translators: 1: posts already copied, 2: posts found in an uploaded export file */
			echo esc_html( sprintf( __( 'Posts copied so far: %1$d. Posts with Yoast data from an export file: %2$d.', 'paragon' ), $imported, count( $raw ) ) );
			?>
		</p>
	</fieldset>
	<?php
}

/**
 * The old blog's address from the request, normalized with a trailing slash.
 *
 * @return string
 */
function pcs_blog_source_from_request() {
	$src = isset( $_POST['blog_source'] ) ? esc_url_raw( trim( wp_unslash( $_POST['blog_source'] ) ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Checked in the AJAX handler.
	if ( ! preg_match( '#^https?://#i', $src ) ) {
		$src = PCS_BLOG_SOURCE;
	}
	return trailingslashit( $src );
}

/**
 * GET a REST route of the old blog. Tries /wp-json/ and then ?rest_route= (for sites without
 * pretty permalinks).
 *
 * @param string $source Old blog address.
 * @param string $route  Route under wp/v2, for example "posts".
 * @param array  $query  Query arguments.
 * @return array|WP_Error [ 'data' => decoded JSON, 'total' => X-WP-Total ]
 */
function pcs_blog_get( $source, $route, $query = array() ) {
	$urls = array(
		add_query_arg( $query, $source . 'wp-json/wp/v2/' . $route ),
		add_query_arg( array_merge( array( 'rest_route' => '/wp/v2/' . $route ), $query ), $source ),
	);
	$err = null;
	foreach ( $urls as $url ) {
		$res = wp_remote_get(
			$url,
			array(
				'timeout'    => 40,
				'user-agent' => 'Mozilla/5.0 (compatible; ParagonBlogImport/1.0)',
				'headers'    => array( 'Accept' => 'application/json' ),
			)
		);
		if ( is_wp_error( $res ) ) {
			$err = $res;
			continue;
		}
		$code = (int) wp_remote_retrieve_response_code( $res );
		$data = json_decode( wp_remote_retrieve_body( $res ), true );
		if ( 200 === $code && is_array( $data ) ) {
			return array(
				'data'  => $data,
				'total' => (int) wp_remote_retrieve_header( $res, 'x-wp-total' ),
			);
		}
		$err = new WP_Error( 'pcs_blog_http', sprintf( 'The old blog answered %d at %s', $code, $url ) );
	}
	return $err;
}

/**
 * Step 1: categories, the optional export file, and the number of posts.
 *
 * @param string $source Old blog address.
 * @return array
 */
function pcs_blog_import_prepare( $source ) {
	$log = array();

	// Optional WordPress export file (WXR): Yoast's stored values, focus keyword included.
	if ( ! empty( $_FILES['blog_wxr']['tmp_name'] ) && is_uploaded_file( $_FILES['blog_wxr']['tmp_name'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing,WordPress.Security.ValidatedSanitizedInput -- Nonce checked in the AJAX handler; the file is only parsed.
		$raw = pcs_blog_parse_wxr( $_FILES['blog_wxr']['tmp_name'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		if ( is_wp_error( $raw ) ) {
			wp_send_json_error( $raw->get_error_message() );
		}
		update_option( 'pcs_blog_yoast_raw', $raw, false );
		$log[] = sprintf( 'Export file read: Yoast data for %d posts.', count( $raw ) );
	}

	$cats = pcs_blog_get( $source, 'categories', array( 'per_page' => 100 ) );
	if ( is_wp_error( $cats ) ) {
		wp_send_json_error( 'Could not read the old blog: ' . $cats->get_error_message() . '. Check the old blog address.' );
	}
	$map = array();
	// Parents first, so children can point at them.
	$list = $cats['data'];
	usort(
		$list,
		function ( $a, $b ) {
			return (int) $a['parent'] - (int) $b['parent'];
		}
	);
	foreach ( $list as $c ) {
		$slug   = sanitize_title( $c['slug'] );
		$name   = wp_specialchars_decode( $c['name'], ENT_QUOTES );
		$parent = ! empty( $c['parent'] ) && isset( $map[ $c['parent'] ] ) ? $map[ $c['parent'] ] : 0;
		$term   = get_term_by( 'slug', $slug, 'category' );
		if ( $term ) {
			$id = (int) $term->term_id;
		} else {
			$new = wp_insert_term(
				$name,
				'category',
				array(
					'slug'        => $slug,
					'description' => isset( $c['description'] ) ? $c['description'] : '',
					'parent'      => $parent,
				)
			);
			if ( is_wp_error( $new ) ) {
				$log[] = 'Could not add category ' . $name . ': ' . $new->get_error_message();
				continue;
			}
			$id    = (int) $new['term_id'];
			$log[] = 'Added category ' . $name . '.';
		}
		$map[ (int) $c['id'] ] = $id;
		pcs_blog_term_yoast( $id, isset( $c['yoast_head_json'] ) ? $c['yoast_head_json'] : array(), $name );
	}
	update_option( 'pcs_blog_cat_map', $map, false );

	$count = pcs_blog_get( $source, 'posts', array( 'per_page' => 1 ) );
	if ( is_wp_error( $count ) ) {
		wp_send_json_error( 'Could not read the old blog posts: ' . $count->get_error_message() );
	}
	$total = $count['total'] ? $count['total'] : count( $count['data'] );
	set_transient( 'pcs_blog_total', $total, DAY_IN_SECONDS );
	$log[] = sprintf( 'Old blog: %d categories, %d posts to copy.', count( $map ), $total );
	return array(
		'count' => 0,
		'total' => $total,
		'next'  => null,
		'log'   => $log,
	);
}

/**
 * Yoast SEO title and description of an imported category, as the old blog shows them.
 * Titles that are just Yoast's default ("Name Archives - Site") are left to Yoast's template.
 *
 * @param int    $term_id Local term ID.
 * @param array  $yh      yoast_head_json of the old category.
 * @param string $name    Category name.
 */
function pcs_blog_term_yoast( $term_id, $yh, $name ) {
	if ( empty( $yh ) || ! class_exists( 'WPSEO_Taxonomy_Meta' ) ) {
		return;
	}
	$vals = array();
	if ( ! empty( $yh['title'] ) && false === stripos( $yh['title'], $name . ' Archives' ) ) {
		$vals['wpseo_title'] = $yh['title'];
	}
	if ( ! empty( $yh['description'] ) ) {
		$vals['wpseo_desc'] = $yh['description'];
	}
	if ( isset( $yh['robots']['index'] ) && 'noindex' === $yh['robots']['index'] ) {
		$vals['wpseo_noindex'] = 'noindex';
	}
	if ( $vals ) {
		WPSEO_Taxonomy_Meta::set_values( $term_id, 'category', array_merge( (array) WPSEO_Taxonomy_Meta::get_term_meta( $term_id, 'category' ), $vals ) );
	}
}

/**
 * Yoast post meta from a WordPress export file, keyed by post slug.
 *
 * @param string $file Path of the uploaded file.
 * @return array|WP_Error slug => [ meta_key => value ]
 */
function pcs_blog_parse_wxr( $file ) {
	if ( ! class_exists( 'XMLReader' ) ) {
		return new WP_Error( 'pcs_wxr', 'This server cannot read XML files.' );
	}
	$reader = new XMLReader();
	if ( ! $reader->open( $file, null, LIBXML_NONET ) ) {
		return new WP_Error( 'pcs_wxr', 'The export file could not be opened.' );
	}
	$out = array();
	while ( $reader->read() ) {
		if ( XMLReader::ELEMENT !== $reader->nodeType || 'item' !== $reader->name ) {
			continue;
		}
		$xml = simplexml_load_string( $reader->readOuterXml(), 'SimpleXMLElement', LIBXML_NONET | LIBXML_NOCDATA );
		if ( ! $xml ) {
			continue;
		}
		$ns = $xml->getDocNamespaces( true );
		$wp = null;
		foreach ( $ns as $prefix => $uri ) {
			if ( 'wp' === $prefix ) {
				$wp = $xml->children( $uri );
			}
		}
		if ( ! $wp || 'post' !== (string) $wp->post_type ) {
			continue;
		}
		$slug = (string) $wp->post_name;
		$meta = array();
		foreach ( $wp->postmeta as $pm ) {
			$key = (string) $pm->meta_key;
			if ( 0 === strpos( $key, '_yoast_wpseo_' ) ) {
				$meta[ $key ] = (string) $pm->meta_value;
			}
		}
		if ( '' !== $slug && $meta ) {
			$out[ $slug ] = $meta;
		}
	}
	$reader->close();
	if ( ! $out ) {
		return new WP_Error( 'pcs_wxr', 'The export file has no posts with Yoast data. In the old blog, use Tools > Export > Posts.' );
	}
	return $out;
}

/**
 * Step 2: one batch of posts.
 *
 * @param string $source    Old blog address.
 * @param int    $offset    Number of posts already done.
 * @param bool   $overwrite Replace content and SEO fields of posts copied before.
 * @return array
 */
function pcs_blog_import_posts( $source, $offset, $overwrite ) {
	$res = pcs_blog_get(
		$source,
		'posts',
		array(
			'per_page' => PCS_BLOG_BATCH,
			'offset'   => $offset,
			'orderby'  => 'id',
			'order'    => 'asc',
			'_embed'   => 'wp:featuredmedia',
		)
	);
	if ( is_wp_error( $res ) ) {
		wp_send_json_error( 'Could not read the old blog posts: ' . $res->get_error_message() . '. Run the import again to continue.' );
	}
	$total = (int) get_transient( 'pcs_blog_total' );
	$total = max( $total, $res['total'] );
	$log   = array();
	foreach ( $res['data'] as $post ) {
		$log[] = pcs_blog_import_post( $source, $post, $overwrite );
	}
	$next = $offset + count( $res['data'] );
	return array(
		'count' => count( $res['data'] ),
		'next'  => ( $res['data'] && $next < $total ) ? $next : null,
		'log'   => $log,
	);
}

/**
 * Copy one post.
 *
 * @param string $source    Old blog address.
 * @param array  $src       Post from the REST API.
 * @param bool   $overwrite Replace content and SEO fields if the post was copied before.
 * @return string Log line.
 */
function pcs_blog_import_post( $source, $src, $overwrite ) {
	$slug  = sanitize_title( $src['slug'] );
	$title = wp_specialchars_decode( html_entity_decode( $src['title']['rendered'], ENT_QUOTES, 'UTF-8' ), ENT_QUOTES );
	$link  = isset( $src['link'] ) ? $src['link'] : $source . $slug . '/';

	$found    = get_posts(
		array(
			'post_type'   => 'post',
			'post_status' => 'any',
			'numberposts' => 1,
			'meta_key'    => '_pcs_blog_source', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'  => $link, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		)
	);
	$existing = $found ? $found[0] : get_page_by_path( $slug, OBJECT, 'post' );
	if ( $existing ) {
		pcs_backup_post( $existing->ID ); // A post the main site already had: saved for the rollback.
	}
	if ( $existing && ! $overwrite ) {
		pcs_blog_apply_meta( $existing->ID, pcs_blog_yoast_meta( $source, $src, $slug, $existing->ID ), false );
		return 'Already copied: ' . $title;
	}

	$cat_map = get_option( 'pcs_blog_cat_map', array() );
	$cats    = array();
	foreach ( (array) $src['categories'] as $cid ) {
		if ( isset( $cat_map[ (int) $cid ] ) ) {
			$cats[] = (int) $cat_map[ (int) $cid ];
		}
	}

	$dt                           = function ( $v ) {
		return str_replace( 'T', ' ', substr( (string) $v, 0, 19 ) ); // REST dates are ISO 8601.
	};
	$GLOBALS['pcs_blog_modified'] = array( $dt( $src['modified'] ), $dt( $src['modified_gmt'] ) );
	$args                         = array(
		'post_type'     => 'post',
		'post_status'   => 'publish',
		'post_title'    => $title,
		'post_name'     => $slug,
		'post_content'  => '',
		'post_date'     => $dt( $src['date'] ),
		'post_date_gmt' => $dt( $src['date_gmt'] ),
		'post_category' => $cats ? $cats : array( (int) get_option( 'default_category' ) ),
		'comment_status' => 'closed',
		'meta_input'    => array(
			'_pcs_blog_source'    => $link,
			'_pcs_blog_source_id' => (int) $src['id'],
		),
	);
	if ( $existing ) {
		$args['ID'] = $existing->ID;
		$id         = wp_update_post( wp_slash( $args ), true );
	} else {
		$id = wp_insert_post( wp_slash( $args ), true );
		if ( ! is_wp_error( $id ) ) {
			pcs_backup_created( $id );
		}
	}
	if ( is_wp_error( $id ) ) {
		unset( $GLOBALS['pcs_blog_modified'] );
		return 'Could not save ' . $title . ': ' . $id->get_error_message();
	}

	// Images are attached to the post, so they need its ID first.
	$thumb   = pcs_blog_featured( $source, $src, $id, $title );
	$content = pcs_blog_clean_html( $src['content']['rendered'], $source, $id );
	if ( $thumb ) {
		set_post_thumbnail( $id, $thumb );
	}
	// Second save: the content and Yoast fields, so Yoast indexes the final values.
	$meta = pcs_blog_yoast_meta( $source, $src, $slug, $id );
	pcs_blog_apply_meta( $id, $meta, true );
	wp_update_post(
		wp_slash(
			array(
				'ID'           => $id,
				'post_content' => $content,
			)
		)
	);
	unset( $GLOBALS['pcs_blog_modified'] );

	$notes = array();
	if ( empty( $meta['_yoast_wpseo_focuskw'] ) ) {
		$notes[] = 'focus keyword generated';
	}
	if ( empty( $meta['_yoast_wpseo_metadesc'] ) ) {
		$notes[] = 'no meta description on the old blog, generated';
	}
	return ( $existing ? 'Updated: ' : 'Copied: ' ) . $title . ( $notes ? ' (' . implode( ', ', $notes ) . ')' : '' );
}

/**
 * Keep the old blog's "last updated" date (Yoast's sitemap and article schema use it).
 */
add_filter(
	'wp_insert_post_data',
	function ( $data ) {
		if ( ! empty( $GLOBALS['pcs_blog_modified'] ) && 'post' === $data['post_type'] ) {
			$data['post_modified']     = $GLOBALS['pcs_blog_modified'][0];
			$data['post_modified_gmt'] = $GLOBALS['pcs_blog_modified'][1];
		}
		return $data;
	},
	99
);

/**
 * Save Yoast fields. Without $force only empty fields are filled.
 *
 * @param int   $post_id Post ID.
 * @param array $meta    meta_key => value.
 * @param bool  $force   Overwrite values that exist.
 */
function pcs_blog_apply_meta( $post_id, $meta, $force ) {
	foreach ( $meta as $key => $value ) {
		if ( $force || '' === (string) get_post_meta( $post_id, $key, true ) ) {
			update_post_meta( $post_id, $key, wp_slash( $value ) );
		}
	}
}

/**
 * Yoast post meta for a copied post: what the old blog shows (REST API), then Yoast's exact
 * stored values from the export file when one was uploaded.
 *
 * @param string $source Old blog address.
 * @param array  $src    Post from the REST API.
 * @param string $slug   Post slug.
 * @param int    $id     Local post ID (social images are attached to it).
 * @return array meta_key => value
 */
function pcs_blog_yoast_meta( $source, $src, $slug, $id ) {
	$yh   = isset( $src['yoast_head_json'] ) && is_array( $src['yoast_head_json'] ) ? $src['yoast_head_json'] : array();
	$meta = array();
	$get  = function ( $k ) use ( $yh ) {
		return isset( $yh[ $k ] ) && is_string( $yh[ $k ] ) ? trim( $yh[ $k ] ) : '';
	};
	$title = $get( 'title' );
	$desc  = $get( 'description' );
	if ( '' !== $title ) {
		$meta['_yoast_wpseo_title'] = $title;
	}
	if ( '' !== $desc ) {
		$meta['_yoast_wpseo_metadesc'] = $desc;
	}
	$pairs = array(
		'og_title'            => array( '_yoast_wpseo_opengraph-title', $title ),
		'og_description'      => array( '_yoast_wpseo_opengraph-description', $desc ),
		'twitter_title'       => array( '_yoast_wpseo_twitter-title', $title ),
		'twitter_description' => array( '_yoast_wpseo_twitter-description', $desc ),
	);
	foreach ( $pairs as $k => $p ) {
		$v = $get( $k );
		if ( '' !== $v && $v !== $p[1] ) {
			$meta[ $p[0] ] = $v;
		}
	}
	$canonical = $get( 'canonical' );
	if ( '' !== $canonical && untrailingslashit( $canonical ) !== untrailingslashit( (string) $src['link'] ) ) {
		$meta['_yoast_wpseo_canonical'] = pcs_blog_local_url( $canonical, $source );
	}
	if ( isset( $yh['robots']['index'] ) && 'noindex' === $yh['robots']['index'] ) {
		$meta['_yoast_wpseo_meta-robots-noindex'] = '1';
	}
	if ( isset( $yh['robots']['follow'] ) && 'nofollow' === $yh['robots']['follow'] ) {
		$meta['_yoast_wpseo_meta-robots-nofollow'] = '1';
	}
	// A social image different from the featured image.
	$og_img   = isset( $yh['og_image'][0]['url'] ) ? $yh['og_image'][0]['url'] : '';
	$featured = isset( $src['_embedded']['wp:featuredmedia'][0]['source_url'] ) ? $src['_embedded']['wp:featuredmedia'][0]['source_url'] : '';
	if ( $og_img && pcs_blog_original_url( $og_img ) !== pcs_blog_original_url( $featured ) ) {
		$att = pcs_blog_sideload( $og_img, $id, '', $source );
		if ( $att ) {
			$meta['_yoast_wpseo_opengraph-image']    = wp_get_attachment_url( $att );
			$meta['_yoast_wpseo_opengraph-image-id'] = (string) $att;
		}
	}

	// Exact values from the export file win (they include the focus keyword).
	$raw = get_option( 'pcs_blog_yoast_raw', array() );
	if ( isset( $raw[ $slug ] ) ) {
		$cat_map = get_option( 'pcs_blog_cat_map', array() );
		foreach ( $raw[ $slug ] as $key => $value ) {
			if ( '' === $value || preg_match( '/-image-id$/', $key ) ) {
				continue;
			}
			if ( '_yoast_wpseo_primary_category' === $key ) {
				if ( isset( $cat_map[ (int) $value ] ) ) {
					$meta[ $key ] = (string) $cat_map[ (int) $value ];
				}
				continue;
			}
			if ( preg_match( '/-image$/', $key ) ) {
				$att = pcs_blog_sideload( $value, $id, '', $source );
				if ( $att ) {
					$meta[ $key ]         = wp_get_attachment_url( $att );
					$meta[ $key . '-id' ] = (string) $att;
				}
				continue;
			}
			if ( '_yoast_wpseo_canonical' === $key ) {
				$value = pcs_blog_local_url( $value, $source );
			}
			$meta[ $key ] = $value;
		}
	}
	return $meta;
}

/**
 * An old blog URL rewritten to this site's /blogs/ (identical on the live site after cutover).
 *
 * @param string $url    URL.
 * @param string $source Old blog address.
 * @return string
 */
function pcs_blog_local_url( $url, $source ) {
	$base = preg_replace( '#^https?://(www\.)?#i', '', $source );
	if ( preg_match( '#^https?://(www\.)?' . preg_quote( $base, '#' ) . '(.*)$#i', $url, $m ) ) {
		return home_url( '/blogs/' . ltrim( $m[2], '/' ) );
	}
	return $url;
}

/**
 * Upload URL without the WordPress size suffix (-1024x683), so the full image is copied once.
 *
 * @param string $url Image URL.
 * @return string
 */
function pcs_blog_original_url( $url ) {
	return preg_replace( '/-\d+x\d+(\.[a-z0-9]+)(\?.*)?$/i', '$1', (string) $url );
}

/**
 * Download an image of the old blog into the Media Library, once.
 *
 * @param string $url     Image URL.
 * @param int    $post_id Post the image belongs to.
 * @param string $alt     Alt text.
 * @param string $source  Old blog address.
 * @param string $title   Optional media title.
 * @return int Attachment ID or 0.
 */
function pcs_blog_sideload( $url, $post_id, $alt, $source, $title = '' ) {
	$url = html_entity_decode( trim( $url ), ENT_QUOTES, 'UTF-8' );
	if ( 0 === strpos( $url, '//' ) ) {
		$url = 'https:' . $url;
	}
	if ( ! preg_match( '#^https?://#i', $url ) ) {
		return 0;
	}
	$orig  = pcs_blog_original_url( $url );
	$found = get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'numberposts' => 1,
			'fields'      => 'ids',
			'meta_key'    => '_pcs_source_url', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'  => $orig, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		)
	);
	if ( $found ) {
		return (int) $found[0];
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	$tmp = download_url( $orig, 60 );
	if ( is_wp_error( $tmp ) && $orig !== $url ) {
		$tmp = download_url( $url, 60 );
	}
	if ( is_wp_error( $tmp ) ) {
		return 0;
	}
	$name = sanitize_file_name( wp_basename( (string) wp_parse_url( $orig, PHP_URL_PATH ) ) );
	$id   = media_handle_sideload(
		array(
			'name'     => $name,
			'tmp_name' => $tmp,
		),
		$post_id,
		'' !== $title ? $title : null
	);
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $tmp );
		return 0;
	}
	update_post_meta( $id, '_pcs_source_url', $orig );
	if ( '' !== trim( $alt ) ) {
		update_post_meta( $id, '_wp_attachment_image_alt', sanitize_text_field( $alt ) );
	}
	return (int) $id;
}

/**
 * Featured image of an old post, copied into the Media Library.
 *
 * @param string $source Old blog address.
 * @param array  $src    Post from the REST API.
 * @param int    $id     Local post ID.
 * @param string $title  Post title (alt text fallback).
 * @return int Attachment ID or 0.
 */
function pcs_blog_featured( $source, $src, $id, $title ) {
	$media = isset( $src['_embedded']['wp:featuredmedia'][0] ) ? $src['_embedded']['wp:featuredmedia'][0] : null;
	if ( ( ! $media || empty( $media['source_url'] ) ) && ! empty( $src['featured_media'] ) ) {
		$res   = pcs_blog_get( $source, 'media/' . (int) $src['featured_media'] );
		$media = is_wp_error( $res ) ? null : $res['data'];
	}
	if ( ! $media || empty( $media['source_url'] ) ) {
		return 0;
	}
	$alt   = ! empty( $media['alt_text'] ) ? $media['alt_text'] : $title;
	$mtile = isset( $media['title']['rendered'] ) ? wp_specialchars_decode( html_entity_decode( $media['title']['rendered'], ENT_QUOTES, 'UTF-8' ) ) : '';
	return pcs_blog_sideload( $media['source_url'], $id, $alt, $source, $mtile );
}

/**
 * Tidy the old post HTML: drop inline styles and empty wrappers left by pasting from Google
 * Docs, turn any H1 into H2 (the page already has its H1), copy images into the Media Library
 * and point links to old posts at this site's /blogs/ addresses.
 *
 * @param string $html    Rendered content of the old post.
 * @param string $source  Old blog address.
 * @param int    $post_id Local post ID.
 * @return string
 */
function pcs_blog_clean_html( $html, $source, $post_id ) {
	if ( '' === trim( $html ) || ! class_exists( 'DOMDocument' ) ) {
		return $html;
	}
	$doc = new DOMDocument();
	libxml_use_internal_errors( true );
	$doc->loadHTML( '<?xml encoding="utf-8"?><div id="pcs-root">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD );
	libxml_clear_errors();
	$xp   = new DOMXPath( $doc );
	$root = $xp->query( '//div[@id="pcs-root"]' )->item( 0 );
	if ( ! $root ) {
		return $html;
	}
	$unwrap = function ( $node ) {
		$parent = $node->parentNode;
		while ( $node->firstChild ) {
			$parent->insertBefore( $node->firstChild, $node );
		}
		$parent->removeChild( $node );
	};

	foreach ( iterator_to_array( $xp->query( './/*[@style]', $root ) ) as $el ) {
		$el->removeAttribute( 'style' );
	}
	foreach ( iterator_to_array( $xp->query( './/span[not(@*)]', $root ) ) as $el ) {
		$unwrap( $el );
	}
	foreach ( iterator_to_array( $xp->query( './/*[self::h1 or self::h2 or self::h3 or self::h4 or self::h5 or self::h6]//*[self::b or self::strong]', $root ) ) as $el ) {
		$unwrap( $el );
	}
	foreach ( iterator_to_array( $xp->query( './/h1', $root ) ) as $el ) {
		$h2 = $doc->createElement( 'h2' );
		while ( $el->firstChild ) {
			$h2->appendChild( $el->firstChild );
		}
		$el->parentNode->replaceChild( $h2, $el );
	}
	foreach ( iterator_to_array( $xp->query( './/p', $root ) ) as $el ) {
		if ( '' === trim( str_replace( "\xc2\xa0", '', $el->textContent ) ) && ! $xp->query( './/img|.//iframe|.//video', $el )->length ) {
			$el->parentNode->removeChild( $el );
		}
	}

	$uploads = preg_replace( '#^https?://(www\.)?#i', '', $source ) . 'wp-content/uploads/';
	$is_old  = function ( $url ) use ( $uploads ) {
		return (bool) preg_match( '#^(https?:)?//(www\.)?' . preg_quote( $uploads, '#' ) . '#i', $url );
	};
	$local = array();
	foreach ( iterator_to_array( $xp->query( './/img', $root ) ) as $img ) {
		$srcu = $img->getAttribute( 'src' );
		if ( ! $is_old( $srcu ) ) {
			continue;
		}
		$att = pcs_blog_sideload( $srcu, $post_id, $img->getAttribute( 'alt' ), $source );
		if ( ! $att ) {
			continue;
		}
		$local[ pcs_blog_original_url( $srcu ) ] = wp_get_attachment_url( $att );
		$img->setAttribute( 'src', (string) wp_get_attachment_image_url( $att, 'large' ) );
		$img->removeAttribute( 'srcset' );
		$img->removeAttribute( 'sizes' );
		$img->removeAttribute( 'data-src' );
		$class = preg_replace( '/\bwp-image-\d+\b/', '', $img->getAttribute( 'class' ) );
		$img->setAttribute( 'class', trim( preg_replace( '/\s+/', ' ', $class . ' wp-image-' . $att ) ) );
		if ( '' === $img->getAttribute( 'alt' ) ) {
			$img->setAttribute( 'alt', (string) get_post_meta( $att, '_wp_attachment_image_alt', true ) );
		}
		$img->setAttribute( 'loading', 'lazy' );
	}
	foreach ( iterator_to_array( $xp->query( './/a[@href]', $root ) ) as $a ) {
		$href = $a->getAttribute( 'href' );
		if ( $is_old( $href ) ) {
			$key = pcs_blog_original_url( $href );
			if ( isset( $local[ $key ] ) ) {
				$a->setAttribute( 'href', $local[ $key ] );
			}
			continue;
		}
		$a->setAttribute( 'href', pcs_blog_local_url( $href, $source ) );
	}

	$out = '';
	foreach ( $root->childNodes as $child ) {
		$out .= $doc->saveHTML( $child );
	}
	return trim( $out );
}

/**
 * Step 3: blog at /blogs/ with the old addresses.
 *
 * @return array Log lines.
 */
function pcs_blog_import_finish() {
	$log  = array();
	$blog = get_page_by_path( 'blogs' );
	if ( $blog ) {
		update_option( 'page_for_posts', $blog->ID );
	}
	if ( '/blogs/%postname%/' !== get_option( 'permalink_structure' ) ) {
		global $wp_rewrite;
		$wp_rewrite->set_permalink_structure( '/blogs/%postname%/' );
		$wp_rewrite->set_category_base( '' );
		$log[] = 'Post addresses set to /blogs/post-name/, the same as on the old blog.';
	}
	delete_transient( 'pcs_blog_total' );
	// Category and tag URLs were registered with the old base earlier in this request, so the
	// rules are rebuilt on the next page load (see inc/blog.php).
	update_option( 'pcs_blog_flush', 1 );
	$log[] = 'Blog posts are at ' . pcs_blog_url();
	return $log;
}
