<?php
/**
 * Product card used in the shop loop, related/upsell/cross-sell rails,
 * and search results. Overrides WooCommerce's default template so the
 * card can carry badges, a wishlist toggle, a hover image swap, and a
 * quick-view trigger - all individually toggleable from Theme Options.
 *
 * This file intentionally mirrors WooCommerce's own content-product.php
 * hook structure (`woocommerce_before_shop_loop_item`, `_thumbnail`,
 * `_title`, `_after_shop_loop_item`, etc.) rather than removing it, so
 * third-party plugins that hook into those actions keep working.
 *
 * @package Evelia
 * @see templates/content-product.php in the WooCommerce plugin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $product;

if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}

$evelia_card_style = evelia_get_option( 'shop.card_style', 'elevated' );
$evelia_show_quick_add = evelia_get_option( 'shop.card_show_quick_add', true );
$evelia_show_quick_view = evelia_get_option( 'shop.quick_view_enabled', true );
$evelia_hover_image = evelia_get_option( 'shop.card_hover_image', true );

$evelia_gallery_ids = $product->get_gallery_image_ids();
$evelia_hover_image_id = $evelia_hover_image && ! empty( $evelia_gallery_ids ) ? $evelia_gallery_ids[0] : 0;
?>
<li <?php wc_product_class( 'evelia-product-card evelia-card-style-' . esc_attr( $evelia_card_style ), $product ); ?>>
	<?php do_action( 'woocommerce_before_shop_loop_item' ); ?>

	<div class="evelia-product-card__media">
		<a href="<?php the_permalink(); ?>" class="woocommerce-LoopProduct-link woocommerce-loop-product__link">
			<?php
			do_action( 'woocommerce_before_shop_loop_item_title' );

			echo '<span class="evelia-primary-image">';
			woocommerce_template_loop_product_thumbnail();
			echo '</span>';

			if ( $evelia_hover_image_id ) {
				echo wp_get_attachment_image( $evelia_hover_image_id, 'evelia-product-card', false, array( 'class' => 'evelia-hover-image' ) );
			}
			?>
		</a>

		<?php evelia_render_product_badges( $product ); ?>

		<div class="evelia-card-actions">
			<?php if ( $evelia_show_quick_view ) : ?>
				<button type="button" class="evelia-icon-btn evelia-quick-view-trigger" data-product-id="<?php echo esc_attr( $product->get_id() ); ?>" aria-label="<?php esc_attr_e( 'Quick view', 'evelia' ); ?>">
					<?php evelia_icon( 'search', array( 'width' => 16, 'height' => 16 ) ); ?>
				</button>
			<?php endif; ?>
			<?php evelia_render_wishlist_button( $product->get_id() ); ?>
		</div>
	</div>

	<div class="evelia-product-card__body">
		<?php
		if ( evelia_get_option( 'shop.card_show_category', true ) ) {
			$evelia_terms = get_the_terms( $product->get_id(), 'product_cat' );
			if ( ! empty( $evelia_terms ) && ! is_wp_error( $evelia_terms ) ) {
				echo '<span class="evelia-product-card__cat">' . esc_html( $evelia_terms[0]->name ) . '</span>';
			}
		}

		echo '<h2 class="evelia-product-card__title">';
		echo '<a href="' . esc_url( get_permalink() ) . '">' . esc_html( $product->get_name() ) . '</a>';
		echo '</h2>';

		if ( evelia_get_option( 'shop.card_show_rating', true ) ) {
			echo wc_get_rating_html( $product->get_average_rating() ); // phpcs:ignore WordPress.Security.EscapeOutput -- WooCommerce core function, already escaped.
		}

		echo '<span class="evelia-product-card__price">' . wp_kses_post( $product->get_price_html() ) . '</span>';

		if ( $evelia_show_quick_add ) {
			echo '<div class="evelia-add-to-cart">';
			woocommerce_template_loop_add_to_cart();
			echo '</div>';
		}
		?>
	</div>

	<?php do_action( 'woocommerce_after_shop_loop_item' ); ?>
</li>
