<?php
/**
 * Blog sidebar.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! is_active_sidebar( 'evelia-blog-sidebar' ) ) {
	return;
}
?>
<aside id="secondary" class="evelia-sidebar" role="complementary">
	<?php dynamic_sidebar( 'evelia-blog-sidebar' ); ?>
</aside>
