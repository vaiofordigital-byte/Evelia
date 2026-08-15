<?php
/**
 * Footer template.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
	<footer id="colophon" class="evelia-footer">
		<?php get_template_part( 'template-parts/footer/footer-widgets' ); ?>

		<div class="evelia-footer__bottom">
			<p class="evelia-footer__copyright">
				&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'evelia' ); ?>
			</p>
			<div class="evelia-footer__payment-icons" aria-hidden="true">
				<?php if ( class_exists( 'WooCommerce' ) ) : ?>
					<span class="evelia-visually-hidden"><?php esc_html_e( 'Accepted payment methods are configured in WooCommerce settings.', 'evelia' ); ?></span>
				<?php endif; ?>
			</div>
		</div>
	</footer>
</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
