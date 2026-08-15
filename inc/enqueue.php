<?php
/**
 * Asset registration/enqueueing and Theme-Options-driven dynamic CSS.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue theme stylesheets and scripts on the front end.
 */
function evelia_enqueue_assets() {
	$ver = EVELIA_VERSION;

	wp_enqueue_style( 'evelia-style', get_stylesheet_uri(), array(), $ver );
	wp_enqueue_style( 'evelia-variables', EVELIA_URI . '/assets/css/variables.css', array( 'evelia-style' ), $ver );
	wp_enqueue_style( 'evelia-base', EVELIA_URI . '/assets/css/base.css', array( 'evelia-variables' ), $ver );
	wp_enqueue_style( 'evelia-layout', EVELIA_URI . '/assets/css/layout.css', array( 'evelia-base' ), $ver );
	wp_enqueue_style( 'evelia-buttons-forms', EVELIA_URI . '/assets/css/buttons-forms.css', array( 'evelia-base' ), $ver );
	wp_enqueue_style( 'evelia-header', EVELIA_URI . '/assets/css/header.css', array( 'evelia-base' ), $ver );
	wp_enqueue_style( 'evelia-footer', EVELIA_URI . '/assets/css/footer.css', array( 'evelia-base' ), $ver );
	wp_enqueue_style( 'evelia-utilities', EVELIA_URI . '/assets/css/utilities.css', array( 'evelia-base' ), $ver );

	if ( is_front_page() && ! is_home() ) {
		wp_enqueue_style( 'evelia-homepage', EVELIA_URI . '/assets/css/homepage.css', array( 'evelia-layout' ), $ver );
	}

	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_style( 'evelia-woocommerce', EVELIA_URI . '/assets/css/woocommerce.css', array( 'evelia-layout' ), $ver );
		wp_enqueue_style( 'evelia-account-cart-checkout', EVELIA_URI . '/assets/css/account-cart-checkout.css', array( 'evelia-woocommerce' ), $ver );

		if ( is_product() ) {
			wp_enqueue_style( 'evelia-product-single', EVELIA_URI . '/assets/css/product-single.css', array( 'evelia-woocommerce' ), $ver );
		}
	}

	evelia_enqueue_fonts();

	/*
	 * Explicit RTL stylesheet. WordPress core's automatic "-rtl.css"
	 * swap only applies to stylesheets that opt in via
	 * `wp_style_add_data( $handle, 'rtl', 'replace' )`, so this theme
	 * enqueues its own rtl.css directly whenever `is_rtl()` is true
	 * (Arabic locale or any other RTL language), loaded last so its
	 * logical-property-friendly overrides always win.
	 */
	if ( is_rtl() ) {
		wp_enqueue_style( 'evelia-rtl', EVELIA_URI . '/rtl.css', array( 'evelia-utilities' ), $ver );
	}

	// Front-end behaviour: sticky header, mobile menu, announcement bar dismiss, reveal animations.
	wp_enqueue_script( 'evelia-theme', EVELIA_URI . '/assets/js/theme.js', array(), $ver, true );

	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_script( 'evelia-woocommerce', EVELIA_URI . '/assets/js/woocommerce.js', array( 'jquery' ), $ver, true );
		wp_localize_script(
			'evelia-woocommerce',
			'eveliaWC',
			array(
				'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
				'nonce'        => wp_create_nonce( 'evelia-wc-nonce' ),
				'i18n'         => array(
					'addedToCart' => esc_html__( 'Added to cart', 'evelia' ),
					'view'        => esc_html__( 'View', 'evelia' ),
				),
			)
		);
	}

	if ( is_singular( 'post' ) && comments_open() ) {
		wp_enqueue_script( 'comment-reply' );
	}

	// Dynamic CSS from Theme Options - printed after static files so it wins on source order.
	wp_add_inline_style( 'evelia-variables', evelia_get_dynamic_css() );
}
add_action( 'wp_enqueue_scripts', 'evelia_enqueue_assets' );

/**
 * Load heading/body/Arabic web fonts.
 *
 * Uses Google Fonts by default (documented, easy to self-host instead
 * via the `evelia_fonts_url` filter for privacy/performance-conscious
 * installs). A `preconnect` hint keeps the extra origin cheap.
 */
function evelia_enqueue_fonts() {
	$font_url = apply_filters(
		'evelia_fonts_url',
		'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Jost:wght@400;500;600;700&family=Tajawal:wght@400;500;700&display=swap'
	);

	if ( empty( $font_url ) ) {
		return;
	}

	wp_enqueue_style( 'evelia-fonts', $font_url, array(), null );
}
add_action( 'wp_head', 'evelia_font_preconnect', 1 );

/**
 * Print a preconnect hint for the fonts host.
 */
function evelia_font_preconnect() {
	if ( ! apply_filters( 'evelia_fonts_url', true ) ) {
		return;
	}
	echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}

/**
 * Enqueue the block editor stylesheet so Gutenberg content matches the
 * front end.
 */
function evelia_block_editor_assets() {
	wp_enqueue_style( 'evelia-editor-style', EVELIA_URI . '/assets/css/editor-style.css', array(), EVELIA_VERSION );
}
add_action( 'enqueue_block_editor_assets', 'evelia_block_editor_assets' );

/**
 * Build the `:root { --evelia-...: ...; }` block from Theme Options.
 *
 * This is the single bridge between "store owner changed a setting in
 * wp-admin" and "the front end looks different" - no page reload of a
 * generated physical CSS file is required, and there is nothing to
 * regenerate/cache-bust beyond normal page caching.
 *
 * @return string
 */
