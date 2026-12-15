<?php
/**
 * Template Name: Products
 *
 * Primary keyword: waterproofing products.
 *
 * @package Paragon
 */

get_header();
$pcs_prods = pcs_data( 'pages' )['products'];
$pcs_wa    = pcs_wa( 'waterproofing products' );
pcs_part(
	'page-hero',
	array(
		'img'      => 'durovex-and-flexora-waterproofing-products-on-a-rooftop.webp',
		'img_alt'  => 'Durovex and Flexora waterproofing product packs',
		'crumbs'   => array( array( 'Home', home_url( '/' ) ), array( 'Products', '' ) ),
		'eyebrow'  => 'Our products',
		'h1'       => 'Waterproofing Products for Roofs, Walls and Tanks',
		'lead'     => 'Two products we trust on our own jobs, now available for contractors and home owners.',
		'wa'       => $pcs_wa,
		'wa_label' => 'Order on WhatsApp',
	)
);
$pcs_uses = array(
	array( 'New roof slab or screed', 'durovex' ),
	array( 'Old roof with hairline cracks', 'flexora' ),
	array( 'Water tank', 'durovex' ),
	array( 'Bathroom before tiling', 'durovex' ),
	array( 'Hot roof that needs a reflective coat', 'flexora' ),
	array( 'Parapet and exposed walls', 'flexora' ),
);
?>
<section class="wrap section stack">
	<div class="section-head center rv"><span class="eyebrow">Shop by product</span><h2>Our Waterproofing Products</h2></div>
	<div class="grid-2">
		<?php foreach ( $pcs_prods as $slug => $p ) : ?>
			<a class="prod-tile card lift rv" href="<?php echo esc_url( pcs_page_url( 'products/' . $slug ) ); ?>" style="--accent:<?php echo esc_attr( $p['accent'] ); ?>">
				<span class="tag"><?php echo esc_html( implode( ' · ', $p['sizes'] ) ); ?></span>
				<div class="prod-tile-img"><?php pcs_img( $p['imgs'][0]['file'], array( 'alt' => $p['name'] . ' ' . $p['type'] . ' pack', 'class' => 'bob' ) ); ?></div>
				<div class="card-body col">
					<h2><?php echo esc_html( $p['name'] ); ?></h2>
					<span class="prod-type"><?php echo esc_html( $p['type'] ); ?></span>
					<p><?php echo esc_html( $p['card'] ); ?></p>
					<ul class="ticks">
						<?php foreach ( $p['card_points'] as $b ) : ?>
							<li><?php echo pcs_icon( 'check', 18 ); // phpcs:ignore ?><?php echo esc_html( $b ); ?></li>
						<?php endforeach; ?>
					</ul>
					<span class="link-arrow">View <?php echo esc_html( $p['name'] ); ?><?php echo pcs_icon( 'arrow', 16 ); // phpcs:ignore ?></span>
				</div>
			</a>
		<?php endforeach; ?>
	</div>
</section>

<section class="band-soft">
	<div class="wrap section stack">
		<div class="section-head center rv"><span class="eyebrow">Product finder</span><h2>Which One Do I Need?</h2><p>Pick the job and we will point you to the right product.</p></div>
		<div class="finder rv" data-tabs>
			<div class="chips center" role="tablist" aria-label="<?php esc_attr_e( 'Jobs', 'paragon' ); ?>">
				<?php foreach ( $pcs_uses as $k => $u ) : ?>
					<button type="button" role="tab" class="chip" id="ut<?php echo (int) $k; ?>" aria-controls="up<?php echo (int) $k; ?>" aria-selected="<?php echo 0 === $k ? 'true' : 'false'; ?>"><?php echo esc_html( $u[0] ); ?></button>
				<?php endforeach; ?>
			</div>
			<?php
			foreach ( $pcs_uses as $k => $u ) :
				$p = $pcs_prods[ $u[1] ];
				?>
				<div class="finder-panel slidein" role="tabpanel" id="up<?php echo (int) $k; ?>" aria-labelledby="ut<?php echo (int) $k; ?>" style="--accent:<?php echo esc_attr( $p['accent'] ); ?>"<?php echo 0 === $k ? '' : ' hidden'; ?>>
					<?php pcs_img( $p['imgs'][0]['file'], array( 'alt' => $p['name'] . ' pack', 'size' => 'medium', 'sizes' => '160px' ) ); ?>
					<div>
						<span class="eyebrow">For: <?php echo esc_html( strtolower( $u[0] ) ); ?></span>
						<strong class="finder-pick">We recommend <?php echo esc_html( $p['name'] ); ?></strong>
						<span><?php echo esc_html( $p['type'] ); ?></span>
						<div class="btn-row">
							<a class="link-arrow" href="<?php echo esc_url( pcs_page_url( 'products/' . $u[1] ) ); ?>">Details<?php echo pcs_icon( 'arrow', 16 ); // phpcs:ignore ?></a>
							<a class="btn btn-wa" href="<?php echo esc_url( pcs_wa_text( 'Hi Paragon, I want to order ' . $p['name'] . ' for: ' . $u[0] . '.' ) ); ?>"><?php echo pcs_icon( 'wa', 18 ); // phpcs:ignore ?>Order <?php echo esc_html( $p['name'] ); ?></a>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<div class="table-wrap rv">
			<table class="compare">
				<caption>Durovex and Flexora compared</caption>
				<thead><tr><th scope="col">Compare</th><th scope="col">Durovex</th><th scope="col">Flexora</th></tr></thead>
				<tbody>
					<tr><th scope="row">Type</th><td>Polymer additive, mixed with cement</td><td>Ready-to-use liquid coating</td></tr>
					<tr><th scope="row">How it is applied</th><td>In slurry, plaster or screed</td><td>Roller or brush</td></tr>
					<tr><th scope="row">Best for</th><td>New work, wet areas, tanks, under tiles</td><td>Exposed roofs and walls, hairline cracks</td></tr>
					<tr><th scope="row">Finish</th><td>Cement finish, can be tiled or painted</td><td>Flexible, light-coloured membrane</td></tr>
					<tr><th scope="row">Pack sizes</th><td>45 kg and 110 kg</td><td>18 kg</td></tr>
				</tbody>
			</table>
		</div>
	</div>
</section>

<?php
pcs_part(
	'cta-band',
	array(
		'h2'   => 'Buying for a Project or a Shop?',
		'text' => 'Ask on WhatsApp for bulk rates, delivery and dealer pricing.',
		'wa'   => $pcs_wa,
	)
);
get_footer();
