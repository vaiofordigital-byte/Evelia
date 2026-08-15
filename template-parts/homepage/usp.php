<?php
/**
 * Trust / USP row (free shipping, clean formulas, cruelty-free, etc.).
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$evelia_block = evelia_get_option( 'homepage.blocks.usp', array() );

$evelia_items = array(
	array( 'icon' => 'truck', 'title' => __( 'Free Shipping', 'evelia' ), 'text' => __( 'On orders over 300 SAR', 'evelia' ) ),
	array( 'icon' => 'leaf', 'title' => __( 'Clean Formulas', 'evelia' ), 'text' => __( 'Dermatologically tested', 'evelia' ) ),
	array( 'icon' => 'refresh', 'title' => __( 'Easy Returns', 'evelia' ), 'text' => __( '30-day return policy', 'evelia' ) ),
	array( 'icon' => 'shield', 'title' => __( 'Secure Checkout', 'evelia' ), 'text' => __( 'Encrypted &amp; verified', 'evelia' ) ),
);

evelia_homepage_section_open( 'usp', array( 'evelia-section--tight' ) );
?>
<div class="evelia-container">
	<div class="evelia-usp-row">
		<?php foreach ( $evelia_items as $evelia_item ) : ?>
			<div class="evelia-usp-item">
				<?php evelia_icon( $evelia_item['icon'] ); ?>
				<h3><?php echo esc_html( $evelia_item['title'] ); ?></h3>
				<p><?php echo wp_kses_post( $evelia_item['text'] ); ?></p>
			</div>
		<?php endforeach; ?>
	</div>
</div>
<?php
evelia_homepage_section_close();
