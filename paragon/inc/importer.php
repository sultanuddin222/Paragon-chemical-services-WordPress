<?php
/**
 * Appearance > Paragon setup: one-click content import.
 *
 * Runs in small batches over AJAX so it never hits a PHP time limit:
 * 1. Images: copies the theme's 284 photos into the Media Library with alt text and titles.
 * 2. Pages: creates or updates the 80 pages (home, 9 main pages, 70 service pages) with
 *    their templates, parents, featured images and Yoast SEO title, meta description and
 *    focus keyword from data/seo.json.
 * 3. Ad landing pages: copies their photos from the old site and creates the two
 *    landing pages where missing (an existing Elementor page is left alone).
 * 4. Blog (optional): copies the posts of the old blog at /blogs/ (see inc/blog-import.php).
 * 5. Finish: sets the static front page and posts page, and pretty permalinks if none are set.
 *
 * Locked until Yoast SEO is active. Safe to run again: it finds existing images and pages
 * instead of duplicating them.
 *
 * @package Paragon
 */

defined( 'ABSPATH' ) || exit;

const PCS_IMG_BATCH  = 12;
const PCS_PAGE_BATCH = 10;

/**
 * Page templates and parents for every path in seo.json.
 *
 * @return array path => [template, featured image file]
 */
function pcs_import_plan() {
	$plan  = array();
	$fixed = array(
		'/'                  => array( '', 'roof-waterproofing-coating-applied-on-a-karachi-rooftop.webp' ),
		'/about-us/'         => array( 'page-templates/tpl-about.php', 'roof-heat-proofing-coating-on-an-industrial-vaulted.webp' ),
		'/services/'         => array( 'page-templates/tpl-services.php', 'bitumen-membrane-being-torched-on-for-roof-leakage.webp' ),
		'/projects/'         => array( 'page-templates/tpl-projects.php', 'tile-roof-coated-with-waterproof-paint-in-karachi.webp' ),
		'/contact-us/'       => array( 'page-templates/tpl-contact.php', 'paragon-applicators-at-work-on-a-roof-waterproofing.webp' ),
		'/faqs/'             => array( 'page-templates/tpl-faqs.php', 'blue-membrane-roof-finished-by-paragon.webp' ),
		'/blogs/'            => array( '', 'worker-applying-heat-proofing-coating.webp' ),
		'/products/'         => array( 'page-templates/tpl-products.php', 'durovex-and-flexora-waterproofing-product-packs.webp' ),
		'/products/durovex/' => array( 'page-templates/tpl-product.php', 'durovex-acrylic-waterproofing-polymer-110-kg-drum.webp' ),
		'/products/flexora/' => array( 'page-templates/tpl-product.php', 'flexora-elastomeric-waterproofing-coating-18-kg-bucket.webp' ),
	);
	foreach ( pcs_data( 'seo' ) as $path => $rec ) {
		if ( isset( $fixed[ $path ] ) ) {
			$plan[ $path ] = $fixed[ $path ];
		}
	}
	foreach ( pcs_services()['pages'] as $p ) {
		$plan[ $p['url'] ] = array( 'page-templates/tpl-service.php', $p['img'] );
	}
	return $plan;
}

add_action(
	'admin_menu',
	function () {
		add_theme_page( __( 'Paragon setup', 'paragon' ), __( 'Paragon setup', 'paragon' ), 'manage_options', 'pcs-setup', 'pcs_setup_page' );
	}
);

/**
 * Admin screen.
 */
