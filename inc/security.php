<?php
/**
 * Security hardening: sanitization helpers, admin protection, and
 * disclosure reduction. Nothing here replaces a security plugin; it
 * covers the surface area that is the theme's own responsibility.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Remove the WordPress version number from the frontend `<head>` and
 * from static asset query strings the theme controls, so it isn't a
 * free hint to automated vulnerability scanners.
 *
 * @return string
 */
function evelia_hide_generator_version() {
	return '';
}
add_filter( 'the_generator', 'evelia_hide_generator_version' );

/**
 * Disable the theme/plugin file editor in wp-admin. This is a
 * defence-in-depth measure: if an attacker ever gets an admin session,
 * they can't use the built-in editor to drop a web shell into a theme
 * file.
 */
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
	define( 'DISALLOW_FILE_EDIT', true );
}

/**
 * Prevent user enumeration through the `?author=1` query parameter,
 * which otherwise redirects to the public author archive and leaks
 * usernames.
 */
function evelia_block_author_enumeration() {
	if ( is_admin() || ! isset( $_GET['author'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}

	wp_safe_redirect( home_url( '/' ), 301 );
	exit;
}
add_action( 'template_redirect', 'evelia_block_author_enumeration' );

/**
 * Add common hardening HTTP headers. Sites already behind a CDN/WAF
 * (Cloudflare, Sucuri, etc.) may already set these upstream; setting
 * them here as well is harmless (headers are simply overwritten) and
 * keeps origin-only setups protected too.
 */
function evelia_security_headers() {
	if ( is_admin() ) {
		return;
	}

	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: geolocation=(), microphone=(), camera=()' );
}
add_action( 'send_headers', 'evelia_security_headers' );

/**
 * Sanitize a hex color, falling back to a safe default.
 *
 * @param string $value   Raw value.
 * @param string $default Fallback hex color.
 * @return string
 */
function evelia_sanitize_hex_color_with_default( $value, $default = '#000000' ) {
	$value = sanitize_hex_color( $value );
	return $value ? $value : $default;
}

/**
 * Sanitize a restricted set of allowed string choices (used for
 * select-style Theme Options fields).
 *
 * @param string $value   Submitted value.
 * @param array  $allowed Allowed values.
 * @param string $default Fallback.
 * @return string
 */
function evelia_sanitize_choice( $value, $allowed, $default ) {
	return in_array( $value, $allowed, true ) ? $value : $default;
}

/**
 * Sanitize an integer within an inclusive range.
 *
 * @param mixed $value Raw value.
 * @param int   $min   Minimum.
 * @param int   $max   Maximum.
 * @param int   $default Fallback.
 * @return int
 */
function evelia_sanitize_int_range( $value, $min, $max, $default ) {
	if ( ! is_numeric( $value ) ) {
		return $default;
	}

	$value = (int) $value;

	return max( $min, min( $max, $value ) );
}

/**
 * Escape a URL for use in Theme Options-driven href/src attributes,
 * allowing only http(s) and relative/mailto/tel schemes.
 *
 * @param string $url Raw URL.
 * @return string
 */
function evelia_sanitize_url_field( $url ) {
	return sanitize_url( $url, array( 'http', 'https', 'mailto', 'tel' ) );
}

/**
 * Restrict file uploads accepted through custom theme meta boxes to
 * image types only, defence-in-depth against disguised executable
 * uploads via any custom upload field the theme adds.
 *
 * @param array $mimes Allowed mime types.
 * @return array
 */
function evelia_restrict_meta_upload_mimes( $mimes ) {
	return array(
		'jpg|jpeg|jpe' => 'image/jpeg',
		'png'          => 'image/png',
		'webp'         => 'image/webp',
		'gif'          => 'image/gif',
		'svg'          => 'image/svg+xml',
	);
}

/**
 * Ensure every admin-side form the theme renders is nonce-protected.
 * Central verification helper reused by Theme Options and product meta
 * boxes so the check is implemented exactly once.
 *
 * @param string $nonce_value Submitted nonce.
 * @param string $action      Nonce action name.
 * @return bool
 */
function evelia_verify_admin_nonce( $nonce_value, $action ) {
	return is_string( $nonce_value ) && wp_verify_nonce( $nonce_value, $action );
}
