<?php
/**
 * Default page template.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="evelia-main evelia-section">
	<div class="evelia-content-layout">
		<div class="evelia-content-column">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content/content-page' );

				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
			endwhile;
			?>
		</div>
	</div>
</main>

<?php
get_footer();
