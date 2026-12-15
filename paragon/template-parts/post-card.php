<?php
/**
 * Blog post card.
 *
 * Args: post (WP_Post).
 *
 * @package Paragon
 */

$pcs_post = isset( $args['post'] ) ? $args['post'] : get_post();
$pcs_cat  = get_the_category( $pcs_post->ID );
?>
<a class="card post-card lift rv" href="<?php echo esc_url( get_permalink( $pcs_post ) ); ?>">
	<div class="card-img">
		<?php
		if ( has_post_thumbnail( $pcs_post ) ) {
			echo get_the_post_thumbnail( $pcs_post, 'pcs-card', array( 'loading' => 'lazy', 'sizes' => '(max-width: 820px) 100vw, 33vw' ) );
		} else {
			pcs_img( 'white-heat-proofing-coating-on-a-rooftop.webp', array( 'alt' => '', 'size' => 'pcs-card' ) );
		}
		?>
	</div>
	<div class="card-body col">
		<span class="post-meta"><?php echo esc_html( ( $pcs_cat ? $pcs_cat[0]->name . ' · ' : '' ) . get_the_date( 'M j, Y', $pcs_post ) ); ?></span>
		<span class="card-t"><?php echo esc_html( get_the_title( $pcs_post ) ); ?></span>
		<span class="link-arrow">Read more<?php echo pcs_icon( 'arrow', 16 ); // phpcs:ignore ?></span>
	</div>
</a>
