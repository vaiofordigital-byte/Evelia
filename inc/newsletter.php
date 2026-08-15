<?php
/**
 * Minimal, dependency-free newsletter signup capture.
 *
 * Subscribers are stored as a simple list inside one `wp_option`
 * (`evelia_newsletter_subscribers`) rather than a custom post type or
 * custom database table - registering post types/tables is considered
 * plugin-territory functionality for a theme, while storing a small
 * option is exactly the kind of thing a theme is expected to do. An
 * `evelia_newsletter_signup` action fires for every new subscriber so
 * a developer can forward them to Mailchimp/Klaviyo/etc., and a
 * simple admin screen under Evelia lets the store owner view/export
 * the list without needing a database client.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const EVELIA_NEWSLETTER_OPTION = 'evelia_newsletter_subscribers';

/**
 * Handle the AJAX newsletter signup submission.
 */
function evelia_ajax_newsletter_signup() {
	check_ajax_referer( 'evelia-wc-nonce', 'nonce' );

	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';

	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'Please enter a valid email address.', 'evelia' ) ) );
	}

	$subscribers = evelia_get_newsletter_subscribers();

	if ( ! in_array( $email, $subscribers, true ) ) {
		$subscribers[] = $email;
		update_option( EVELIA_NEWSLETTER_OPTION, $subscribers, false );

		/**
		 * Fires when a new newsletter subscriber signs up.
		 *
		 * @param string $email Subscriber email address.
		 */
		do_action( 'evelia_newsletter_signup', $email );
	}

	wp_send_json_success( array( 'message' => __( 'Thank you for subscribing!', 'evelia' ) ) );
}
add_action( 'wp_ajax_evelia_newsletter_signup', 'evelia_ajax_newsletter_signup' );
add_action( 'wp_ajax_nopriv_evelia_newsletter_signup', 'evelia_ajax_newsletter_signup' );

/**
 * @return string[] Stored subscriber email addresses.
 */
function evelia_get_newsletter_subscribers() {
	$subscribers = get_option( EVELIA_NEWSLETTER_OPTION, array() );

	return is_array( $subscribers ) ? $subscribers : array();
}

/**
 * Register the "Newsletter Subscribers" admin screen under the Evelia
 * menu (read-only list + CSV export), and handle the export request.
 */
function evelia_register_newsletter_admin_page() {
	add_submenu_page(
		'evelia-theme-options',
		__( 'Newsletter Subscribers', 'evelia' ),
		__( 'Newsletter Subscribers', 'evelia' ),
		'manage_options',
		'evelia-newsletter-subscribers',
		'evelia_render_newsletter_admin_page'
	);
}
add_action( 'admin_menu', 'evelia_register_newsletter_admin_page', 20 );

/**
 * Render the subscriber list + CSV export button.
 */
function evelia_render_newsletter_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	if ( isset( $_GET['evelia_export_csv'] ) && evelia_verify_admin_nonce( wp_unslash( $_GET['_wpnonce'] ?? '' ), 'evelia_export_newsletter' ) ) {
		evelia_export_newsletter_csv();
	}

	$subscribers = evelia_get_newsletter_subscribers();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Newsletter Subscribers', 'evelia' ); ?></h1>
		<p>
			<?php
			printf(
				/* translators: %d: subscriber count. */
				esc_html( _n( '%d subscriber collected through the homepage/footer signup form.', '%d subscribers collected through the homepage/footer signup form.', count( $subscribers ), 'evelia' ) ),
				count( $subscribers )
			);
			?>
		</p>
		<?php if ( ! empty( $subscribers ) ) : ?>
			<p>
				<a class="button button-primary" href="<?php echo esc_url( wp_nonce_url( add_query_arg( 'evelia_export_csv', '1' ), 'evelia_export_newsletter' ) ); ?>">
					<?php esc_html_e( 'Export as CSV', 'evelia' ); ?>
				</a>
			</p>
			<table class="widefat striped">
				<thead>
					<tr><th><?php esc_html_e( 'Email address', 'evelia' ); ?></th></tr>
				</thead>
				<tbody>
					<?php foreach ( $subscribers as $subscriber ) : ?>
						<tr><td><?php echo esc_html( $subscriber ); ?></td></tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Stream the subscriber list as a downloadable CSV file.
 */
function evelia_export_newsletter_csv() {
	$subscribers = evelia_get_newsletter_subscribers();

	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename="newsletter-subscribers.csv"' );

	echo "email\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- static header row, not user input.
	foreach ( $subscribers as $subscriber ) {
		echo esc_html( $subscriber ) . "\n";
	}
	exit;
}
