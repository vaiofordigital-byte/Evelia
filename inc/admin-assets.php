<?php
/**
 * Shared wp-admin asset loading for every Evelia-authored admin UI:
 * the Theme Options screen and the product "Skincare Details" meta
 * box both use the same media-picker/color-picker/toggle components,
 * so their CSS/JS is loaded from a single place and only on the
 * screens that actually need it.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Determine whether the current admin screen needs Evelia's admin
 * field assets (media uploader, color picker, image field JS).
 *
 * @param string $hook Current admin page hook suffix.
 * @return bool
 */
function evelia_admin_screen_needs_field_assets( $hook ) {
	if ( false !== strpos( (string) $hook, 'evelia-theme-options' ) ) {
		return true;
	}

	$screen = get_current_screen();

	if ( $screen && 'product' === $screen->post_type && in_array( $screen->base, array( 'post', 'edit' ), true ) ) {
		return true;
	}

	return false;
}

/**
 * Enqueue the shared admin field assets.
 *
 * @param string $hook Current admin page hook suffix.
 */
function evelia_enqueue_admin_field_assets( $hook ) {
	if ( ! evelia_admin_screen_needs_field_assets( $hook ) ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_style( 'evelia-admin-theme-options', EVELIA_URI . '/assets/css/admin-theme-options.css', array( 'wp-color-picker' ), EVELIA_VERSION );
	wp_enqueue_script( 'wp-color-picker' );
	wp_enqueue_script( 'jquery-ui-sortable' );
	wp_enqueue_script( 'evelia-admin-theme-options', EVELIA_URI . '/assets/js/admin-theme-options.js', array( 'jquery', 'wp-color-picker', 'jquery-ui-sortable' ), EVELIA_VERSION, true );
}
add_action( 'admin_enqueue_scripts', 'evelia_enqueue_admin_field_assets' );

/**
 * Load a small admin-only stylesheet for the skincare meta box even on
 * screens the shared bundle above doesn't otherwise touch, so its
 * layout still looks correct if a caching/minifier plugin interferes
 * with enqueue order.
 */
function evelia_admin_global_styles() {
	echo '<style>.evelia-meta-box .evelia-meta-field{margin-bottom:16px}.evelia-meta-field--images{display:flex;gap:24px}</style>';
}
add_action( 'admin_head-post.php', 'evelia_admin_global_styles' );
add_action( 'admin_head-post-new.php', 'evelia_admin_global_styles' );
