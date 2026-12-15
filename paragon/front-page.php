<?php
/**
 * Homepage. Primary keyword: roof waterproofing services (Karachi).
 *
 * @package Paragon
 */

get_header();

$pcs_s     = pcs_services();
$pcs_svcs  = $pcs_s['services'];
$pcs_prods = pcs_data( 'pages' )['products'];

// Homepage service cards use these photos (one per service, no repeats).
$pcs_home_imgs = array(
	array( 'roof-waterproofing-membrane-applied-on-a-flat-roof-2.webp', 'Roof waterproofing membrane applied on a flat roof' ),
	array( 'white-heat-proofing-coating-on-a-roof-2.webp', 'White heat proofing coating on a roof' ),
	array( 'inside-of-a-water-tank-after-waterproofing.webp', 'Inside of a water tank after waterproofing' ),
	array( 'worker-sealing-roof-expansion-joints.webp', 'Worker sealing roof expansion joints' ),
	array( 'damp-wall-being-treated-for-seepage.webp', 'Damp wall being treated for seepage' ),
	array( 'worker-applying-chemical-leak-treatment-indoors.webp', 'Worker applying chemical leak treatment indoors' ),
	array( 'warehouse-roof-waterproofing.webp', 'Warehouse roof waterproofing' ),
	array( 'cracked-roof-that-needs-roof-crack-repair.webp', 'Cracked roof surface before repair' ),
	array( 'team-applying-roof-leakage-repair-coating.webp', 'Team applying roof leakage repair coating' ),
	array( 'basement-walls-coated-with-waterproofing.webp', 'Basement walls coated with waterproofing' ),
	array( 'swimming-pool-steps-after-leakage-repair.webp', 'Swimming pool steps after leakage repair' ),
	array( 'old-roof-layer-removed-during-roof-repair.webp', 'Old roof layer removed during roof repair' ),
	array( 'coated-metal-sheet-roof-on-a-commercial-building.webp', 'Coated metal sheet roof' ),
	array( 'bitumen-membrane-waterproofing-being-torched-onto-a-roof.webp', 'Bitumen membrane torched onto a roof' ),
);
$pcs_points = array(
	array( 'Stops leaks and seepage at the source', 'Protects the steel and concrete in your slab', '3-year warranty on the work' ),
	array( 'Cooler top-floor rooms', 'Lower cooling bills in summer', 'For RCC, G.I. and asbestos roofs' ),
	array( 'Stops water loss and seepage', 'Safe for drinking water', 'Smooth, easy-to-clean finish' ),
	array( 'Flexible, long-lasting seal', 'Stops leaks along joints', 'For roofs, parking decks and buildings' ),
	array( 'Dry walls that hold paint', 'Stops mould and bad smell', 'Inside or outside treatment' ),
	array( 'Less breakage and mess', 'Protects the ceiling below', 'Quick turnaround' ),
	array( 'Protects stock and machinery', 'Large areas finished quickly', 'Work planned around your operations' ),
	array( 'Stops small cracks becoming leaks', 'Strengthens the roof surface', 'Finished with a protective coat' ),
	array( 'Finds the real cause of the leak', 'Fast repair before the rains', '3-year warranty on the work' ),
	array( 'Keeps basements dry', 'Protects foundations', 'For homes and commercial buildings' ),
	array( 'Stops water loss', 'Protects the structure around the pool', 'Ready for tiles or paint' ),
	array( 'Catches problems early', 'Extends the life of your roof', 'Yearly or seasonal visits' ),
	array( 'Treats rust and stops leaks', 'Reflective coating keeps sheds cooler', 'For G.I. and metal sheets' ),
	array( 'Thick, tough waterproof layer', 'Handles foot traffic and ponding', 'Ideal for flat concrete roofs' ),
);
$pcs_slides = array(
	array( 'roof-waterproofing-coating-applied-on-a-karachi-rooftop.webp', 'Roof waterproofing coating applied on a Karachi rooftop at sunset', "Karachi's roof waterproofing company", 'Roof Waterproofing Services in Karachi', 'Leak-free roofs for homes, factories and warehouses. Free inspection.', 'Get a free quote on WhatsApp', 'roof waterproofing' ),
	array( 'roof-heat-proofing-coating-on-an-industrial-vaulted.webp', 'Roof heat proofing coating on an industrial vaulted roof', 'Cooler top floors', 'Roof Heat Proofing That Beats the Karachi Sun', 'Heat-reflective coatings for RCC, G.I. and asbestos roofs.', 'Ask about heat proofing', 'roof heat proofing' ),
	array( 'bitumen-membrane-being-torched-on-for-roof-leakage.webp', 'Bitumen membrane being torched on for roof leakage repair', 'Before the next monsoon', 'Roof Leakage Repair & Roof Repair Services', 'Bitumen membranes and crack repair that stop leaks at the source.', 'Send photos of your roof', 'roof leakage repair' ),
);
$pcs_why = array(
	array( 'star', 'About a decade of experience', 'Roof waterproofing and heat proofing since 2016.' ),
	array( 'drop', 'High-quality materials', 'Imported-grade chemicals and membranes.' ),
	array( 'list', 'Solutions for your roof', 'RCC, pre-cast, G.I. and asbestos roofs.' ),
	array( 'team', 'Professional team', 'Trained applicators, finished on time.' ),
	array( 'shield', 'Free inspection', 'We check the cause before we quote.' ),
	array( 'home', 'Everything in one place', 'Leaks, seepage and heat, one company.' ),
);
$pcs_reviews = array(
	array( 'Akbar Ali', 'AA', 'I am totally blown away by the high-quality service they provided!' ),
	array( 'Zainab Khan', 'ZK', 'They are true professionals and delivered what they promised. Hats off to them!' ),
	array( 'Ehsan Mustafa', 'EM', 'PCS are the experts of the chemical industry. It was a great experience handing my work to them. Keep it up!' ),
);
$pcs_guide = array(
	array( 'Why Karachi roofs need waterproofing', 'roof-waterproofing-coating-applied-on-a-karachi-rooftop.webp', 'Roof waterproofing on a Karachi rooftop in strong sun', 'Strong sun, salty sea air and heavy monsoon rain are hard on roofs. Slabs expand in the heat and open hairline cracks, then rainwater soaks through and shows up as damp patches, peeling paint and dripping ceilings.' ),
	array( 'Roof problems we fix', 'cracked-roof-that-needs-roof-crack-repair.webp', 'Cracked roof that needs roof crack repair', sprintf( 'We handle <a href="%1$s">roof leakage repair</a>, <a href="%2$s">roof crack repair</a>, ponding water, wall seepage, failed <a href="%3$s">expansion joints</a>, leaking tanks and hot top floors. Every job starts by finding where the water or heat really gets in.', esc_url( pcs_service_url( 8 ) ), esc_url( pcs_service_url( 7 ) ), esc_url( pcs_service_url( 3 ) ) ) ),
	array( 'Waterproofing and heat proofing treatments', 'bitumen-membrane-waterproofing-being-torched-onto-a-roof.webp', 'Bitumen membrane waterproofing being torched onto a roof', sprintf( 'We use torch-applied <a href="%1$s">bitumen membrane waterproofing</a>, acrylic and polyurethane coatings, cementitious coatings for tanks and basements, and joint sealants. Our <a href="%2$s">roof heat proofing</a> is a white reflective coat that keeps rooms cooler.', esc_url( pcs_service_url( 13 ) ), esc_url( pcs_service_url( 1 ) ) ) ),
	array( 'Roofs and buildings we work on', 'coated-metal-sheet-roof-on-a-commercial-building.webp', 'Coated metal sheet roof on a commercial building', sprintf( 'RCC and pre-cast slabs, G.I. and metal sheets, asbestos and tiled roofs. We work on homes, apartments, offices, banks, factories and <a href="%s">warehouse waterproofing</a> projects, plus pools, basements and water tanks.', esc_url( pcs_service_url( 6 ) ) ) ),
	array( 'Our roof repair process', 'paragon-applicator-coating-a-roof-during-roof-repair.webp', 'Paragon applicator coating a roof during roof repair', 'Free inspection and a clear explanation of the cause. Surface cleaning and repair of cracks, joints and drains. The right waterproofing or heat proofing system, a final check, and a 3-year warranty.' ),
	array( 'Areas we serve', 'finished-rooftop-waterproofing-coating.webp', 'Finished rooftop waterproofing project', 'Karachi is our home base, but we are not limited to any area. We take roof waterproofing projects in every city of Pakistan, including Lahore, Islamabad, Rawalpindi, Hyderabad, Multan, Faisalabad and Peshawar, and we also work outside Pakistan.' ),
);
$pcs_faqs = array(
	array( 'How much do roof waterproofing services cost in Karachi?', 'It depends on roof size, surface and the system used. Send photos on WhatsApp and we reply with a free estimate.' ),
	array( 'Is the roof inspection free?', 'Yes. We inspect your roof at no cost and recommend the right treatment.' ),
	array( 'What is the difference between roof waterproofing and roof heat proofing?', 'Waterproofing stops rain and seepage. Heat proofing reflects sunlight so the room below stays cooler. Many roofs need both.' ),
	array( 'Do you offer a warranty on roof leakage repair?', 'Yes. Our roof waterproofing work comes with a 3-year warranty against leaks caused by rain or sunlight.' ),
	array( 'Do you work outside Karachi?', 'Yes. Karachi is our home base, but we take roof waterproofing projects in every city of Pakistan and outside Pakistan too.' ),
);
$pcs_kses = array( 'a' => array( 'href' => array() ) );
?>

