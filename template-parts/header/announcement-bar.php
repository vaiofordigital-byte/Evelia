<?php
/**
 * Announcement bar template part.
 *
 * @package Evelia
 */

if ( ! evelia_get_option( 'header.announcement_enabled', true ) ) {
	return;
}

$evelia_text        = evelia_get_option( 'header.announcement_text' );
$evelia_link        = evelia_get_option( 'header.announcement_link' );
$evelia_dismissible  = evelia_get_option( 'header.announcement_dismissible', true );

if ( empty( $evelia_text ) ) {
	return;
}
?>
<div class="evelia-announcement-bar" data-evelia-announcement <?php echo $evelia_dismissible ? 'data-dismissible="1"' : ''; ?>>
	<?php if ( $evelia_link ) : ?>
		<a href="<?php echo esc_url( $evelia_link ); ?>"><?php echo esc_html( $evelia_text ); ?></a>
	<?php else : ?>
		<span><?php echo esc_html( $evelia_text ); ?></span>
	<?php endif; ?>

	<?php if ( $evelia_dismissible ) : ?>
		<button type="button" class="evelia-announcement-bar__close" aria-label="<?php esc_attr_e( 'Dismiss announcement', 'evelia' ); ?>">&times;</button>
	<?php endif; ?>
</div>