function pcs_setup_page() {
	$images   = pcs_data( 'images' );
	$map      = get_option( 'pcs_media_map', array() );
	$plan     = pcs_import_plan();
	$existing = 0;
	foreach ( array_keys( $plan ) as $path ) {
		if ( '/' === $path ? get_option( 'page_on_front' ) : get_page_by_path( trim( $path, '/' ) ) ) {
			$existing++;
		}
	}
	$yoast = pcs_yoast_active();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Paragon setup', 'paragon' ); ?></h1>
		<p><?php esc_html_e( 'Creates every page of the new site and fills its SEO fields. Run it once on a fresh install, and again any time to repair missing pages or images. Nothing is deleted. On a site that already has pages (the live site), the original version of every page it changes is saved first: activating the old theme again puts them all back.', 'paragon' ); ?></p>
		<table class="widefat striped" style="max-width:760px">
			<tbody>
				<tr><td><?php esc_html_e( 'Yoast SEO', 'paragon' ); ?></td><td><?php echo $yoast ? '<strong style="color:#0E7A3E">' . esc_html__( 'Active', 'paragon' ) . '</strong>' : '<strong style="color:#b32d2e">' . esc_html__( 'Not active: install and activate it first', 'paragon' ) . '</strong>'; ?></td></tr>
				<tr><td><?php esc_html_e( 'Images in the Media Library', 'paragon' ); ?></td><td><?php echo esc_html( count( array_intersect_key( $map, $images ) ) . ' / ' . count( $images ) ); ?></td></tr>
				<tr><td><?php esc_html_e( 'Pages that already exist', 'paragon' ); ?></td><td><?php echo esc_html( $existing . ' / ' . count( $plan ) ); ?></td></tr>
				<tr><td><?php esc_html_e( 'Ad landing pages', 'paragon' ); ?></td><td><?php echo esc_html( count( array_filter( array_map( 'get_page_by_path', array_keys( pcs_data( 'landing' ) ) ) ) ) . ' / ' . count( pcs_data( 'landing' ) ) ); ?></td></tr>
				<?php $pcs_b = pcs_backup_get(); ?>
				<tr><td><?php esc_html_e( 'Rollback (activate the old theme)', 'paragon' ); ?></td><td><?php echo esc_html( sprintf( '%d original pages and posts saved, %d added by the import', count( $pcs_b['posts'] ), count( $pcs_b['created'] ) ) ); ?></td></tr>
			</tbody>
		</table>
		<?php pcs_landing_admin_box(); ?>
		<form id="pcs-import" style="margin-top:20px;max-width:760px">
			<p><label><input type="checkbox" name="overwrite" value="1" checked> <?php esc_html_e( 'Overwrite SEO title, meta description, focus keyword and image alt text that already have values (recommended: the old site has placeholder text in its meta descriptions).', 'paragon' ); ?></label></p>
			<p><label><input type="checkbox" name="content" value="1"> <?php esc_html_e( 'Also replace the body text of service pages that already exist with the new intro text, and switch off old Elementor layouts on the imported pages (tick this on the live site). Pages the importer does not create, such as the ad landing pages, are never touched.', 'paragon' ); ?></label></p>
			<?php pcs_blog_import_fields(); ?>
			<p><button type="submit" class="button button-primary button-hero" <?php disabled( ! $yoast ); ?>><?php esc_html_e( 'Run the import', 'paragon' ); ?></button></p>
		</form>
		<div id="pcs-progress" style="max-width:760px;display:none">
			<div style="background:#e3e8f0;height:12px;border-radius:6px;overflow:hidden"><div id="pcs-bar" style="background:#0071BC;height:12px;width:0"></div></div>
			<p id="pcs-status"></p>
			<ol id="pcs-log" style="max-height:320px;overflow:auto;background:#fff;border:1px solid #dcdcde;padding:8px 8px 8px 32px"></ol>
		</div>
	</div>
	<script>
	(function () {
		const form = document.getElementById('pcs-import');
		const nonce = <?php echo wp_json_encode( wp_create_nonce( 'pcs_import' ) ); ?>;
		const totals = { images: <?php echo (int) count( $images ); ?>, pages: <?php echo (int) count( $plan ); ?>, landing: <?php echo (int) ( count( pcs_landing_images() ) + count( pcs_data( 'landing' ) ) ); ?> };
		const bar = document.getElementById('pcs-bar'), status = document.getElementById('pcs-status'), log = document.getElementById('pcs-log');
		const say = (t) => { const li = document.createElement('li'); li.textContent = t; log.appendChild(li); log.scrollTop = log.scrollHeight; };
		form.addEventListener('submit', async (e) => {
			e.preventDefault();
			form.querySelector('button').disabled = true;
			document.getElementById('pcs-progress').style.display = 'block';
			const fd0 = new FormData(form);
			let all = totals.images + totals.pages + totals.landing;
			let done = 0;
			const blog = !!fd0.get('blog');
			const steps = ['images', 'pages', 'landing_images', 'landing_pages'].concat(blog ? ['blogprep', 'blogposts'] : [], ['finish']);
			for (const step of steps) {
				let offset = 0;
				while (true) {
					const fd = new FormData();
					fd.append('action', 'pcs_import');
					fd.append('_ajax_nonce', nonce);
					fd.append('step', step);
					fd.append('offset', offset);
					fd.append('overwrite', fd0.get('overwrite') ? '1' : '');
					fd.append('content', fd0.get('content') ? '1' : '');
					fd.append('blog', blog ? '1' : '');
					fd.append('blog_source', fd0.get('blog_source') || '');
					if (step === 'blogprep' && fd0.get('blog_wxr') && fd0.get('blog_wxr').size) { fd.append('blog_wxr', fd0.get('blog_wxr')); }
					let res;
					try {
						res = await (await fetch(ajaxurl, { method: 'POST', body: fd, credentials: 'same-origin' })).json();
					} catch (err) {
						status.textContent = 'Stopped: the server did not answer. Run the import again to continue where it stopped.';
						form.querySelector('button').disabled = false;
						return;
					}
					if (!res.success) { status.textContent = 'Stopped: ' + (res.data || 'error'); form.querySelector('button').disabled = false; return; }
					(res.data.log || []).forEach(say);
					if (res.data.total) { all += res.data.total; }
					done += res.data.count || 0;
					bar.style.width = Math.min(100, Math.round(done / all * 100)) + '%';
					status.textContent = 'Working on ' + step + '... ' + done + ' of ' + all;
					if (res.data.next === null) break;
					offset = res.data.next;
				}
			}
			bar.style.width = '100%';
			status.textContent = 'Done. Open the site to check it, then review any page in Yoast.';
			form.querySelector('button').disabled = false;
		});
	})();
	</script>
	<?php
}

