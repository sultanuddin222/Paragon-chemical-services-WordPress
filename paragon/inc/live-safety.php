<?php
/**
 * Safe switch on a site that already has content (the live site), and one-click rollback.
 *
 * Backup: before the Paragon setup import changes anything that already exists, it saves
 * the original values here (option pcs_backup), once per item:
 * - pages and posts it updates or trashes: slug, title, body, parent, status, page template,
 *   Elementor switch, featured image and every Yoast field;
 * - the reading and permalink settings (front page, posts page, permalinks, category base).
 * Pages and posts it creates are listed too.
 *
 * Rollback: activating any other theme (Appearance > Themes) puts all of that back and
 * turns the pages and posts the import created into drafts, so the old theme and its
 * Elementor pages look exactly as before. Activating Paragon again and re-running the
 * import publishes them again.
 *
 * Elementor: on a site with Elementor Pro, its Theme Builder header and footer would replace
 * Paragon's own header and footer, and the Elementor kit's global styles would restyle
 * Paragon's headings and buttons. Both are kept to Elementor-built pages only.
 *
 * @package Paragon
 */

defined( 'ABSPATH' ) || exit;

/**
 * Meta keys saved for a page or post (plus every _yoast_wpseo_ key).
 */
const PCS_BACKUP_META = array( '_wp_page_template', '_elementor_edit_mode', '_thumbnail_id' );

/**
 * Options saved before the import first changes them.
 */
const PCS_BACKUP_OPTIONS = array( 'show_on_front', 'page_on_front', 'page_for_posts', 'permalink_structure', 'category_base' );

/**
 * The saved backup.
 *
 * @return array
 */
function pcs_backup_get() {
	$b = get_option( 'pcs_backup', array() );
	return wp_parse_args(
		is_array( $b ) ? $b : array(),
		array(
			'options' => null,
			'posts'   => array(),
			'created' => array(),
		)
	);
}

/**
 * Save the backup.
 *
 * @param array $b Backup.
 */
function pcs_backup_put( $b ) {
	update_option( 'pcs_backup', $b, false );
}

/**
 * Save the reading and permalink settings, the first time only.
 */
function pcs_backup_options() {
	$b = pcs_backup_get();
	if ( null !== $b['options'] ) {
		return;
	}
	$b['options'] = array();
	foreach ( PCS_BACKUP_OPTIONS as $name ) {
		$b['options'][ $name ] = get_option( $name, '' );
	}
	pcs_backup_put( $b );
}

/**
 * Save a page or post as it is now, the first time only. Items the import created are skipped.
 *
 * @param int $id Post ID.
 */
function pcs_backup_post( $id ) {
	$id   = (int) $id;
	$post = get_post( $id );
	$b    = pcs_backup_get();
	if ( ! $post || isset( $b['posts'][ $id ] ) || in_array( $id, $b['created'], true ) ) {
		return;
	}
	$meta = array();
	foreach ( get_post_meta( $id ) as $key => $values ) {
		if ( in_array( $key, PCS_BACKUP_META, true ) || 0 === strpos( $key, '_yoast_wpseo_' ) ) {
			$meta[ $key ] = maybe_unserialize( $values[0] );
		}
	}
	foreach ( PCS_BACKUP_META as $key ) {
		if ( ! isset( $meta[ $key ] ) ) {
			$meta[ $key ] = null; // Did not exist: removed again on rollback.
		}
	}
	$b['posts'][ $id ] = array(
		'post_name'    => $post->post_name,
		'post_title'   => $post->post_title,
		'post_content' => $post->post_content,
		'post_parent'  => (int) $post->post_parent,
		'post_status'  => $post->post_status,
		'meta'         => $meta,
	);
	pcs_backup_put( $b );
}

/**
 * Record a page or post the import created.
 *
 * @param int $id Post ID.
 */
function pcs_backup_created( $id ) {
	$b = pcs_backup_get();
	if ( ! in_array( (int) $id, $b['created'], true ) ) {
		$b['created'][] = (int) $id;
		pcs_backup_put( $b );
	}
}

/**
 * Whether there is anything to roll back.
 *
 * @return bool
 */
function pcs_backup_exists() {
	$b = pcs_backup_get();
	return null !== $b['options'] || $b['posts'] || $b['created'];
}

/**
 * Put back everything the import changed. Runs when another theme is activated.
 *
 * @return array Counts: restored, drafted.
 */
