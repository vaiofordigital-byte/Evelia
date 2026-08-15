<?php
/**
 * Ingredients highlight section - a row of "hero ingredient" chips.
 * Content is fully editable; falls back to tasteful skincare defaults.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$evelia_block = evelia_get_option( 'homepage.blocks.ingredients_highlight', array() );

$evelia_default_ingredients = array(
	__( 'Hyaluronic Acid', 'evelia' ),
	__( 'Niacinamide', 'evelia' ),
	__( 'Vitamin C', 'evelia' ),
	__( 'Peptides', 'evelia' ),
	__( 'Squalane', 'evelia' ),
);

evelia_homepage_section_open( 'ingredients_highlight' );
?>
<div class="evelia-container">
	<div class="evelia-section-heading">
		<span class="evelia-eyebrow"><?php echo esc_html( $evelia_block['eyebrow'] ?? __( 'What Goes In', 'evelia' ) ); ?></span>
		<h2><?php echo esc_html( $evelia_block['heading'] ?? __( 'Ingredients We Believe In', 'evelia' ) ); ?></h2>
		<?php if ( ! empty( $evelia_block['subheading'] ) ) : ?>
			<p><?php echo esc_html( $evelia_block['subheading'] ); ?></p>
		<?php endif; ?>
	</div>

	<div class="evelia-ingredients-highlight">
		<?php foreach ( $evelia_default_ingredients as $evelia_ingredient ) : ?>
			<div class="evelia-ingredient-chip">
				<?php evelia_icon( 'leaf', array( 'width' => 28, 'height' => 28 ) ); ?>
				<p><?php echo esc_html( $evelia_ingredient ); ?></p>
			</div>
		<?php endforeach; ?>
	</div>
</div>
<?php
evelia_homepage_section_close();
