<?php
/**
 * Shop-by-category grid, pulled from real WooCommerce product
 * categories (their name/image/link) so this section never goes stale.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

$evelia_block = evelia_get_option( 'homepage.blocks.categories', array() );
$evelia_count = (int) ( $evelia_block['item_count'] ?? 6 );

$evelia_categories = get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
		'number'     => $evelia_count,
		'parent'     => 0,
	)
);

if ( empty( $evelia_categories ) || is_wp_error( $evelia_categories ) ) {
	return;
}

evelia_homepage_section_open( 'categories' );
?>
<div class="evelia-container">
	<div class="evelia-section-heading">
		<span class="evelia-eyebrow"><?php echo esc_html( $evelia_block['eyebrow'] ?? __( 'Explore', 'evelia' ) ); ?></span>
		<h2><?php echo esc_html( $evelia_block['heading'] ?? __( 'Shop by Category', 'evelia' ) ); ?></h2>
		<?php if ( ! empty( $evelia_block['subheading'] ) ) : ?>
			<p><?php echo esc_html( $evelia_block['subheading'] ); ?></p>
		<?php endif; ?>
	</div>

	<div class="evelia-grid evelia-grid--<?php echo esc_attr( min( 4, max( 2, count( $evelia_categories ) ) ) ); ?>">
		<?php foreach ( $evelia_categories as $evelia_category ) :
			$evelia_thumb_id  = get_term_meta( $evelia_category->term_id, 'thumbnail_id', true );
			$evelia_image_url = $evelia_thumb_id ? wp_get_attachment_image_url( $evelia_thumb_id, 'evelia-category' ) : wc_placeholder_img_src( 'evelia-category' );
			?>
			<a class="evelia-category-card" href="<?php echo esc_url( get_term_link( $evelia_category ) ); ?>">
				<img src="<?php echo esc_url( $evelia_image_url ); ?>" alt="<?php echo esc_attr( $evelia_category->name ); ?>" loading="lazy" decoding="async">
				<span class="evelia-category-card__label"><?php echo esc_html( $evelia_category->name ); ?></span>
			</a>
		<?php endforeach; ?>
	</div>
</div>
<?php
evelia_homepage_section_close();
