<?php
/**
 * Default page template for pages without a Paragon template.
 *
 * @package Paragon
 */

get_header();
while ( have_posts() ) :
	the_post();
	pcs_part(
		'page-hero',
		array(
			'img'    => has_post_thumbnail() ? '' : 'finished-rooftop-waterproofing-coating.webp',
			'crumbs' => array( array( 'Home', home_url( '/' ) ), array( get_the_title(), '' ) ),
			'h1'     => get_the_title(),
		)
	);
	?>
	<section class="wrap section narrow prose"><?php the_content(); ?></section>
	<?php
endwhile;
pcs_part( 'cta-band' );
get_footer();
