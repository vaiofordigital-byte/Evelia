<?php
/**
 * Brand story / about section.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$evelia_block = evelia_get_option( 'homepage.blocks.brand_story', array() );

$evelia_eyebrow    = $evelia_block['eyebrow'] ?? __( 'Our Philosophy', 'evelia' );
$evelia_heading    = $evelia_block['heading'] ?? __( 'Formulated with Intention', 'evelia' );
$evelia_subheading = $evelia_block['subheading'] ?? __( 'Every product begins with a question: does this ingredient truly serve the skin? We partner with dermatologists and formulators to create routines that are as gentle as they are effective - because real results should never come at the expense of your skin barrier.', 'evelia' );
$evelia_btn_text   = $evelia_block['button_text'] ?? __( 'Read Our Story', 'evelia' );
$evelia_btn_link   = $evelia_block['button_link'] ?? home_url( '/about/' );
$evelia_image_id   = $evelia_block['image_id'] ?? 0;

evelia_homepage_section_open( 'brand_story' );
?>
<div class="evelia-container">
	<div class="evelia-brand-story">
		<div class="evelia-brand-story__media">
			<?php if ( $evelia_image_id ) : ?>
				<?php echo wp_get_attachment_image( $evelia_image_id, 'evelia-category' ); ?>
			<?php else : ?>
				<div class="evelia-loading-shimmer" style="width:100%;aspect-ratio:4/5;border-radius:var(--evelia-radius-lg);"></div>
			<?php endif; ?>
		</div>
		<div class="evelia-brand-story__content">
			<span class="evelia-eyebrow"><?php echo esc_html( $evelia_eyebrow ); ?></span>
			<h2><?php echo esc_html( $evelia_heading ); ?></h2>
			<p><?php echo esc_html( $evelia_subheading ); ?></p>
			<?php if ( $evelia_btn_text ) : ?>
				<a class="evelia-btn" href="<?php echo esc_url( $evelia_btn_link ); ?>"><?php echo esc_html( $evelia_btn_text ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</div>
<?php
evelia_homepage_section_close();
