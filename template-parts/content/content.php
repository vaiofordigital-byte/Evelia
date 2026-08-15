<?php
/**
 * Blog post loop card.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'evelia-post-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="evelia-post-card__media" href="<?php the_permalink(); ?>">
			<?php the_post_thumbnail( 'evelia-category' ); ?>
		</a>
	<?php endif; ?>

	<div class="evelia-post-card__body">
		<p class="evelia-post-card__meta"><?php echo esc_html( get_the_date() ); ?></p>
		<h2 class="evelia-post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>

		<?php if ( is_singular() ) : ?>
			<div class="evelia-post-card__content">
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
			<?php
			$evelia_tags = get_the_tag_list( '', ', ' );
			if ( $evelia_tags ) :
				?>
				<p class="evelia-post-card__tags">
					<span class="evelia-visually-hidden"><?php esc_html_e( 'Tagged:', 'evelia' ); ?></span>
					<?php echo wp_kses_post( $evelia_tags ); ?>
				</p>
			<?php endif; ?>
		<?php else : ?>
			<div class="evelia-post-card__excerpt"><?php the_excerpt(); ?></div>
			<a class="evelia-btn evelia-btn--sm evelia-btn--secondary" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'evelia' ); ?></a>
		<?php endif; ?>
	</div>
</article>
