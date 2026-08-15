<?php
/**
 * Header template.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html class="no-js" <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">

<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'evelia' ); ?></a>

<?php
$evelia_header_layout = evelia_get_option( 'header.layout', 'standard' );
$evelia_header_sticky  = evelia_get_option( 'header.sticky', true );
$evelia_header_classes = array( 'evelia-header', 'evelia-header--layout-' . $evelia_header_layout );

if ( $evelia_header_sticky ) {
	$evelia_header_classes[] = 'is-sticky';
}

if ( evelia_get_option( 'header.transparent_on_front_page', false ) && is_front_page() ) {
	$evelia_header_classes[] = 'is-transparent';
}
?>

<?php get_template_part( 'template-parts/header/announcement-bar' ); ?>

<header id="masthead" class="<?php echo esc_attr( implode( ' ', $evelia_header_classes ) ); ?>" data-evelia-header>
	<?php get_template_part( 'template-parts/header/main-header' ); ?>
	<?php get_template_part( 'template-parts/header/search-flyout' ); ?>
</header>

<?php get_template_part( 'template-parts/header/mobile-menu' ); ?>
