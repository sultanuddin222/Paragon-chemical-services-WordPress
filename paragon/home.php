<?php
/**
 * Blog archive (the page set as "Posts page", /blog/).
 *
 * Primary keyword: roof waterproofing tips.
 *
 * @package Paragon
 */

get_header();
$pcs_title = is_home() ? 'Roof Waterproofing Tips and Guides' : wp_strip_all_tags( get_the_archive_title() );
pcs_part(
	'page-hero',
	array(
		'img'      => 'worker-applying-heat-proofing-coating.webp',
		'img_alt'  => 'Applying heat proofing coating on a roof',
		'crumbs'   => array( array( 'Home', home_url( '/' ) ), array( 'Blog', '' ) ),
		'eyebrow'  => 'Tips and guides',
		'h1'       => $pcs_title,
		'lead'     => 'Plain answers on leaks, seepage, heat proofing and materials, from the team that fixes them every day.',
		'wa'       => pcs_wa( 'advice on my roof' ),
		'wa_label' => 'Ask our experts on WhatsApp',
	)
);
$pcs_cats = get_categories( array( 'hide_empty' => true ) );
?>
<section class="wrap section stack">
	<?php if ( $pcs_cats && count( $pcs_cats ) > 1 ) : ?>
		<nav class="chips center" aria-label="<?php esc_attr_e( 'Blog categories', 'paragon' ); ?>">
			<a class="chip" href="<?php echo esc_url( pcs_page_url( 'blog' ) ); ?>"<?php echo is_home() ? ' aria-current="page"' : ''; ?>>All</a>
			<?php foreach ( $pcs_cats as $c ) : ?>
				<a class="chip" href="<?php echo esc_url( get_category_link( $c ) ); ?>"<?php echo is_category( $c->term_id ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $c->name ); ?></a>
			<?php endforeach; ?>
		</nav>
	<?php endif; ?>
	<?php if ( have_posts() ) : ?>
		<div class="grid-3">
			<?php
			while ( have_posts() ) :
				the_post();
				pcs_part( 'post-card', array( 'post' => get_post() ) );
			endwhile;
			?>
		</div>
		<div class="pager">
			<?php
			the_posts_pagination(
				array(
					'mid_size'  => 1,
					'prev_text' => 'Previous',
					'next_text' => 'Next',
				)
			);
			?>
		</div>
	<?php else : ?>
		<p class="center"><?php esc_html_e( 'New articles are on the way. Ask us anything on WhatsApp in the meantime.', 'paragon' ); ?></p>
	<?php endif; ?>
</section>
<?php
pcs_part(
	'cta-band',
	array(
		'h2'   => 'Have a Roof Question We Did Not Cover?',
		'text' => 'Ask our team on WhatsApp. We usually reply with photos and a clear answer.',
		'wa'   => pcs_wa( 'advice on my roof' ),
	)
);
get_footer();
