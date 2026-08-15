<?php
/**
 * Single-product page display logic: badges, price position, custom
 * "Buy Now" button, trust strip, skincare tabs (Ingredients / Benefits
 * / How to Use), and skin-type badges. Every behaviour here reads from
 * Theme Options so store owners control it without editing code.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Custom "Add to cart" button label.
 *
 * @param string $text Default text.
 * @return string
 */
function evelia_custom_add_to_cart_text( $text ) {
	$custom = evelia_get_option( 'product.add_to_cart_text' );
	return $custom ? $custom : $text;
}
add_filter( 'woocommerce_product_single_add_to_cart_text', 'evelia_custom_add_to_cart_text' );

/**
 * Reorder price above/below the title based on Theme Options by
 * unhooking and re-hooking WooCommerce's own template functions at a
 * different priority - no template override required.
 */
function evelia_reposition_price() {
	if ( 'above_title' !== evelia_get_option( 'product.price_position', 'below_title' ) ) {
		return;
	}

	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
	add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 4 );
}
add_action( 'wp', 'evelia_reposition_price' );

/**
 * Output Sale / New / Low stock badges. Shared between the single
 * product page and the shop-loop product card (product-card.php calls
 * this too).
 *
 * @param WC_Product $product Product object.
 */
function evelia_render_product_badges( $product ) {
	if ( ! $product instanceof WC_Product ) {
		return;
	}

	$show_badges = is_product() ? evelia_get_option( 'product.show_badges', true ) : evelia_get_option( 'shop.show_badges', true );

	if ( ! $show_badges ) {
		return;
	}

	$badges = array();

	if ( $product->is_on_sale() ) {
		$badges[] = array( 'class' => 'sale', 'label' => __( 'Sale', 'evelia' ) );
	}

	$new_days = (int) evelia_get_option( 'product.new_badge_days', 21 );
	$created  = $product->get_date_created();

	if ( $new_days > 0 && $created && ( time() - $created->getTimestamp() ) < ( $new_days * DAY_IN_SECONDS ) ) {
		$badges[] = array( 'class' => 'new', 'label' => __( 'New', 'evelia' ) );
	}

	if ( $product->managing_stock() && $product->get_stock_quantity() !== null ) {
		$threshold = (int) evelia_get_option( 'product.low_stock_threshold', 5 );
		if ( $product->get_stock_quantity() > 0 && $product->get_stock_quantity() <= $threshold ) {
			$badges[] = array( 'class' => 'low-stock', 'label' => __( 'Low Stock', 'evelia' ) );
		}
	}

	if ( ! $product->is_in_stock() ) {
		$badges[] = array( 'class' => 'out-of-stock', 'label' => __( 'Sold Out', 'evelia' ) );
	}

	if ( empty( $badges ) ) {
		return;
	}

	echo '<div class="evelia-badges">';
	foreach ( $badges as $badge ) {
		printf( '<span class="evelia-badge evelia-badge--%s">%s</span>', esc_attr( $badge['class'] ), esc_html( $badge['label'] ) );
	}
	echo '</div>';
}
add_action( 'woocommerce_before_single_product_summary', array( 'Evelia_Product_Badges_Hook', 'output' ), 9 );

/**
 * Tiny wrapper so the badge output can be hooked with the global
 * `$product` already resolved by WooCommerce for single product pages.
 */
class Evelia_Product_Badges_Hook {
	/**
	 * Output badges for the current global product.
	 */
	public static function output() {
		global $product;
		evelia_render_product_badges( $product );
	}
}

/**
 * Skin type badges under the product title.
 */
function evelia_render_skin_type_badges() {
	if ( ! evelia_get_option( 'product.show_skin_type_badges', true ) ) {
		return;
	}

	global $product;

	if ( ! $product instanceof WC_Product ) {
		return;
	}

	$skin_types = evelia_get_product_skin_types( $product->get_id() );

	if ( empty( $skin_types ) ) {
		return;
	}

	echo '<div class="evelia-skin-types">';
	foreach ( $skin_types as $skin_type ) {
		echo '<span class="evelia-skin-type-badge">' . esc_html( $skin_type ) . '</span>';
	}
	echo '</div>';
}
add_action( 'woocommerce_single_product_summary', 'evelia_render_skin_type_badges', 6 );

/**
 * Low-stock note under the Add to cart form.
 */
function evelia_render_stock_note() {
	if ( ! evelia_get_option( 'product.show_stock_status', true ) ) {
		return;
	}

	global $product;

	if ( ! $product instanceof WC_Product || ! $product->managing_stock() ) {
		return;
	}

	$qty       = $product->get_stock_quantity();
	$threshold = (int) evelia_get_option( 'product.low_stock_threshold', 5 );

	if ( null === $qty || $qty <= 0 ) {
		return;
	}

	if ( $qty <= $threshold ) {
		printf(
			'<p class="evelia-stock-note is-low">%s</p>',
			esc_html(
				sprintf(
					/* translators: %d: remaining stock quantity. */
					_n( 'Only %d left in stock - order soon.', 'Only %d left in stock - order soon.', $qty, 'evelia' ),
					$qty
				)
			)
		);
	}
}
add_action( 'woocommerce_after_add_to_cart_form', 'evelia_render_stock_note', 5 );

/**
 * Optional secondary "Buy Now" button that jumps straight to checkout.
 */
