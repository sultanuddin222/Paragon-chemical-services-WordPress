<?php
/**
 * Template Name: Ad landing page
 *
 * Standalone page for Google Ads traffic: logo and call buttons on top, no site
 * menu, a small footer. Content comes from data/landing.json by page slug
 * (see inc/landing.php). Two layouts, v1 and v2, match the two old landing pages.
 *
 * @package Paragon
 */

$pcs_rec = pcs_landing_record();
if ( ! $pcs_rec ) {
	// Not one of the known landing pages: show the page's own content.
	get_header();
	while ( have_posts() ) :
		the_post();
		?>
		<section class="wrap section narrow prose"><h1><?php the_title(); ?></h1><?php the_content(); ?></section>
		<?php
	endwhile;
	get_footer();
	return;
}

$pcs_tel1 = pcs_tel( pcs_opt( 'phone1' ) );
$pcs_tel2 = pcs_tel( pcs_opt( 'phone2' ) );
$pcs_wa   = pcs_wa( 'roof waterproofing' );
$pcs_v2   = 'v2' === $pcs_rec['layout'];

/**
 * Call and WhatsApp buttons.
 *
 * @param string $label Main button label.
 * @param string $extra Extra class on the row.
 */
$pcs_cta = function ( $label, $extra = '' ) use ( $pcs_tel1, $pcs_wa ) {
	?>
	<div class="btn-row <?php echo esc_attr( $extra ); ?>">
		<a class="btn btn-blue btn-lg" href="<?php echo esc_url( $pcs_tel1 ); ?>"><?php echo pcs_icon( 'phone', 20 ); // phpcs:ignore ?><?php echo esc_html( $label ); ?></a>
		<a class="btn btn-wa btn-lg" href="<?php echo esc_url( $pcs_wa ); ?>"><?php echo pcs_icon( 'wa', 22 ); // phpcs:ignore ?>WhatsApp us</a>
	</div>
	<?php
};

/**
 * "Contact Us Today" card with both numbers.
 *
 * @param string $heading Card heading.
 */
$pcs_contact_card = function ( $heading ) use ( $pcs_tel1, $pcs_tel2, $pcs_wa ) {
	?>
	<div class="lp-contact">
		<span class="lp-contact-h"><?php echo esc_html( $heading ); ?></span>
		<a class="lp-num" href="<?php echo esc_url( $pcs_tel1 ); ?>"><?php echo pcs_icon( 'phone', 20 ); // phpcs:ignore ?><?php echo esc_html( pcs_opt( 'phone1' ) ); ?></a>
		<a class="lp-num" href="<?php echo esc_url( $pcs_tel2 ); ?>"><?php echo pcs_icon( 'phone', 20 ); // phpcs:ignore ?><?php echo esc_html( pcs_opt( 'phone2' ) ); ?></a>
		<a class="lp-num is-wa" href="<?php echo esc_url( $pcs_wa ); ?>"><?php echo pcs_icon( 'wa', 20 ); // phpcs:ignore ?>WhatsApp <?php echo esc_html( pcs_opt( 'whatsapp_show' ) ); ?></a>
	</div>
	<?php
};

/**
 * Photo grid that opens in the lightbox.
 *
 * @param array $items Gallery items.
 */
$pcs_gallery = function ( $items ) {
	?>
	<div class="masonry lp-gallery" data-lightbox>
		<?php foreach ( $items as $g ) : ?>
			<button type="button" class="mas-item zoom" data-full="<?php echo esc_url( pcs_landing_img_url( $g['src'], 'large' ) ); ?>" data-caption="<?php echo esc_attr( $g['alt'] ); ?>" aria-label="<?php echo esc_attr( 'Enlarge: ' . $g['alt'] ); ?>">
				<?php pcs_landing_img( $g['src'], $g['alt'], array( 'size' => 'pcs-card', 'sizes' => '(max-width: 820px) 50vw, 33vw' ) ); ?>
			</button>
		<?php endforeach; ?>
	</div>
	<?php
};

/**
 * Client logo grid.
 *
 * @param array $c Clients block.
 */
