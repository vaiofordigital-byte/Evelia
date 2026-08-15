<?php
/**
 * Theme Options field schema.
 *
 * Every control that appears on the Evelia -> Theme Options screen is
 * declared once, here, as data (key, type, label, default, validation
 * rule). The admin renderer (render-helpers.php) and the sanitizer
 * (class-evelia-theme-options.php) both walk this same schema, so
 * adding a new setting never requires touching more than this file -
 * exactly the same "single source of truth" principle the original
 * React project would have used for a form schema.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Ordered list of tabs shown in the Theme Options screen.
 *
 * @return array<string,array>
 */
function evelia_theme_options_tabs() {
	return array(
		'header'         => array(
			'label' => __( 'Header', 'evelia' ),
			'icon'  => 'menu',
		),
		'homepage'       => array(
			'label' => __( 'Homepage Sections', 'evelia' ),
			'icon'  => 'sparkle',
		),
		'product'        => array(
			'label' => __( 'Product Page', 'evelia' ),
			'icon'  => 'bag',
		),
		'shop'           => array(
			'label' => __( 'Shop Page', 'evelia' ),
			'icon'  => 'search',
		),
		'cart_checkout'  => array(
			'label' => __( 'Cart & Checkout', 'evelia' ),
			'icon'  => 'truck',
		),
		'design'         => array(
			'label' => __( 'Global Design', 'evelia' ),
			'icon'  => 'refresh',
		),
		'saudi_business' => array(
			'label' => __( 'Saudi Business Verification', 'evelia' ),
			'icon'  => 'shield',
		),
		'social_seo'     => array(
			'label' => __( 'Social & SEO', 'evelia' ),
			'icon'  => 'heart',
		),
	);
}

/**
 * Full field schema, grouped by tab. Each tab is an ordered array of
 * fields; `group` is used only to visually cluster related fields.
 *
 * @return array<string,array<int,array>>
 */
