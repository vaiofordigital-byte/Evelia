<?php
/**
 * Shop archive display logic: toolbar layout, sidebar filters, quick
 * view AJAX endpoint, and wishlist-button markup.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Wrap WooCommerce's default result-count + ordering controls (which
 * fire on `woocommerce_before_shop_loop` at priority 20/30) in a single
 * flex toolbar, without needing to override archive-product.php.
 */
function evelia_open_shop_toolbar() {
	if ( ! is_shop() && ! is_product_taxonomy() ) {
		return;
	}

	if ( ! evelia_get_option( 'shop.show_result_count', true ) && ! evelia_get_option( 'shop.show_sorting', true ) ) {
		return;
	}

	echo '<div class="evelia-shop-toolbar">';

	if ( ( is_shop() || is_product_taxonomy() ) && evelia_get_option( 'shop.show_filters', true ) ) {
		echo '<button type="button" class="evelia-btn evelia-btn--sm evelia-btn--secondary evelia-filter-toggle" aria-controls="evelia-shop-filters" aria-expanded="false">' . esc_html__( 'Filters', 'evelia' ) . '</button>';
	}
}
add_action( 'woocommerce_before_shop_loop', 'evelia_open_shop_toolbar', 15 );

/**
 * Close the toolbar wrapper opened above.
 */
function evelia_close_shop_toolbar() {
	if ( ! is_shop() && ! is_product_taxonomy() ) {
		return;
	}

	if ( ! evelia_get_option( 'shop.show_result_count', true ) && ! evelia_get_option( 'shop.show_sorting', true ) ) {
		return;
	}

	echo '</div>';
}
add_action( 'woocommerce_before_shop_loop', 'evelia_close_shop_toolbar', 35 );

/**
 * Hide result count / sorting individually when disabled.
 */
function evelia_maybe_hide_result_count_and_sorting() {
	if ( ! evelia_get_option( 'shop.show_result_count', true ) ) {
		remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
	}

	if ( ! evelia_get_option( 'shop.show_sorting', true ) ) {
		remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
	}
}
add_action( 'wp', 'evelia_maybe_hide_result_count_and_sorting' );

/**
 * Whether the current request should show the shop filter sidebar.
 *
 * @return bool
 */
function evelia_shop_has_sidebar() {
	return ( is_shop() || is_product_taxonomy() ) && evelia_get_option( 'shop.show_filters', true );
}

/**
 * Render the shop filter sidebar: store-configured widgets if present,
 * otherwise a sensible default set (category list, price filter, and
 * one attribute filter per configured taxonomy such as Skin Type) so
 * filtering works immediately on a fresh install.
 */
function evelia_render_shop_filters() {
	echo '<div class="evelia-filter-group">';
	echo '<h3 class="evelia-widget-title">' . esc_html__( 'Filter', 'evelia' ) . '</h3>';
	echo '</div>';

	if ( is_active_sidebar( 'evelia-shop-sidebar' ) ) {
		dynamic_sidebar( 'evelia-shop-sidebar' );
		return;
	}

	if ( evelia_get_option( 'shop.filter_by_category', true ) && class_exists( 'WC_Widget_Product_Categories' ) ) {
		echo '<div class="evelia-filter-group">';
		the_widget( 'WC_Widget_Product_Categories', array( 'title' => __( 'Categories', 'evelia' ), 'hierarchical' => 1, 'show_children_only' => 0 ) );
		echo '</div>';
	}

	if ( evelia_get_option( 'shop.filter_by_price', true ) && class_exists( 'WC_Widget_Price_Filter' ) ) {
		echo '<div class="evelia-filter-group">';
		the_widget( 'WC_Widget_Price_Filter', array( 'title' => __( 'Price', 'evelia' ) ) );
		echo '</div>';
	}

	if ( evelia_get_option( 'shop.filter_by_attribute', true ) && class_exists( 'WC_Widget_Layered_Nav' ) && taxonomy_exists( 'pa_skin-type' ) ) {
		echo '<div class="evelia-filter-group">';
		the_widget( 'WC_Widget_Layered_Nav', array( 'title' => __( 'Skin Type', 'evelia' ), 'attribute' => 'skin-type', 'query_type' => 'or' ) );
		echo '</div>';
	}
}

