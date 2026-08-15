<?php
/**
 * Static page content.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'evelia-page-content' ); ?>>
	<header class="evelia-section-heading" style="text-align:start;">
		<h1><?php the_title(); ?></h1>
	</header>

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="evelia-page-content__media">
			<?php the_post_thumbnail( 'large' ); ?>
		</div>
	<?php endif; ?>

	<div class="evelia-page-content__body">
		<?php
		the_content();
		wp_link_pages(
			array(
				'before' => '<nav class="evelia-page-links">' . esc_html__( 'Pages:', 'evelia' ),
				'after'  => '</nav>',
			)
		);
		?>
	</div>
</article>
