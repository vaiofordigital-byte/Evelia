<?php
/**
 * Search form.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$evelia_unique_id = wp_unique_id( 'evelia-search-form-' );
?>
<form role="search" method="get" class="evelia-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $evelia_unique_id ); ?>" class="evelia-visually-hidden">
		<?php esc_html_e( 'Search for:', 'evelia' ); ?>
	</label>
	<input type="search" id="<?php echo esc_attr( $evelia_unique_id ); ?>" class="search-field" placeholder="<?php echo esc_attr_x( 'Search products…', 'placeholder', 'evelia' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s">
	<?php if ( class_exists( 'WooCommerce' ) ) : ?>
		<input type="hidden" name="post_type" value="product">
	<?php endif; ?>
	<button type="submit" class="evelia-icon-btn search-submit" aria-label="<?php esc_attr_e( 'Submit search', 'evelia' ); ?>">
		<?php evelia_icon( 'search', array( 'width' => 18, 'height' => 18 ) ); ?>
	</button>
</form>