function evelia_theme_options_schema() {
	$schema = array();

	/* ---------------------------------------------------------------- */
	/* HEADER                                                           */
	/* ---------------------------------------------------------------- */
	$schema['header'] = array(
		array( 'key' => 'layout', 'type' => 'select', 'group' => __( 'Layout', 'evelia' ), 'label' => __( 'Header layout', 'evelia' ), 'default' => 'standard', 'choices' => array(
			'standard' => __( 'Standard (logo left, menu + icons right)', 'evelia' ),
			'centered' => __( 'Centered logo, menu below', 'evelia' ),
			'minimal'  => __( 'Minimal (logo + cart only)', 'evelia' ),
		) ),
		array( 'key' => 'sticky', 'type' => 'toggle', 'group' => __( 'Layout', 'evelia' ), 'label' => __( 'Sticky header on scroll', 'evelia' ), 'default' => true ),
		array( 'key' => 'transparent_on_front_page', 'type' => 'toggle', 'group' => __( 'Layout', 'evelia' ), 'label' => __( 'Transparent header over homepage hero', 'evelia' ), 'default' => false ),
		array( 'key' => 'background', 'type' => 'color', 'group' => __( 'Layout', 'evelia' ), 'label' => __( 'Header background color', 'evelia' ), 'default' => '#ffffff' ),

		array( 'key' => 'logo_height_desktop', 'type' => 'range', 'group' => __( 'Logo', 'evelia' ), 'label' => __( 'Logo height - desktop', 'evelia' ), 'default' => 44, 'min' => 24, 'max' => 120, 'unit' => 'px' ),
		array( 'key' => 'logo_height_mobile', 'type' => 'range', 'group' => __( 'Logo', 'evelia' ), 'label' => __( 'Logo height - mobile', 'evelia' ), 'default' => 32, 'min' => 20, 'max' => 80, 'unit' => 'px' ),

		array( 'key' => 'height_desktop', 'type' => 'range', 'group' => __( 'Dimensions', 'evelia' ), 'label' => __( 'Header height - desktop', 'evelia' ), 'default' => 96, 'min' => 56, 'max' => 160, 'unit' => 'px' ),
		array( 'key' => 'height_mobile', 'type' => 'range', 'group' => __( 'Dimensions', 'evelia' ), 'label' => __( 'Header height - mobile', 'evelia' ), 'default' => 64, 'min' => 48, 'max' => 120, 'unit' => 'px' ),

		array( 'key' => 'announcement_enabled', 'type' => 'toggle', 'group' => __( 'Announcement bar', 'evelia' ), 'label' => __( 'Show announcement bar', 'evelia' ), 'default' => true ),
		array( 'key' => 'announcement_text', 'type' => 'text', 'group' => __( 'Announcement bar', 'evelia' ), 'label' => __( 'Announcement text', 'evelia' ), 'default' => __( 'Free shipping on orders over 300 SAR — Complimentary samples with every order', 'evelia' ) ),
		array( 'key' => 'announcement_link', 'type' => 'url', 'group' => __( 'Announcement bar', 'evelia' ), 'label' => __( 'Announcement link (optional)', 'evelia' ), 'default' => '' ),
		array( 'key' => 'announcement_bg', 'type' => 'color', 'group' => __( 'Announcement bar', 'evelia' ), 'label' => __( 'Background color', 'evelia' ), 'default' => '#2f4f3e' ),
		array( 'key' => 'announcement_color', 'type' => 'color', 'group' => __( 'Announcement bar', 'evelia' ), 'label' => __( 'Text color', 'evelia' ), 'default' => '#ffffff' ),
		array( 'key' => 'announcement_dismissible', 'type' => 'toggle', 'group' => __( 'Announcement bar', 'evelia' ), 'label' => __( 'Allow visitors to dismiss it', 'evelia' ), 'default' => true ),

		array( 'key' => 'show_search_icon', 'type' => 'toggle', 'group' => __( 'Icons', 'evelia' ), 'label' => __( 'Show search icon', 'evelia' ), 'default' => true ),
		array( 'key' => 'show_account_icon', 'type' => 'toggle', 'group' => __( 'Icons', 'evelia' ), 'label' => __( 'Show account icon', 'evelia' ), 'default' => true ),
		array( 'key' => 'show_wishlist_icon', 'type' => 'toggle', 'group' => __( 'Icons', 'evelia' ), 'label' => __( 'Show wishlist icon', 'evelia' ), 'default' => true ),
		array( 'key' => 'show_cart_icon', 'type' => 'toggle', 'group' => __( 'Icons', 'evelia' ), 'label' => __( 'Show cart icon', 'evelia' ), 'default' => true ),
		array( 'key' => 'cart_icon_style', 'type' => 'select', 'group' => __( 'Icons', 'evelia' ), 'label' => __( 'Cart icon style', 'evelia' ), 'default' => 'icon_count', 'choices' => array(
			'icon_count' => __( 'Icon with item count', 'evelia' ),
			'icon_total' => __( 'Icon with running total', 'evelia' ),
			'icon_only'  => __( 'Icon only', 'evelia' ),
		) ),
		array( 'key' => 'cart_click_behavior', 'type' => 'select', 'group' => __( 'Icons', 'evelia' ), 'label' => __( 'Cart icon click behavior', 'evelia' ), 'default' => 'drawer', 'choices' => array(
			'drawer' => __( 'Open mini-cart drawer', 'evelia' ),
			'page'   => __( 'Go to cart page', 'evelia' ),
		) ),

		array( 'key' => 'mega_menu_enabled', 'type' => 'toggle', 'group' => __( 'Navigation', 'evelia' ), 'label' => __( 'Enable mega menu for menu items tagged "Mega"', 'evelia' ), 'default' => true, 'desc' => __( 'Add the CSS class "menu-item-mega" to a menu item in Appearance -> Menus to turn its dropdown into a multi-column mega menu.', 'evelia' ) ),
		array( 'key' => 'nav_font_weight', 'type' => 'select', 'group' => __( 'Navigation', 'evelia' ), 'label' => __( 'Menu font weight', 'evelia' ), 'default' => '500', 'choices' => array( '400' => __( 'Regular', 'evelia' ), '500' => __( 'Medium', 'evelia' ), '600' => __( 'Semi-bold', 'evelia' ) ) ),

		array( 'key' => 'mobile_menu_position', 'type' => 'select', 'group' => __( 'Mobile header', 'evelia' ), 'label' => __( 'Mobile menu opens from', 'evelia' ), 'default' => 'end', 'choices' => array( 'end' => __( 'Right (or left in RTL)', 'evelia' ), 'start' => __( 'Left (or right in RTL)', 'evelia' ) ) ),
		array( 'key' => 'mobile_show_search', 'type' => 'toggle', 'group' => __( 'Mobile header', 'evelia' ), 'label' => __( 'Show search icon on mobile', 'evelia' ), 'default' => true ),
	);

	/* ---------------------------------------------------------------- */
	/* PRODUCT PAGE                                                     */
	/* ---------------------------------------------------------------- */
	$schema['product'] = array(
		array( 'key' => 'gallery_layout', 'type' => 'select', 'group' => __( 'Gallery', 'evelia' ), 'label' => __( 'Gallery position', 'evelia' ), 'default' => 'left', 'choices' => array( 'left' => __( 'Left', 'evelia' ), 'right' => __( 'Right', 'evelia' ) ) ),
		array( 'key' => 'gallery_width', 'type' => 'range', 'group' => __( 'Gallery', 'evelia' ), 'label' => __( 'Gallery column width', 'evelia' ), 'default' => 58, 'min' => 40, 'max' => 70, 'unit' => '%' ),
		array( 'key' => 'gallery_zoom', 'type' => 'toggle', 'group' => __( 'Gallery', 'evelia' ), 'label' => __( 'Enable image zoom', 'evelia' ), 'default' => true ),
		array( 'key' => 'gallery_lightbox', 'type' => 'toggle', 'group' => __( 'Gallery', 'evelia' ), 'label' => __( 'Enable lightbox on click', 'evelia' ), 'default' => true ),
		array( 'key' => 'gallery_thumbnail_position', 'type' => 'select', 'group' => __( 'Gallery', 'evelia' ), 'label' => __( 'Thumbnail position', 'evelia' ), 'default' => 'below', 'choices' => array( 'below' => __( 'Below main image', 'evelia' ), 'left' => __( 'Left of main image', 'evelia' ) ) ),

		array( 'key' => 'price_position', 'type' => 'select', 'group' => __( 'Summary layout', 'evelia' ), 'label' => __( 'Price position', 'evelia' ), 'default' => 'below_title', 'choices' => array( 'below_title' => __( 'Below title', 'evelia' ), 'above_title' => __( 'Above title', 'evelia' ) ) ),
		array( 'key' => 'sticky_summary', 'type' => 'toggle', 'group' => __( 'Summary layout', 'evelia' ), 'label' => __( 'Stick product summary while scrolling gallery', 'evelia' ), 'default' => true ),

		array( 'key' => 'add_to_cart_text', 'type' => 'text', 'group' => __( 'Add to cart', 'evelia' ), 'label' => __( 'Add to cart button text', 'evelia' ), 'default' => __( 'Add to Bag', 'evelia' ) ),
		array( 'key' => 'add_to_cart_full_width', 'type' => 'toggle', 'group' => __( 'Add to cart', 'evelia' ), 'label' => __( 'Full-width button', 'evelia' ), 'default' => false ),
		array( 'key' => 'show_buy_now', 'type' => 'toggle', 'group' => __( 'Add to cart', 'evelia' ), 'label' => __( 'Show secondary "Buy Now" button (goes straight to checkout)', 'evelia' ), 'default' => false ),
		array( 'key' => 'show_stock_status', 'type' => 'toggle', 'group' => __( 'Add to cart', 'evelia' ), 'label' => __( 'Show stock status / low-stock note', 'evelia' ), 'default' => true ),
		array( 'key' => 'low_stock_threshold', 'type' => 'number', 'group' => __( 'Add to cart', 'evelia' ), 'label' => __( '"Low stock" threshold', 'evelia' ), 'default' => 5, 'min' => 1, 'max' => 100 ),

		array( 'key' => 'show_badges', 'type' => 'toggle', 'group' => __( 'Badges', 'evelia' ), 'label' => __( 'Show Sale / New badges', 'evelia' ), 'default' => true ),
		array( 'key' => 'new_badge_days', 'type' => 'number', 'group' => __( 'Badges', 'evelia' ), 'label' => __( '"New" badge duration (days since publish)', 'evelia' ), 'default' => 21, 'min' => 1, 'max' => 365 ),

		array( 'key' => 'reviews_position', 'type' => 'select', 'group' => __( 'Reviews', 'evelia' ), 'label' => __( 'Reviews position', 'evelia' ), 'default' => 'tab', 'choices' => array( 'tab' => __( 'In a tab', 'evelia' ), 'below_tabs' => __( 'Always visible below tabs', 'evelia' ) ) ),
		array( 'key' => 'show_review_photos', 'type' => 'toggle', 'group' => __( 'Reviews', 'evelia' ), 'label' => __( 'Allow photo uploads on reviews', 'evelia' ), 'default' => true ),

		array( 'key' => 'show_trust_strip', 'type' => 'toggle', 'group' => __( 'Trust section', 'evelia' ), 'label' => __( 'Show trust icon strip under Add to cart', 'evelia' ), 'default' => true ),
		array( 'key' => 'trust_item_1', 'type' => 'text', 'group' => __( 'Trust section', 'evelia' ), 'label' => __( 'Trust item 1', 'evelia' ), 'default' => __( 'Free shipping over 300 SAR', 'evelia' ) ),
		array( 'key' => 'trust_item_2', 'type' => 'text', 'group' => __( 'Trust section', 'evelia' ), 'label' => __( 'Trust item 2', 'evelia' ), 'default' => __( '30-day easy returns', 'evelia' ) ),
		array( 'key' => 'trust_item_3', 'type' => 'text', 'group' => __( 'Trust section', 'evelia' ), 'label' => __( 'Trust item 3', 'evelia' ), 'default' => __( 'Dermatologically tested', 'evelia' ) ),

		array( 'key' => 'show_ingredients_tab', 'type' => 'toggle', 'group' => __( 'Skincare tabs', 'evelia' ), 'label' => __( 'Show "Ingredients" tab', 'evelia' ), 'default' => true ),
		array( 'key' => 'show_benefits_tab', 'type' => 'toggle', 'group' => __( 'Skincare tabs', 'evelia' ), 'label' => __( 'Show "Benefits" tab', 'evelia' ), 'default' => true ),
		array( 'key' => 'show_how_to_use_tab', 'type' => 'toggle', 'group' => __( 'Skincare tabs', 'evelia' ), 'label' => __( 'Show "How to Use" tab', 'evelia' ), 'default' => true ),
		array( 'key' => 'show_skin_type_badges', 'type' => 'toggle', 'group' => __( 'Skincare tabs', 'evelia' ), 'label' => __( 'Show skin type badges', 'evelia' ), 'default' => true ),

		array( 'key' => 'show_related', 'type' => 'toggle', 'group' => __( 'Cross-sell', 'evelia' ), 'label' => __( 'Show related products', 'evelia' ), 'default' => true ),
		array( 'key' => 'show_upsells', 'type' => 'toggle', 'group' => __( 'Cross-sell', 'evelia' ), 'label' => __( 'Show upsells ("You may also love")', 'evelia' ), 'default' => true ),
		array( 'key' => 'related_count', 'type' => 'number', 'group' => __( 'Cross-sell', 'evelia' ), 'label' => __( 'Number of related products', 'evelia' ), 'default' => 4, 'min' => 2, 'max' => 8 ),
	);

	/* ---------------------------------------------------------------- */
	/* SHOP PAGE                                                        */
	/* ---------------------------------------------------------------- */
	$schema['shop'] = array(
		array( 'key' => 'columns_desktop', 'type' => 'range', 'group' => __( 'Grid', 'evelia' ), 'label' => __( 'Columns - desktop', 'evelia' ), 'default' => 4, 'min' => 2, 'max' => 5 ),
		array( 'key' => 'columns_tablet', 'type' => 'range', 'group' => __( 'Grid', 'evelia' ), 'label' => __( 'Columns - tablet', 'evelia' ), 'default' => 3, 'min' => 1, 'max' => 4 ),
		array( 'key' => 'columns_mobile', 'type' => 'range', 'group' => __( 'Grid', 'evelia' ), 'label' => __( 'Columns - mobile', 'evelia' ), 'default' => 2, 'min' => 1, 'max' => 2 ),
		array( 'key' => 'grid_gap', 'type' => 'range', 'group' => __( 'Grid', 'evelia' ), 'label' => __( 'Grid gap', 'evelia' ), 'default' => 28, 'min' => 8, 'max' => 60, 'unit' => 'px' ),
		array( 'key' => 'products_per_page', 'type' => 'number', 'group' => __( 'Grid', 'evelia' ), 'label' => __( 'Products per page', 'evelia' ), 'default' => 16, 'min' => 4, 'max' => 48 ),

		array( 'key' => 'card_style', 'type' => 'select', 'group' => __( 'Product cards', 'evelia' ), 'label' => __( 'Card style', 'evelia' ), 'default' => 'elevated', 'choices' => array( 'elevated' => __( 'Elevated (border + hover lift)', 'evelia' ), 'minimal' => __( 'Minimal (no border)', 'evelia' ) ) ),
		array( 'key' => 'card_hover_image', 'type' => 'toggle', 'group' => __( 'Product cards', 'evelia' ), 'label' => __( 'Swap to second image on hover', 'evelia' ), 'default' => true ),
		array( 'key' => 'card_show_rating', 'type' => 'toggle', 'group' => __( 'Product cards', 'evelia' ), 'label' => __( 'Show star rating', 'evelia' ), 'default' => true ),
		array( 'key' => 'card_show_category', 'type' => 'toggle', 'group' => __( 'Product cards', 'evelia' ), 'label' => __( 'Show category label', 'evelia' ), 'default' => true ),
		array( 'key' => 'card_show_quick_add', 'type' => 'toggle', 'group' => __( 'Product cards', 'evelia' ), 'label' => __( 'Show quick "Add to cart" on card', 'evelia' ), 'default' => true ),

		array( 'key' => 'show_filters', 'type' => 'toggle', 'group' => __( 'Filters & sorting', 'evelia' ), 'label' => __( 'Show sidebar filters', 'evelia' ), 'default' => true ),
		array( 'key' => 'filter_by_category', 'type' => 'toggle', 'group' => __( 'Filters & sorting', 'evelia' ), 'label' => __( 'Filter by category', 'evelia' ), 'default' => true ),
		array( 'key' => 'filter_by_price', 'type' => 'toggle', 'group' => __( 'Filters & sorting', 'evelia' ), 'label' => __( 'Filter by price', 'evelia' ), 'default' => true ),
		array( 'key' => 'filter_by_attribute', 'type' => 'toggle', 'group' => __( 'Filters & sorting', 'evelia' ), 'label' => __( 'Filter by attributes (e.g. Skin Type)', 'evelia' ), 'default' => true ),
		array( 'key' => 'show_sorting', 'type' => 'toggle', 'group' => __( 'Filters & sorting', 'evelia' ), 'label' => __( 'Show sorting dropdown', 'evelia' ), 'default' => true ),
		array( 'key' => 'show_result_count', 'type' => 'toggle', 'group' => __( 'Filters & sorting', 'evelia' ), 'label' => __( 'Show result count', 'evelia' ), 'default' => true ),

		array( 'key' => 'show_badges', 'type' => 'toggle', 'group' => __( 'Badges', 'evelia' ), 'label' => __( 'Show Sale / New / Low stock badges on cards', 'evelia' ), 'default' => true ),

		array( 'key' => 'quick_view_enabled', 'type' => 'toggle', 'group' => __( 'Compatibility', 'evelia' ), 'label' => __( 'Enable Quick View modal', 'evelia' ), 'default' => true ),
		array( 'key' => 'wishlist_enabled', 'type' => 'toggle', 'group' => __( 'Compatibility', 'evelia' ), 'label' => __( 'Show wishlist icon on cards (works standalone or with a wishlist plugin)', 'evelia' ), 'default' => true ),

		array( 'key' => 'mobile_layout', 'type' => 'select', 'group' => __( 'Mobile', 'evelia' ), 'label' => __( 'Mobile filter placement', 'evelia' ), 'default' => 'drawer', 'choices' => array( 'drawer' => __( 'Slide-in drawer', 'evelia' ), 'inline' => __( 'Inline, above products', 'evelia' ) ) ),
	);

	/* ---------------------------------------------------------------- */
	/* CART & CHECKOUT                                                  */
	/* ---------------------------------------------------------------- */
	$schema['cart_checkout'] = array(
		array( 'key' => 'cart_style', 'type' => 'select', 'group' => __( 'Cart', 'evelia' ), 'label' => __( 'Cart interaction', 'evelia' ), 'default' => 'drawer', 'choices' => array( 'drawer' => __( 'Slide-in drawer (AJAX)', 'evelia' ), 'page' => __( 'Dedicated cart page', 'evelia' ) ) ),
		array( 'key' => 'show_free_shipping_bar', 'type' => 'toggle', 'group' => __( 'Cart', 'evelia' ), 'label' => __( 'Show free-shipping progress bar', 'evelia' ), 'default' => true ),
		array( 'key' => 'free_shipping_threshold', 'type' => 'number', 'group' => __( 'Cart', 'evelia' ), 'label' => __( 'Free shipping threshold', 'evelia' ), 'default' => 300, 'min' => 0, 'max' => 100000 ),
		array( 'key' => 'show_cart_upsells', 'type' => 'toggle', 'group' => __( 'Cart', 'evelia' ), 'label' => __( 'Show "You may also like" in cart', 'evelia' ), 'default' => true ),
		array( 'key' => 'show_order_notes_cart', 'type' => 'toggle', 'group' => __( 'Cart', 'evelia' ), 'label' => __( 'Allow gift note at cart step', 'evelia' ), 'default' => true ),

		array( 'key' => 'checkout_layout', 'type' => 'select', 'group' => __( 'Checkout', 'evelia' ), 'label' => __( 'Checkout layout', 'evelia' ), 'default' => 'two_column', 'choices' => array( 'two_column' => __( 'Two columns (form + order summary)', 'evelia' ), 'single_column' => __( 'Single column, order summary last', 'evelia' ) ) ),
		array( 'key' => 'show_trust_badges_checkout', 'type' => 'toggle', 'group' => __( 'Checkout', 'evelia' ), 'label' => __( 'Show trust badges near payment', 'evelia' ), 'default' => true ),
		array( 'key' => 'trust_badge_1', 'type' => 'text', 'group' => __( 'Checkout', 'evelia' ), 'label' => __( 'Trust badge 1', 'evelia' ), 'default' => __( 'Secure SSL checkout', 'evelia' ) ),
		array( 'key' => 'trust_badge_2', 'type' => 'text', 'group' => __( 'Checkout', 'evelia' ), 'label' => __( 'Trust badge 2', 'evelia' ), 'default' => __( 'Cash on delivery available', 'evelia' ) ),
		array( 'key' => 'trust_badge_3', 'type' => 'text', 'group' => __( 'Checkout', 'evelia' ), 'label' => __( 'Trust badge 3', 'evelia' ), 'default' => __( 'Ships across the Kingdom', 'evelia' ) ),
		array( 'key' => 'show_coupon_field_open', 'type' => 'toggle', 'group' => __( 'Checkout', 'evelia' ), 'label' => __( 'Keep coupon field expanded by default', 'evelia' ), 'default' => false ),
		array( 'key' => 'require_phone_verification_note', 'type' => 'toggle', 'group' => __( 'Checkout', 'evelia' ), 'label' => __( 'Show delivery SMS notice under phone field', 'evelia' ), 'default' => true ),
	);

	/* ---------------------------------------------------------------- */
	/* GLOBAL DESIGN                                                    */
	/* ---------------------------------------------------------------- */
	$schema['design'] = array(
		array( 'key' => 'colors.primary', 'type' => 'color', 'group' => __( 'Colors', 'evelia' ), 'label' => __( 'Primary', 'evelia' ), 'default' => '#2f4f3e' ),
		array( 'key' => 'colors.primary_dark', 'type' => 'color', 'group' => __( 'Colors', 'evelia' ), 'label' => __( 'Primary (dark/hover)', 'evelia' ), 'default' => '#1f362a' ),
		array( 'key' => 'colors.secondary', 'type' => 'color', 'group' => __( 'Colors', 'evelia' ), 'label' => __( 'Secondary', 'evelia' ), 'default' => '#7c8b6f' ),
		array( 'key' => 'colors.accent', 'type' => 'color', 'group' => __( 'Colors', 'evelia' ), 'label' => __( 'Accent', 'evelia' ), 'default' => '#c6a15b' ),
		array( 'key' => 'colors.text', 'type' => 'color', 'group' => __( 'Colors', 'evelia' ), 'label' => __( 'Text', 'evelia' ), 'default' => '#22221f' ),
		array( 'key' => 'colors.text_light', 'type' => 'color', 'group' => __( 'Colors', 'evelia' ), 'label' => __( 'Muted text', 'evelia' ), 'default' => '#6b6a63' ),
		array( 'key' => 'colors.background', 'type' => 'color', 'group' => __( 'Colors', 'evelia' ), 'label' => __( 'Page background', 'evelia' ), 'default' => '#faf7f2' ),
		array( 'key' => 'colors.surface', 'type' => 'color', 'group' => __( 'Colors', 'evelia' ), 'label' => __( 'Card / surface background', 'evelia' ), 'default' => '#ffffff' ),
		array( 'key' => 'colors.border', 'type' => 'color', 'group' => __( 'Colors', 'evelia' ), 'label' => __( 'Border', 'evelia' ), 'default' => '#e7e1d7' ),

		array( 'key' => 'typography.heading_font', 'type' => 'select', 'group' => __( 'Typography', 'evelia' ), 'label' => __( 'Heading font', 'evelia' ), 'default' => 'playfair', 'choices' => array( 'playfair' => 'Playfair Display', 'jost' => 'Jost', 'poppins' => 'Poppins', 'system' => __( 'System default', 'evelia' ) ) ),
		array( 'key' => 'typography.body_font', 'type' => 'select', 'group' => __( 'Typography', 'evelia' ), 'label' => __( 'Body font', 'evelia' ), 'default' => 'jost', 'choices' => array( 'jost' => 'Jost', 'poppins' => 'Poppins', 'system' => __( 'System default', 'evelia' ) ) ),
		array( 'key' => 'typography.arabic_font', 'type' => 'select', 'group' => __( 'Typography', 'evelia' ), 'label' => __( 'Arabic font (RTL)', 'evelia' ), 'default' => 'tajawal', 'choices' => array( 'tajawal' => 'Tajawal' ) ),
		array( 'key' => 'typography.font_size_desktop', 'type' => 'range', 'group' => __( 'Typography', 'evelia' ), 'label' => __( 'Base font size - desktop', 'evelia' ), 'default' => 16, 'min' => 14, 'max' => 20, 'unit' => 'px' ),
		array( 'key' => 'typography.font_size_tablet', 'type' => 'range', 'group' => __( 'Typography', 'evelia' ), 'label' => __( 'Base font size - tablet', 'evelia' ), 'default' => 16, 'min' => 13, 'max' => 19, 'unit' => 'px' ),
		array( 'key' => 'typography.font_size_mobile', 'type' => 'range', 'group' => __( 'Typography', 'evelia' ), 'label' => __( 'Base font size - mobile', 'evelia' ), 'default' => 15, 'min' => 12, 'max' => 18, 'unit' => 'px' ),

		array( 'key' => 'layout.container_width', 'type' => 'range', 'group' => __( 'Spacing & shape', 'evelia' ), 'label' => __( 'Max content width', 'evelia' ), 'default' => 1280, 'min' => 1024, 'max' => 1600, 'unit' => 'px' ),
		array( 'key' => 'layout.radius', 'type' => 'range', 'group' => __( 'Spacing & shape', 'evelia' ), 'label' => __( 'Corner roundness (cards, boxes)', 'evelia' ), 'default' => 10, 'min' => 0, 'max' => 32, 'unit' => 'px' ),
		array( 'key' => 'layout.card_radius', 'type' => 'range', 'group' => __( 'Spacing & shape', 'evelia' ), 'label' => __( 'Product card roundness', 'evelia' ), 'default' => 10, 'min' => 0, 'max' => 32, 'unit' => 'px' ),

		array( 'key' => 'buttons.radius', 'type' => 'range', 'group' => __( 'Buttons', 'evelia' ), 'label' => __( 'Button roundness', 'evelia' ), 'default' => 999, 'min' => 0, 'max' => 999, 'unit' => 'px' ),
		array( 'key' => 'buttons.style', 'type' => 'select', 'group' => __( 'Buttons', 'evelia' ), 'label' => __( 'Button fill style', 'evelia' ), 'default' => 'solid', 'choices' => array( 'solid' => __( 'Solid', 'evelia' ), 'outline' => __( 'Outline', 'evelia' ) ) ),

		array( 'key' => 'effects.shadow_intensity', 'type' => 'select', 'group' => __( 'Effects', 'evelia' ), 'label' => __( 'Shadow intensity', 'evelia' ), 'default' => 'medium', 'choices' => array( 'none' => __( 'None', 'evelia' ), 'subtle' => __( 'Subtle', 'evelia' ), 'medium' => __( 'Medium', 'evelia' ), 'strong' => __( 'Strong', 'evelia' ) ) ),
		array( 'key' => 'effects.animations_enabled', 'type' => 'toggle', 'group' => __( 'Effects', 'evelia' ), 'label' => __( 'Enable scroll-reveal animations', 'evelia' ), 'default' => true ),
		array( 'key' => 'effects.animation_speed', 'type' => 'select', 'group' => __( 'Effects', 'evelia' ), 'label' => __( 'Animation speed', 'evelia' ), 'default' => 'normal', 'choices' => array( 'fast' => __( 'Fast', 'evelia' ), 'normal' => __( 'Normal', 'evelia' ), 'slow' => __( 'Slow', 'evelia' ) ) ),
	);

	/* ---------------------------------------------------------------- */
	/* SAUDI BUSINESS VERIFICATION                                      */
	/* ---------------------------------------------------------------- */
	$schema['saudi_business'] = array(
		array( 'key' => 'enabled', 'type' => 'toggle', 'group' => __( 'Saudi Business Seal', 'evelia' ), 'label' => __( 'Enable official Saudi Business Verification seal', 'evelia' ), 'default' => false ),
		array( 'key' => 'seal_token', 'type' => 'text', 'group' => __( 'Saudi Business Seal', 'evelia' ), 'label' => __( 'Saudi Business Seal Token', 'evelia' ), 'default' => '', 'desc' => __( 'Provided by the Saudi Business Center (authenticate.saudibusiness.gov.sa). The official widget script and markup are loaded exactly as issued - nothing about the seal itself is modified.', 'evelia' ) ),
		array( 'key' => 'position', 'type' => 'select', 'group' => __( 'Placement', 'evelia' ), 'label' => __( 'Seal position', 'evelia' ), 'default' => 'bottom-left', 'choices' => array(
			'bottom-left'  => __( 'Bottom left', 'evelia' ),
			'bottom-right' => __( 'Bottom right', 'evelia' ),
			'custom'       => __( 'Custom placement', 'evelia' ),
		) ),
		array( 'key' => 'custom_offset_x', 'type' => 'number', 'group' => __( 'Placement', 'evelia' ), 'label' => __( 'Custom horizontal offset (px)', 'evelia' ), 'default' => 16, 'min' => 0, 'max' => 400, 'show_if' => array( 'key' => 'position', 'value' => 'custom' ) ),
		array( 'key' => 'custom_offset_y', 'type' => 'number', 'group' => __( 'Placement', 'evelia' ), 'label' => __( 'Custom vertical offset (px)', 'evelia' ), 'default' => 16, 'min' => 0, 'max' => 400, 'show_if' => array( 'key' => 'position', 'value' => 'custom' ) ),
		array( 'key' => 'custom_side', 'type' => 'select', 'group' => __( 'Placement', 'evelia' ), 'label' => __( 'Custom placement anchor', 'evelia' ), 'default' => 'left', 'choices' => array( 'left' => __( 'From the left', 'evelia' ), 'right' => __( 'From the right', 'evelia' ) ), 'show_if' => array( 'key' => 'position', 'value' => 'custom' ) ),
		array( 'key' => 'hide_on_mobile', 'type' => 'toggle', 'group' => __( 'Placement', 'evelia' ), 'label' => __( 'Shrink seal slightly on small screens', 'evelia' ), 'default' => true ),
	);

	/* ---------------------------------------------------------------- */
	/* SOCIAL & SEO                                                     */
	/* ---------------------------------------------------------------- */
	$schema['social_seo'] = array(
		array( 'key' => 'social.instagram', 'type' => 'url', 'group' => __( 'Social links', 'evelia' ), 'label' => __( 'Instagram URL', 'evelia' ), 'default' => '' ),
		array( 'key' => 'social.facebook', 'type' => 'url', 'group' => __( 'Social links', 'evelia' ), 'label' => __( 'Facebook URL', 'evelia' ), 'default' => '' ),
		array( 'key' => 'social.tiktok', 'type' => 'url', 'group' => __( 'Social links', 'evelia' ), 'label' => __( 'TikTok URL', 'evelia' ), 'default' => '' ),
		array( 'key' => 'social.x', 'type' => 'url', 'group' => __( 'Social links', 'evelia' ), 'label' => __( 'X (Twitter) URL', 'evelia' ), 'default' => '' ),
		array( 'key' => 'social.whatsapp', 'type' => 'text', 'group' => __( 'Social links', 'evelia' ), 'label' => __( 'WhatsApp number (with country code)', 'evelia' ), 'default' => '' ),

		array( 'key' => 'seo.default_description', 'type' => 'textarea', 'group' => __( 'SEO defaults', 'evelia' ), 'label' => __( 'Default meta description', 'evelia' ), 'default' => '' ),
		array( 'key' => 'seo.default_share_image_id', 'type' => 'image', 'group' => __( 'SEO defaults', 'evelia' ), 'label' => __( 'Default social share image', 'evelia' ), 'default' => '' ),
	);

	return $schema;
}

