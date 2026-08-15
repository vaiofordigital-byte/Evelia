<?php
/**
 * Homepage template.
 *
 * Renders the enabled homepage sections in the order configured under
 * Evelia -> Theme Options -> Homepage Sections. Every section is an
 * independent template part; disabling, reordering, or re-theming a
 * section never requires touching this file.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$evelia_sections = evelia_get_homepage_sections();

foreach ( $evelia_sections as $evelia_section ) {
	$evelia_template = 'template-parts/homepage/' . str_replace( '_', '-', $evelia_section['id'] );
	get_template_part( $evelia_template );
}

if ( empty( $evelia_sections ) ) {
	echo '<main class="evelia-main"><div class="evelia-container evelia-section evelia-text-center"><p>' .
		esc_html__( 'All homepage sections are currently turned off. Enable them from Evelia -> Theme Options -> Homepage Sections.', 'evelia' ) .
		'</p></div></main>';
}

get_footer();
