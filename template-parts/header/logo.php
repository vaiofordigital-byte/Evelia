<?php
/**
 * Site logo (custom logo image, or site title as a graceful fallback -
 * never a hardcoded brand asset).
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<a class="evelia-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
	<?php
	if ( has_custom_logo() ) {
		the_custom_logo();
	} else {
		echo '<span class="evelia-logo__text">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
	}
	?>
</a>