/**
 * Default homepage section order/visibility for a fresh install.
 *
 * @return array<int,array{id:string,label:string,enabled:bool}>
 */
function evelia_default_homepage_sections() {
	return array(
		array( 'id' => 'hero', 'label' => __( 'Hero Banner', 'evelia' ), 'enabled' => true ),
		array( 'id' => 'usp', 'label' => __( 'Trust / USP Row', 'evelia' ), 'enabled' => true ),
		array( 'id' => 'categories', 'label' => __( 'Shop by Category', 'evelia' ), 'enabled' => true ),
		array( 'id' => 'featured_products', 'label' => __( 'Featured Products', 'evelia' ), 'enabled' => true ),
		array( 'id' => 'brand_story', 'label' => __( 'Brand Story', 'evelia' ), 'enabled' => true ),
		array( 'id' => 'ingredients_highlight', 'label' => __( 'Ingredients Highlight', 'evelia' ), 'enabled' => true ),
		array( 'id' => 'before_after', 'label' => __( 'Before & After', 'evelia' ), 'enabled' => true ),
		array( 'id' => 'testimonials', 'label' => __( 'Testimonials', 'evelia' ), 'enabled' => true ),
		array( 'id' => 'instagram', 'label' => __( 'Instagram Strip', 'evelia' ), 'enabled' => true ),
		array( 'id' => 'newsletter', 'label' => __( 'Newsletter Signup', 'evelia' ), 'enabled' => true ),
	);
}

