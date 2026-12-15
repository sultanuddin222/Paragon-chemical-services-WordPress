<?php
/**
 * FAQ accordion using details/summary.
 *
 * Args: faqs (array of [q, a] or {q, a}), heading_tag.
 *
 * @package Paragon
 */

$pcs_faqs = isset( $args['faqs'] ) ? $args['faqs'] : array();
$pcs_tag  = isset( $args['heading_tag'] ) ? $args['heading_tag'] : 'h3';
?>
<div class="faqs">
	<?php
	foreach ( $pcs_faqs as $k => $f ) :
		$q = isset( $f['q'] ) ? $f['q'] : $f[0];
		$a = isset( $f['a'] ) ? $f['a'] : $f[1];
		?>
		<details class="faq rv"<?php echo 0 === $k ? ' open' : ''; ?>>
			<summary><<?php echo esc_html( $pcs_tag ); ?> class="faq-q"><?php echo esc_html( $q ); ?></<?php echo esc_html( $pcs_tag ); ?>><span class="faq-x"><?php echo pcs_icon( 'plus', 18 ); // phpcs:ignore ?></span></summary>
			<p><?php echo esc_html( $a ); ?></p>
		</details>
	<?php endforeach; ?>
</div>
