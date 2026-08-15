<?php
/**
 * Interactive before/after image comparison slider.
 *
 * Expects $args = array( 'before_id' => int, 'after_id' => int,
 * 'before_label' => string, 'after_label' => string ).
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$evelia_before_id    = $args['before_id'] ?? 0;
$evelia_after_id     = $args['after_id'] ?? 0;
$evelia_before_label = $args['before_label'] ?? __( 'Before', 'evelia' );
$evelia_after_label  = $args['after_label'] ?? __( 'After', 'evelia' );

if ( ! $evelia_before_id || ! $evelia_after_id ) {
	return;
}
?>
<div class="evelia-before-after" data-evelia-before-after>
	<div class="evelia-before-after__before">
		<?php echo wp_get_attachment_image( $evelia_before_id, 'evelia-category', false, array( 'alt' => esc_attr( $evelia_before_label ) ) ); ?>
	</div>
	<div class="evelia-before-after__after">
		<?php echo wp_get_attachment_image( $evelia_after_id, 'evelia-category', false, array( 'alt' => esc_attr( $evelia_after_label ) ) ); ?>
	</div>
	<span class="evelia-before-after__label evelia-before-after__label--before"><?php echo esc_html( $evelia_before_label ); ?></span>
	<span class="evelia-before-after__label evelia-before-after__label--after"><?php echo esc_html( $evelia_after_label ); ?></span>
	<div class="evelia-before-after__handle"></div>
	<input type="range" class="evelia-before-after__slider" min="0" max="100" value="50" aria-label="<?php esc_attr_e( 'Drag to compare before and after', 'evelia' ); ?>">
</div>
