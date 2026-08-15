<?php
/**
 * Evelia theme bootstrap.
 *
 * Loads every module the theme is made of. Each module lives in its own
 * file under inc/ so the codebase stays easy to navigate and extend -
 * the same "one concern per file" discipline the original React project
 * used for components.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Disallow direct access.
}

define( 'EVELIA_VERSION', '1.0.0' );
define( 'EVELIA_DIR', get_template_directory() );
define( 'EVELIA_URI', get_template_directory_uri() );
define( 'EVELIA_MIN_PHP', '7.4' );

/**
 * Guard rail: make sure the environment satisfies the theme's minimum
 * requirements before anything else runs, and fail loudly but safely
 * (no white screen) if it doesn't.
 */
function evelia_requirements_notice() {
	if ( version_compare( PHP_VERSION, EVELIA_MIN_PHP, '<' ) ) {
		echo '<div class="notice notice-error"><p>' .
			sprintf(
				/* translators: 1: required PHP version, 2: current PHP version. */
				esc_html__( 'Evelia requires PHP %1$s or higher. Your server is running PHP %2$s. Please ask your host to upgrade PHP.', 'evelia' ),
				esc_html( EVELIA_MIN_PHP ),
				esc_html( PHP_VERSION )
			) . '</p></div>';
	}

	if ( ! class_exists( 'WooCommerce' ) ) {
		echo '<div class="notice notice-warning"><p>' .
			esc_html__( 'Evelia is built for WooCommerce. Please install and activate the WooCommerce plugin to unlock the full shopping experience (shop, cart, checkout, product pages).', 'evelia' ) .
			'</p></div>';
	}
}
add_action( 'admin_notices', 'evelia_requirements_notice' );

/**
 * Core module loader. Order matters: setup/helpers first, then features
 * that depend on them (WooCommerce, theme options, Saudi Business seal).
 */
$evelia_includes = array(
	'inc/template-tags.php',
	'inc/setup.php',
	'inc/enqueue.php',
	'inc/newsletter.php',
	'inc/performance.php',
	'inc/security.php',
	'inc/seo.php',
	'inc/customizer.php',
	'inc/blocks.php',
	'inc/admin-assets.php',
	'inc/theme-options/class-evelia-theme-options.php',
	'inc/theme-options/fields.php',
	'inc/theme-options/render-helpers.php',
	'inc/woocommerce/woocommerce-setup.php',
	'inc/woocommerce/product-fields.php',
	'inc/woocommerce/product-display.php',
	'inc/woocommerce/shop-display.php',
	'inc/woocommerce/cart-checkout-display.php',
	'inc/saudi-business/class-saudi-business-verification.php',
);

foreach ( $evelia_includes as $evelia_file ) {
	$evelia_path = EVELIA_DIR . '/' . $evelia_file;

	if ( is_readable( $evelia_path ) ) {
		require_once $evelia_path;
	}
}
unset( $evelia_includes, $evelia_file, $evelia_path );
