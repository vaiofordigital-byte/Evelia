<?php
/**
 * Saudi Business Verification (official government seal) integration.
 *
 * Settings live under Evelia -> Theme Options -> Saudi Business
 * Verification (see fields.php, tab key `saudi_business`). This module
 * only ever prints the official script and container exactly as
 * issued by authenticate.saudibusiness.gov.sa - it does not alter the
 * seal's own design, styling, or behaviour in any way. The theme only
 * controls *placement* on the page via a small CSS wrapper.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Print the official seal script + container in the footer when
 * enabled and a token has been configured.
 */
function evelia_render_saudi_business_seal() {
	if ( ! evelia_get_option( 'saudi_business.enabled', false ) ) {
		return;
	}

	$token = evelia_get_option( 'saudi_business.seal_token', '' );

	if ( empty( $token ) ) {
		return;
	}

	$position = evelia_get_option( 'saudi_business.position', 'bottom-left' );

	$style_vars = evelia_saudi_business_position_styles( $position );

	$wrapper_class = 'sbc-verify-seal-wrapper';
	if ( ! evelia_get_option( 'saudi_business.hide_on_mobile', true ) ) {
		$wrapper_class .= ' evelia-sbc-no-mobile-shrink';
	}

	echo '<script src="https://authenticate.saudibusiness.gov.sa/EAuthSealApi/seal.js" async></script>' . "\n";

	printf(
		'<div class="%1$s"%2$s><div class="sbc-verify-seal" data-token="%3$s" data-position="%4$s"></div></div>' . "\n",
		esc_attr( $wrapper_class ),
		$style_vars ? ' style="' . esc_attr( $style_vars ) . '"' : '',
		esc_attr( $token ),
		esc_attr( evelia_saudi_business_public_position( $position ) )
	);
}
add_action( 'wp_footer', 'evelia_render_saudi_business_seal', 100 );

/**
 * Translate the theme's position choice to the seal widget's own
 * `data-position` vocabulary, which only documents bottom-left /
 * bottom-right; "custom" placement is achieved purely through the
 * wrapper's inline CSS offsets so the seal's own script still receives
 * a supported value.
 *
 * @param string $position Theme Options position value.
 * @return string
 */
function evelia_saudi_business_public_position( $position ) {
	if ( 'bottom-right' === $position ) {
		return 'bottom-right';
	}

	if ( 'custom' === $position ) {
		return 'custom' === evelia_get_option( 'saudi_business.custom_side', 'left' ) ? 'bottom-left' : 'bottom-right';
	}

	return 'bottom-left';
}

/**
 * Build the inline CSS custom properties that position the wrapper.
 *
 * @param string $position Theme Options position value.
 * @return string
 */
function evelia_saudi_business_position_styles( $position ) {
	if ( 'custom' !== $position ) {
		return '';
	}

	$x    = evelia_sanitize_int_range( evelia_get_option( 'saudi_business.custom_offset_x', 16 ), 0, 400, 16 );
	$y    = evelia_sanitize_int_range( evelia_get_option( 'saudi_business.custom_offset_y', 16 ), 0, 400, 16 );
	$side = evelia_get_option( 'saudi_business.custom_side', 'left' );

	$declarations = array( '--evelia-sbc-bottom:' . $y . 'px' );

	if ( 'right' === $side ) {
		$declarations[] = '--evelia-sbc-right:' . $x . 'px';
		$declarations[] = '--evelia-sbc-left:auto';
	} else {
		$declarations[] = '--evelia-sbc-left:' . $x . 'px';
	}

	return implode( ';', $declarations );
}
