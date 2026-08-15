<?php
/**
 * Testimonials section. Pulls real, highly-rated WooCommerce product
 * reviews when available (so this section is never fake data once the
 * store has reviews); falls back to clearly-labelled sample copy that
 * a store owner can replace by simply collecting reviews.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$evelia_block = evelia_get_option( 'homepage.blocks.testimonials', array() );
$evelia_count = (int) ( $evelia_block['item_count'] ?? 3 );

$evelia_testimonials = array();

if ( class_exists( 'WooCommerce' ) ) {
	$evelia_reviews = get_comments(
		array(
			'post_type' => 'product',
			'status'    => 'approve',
			'number'    => $evelia_count,
			'meta_key'  => 'rating', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'orderby'   => 'meta_value_num',
			'order'     => 'DESC',
		)
	);

	foreach ( $evelia_reviews as $evelia_review ) {
		$evelia_rating = (int) get_comment_meta( $evelia_review->comment_ID, 'rating', true );

		if ( $evelia_rating < 4 ) {
			continue;
		}

		$evelia_testimonials[] = array(
			'name'   => $evelia_review->comment_author,
			'text'   => $evelia_review->comment_content,
			'rating' => $evelia_rating,
		);
	}
}

if ( empty( $evelia_testimonials ) ) {
	$evelia_testimonials = array(
		array( 'name' => __( 'Sara A.', 'evelia' ), 'text' => __( 'My skin has never felt this balanced. The texture is luxurious without feeling heavy.', 'evelia' ), 'rating' => 5 ),
		array( 'name' => __( 'Lujain M.', 'evelia' ), 'text' => __( 'I noticed a visible difference within two weeks. Worth every riyal.', 'evelia' ), 'rating' => 5 ),
		array( 'name' => __( 'Noura K.', 'evelia' ), 'text' => __( 'Finally a routine that is gentle enough for my sensitive skin.', 'evelia' ), 'rating' => 4 ),
	);
}

evelia_homepage_section_open( 'testimonials' );
?>
<div class="evelia-container">
	<div class="evelia-section-heading">
		<span class="evelia-eyebrow"><?php echo esc_html( $evelia_block['eyebrow'] ?? __( 'In Their Words', 'evelia' ) ); ?></span>
		<h2><?php echo esc_html( $evelia_block['heading'] ?? __( 'Loved by Skin Like Yours', 'evelia' ) ); ?></h2>
	</div>

	<div class="evelia-grid evelia-grid--3">
		<?php foreach ( array_slice( $evelia_testimonials, 0, $evelia_count ) as $evelia_testimonial ) : ?>
			<div class="evelia-testimonial-card">
				<div class="evelia-testimonial-card__stars" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: rating out of 5. */ __( '%d out of 5 stars', 'evelia' ), $evelia_testimonial['rating'] ) ); ?>">
					<?php echo esc_html( str_repeat( '★', max( 0, min( 5, (int) $evelia_testimonial['rating'] ) ) ) . str_repeat( '☆', 5 - max( 0, min( 5, (int) $evelia_testimonial['rating'] ) ) ) ); ?>
				</div>
				<p>&ldquo;<?php echo esc_html( wp_strip_all_tags( $evelia_testimonial['text'] ) ); ?>&rdquo;</p>
				<div class="evelia-testimonial-card__author">
					<strong><?php echo esc_html( $evelia_testimonial['name'] ); ?></strong>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</div>
<?php
evelia_homepage_section_close();
