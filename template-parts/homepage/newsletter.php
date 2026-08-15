<?php
/**
 * Homepage newsletter signup section.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$evelia_block = evelia_get_option( 'homepage.blocks.newsletter', array() );

evelia_homepage_section_open( 'newsletter' );
?>
<div class="evelia-container evelia-container--narrow">
	<div class="evelia-newsletter">
		<h2><?php echo esc_html( $evelia_block['heading'] ?? __( 'Join the Evelia Circle', 'evelia' ) ); ?></h2>
		<p><?php echo esc_html( $evelia_block['subheading'] ?? __( 'Be first to know about new launches, restocks, and members-only offers.', 'evelia' ) ); ?></p>
		<?php get_template_part( 'template-parts/homepage/newsletter-form' ); ?>
	</div>
</div>
<?php
evelia_homepage_section_close();
