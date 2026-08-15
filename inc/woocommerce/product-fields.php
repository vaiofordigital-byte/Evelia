<?php
/**
 * Luxury skincare product fields: ingredients, benefits, how-to-use
 * steps, and a before/after image pair. Stored as ordinary post meta
 * on the `product` post type, editable from a dedicated meta box.
 *
 * Skin type itself intentionally reuses the WooCommerce "Skin Type"
 * global attribute (provisioned in woocommerce-setup.php) rather than
 * a duplicate custom field, so it also participates in shop filtering
 * for free.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'EVELIA_SKINCARE_NONCE_ACTION', 'evelia_save_skincare_fields' );

/**
 * Register the meta box on the product edit screen.
 */
function evelia_register_skincare_meta_box() {
	add_meta_box(
		'evelia-skincare-details',
		__( 'Evelia Skincare Details', 'evelia' ),
		'evelia_render_skincare_meta_box',
		'product',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'evelia_register_skincare_meta_box' );

/**
 * Render the meta box fields.
 *
 * @param WP_Post $post Current product post.
 */
function evelia_render_skincare_meta_box( $post ) {
	wp_nonce_field( EVELIA_SKINCARE_NONCE_ACTION, 'evelia_skincare_nonce' );

	$ingredients = get_post_meta( $post->ID, '_evelia_ingredients', true );
	$benefits    = get_post_meta( $post->ID, '_evelia_benefits', true );
	$how_to_use  = get_post_meta( $post->ID, '_evelia_how_to_use', true );
	$before_id   = get_post_meta( $post->ID, '_evelia_before_image_id', true );
	$after_id    = get_post_meta( $post->ID, '_evelia_after_image_id', true );
	?>
	<div class="evelia-meta-box">
		<p class="description">
			<?php esc_html_e( 'These fields power the Ingredients / Benefits / How to Use tabs and the before &amp; after gallery on this product\'s page. One item per line.', 'evelia' ); ?>
		</p>

		<div class="evelia-meta-field">
			<label for="evelia_ingredients"><strong><?php esc_html_e( 'Ingredients (one per line)', 'evelia' ); ?></strong></label>
			<textarea id="evelia_ingredients" name="evelia_ingredients" rows="6" class="widefat"><?php echo esc_textarea( $ingredients ); ?></textarea>
			<p class="description"><?php esc_html_e( 'Example: Hyaluronic Acid, Niacinamide, Vitamin C', 'evelia' ); ?></p>
		</div>

		<div class="evelia-meta-field">
			<label for="evelia_benefits"><strong><?php esc_html_e( 'Benefits (one per line)', 'evelia' ); ?></strong></label>
			<textarea id="evelia_benefits" name="evelia_benefits" rows="5" class="widefat"><?php echo esc_textarea( $benefits ); ?></textarea>
			<p class="description"><?php esc_html_e( 'Example: Deeply hydrates for 72 hours', 'evelia' ); ?></p>
		</div>

		<div class="evelia-meta-field">
			<label for="evelia_how_to_use"><strong><?php esc_html_e( 'How to Use - steps (one per line, in order)', 'evelia' ); ?></strong></label>
			<textarea id="evelia_how_to_use" name="evelia_how_to_use" rows="5" class="widefat"><?php echo esc_textarea( $how_to_use ); ?></textarea>
			<p class="description"><?php esc_html_e( 'Example: Apply 2-3 drops to clean, damp skin every morning and evening.', 'evelia' ); ?></p>
		</div>

		<div class="evelia-meta-field evelia-meta-field--images">
			<div>
				<strong><?php esc_html_e( 'Before image', 'evelia' ); ?></strong>
				<?php evelia_render_admin_image_picker( 'evelia_before_image_id', $before_id ); ?>
			</div>
			<div>
				<strong><?php esc_html_e( 'After image', 'evelia' ); ?></strong>
				<?php evelia_render_admin_image_picker( 'evelia_after_image_id', $after_id ); ?>
			</div>
		</div>

		<p class="description">
			<?php
			printf(
				/* translators: %s: link to the global Skin Type attribute terms screen. */
				wp_kses(
					__( 'Skin type badges are managed as a normal WooCommerce attribute so they also work as shop filters. Assign this product\'s <a href="%s" target="_blank" rel="noopener">Skin Type terms here</a>, then add the "Skin Type" attribute to this product below.', 'evelia' ),
					array( 'a' => array( 'href' => array(), 'target' => array(), 'rel' => array() ) )
				),
				esc_url( admin_url( 'edit-tags.php?taxonomy=pa_skin-type&post_type=product' ) )
			);
			?>
		</p>
	</div>
	<?php
}

/**
 * Render a small reusable media picker used by the meta box above.
 *
 * @param string $field_name Input name (also used as id).
 * @param int    $value      Current attachment ID.
 */
function evelia_render_admin_image_picker( $field_name, $value ) {
	$url = $value ? wp_get_attachment_image_url( (int) $value, 'thumbnail' ) : '';
	?>
	<div class="evelia-image-field">
		<div class="evelia-image-field__preview" style="<?php echo $url ? 'background-image:url(' . esc_url( $url ) . ')' : ''; ?>"></div>
		<input type="hidden" class="evelia-image-field__input" id="<?php echo esc_attr( $field_name ); ?>" name="<?php echo esc_attr( $field_name ); ?>" value="<?php echo esc_attr( $value ); ?>">
		<button type="button" class="button evelia-image-field__select"><?php esc_html_e( 'Select image', 'evelia' ); ?></button>
		<button type="button" class="button-link evelia-image-field__remove"><?php esc_html_e( 'Remove', 'evelia' ); ?></button>
	</div>
	<?php
}

/**
 * Persist the meta box fields.
 *
 * @param int $post_id Product post ID.
 */
function evelia_save_skincare_fields( $post_id ) {
	if ( ! isset( $_POST['evelia_skincare_nonce'] ) || ! evelia_verify_admin_nonce( wp_unslash( $_POST['evelia_skincare_nonce'] ), EVELIA_SKINCARE_NONCE_ACTION ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields = array(
		'evelia_ingredients' => '_evelia_ingredients',
		'evelia_benefits'    => '_evelia_benefits',
		'evelia_how_to_use'  => '_evelia_how_to_use',
	);

	foreach ( $fields as $input_name => $meta_key ) {
		if ( isset( $_POST[ $input_name ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_textarea_field( wp_unslash( $_POST[ $input_name ] ) ) );
		}
	}

	$image_fields = array(
		'evelia_before_image_id' => '_evelia_before_image_id',
		'evelia_after_image_id'  => '_evelia_after_image_id',
	);

	foreach ( $image_fields as $input_name => $meta_key ) {
		if ( isset( $_POST[ $input_name ] ) ) {
			update_post_meta( $post_id, $meta_key, absint( $_POST[ $input_name ] ) );
		}
	}
}
add_action( 'save_post_product', 'evelia_save_skincare_fields' );

/**
 * Helper: split a newline-separated meta field into a clean array.
 *
 * @param int    $product_id Product ID.
 * @param string $meta_key   Meta key.
 * @return string[]
 */
function evelia_get_list_meta( $product_id, $meta_key ) {
	$raw = get_post_meta( $product_id, $meta_key, true );

	if ( ! $raw ) {
		return array();
	}

	$lines = preg_split( '/\r\n|\r|\n/', $raw );
	$lines = array_map( 'trim', $lines );

	return array_values( array_filter( $lines ) );
}

/**
 * Get the Skin Type terms assigned to a product (for badge display).
 *
 * @param int $product_id Product ID.
 * @return string[]
 */
function evelia_get_product_skin_types( $product_id ) {
	if ( ! taxonomy_exists( 'pa_skin-type' ) ) {
		return array();
	}

	$terms = get_the_terms( $product_id, 'pa_skin-type' );

	if ( empty( $terms ) || is_wp_error( $terms ) ) {
		return array();
	}

	return wp_list_pluck( $terms, 'name' );
}