/**
 * AJAX: Quick View modal content for a given product ID.
 */
function evelia_ajax_quick_view() {
	check_ajax_referer( 'evelia-wc-nonce', 'nonce' );

	$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	$product    = $product_id ? wc_get_product( $product_id ) : null;

	if ( ! $product ) {
		wp_send_json_error( array( 'message' => __( 'Product not found.', 'evelia' ) ) );
	}

	ob_start();
	?>
	<div class="evelia-quick-view">
		<div class="evelia-quick-view__media">
			<?php echo $product->get_image( 'evelia-product-card' ); // phpcs:ignore WordPress.Security.EscapeOutput -- WooCommerce escapes attachment output internally. ?>
		</div>
		<div class="evelia-quick-view__summary">
			<h2><?php echo esc_html( $product->get_name() ); ?></h2>
			<div class="price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
			<div class="evelia-quick-view__excerpt">
				<?php echo wp_kses_post( wpautop( $product->get_short_description() ) ); ?>
			</div>
			<div class="evelia-quick-view__cart">
				<?php woocommerce_template_single_add_to_cart(); ?>
			</div>
			<a class="evelia-btn evelia-btn--sm evelia-btn--secondary" href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>">
				<?php esc_html_e( 'View full details', 'evelia' ); ?>
			</a>
		</div>
	</div>
	<?php
	$html = ob_get_clean();

	wp_send_json_success( array( 'html' => $html ) );
}
add_action( 'wp_ajax_evelia_quick_view', 'evelia_ajax_quick_view' );
add_action( 'wp_ajax_nopriv_evelia_quick_view', 'evelia_ajax_quick_view' );

/**
 * Render the wishlist toggle button used on product cards and the
 * single product page. Pure front-end (localStorage) by default so it
 * works with zero backend/account requirement; fires a
 * `evelia:wishlist:change` DOM event any real wishlist plugin can
 * listen for, and the markup is filterable so such a plugin can
 * replace it outright.
 *
 * @param int $product_id Product ID.
 */
function evelia_render_wishlist_button( $product_id ) {
	if ( ! evelia_get_option( 'shop.wishlist_enabled', true ) ) {
		return;
	}

	ob_start();
	evelia_icon( 'heart' );
	$icon = ob_get_clean();

	$html = sprintf(
		'<button type="button" class="evelia-icon-btn evelia-wishlist-btn" data-product-id="%1$d" aria-pressed="false" aria-label="%2$s">%3$s</button>',
		absint( $product_id ),
		esc_attr__( 'Add to wishlist', 'evelia' ),
		$icon
	);

	echo apply_filters( 'evelia_wishlist_button_html', $html, $product_id ); // phpcs:ignore WordPress.Security.EscapeOutput -- filterable trusted markup, built from escaped pieces above.
}

/**
 * AJAX: return rendered product-card HTML for a list of product IDs
 * (used by the Wishlist page template to hydrate localStorage IDs
 * into visible product cards).
 */
function evelia_ajax_get_wishlist_products() {
	check_ajax_referer( 'evelia-wc-nonce', 'nonce' );

	$ids = isset( $_POST['ids'] ) ? array_map( 'absint', (array) $_POST['ids'] ) : array();
	$ids = array_filter( $ids );

	if ( empty( $ids ) ) {
		wp_send_json_success( array( 'html' => '' ) );
	}

	$query = new WP_Query(
		array(
			'post_type'      => 'product',
			'post__in'       => $ids,
			'orderby'        => 'post__in',
			'posts_per_page' => 100,
		)
	);

	ob_start();
	if ( $query->have_posts() ) {
		echo '<div class="evelia-shop-grid">';
		while ( $query->have_posts() ) {
			$query->the_post();
			wc_get_template_part( 'content', 'product' );
		}
		echo '</div>';
	} else {
		echo '<p>' . esc_html__( 'Your wishlist is empty.', 'evelia' ) . '</p>';
	}
	wp_reset_postdata();
	$html = ob_get_clean();

	wp_send_json_success( array( 'html' => $html ) );
}
add_action( 'wp_ajax_evelia_get_wishlist_products', 'evelia_ajax_get_wishlist_products' );
add_action( 'wp_ajax_nopriv_evelia_get_wishlist_products', 'evelia_ajax_get_wishlist_products' );
