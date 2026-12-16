<?php
/**
 * Template Name: Full width (page builder)
 *
 * For pages built with Elementor or another page builder, such as the ad landing
 * pages: the site header and footer, then the page's own content at full width,
 * with no Paragon hero or text column around it. For a page with no site header
 * at all, use Elementor's own "Elementor Canvas" template instead.
 *
 * @package Paragon
 */

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<div class="pcs-builder"><?php the_content(); ?></div>
	<?php
endwhile;
get_footer();