/**
 * Per-section content field schema shared by every homepage section
 * block editor panel. Not every section uses every field (templates
 * simply ignore ones that don't apply), which keeps this one schema
 * reusable instead of maintaining ten near-identical variants.
 *
 * @return array<int,array>
 */
function evelia_homepage_block_fields() {
	return array(
		array( 'key' => 'eyebrow', 'type' => 'text', 'label' => __( 'Eyebrow / small label', 'evelia' ), 'default' => '' ),
		array( 'key' => 'heading', 'type' => 'text', 'label' => __( 'Heading', 'evelia' ), 'default' => '' ),
		array( 'key' => 'subheading', 'type' => 'textarea', 'label' => __( 'Subheading / description', 'evelia' ), 'default' => '' ),
		array( 'key' => 'image_id', 'type' => 'image', 'label' => __( 'Image', 'evelia' ), 'default' => '' ),
		array( 'key' => 'image_id_2', 'type' => 'image', 'label' => __( 'Second image (used by Before/After + hover sections)', 'evelia' ), 'default' => '' ),
		array( 'key' => 'gallery_ids', 'type' => 'gallery', 'label' => __( 'Image gallery (used by the Instagram Strip section)', 'evelia' ), 'default' => '' ),
		array( 'key' => 'button_text', 'type' => 'text', 'label' => __( 'Primary button text', 'evelia' ), 'default' => '' ),
		array( 'key' => 'button_link', 'type' => 'url', 'label' => __( 'Primary button link', 'evelia' ), 'default' => '' ),
		array( 'key' => 'button2_text', 'type' => 'text', 'label' => __( 'Secondary button text', 'evelia' ), 'default' => '' ),
		array( 'key' => 'button2_link', 'type' => 'url', 'label' => __( 'Secondary button link', 'evelia' ), 'default' => '' ),
		array( 'key' => 'item_count', 'type' => 'number', 'label' => __( 'Number of items to display', 'evelia' ), 'default' => 8, 'min' => 1, 'max' => 24 ),
		array( 'key' => 'background_color', 'type' => 'color', 'label' => __( 'Section background color', 'evelia' ), 'default' => '' ),
		array( 'key' => 'text_align', 'type' => 'select', 'label' => __( 'Text alignment', 'evelia' ), 'default' => 'center', 'choices' => array( 'center' => __( 'Center', 'evelia' ), 'start' => __( 'Start (left / right in RTL)', 'evelia' ) ) ),
		array( 'key' => 'animate', 'type' => 'toggle', 'label' => __( 'Animate into view on scroll', 'evelia' ), 'default' => true ),
		array( 'key' => 'spacing_top', 'type' => 'range', 'label' => __( 'Top spacing - desktop', 'evelia' ), 'default' => 72, 'min' => 0, 'max' => 200, 'unit' => 'px' ),
		array( 'key' => 'spacing_bottom', 'type' => 'range', 'label' => __( 'Bottom spacing - desktop', 'evelia' ), 'default' => 72, 'min' => 0, 'max' => 200, 'unit' => 'px' ),
		array( 'key' => 'spacing_top_mobile', 'type' => 'range', 'label' => __( 'Top spacing - mobile', 'evelia' ), 'default' => 44, 'min' => 0, 'max' => 120, 'unit' => 'px' ),
		array( 'key' => 'spacing_bottom_mobile', 'type' => 'range', 'label' => __( 'Bottom spacing - mobile', 'evelia' ), 'default' => 44, 'min' => 0, 'max' => 120, 'unit' => 'px' ),
		array( 'key' => 'hide_on_mobile', 'type' => 'toggle', 'label' => __( 'Hide this section on mobile', 'evelia' ), 'default' => false ),
		array( 'key' => 'hide_on_desktop', 'type' => 'toggle', 'label' => __( 'Hide this section on desktop', 'evelia' ), 'default' => false ),
	);
}
