<?php
/**
 * Generic archive template (categories, tags, dates, authors).
 * WooCommerce product archives use WooCommerce's own archive-product.php
 * (which automatically picks up this theme's header.php/footer.php).
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="evelia-main evelia-section">
	<div class="evelia-content-layout <?php echo is_active_sidebar( 'evelia-blog-sidebar' ) ? 'has-sidebar' : ''; ?>">
		<div class="evelia-content-column">
			<header class="evelia-section-heading" style="text-align:start;margin-bottom:2rem;">
				<h1><?php the_archive_title(); ?></h1>
				<?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
			</header>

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
