<?php
/**
 * Featured products grid. Prefers products marked "Featured" in
 * WooCommerce; falls back to best-selling, then latest, products so
 * this section always has something to show on a fresh install.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

$evelia_block = evelia_get_option( 'homepage.blocks.featured_products', array() );
$evelia_count = (int) ( $evelia_block['item_count'] ?? 8 );

$evelia_query_args = array(
	'post_type'      => 'product',
	'posts_per_page' => $evelia_count,
	'post_status'    => 'publish',
	'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
		array(
			'taxonomy' => 'product_visibility',
			'field'    => 'name',
			'terms'    => 'featured',
		),
	),
);

$evelia_products = new WP_Query( $evelia_query_args );

if ( ! $evelia_products->have_posts() ) {
	$evelia_products = new WP_Query(
		array(
			'post_type'      => 'product',
			'posts_per_page' => $evelia_count,
			'post_status'    => 'publish',
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);
}

if ( ! $evelia_products->have_posts() ) {
	return;
}

evelia_homepage_section_open( 'featured_products' );
?>
<div class="evelia-container">
	<div class="evelia-section-heading">
		<span class="evelia-eyebrow"><?php echo esc_html( $evelia_block['eyebrow'] ?? __( 'Bestsellers', 'evelia' ) ); ?></span>
		<h2><?php echo esc_html( $evelia_block['heading'] ?? __( 'Featured Products', 'evelia' ) ); ?></h2>
		<?php if ( ! empty( $evelia_block['subheading'] ) ) : ?>
			<p><?php echo esc_html( $evelia_block['subheading'] ); ?></p>
		<?php endif; ?>
	</div>

	<ul class="evelia-shop-grid">
		<?php
		while ( $evelia_products->have_posts() ) :
			$evelia_products->the_post();
			wc_get_template_part( 'content', 'product' );
		endwhile;
		?>
	</ul>

	<?php if ( ! empty( $evelia_block['button_text'] ) ) : ?>
		<div class="evelia-text-center" style="margin-top:32px;">
			<a class="evelia-btn evelia-btn--secondary" href="<?php echo esc_url( $evelia_block['button_link'] ?? get_permalink( wc_get_page_id( 'shop' ) ) ); ?>">
				<?php echo esc_html( $evelia_block['button_text'] ); ?>
			</a>
		</div>
	<?php endif; ?>
</div>
<?php
wp_reset_postdata();
evelia_homepage_section_close();
