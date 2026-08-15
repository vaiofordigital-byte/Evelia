<?php
/**
 * Fallback template (blog listing / generic loop).
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="evelia-main">
	<div class="evelia-content-layout <?php echo is_active_sidebar( 'evelia-blog-sidebar' ) ? 'has-sidebar' : ''; ?>">
		<div class="evelia-content-column">
			<?php if ( have_posts() ) : ?>
				<?php while ( have_posts() ) : the_post(); ?>
					<?php get_template_part( 'template-parts/content/content' ); ?>
				<?php endwhile; ?>

				<?php the_posts_pagination( array( 'mid_size' => 2 ) ); ?>
			<?php else : ?>
				<?php get_template_part( 'template-parts/content/content-none' ); ?>
			<?php endif; ?>
		</div>

		<?php get_sidebar(); ?>
	</div>
</main>

<?php
get_footer();
