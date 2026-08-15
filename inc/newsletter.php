<?php
/**
 * Minimal, dependency-free newsletter signup capture.
 *
 * Stores subscribers as a lightweight custom post type so the store
 * owner has an exportable list in wp-admin from day one, with an
 * `evelia_newsletter_signup` action any developer can hook to forward
 * new subscribers to Mailchimp/Klaviyo/etc.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the `evelia_subscriber` post type (admin-visible list, not
 * publicly queryable/routable).
 */
function evelia_register_subscriber_post_type() {
	register_post_type(
		'evelia_subscriber',
		array(
			'label'           => __( 'Newsletter Subscribers', 'evelia' ),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => 'evelia-theme-options',
			'capability_type' => 'page',
			'supports'        => array( 'title' ),
			'menu_icon'       => 'dashicons-email',
			'labels'          => array(
				'name'          => __( 'Newsletter Subscribers', 'evelia' ),
				'singular_name' => __( 'Subscriber', 'evelia' ),
				'all_items'     => __( 'Newsletter Subscribers', 'evelia' ),
			),
		)
	);
}
add_action( 'init', 'evelia_register_subscriber_post_type' );

/**
 * Handle the AJAX newsletter signup submission.
 */
function evelia_ajax_newsletter_signup() {
	check_ajax_referer( 'evelia-wc-nonce', 'nonce' );

	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';

	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'Please enter a valid email address.', 'evelia' ) ) );
	}

	$existing_query = new WP_Query(
		array(
			'post_type'              => 'evelia_subscriber',
			'title'                  => $email,
			'posts_per_page'         => 1,
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		)
	);

	if ( ! $existing_query->have_posts() ) {
		$post_id = wp_insert_post(
			array(
				'post_type'   => 'evelia_subscriber',
				'post_title'  => $email,
				'post_status' => 'publish',
			)
		);

		if ( $post_id && ! is_wp_error( $post_id ) ) {
			/**
			 * Fires when a new newsletter subscriber signs up.
			 *
			 * @param string $email   Subscriber email address.
			 * @param int    $post_id Subscriber record post ID.
			 */
			do_action( 'evelia_newsletter_signup', $email, $post_id );
		}
	}

	wp_send_json_success( array( 'message' => __( 'Thank you for subscribing!', 'evelia' ) ) );
}
add_action( 'wp_ajax_evelia_newsletter_signup', 'evelia_ajax_newsletter_signup' );
add_action( 'wp_ajax_nopriv_evelia_newsletter_signup', 'evelia_ajax_newsletter_signup' );
