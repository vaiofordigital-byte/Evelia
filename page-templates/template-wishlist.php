<?php
/**
 * Template Name: Evelia - Wishlist
 * Description: Renders the visitor's saved wishlist (stored client-side). Assign this template to a page (e.g. "Wishlist") from the page editor's Page Attributes panel.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="evelia-main evelia-section">
	<div class="evelia-container">
		<header class="evelia-section-heading" style="text-align:start;">
			<h1><?php the_title(); ?></h1>
		</header>

		<div id="evelia-wishlist-results" data-evelia-wishlist-results>
			<p class="evelia-loading-shimmer" style="height:200px;border-radius:var(--evelia-radius-md);"></p>
		</div>
	</div>
</main>

<?php
get_footer();
