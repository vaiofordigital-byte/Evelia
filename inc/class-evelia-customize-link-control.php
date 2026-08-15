<?php
/**
 * Customizer "link out to Theme Options" control.
 *
 * Isolated in its own file (loaded only from within `customize_register`,
 * see inc/customizer.php) because it extends `WP_Customize_Control`,
 * which WordPress only autoloads during an actual Customizer request.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( class_exists( 'Evelia_Customize_Link_Control' ) || ! class_exists( 'WP_Customize_Control' ) ) {
	return;
}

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
