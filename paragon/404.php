<?php
/**
 * Not found.
 *
 * @package Paragon
 */

get_header();
pcs_part(
	'page-hero',
	array(
		'img'      => 'cracked-roof-that-needs-roof-crack-repair.webp',
		'img_alt'  => '',
		'h1'       => 'This Page Has a Leak',
		'lead'     => 'We could not find that page. Try our services, or ask us directly on WhatsApp.',
		'wa_label' => 'Ask on WhatsApp',
	)
);
?>
<section class="wrap section center">
	<a class="btn btn-blue btn-lg" href="<?php echo esc_url( pcs_page_url( 'services' ) ); ?>">See all services<?php echo pcs_icon( 'arrow', 18 ); // phpcs:ignore ?></a>
</section>
<?php
get_footer();
