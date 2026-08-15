<?php
/**
 * Empty state when no posts are found.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="evelia-empty-state evelia-text-center" style="padding-block:48px;">
	<h2><?php esc_html_e( 'Nothing found', 'evelia' ); ?></h2>
	<p><?php esc_html_e( 'It looks like nothing matches your search. Try a different keyword.', 'evelia' ); ?></p>
	<?php get_search_form(); ?>
</div>