$pcs_clients = function ( $c ) {
	?>
	<section class="wrap section-sm center" aria-labelledby="lp-clients">
		<h2 id="lp-clients"><?php echo esc_html( $c['h2'] ); ?></h2>
		<div class="logos-grid lp-logos">
			<?php foreach ( $c['items'] as $l ) : ?>
				<div class="logo-tile"><?php pcs_landing_img( $l['src'], $l['alt'], array( 'size' => 'medium', 'sizes' => '160px' ) ); ?></div>
			<?php endforeach; ?>
		</div>
	</section>
	<?php
};
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#021149">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'lp' ); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main"><?php esc_html_e( 'Skip to content', 'paragon' ); ?></a>
<header class="site-header lp-header">
	<div class="wrap header-row">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Paragon Chemical Services home', 'paragon' ); ?>">
			<?php pcs_img( 'paragon-chemical-services-logo.png', array( 'alt' => 'Paragon Chemical Services logo', 'eager' => true, 'size' => 'medium', 'sizes' => '160px' ) ); ?>
		</a>
		<div class="lp-head-cta">
			<a class="btn btn-blue btn-sm" href="<?php echo esc_url( $pcs_tel1 ); ?>"><?php echo pcs_icon( 'phone', 18 ); // phpcs:ignore ?><span><?php echo esc_html( pcs_opt( 'phone1' ) ); ?></span></a>
			<a class="btn btn-wa btn-sm" href="<?php echo esc_url( $pcs_wa ); ?>"><?php echo pcs_icon( 'wa', 18 ); // phpcs:ignore ?><span>WhatsApp</span></a>
		</div>
	</div>
</header>
<main id="main">

<?php $h = $pcs_rec['hero']; ?>
<section class="page-hero lp-hero">
	<?php pcs_landing_img( $h['img'], '', array( 'class' => 'hero-bg', 'size' => 'full', 'sizes' => '100vw', 'eager' => true ) ); ?>
	<div class="wrap page-hero-in has-side">
		<div class="page-hero-main">
			<?php if ( ! empty( $h['eyebrow'] ) ) : ?>
				<span class="eyebrow eyebrow-light"><?php echo esc_html( $h['eyebrow'] ); ?></span>
			<?php endif; ?>
			<h1 class="h1"><?php echo esc_html( $h['h1'] ); ?></h1>
			<p class="hero-lead"><?php echo esc_html( $h['lead'] ); ?></p>
			<?php if ( ! empty( $h['ticks'] ) ) : ?>
				<ul class="ticks ticks-light">
					<?php foreach ( $h['ticks'] as $t ) : ?>
						<li><?php echo pcs_icon( 'check', 18 ); // phpcs:ignore ?><?php echo esc_html( $t ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<?php if ( $pcs_v2 ) : ?>
				<div class="btn-row">
					<a class="btn btn-ghost btn-lg" href="#projects"><?php esc_html_e( 'View Projects', 'paragon' ); ?></a>
					<a class="btn btn-blue btn-lg" href="<?php echo esc_url( $pcs_tel1 ); ?>"><?php echo pcs_icon( 'phone', 20 ); // phpcs:ignore ?><?php esc_html_e( 'Call us Now', 'paragon' ); ?></a>
				</div>
			<?php else : ?>
				<?php $pcs_cta( 'Free Estimation' ); ?>
			<?php endif; ?>
		</div>
		<?php
		if ( $pcs_v2 ) {
			echo '<figure class="lp-hero-photo">';
			pcs_landing_img( $h['img'], $h['img_alt'], array( 'size' => 'large', 'sizes' => '(max-width: 820px) 100vw, 40vw', 'eager' => true ) );
			echo '</figure>';
		} else {
			$pcs_contact_card( $h['side_h'] );
		}
		?>
	</div>
</section>

