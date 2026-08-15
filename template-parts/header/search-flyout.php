<?php
/**
 * Search flyout panel toggled from the header search icon.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! evelia_get_option( 'header.show_search_icon', true ) ) {
	return;
}
?>
<div class="evelia-search-flyout" id="evelia-search-flyout" data-evelia-search-flyout aria-hidden="true">
	<div class="evelia-container">
		<?php get_search_form(); ?>
		<button type="button" class="evelia-icon-btn evelia-search-flyout__close" aria-label="<?php esc_attr_e( 'Close search', 'evelia' ); ?>">
			<?php evelia_icon( 'close' ); ?>
		</button>
	</div>
</div>