function evelia_get_dynamic_css() {
	$colors = evelia_get_option( 'design.colors', array() );
	$type   = evelia_get_option( 'design.typography', array() );
	$layout = evelia_get_option( 'design.layout', array() );
	$header = evelia_get_option( 'header', array() );
	$shop   = evelia_get_option( 'shop', array() );
	$button = evelia_get_option( 'design.buttons', array() );

	$map = array(
		'--evelia-color-primary'      => $colors['primary'] ?? null,
		'--evelia-color-primary-dark' => $colors['primary_dark'] ?? null,
		'--evelia-color-secondary'    => $colors['secondary'] ?? null,
		'--evelia-color-accent'       => $colors['accent'] ?? null,
		'--evelia-color-text'         => $colors['text'] ?? null,
		'--evelia-color-text-light'   => $colors['text_light'] ?? null,
		'--evelia-color-background'   => $colors['background'] ?? null,
		'--evelia-color-surface'      => $colors['surface'] ?? null,
		'--evelia-color-border'       => $colors['border'] ?? null,
		'--evelia-font-heading'       => evelia_font_stack( $type['heading_font'] ?? '' ),
		'--evelia-font-body'          => evelia_font_stack( $type['body_font'] ?? '' ),
		'--evelia-font-size-base'          => evelia_unit( $type['font_size_desktop'] ?? null, 'px' ),
		'--evelia-font-size-base-tablet'   => evelia_unit( $type['font_size_tablet'] ?? null, 'px' ),
		'--evelia-font-size-base-mobile'   => evelia_unit( $type['font_size_mobile'] ?? null, 'px' ),
		'--evelia-container-width'    => evelia_unit( $layout['container_width'] ?? null, 'px' ),
		'--evelia-radius-md'          => evelia_unit( $layout['radius'] ?? null, 'px' ),
		'--evelia-card-radius'        => evelia_unit( $layout['card_radius'] ?? null, 'px' ),
		'--evelia-btn-radius'         => evelia_unit( $button['radius'] ?? null, 'px' ),
		'--evelia-header-height'          => evelia_unit( $header['height_desktop'] ?? null, 'px' ),
		'--evelia-header-height-mobile'   => evelia_unit( $header['height_mobile'] ?? null, 'px' ),
		'--evelia-logo-height'            => evelia_unit( $header['logo_height_desktop'] ?? null, 'px' ),
		'--evelia-announcement-bg'    => $header['announcement_bg'] ?? null,
		'--evelia-announcement-color' => $header['announcement_color'] ?? null,
		'--evelia-header-bg'          => $header['background'] ?? null,
		'--evelia-shop-columns-desktop' => $shop['columns_desktop'] ?? null,
		'--evelia-shop-columns-tablet'  => $shop['columns_tablet'] ?? null,
		'--evelia-shop-columns-mobile'  => $shop['columns_mobile'] ?? null,
		'--evelia-shop-gap'             => evelia_unit( $shop['grid_gap'] ?? null, 'px' ),
	);

	$declarations = array();

	foreach ( $map as $property => $value ) {
		if ( null === $value || '' === $value ) {
			continue;
		}
		$declarations[] = $property . ':' . evelia_sanitize_css_value( $value ) . ';';
	}

	$css = '';

	if ( ! empty( $declarations ) ) {
		$css .= ':root{' . implode( '', $declarations ) . '}';
	}

	$mobile_logo_height = evelia_unit( $header['logo_height_mobile'] ?? null, 'px' );
	if ( $mobile_logo_height ) {
		$css .= '@media (max-width:600px){:root{--evelia-logo-height:' . evelia_sanitize_css_value( $mobile_logo_height ) . ';}}';
	}

	return $css;
}

/**
 * Very small CSS-value allow-list sanitizer: numbers+unit, hex colors,
 * rgb()/rgba(), and quoted font stacks only. Rejects anything else to
 * keep the inline <style> injection point safe even though the value
 * ultimately originates from an already-capability-gated admin form.
 *
 * @param string $value Raw value.
 * @return string
 */
function evelia_sanitize_css_value( $value ) {
	$value = (string) $value;

	if ( preg_match( '/^[a-zA-Z0-9"\',.\-\s#%()]+$/', $value ) ) {
		return $value;
	}

	return '';
}

/**
 * Turn a numeric setting into a CSS length, or pass through if it's
 * already a font stack/color string.
 *
 * @param mixed  $value Raw value.
 * @param string $unit  Unit to append when value is purely numeric.
 * @return string|null
 */
function evelia_unit( $value, $unit = 'px' ) {
	if ( null === $value || '' === $value ) {
		return null;
	}

	if ( is_numeric( $value ) ) {
		return $value . $unit;
	}

	return $value;
}

/**
 * Map a font choice key to a full font-family stack.
 *
 * @param string $key Font option key.
 * @return string|null
 */
function evelia_font_stack( $key ) {
	$fonts = array(
		'playfair' => '"Playfair Display", Georgia, serif',
		'jost'     => '"Jost", "Helvetica Neue", Arial, sans-serif',
		'poppins'  => '"Poppins", "Helvetica Neue", Arial, sans-serif',
		'tajawal'  => '"Tajawal", "Segoe UI", Tahoma, sans-serif',
		'system'   => '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif',
	);

	return $fonts[ $key ] ?? null;
}
