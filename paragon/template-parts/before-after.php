<?php
/**
 * Before and after comparison slider.
 *
 * Args: before_alt, after_alt.
 *
 * @package Paragon
 */

$a = wp_parse_args(
	$args,
	array(
		'before_alt' => 'Roof before waterproofing, bare cement slab',
		'after_alt'  => 'Same roof after waterproofing with a white protective coating',
	)
);
?>
<div class="ba rv" data-ba>
	<?php pcs_img( 'roof-before-waterproofing-bare-cement-slab.webp', array( 'alt' => $a['before_alt'], 'class' => 'ba-img' ) ); ?>
	<div class="ba-after" style="clip-path:inset(0 0 0 50%)">
		<?php pcs_img( 'same-roof-after-waterproofing-with-a-white-protective.webp', array( 'alt' => $a['after_alt'], 'class' => 'ba-img' ) ); ?>
	</div>
	<span class="ba-tag ba-tag-l">Before</span>
	<span class="ba-tag ba-tag-r">After</span>
	<div class="ba-line" style="left:50%"><span class="ba-knob"><?php echo pcs_icon( 'left', 16 ) . pcs_icon( 'right', 16 ); // phpcs:ignore ?></span></div>
	<label class="ba-range"><span class="sr"><?php esc_html_e( 'Compare before and after', 'paragon' ); ?></span><input type="range" min="0" max="100" value="50"></label>
</div>
