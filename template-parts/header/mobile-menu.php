<?php
/**
 * Off-canvas mobile menu.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="evelia-mobile-menu-backdrop" data-evelia-mobile-backdrop></div>

<div class="evelia-mobile-menu" id="evelia-mobile-menu" data-evelia-mobile-menu aria-hidden="true">
	<div class="evelia-mobile-menu__header">
		<button type="button" class="evelia-icon-btn evelia-mobile-menu__close" aria-label="<?php esc_attr_e( 'Close menu', 'evelia' ); ?>">
			<?php evelia_icon( 'close' ); ?>
		</button>
	</div>

	<?php
	if ( has_nav_menu( 'mobile' ) ) {
		wp_nav_menu(
			array(
				'theme_location' => 'mobile',
				'container'      => false,
				'items_wrap'     => '<ul>%3$s</ul>',
				'depth'          => 3,
			)
		);
	} elseif ( has_nav_menu( 'primary' ) ) {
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

	<?php if ( evelia_get_option( 'header.show_account_icon', true ) ) : ?>
		<div class="evelia-mobile-menu__account">
			<a class="evelia-btn evelia-btn--secondary" href="<?php echo esc_url( class_exists( 'WooCommerce' ) ? wc_get_account_endpoint_url( '' ) : admin_url() ); ?>">
				<?php evelia_icon( 'user', array( 'width' => 16, 'height' => 16 ) ); ?>
				<?php esc_html_e( 'My Account', 'evelia' ); ?>
			</a>
		</div>
	<?php endif; ?>
</div>