function evelia_render_buy_now_button() {
	if ( ! evelia_get_option( 'product.show_buy_now', false ) ) {
		return;
	}

	global $product;

	if ( ! $product instanceof WC_Product || ! $product->is_purchasable() || ! $product->is_in_stock() ) {
		return;
	}

	$url = add_query_arg(
		array(
			'add-to-cart' => $product->get_id(),
			'evelia_buy_now' => '1',
		),
		wc_get_checkout_url()
	);

	printf(
		'<a href="%s" class="evelia-btn evelia-btn--secondary evelia-buy-now">%s</a>',
		esc_url( $url ),
		esc_html__( 'Buy Now', 'evelia' )
	);
}
add_action( 'woocommerce_after_add_to_cart_form', 'evelia_render_buy_now_button', 6 );

/**
 * Trust icon strip (free shipping / returns / dermatologist tested,
 * all editable copy) shown right after the Add to cart form.
 */
function evelia_render_trust_strip() {
	if ( ! evelia_get_option( 'product.show_trust_strip', true ) ) {
		return;
	}

	$items = array_filter(
		array(
			evelia_get_option( 'product.trust_item_1' ),
			evelia_get_option( 'product.trust_item_2' ),
			evelia_get_option( 'product.trust_item_3' ),
		)
	);

	if ( empty( $items ) ) {
		return;
	}

	$icons = array( 'truck', 'refresh', 'shield' );

	echo '<div class="evelia-trust-strip">';
	foreach ( array_values( $items ) as $index => $item ) {
		echo '<div class="evelia-trust-strip__item">';
		evelia_icon( $icons[ $index ] ?? 'shield' );
		echo '<div>' . esc_html( $item ) . '</div>';
		echo '</div>';
	}
	echo '</div>';
}
add_action( 'woocommerce_after_add_to_cart_form', 'evelia_render_trust_strip', 20 );

/**
 * Register the Ingredients / Benefits / How to Use tabs, and hide the
 * Reviews tab in favour of an always-visible block when configured.
 *
 * @param array $tabs Existing WooCommerce tabs.
 * @return array
 */
function evelia_custom_product_tabs( $tabs ) {
	global $product;

	if ( ! $product instanceof WC_Product ) {
		return $tabs;
	}

	if ( evelia_get_option( 'product.show_ingredients_tab', true ) && evelia_get_list_meta( $product->get_id(), '_evelia_ingredients' ) ) {
		$tabs['evelia_ingredients'] = array(
			'title'    => __( 'Ingredients', 'evelia' ),
			'priority' => 15,
			'callback' => 'evelia_render_ingredients_tab',
		);
	}

	if ( evelia_get_option( 'product.show_benefits_tab', true ) && evelia_get_list_meta( $product->get_id(), '_evelia_benefits' ) ) {
		$tabs['evelia_benefits'] = array(
			'title'    => __( 'Benefits', 'evelia' ),
			'priority' => 16,
			'callback' => 'evelia_render_benefits_tab',
		);
	}

	if ( evelia_get_option( 'product.show_how_to_use_tab', true ) && evelia_get_list_meta( $product->get_id(), '_evelia_how_to_use' ) ) {
		$tabs['evelia_how_to_use'] = array(
			'title'    => __( 'How to Use', 'evelia' ),
			'priority' => 17,
			'callback' => 'evelia_render_how_to_use_tab',
		);
	}

	if ( 'below_tabs' === evelia_get_option( 'product.reviews_position', 'tab' ) && isset( $tabs['reviews'] ) ) {
		unset( $tabs['reviews'] );
	}

	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'evelia_custom_product_tabs' );

/**
 * Ingredients tab content.
 */
function evelia_render_ingredients_tab() {
	global $product;
	$ingredients = evelia_get_list_meta( $product->get_id(), '_evelia_ingredients' );

	echo '<h2>' . esc_html__( 'Ingredients', 'evelia' ) . '</h2>';
	echo '<ul class="evelia-ingredients-list">';
	foreach ( $ingredients as $ingredient ) {
		echo '<li>' . esc_html( $ingredient ) . '</li>';
	}
	echo '</ul>';
}

/**
 * Benefits tab content.
 */
function evelia_render_benefits_tab() {
	global $product;
	$benefits = evelia_get_list_meta( $product->get_id(), '_evelia_benefits' );

	echo '<h2>' . esc_html__( 'Benefits', 'evelia' ) . '</h2>';
	echo '<div class="evelia-benefits-list">';
	foreach ( $benefits as $benefit ) {
		echo '<div class="evelia-benefit-item">';
		evelia_icon( 'sparkle' );
		echo '<p>' . esc_html( $benefit ) . '</p>';
		echo '</div>';
	}
	echo '</div>';
}

/**
 * How to Use tab content (numbered steps).
 */
function evelia_render_how_to_use_tab() {
	global $product;
	$steps = evelia_get_list_meta( $product->get_id(), '_evelia_how_to_use' );

	echo '<h2>' . esc_html__( 'How to Use', 'evelia' ) . '</h2>';
	echo '<div class="evelia-how-to-use-list">';
	foreach ( $steps as $index => $step ) {
		echo '<div class="evelia-usage-step">';
		echo '<span class="evelia-usage-step__index">' . esc_html( $index + 1 ) . '</span>';
		echo '<p>' . esc_html( $step ) . '</p>';
		echo '</div>';
	}
	echo '</div>';

	$before_id = get_post_meta( $product->get_id(), '_evelia_before_image_id', true );
	$after_id  = get_post_meta( $product->get_id(), '_evelia_after_image_id', true );

	if ( $before_id && $after_id ) {
		get_template_part( 'template-parts/content/before-after', null, array(
			'before_id' => $before_id,
			'after_id'  => $after_id,
		) );
	}
}
