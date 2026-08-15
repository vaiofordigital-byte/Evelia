<?php
/**
 * Main header row: logo, primary navigation, and action icons.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$evelia_layout = evelia_get_option( 'header.layout', 'standard' );
$evelia_cart_count = ( class_exists( 'WooCommerce' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
?>
<div class="evelia-header__inner">
	<div class="evelia-logo-column">
		<?php get_template_part( 'template-parts/header/logo' ); ?>
	</div>

	<?php if ( 'minimal' !== $evelia_layout ) : ?>
		<nav class="evelia-primary-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'evelia' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'items_wrap'     => '<ul>%3$s</ul>',
						'depth'          => 3,
					)
				);
			} else {
				evelia_fallback_primary_menu();
			}
			?>
		</nav>
	<?php endif; ?>

	<div class="evelia-header__actions">
		<?php if ( evelia_get_option( 'header.show_search_icon', true ) ) : ?>
			<button type="button" class="evelia-icon-btn evelia-search-toggle" aria-label="<?php esc_attr_e( 'Search', 'evelia' ); ?>" aria-expanded="false" aria-controls="evelia-search-flyout">
				<?php evelia_icon( 'search' ); ?>
			</button>
		<?php endif; ?>

		<?php if ( evelia_get_option( 'header.show_account_icon', true ) ) : ?>
			<a class="evelia-icon-btn" href="<?php echo esc_url( class_exists( 'WooCommerce' ) ? wc_get_account_endpoint_url( '' ) : admin_url() ); ?>" aria-label="<?php esc_attr_e( 'My account', 'evelia' ); ?>">
				<?php evelia_icon( 'user' ); ?>
			</a>
		<?php endif; ?>

		<?php if ( evelia_get_option( 'header.show_wishlist_icon', true ) && evelia_get_option( 'shop.wishlist_enabled', true ) ) : ?>
			<a class="evelia-icon-btn" href="<?php echo esc_url( home_url( '/wishlist/' ) ); ?>" aria-label="<?php esc_attr_e( 'Wishlist', 'evelia' ); ?>">
				<?php evelia_icon( 'heart' ); ?>
			</a>
		<?php endif; ?>

		<?php if ( class_exists( 'WooCommerce' ) && evelia_get_option( 'header.show_cart_icon', true ) ) : ?>
			<a class="evelia-icon-btn evelia-cart-toggle" href="<?php echo esc_url( wc_get_cart_url() ); ?>" aria-label="<?php esc_attr_e( 'Cart', 'evelia' ); ?>" data-cart-behavior="<?php echo esc_attr( evelia_get_option( 'header.cart_click_behavior', 'drawer' ) ); ?>">
				<?php evelia_icon( 'bag' ); ?>
				<span class="evelia-cart-count"><?php echo esc_html( $evelia_cart_count ); ?></span>
			</a>
		<?php endif; ?>

		<button type="button" class="evelia-icon-btn evelia-mobile-toggle" aria-label="<?php esc_attr_e( 'Open menu', 'evelia' ); ?>" aria-expanded="false" aria-controls="evelia-mobile-menu">
			<?php evelia_icon( 'menu' ); ?>
		</button>
	</div>
</div>
