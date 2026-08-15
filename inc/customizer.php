<?php
/**
 * Native WordPress Customizer integration.
 *
 * Deliberately minimal (see MIGRATION_PLAN.md, "Advanced Customization
 * System"): the Customizer only hosts what WordPress users expect to
 * find there (Site Identity - logo, title, tagline, site icon) plus a
 * one-click deep link into the full Evelia Theme Options screen. The
 * hundreds of design/layout/content controls live in a dedicated admin
 * page instead, which avoids the live-preview `postMessage` overhead
 * that makes Customizer-based frameworks feel slow with large option
 * counts.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register a single, unobtrusive Customizer panel that links out to
 * the full Theme Options screen, and keep Site Identity active.
 *
 * The custom control class is only defined once we're actually inside
 * a Customizer request, because `WP_Customize_Control` itself is only
 * autoloaded by WordPress core at that point - defining a class that
 * extends it any earlier (e.g. on a plain front-end request or WP-CLI
 * bootstrap) would fatal.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function evelia_customize_register( $wp_customize ) {
	require_once EVELIA_DIR . '/inc/class-evelia-customize-link-control.php';

	$wp_customize->add_setting(
		'evelia_options_link_notice',
		array(
			'sanitize_callback' => '__return_empty_string',
		)
	);

	$wp_customize->add_section(
		'evelia_options_link_section',
		array(
			'title'    => __( 'Evelia Theme Options', 'evelia' ),
			'priority' => 1,
		)
	);

	$wp_customize->add_control(
		new Evelia_Customize_Link_Control(
			$wp_customize,
			'evelia_options_link_control',
			array(
				'section'  => 'evelia_options_link_section',
				'settings' => 'evelia_options_link_notice',
			)
		)
	);
}
add_action( 'customize_register', 'evelia_customize_register' );

/**
 * Output the custom logo/site icon/background exactly as WordPress
 * core would - no extra work needed since `add_theme_support` in
 * inc/setup.php already wires these up; this function exists only to
 * document that Site Identity is intentionally left to core.
 */
