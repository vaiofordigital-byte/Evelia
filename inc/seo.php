<?php
/**
 * Lightweight, built-in SEO output: meta description, Open Graph/Twitter
 * cards, canonical URL, and Product/Organization structured data.
 *
 * This is intentionally minimal and fully deferential to a dedicated
 * SEO plugin (Yoast, Rank Math, SEOPress, etc.) - if one is active, its
 * output takes over automatically because this module skips anything a
 * detected SEO plugin already provides.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether a dedicated SEO plugin is already active.
 *
 * @return bool
 */
function evelia_has_seo_plugin() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || class_exists( 'All_in_One_SEO_Pack' );
}

/**
 * Print meta description, canonical link, Open Graph and Twitter Card
 * tags, and Product structured data on single product pages.
 */
function evelia_output_seo_meta() {
	if ( evelia_has_seo_plugin() ) {
		return;
	}

	$description = evelia_get_seo_description();
	$title       = evelia_get_seo_title();
	$image       = evelia_get_seo_image();
	$url         = evelia_get_seo_canonical();

	if ( $description ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
	}

	printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $url ) );

	printf( '<meta property="og:type" content="%s">' . "\n", esc_attr( is_product() ? 'product' : 'website' ) );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );

	if ( $description ) {
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $description ) );
	}

	if ( $image ) {
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	} else {
		echo '<meta name="twitter:card" content="summary">' . "\n";
	}

	printf( '<meta name="twitter:title" content="%s">' . "\n", esc_attr( $title ) );

	if ( is_product() ) {
		evelia_output_product_schema();
	} else {
		evelia_output_organization_schema();
	}
}
add_action( 'wp_head', 'evelia_output_seo_meta', 3 );

/**
 * @return string
 */
function evelia_get_seo_title() {
	if ( is_singular() ) {
		return wp_get_document_title();
	}

	return wp_get_document_title();
}

/**
 * @return string
 */
function evelia_get_seo_description() {
	if ( is_product() ) {
		global $post;
		$excerpt = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_strip_all_tags( $post->post_content );
		return wp_trim_words( $excerpt, 35 );
	}

	if ( is_singular() && has_excerpt() ) {
		return wp_trim_words( get_the_excerpt(), 35 );
	}

	if ( is_singular() ) {
		global $post;
		return $post ? wp_trim_words( wp_strip_all_tags( $post->post_content ), 35 ) : '';
	}

	return evelia_get_option( 'social_seo.seo.default_description', get_bloginfo( 'description' ) );
}

/**
 * @return string
 */
function evelia_get_seo_image() {
	if ( is_singular() && has_post_thumbnail() ) {
		return get_the_post_thumbnail_url( get_the_ID(), 'large' );
	}

	$fallback_id = evelia_get_option( 'social_seo.seo.default_share_image_id' );

	return $fallback_id ? wp_get_attachment_image_url( $fallback_id, 'large' ) : '';
}

/**
 * @return string
 */
function evelia_get_seo_canonical() {
	global $wp;
	return home_url( add_query_arg( array(), $wp->request ) );
}

/**
 * Print Product structured data (schema.org/Product) for rich results
 * (price, availability, aggregate rating) on single product pages.
 */
function evelia_output_product_schema() {
	global $product;

	if ( ! $product instanceof WC_Product ) {
		return;
	}

	$data = array(
		'@context'    => 'https://schema.org/',
		'@type'       => 'Product',
		'name'        => $product->get_name(),
		'description' => wp_strip_all_tags( $product->get_short_description() ? $product->get_short_description() : $product->get_description() ),
		'sku'         => $product->get_sku(),
		'offers'      => array(
			'@type'         => 'Offer',
			'url'           => get_permalink( $product->get_id() ),
			'priceCurrency' => get_woocommerce_currency(),
			'price'         => $product->get_price(),
			'availability'  => $product->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
		),
	);

	$image_id = $product->get_image_id();
	if ( $image_id ) {
		$data['image'] = wp_get_attachment_image_url( $image_id, 'large' );
	}

	if ( $product->get_review_count() > 0 ) {
		$data['aggregateRating'] = array(
			'@type'       => 'AggregateRating',
			'ratingValue' => $product->get_average_rating(),
			'reviewCount' => $product->get_review_count(),
		);
	}

	echo '<script type="application/ld+json">' . wp_json_encode( $data ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- wp_json_encode() output is safe for a JSON-LD script tag.
}

/**
 * Print Organization structured data with the store's identity - all
 * values are Theme-Options/site-settings-driven, no hardcoded brand.
 */
function evelia_output_organization_schema() {
	$logo_id = get_theme_mod( 'custom_logo' );

	$data = array(
		'@context' => 'https://schema.org/',
		'@type'    => 'Organization',
		'name'     => get_bloginfo( 'name' ),
		'url'      => home_url( '/' ),
	);

	if ( $logo_id ) {
		$data['logo'] = wp_get_attachment_image_url( $logo_id, 'medium' );
	}

	$socials = array_filter(
		array(
			evelia_get_option( 'social_seo.social.instagram' ),
			evelia_get_option( 'social_seo.social.facebook' ),
			evelia_get_option( 'social_seo.social.tiktok' ),
			evelia_get_option( 'social_seo.social.x' ),
		)
	);

	if ( ! empty( $socials ) ) {
		$data['sameAs'] = array_values( $socials );
	}

	echo '<script type="application/ld+json">' . wp_json_encode( $data ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- wp_json_encode() output is safe for a JSON-LD script tag.
}
