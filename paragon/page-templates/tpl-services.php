<?php
/**
 * Template Name: Services hub
 *
 * Primary keyword: waterproofing services.
 *
 * @package Paragon
 */

get_header();
$pcs_all = pcs_services();
pcs_part(
	'page-hero',
	array(
		'img'     => 'bitumen-membrane-being-torched-on-for-roof-leakage.webp',
		'img_alt' => 'Bitumen membrane waterproofing services in progress',
		'crumbs'  => array( array( 'Home', home_url( '/' ) ), array( 'Services', '' ) ),
		'eyebrow' => '14 specialist treatments',
		'h1'      => 'Waterproofing Services for Every Part of Your Building',
		'lead'    => 'From the roof to the basement: leaks, seepage, cracks and heat, fixed by one experienced team.',
		'wa'      => pcs_wa( 'waterproofing services' ),
	)
);
$pcs_cats = array( 'All', 'Waterproofing', 'Heat proofing', 'Repair', 'Commercial' );
?>
<section class="wrap section stack" data-filter>
	<div class="section-head center rv"><span class="eyebrow">Our services</span><h2>Choose the Waterproofing Service You Need</h2><p>Filter by type, then open a service to see how it works.</p></div>
	<div class="chips center" role="group" aria-label="<?php esc_attr_e( 'Filter services', 'paragon' ); ?>">
		<?php
		foreach ( $pcs_cats as $c ) :
			$count = 'All' === $c ? count( $pcs_all['services'] ) : count( wp_list_filter( $pcs_all['services'], array( 'cat' => $c ) ) );
			?>
			<button type="button" class="chip" data-cat="<?php echo esc_attr( $c ); ?>" aria-pressed="<?php echo 'All' === $c ? 'true' : 'false'; ?>"><?php echo esc_html( $c . ' (' . $count . ')' ); ?></button>
		<?php endforeach; ?>
	</div>
	<div class="grid-3">
		<?php
		foreach ( $pcs_all['services'] as $si => $s ) :
			$short = preg_replace( '/\.$/', '', explode( '. ', $s['d'] )[0] ) . '.';
			$subs  = array();
			foreach ( $pcs_all['pages'] as $p ) {
				if ( (int) $p['si'] === $si && $p['v'] >= 0 ) {
					$subs[] = $p;
				}
			}
			?>
			<article class="svc-card card lift slidein" data-item="<?php echo esc_attr( $s['cat'] ); ?>">
				<a class="card-img" href="<?php echo esc_url( pcs_service_url( $si ) ); ?>" tabindex="-1" aria-hidden="true"><?php pcs_img( $s['card'], array( 'alt' => $s['card_alt'], 'size' => 'pcs-card', 'sizes' => '(max-width: 820px) 100vw, 33vw' ) ); ?><span class="tag"><?php echo esc_html( $s['cat'] ); ?></span></a>
				<div class="card-body col">
					<h3><a href="<?php echo esc_url( pcs_service_url( $si ) ); ?>"><?php echo esc_html( $s['n'] ); ?></a></h3>
					<p><?php echo esc_html( $short ); ?></p>
					<ul class="sublinks">
						<?php foreach ( $subs as $p ) : ?>
							<li><a href="<?php echo esc_url( pcs_url( $p['url'] ) ); ?>"><?php echo esc_html( $p['n'] ); ?></a></li>
						<?php endforeach; ?>
					</ul>
					<div class="btn-row">
						<a class="link-arrow" href="<?php echo esc_url( pcs_service_url( $si ) ); ?>">View service<?php echo pcs_icon( 'arrow', 16 ); // phpcs:ignore ?></a>
						<a class="btn btn-wa btn-sm" href="<?php echo esc_url( pcs_wa( strtolower( $s['n'] ) ) ); ?>"><?php echo pcs_icon( 'wa', 16 ); // phpcs:ignore ?>Quote</a>
					</div>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
</section>

<section class="band-soft">
	<div class="wrap section stack">
		<div class="section-head center rv"><span class="eyebrow">How we work</span><h2>From First Message to Finished Roof</h2></div>
		<ol class="howto grid-4">
			<li class="rv"><span class="num">1</span><strong>Free inspection</strong><span>We visit, find the cause and explain it.</span></li>
			<li class="rv"><span class="num">2</span><strong>Clear quote</strong><span>You get the system, area and price on WhatsApp.</span></li>
			<li class="rv"><span class="num">3</span><strong>Expert application</strong><span>Our trained team does the work on time.</span></li>
			<li class="rv"><span class="num">4</span><strong>3-year warranty</strong><span>We stand behind our roof waterproofing work.</span></li>
		</ol>
	</div>
</section>

<?php
pcs_part(
	'cta-band',
	array(
		'h2'   => 'Not Sure Which Service You Need?',
		'text' => 'Send us a photo of the problem on WhatsApp and we will tell you.',
		'wa'   => pcs_wa( 'waterproofing services' ),
	)
);
get_footer();
