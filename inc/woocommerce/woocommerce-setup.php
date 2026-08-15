<?php
/**
 * WooCommerce theme support, template wrapper hooks, and store-wide
 * behaviour (grid columns, gallery features, checkout tweaks).
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Declare WooCommerce theme support.
 */
function evelia_woocommerce_setup() {
	add_theme_support( 'woocommerce' );

	if ( evelia_get_option( 'product.gallery_zoom', true ) ) {
		add_theme_support( 'wc-product-gallery-zoom' );
	}

	if ( evelia_get_option( 'product.gallery_lightbox', true ) ) {
		add_theme_support( 'wc-product-gallery-lightbox' );
	}

	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'evelia_woocommerce_setup' );

/**
 * Replace WooCommerce's default page wrappers with the theme's own
 * container markup so shop/product/cart/checkout pages sit inside the
 * same header/footer chrome and design-token-driven container width as
 * every other page.
 */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );

function evelia_wc_wrapper_start() {
	echo '<main id="primary" class="evelia-main evelia-woocommerce-main"><div class="evelia-container">';

	if ( function_exists( 'evelia_shop_has_sidebar' ) && evelia_shop_has_sidebar() ) {
		echo '<div class="evelia-shop-layout">';
		echo '<aside class="evelia-shop-filters" id="evelia-shop-filters">';
		evelia_render_shop_filters();
		echo '</aside>';
		echo '<div class="evelia-shop-content">';
	}
}
add_action( 'woocommerce_before_main_content', 'evelia_wc_wrapper_start', 10 );

function evelia_wc_wrapper_end() {
	if ( function_exists( 'evelia_shop_has_sidebar' ) && evelia_shop_has_sidebar() ) {
		echo '</div></div>';
	}

	echo '</div></main>';
}
add_action( 'woocommerce_after_main_content', 'evelia_wc_wrapper_end', 10 );

/**
 * Shop loop columns - kept in sync with Theme Options via CSS grid
 * (assets/css/woocommerce.css), but WooCommerce's own loop-columns
 * filter is also set for compatibility with third-party blocks/widgets
 * that read it directly.
 *
 * @return int
 */
function evelia_wc_loop_columns() {
	return (int) evelia_get_option( 'shop.columns_desktop', 4 );
}
add_filter( 'loop_shop_columns', 'evelia_wc_loop_columns' );

/**
 * Products per page, from Theme Options.
 *
 * @return int
 */
function evelia_wc_products_per_page() {
	return (int) evelia_get_option( 'shop.products_per_page', 16 );
}
add_filter( 'loop_shop_per_page', 'evelia_wc_products_per_page', 20 );

/**
 * Related products count, from Theme Options.
 *
 * @param array $args Related products query args.
 * @return array
 */
function evelia_wc_related_products_args( $args ) {
	$args['posts_per_page'] = (int) evelia_get_option( 'product.related_count', 4 );
	$args['columns']        = (int) evelia_get_option( 'product.related_count', 4 );
	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'evelia_wc_related_products_args' );

/**
 * Hide the "Related products" section entirely when disabled in
 * Theme Options.
 */
function evelia_maybe_remove_related_products() {
	if ( ! evelia_get_option( 'product.show_related', true ) ) {
		remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );
	}

	if ( ! evelia_get_option( 'product.show_upsells', true ) ) {
		remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );
	}
}
add_action( 'wp', 'evelia_maybe_remove_related_products' );

/**
 * On theme activation, provision the "Skin Type" global product
 * attribute (used for filtering + the skin-type badges on the product
 * page) if it doesn't already exist. This is additive only - it never
 * runs again once the attribute exists, and never touches existing
 * store data.
 */
function evelia_provision_skin_type_attribute() {
	if ( ! function_exists( 'wc_create_attribute' ) || ! taxonomy_exists( 'product_attribute' ) ) {
		// WooCommerce not active yet; nothing to provision.
		return;
	}

	global $wpdb;

	$existing = $wpdb->get_var( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$wpdb->prepare(
			"SELECT attribute_id FROM {$wpdb->prefix}woocommerce_attribute_taxonomies WHERE attribute_name = %s",
			'skin-type'
		)
	);

	if ( $existing ) {
		return;
	}

	$attribute_id = wc_create_attribute(
		array(
			'name'         => __( 'Skin Type', 'evelia' ),
			'slug'         => 'skin-type',
			'type'         => 'select',
			'order_by'     => 'menu_order',
			'has_archives' => false,
		)
	);

	if ( is_wp_error( $attribute_id ) || ! $attribute_id ) {
		return;
	}

	delete_transient( 'wc_attribute_taxonomies' );

	$taxonomy = wc_attribute_taxonomy_name( 'skin-type' );

	if ( ! taxonomy_exists( $taxonomy ) ) {
		return;
	}

	$terms = array(
		__( 'All Skin Types', 'evelia' ),
		__( 'Dry', 'evelia' ),
		__( 'Oily', 'evelia' ),
		__( 'Combination', 'evelia' ),
		__( 'Sensitive', 'evelia' ),
		__( 'Normal', 'evelia' ),
	);

	foreach ( $terms as $term ) {
		if ( ! term_exists( $term, $taxonomy ) ) {
			wp_insert_term( $term, $taxonomy );
		}
	}
}
add_action( 'after_switch_theme', 'evelia_provision_skin_type_attribute' );

/**
 * Adjust the number of columns used for the "You may also like"
 * upsell display to match Theme Options.
 */
add_filter(
	'woocommerce_upsell_display_args',
	function ( $args ) {
		$args['columns'] = (int) evelia_get_option( 'product.related_count', 4 );
		return $args;
	}
);

/**
 * Custom breadcrumb wrapper classes so breadcrumbs pick up theme
 * spacing/typography without extra template overrides.
 *
 * @param array $args Breadcrumb args.
 * @return array
 */
function evelia_wc_breadcrumb_args( $args ) {
	$args['wrap_before'] = '<nav class="woocommerce-breadcrumb evelia-breadcrumb">';
	$args['wrap_after']  = '</nav>';
	return $args;
}
add_filter( 'woocommerce_breadcrumb_defaults', 'evelia_wc_breadcrumb_args' );
