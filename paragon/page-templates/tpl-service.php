<?php
/**
 * Template Name: Service page
 *
 * Used by the 14 main service pages and 56 specialist pages under /services/.
 * Content comes from data/services.json, matched by the page URL. The page's own
 * editor content, when filled, replaces the two intro paragraphs.
 *
 * @package Paragon
 */

get_header();

$pcs_p = pcs_current_service_page();
if ( ! $pcs_p ) {
	// Page is not in the service map: show its normal content.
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

$pcs_all  = pcs_services();
$pcs_sv   = $pcs_all['services'][ $pcs_p['si'] ];
$pcs_k    = pcs_tc( $pcs_p['kw'] );
$pcs_kwl  = $pcs_p['kw'];
$pcs_var  = $pcs_p['v'] >= 0;
$pcs_wa   = pcs_wa( $pcs_kwl );
$pcs_st   = ! empty( $pcs_p['stock'] );
$pcs_main = pcs_service_page( $pcs_p['si'], -1 );

$pcs_crumbs = array( array( 'Home', home_url( '/' ) ), array( 'Services', pcs_page_url( 'services' ) ) );
if ( $pcs_var ) {
	$pcs_crumbs[] = array( $pcs_sv['n'], pcs_url( $pcs_main['url'] ) );
}
$pcs_crumbs[] = array( $pcs_p['n'], '' );

ob_start();
?>
<ul class="hero-list">
	<li class="hero-list-h">What you get</li>
	<?php foreach ( $pcs_p['focus'] as $b ) : ?>
		<li class="slidein"><?php echo pcs_icon( 'check', 18 ); // phpcs:ignore ?><?php echo esc_html( $b ); ?></li>
	<?php endforeach; ?>
</ul>
<?php
$pcs_side = ob_get_clean();

pcs_part(
	'page-hero',
	array(
		'img'      => $pcs_p['img'],
		'img_alt'  => $pcs_st ? $pcs_p['n'] . ' (illustrative photo)' : $pcs_p['n'] . ' by Paragon Chemical Services',
		'crumbs'   => $pcs_crumbs,
		'eyebrow'  => $pcs_sv['cat'] . ' · Free inspection',
		'h1'       => $pcs_p['h1'],
		'lead'     => $pcs_p['lead'],
		'wa'       => $pcs_wa,
		'side'     => $pcs_side,
	)
);

$pcs_alts = $pcs_st
	? array( $pcs_p['n'] . ' illustration', $pcs_p['n'] . ' illustration', $pcs_p['n'] . ' illustration' )
	: array( $pcs_p['n'] . ' work in progress', $pcs_p['n'] . ' finished surface', 'Paragon team applying ' . $pcs_kwl );

$pcs_steps = array(
	array( 'Free inspection', 'We visit, check the problem area and find where water or heat is really getting in. You get photos and a clear explanation.' ),
	array( 'Surface preparation', 'We clean the surface, remove loose material and repair cracks, joints and drains so the new system bonds properly.' ),
	array( 'Application', 'Our trained applicators apply the ' . $pcs_kwl . ' system in the right number of coats, with extra care at corners, joints and pipes.' ),
	array( 'Final check and warranty', 'We check the finished work with you, clean up the site and hand over your written warranty.' ),
);
$pcs_faqs    = pcs_service_faqs( $pcs_p );
$pcs_related = array();
foreach ( array( 1, 2, 3, 4 ) as $k ) {
	$pcs_related[] = ( $pcs_p['si'] + $k * 3 ) % count( $pcs_all['services'] );
}
$pcs_why = array(
	array( 'Trained applicators', 'Our own teams do the work, not day labour picked up on the day.' ),
	array( 'Free inspection', 'We find the real cause before we quote, so you pay for the right fix.' ),
	array( 'Written warranty', 'The warranty period is written on your quote and honoured.' ),
	array( 'Clear pricing', 'One clear quote with the area, system and timeline. No surprises.' ),
	array( 'Clean, quick work', 'We protect your home, keep the site tidy and finish on time.' ),
	array( 'All of Pakistan', 'Karachi based, with teams that travel to every city and abroad.' ),
);
$pcs_cities = array( 'Karachi', 'Lahore', 'Islamabad', 'Rawalpindi', 'Hyderabad', 'Faisalabad', 'Multan', 'Peshawar', 'Quetta', 'Sukkur', 'Gwadar', 'Outside Pakistan' );
?>

<section class="band-navy trust-row">
	<div class="wrap trust-grid">
		<div class="rv"><strong>10+</strong><span>years of experience</span></div>
		<div class="rv"><strong>1,000+</strong><span>roofs treated</span></div>
		<div class="rv"><strong>3-year</strong><span>written warranty</span></div>
		<div class="rv"><strong>All Pakistan</strong><span>and projects abroad</span></div>
	</div>
</section>

<section class="wrap section split">
	<div class="split-copy rv">
		<span class="eyebrow">About this service</span>
		<h2>Expert <?php echo esc_html( $pcs_k ); ?> Services</h2>
		<?php
		$pcs_content = trim( (string) get_post_field( 'post_content', get_queried_object_id() ) );
		if ( '' !== $pcs_content ) {
			echo '<div class="prose">' . apply_filters( 'the_content', $pcs_content ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		} else {
			foreach ( $pcs_p['intro'] as $para ) {
				echo '<p>' . esc_html( $para ) . '</p>';
			}
		}
		?>
		<p>Our <?php echo esc_html( $pcs_kwl ); ?> work suits homes, offices, banks, schools, hospitals, factories and warehouses. We are based in Karachi and take projects in every city of Pakistan, so the same trained team and the same standard of work reach you wherever your building is.</p>
		<a class="btn btn-wa" href="<?php echo esc_url( $pcs_wa ); ?>"><?php echo pcs_icon( 'wa', 18 ); // phpcs:ignore ?>Book a free inspection</a>
	</div>
	<div class="split-media rv">
		<div class="mosaic">
			<div class="zoom m1"><?php pcs_img( $pcs_p['ims'][1], array( 'alt' => $pcs_alts[0] ) ); ?></div>
			<div class="zoom m2"><?php pcs_img( $pcs_p['ims'][2], array( 'alt' => $pcs_alts[1] ) ); ?></div>
			<div class="zoom m3"><?php pcs_img( $pcs_p['ims'][3], array( 'alt' => $pcs_alts[2] ) ); ?></div>
		</div>
		<div class="badge-float bob"><?php echo pcs_icon( 'shield', 22 ); // phpcs:ignore ?><span><strong>3-year warranty</strong><span>written on your quote</span></span></div>
	</div>
</section>

<section class="band-soft">
	<div class="wrap section stack">
		<div class="section-head rv"><span class="eyebrow">Problems we fix</span><h2><?php echo esc_html( $pcs_var ? 'Problems Our ' . $pcs_p['n'] . ' Service Fixes' : $pcs_sv['n'] . ' Problems We Fix' ); ?></h2><p>If you see any of these, our team can help.</p></div>
		<div class="grid-3">
			<?php foreach ( $pcs_sv['probs'] as $pr ) : ?>
				<div class="prob lift rv"><span class="prob-ico bob"><?php echo pcs_icon( 'drop', 20 ); // phpcs:ignore ?></span><span><h3><?php echo esc_html( $pr['t'] ); ?></h3><span><?php echo esc_html( $pr['d'] ); ?></span></span></div>
			<?php endforeach; ?>
		</div>
		<p class="note rv">Temporary patches often fail after the next rain or the next summer. We fix the cause, then protect the surface, so the same problem does not keep coming back.</p>
	</div>
</section>

<section class="wrap section stack">
	<div class="section-head rv"><span class="eyebrow">The treatment</span><h2><?php echo esc_html( $pcs_var ? 'Our ' . $pcs_p['n'] . ' System' : $pcs_sv['sys'] ); ?></h2><p>Click each layer to see what it does.</p></div>
	<div class="layers rv" data-tabs>
		<div class="layer-stack" role="tablist" aria-label="<?php esc_attr_e( 'System layers', 'paragon' ); ?>">
			<?php
			$pcs_n = count( $pcs_sv['layers'] );
			foreach ( array_reverse( $pcs_sv['layers'], true ) as $k => $l ) :
				?>
				<button type="button" role="tab" class="layer layer-<?php echo (int) $k; ?>" id="lt<?php echo (int) $k; ?>" aria-controls="lp<?php echo (int) $k; ?>" aria-selected="<?php echo $k === $pcs_n - 1 ? 'true' : 'false'; ?>"><span><?php echo esc_html( ( $k + 1 ) . '. ' . $l['t'] ); ?></span><span class="layer-n">Layer <?php echo (int) ( $k + 1 ); ?></span></button>
			<?php endforeach; ?>
			<span class="layer-base">Roof slab</span>
		</div>
		<?php foreach ( $pcs_sv['layers'] as $k => $l ) : ?>
			<div class="layer-panel slidein" role="tabpanel" id="lp<?php echo (int) $k; ?>" aria-labelledby="lt<?php echo (int) $k; ?>"<?php echo $k === $pcs_n - 1 ? '' : ' hidden'; ?>>
				<span class="eyebrow">Layer <?php echo (int) ( $k + 1 ); ?> of <?php echo (int) $pcs_n; ?></span>
				<h3><?php echo esc_html( $l['t'] ); ?></h3>
				<p><?php echo esc_html( $l['d'] ); ?></p>
				<p>Each layer is applied at the right thickness and allowed to cure before the next. Skipping a layer is the most common reason cheap treatments fail.</p>
				<a class="btn btn-wa" href="<?php echo esc_url( $pcs_wa ); ?>"><?php echo pcs_icon( 'wa', 18 ); // phpcs:ignore ?>Ask which system suits you</a>
			</div>
		<?php endforeach; ?>
	</div>
</section>

<section class="band-navy">
	<div class="wrap section stack">
		<div class="section-head rv"><span class="eyebrow eyebrow-light">Specialist treatments</span><h2>Types of <?php echo esc_html( $pcs_sv['n'] ); ?> We Offer</h2><p>Every type has its own page with details, process and pricing guidance.</p></div>
		<div class="grid-3">
			<?php
			foreach ( $pcs_all['pages'] as $q ) :
				if ( (int) $q['si'] !== (int) $pcs_p['si'] ) {
					continue;
				}
				$here = $q['url'] === $pcs_p['url'];
				?>
				<a class="type-card card lift rv<?php echo $here ? ' is-here' : ''; ?>" href="<?php echo esc_url( pcs_url( $q['url'] ) ); ?>"<?php echo $here ? ' aria-current="page"' : ''; ?>>
					<div class="type-img"><?php pcs_img( $q['img'], array( 'alt' => $q['n'], 'size' => 'pcs-card', 'sizes' => '(max-width: 820px) 100vw, 33vw' ) ); ?><span class="tag"><?php echo esc_html( $here ? 'You are here' : ( $q['v'] < 0 ? 'Main service' : 'Specialist' ) ); ?></span></div>
					<div class="type-copy"><span class="type-n"><?php echo esc_html( $q['n'] ); ?></span><span class="type-lead"><?php echo esc_html( $q['lead'] ); ?></span><span class="type-cta"><?php echo esc_html( $here ? 'Viewing now' : 'View details' ); ?></span></div>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="wrap section stack">
	<div class="section-head rv"><span class="eyebrow">Our process</span><h2>How We Do <?php echo esc_html( $pcs_p['n'] ); ?></h2><p>Click a step to see what happens on site.</p></div>
	<div class="steps rv" data-tabs>
		<div class="step-list" role="tablist" aria-label="<?php esc_attr_e( 'Process steps', 'paragon' ); ?>">
			<?php foreach ( $pcs_steps as $k => $s ) : ?>
				<button type="button" role="tab" class="step" id="st<?php echo (int) $k; ?>" aria-controls="sp<?php echo (int) $k; ?>" aria-selected="<?php echo 0 === $k ? 'true' : 'false'; ?>"><span class="step-n"><?php echo (int) ( $k + 1 ); ?></span><span><?php echo esc_html( $s[0] ); ?></span></button>
			<?php endforeach; ?>
		</div>
		<?php foreach ( $pcs_steps as $k => $s ) : ?>
			<div class="step-panel slidein" role="tabpanel" id="sp<?php echo (int) $k; ?>" aria-labelledby="st<?php echo (int) $k; ?>"<?php echo 0 === $k ? '' : ' hidden'; ?>>
				<?php pcs_img( $pcs_all['steps_img'][ $k ], array( 'alt' => $s[0] . ' for ' . $pcs_kwl ) ); ?>
				<div><span class="eyebrow">Step <?php echo (int) ( $k + 1 ); ?> of 4</span><h3><?php echo esc_html( $s[0] ); ?></h3><p><?php echo esc_html( $s[1] ); ?></p><div class="progress"><div class="progress-bar" style="width:<?php echo (int) ( ( $k + 1 ) * 25 ); ?>%"></div></div></div>
			</div>
		<?php endforeach; ?>
	</div>
</section>

<section class="band-soft">
	<div class="wrap section split">
		<div class="split-copy rv">
			<span class="eyebrow">Benefits</span>
			<h2>Benefits of <?php echo esc_html( $pcs_p['n'] ); ?></h2>
			<p>Done properly, <?php echo esc_html( $pcs_kwl ); ?> protects your building, saves on repairs and makes the rooms below more comfortable. Here is what you can expect.</p>
			<div class="benefits">
				<?php foreach ( $pcs_sv['ben'] as $b ) : ?>
					<div class="benefit lift"><?php echo pcs_icon( 'check', 18 ); // phpcs:ignore ?><?php echo esc_html( $b ); ?></div>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="split-media">
			<?php
			pcs_part(
				'before-after',
				array(
					'before_alt' => 'Roof before ' . $pcs_kwl,
					'after_alt'  => 'Roof after ' . $pcs_kwl,
				)
			);
			?>
		</div>
	</div>
</section>

<section class="wrap section stack">
	<div class="section-head rv"><span class="eyebrow">Where we work</span><h2><?php echo esc_html( $pcs_p['n'] ); ?> for Every Kind of Building</h2></div>
	<div class="apps" data-tabs>
		<div class="chips rv" role="tablist" aria-label="<?php esc_attr_e( 'Building types', 'paragon' ); ?>">
			<?php foreach ( $pcs_sv['apps'] as $k => $a ) : ?>
				<button type="button" role="tab" class="chip" id="at<?php echo (int) $k; ?>" aria-controls="ap<?php echo (int) $k; ?>" aria-selected="<?php echo 0 === $k ? 'true' : 'false'; ?>"><?php echo esc_html( $a['t'] ); ?></button>
			<?php endforeach; ?>
		</div>
		<?php foreach ( $pcs_sv['apps'] as $k => $a ) : ?>
			<div class="app-panel slidein" role="tabpanel" id="ap<?php echo (int) $k; ?>" aria-labelledby="at<?php echo (int) $k; ?>"<?php echo 0 === $k ? '' : ' hidden'; ?>>
				<div class="zoom"><?php pcs_img( $pcs_sv['imgs'][ $k % count( $pcs_sv['imgs'] ) ], array( 'alt' => $pcs_p['n'] . ' for ' . strtolower( $a['t'] ) ) ); ?></div>
				<div><h3><?php echo esc_html( $a['t'] ); ?></h3><p><?php echo esc_html( $a['d'] ); ?></p><p>Tell us the building type on WhatsApp and we will suggest the right system and schedule.</p><a class="btn btn-wa" href="<?php echo esc_url( $pcs_wa ); ?>"><?php echo pcs_icon( 'wa', 18 ); // phpcs:ignore ?>Get a quote</a></div>
			</div>
		<?php endforeach; ?>
	</div>
</section>

<section class="band-image">
	<?php pcs_img( 'paragon-applicator-coating-a-roof-during-roof-repair.webp', array( 'alt' => '', 'class' => 'px band-bg', 'size' => 'full', 'sizes' => '100vw' ) ); ?>
	<div class="wrap section stack">
		<div class="section-head rv"><span class="eyebrow eyebrow-light">Why Paragon</span><h2>Why Choose Paragon for <?php echo esc_html( $pcs_k ); ?></h2></div>
		<div class="grid-3">
			<?php foreach ( $pcs_why as $k => $w ) : ?>
				<div class="why-num rv lift"><span class="num"><?php echo esc_html( str_pad( (string) ( $k + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span><span><strong><?php echo esc_html( $w[0] ); ?></strong><span><?php echo esc_html( $w[1] ); ?></span></span></div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php if ( count( $pcs_sv['gal'] ) >= 4 ) : ?>
	<section class="section stack">
		<div class="wrap section-head rv"><span class="eyebrow">Gallery</span><h2>Our <?php echo esc_html( $pcs_p['n'] ); ?> Work</h2><p>Real projects by our teams. Hover to pause.</p></div>
		<div class="marqwrap">
			<div class="marq">
				<?php foreach ( array_merge( $pcs_sv['gal'], $pcs_sv['gal'] ) as $k => $g ) : ?>
					<div class="zoom gal-item"<?php echo $k >= count( $pcs_sv['gal'] ) ? ' aria-hidden="true"' : ''; ?>><?php pcs_img( $g, array( 'alt' => $k >= count( $pcs_sv['gal'] ) ? '' : $pcs_p['n'] . ' project photo ' . ( $k + 1 ), 'size' => 'pcs-card', 'sizes' => '320px' ) ); ?></div>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="wrap center"><a class="link-arrow" href="<?php echo esc_url( pcs_page_url( 'projects' ) ); ?>">See the full project gallery<?php echo pcs_icon( 'arrow', 16 ); // phpcs:ignore ?></a></div>
	</section>
<?php endif; ?>

<section class="band-soft">
	<div class="wrap section stack">
		<div class="section-head rv"><span class="eyebrow">Good to know</span><h2><?php echo esc_html( $pcs_k ); ?>: What You Should Know</h2></div>
		<div class="grid-3">
			<?php foreach ( $pcs_sv['guide'] as $g ) : ?>
				<article class="guide-card rv lift"><h3><?php echo esc_html( $g['t'] ); ?></h3><p><?php echo esc_html( $g['d'] ); ?></p></article>
			<?php endforeach; ?>
		</div>
		<div class="cities rv">
			<h3><?php echo esc_html( $pcs_k ); ?> Across Pakistan</h3>
			<p>Our office is in Karachi and our teams travel for projects of every size. Wherever your building is, you get the same inspection, the same materials and the same warranty.</p>
			<div class="chips static">
				<?php foreach ( $pcs_cities as $c ) : ?>
					<span class="chip lift"><?php echo pcs_icon( 'pin', 14 ); // phpcs:ignore ?><?php echo esc_html( $c ); ?></span>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

<section class="wrap section narrow">
	<div class="section-head rv"><span class="eyebrow">FAQs</span><h2><?php echo esc_html( $pcs_k ); ?> FAQs</h2></div>
	<?php pcs_part( 'faq-list', array( 'faqs' => $pcs_faqs ) ); ?>
</section>

<section class="band-soft">
	<div class="wrap section stack">
		<div class="section-head rv"><span class="eyebrow">Related services</span><h2>You May Also Need</h2></div>
		<div class="grid-4">
			<?php
			foreach ( $pcs_related as $ri ) :
				$r = $pcs_all['services'][ $ri ];
				?>
				<a class="card lift rv rel-card" href="<?php echo esc_url( pcs_service_url( $ri ) ); ?>"><div class="card-img"><?php pcs_img( $r['menu_img'], array( 'alt' => $r['n'], 'size' => 'pcs-card', 'sizes' => '(max-width: 820px) 50vw, 25vw' ) ); ?></div><div class="card-body"><span class="card-t"><?php echo esc_html( $r['n'] ); ?></span><?php echo pcs_icon( 'arrow', 16 ); // phpcs:ignore ?></div></a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
pcs_part(
	'cta-band',
	array(
		'h2'   => 'Book ' . $pcs_p['n'] . ' Today',
		'text' => 'Free inspection. Send photos on WhatsApp and we reply with an estimate.',
		'wa'   => $pcs_wa,
	)
);
get_footer();
