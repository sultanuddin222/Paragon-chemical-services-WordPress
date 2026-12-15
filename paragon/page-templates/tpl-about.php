<?php
/**
 * Template Name: About us
 *
 * Primary keyword: roof waterproofing company.
 *
 * @package Paragon
 */

get_header();
pcs_part(
	'page-hero',
	array(
		'img'      => 'roof-heat-proofing-coating-on-an-industrial-vaulted.webp',
		'img_alt'  => 'Industrial roof heat proofing by Paragon Chemical Services',
		'crumbs'   => array( array( 'Home', home_url( '/' ) ), array( 'About us', '' ) ),
		'eyebrow'  => 'About Paragon Chemical Services',
		'h1'       => 'A Roof Waterproofing Company You Can Trust',
		'lead'     => 'For about a decade, our team has protected homes, factories and warehouses from leaks and heat. Karachi is our home base, and we work in every city of Pakistan.',
		'wa_label' => 'Talk to our team on WhatsApp',
	)
);
$pcs_values = array(
	array( 'search', 'Honest diagnosis', 'We find the real cause of the leak before we quote.' ),
	array( 'drop', 'Quality materials', 'Imported-grade chemicals and membranes on every job.' ),
	array( 'team', 'Trained applicators', 'Our own team, trained on each system we use.' ),
	array( 'list', 'On-time work', 'We agree a timeline with the quote and stick to it.' ),
	array( 'shield', 'Warranty backed', 'A 3-year warranty on our roof waterproofing work.' ),
	array( 'pin', 'Every city', 'Karachi home base, projects all over Pakistan and abroad.' ),
);
$pcs_team = array( 'paragon-applicators-at-work-on-a-roof-waterproofing.webp', 'team-laying-membrane-rolls.webp', 'applying-a-white-heat-proofing-coating.webp', 'paragon-applicators-at-work-on-a-roof-waterproofing-4.webp', 'paragon-team-applying-roof-waterproofing-coating-in-karachi.webp', 'paragon-applicator-coating-a-roof-during-roof-repair.webp', 'team-applying-roof-leakage-repair-coating.webp', 'membrane-work-on-a-residential-roof.webp' );
?>
<section class="wrap section split">
	<div class="split-media rv">
		<div class="collage">
			<div class="zoom c1"><?php pcs_img( 'roof-waterproofing-coating-applied-on-a-karachi-rooftop.webp', array( 'alt' => 'Roof waterproofing at sunset in Karachi', 'class' => 'px' ) ); ?></div>
			<div class="zoom c2"><?php pcs_img( 'bitumen-membrane-roof-waterproofing-with-water-tank.webp', array( 'alt' => 'Bitumen membrane roof by our roof company' ) ); ?></div>
			<div class="zoom c3"><?php pcs_img( 'tile-roof-coated-with-waterproof-paint-in-karachi.webp', array( 'alt' => 'Tile roof coating project' ) ); ?></div>
		</div>
	</div>
	<div class="split-copy rv">
		<span class="eyebrow">Our story</span>
		<h2>The Roof Company Karachi Calls When It Rains</h2>
		<p>Paragon Chemical Services started with one goal: roofs that stay dry and cool. Since 2016 we have grown into a full waterproofing team, treating roofs, walls, water tanks, basements and pools.</p>
		<p>Our office is in Gulshan-e-Iqbal, Karachi. From there our applicators travel to homes, banks, factories and warehouses in every city of Pakistan, and to projects outside Pakistan too.</p>
		<?php pcs_part( 'stats' ); ?>
	</div>
</section>

<section class="band-navy">
	<div class="wrap section grid-2">
		<div class="mv-card rv"><span class="eyebrow eyebrow-light">Our mission</span><h2>Leak-free, cooler buildings for every client</h2><p>To solve leaks, seepage and heat at the source with the right materials and careful work, so our clients do not have to think about their roof again.</p></div>
		<div class="mv-card rv"><span class="eyebrow eyebrow-light">Our vision</span><h2>Pakistan's most trusted waterproofing team</h2><p>To be the first name people think of for roof waterproofing, heat proofing and roof repair, in Karachi and in every city we work in.</p></div>
	</div>
</section>

<section class="wrap section stack">
	<div class="section-head center rv"><span class="eyebrow">Our values</span><h2>How We Work on Every Roof</h2></div>
	<div class="grid-3">
		<?php foreach ( $pcs_values as $v ) : ?>
			<div class="value-card rv lift"><span class="why-ico"><?php echo pcs_icon( $v[0], 24 ); // phpcs:ignore ?></span><h3><?php echo esc_html( $v[1] ); ?></h3><p><?php echo esc_html( $v[2] ); ?></p></div>
		<?php endforeach; ?>
	</div>
</section>

<section class="band-soft section stack">
	<div class="wrap section-head center rv"><span class="eyebrow">Our team</span><h2>Our Applicators at Work</h2><p>Real photos from our roof waterproofing projects. Hover to pause.</p></div>
	<div class="marqwrap"><div class="marq">
		<?php foreach ( array_merge( $pcs_team, $pcs_team ) as $k => $f ) : ?>
			<div class="zoom gal-item"<?php echo $k >= count( $pcs_team ) ? ' aria-hidden="true"' : ''; ?>><?php pcs_img( $f, array( 'alt' => $k >= count( $pcs_team ) ? '' : 'Paragon applicators at work on a roof waterproofing project', 'size' => 'pcs-card', 'sizes' => '320px' ) ); ?></div>
		<?php endforeach; ?>
	</div></div>
</section>

<section class="wrap section-sm center">
	<span class="eyebrow">Our clients</span>
	<h2>Trusted by Leading Organisations</h2>
	<?php pcs_part( 'clients', array( 'marquee' => true ) ); ?>
</section>

<?php
pcs_part(
	'cta-band',
	array(
		'h2'   => 'Work With a Roof Waterproofing Company That Cares',
		'text' => 'Send us photos of your roof on WhatsApp for a free estimate.',
	)
);
get_footer();
