<?php
/**
 * 404 error template.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="evelia-main evelia-section">
	<div class="evelia-container evelia-text-center" style="padding-block:80px;">
		<p class="evelia-eyebrow"><?php esc_html_e( '404', 'evelia' ); ?></p>
		<h1><?php esc_html_e( 'This page has wandered off.', 'evelia' ); ?></h1>
		<p><?php esc_html_e( 'The page you are looking for might have been moved or no longer exists.', 'evelia' ); ?></p>

		<div class="evelia-hero__actions" style="margin-top:1.5rem;">
			<a class="evelia-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to Home', 'evelia' ); ?></a>
			<?php if ( class_exists( 'WooCommerce' ) ) : ?>
				<a class="evelia-btn evelia-btn--secondary" href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>"><?php esc_html_e( 'Continue Shopping', 'evelia' ); ?></a>
			<?php endif; ?>
		</div>

		<div style="max-width:420px;margin:2.5rem auto 0;">
			<?php get_search_form(); ?>
		</div>
	</div>
</main>

<?php
get_footer();
