<?php
/**
 * Comments template.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="evelia-comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="evelia-comments__title">
			<?php
			$evelia_comment_count = get_comments_number();
			printf(
				/* translators: %s: number of comments. */
				esc_html( _n( '%s Comment', '%s Comments', $evelia_comment_count, 'evelia' ) ),
				esc_html( number_format_i18n( $evelia_comment_count ) )
			);
			?>
		</h2>

		<ol class="evelia-comment-list">
			<?php
			wp_list_comments(
				array(
					'style'      => 'ol',
					'short_ping' => true,
					'avatar_size' => 48,
				)
			);
			?>
		</ol>

		<?php the_comments_pagination(); ?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p class="evelia-comments-closed"><?php esc_html_e( 'Comments are closed.', 'evelia' ); ?></p>
	<?php endif; ?>

	<?php comment_form(); ?>
</div>