<section class="hero-slider" aria-label="<?php esc_attr_e( 'Highlights', 'paragon' ); ?>" data-slider>
	<?php foreach ( $pcs_slides as $k => $sl ) : ?>
		<div class="slide<?php echo 0 === $k ? ' is-on' : ''; ?>" aria-hidden="<?php echo 0 === $k ? 'false' : 'true'; ?>">
			<?php pcs_img( $sl[0], array( 'alt' => $sl[1], 'class' => 'slide-img', 'eager' => 0 === $k, 'size' => 'full', 'sizes' => '100vw' ) ); ?>
			<div class="slide-shade"></div>
			<div class="wrap slide-copy">
				<span class="pill"><?php echo esc_html( $sl[2] ); ?></span>
				<?php if ( 0 === $k ) : ?>
					<h1 class="slidetitle"><?php echo esc_html( $sl[3] ); ?></h1>
				<?php else : ?>
					<p class="slidetitle"><?php echo esc_html( $sl[3] ); ?></p>
				<?php endif; ?>
				<p class="slide-lead"><?php echo esc_html( $sl[4] ); ?></p>
				<a class="btn btn-wa btn-lg" href="<?php echo esc_url( pcs_wa( $sl[6] ) ); ?>" tabindex="<?php echo 0 === $k ? '0' : '-1'; ?>"><?php echo pcs_icon( 'wa', 22 ); // phpcs:ignore ?><?php echo esc_html( $sl[5] ); ?></a>
			</div>
		</div>
	<?php endforeach; ?>
	<div class="slider-dots">
		<?php foreach ( $pcs_slides as $k => $sl ) : ?>
			<button type="button" class="dot<?php echo 0 === $k ? ' is-on' : ''; ?>" aria-label="<?php echo esc_attr( 'Show slide ' . ( $k + 1 ) ); ?>" data-go="<?php echo (int) $k; ?>"></button>
		<?php endforeach; ?>
	</div>
	<button type="button" class="slider-arrow prev" aria-label="<?php esc_attr_e( 'Previous slide', 'paragon' ); ?>" data-prev><?php echo pcs_icon( 'left', 22 ); // phpcs:ignore ?></button>
	<button type="button" class="slider-arrow next" aria-label="<?php esc_attr_e( 'Next slide', 'paragon' ); ?>" data-next><?php echo pcs_icon( 'right', 22 ); // phpcs:ignore ?></button>
