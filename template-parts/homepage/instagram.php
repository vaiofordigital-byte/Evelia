<?php
/**
 * Instagram-style image strip. Uses the images configured for this
 * section in Theme Options; falls back to the most recent product
 * images so the section never renders empty on a fresh install.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$evelia_block = evelia_get_option( 'homepage.blocks.instagram', array() );
$evelia_ids   = array_filter( array_map( 'absint', explode( ',', (string) ( $evelia_block['gallery_ids'] ?? '' ) ) ) );

if ( empty( $evelia_ids ) && class_exists( 'WooCommerce' ) ) {
	$evelia_fallback_products = get_posts(
		array(
			'post_type'      => 'product',
			'posts_per_page' => 6,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'fields'         => 'ids',
		)
	);

	foreach ( $evelia_fallback_products as $evelia_product_id ) {
		$thumb_id = get_post_thumbnail_id( $evelia_product_id );
		if ( $thumb_id ) {
			$evelia_ids[] = $thumb_id;
		}
	}
}

if ( empty( $evelia_ids ) ) {
	return;
}

$evelia_handle = evelia_get_option( 'social_seo.social.instagram' );

evelia_homepage_section_open( 'instagram', array( 'evelia-section--tight' ) );
?>
<div class="evelia-section-heading">
	<span class="evelia-eyebrow"><?php echo esc_html( $evelia_block['eyebrow'] ?? __( 'Follow Along', 'evelia' ) ); ?></span>
	<h2><?php echo esc_html( $evelia_block['heading'] ?? __( '@evelia on Instagram', 'evelia' ) ); ?></h2>
</div>

<div class="evelia-instagram-grid">
	<?php foreach ( array_slice( $evelia_ids, 0, 6 ) as $evelia_id ) : ?>
		<a href="<?php echo esc_url( $evelia_handle ? $evelia_handle : '#' ); ?>" target="_blank" rel="noopener noreferrer">
			<?php echo wp_get_attachment_image( $evelia_id, 'evelia-thumbnail-sm' ); ?>
		</a>
	<?php endforeach; ?>
</div>
<?php
evelia_homepage_section_close();
