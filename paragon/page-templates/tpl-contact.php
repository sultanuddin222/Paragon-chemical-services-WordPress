<?php
/**
 * Template Name: Contact us
 *
 * Primary keyword: roof specialist. No forms: WhatsApp, phone and email only.
 *
 * @package Paragon
 */

get_header();
$pcs_wa = pcs_wa( 'a roof specialist to check my roof' );
pcs_part(
	'page-hero',
	array(
		'img'      => 'paragon-applicators-at-work-on-a-roof-waterproofing.webp',
		'img_alt'  => 'Paragon applicators coating a large roof',
		'crumbs'   => array( array( 'Home', home_url( '/' ) ), array( 'Contact us', '' ) ),
		'eyebrow'  => 'Contact us',
		'h1'       => 'Talk to a Roof Specialist Today',
		'lead'     => 'No forms to fill. Message us on WhatsApp, call, or email, and a roof specialist will get back to you.',
		'wa'       => $pcs_wa,
		'wa_label' => 'WhatsApp a roof specialist',
	)
);
$pcs_cards = array(
	array( 'wa', 'WhatsApp', pcs_opt( 'phone1' ), 'Fastest reply. Send photos of the problem.', $pcs_wa, 'Chat now', true ),
	array( 'phone', 'Call us', pcs_opt( 'phone1' ), 'Talk to a roof specialist right away.', pcs_tel( pcs_opt( 'phone1' ) ), 'Call now', false ),
	array( 'phone', 'Second line', pcs_opt( 'phone2' ), 'If the first line is busy.', pcs_tel( pcs_opt( 'phone2' ) ), 'Call now', false ),
	array( 'mail', 'Email', pcs_opt( 'email' ), 'For tenders, drawings and company quotes.', 'mailto:' . pcs_opt( 'email' ), 'Send email', false ),
);
?>
<section class="wrap section">
	<div class="grid-4 contact-cards">
		<?php foreach ( $pcs_cards as $c ) : ?>
			<div class="contact-card lift rv<?php echo $c[6] ? ' is-wa' : ''; ?>">
				<span class="why-ico"><?php echo pcs_icon( $c[0], 24 ); // phpcs:ignore ?></span>
				<span class="eyebrow"><?php echo esc_html( $c[1] ); ?></span>
				<strong class="contact-v"><?php echo esc_html( $c[2] ); ?></strong>
				<span><?php echo esc_html( $c[3] ); ?></span>
				<div class="btn-row">
					<a class="btn <?php echo $c[6] ? 'btn-wa' : 'btn-blue'; ?> btn-sm" href="<?php echo esc_url( $c[4], array( 'https', 'tel', 'mailto' ) ); ?>"><?php echo esc_html( $c[5] ); ?></a>
					<button type="button" class="btn btn-outline btn-sm" data-copy="<?php echo esc_attr( $c[2] ); ?>"><?php echo pcs_icon( 'copy', 16 ); // phpcs:ignore ?><span>Copy</span></button>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>

<section class="band-soft">
	<div class="wrap section split">
		<div class="split-copy rv">
			<span class="eyebrow">Visit our office</span>
			<h2>Our Karachi Office, Serving All of Pakistan</h2>
			<address class="addr"><?php echo pcs_icon( 'pin', 20 ); // phpcs:ignore ?><span><?php echo esc_html( pcs_opt( 'address' ) ); ?></span></address>
			<ul class="ticks">
				<li><?php echo pcs_icon( 'check', 18 ); // phpcs:ignore ?>Emergency leak service, 24/7 on WhatsApp</li>
				<li><?php echo pcs_icon( 'check', 18 ); // phpcs:ignore ?>Site visits in every city of Pakistan</li>
				<li><?php echo pcs_icon( 'check', 18 ); // phpcs:ignore ?>Projects abroad on request</li>
			</ul>
			<div class="btn-row">
				<a class="btn btn-blue" href="<?php echo esc_url( pcs_opt( 'maps' ) ); ?>" rel="noopener"><?php echo pcs_icon( 'pin', 18 ); // phpcs:ignore ?>Get directions</a>
				<a class="btn btn-outline" href="<?php echo esc_url( pcs_opt( 'facebook' ) ); ?>" rel="noopener"><?php echo pcs_icon( 'fb', 18 ); // phpcs:ignore ?>Facebook</a>
			</div>
		</div>
		<div class="split-media rv">
			<div class="map-embed">
				<iframe title="<?php esc_attr_e( 'Paragon Chemical Services office on Google Maps', 'paragon' ); ?>" src="https://maps.google.com/maps?q=<?php echo rawurlencode( 'AL HAQ Pride, Saba Akhtar Road, Gulshan-e-Iqbal, Karachi' ); ?>&amp;z=15&amp;output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
			</div>
		</div>
	</div>
</section>

<section class="wrap section stack">
	<div class="section-head center rv"><span class="eyebrow">Get a faster quote</span><h2>What to Send on WhatsApp</h2><p>Send these four things and we can usually quote without a first visit.</p></div>
	<ol class="howto grid-4">
		<li class="rv"><span class="num">01</span><strong>Photos</strong><span>A few clear photos of the roof, wall or tank, plus the damp patch inside.</span></li>
		<li class="rv"><span class="num">02</span><strong>Location</strong><span>Your area and city, so we can plan a visit.</span></li>
		<li class="rv"><span class="num">03</span><strong>Size</strong><span>Rough roof size in square feet, if you know it.</span></li>
		<li class="rv"><span class="num">04</span><strong>Problem</strong><span>When it leaks or heats up most, and since how long.</span></li>
	</ol>
	<a class="btn btn-wa btn-lg center-self" href="<?php echo esc_url( $pcs_wa ); ?>"><?php echo pcs_icon( 'wa', 20 ); // phpcs:ignore ?>Start the chat</a>
</section>

<?php
pcs_part(
	'cta-band',
	array(
		'h2'   => 'Leak or Heat Problem? Talk to a Roof Specialist',
		'text' => 'Message us now. Most enquiries get a reply within the hour.',
		'wa'   => $pcs_wa,
	)
);
get_footer();
