<?php
/**
 * Footer widget columns: brand/about, three navigation columns, and a
 * newsletter signup form.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="evelia-footer__grid">
	<div class="evelia-footer__brand">
		<?php get_template_part( 'template-parts/header/logo' ); ?>
		<p class="evelia-footer__about">
			<?php
			echo esc_html(
				get_bloginfo( 'description' )
					? get_bloginfo( 'description' )
					: __( 'Thoughtfully formulated skincare, crafted with clean ingredients and a commitment to visible results.', 'evelia' )
			);
			?>
		</p>
		<div class="evelia-footer__social">
			<?php
			$evelia_socials = array(
				'instagram' => 'instagram',
				'facebook'  => 'facebook',
				'tiktok'    => 'tiktok',
				'x'         => 'x',
			);
			foreach ( $evelia_socials as $evelia_key => $evelia_icon_key ) :
				$evelia_url = evelia_get_option( 'social_seo.social.' . $evelia_key );
				if ( ! $evelia_url ) {
					continue;
				}
				?>
				<a href="<?php echo esc_url( $evelia_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( ucfirst( $evelia_key ) ); ?>">
					<?php evelia_icon( 'sparkle', array( 'width' => 16, 'height' => 16 ) ); ?>
				</a>
			<?php endforeach; ?>
		</div>
	</div>

	<div class="evelia-footer__col">
		<h2 class="evelia-footer__heading"><?php esc_html_e( 'Shop', 'evelia' ); ?></h2>
		<?php
		if ( has_nav_menu( 'footer-1' ) ) {
			wp_nav_menu( array( 'theme_location' => 'footer-1', 'container' => false, 'depth' => 1 ) );
		} elseif ( class_exists( 'WooCommerce' ) ) {
			echo '<ul><li><a href="' . esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ) . '">' . esc_html__( 'All Products', 'evelia' ) . '</a></li></ul>';
		}
		?>
	</div>

	<div class="evelia-footer__col">
		<h2 class="evelia-footer__heading"><?php esc_html_e( 'Customer Care', 'evelia' ); ?></h2>
		<?php
		if ( has_nav_menu( 'footer-2' ) ) {
			wp_nav_menu( array( 'theme_location' => 'footer-2', 'container' => false, 'depth' => 1 ) );
		} elseif ( class_exists( 'WooCommerce' ) ) {
			echo '<ul><li><a href="' . esc_url( wc_get_account_endpoint_url( '' ) ) . '">' . esc_html__( 'My Account', 'evelia' ) . '</a></li></ul>';
		}
		?>
	</div>

	<div class="evelia-footer__col evelia-footer__newsletter">
		<h2 class="evelia-footer__heading"><?php esc_html_e( 'Stay in the Loop', 'evelia' ); ?></h2>
		<p><?php esc_html_e( 'Skincare tips, new arrivals, and early access to offers.', 'evelia' ); ?></p>
		<?php get_template_part( 'template-parts/homepage/newsletter-form' ); ?>
	</div>
</div>