function pcs_rollback() {
	$b = pcs_backup_get();
	// This runs after the switch, so WordPress checks page templates against the old theme and
	// would refuse to save pages that still carry a Paragon template. Accept those while restoring.
	$known = array();
	foreach ( glob( PCS_DIR . '/page-templates/*.php' ) as $file ) {
		$known[ 'page-templates/' . basename( $file ) ] = basename( $file );
	}
	foreach ( $b['posts'] as $saved ) {
		if ( ! empty( $saved['meta']['_wp_page_template'] ) ) {
			$known[ $saved['meta']['_wp_page_template'] ] = $saved['meta']['_wp_page_template'];
		}
	}
	$accept = function ( $templates ) use ( $known ) {
		return array_merge( $known, (array) $templates );
	};
	add_filter( 'theme_page_templates', $accept, 999 );
	$count = array(
		'restored' => 0,
		'drafted'  => 0,
	);

	// Created items first, so restored pages can take back slugs they may have used.
	foreach ( $b['created'] as $id ) {
		$post = get_post( $id );
		if ( $post && 'publish' === $post->post_status ) {
			wp_update_post(
				array(
					'ID'          => $id,
					'post_status' => 'draft',
				)
			);
			$count['drafted']++;
		}
	}

	foreach ( $b['posts'] as $id => $saved ) {
		$post = get_post( $id );
		if ( ! $post ) {
			continue;
		}
		if ( 'trash' === $post->post_status && 'trash' !== $saved['post_status'] ) {
			wp_untrash_post( $id );
		}
		wp_update_post(
			wp_slash(
				array(
					'ID'           => $id,
					'post_name'    => $saved['post_name'],
					'post_title'   => $saved['post_title'],
					'post_content' => $saved['post_content'],
					'post_parent'  => $saved['post_parent'],
					'post_status'  => $saved['post_status'],
				)
			)
		);
		// Yoast fields the import added where there were none.
		foreach ( array_keys( get_post_meta( $id ) ) as $key ) {
			if ( 0 === strpos( $key, '_yoast_wpseo_' ) && ! array_key_exists( $key, $saved['meta'] ) ) {
				delete_post_meta( $id, $key );
			}
		}
		foreach ( $saved['meta'] as $key => $value ) {
			if ( null === $value ) {
				delete_post_meta( $id, $key );
			} else {
				update_post_meta( $id, $key, wp_slash( $value ) );
			}
		}
		delete_post_meta( $id, '_pcs_elementor_edit_mode_backup' );
		$count['restored']++;
	}

	if ( is_array( $b['options'] ) ) {
		foreach ( $b['options'] as $name => $value ) {
			update_option( $name, $value );
		}
		delete_option( 'rewrite_rules' ); // Rebuilt from the old settings on the next page load.
	}

	remove_filter( 'theme_page_templates', $accept, 999 );
	delete_option( 'pcs_backup' );
	delete_option( 'pcs_imported' );
	update_option( 'pcs_rollback_log', array_merge( $count, array( 'time' => time() ) ), false );
	return $count;
}

/**
 * Rollback: activating another theme restores the old site.
 */
add_action(
	'switch_theme',
	function () {
		if ( pcs_backup_exists() ) {
			pcs_rollback();
		}
	}
);

/**
 * Elementor Pro Theme Builder: Paragon draws its own header and footer. Registering these
 * locations tells Elementor Pro not to swap in the old site's Elementor header and footer.
 * Paragon never prints them, so they stay unused while Paragon is active.
 */
add_action(
	'elementor/theme/register_locations',
	function ( $manager ) {
		$manager->register_location( 'header' );
		$manager->register_location( 'footer' );
	}
);

/**
 * Elementor kit (global fonts, colors, buttons): its CSS is scoped to the body class
 * elementor-kit-N. Keep that class on pages built with Elementor only, so the kit cannot
 * restyle Paragon's own pages.
 */
add_filter(
	'body_class',
	function ( $classes ) {
		$id = is_singular() ? get_queried_object_id() : 0;
		if ( $id && get_post_meta( $id, '_elementor_edit_mode', true ) ) {
			return $classes;
		}
		return array_values(
			array_filter(
				$classes,
				function ( $c ) {
					return 0 !== strpos( $c, 'elementor-kit-' );
				}
			)
		);
	},
	99
);
