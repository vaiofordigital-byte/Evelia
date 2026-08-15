<?php
/**
 * Performance: script loading strategy, asset trimming, caching hints,
 * image optimisation defaults, and WooCommerce script scoping.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Defer/async non-critical front-end scripts. WordPress core supports
 * this natively via the `wp_script_attributes` filter since 6.3.
 *
 * @param array $attributes Script tag attributes.
 * @return array
 */
function evelia_script_loading_strategy( $attributes ) {
	$defer_handles = array( 'evelia-theme', 'evelia-woocommerce', 'comment-reply' );

	if ( isset( $attributes['id'] ) ) {
		$handle = str_replace( '-js', '', $attributes['id'] );

		if ( in_array( $handle, $defer_handles, true ) ) {
			$attributes['defer'] = true;
		}
	}

	return $attributes;
}
add_filter( 'wp_script_attributes', 'evelia_script_loading_strategy' );

/**
 * WooCommerce's own bundled stylesheets (woocommerce-general/layout/
 * smallscreen) are fully superseded by assets/css/woocommerce.css and
 * assets/css/account-cart-checkout.css, which are design-token driven
 * and only enqueued on pages that need them (see inc/enqueue.php).
 * Dequeuing the core styles avoids shipping duplicate, conflicting CSS.
 */
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

/**
 * Belt-and-suspenders removal in case a page already queued the core
 * WooCommerce stylesheets before this filter ran (e.g. via a plugin).
 * Functional scripts (cart fragments, add-to-cart AJAX) are untouched.
 */
function evelia_dequeue_wc_default_styles() {
	if ( function_exists( 'wc_get_page_id' ) ) {
		wp_dequeue_style( 'woocommerce-general' );
		wp_dequeue_style( 'woocommerce-layout' );
		wp_dequeue_style( 'woocommerce-smallscreen' );
	}
}
add_action( 'wp_enqueue_scripts', 'evelia_dequeue_wc_default_styles', 20 );

/**
 * Disable the emoji detection script/style, which loads on every page
 * by default even though very few sites still need it. Note: WordPress
 * theme review guidelines classify removing other core `wp_head` output
 * (the RSD link, generator tag, shortlink, etc.) as plugin-territory
 * functionality, so this theme deliberately leaves those alone - a
 * store owner who wants that can use a dedicated performance/security
 * plugin, which is the correct place for that decision to live.
 */
function evelia_disable_emoji_output() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
}
add_action( 'init', 'evelia_disable_emoji_output' );

/**
 * Add `loading="lazy"` + async `decoding` to all content images that
 * WordPress didn't already mark (defence in depth; core does most of
 * this automatically since 5.5/5.7, this only fills gaps in custom
 * template-part markup).
 *
 * @param string $html Image HTML.
 * @return string
 */
function evelia_lazy_load_images( $html ) {
	if ( false === strpos( $html, 'loading=' ) ) {
		$html = str_replace( '<img ', '<img loading="lazy" decoding="async" ', $html );
	}

	return $html;
}
add_filter( 'wp_get_attachment_image', 'evelia_lazy_load_images' );

/**
 * Preload the LCP-critical hero image on the front page instead of
 * lazy-loading it (lazy-loading the largest above-the-fold image hurts
 * Core Web Vitals more than it helps).
 */
function evelia_preload_hero_image() {
	if ( ! is_front_page() || ! evelia_is_section_enabled( 'hero' ) ) {
		return;
	}

	$hero_image_id = evelia_get_option( 'homepage.hero.image_id' );

	if ( ! $hero_image_id ) {
		return;
	}

	$src = wp_get_attachment_image_url( $hero_image_id, 'evelia-hero' );

	if ( $src ) {
		printf( '<link rel="preload" as="image" href="%s" fetchpriority="high">' . "\n", esc_url( $src ) );
	}
}
add_action( 'wp_head', 'evelia_preload_hero_image', 2 );

/**
 * Add sensible cache-control friendly defaults: version query strings
 * already come from wp_enqueue_* $ver args (theme + WooCommerce
 * updates automatically bust cache); nothing else to do here beyond
 * documenting that full-page caching plugins (WP Super Cache, W3TC,
 * LiteSpeed Cache, etc.) are fully compatible since the theme avoids
 * per-request nonces/inline randomness on cacheable pages.
 */

/**
 * Limit heartbeat API frequency in wp-admin to reduce server load; the
 * Theme Options screen doesn't rely on Heartbeat at all.
 *
 * @param array $settings Heartbeat settings.
 * @return array
 */
function evelia_slow_heartbeat( $settings ) {
	$settings['interval'] = 60;
	return $settings;
}
add_filter( 'heartbeat_settings', 'evelia_slow_heartbeat' );