</section>

<section id="about" class="wrap section split">
	<div class="split-media rv">
		<div class="media-round"><?php pcs_img( 'paragon-team-applying-roof-waterproofing-coating-in-karachi.webp', array( 'class' => 'px' ) ); ?></div>
		<div class="badge-float bob"><span class="badge-big">10+ yrs</span><span>of roof waterproofing</span></div>
	</div>
	<div class="split-copy rv">
		<span class="eyebrow">About us</span>
		<h2>A Trusted Roof Waterproofing Company in Karachi</h2>
		<p>Paragon Chemical Services has protected homes, factories and warehouses from leaks and heat for about a decade. We work across Karachi and take projects all over Pakistan.</p>
		<?php pcs_part( 'stats' ); ?>
		<a class="link-arrow" href="<?php echo esc_url( pcs_page_url( 'about-us' ) ); ?>">More about us<?php echo pcs_icon( 'arrow', 16 ); // phpcs:ignore ?></a>
	</div>
</section>

<section class="band-navy" aria-labelledby="why">
	<div class="wrap section">
		<span class="eyebrow eyebrow-light rv">Why choose us</span>
		<h2 id="why" class="maxw">Why Choose Paragon Chemical Services for Roof Waterproofing</h2>
		<div class="grid-3 why-grid">
			<?php foreach ( $pcs_why as $w ) : ?>
				<div class="why-card rv lift"><span class="why-ico"><?php echo pcs_icon( $w[0], 24 ); // phpcs:ignore ?></span><h3><?php echo esc_html( $w[1] ); ?></h3><p><?php echo esc_html( $w[2] ); ?></p></div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section id="services" class="band-soft" aria-labelledby="svc">
	<div class="wrap section">
		<div class="section-head rv">
			<span class="eyebrow">Our services</span>
			<h2 id="svc">Waterproofing Services &amp; Roof Repair Services</h2>
			<p>14 specialist treatments for leaks, seepage and heat. Pick a service to see how it works.</p>
		</div>
		<div class="svc-carousel rv" data-carousel>
			<?php foreach ( $pcs_svcs as $k => $s ) : ?>
				<article class="svc-slide<?php echo 0 === $k ? ' is-on' : ''; ?>" data-slide>
					<div class="svc-slide-img zoom"><?php pcs_img( $pcs_home_imgs[ $k ][0], array( 'alt' => $pcs_home_imgs[ $k ][1] ) ); ?><span class="svc-num"><?php echo esc_html( str_pad( (string) ( $k + 1 ), 2, '0', STR_PAD_LEFT ) ); ?> / 14</span></div>
					<div class="svc-slide-copy">
						<span class="eyebrow"><?php echo esc_html( $s['cat'] ); ?></span>
						<h3><?php echo esc_html( $s['n'] ); ?></h3>
						<p><?php echo esc_html( $s['d'] ); ?></p>
						<ul class="ticks">
							<?php foreach ( $pcs_points[ $k ] as $b ) : ?>
								<li><?php echo pcs_icon( 'check', 18 ); // phpcs:ignore ?><?php echo esc_html( $b ); ?></li>
							<?php endforeach; ?>
						</ul>
						<div class="btn-row">
							<a class="btn btn-wa" href="<?php echo esc_url( pcs_wa( strtolower( $s['n'] ) ) ); ?>"><?php echo pcs_icon( 'wa', 18 ); // phpcs:ignore ?>Get a quote on WhatsApp</a>
							<a class="link-arrow" href="<?php echo esc_url( pcs_service_url( $k ) ); ?>">View service details<?php echo pcs_icon( 'arrow', 16 ); // phpcs:ignore ?></a>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
			<div class="carousel-nav">
				<button type="button" class="round-btn" aria-label="<?php esc_attr_e( 'Previous service', 'paragon' ); ?>" data-prev><?php echo pcs_icon( 'left', 20 ); // phpcs:ignore ?></button>
				<div class="progress"><div class="progress-bar" style="width:<?php echo esc_attr( round( 100 / 14, 1 ) ); ?>%"></div></div>
				<button type="button" class="round-btn" aria-label="<?php esc_attr_e( 'Next service', 'paragon' ); ?>" data-next><?php echo pcs_icon( 'right', 20 ); // phpcs:ignore ?></button>
			</div>
			<div class="strip">
				<?php foreach ( $pcs_svcs as $k => $s ) : ?>
					<button type="button" class="strip-item<?php echo 0 === $k ? ' is-on' : ''; ?>" data-go="<?php echo (int) $k; ?>" aria-label="<?php echo esc_attr( $s['n'] ); ?>"><?php pcs_img( $s['menu_img'], array( 'alt' => '', 'size' => 'pcs-thumb', 'sizes' => '120px' ) ); ?><span><?php echo esc_html( $s['n'] ); ?></span></button>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

