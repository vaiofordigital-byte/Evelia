<?php
/**
 * Blog posts index (used when a static front page is set and this
 * theme's front-page.php therefore takes over the homepage).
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
			<?php if ( have_posts() ) : ?>
				<header class="evelia-section-heading" style="text-align:start;margin-bottom:2rem;">
					<h1><?php esc_html_e( 'From the Journal', 'evelia' ); ?></h1>
				</header>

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
