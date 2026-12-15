<?php
/**
 * Closing call to action: WhatsApp and email.
 *
 * Args: h2, text, wa.
 *
 * @package Paragon
 */

$a = wp_parse_args(
	$args,
	array(
		'h2'   => 'Get Roof Waterproofing Services in Karachi Today',
		'text' => 'Send us photos of your roof on WhatsApp. We reply with a free estimate.',
		'wa'   => pcs_wa( 'roof waterproofing' ),
	)
);
?>
<section class="cta-band" aria-labelledby="cta-h">
	<?php pcs_img( 'paragon-applicator-coating-a-roof-during-roof-repair.webp', array( 'alt' => '', 'class' => 'px cta-bg', 'size' => 'full', 'sizes' => '100vw' ) ); ?>
	<div class="wrap cta-in rv">
		<h2 id="cta-h"><?php echo esc_html( $a['h2'] ); ?></h2>
		<p><?php echo esc_html( $a['text'] ); ?></p>
		<div class="btn-row center">
			<a class="btn btn-wa btn-lg" href="<?php echo esc_url( $a['wa'] ); ?>"><?php echo pcs_icon( 'wa', 22 ); // phpcs:ignore ?>WhatsApp <?php echo esc_html( pcs_opt( 'whatsapp_show' ) ); ?></a>
			<a class="btn btn-light btn-lg" href="mailto:<?php echo esc_attr( pcs_opt( 'email' ) ); ?>"><?php echo pcs_icon( 'mail', 20 ); // phpcs:ignore ?>Email us</a>
		</div>
	</div>
</section>
