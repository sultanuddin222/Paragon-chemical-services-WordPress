<?php
/**
 * Template Name: Product page
 *
 * Used by /products/durovex/ and /products/flexora/ (matched by page slug).
 *
 * @package Paragon
 */

get_header();
$pcs_p = pcs_product_for_page();
if ( ! $pcs_p ) {
	echo '<section class="wrap section prose">';
	while ( have_posts() ) {
		the_post();
		echo '<h1>' . esc_html( get_the_title() ) . '</h1>';
		the_content();
	}
	echo '</section>';
	get_footer();
	return;
}
$pcs_all   = pcs_data( 'pages' )['products'];
$pcs_pair  = $pcs_all[ $pcs_p['pair'] ];
$pcs_order = function ( $size ) use ( $pcs_p ) {
	return pcs_wa_text( 'Hi Paragon, I would like to order ' . $pcs_p['name'] . ' ' . $size . '. Please share the price and delivery details.' );
};
?>
<section class="prod-hero" style="--accent:<?php echo esc_attr( $pcs_p['accent'] ); ?>">
	<div class="wrap split">
		<div class="split-copy slidein" data-pack data-name="<?php echo esc_attr( $pcs_p['name'] ); ?>">
			<?php pcs_breadcrumbs( array( array( 'Home', home_url( '/' ) ), array( 'Products', pcs_page_url( 'products' ) ), array( $pcs_p['name'], '' ) ) ); ?>
			<span class="eyebrow"><?php echo esc_html( $pcs_p['tag'] ); ?></span>
			<h1 class="h1"><?php echo esc_html( $pcs_p['name'] . ' ' . $pcs_p['type'] ); ?></h1>
			<p class="hero-lead"><?php echo esc_html( $pcs_p['lead'] ); ?></p>
			<div class="packs dark"><span>Pack size</span>
				<?php foreach ( $pcs_p['sizes'] as $z ) : ?>
					<button type="button" class="pack" aria-pressed="<?php echo $z === $pcs_p['default'] ? 'true' : 'false'; ?>" data-size="<?php echo esc_attr( $z ); ?>"><?php echo esc_html( $z ); ?></button>
				<?php endforeach; ?>
			</div>
			<div class="btn-row">
				<a class="btn btn-wa btn-lg" data-pack-link href="<?php echo esc_url( $pcs_order( $pcs_p['default'] ) ); ?>"><?php echo pcs_icon( 'wa', 22 ); // phpcs:ignore ?><span data-pack-text>Order <?php echo esc_html( $pcs_p['default'] ); ?> on WhatsApp</span></a>
				<a class="link-arrow" href="<?php echo esc_url( pcs_wa_text( 'Hi Paragon, I need ' . $pcs_p['name'] . ' applied on my roof. Can you arrange an inspection?' ) ); ?>">Need it applied? Ask our team<?php echo pcs_icon( 'arrow', 16 ); // phpcs:ignore ?></a>
			</div>
		</div>
		<div class="split-media gallery-pick" data-gallery>
			<div class="prod-stage tilt">
				<?php pcs_img( $pcs_p['imgs'][0]['file'], array( 'alt' => $pcs_p['imgs'][0]['alt'], 'class' => 'gallery-main', 'eager' => true ) ); ?>
				<span class="net"><span>Net content</span><strong data-pack-label><?php echo esc_html( $pcs_p['default'] ); ?></strong></span>
			</div>
			<div class="thumbs">
				<?php foreach ( $pcs_p['imgs'] as $k => $im ) : ?>
					<button type="button" class="thumb" aria-pressed="<?php echo 0 === $k ? 'true' : 'false'; ?>" aria-label="<?php echo esc_attr( $im['alt'] ); ?>" data-src="<?php echo esc_url( pcs_img_url( $im['file'] ) ); ?>" data-alt="<?php echo esc_attr( $im['alt'] ); ?>"><?php pcs_img( $im['file'], array( 'alt' => '', 'size' => 'pcs-thumb', 'sizes' => '96px' ) ); ?></button>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

