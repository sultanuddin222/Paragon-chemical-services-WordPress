<?php
/**
 * Site footer and floating WhatsApp button.
 *
 * @package Paragon
 */

$pcs_footer_services = array( 0, 1, 8, 2, 5, 4, 9, 3, 6, 13 );
$pcs_svcs            = pcs_services()['services'];
?>
</main>
<footer class="site-footer">
	<div class="wrap footer-grid">
		<div class="footer-brand">
			<div class="footer-logo"><?php pcs_img( 'paragon-chemical-services-logo.png', array( 'alt' => 'Paragon Chemical Services', 'size' => 'medium', 'sizes' => '160px' ) ); ?></div>
			<span class="footer-h footer-tag"><?php esc_html_e( 'Keeping your building dry and cool', 'paragon' ); ?></span>
			<p class="footer-about"><?php esc_html_e( 'Paragon Chemical Services protects homes, factories and commercial buildings from leaks and heat. We waterproof roofs, basements, water tanks, bathrooms and walls, apply heat proofing coatings that keep rooms cooler, and repair cracks, joints and leaking roofs, using trusted products such as Durovex and Flexora. Based in Karachi, serving every city in Pakistan.', 'paragon' ); ?></p>
			<a class="footer-cta" href="<?php echo esc_url( pcs_wa( 'roof waterproofing' ) ); ?>"><?php esc_html_e( 'Get a free inspection on WhatsApp', 'paragon' ); ?> <?php echo pcs_icon( 'arrow', 16 ); // phpcs:ignore ?></a>
		</div>
		<address class="footer-col">
			<span class="footer-h"><?php esc_html_e( 'Office', 'paragon' ); ?></span>
			<span><?php echo esc_html( pcs_opt( 'address' ) ); ?></span>
		</address>
		<div class="footer-col">
			<span class="footer-h"><?php esc_html_e( 'Contact', 'paragon' ); ?></span>
			<a href="<?php echo esc_url( pcs_wa( 'roof waterproofing' ) ); ?>">WhatsApp <?php echo esc_html( pcs_opt( 'phone1' ) ); ?></a>
			<a href="<?php echo esc_url( pcs_tel( pcs_opt( 'phone2' ) ) ); ?>">Call <?php echo esc_html( pcs_opt( 'phone2' ) ); ?></a>
			<a href="mailto:<?php echo esc_attr( pcs_opt( 'email' ) ); ?>"><?php echo esc_html( pcs_opt( 'email' ) ); ?></a>
			<span class="footer-h"><?php esc_html_e( 'Social', 'paragon' ); ?></span>
			<a class="social" href="<?php echo esc_url( pcs_opt( 'facebook' ) ); ?>" aria-label="<?php esc_attr_e( 'Paragon Chemical Services on Facebook', 'paragon' ); ?>" rel="noopener"><?php echo pcs_icon( 'fb', 20 ); // phpcs:ignore ?></a>
		</div>
		<div class="footer-col">
			<span class="footer-h"><?php esc_html_e( 'Our services', 'paragon' ); ?></span>
			<?php foreach ( $pcs_footer_services as $si ) : ?>
				<a href="<?php echo esc_url( pcs_service_url( $si ) ); ?>"><?php echo esc_html( ucfirst( strtolower( $pcs_svcs[ $si ]['n'] ) ) ); ?></a>
			<?php endforeach; ?>
			<a href="<?php echo esc_url( pcs_page_url( 'services' ) ); ?>"><?php esc_html_e( 'All services', 'paragon' ); ?></a>
		</div>
	</div>
	<div class="wrap footer-base">
		<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Paragon Chemical Services</span>
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'footer',
				'container'      => false,
				'menu_class'     => 'footer-menu',
				'depth'          => 1,
				'fallback_cb'    => false,
			)
		);
		?>
	</div>
</footer>
<button type="button" class="to-top" aria-label="<?php esc_attr_e( 'Back to top', 'paragon' ); ?>"><?php echo pcs_icon( 'down', 22 ); // phpcs:ignore ?></button>
<a class="wa-float pulse" href="<?php echo esc_url( pcs_wa( 'roof waterproofing' ) ); ?>" aria-label="<?php esc_attr_e( 'Chat on WhatsApp', 'paragon' ); ?>"><?php echo pcs_icon( 'wa', 30 ); // phpcs:ignore ?></a>
<?php wp_footer(); ?>
</body>
</html>