<section id="projects" class="wrap section stack" aria-labelledby="proj">
	<div class="section-head center rv"><span class="eyebrow">Our projects</span><h2 id="proj">Roof Waterproofing &amp; Roof Repair Projects</h2><p>Drag the slider to see a Karachi roof before and after our treatment.</p></div>
	<?php pcs_part( 'before-after' ); ?>
	<div class="bento">
		<?php
		$pcs_bento = array(
			array( 'tile-roof-coated-with-waterproof-paint-in-karachi.webp', 'Tile roof coating' ),
			array( 'white-roof-heat-proofing-coating-on-a-rooftop.webp', 'Roof heat proofing' ),
			array( 'bitumen-membrane-roof-waterproofing-with-water-tank.webp', 'Bitumen membrane' ),
			array( 'finished-rooftop-waterproofing-coating.webp', 'Rooftop waterproofing' ),
			array( 'warehouse-roof-waterproofing-beside-shipping-containers.webp', 'Warehouse waterproofing' ),
		);
		foreach ( $pcs_bento as $b ) :
			?>
			<figure class="zoom rv"><?php pcs_img( $b[0] ); ?><figcaption class="cap"><?php echo esc_html( $b[1] ); ?></figcaption></figure>
		<?php endforeach; ?>
	</div>
	<a class="btn btn-outline center-self rv" href="<?php echo esc_url( pcs_page_url( 'projects' ) ); ?>">See the full project gallery<?php echo pcs_icon( 'arrow', 16 ); // phpcs:ignore ?></a>
