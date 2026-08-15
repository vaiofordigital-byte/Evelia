<?php
/**
 * Hero banner section.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$evelia_block = evelia_get_option( 'homepage.blocks.hero', array() );

$evelia_eyebrow    = $evelia_block['eyebrow'] ?? __( 'Clean Beauty, Elevated', 'evelia' );
$evelia_heading    = $evelia_block['heading'] ?? __( 'Skincare Rituals Worth Repeating', 'evelia' );
$evelia_subheading = $evelia_block['subheading'] ?? __( 'Thoughtfully formulated with clinically-proven actives, so every step of your routine feels like a small luxury.', 'evelia' );
$evelia_btn_text   = $evelia_block['button_text'] ?? __( 'Shop Bestsellers', 'evelia' );
$evelia_btn_link   = $evelia_block['button_link'] ?? ( class_exists( 'WooCommerce' ) ? get_permalink( wc_get_page_id( 'shop' ) ) : home_url( '/' ) );
$evelia_btn2_text  = $evelia_block['button2_text'] ?? __( 'Our Story', 'evelia' );
$evelia_btn2_link  = $evelia_block['button2_link'] ?? home_url( '/about/' );
$evelia_align      = ( $evelia_block['text_align'] ?? 'center' ) === 'start' ? 'evelia-hero--align-start' : '';
$evelia_image_id   = $evelia_block['image_id'] ?? 0;

evelia_homepage_section_open( 'hero' );
?>
<div class="evelia-hero <?php echo esc_attr( $evelia_align ); ?>">
	<div class="evelia-hero__media">
		<?php if ( $evelia_image_id ) : ?>
			<?php echo wp_get_attachment_image( $evelia_image_id, 'evelia-hero', false, array( 'fetchpriority' => 'high' ) ); ?>
		<?php else : ?>
			<div class="evelia-loading-shimmer" style="width:100%;height:100%;"></div>
		<?php endif; ?>
		<div class="evelia-hero__overlay"></div>
	</div>

	<div class="evelia-hero__content">
		<?php if ( $evelia_eyebrow ) : ?>
			<span class="evelia-hero__eyebrow"><?php echo esc_html( $evelia_eyebrow ); ?></span>
		<?php endif; ?>

		<h1><?php echo esc_html( $evelia_heading ); ?></h1>

		<?php if ( $evelia_subheading ) : ?>
			<p><?php echo esc_html( $evelia_subheading ); ?></p>
		<?php endif; ?>

		<div class="evelia-hero__actions">
			<?php if ( $evelia_btn_text ) : ?>
				<a class="evelia-btn evelia-btn--accent" href="<?php echo esc_url( $evelia_btn_link ); ?>"><?php echo esc_html( $evelia_btn_text ); ?></a>
			<?php endif; ?>
			<?php if ( $evelia_btn2_text ) : ?>
				<a class="evelia-btn evelia-btn--outline-light" href="<?php echo esc_url( $evelia_btn2_link ); ?>"><?php echo esc_html( $evelia_btn2_text ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</div>
<?php
evelia_homepage_section_close();