<?php if ( $pcs_v2 ) : ?>
	<section class="wrap section-sm" aria-label="<?php esc_attr_e( 'Why choose us', 'paragon' ); ?>">
		<div class="grid-3 lp-features">
			<?php foreach ( $pcs_rec['features'] as $f ) : ?>
				<div class="value-card lp-card">
					<span class="why-ico"><?php echo pcs_icon( $f[0], 24 ); // phpcs:ignore ?></span>
					<h3><?php echo esc_html( $f[1] ); ?></h3>
					<p><?php echo esc_html( $f[2] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</section>
<?php else : ?>
	<section class="band-navy section" aria-labelledby="lp-why">
		<div class="wrap">
			<h2 id="lp-why" class="center"><?php echo esc_html( $pcs_rec['why']['h2'] ); ?></h2>
			<div class="grid-3 why-grid">
				<?php foreach ( $pcs_rec['why']['items'] as $f ) : ?>
					<div class="why-card">
						<span class="why-ico"><?php echo pcs_icon( $f[0], 24 ); // phpcs:ignore ?></span>
						<h3><?php echo esc_html( $f[1] ); ?></h3>
						<p><?php echo esc_html( $f[2] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php $e = $pcs_rec['estimate']; ?>
<section class="band-soft section-sm" aria-labelledby="lp-est">
	<div class="wrap narrow center">
		<h2 id="lp-est"><?php echo esc_html( $e['h2'] ); ?></h2>
		<p class="lp-sub"><?php echo esc_html( $e['text'] ); ?></p>
		<?php $pcs_cta( $e['btn'], 'center' ); ?>
	</div>
</section>

<?php if ( $pcs_v2 ) : ?>
	<?php $s = $pcs_rec['steps']; ?>
	<section class="wrap section" aria-labelledby="lp-steps">
		<div class="center">
			<span class="eyebrow"><?php echo esc_html( $s['eyebrow'] ); ?></span>
			<h2 id="lp-steps"><?php echo esc_html( $s['h2'] ); ?></h2>
		</div>
		<ol class="grid-4 lp-steps">
			<?php foreach ( $s['items'] as $i => $st ) : ?>
				<li class="lp-card">
					<span class="lp-step-n"><?php echo esc_html( $i + 1 ); ?></span>
					<h3><?php echo esc_html( $st[0] ); ?></h3>
					<p><?php echo esc_html( $st[1] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</section>
<?php else : ?>
	<?php $im = $pcs_rec['importance']; ?>
	<section class="wrap section" aria-labelledby="lp-imp">
		<h2 id="lp-imp" class="center"><?php echo esc_html( $im['h2'] ); ?></h2>
		<div class="grid-3 lp-benefits">
			<?php foreach ( $im['items'] as $f ) : ?>
				<div class="lp-card">
					<span class="why-ico"><?php echo pcs_icon( $f[0], 24 ); // phpcs:ignore ?></span>
					<h3><?php echo esc_html( $f[1] ); ?></h3>
					<p><?php echo esc_html( $f[2] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>

<?php $g = $pcs_rec['gallery']; ?>
<section id="projects" class="band-soft section" aria-labelledby="lp-gal">
	<div class="wrap">
		<div class="center lp-gal-head">
			<h2 id="lp-gal"><?php echo esc_html( $g['h2'] ); ?></h2>
			<?php if ( ! empty( $g['text'] ) ) : ?>
				<p class="lp-sub"><?php echo esc_html( $g['text'] ); ?></p>
			<?php endif; ?>
		</div>
		<?php $pcs_gallery( $g['items'] ); ?>
		<?php if ( ! empty( $g['btn'] ) ) : ?>
			<div class="btn-row center"><a class="btn btn-outline" href="<?php echo esc_url( pcs_page_url( 'projects' ) ); ?>"><?php echo esc_html( $g['btn'] ); ?></a></div>
		<?php endif; ?>
	</div>
</section>

<?php if ( $pcs_v2 ) : ?>
	<?php $pcs_clients( $pcs_rec['clients'] ); ?>
<?php endif; ?>

<?php $p = $pcs_rec['protect']; ?>
<section class="cta-band" aria-labelledby="lp-protect">
	<?php pcs_img( 'paragon-applicator-coating-a-roof-during-roof-repair.webp', array( 'alt' => '', 'class' => 'cta-bg', 'size' => 'full', 'sizes' => '100vw' ) ); ?>
	<div class="wrap cta-in">
		<h2 id="lp-protect"><?php echo esc_html( $p['h2'] ); ?></h2>
		<p><?php echo esc_html( $p['text'] ); ?></p>
		<?php $pcs_cta( $p['btn'], 'center' ); ?>
	</div>
</section>

<?php if ( ! $pcs_v2 ) : ?>
	<?php $r = $pcs_rec['reviews']; ?>
	<section class="wrap section" aria-labelledby="lp-rev">
		<h2 id="lp-rev" class="center"><?php echo esc_html( $r['h2'] ); ?></h2>
		<div class="grid-2 lp-reviews">
			<?php foreach ( $r['items'] as $rv ) : ?>
				<figure class="review">
					<blockquote><?php echo esc_html( $rv[2] ); ?></blockquote>
					<figcaption>
						<span class="avatar lp-initial" aria-hidden="true"><?php echo esc_html( substr( $rv[0], 0, 1 ) ); ?></span>
						<span><strong><?php echo esc_html( $rv[0] ); ?></strong><?php echo esc_html( $rv[1] ); ?></span>
					</figcaption>
				</figure>
			<?php endforeach; ?>
		</div>
	</section>
	<?php $pcs_clients( $pcs_rec['clients'] ); ?>
<?php endif; ?>

<?php $c = $pcs_rec['closing']; ?>
<section class="band-navy section" aria-labelledby="lp-close">
	<div class="wrap split lp-close">
		<div>
			<h2 id="lp-close"><?php echo esc_html( $c['h2'] ); ?></h2>
			<p><?php echo esc_html( $c['text'] ); ?></p>
		</div>
		<?php $pcs_contact_card( $c['side_h'] ); ?>
	</div>
</section>

<div class="lightbox" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Project photo', 'paragon' ); ?>" hidden>
	<button type="button" class="lb-close" aria-label="<?php esc_attr_e( 'Close', 'paragon' ); ?>"><?php echo pcs_icon( 'close', 24 ); // phpcs:ignore ?></button>
	<button type="button" class="lb-prev" aria-label="<?php esc_attr_e( 'Previous photo', 'paragon' ); ?>"><?php echo pcs_icon( 'left', 28 ); // phpcs:ignore ?></button>
	<figure><img src="" alt=""><figcaption></figcaption></figure>
	<button type="button" class="lb-next" aria-label="<?php esc_attr_e( 'Next photo', 'paragon' ); ?>"><?php echo pcs_icon( 'right', 28 ); // phpcs:ignore ?></button>
</div>
</main>

<footer class="site-footer lp-footer">
	<div class="wrap footer-grid">
		<div class="footer-brand">
			<div class="footer-logo"><?php pcs_img( 'paragon-chemical-services-logo.png', array( 'alt' => 'Paragon Chemical Services', 'size' => 'medium', 'sizes' => '160px' ) ); ?></div>
			<p><?php esc_html_e( 'Your trusted partner in waterproofing and heat proofing. Our experienced team protects homes and businesses from water damage.', 'paragon' ); ?></p>
		</div>
		<address class="footer-col">
			<span class="footer-h"><?php esc_html_e( 'Office', 'paragon' ); ?></span>
			<span><?php echo esc_html( pcs_opt( 'address' ) ); ?></span>
		</address>
		<div class="footer-col">
			<span class="footer-h"><?php esc_html_e( 'Contact', 'paragon' ); ?></span>
			<a href="<?php echo esc_url( $pcs_tel1 ); ?>"><?php echo esc_html( pcs_opt( 'phone1' ) ); ?></a>
			<a href="<?php echo esc_url( $pcs_tel2 ); ?>"><?php echo esc_html( pcs_opt( 'phone2' ) ); ?></a>
			<a href="mailto:<?php echo esc_attr( pcs_opt( 'email' ) ); ?>"><?php echo esc_html( pcs_opt( 'email' ) ); ?></a>
			<a class="social" href="<?php echo esc_url( pcs_opt( 'facebook' ) ); ?>" aria-label="<?php esc_attr_e( 'Paragon Chemical Services on Facebook', 'paragon' ); ?>" rel="noopener"><?php echo pcs_icon( 'fb', 20 ); // phpcs:ignore ?></a>
		</div>
		<nav class="footer-col" aria-label="<?php esc_attr_e( 'Site', 'paragon' ); ?>">
			<span class="footer-h"><?php esc_html_e( 'Paragon', 'paragon' ); ?></span>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'paragon' ); ?></a>
			<a href="<?php echo esc_url( pcs_page_url( 'services' ) ); ?>"><?php esc_html_e( 'Our Services', 'paragon' ); ?></a>
			<a href="<?php echo esc_url( pcs_page_url( 'about-us' ) ); ?>"><?php esc_html_e( 'About', 'paragon' ); ?></a>
			<a href="<?php echo esc_url( pcs_page_url( 'blog' ) ); ?>"><?php esc_html_e( 'Blog', 'paragon' ); ?></a>
		</nav>
	</div>
	<div class="wrap footer-base">
		<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Paragon Chemical Services</span>
	</div>
</footer>
<a class="wa-float pulse" href="<?php echo esc_url( $pcs_wa ); ?>" aria-label="<?php esc_attr_e( 'Chat on WhatsApp', 'paragon' ); ?>"><?php echo pcs_icon( 'wa', 30 ); // phpcs:ignore ?></a>
<?php wp_footer(); ?>
</body>
</html>
