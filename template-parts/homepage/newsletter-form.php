<?php
/**
 * Reusable newsletter signup form (footer + homepage newsletter section).
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<form class="evelia-newsletter__form" data-evelia-newsletter-form>
	<label class="evelia-visually-hidden" for="evelia-newsletter-email"><?php esc_html_e( 'Email address', 'evelia' ); ?></label>
	<input type="email" id="evelia-newsletter-email" name="email" required placeholder="<?php esc_attr_e( 'Your email address', 'evelia' ); ?>">
	<button type="submit" class="evelia-btn evelia-btn--accent">
		<?php esc_html_e( 'Subscribe', 'evelia' ); ?>
	</button>
	<p class="evelia-newsletter__message" data-evelia-newsletter-message role="status" aria-live="polite"></p>
</form>
