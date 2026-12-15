<?php
/**
 * Inner page hero.
 *
 * Args: img, img_alt, crumbs (array of [label, url]), eyebrow, h1, lead, wa, wa_label, call (bool), side (html, optional).
 *
 * @package Paragon
 */

$a = wp_parse_args(
	$args,
	array(
		'img'      => '',
		'img_alt'  => null,
		'crumbs'   => array(),
		'eyebrow'  => '',
		'h1'       => get_the_title(),
		'lead'     => '',
		'wa'       => pcs_wa( 'roof waterproofing' ),
		'wa_label' => 'Get a free quote on WhatsApp',
		'call'     => true,
		'side'     => '',
	)
);
?>
<section class="page-hero">
	<?php if ( $a['img'] ) : ?>
		<?php pcs_img( $a['img'], array( 'alt' => $a['img_alt'], 'class' => 'hero-bg px', 'eager' => true, 'size' => 'full', 'sizes' => '100vw' ) ); ?>
	<?php endif; ?>
	<div class="hero-shade"></div>
	<div class="wrap page-hero-in<?php echo $a['side'] ? ' has-side' : ''; ?>">
		<div class="slidein page-hero-main">
			<?php
			if ( $a['crumbs'] ) {
				pcs_breadcrumbs( $a['crumbs'] );
			}
			?>
			<?php if ( $a['eyebrow'] ) : ?>
				<span class="eyebrow eyebrow-light"><?php echo esc_html( $a['eyebrow'] ); ?></span>
			<?php endif; ?>
			<h1 class="h1"><?php echo esc_html( $a['h1'] ); ?></h1>
			<?php if ( $a['lead'] ) : ?>
				<p class="hero-lead"><?php echo esc_html( $a['lead'] ); ?></p>
			<?php endif; ?>
			<div class="btn-row">
				<a class="btn btn-wa btn-lg" href="<?php echo esc_url( $a['wa'] ); ?>"><?php echo pcs_icon( 'wa', 22 ); // phpcs:ignore ?><?php echo esc_html( $a['wa_label'] ); ?></a>
				<?php if ( $a['call'] ) : ?>
					<a class="btn btn-ghost btn-lg" href="<?php echo esc_url( pcs_tel( pcs_opt( 'phone1' ) ) ); ?>"><?php echo pcs_icon( 'phone', 20 ); // phpcs:ignore ?>Call <?php echo esc_html( pcs_opt( 'whatsapp_show' ) ); ?></a>
				<?php endif; ?>
			</div>
		</div>
		<?php echo $a['side']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts by the caller. ?>
	</div>
</section>
