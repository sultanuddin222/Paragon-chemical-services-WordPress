<?php
/**
 * Animated numbers.
 *
 * @package Paragon
 */

$pcs_stats = array(
	array( 10, '+', 'years experience' ),
	array( 1000, '+', 'roofs treated' ),
	array( 14, '', 'services' ),
	array( 3, '-yr', 'warranty' ),
);
?>
<div class="stats" data-count>
	<?php foreach ( $pcs_stats as $st ) : ?>
		<div class="stat"><span class="stat-v"><span data-to="<?php echo (int) $st[0]; ?>"><?php echo esc_html( number_format( $st[0] ) ); ?></span><?php echo esc_html( $st[1] ); ?></span><span class="stat-l"><?php echo esc_html( $st[2] ); ?></span></div>
	<?php endforeach; ?>
</div>
