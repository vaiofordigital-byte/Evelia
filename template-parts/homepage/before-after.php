<?php
/**
 * Before &amp; after results section (homepage version).
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$evelia_block = evelia_get_option( 'homepage.blocks.before_after', array() );
$evelia_before_id = $evelia_block['image_id'] ?? 0;
$evelia_after_id  = $evelia_block['image_id_2'] ?? 0;

if ( ! $evelia_before_id || ! $evelia_after_id ) {
	return;
}

evelia_homepage_section_open( 'before_after' );
?>
<div class="evelia-container">
	<div class="evelia-section-heading">
		<span class="evelia-eyebrow"><?php echo esc_html( $evelia_block['eyebrow'] ?? __( 'Real Results', 'evelia' ) ); ?></span>
		<h2><?php echo esc_html( $evelia_block['heading'] ?? __( 'See the Difference', 'evelia' ) ); ?></h2>
		<?php if ( ! empty( $evelia_block['subheading'] ) ) : ?>
			<p><?php echo esc_html( $evelia_block['subheading'] ); ?></p>
		<?php endif; ?>
	</div>

	<?php
	get_template_part(
		'template-parts/content/before-after',
		null,
		array(
			'before_id' => $evelia_before_id,
			'after_id'  => $evelia_after_id,
		)
	);
	?>
</div>
<?php
evelia_homepage_section_close();
