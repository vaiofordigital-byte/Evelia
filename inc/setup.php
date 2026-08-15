<?php
/**
 * Core theme setup: supports, menus, sidebars, image sizes.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme support features and load the translation catalogue.
 */
function evelia_setup() {
	load_theme_textdomain( 'evelia', EVELIA_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'script', 'style', 'navigation-widgets' ) );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor-style.css' );

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 320,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support(
		'custom-background',
		array(
			'default-color' => 'faf7f2',
		)
	);

	add_theme_support(
		'custom-header',
		array(
			'width'       => 1920,
			'height'      => 640,
			'flex-height' => true,
			'flex-width'  => true,
			'video'       => false,
			'header-text' => false,
		)
	);

	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' )
	);

	/*
	 * WooCommerce-related theme supports live in
	 * inc/woocommerce/woocommerce-setup.php so all e-commerce concerns
	 * stay in one module. Everything below is generic WordPress setup.
	 */

	register_nav_menus(
		array(
			'primary'    => __( 'Primary Navigation', 'evelia' ),
			'mobile'     => __( 'Mobile Navigation (optional, falls back to Primary)', 'evelia' ),
			'footer-1'   => __( 'Footer Column 1', 'evelia' ),
			'footer-2'   => __( 'Footer Column 2', 'evelia' ),
			'footer-3'   => __( 'Footer Column 3', 'evelia' ),
			'account'    => __( 'My Account Menu', 'evelia' ),
		)
	);

	// Image sizes matching the design grid (product cards, hero, categories).
	set_post_thumbnail_size( 800, 800, true );
	add_image_size( 'evelia-hero', 1920, 1080, true );
	add_image_size( 'evelia-category', 720, 960, true );
	add_image_size( 'evelia-product-card', 800, 920, true );
	add_image_size( 'evelia-thumbnail-sm', 160, 160, true );

	$GLOBALS['content_width'] = 860;
}
add_action( 'after_setup_theme', 'evelia_setup' );

/**
 * Register widget areas.
 */
function evelia_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Blog Sidebar', 'evelia' ),
			'id'            => 'evelia-blog-sidebar',
			'description'   => __( 'Shown on blog listing and single post pages.', 'evelia' ),
			'before_widget' => '<div class="evelia-widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h2 class="evelia-widget-title">',
			'after_title'   => '</h2>',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'Shop Sidebar', 'evelia' ),
			'id'            => 'evelia-shop-sidebar',
			'description'   => __( 'Shown on the shop and product category pages when the shop layout includes a sidebar.', 'evelia' ),
			'before_widget' => '<div class="evelia-widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h2 class="evelia-widget-title">',
			'after_title'   => '</h2>',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'Footer Column 1', 'evelia' ),
			'id'            => 'evelia-footer-1',
			'before_widget' => '<div class="evelia-widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h2 class="evelia-footer__heading">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'evelia_widgets_init' );

/**
 * Fallback menu renderer used when no "primary" menu has been assigned
 * yet, so the header never looks broken on a fresh install.
 */
function evelia_fallback_primary_menu() {
	echo '<ul class="evelia-fallback-menu">';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'evelia' ) . '</a></li>';

	if ( class_exists( 'WooCommerce' ) ) {
		echo '<li><a href="' . esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ) . '">' . esc_html__( 'Shop', 'evelia' ) . '</a></li>';
	}

	echo '</ul>';
}
