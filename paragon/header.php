<?php
/**
 * Site header: logo, desktop nav with Services mega menu, mobile accordion menu.
 *
 * @package Paragon
 */

$pcs_data  = pcs_services();
$pcs_svcs  = $pcs_data['services'];
$pcs_index = array();
foreach ( $pcs_svcs as $i => $s ) {
	$pcs_index[ $s['n'] ] = $i;
}
$pcs_nav = array(
	array( 'Home', home_url( '/' ), is_front_page() ),
	array( 'About', pcs_page_url( 'about-us' ), is_page( 'about-us' ) ),
	array( 'Services', pcs_page_url( 'services' ), false ),
	array( 'Projects', pcs_page_url( 'projects' ), is_page( 'projects' ) ),
	array( 'Products', pcs_page_url( 'products' ), is_page( 'products' ) || ( is_page() && pcs_product_for_page() ) ),
	array( 'Blog', pcs_page_url( 'blog' ), is_home() || is_singular( 'post' ) || is_category() ),
	array( 'FAQs', pcs_page_url( 'faqs' ), is_page( 'faqs' ) ),
	array( 'Contact', pcs_page_url( 'contact-us' ), is_page( 'contact-us' ) ),
);
$pcs_cur_page    = is_page() ? pcs_current_service_page() : null;
$pcs_cur_si      = $pcs_cur_page ? (int) $pcs_cur_page['si'] : -1;
$pcs_cur_url     = $pcs_cur_page ? $pcs_cur_page['url'] : '';
$pcs_in_services = is_page( 'services' ) || $pcs_cur_page;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#021149">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main"><?php esc_html_e( 'Skip to content', 'paragon' ); ?></a>
<header class="site-header">
	<div class="wrap header-row">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Paragon Chemical Services home', 'paragon' ); ?>">
			<?php pcs_img( 'paragon-chemical-services-logo.png', array( 'alt' => 'Paragon Chemical Services logo', 'eager' => true, 'size' => 'medium', 'sizes' => '160px' ) ); ?>
		</a>
		<nav class="main-nav" aria-label="<?php esc_attr_e( 'Main', 'paragon' ); ?>">
			<?php foreach ( $pcs_nav as $item ) : ?>
				<?php if ( 'Services' === $item[0] ) : ?>
					<div class="mm">
						<a class="navl mmbtn<?php echo $pcs_in_services ? ' on' : ''; ?>" href="<?php echo esc_url( $item[1] ); ?>" aria-haspopup="true">Services<?php echo pcs_icon( 'down', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
						<div class="mmp" role="region" aria-label="<?php esc_attr_e( 'Our services', 'paragon' ); ?>">
							<div class="wrap mm-grid">
								<?php foreach ( $pcs_data['groups'] as $label => $names ) : ?>
									<div class="mm-col">
										<span class="mm-label"><?php echo esc_html( $label ); ?></span>
										<?php
										foreach ( $names as $name ) :
											$si   = $pcs_index[ $name ];
											$s    = $pcs_svcs[ $si ];
											$subs = array();
											foreach ( $pcs_data['pages'] as $p ) {
												if ( (int) $p['si'] === $si && $p['v'] >= 0 ) {
													$subs[] = $p['n'];
												}
											}
											?>
											<a href="<?php echo esc_url( pcs_service_url( $si ) ); ?>" class="mmi<?php echo $si === $pcs_cur_si ? ' is-on' : ''; ?>"<?php echo $si === $pcs_cur_si ? ' aria-current="true"' : ''; ?>>
												<?php pcs_img( $s['menu_img'], array( 'alt' => '', 'size' => 'pcs-thumb', 'sizes' => '52px' ) ); ?>
												<span class="mmi-t"><span class="mmi-n"><?php echo esc_html( $s['n'] ); ?></span><span class="mmv"><?php echo esc_html( implode( ' · ', array_slice( $subs, 0, 3 ) ) . ( count( $subs ) > 3 ? ' +' . ( count( $subs ) - 3 ) : '' ) ); ?></span></span>
											</a>
										<?php endforeach; ?>
										<?php if ( 'Commercial' === $label ) : ?>
											<div class="mm-promo">
												<strong><?php esc_html_e( 'Not sure which service you need?', 'paragon' ); ?></strong>
												<span><?php esc_html_e( 'Send photos on WhatsApp. A roof specialist replies with the right fix.', 'paragon' ); ?></span>
												<a class="btn btn-wa btn-sm" href="<?php echo esc_url( pcs_wa( 'help choosing a service' ) ); ?>"><?php echo pcs_icon( 'wa', 18 ); // phpcs:ignore ?>WhatsApp us</a>
											</div>
										<?php endif; ?>
									</div>
								<?php endforeach; ?>
							</div>
							<div class="wrap mm-foot"><a href="<?php echo esc_url( pcs_page_url( 'services' ) ); ?>"><?php esc_html_e( 'See all 14 services and 56 specialist treatments', 'paragon' ); ?><?php echo pcs_icon( 'arrow', 16 ); // phpcs:ignore ?></a></div>
						</div>
					</div>
				<?php else : ?>
					<a class="navl<?php echo $item[2] ? ' on' : ''; ?>" href="<?php echo esc_url( $item[1] ); ?>"<?php echo $item[2] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $item[0] ); ?></a>
				<?php endif; ?>
			<?php endforeach; ?>
		</nav>
		<a class="btn btn-wa header-cta" href="<?php echo esc_url( pcs_wa( 'roof waterproofing' ) ); ?>"><?php echo pcs_icon( 'wa', 18 ); // phpcs:ignore ?><span>Free quote</span></a>
		<button type="button" class="menu-btn" aria-expanded="false" aria-controls="mobile-menu" aria-label="<?php esc_attr_e( 'Open menu', 'paragon' ); ?>"><?php echo pcs_icon( 'menu', 26 ); // phpcs:ignore ?></button>
	</div>
	<nav id="mobile-menu" class="mobp" aria-label="<?php esc_attr_e( 'Mobile', 'paragon' ); ?>" hidden>
		<?php foreach ( $pcs_nav as $item ) : ?>
			<?php if ( 'Services' === $item[0] ) : ?>
				<details<?php echo $pcs_in_services ? ' open' : ''; ?>>
					<summary>Services<?php echo pcs_icon( 'down', 18 ); // phpcs:ignore ?></summary>
					<div class="mob-sub">
						<a href="<?php echo esc_url( $item[1] ); ?>"><?php esc_html_e( 'All services', 'paragon' ); ?></a>
						<?php foreach ( $pcs_svcs as $si => $s ) : ?>
							<details<?php echo $si === $pcs_cur_si ? ' open' : ''; ?>>
								<summary<?php echo $si === $pcs_cur_si ? ' class="is-on"' : ''; ?>><?php echo esc_html( $s['n'] ); ?><?php echo pcs_icon( 'down', 16 ); // phpcs:ignore ?></summary>
								<div class="mob-sub2">
									<a href="<?php echo esc_url( pcs_service_url( $si ) ); ?>"><?php echo esc_html( $s['n'] ); ?></a>
									<?php foreach ( $pcs_data['pages'] as $p ) : ?>
										<?php if ( (int) $p['si'] === $si && $p['v'] >= 0 ) : ?>
											<a href="<?php echo esc_url( pcs_url( $p['url'] ) ); ?>"<?php echo $p['url'] === $pcs_cur_url ? ' class="is-on" aria-current="page"' : ''; ?>><?php echo esc_html( $p['n'] ); ?></a>
										<?php endif; ?>
									<?php endforeach; ?>
								</div>
							</details>
						<?php endforeach; ?>
					</div>
				</details>
			<?php else : ?>
				<a href="<?php echo esc_url( $item[1] ); ?>"><?php echo esc_html( $item[0] ); ?></a>
			<?php endif; ?>
		<?php endforeach; ?>
		<a class="btn btn-wa" href="<?php echo esc_url( pcs_wa( 'roof waterproofing' ) ); ?>"><?php echo pcs_icon( 'wa', 20 ); // phpcs:ignore ?>WhatsApp <?php echo esc_html( pcs_opt( 'whatsapp_show' ) ); ?></a>
	</nav>
</header>
<main id="main">