</section>

<section class="band-line" aria-labelledby="clients">
	<div class="wrap section-sm center">
		<h2 id="clients">Our Clients</h2>
		<p>Organisations that trust Paragon with their roof waterproofing and repair work.</p>
		<?php pcs_part( 'clients' ); ?>
	</div>
</section>

<section class="wrap section stack" aria-labelledby="rev">
	<div class="section-head center rv"><span class="eyebrow">Testimonials</span><h2 id="rev">What Clients Say About Our Roof Repair Services</h2></div>
	<div class="grid-3">
		<?php foreach ( $pcs_reviews as $r ) : ?>
			<figure class="review rv lift">
				<span class="stars" aria-label="<?php esc_attr_e( '5 stars', 'paragon' ); ?>"><?php echo str_repeat( pcs_icon( 'star', 16 ), 5 ); // phpcs:ignore ?></span>
				<blockquote><?php echo esc_html( $r[2] ); ?></blockquote>
				<figcaption><span class="avatar"><?php echo esc_html( $r[1] ); ?></span><span><strong><?php echo esc_html( $r[0] ); ?></strong><span>Karachi</span></span></figcaption>
			</figure>
		<?php endforeach; ?>
	</div>
</section>

<?php
$pcs_posts = get_posts(
	array(
		'numberposts'      => 3,
		'post_status'      => 'publish',
		'suppress_filters' => false,
	)
);
if ( $pcs_posts ) :
	?>
	<section id="blog" class="band-soft" aria-labelledby="blogh">
		<div class="wrap section stack">
			<div class="section-head row rv"><div><span class="eyebrow">Blog</span><h2 id="blogh">Roof Waterproofing Tips &amp; Guides</h2></div><a class="link-arrow" href="<?php echo esc_url( pcs_page_url( 'blog' ) ); ?>">Read all articles<?php echo pcs_icon( 'arrow', 16 ); // phpcs:ignore ?></a></div>
			<div class="grid-3">
				<?php
				foreach ( $pcs_posts as $pcs_post ) :
					pcs_part( 'post-card', array( 'post' => $pcs_post ) );
				endforeach;
				?>
			</div>
		</div>
	</section>
<?php endif; ?>

