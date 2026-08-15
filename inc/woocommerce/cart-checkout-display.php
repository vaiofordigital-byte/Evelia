<?php
/**
 * Cart & checkout conversion/UX improvements: free-shipping progress
 * bar, trust badges, cart upsells, and a delivery SMS notice - all
 * controlled from Evelia -> Theme Options -> Cart & Checkout.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Free shipping progress bar above the cart table.
 */
function evelia_render_free_shipping_bar() {
	if ( ! evelia_get_option( 'cart_checkout.show_free_shipping_bar', true ) || ! function_exists( 'WC' ) ) {
		return;
	}

	$threshold = (float) evelia_get_option( 'cart_checkout.free_shipping_threshold', 300 );

	if ( $threshold <= 0 ) {
		return;
	}

	$subtotal  = (float) WC()->cart->get_subtotal();
	$remaining = max( 0, $threshold - $subtotal );
	$percent   = min( 100, ( $subtotal / $threshold ) * 100 );
	?>
	<div class="evelia-free-shipping-bar">
		<div class="evelia-free-shipping-bar__track">
			<div class="evelia-free-shipping-bar__fill" style="width:<?php echo esc_attr( round( $percent ) ); ?>%"></div>
		</div>
		<p class="evelia-free-shipping-bar__text">
			<?php if ( $remaining > 0 ) : ?>
				<?php
				printf(
					/* translators: %s: remaining amount formatted as currency. */
					esc_html__( 'Add %s more to unlock free shipping!', 'evelia' ),
					wp_kses_post( wc_price( $remaining ) )
				);
				?>
			<?php else : ?>
				<?php esc_html_e( 'You have unlocked free shipping!', 'evelia' ); ?>
			<?php endif; ?>
		</p>
	</div>
	<?php
}
add_action( 'woocommerce_before_cart', 'evelia_render_free_shipping_bar' );
add_action( 'woocommerce_before_checkout_form', 'evelia_render_free_shipping_bar', 5 );

/**
 * Trust badge strip on the cart page.
 */
function evelia_render_cart_trust_strip() {
	evelia_render_trust_badge_strip( 'evelia-cart-trust-strip' );
}
add_action( 'woocommerce_after_cart', 'evelia_render_cart_trust_strip' );

/**
 * Trust badge strip near the checkout payment section.
 */
function evelia_render_checkout_trust_strip() {
	if ( ! evelia_get_option( 'cart_checkout.show_trust_badges_checkout', true ) ) {
		return;
	}

	evelia_render_trust_badge_strip( 'evelia-checkout-trust-strip' );
}
add_action( 'woocommerce_review_order_before_submit', 'evelia_render_checkout_trust_strip' );

/**
 * Shared trust badge renderer for cart + checkout.
 *
 * @param string $wrapper_class Wrapper CSS class.
 */
function evelia_render_trust_badge_strip( $wrapper_class ) {
	$badges = array_filter(
		array(
			evelia_get_option( 'cart_checkout.trust_badge_1' ),
			evelia_get_option( 'cart_checkout.trust_badge_2' ),
			evelia_get_option( 'cart_checkout.trust_badge_3' ),
		)
	);

	if ( empty( $badges ) ) {
		return;
	}

	echo '<div class="' . esc_attr( $wrapper_class ) . '">';
	foreach ( $badges as $badge ) {
		echo '<span>';
		evelia_icon( 'shield', array( 'width' => 16, 'height' => 16 ) );
		echo esc_html( $badge );
		echo '</span>';
	}
	echo '</div>';
}

/**
 * "You may also like" upsell rail on the cart page.
 */
function evelia_render_cart_upsells() {
	if ( ! evelia_get_option( 'cart_checkout.show_cart_upsells', true ) ) {
		return;
	}

	if ( WC()->cart->is_empty() ) {
		return;
	}

	$cross_sells = array_filter( array_map( 'wc_get_product', WC()->cart->get_cross_sells() ) );

	if ( empty( $cross_sells ) ) {
		return;
	}

	echo '<div class="evelia-cart-upsells">';
	echo '<h2 class="evelia-product-rail__heading">' . esc_html__( 'You may also like', 'evelia' ) . '</h2>';
	echo '<ul class="evelia-shop-grid">';

	foreach ( array_slice( $cross_sells, 0, 4 ) as $evelia_cross_sell ) {
		$post_object = get_post( $evelia_cross_sell->get_id() );
		if ( ! $post_object ) {
			continue;
		}
		$GLOBALS['post'] = $post_object; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- required by wc_get_template_part to resolve the correct product context.
		setup_postdata( $post_object );
		wc_get_template_part( 'content', 'product' );
	}

	echo '</ul>';
	echo '</div>';
	wp_reset_postdata();
}
add_action( 'woocommerce_after_cart', 'evelia_render_cart_upsells', 5 );

/**
 * Delivery SMS notice under the phone field at checkout.
 *
 * @param array $fields Checkout fields.
 * @return array
 */
function evelia_checkout_phone_notice( $fields ) {
	if ( evelia_get_option( 'cart_checkout.require_phone_verification_note', true ) && isset( $fields['billing']['billing_phone'] ) ) {
		$fields['billing']['billing_phone']['description'] = __( 'We will send delivery updates to this number by SMS.', 'evelia' );
	}

	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'evelia_checkout_phone_notice' );