<section class="wrap section stack">
	<div class="section-head center rv"><span class="eyebrow">Key benefits</span><h2>Why Choose <?php echo esc_html( $pcs_p['name'] ); ?></h2></div>
	<div class="grid-4">
		<?php foreach ( $pcs_p['benefits'] as $b ) : ?>
			<div class="value-card rv lift"><span class="why-ico"><?php echo pcs_icon( 'check', 22 ); // phpcs:ignore ?></span><h3><?php echo esc_html( $b[0] ); ?></h3><p><?php echo esc_html( $b[1] ); ?></p></div>
		<?php endforeach; ?>
	</div>
</section>

<section class="band-soft">
	<div class="wrap section stack">
		<div class="section-head center rv"><span class="eyebrow">Where to use</span><h2>Where <?php echo esc_html( $pcs_p['name'] ); ?> Works Best</h2></div>
		<div class="grid-<?php echo count( $pcs_p['uses'] ) >= 4 ? 4 : 3; ?>">
			<?php foreach ( $pcs_p['uses'] as $u ) : ?>
				<figure class="use-card zoom rv"><?php pcs_img( $u[0], array( 'alt' => $u[1], 'size' => 'pcs-card', 'sizes' => '(max-width: 820px) 50vw, 25vw' ) ); ?><figcaption><?php echo esc_html( $u[2] ); ?></figcaption></figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="wrap section stack">
	<div class="section-head center rv"><span class="eyebrow">How to use</span><h2>Applying <?php echo esc_html( $pcs_p['name'] ); ?> in 4 Steps</h2><p>Always follow the instructions printed on the pack.</p></div>
	<ol class="howto grid-4">
		<?php foreach ( $pcs_p['steps'] as $k => $s ) : ?>
			<li class="rv"><span class="num"><?php echo (int) ( $k + 1 ); ?></span><strong><?php echo esc_html( $s[0] ); ?></strong><span><?php echo esc_html( $s[1] ); ?></span></li>
		<?php endforeach; ?>
	</ol>
</section>

<section class="band-navy">
	<div class="wrap section split">
		<div class="split-copy rv">
			<span class="eyebrow eyebrow-light">Works well with</span>
			<h2><?php echo esc_html( $pcs_pair['name'] . ' ' . $pcs_pair['type'] ); ?></h2>
			<p><?php echo esc_html( $pcs_p['pair_text'] ); ?></p>
			<a class="link-arrow light" href="<?php echo esc_url( pcs_page_url( 'products/' . $pcs_p['pair'] ) ); ?>">See <?php echo esc_html( $pcs_pair['name'] ); ?><?php echo pcs_icon( 'arrow', 16 ); // phpcs:ignore ?></a>
		</div>
		<a class="split-media pair-img rv lift" href="<?php echo esc_url( pcs_page_url( 'products/' . $pcs_p['pair'] ) ); ?>"><?php pcs_img( $pcs_pair['imgs'][0]['file'], array( 'alt' => $pcs_pair['name'] . ' ' . $pcs_pair['type'] ) ); ?></a>
	</div>
</section>

<section class="wrap section narrow">
	<div class="section-head rv"><h2><?php echo esc_html( $pcs_p['name'] ); ?> FAQs</h2></div>
	<?php pcs_part( 'faq-list', array( 'faqs' => $pcs_p['faq'] ) ); ?>
</section>

<section class="band-soft">
	<div class="wrap section-sm center rv">
		<h2>Order <?php echo esc_html( $pcs_p['name'] ); ?> Today</h2>
		<p>Tell us the pack size and your city on WhatsApp, and we will confirm the price and delivery.</p>
		<div class="btn-row center">
			<a class="btn btn-wa btn-lg" href="<?php echo esc_url( $pcs_order( $pcs_p['default'] ) ); ?>"><?php echo pcs_icon( 'wa', 22 ); // phpcs:ignore ?>Order <?php echo esc_html( $pcs_p['default'] ); ?> on WhatsApp</a>
			<a class="btn btn-outline btn-lg" href="mailto:<?php echo esc_attr( pcs_opt( 'email' ) ); ?>"><?php echo pcs_icon( 'mail', 20 ); // phpcs:ignore ?>Email us</a>
		</div>
	</div>
</section>
<?php
get_footer();