<section id="products" class="band-navy" aria-labelledby="prod">
	<div class="wrap section stack">
		<div class="section-head rv"><span class="eyebrow eyebrow-light">Featured products</span><h2 id="prod">Waterproofing Products: Durovex &amp; Flexora</h2><p>Professional waterproofing products for contractors and homeowners. Pick a pack size and order on WhatsApp.</p></div>
		<div class="grid-2">
			<?php foreach ( $pcs_prods as $slug => $p ) : ?>
				<article class="prod-card rv" style="--accent:<?php echo esc_attr( $p['accent'] ); ?>" data-pack data-name="<?php echo esc_attr( $p['name'] ); ?>" data-wa="<?php echo esc_attr( pcs_wa_text() ); ?>">
					<div class="prod-media tilt"><div class="bob"><?php pcs_img( $p['imgs'][0]['file'], array( 'alt' => $p['imgs'][0]['alt'] ) ); ?></div><span class="net"><span>Net content</span><strong data-pack-label><?php echo esc_html( $p['default'] ); ?></strong></span></div>
					<div class="prod-copy">
						<span class="eyebrow eyebrow-light"><?php echo esc_html( $p['home_tag'] ); ?></span>
						<h3><?php echo esc_html( $p['name'] ); ?> <span><?php echo esc_html( $p['type'] ); ?></span></h3>
						<p><?php echo esc_html( $p['home'] ); ?></p>
						<ul class="ticks ticks-light">
							<?php foreach ( $p['home_ben'] as $b ) : ?>
								<li><?php echo pcs_icon( 'check', 18 ); // phpcs:ignore ?><?php echo esc_html( $b ); ?></li>
							<?php endforeach; ?>
						</ul>
						<div class="packs"><span>Pack size</span>
							<?php foreach ( $p['sizes'] as $z ) : ?>
								<button type="button" class="pack" aria-pressed="<?php echo $z === $p['default'] ? 'true' : 'false'; ?>" data-size="<?php echo esc_attr( $z ); ?>"><?php echo esc_html( $z ); ?></button>
							<?php endforeach; ?>
						</div>
						<div class="btn-row">
							<a class="btn btn-wa" data-pack-link href="<?php echo esc_url( pcs_wa_text( 'Hi Paragon, I would like to order ' . $p['name'] . ' ' . $p['default'] . '. Please share the price and delivery details.' ) ); ?>"><?php echo pcs_icon( 'wa', 18 ); // phpcs:ignore ?><span data-pack-text>Order <?php echo esc_html( $p['default'] ); ?> on WhatsApp</span></a>
							<a class="link-arrow light" href="<?php echo esc_url( pcs_page_url( 'products/' . $slug ) ); ?>">View product details<?php echo pcs_icon( 'arrow', 16 ); // phpcs:ignore ?></a>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section id="guide" class="wrap section stack" aria-labelledby="guideh">
	<div class="split">
		<div class="split-copy rv">
			<span class="eyebrow">Roof waterproofing guide</span>
			<h2 id="guideh">Roof Waterproofing Services in Karachi for Homes, Factories and Warehouses</h2>
			<p>A leaking roof does more than stain the ceiling. Water that gets into the slab rusts the steel inside the concrete, weakens the structure and brings damp and mould into the rooms below. Paragon Chemical Services is a roof waterproofing company in Karachi that has been sealing roofs, tanks and basements for more than 10 years.</p>
			<p>Our waterproofing services cover the whole building, from roof repair and heat proofing on top to seepage control in walls and leakage repair in bathrooms, pools and basements.</p>
		</div>
		<div class="split-media rv">
			<div class="media-round zoom"><?php pcs_img( 'bitumen-membrane-roof-waterproofing-with-water-tank.webp', array( 'alt' => 'Roof waterproofing services in Karachi with bitumen membrane and water tank' ) ); ?></div>
			<a class="btn btn-wa float-btn" href="<?php echo esc_url( pcs_wa( 'roof waterproofing' ) ); ?>"><?php echo pcs_icon( 'wa', 18 ); // phpcs:ignore ?>Ask a roof expert on WhatsApp</a>
		</div>
	</div>
	<div class="tabs rv" data-tabs>
		<div class="tab-list" role="tablist" aria-label="<?php esc_attr_e( 'Roof waterproofing guide', 'paragon' ); ?>">
			<?php foreach ( $pcs_guide as $k => $g ) : ?>
				<button type="button" role="tab" id="gt<?php echo (int) $k; ?>" aria-controls="gp<?php echo (int) $k; ?>" aria-selected="<?php echo 0 === $k ? 'true' : 'false'; ?>" class="tab lift"><span class="tab-dot"></span><?php echo esc_html( $g[0] ); ?></button>
			<?php endforeach; ?>
		</div>
		<?php foreach ( $pcs_guide as $k => $g ) : ?>
			<article class="tab-panel slidein" role="tabpanel" id="gp<?php echo (int) $k; ?>" aria-labelledby="gt<?php echo (int) $k; ?>"<?php echo 0 === $k ? '' : ' hidden'; ?>>
				<div class="zoom tab-img"><?php pcs_img( $g[1], array( 'alt' => $g[2] ) ); ?></div>
				<div><h3><?php echo esc_html( $g[0] ); ?></h3><p><?php echo wp_kses( $g[3], $pcs_kses ); ?></p></div>
			</article>
		<?php endforeach; ?>
	</div>
</section>

<section id="faq" class="band-soft" aria-labelledby="faqh">
	<div class="wrap section narrow">
		<div class="section-head center rv"><span class="eyebrow">FAQs</span><h2 id="faqh">Roof Waterproofing FAQs</h2></div>
		<?php pcs_part( 'faq-list', array( 'faqs' => $pcs_faqs ) ); ?>
	</div>
</section>

<?php
pcs_part( 'cta-band' );
get_footer();
