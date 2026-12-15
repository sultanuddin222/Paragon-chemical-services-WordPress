<?php
/**
 * Template Name: FAQs
 *
 * Primary keyword: roof service. Adds FAQPage schema.
 *
 * @package Paragon
 */

get_header();
$pcs_faqs = pcs_data( 'pages' )['faqs'];
$pcs_wa   = pcs_wa( 'roof service' );
pcs_jsonld(
	array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => array_map(
			function ( $f ) {
				return array(
					'@type'          => 'Question',
					'name'           => $f['q'],
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => $f['a'],
					),
				);
			},
			$pcs_faqs
		),
	)
);
pcs_part(
	'page-hero',
	array(
		'img'      => 'blue-membrane-roof-finished-by-paragon.webp',
		'img_alt'  => 'Blue membrane roof finished by Paragon',
		'crumbs'   => array( array( 'Home', home_url( '/' ) ), array( 'FAQs', '' ) ),
		'eyebrow'  => 'Questions and answers',
		'h1'       => 'Roof Service FAQs: Your Questions Answered',
		'lead'     => 'Quick answers about cost, timing, warranty and how our roof service works.',
		'wa'       => $pcs_wa,
		'wa_label' => 'Ask your own question',
	)
);
$pcs_cats = array( 'All', 'General', 'Pricing', 'Process', 'Services' );
?>
<section class="wrap section narrow stack" data-filter data-search>
	<label class="search-box rv"><?php echo pcs_icon( 'search', 20 ); // phpcs:ignore ?><span class="sr"><?php esc_html_e( 'Search questions', 'paragon' ); ?></span><input type="search" placeholder="<?php esc_attr_e( 'Search, for example: warranty, cost, tank', 'paragon' ); ?>"></label>
	<div class="chips" role="group" aria-label="<?php esc_attr_e( 'Filter questions', 'paragon' ); ?>">
		<?php foreach ( $pcs_cats as $c ) : ?>
			<button type="button" class="chip" data-cat="<?php echo esc_attr( $c ); ?>" aria-pressed="<?php echo 'All' === $c ? 'true' : 'false'; ?>"><?php echo esc_html( $c ); ?></button>
		<?php endforeach; ?>
	</div>
	<p class="count" aria-live="polite" data-count-text><?php echo esc_html( count( $pcs_faqs ) . ' questions' ); ?></p>
	<div class="faqs">
		<?php foreach ( $pcs_faqs as $k => $f ) : ?>
			<details class="faq" data-item="<?php echo esc_attr( $f['cat'] ); ?>"<?php echo 0 === $k ? ' open' : ''; ?>>
				<summary><span class="faq-cat"><?php echo esc_html( $f['cat'] ); ?></span><h2 class="faq-q"><?php echo esc_html( $f['q'] ); ?></h2><span class="faq-x"><?php echo pcs_icon( 'plus', 18 ); // phpcs:ignore ?></span></summary>
				<p><?php echo esc_html( $f['a'] ); ?></p>
			</details>
		<?php endforeach; ?>
	</div>
	<div class="none-found" hidden>
		<strong>No answer found for that.</strong>
		<span>Ask us directly and we will reply on WhatsApp.</span>
		<a class="btn btn-wa" href="<?php echo esc_url( $pcs_wa ); ?>"><?php echo pcs_icon( 'wa', 18 ); // phpcs:ignore ?>Ask on WhatsApp</a>
	</div>
</section>
<?php
pcs_part(
	'cta-band',
	array(
		'h2'   => 'Still Have a Question About Our Roof Service?',
		'text' => 'Ask on WhatsApp. A real person replies, usually within the hour.',
		'wa'   => $pcs_wa,
	)
);
get_footer();
