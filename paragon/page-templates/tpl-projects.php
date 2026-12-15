<?php
/**
 * Template Name: Projects gallery
 *
 * Primary keyword: roof repair services.
 *
 * @package Paragon
 */

get_header();
$pcs_items = pcs_data( 'pages' )['projects'];
pcs_part(
	'page-hero',
	array(
		'img'      => 'tile-roof-coated-with-waterproof-paint-in-karachi.webp',
		'img_alt'  => 'Tile roof coating project by Paragon',
		'crumbs'   => array( array( 'Home', home_url( '/' ) ), array( 'Projects', '' ) ),
		'eyebrow'  => 'Our projects',
		'h1'       => 'Roof Repair Services and Waterproofing Projects',
		'lead'     => 'Real roofs, tanks and pools our team has treated. Filter by type and click any photo to enlarge it.',
		'wa'       => pcs_wa( 'roof repair services' ),
		'wa_label' => 'Get a quote for your roof',
	)
);
$pcs_cats = array( 'All', 'Roof waterproofing', 'Heat proofing', 'Membranes', 'Tanks and pools', 'Commercial' );
?>
<section class="wrap section stack">
	<div class="section-head center rv"><span class="eyebrow">Before and after</span><h2>Drag to See the Difference</h2></div>
	<?php pcs_part( 'before-after', array( 'before_alt' => 'Roof before repair', 'after_alt' => 'Roof after repair and waterproofing' ) ); ?>
</section>

<section class="band-soft">
	<div class="wrap section stack" data-filter>
		<div class="section-head center rv"><span class="eyebrow">Gallery</span><h2>Browse Our Roof Repair Services Work</h2></div>
		<div class="chips center" role="group" aria-label="<?php esc_attr_e( 'Filter projects', 'paragon' ); ?>">
			<?php foreach ( $pcs_cats as $c ) : ?>
				<button type="button" class="chip" data-cat="<?php echo esc_attr( $c ); ?>" aria-pressed="<?php echo 'All' === $c ? 'true' : 'false'; ?>"><?php echo esc_html( $c ); ?></button>
			<?php endforeach; ?>
		</div>
		<div class="masonry" data-lightbox>
			<?php foreach ( $pcs_items as $g ) : ?>
				<button type="button" class="mas-item zoom slidein" data-item="<?php echo esc_attr( $g['cat'] ); ?>" data-full="<?php echo esc_url( pcs_img_url( $g['file'], 'large' ) ); ?>" data-caption="<?php echo esc_attr( $g['c'] ); ?>" aria-label="<?php echo esc_attr( 'Enlarge: ' . $g['c'] ); ?>">
					<?php pcs_img( $g['file'], array( 'alt' => $g['c'], 'size' => 'pcs-card', 'sizes' => '(max-width: 820px) 50vw, 33vw' ) ); ?>
					<span class="mas-cap"><strong><?php echo esc_html( $g['c'] ); ?></strong><span><?php echo esc_html( $g['cat'] ); ?></span></span>
				</button>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<div class="lightbox" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Project photo', 'paragon' ); ?>" hidden>
	<button type="button" class="lb-close" aria-label="<?php esc_attr_e( 'Close', 'paragon' ); ?>"><?php echo pcs_icon( 'close', 24 ); // phpcs:ignore ?></button>
	<button type="button" class="lb-prev" aria-label="<?php esc_attr_e( 'Previous photo', 'paragon' ); ?>"><?php echo pcs_icon( 'left', 28 ); // phpcs:ignore ?></button>
	<figure><img src="" alt=""><figcaption></figcaption></figure>
	<button type="button" class="lb-next" aria-label="<?php esc_attr_e( 'Next photo', 'paragon' ); ?>"><?php echo pcs_icon( 'right', 28 ); // phpcs:ignore ?></button>
</div>

<?php
pcs_part(
	'cta-band',
	array(
		'h2'   => 'Want Results Like These on Your Roof?',
		'text' => 'Send us photos on WhatsApp for a free roof repair estimate.',
		'wa'   => pcs_wa( 'roof repair services' ),
	)
);
get_footer();
