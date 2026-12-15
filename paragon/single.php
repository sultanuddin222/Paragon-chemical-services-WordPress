<?php
/**
 * Single blog post with reading progress, table of contents and WhatsApp prompts.
 *
 * @package Paragon
 */

get_header();
while ( have_posts() ) :
	the_post();
	$pcs_cat = get_the_category();
	$pcs_wpm = max( 1, (int) ceil( str_word_count( wp_strip_all_tags( get_the_content() ) ) / 200 ) );
	?>
	<div class="prog" aria-hidden="true"><div class="prog-bar"></div></div>
	<section class="page-hero">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'full', array( 'class' => 'hero-bg px', 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '100vw' ) );
		} else {
			pcs_img( 'white-heat-proofing-coating-on-a-rooftop.webp', array( 'alt' => '', 'class' => 'hero-bg px', 'eager' => true, 'size' => 'full' ) );
		}
		?>
		<div class="hero-shade"></div>
		<div class="wrap page-hero-in">
			<div class="slidein page-hero-main">
				<?php pcs_breadcrumbs( array( array( 'Home', home_url( '/' ) ), array( 'Blog', pcs_page_url( 'blog' ) ), array( get_the_title(), '' ) ) ); ?>
				<span class="eyebrow eyebrow-light"><?php echo esc_html( ( $pcs_cat ? $pcs_cat[0]->name . ' · ' : '' ) . get_the_date( 'M j, Y' ) . ' · ' . $pcs_wpm . ' min read' ); ?></span>
				<h1 class="h1"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="hero-lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
				<div class="btn-row">
					<a class="btn btn-wa btn-lg" href="<?php echo esc_url( pcs_wa( 'advice on my roof' ) ); ?>"><?php echo pcs_icon( 'wa', 22 ); // phpcs:ignore ?>Ask our experts on WhatsApp</a>
				</div>
			</div>
		</div>
	</section>
	<section class="wrap section post-layout">
		<article class="prose post-body" data-toc-source>
			<div class="author"><?php pcs_img( 'paragon-chemical-services-logo.png', array( 'alt' => '', 'size' => 'pcs-thumb', 'sizes' => '48px' ) ); ?><span><strong>Paragon Chemical Services team</strong><span>Roof waterproofing and heat proofing specialists</span></span></div>
			<?php the_content(); ?>
			<aside class="inline-cta"><strong>Is your roof leaking or too hot?</strong><span>Send us a photo of your roof and we will suggest the right fix.</span><a class="btn btn-wa" href="<?php echo esc_url( pcs_wa( 'advice on my roof' ) ); ?>"><?php echo pcs_icon( 'wa', 18 ); // phpcs:ignore ?>Send roof photo</a></aside>
			<div class="share"><strong>Share</strong>
				<a class="round-btn" href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( get_permalink() ) ); ?>" aria-label="<?php esc_attr_e( 'Share on Facebook', 'paragon' ); ?>" rel="noopener"><?php echo pcs_icon( 'fb', 18 ); // phpcs:ignore ?></a>
				<a class="round-btn" href="<?php echo esc_url( 'https://wa.me/?text=' . rawurlencode( get_the_title() . ' ' . get_permalink() ) ); ?>" aria-label="<?php esc_attr_e( 'Share on WhatsApp', 'paragon' ); ?>" rel="noopener"><?php echo pcs_icon( 'wa', 18 ); // phpcs:ignore ?></a>
			</div>
		</article>
		<aside class="post-side">
			<nav class="toc" aria-label="<?php esc_attr_e( 'On this page', 'paragon' ); ?>" hidden><strong>On this page</strong></nav>
			<div class="side-cta"><strong>Free roof check</strong><span>Send photos of your roof on WhatsApp. We reply with advice and a quote.</span><a class="btn btn-wa" href="<?php echo esc_url( pcs_wa( 'advice on my roof' ) ); ?>"><?php echo pcs_icon( 'wa', 18 ); // phpcs:ignore ?>WhatsApp us</a></div>
		</aside>
	</section>
	<?php
	$pcs_more = get_posts(
		array(
			'numberposts'  => 3,
			'post__not_in' => array( get_the_ID() ),
			'category__in' => wp_list_pluck( $pcs_cat, 'term_id' ),
		)
	);
	if ( $pcs_more ) :
		?>
		<section class="band-soft"><div class="wrap section stack">
			<div class="section-head rv"><span class="eyebrow">Keep reading</span><h2>More Roof Guides</h2></div>
			<div class="grid-3">
				<?php
				foreach ( $pcs_more as $m ) {
					pcs_part( 'post-card', array( 'post' => $m ) );
				}
				?>
			</div>
		</div></section>
		<?php
	endif;
endwhile;
pcs_part(
	'cta-band',
	array(
		'h2'   => 'Need Help With Your Roof?',
		'text' => 'Get a free quote on WhatsApp. Send photos and we reply with an estimate.',
	)
);
get_footer();
