<?php
/**
 * Client logo strip.
 *
 * Args: marquee (bool).
 *
 * @package Paragon
 */

$pcs_clients = array(
	'meezan-bank-logo-a-paragon-chemical-services-client.png'   => 'Meezan Bank',
	'soneri-bank-logo-a-paragon-chemical-services-client.png'   => 'Soneri Bank',
	'pakistan-army-logo-a-paragon-chemical-services-client.png' => 'Pakistan Army',
	'shan-foods-logo-a-paragon-chemical-services-client.png'    => 'Shan Foods',
	'pakistan-navy-logo-a-paragon-chemical-services-client.png' => 'Pakistan Navy',
	'dha-karachi-logo-a-paragon-chemical-services-client.png'   => 'DHA Karachi',
	'bahria-town-logo-a-paragon-chemical-services-client.png'   => 'Bahria Town',
	'suzuki-logo-a-paragon-chemical-services-client.png'        => 'Suzuki',
);
$pcs_marquee = ! empty( $args['marquee'] );
?>
<div class="<?php echo $pcs_marquee ? 'marqwrap' : 'logos'; ?>">
	<div class="<?php echo $pcs_marquee ? 'marq' : 'logos-grid'; ?>">
		<?php foreach ( $pcs_clients as $file => $name ) : ?>
			<div class="logo-tile lift rv"><?php pcs_img( $file, array( 'alt' => $name . ' logo, a Paragon Chemical Services client', 'size' => 'medium', 'sizes' => '160px' ) ); ?></div>
		<?php endforeach; ?>
		<?php if ( $pcs_marquee ) : ?>
			<?php foreach ( $pcs_clients as $file => $name ) : ?>
				<div class="logo-tile" aria-hidden="true"><?php pcs_img( $file, array( 'alt' => '', 'size' => 'medium', 'sizes' => '160px' ) ); ?></div>
			<?php endforeach; ?>
		<?php endif; ?>
	</div>
</div>
