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
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function evelia_customize_register( $wp_customize ) {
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
 * Minimal custom control that renders a link/button instead of an
 * input - used purely to guide users to the real options screen.
 */
class Evelia_Customize_Link_Control extends WP_Customize_Control {
	/**
	 * Render the control content.
	 */
	public function render_content() {
		printf(
			'<p>%s</p><a class="button button-primary" href="%s">%s</a>',
			esc_html__( 'Header layouts, homepage sections, product/shop page controls, cart & checkout UX, global design tokens, and Saudi Business Verification are all managed in one fast, dedicated screen.', 'evelia' ),
			esc_url( admin_url( 'admin.php?page=evelia-theme-options' ) ),
			esc_html__( 'Open Theme Options', 'evelia' )
		);
	}
}

/**
 * Output the custom logo/site icon/background exactly as WordPress
 * core would - no extra work needed since `add_theme_support` in
 * inc/setup.php already wires these up; this function exists only to
 * document that Site Identity is intentionally left to core.
 */