add_action(
	'wp_ajax_pcs_import',
	function () {
		check_ajax_referer( 'pcs_import' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( 'You need administrator rights.' );
		}
		if ( ! pcs_yoast_active() ) {
			wp_send_json_error( 'Yoast SEO is not active.' );
		}
		$step      = isset( $_POST['step'] ) ? sanitize_key( wp_unslash( $_POST['step'] ) ) : '';
		$offset    = isset( $_POST['offset'] ) ? absint( $_POST['offset'] ) : 0;
		$overwrite = ! empty( $_POST['overwrite'] );
		$content   = ! empty( $_POST['content'] );
		if ( function_exists( 'set_time_limit' ) ) {
			set_time_limit( 120 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
		}
		// Save the reading and permalink settings before any step changes them (rollback).
		pcs_backup_options();
		require_once ABSPATH . 'wp-admin/includes/image.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';

		if ( 'images' === $step ) {
			wp_send_json_success( pcs_import_images( $offset, $overwrite ) );
		} elseif ( 'pages' === $step ) {
			wp_send_json_success( pcs_import_pages( $offset, $overwrite, $content ) );
		} elseif ( 'landing_images' === $step ) {
			wp_send_json_success( pcs_import_landing_images( $offset ) );
		} elseif ( 'landing_pages' === $step ) {
			wp_send_json_success( pcs_import_landing_pages( $overwrite ) );
		} elseif ( 'blogprep' === $step ) {
			wp_send_json_success( pcs_blog_import_prepare( pcs_blog_source_from_request() ) );
		} elseif ( 'blogposts' === $step ) {
			wp_send_json_success( pcs_blog_import_posts( pcs_blog_source_from_request(), $offset, $overwrite ) );
		} elseif ( 'finish' === $step ) {
			$done = pcs_import_finish();
			if ( ! empty( $_POST['blog'] ) ) {
				$done['log'] = array_merge( pcs_blog_import_finish(), $done['log'] );
			}
			wp_send_json_success( $done );
		}
		wp_send_json_error( 'Unknown step.' );
	}
);

/**
 * Import one batch of images.
 *
 * @param int  $offset    Start index.
 * @param bool $overwrite Overwrite alt text of existing attachments.
 * @return array
 */
function pcs_import_images( $offset, $overwrite ) {
	$images = pcs_data( 'images' );
	$files  = array_keys( $images );
	$map    = get_option( 'pcs_media_map', array() );
	$log    = array();
	$batch  = array_slice( $files, $offset, PCS_IMG_BATCH );
	foreach ( $batch as $file ) {
		$meta = $images[ $file ];
		$alt  = $meta['alt'];
		$id   = isset( $map[ $file ] ) ? (int) $map[ $file ] : 0;
		if ( $id && get_post( $id ) ) {
			if ( $overwrite ) {
				update_post_meta( $id, '_wp_attachment_image_alt', $alt );
			}
			continue;
		}
		$src = PCS_DIR . '/assets/img/' . $file;
		if ( ! file_exists( $src ) ) {
			$log[] = 'Missing file: ' . $file;
			continue;
		}
		$upload = wp_upload_bits( $file, null, file_get_contents( $src ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		if ( ! empty( $upload['error'] ) ) {
			$log[] = 'Could not copy ' . $file . ': ' . $upload['error'];
			continue;
		}
		$title = $meta['stock'] ? $alt : preg_replace( '/\s+\d+$/', '', $alt );
		$id    = wp_insert_attachment(
			array(
				'post_mime_type' => wp_check_filetype( $upload['file'] )['type'],
				'post_title'     => $title,
				'post_excerpt'   => $meta['stock'] ? 'Stock photo, used as an illustration only.' : '',
				'post_status'    => 'inherit',
			),
			$upload['file']
		);
		if ( is_wp_error( $id ) || ! $id ) {
			$log[] = 'Could not add ' . $file;
			continue;
		}
		wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
		update_post_meta( $id, '_pcs_source', $file );
		$map[ $file ] = $id;
	}
	update_option( 'pcs_media_map', $map, false );
	$next = $offset + PCS_IMG_BATCH;
	$log[] = sprintf( 'Images %d to %d of %d ready.', $offset + 1, min( $next, count( $files ) ), count( $files ) );
	return array(
		'count' => count( $batch ),
		'next'  => $next < count( $files ) ? $next : null,
		'log'   => $log,
	);
}

/**
 * Import one batch of pages.
 *
 * @param int  $offset    Start index.
 * @param bool $overwrite Overwrite Yoast fields.
 * @param bool $content   Replace body text of existing service pages.
 * @return array
 */
function pcs_import_pages( $offset, $overwrite, $content ) {
	$plan  = pcs_import_plan();
	$seo   = pcs_data( 'seo' );
	$paths = array_keys( $plan );
	$batch = array_slice( $paths, $offset, PCS_PAGE_BATCH );
	$svc   = array();
	foreach ( pcs_services()['pages'] as $p ) {
		$svc[ $p['url'] ] = $p;
	}
	$log = array();
	foreach ( $batch as $path ) {
		list( $template, $thumb ) = $plan[ $path ];
		$rec   = $seo[ $path ];
		$slug  = '/' === $path ? 'home' : basename( untrailingslashit( $path ) );
		$title = '/' === $path ? 'Home' : $rec['name'];

		$parent = 0;
		$parts  = array_values( array_filter( explode( '/', trim( $path, '/' ) ) ) );
		if ( count( $parts ) > 1 ) {
			$parent_page = get_page_by_path( implode( '/', array_slice( $parts, 0, -1 ) ) );
			$parent      = $parent_page ? $parent_page->ID : 0;
		}

		$existing = '/' === $path ? ( get_option( 'page_on_front' ) ? get_post( (int) get_option( 'page_on_front' ) ) : get_page_by_path( 'home' ) ) : get_page_by_path( implode( '/', $parts ) );
		if ( ! $existing && '/blogs/' === $path ) {
			// The blog index moved from /blog/ to /blogs/ (the old blog's address): reuse the old page.
			$existing = get_page_by_path( 'blog' );
		}
		$body     = isset( $svc[ $path ] ) ? '<p>' . implode( "</p>\n<p>", array_map( 'esc_html', $svc[ $path ]['intro'] ) ) . '</p>' : '';

		$args = array(
			'post_type'   => 'page',
			'post_status' => 'publish',
			'post_title'  => $title,
			'post_name'   => $slug,
			'post_parent' => $parent,
		);
		if ( $existing && 'page' === $existing->post_type ) {
			pcs_backup_post( $existing->ID ); // Original values, for the rollback.
			$args['ID'] = $existing->ID;
			// Set here, not only as meta below: WordPress refuses to save a page whose old template
			// (for example an Elementor one while Elementor is off) the current theme does not know.
			$args['page_template'] = $template ? $template : 'default';
			if ( $body && ( $content || '' === trim( $existing->post_content ) ) ) {
				$args['post_content'] = $body;
			}
			if ( '/blogs/' !== $path ) {
				unset( $args['post_title'] ); // Keep titles editors may have changed.
			}
			if ( $content && get_post_meta( $existing->ID, '_elementor_edit_mode', true ) ) {
				// An old Elementor page (live site): stop Elementor drawing its old layout over the new
				// template. Its Elementor data stays, so setting the backup value back restores it.
				update_post_meta( $existing->ID, '_pcs_elementor_edit_mode_backup', get_post_meta( $existing->ID, '_elementor_edit_mode', true ) );
				delete_post_meta( $existing->ID, '_elementor_edit_mode' );
			}
			$id     = wp_update_post( $args, true );
			$action = 'Updated';
		} else {
			$args['post_content'] = $body;
			$id                   = wp_insert_post( $args, true );
			$action               = 'Created';
			if ( ! is_wp_error( $id ) ) {
				pcs_backup_created( $id );
			}
		}
		if ( is_wp_error( $id ) ) {
			$log[] = 'Could not save ' . $path . ': ' . $id->get_error_message();
			continue;
		}
		update_post_meta( $id, '_wp_page_template', $template ? $template : 'default' );
		$att = pcs_attachment_id( $thumb );
		if ( $att ) {
			set_post_thumbnail( $id, $att );
		}
		pcs_set_yoast_meta( $id, $rec, $overwrite );
		$log[] = $action . ' ' . $path;
	}
	$next = $offset + PCS_PAGE_BATCH;
	return array(
		'count' => count( $batch ),
		'next'  => $next < count( $paths ) ? $next : null,
		'log'   => $log,
	);
}

/**
 * Front page, posts page and permalinks.
 *
 * @return array
 */
function pcs_import_finish() {
	$log  = array();
	$home = get_page_by_path( 'home' );
	$blog = get_page_by_path( 'blogs' );
	if ( $home ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home->ID );
		$log[] = 'Home set as the front page.';
	}
	if ( $blog ) {
		update_option( 'page_for_posts', $blog->ID );
		$log[] = 'Blog set as the posts page.';
	}
	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello && 'publish' === $hello->post_status && $hello->post_date === $hello->post_modified ) {
		pcs_backup_post( $hello->ID );
		wp_trash_post( $hello->ID );
		$log[] = 'Moved the sample "Hello world!" post to the trash.';
	}
	if ( '' === (string) get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
		$log[] = 'Permalinks set to post name.';
	}
	flush_rewrite_rules();
	update_option( 'pcs_imported', time() );
	$log[] = 'Import finished.';
	return array(
		'count' => 0,
		'next'  => null,
		'log'   => $log,
	);
}
