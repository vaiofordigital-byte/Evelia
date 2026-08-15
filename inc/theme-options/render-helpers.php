<?php
/**
 * Theme Options admin renderer + sanitizer.
 *
 * Both directions (render a field, sanitize a field) walk the exact
 * same schema declared in fields.php, so every field type has to be
 * taught to this file exactly once.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get a value out of a tab's stored options using a dot-notation key
 * (e.g. 'colors.primary').
 *
 * @param array  $tab_options Options already scoped to one tab.
 * @param string $key         Dot-notation key.
 * @param mixed  $default     Fallback.
 * @return mixed
 */
function evelia_options_dig( $tab_options, $key, $default = '' ) {
	$segments = explode( '.', $key );
	$value    = $tab_options;

	foreach ( $segments as $segment ) {
		if ( is_array( $value ) && array_key_exists( $segment, $value ) ) {
			$value = $value[ $segment ];
		} else {
			return $default;
		}
	}

	return $value;
}

/**
 * Render one field's <tr> row inside the settings table.
 *
 * @param string $tab_key Tab/section key, used to build the input name.
 * @param array  $field   Field definition.
 * @param mixed  $value   Current value.
 */
function evelia_options_render_field( $tab_key, $field, $value ) {
	$name = sprintf( 'evelia_options[%s][%s]', $tab_key, $field['key'] );
	$id   = 'evelia-field-' . sanitize_html_class( str_replace( array( '.', '[', ']' ), '-', $tab_key . '-' . $field['key'] ) );

	evelia_options_render_field_raw( $id, $name, $tab_key . '.' . $field['key'], $field, $value );
}

/**
 * Render one field given an already-built input id/name (used both by
 * the standard per-tab renderer above and the homepage section block
 * editor, which nests fields one level deeper).
 *
 * @param string $id            HTML id attribute.
 * @param string $name          HTML name attribute.
 * @param string $show_if_scope Dot-notation scope used to resolve `show_if` targets.
 * @param array  $field         Field definition.
 * @param mixed  $value         Current value.
 */
function evelia_options_render_field_raw( $id, $name, $show_if_scope, $field, $value ) {
	$type    = $field['type'];
	$show_if = $field['show_if'] ?? null;

	$row_attrs = '';
	if ( $show_if ) {
		$scope_parts = explode( '.', $show_if_scope );
		array_pop( $scope_parts );
		$scope_parts[] = $show_if['key'];

		$row_attrs = sprintf(
			' data-show-if-key="%s" data-show-if-value="%s"',
			esc_attr( implode( '.', $scope_parts ) ),
			esc_attr( $show_if['value'] )
		);
	}

	echo '<div class="evelia-field-row"' . $row_attrs . '>'; // phpcs:ignore WordPress.Security.EscapeOutput -- built from esc_attr() above.
	echo '<label for="' . esc_attr( $id ) . '">' . esc_html( $field['label'] ) . '</label>';
	echo '<div class="evelia-field-control">';

	switch ( $type ) {
		case 'toggle':
			printf(
				'<label class="evelia-switch"><input type="checkbox" id="%1$s" name="%2$s" value="1" %3$s><span class="evelia-switch__track"></span></label>',
				esc_attr( $id ),
				esc_attr( $name ),
				checked( (bool) $value, true, false )
			);
			break;

		case 'color':
			printf(
				'<input type="text" class="evelia-color-field" id="%1$s" name="%2$s" value="%3$s" data-default-color="%4$s">',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( $value ),
				esc_attr( $field['default'] ?? '' )
			);
			break;

		case 'select':
			echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">';
			foreach ( (array) ( $field['choices'] ?? array() ) as $choice_value => $choice_label ) {
				printf(
					'<option value="%1$s" %2$s>%3$s</option>',
					esc_attr( $choice_value ),
					selected( (string) $value, (string) $choice_value, false ),
					esc_html( $choice_label )
				);
			}
			echo '</select>';
			break;

		case 'range':
			printf(
				'<div class="evelia-range-field"><input type="range" id="%1$s" name="%2$s" value="%3$s" min="%4$s" max="%5$s" step="1" oninput="this.nextElementSibling.textContent=this.value+\'%6$s\'"><output>%3$s%6$s</output></div>',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( $value ),
				esc_attr( $field['min'] ?? 0 ),
				esc_attr( $field['max'] ?? 100 ),
				esc_attr( $field['unit'] ?? '' )
			);
			break;

		case 'number':
			printf(
				'<input type="number" id="%1$s" name="%2$s" value="%3$s" min="%4$s" max="%5$s">',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( $value ),
				esc_attr( $field['min'] ?? 0 ),
				esc_attr( $field['max'] ?? 999999 )
			);
			break;

		case 'textarea':
			printf(
				'<textarea id="%1$s" name="%2$s" rows="4">%3$s</textarea>',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_textarea( $value )
			);
			break;

		case 'url':
			printf(
				'<input type="url" id="%1$s" name="%2$s" value="%3$s" placeholder="https://">',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( $value )
			);
			break;

		case 'image':
			$image_url = $value ? wp_get_attachment_image_url( (int) $value, 'thumbnail' ) : '';
			echo '<div class="evelia-image-field">';
			printf(
				'<div class="evelia-image-field__preview" style="%s"></div>',
				$image_url ? 'background-image:url(' . esc_url( $image_url ) . ')' : ''
			);
			printf(
				'<input type="hidden" class="evelia-image-field__input" id="%1$s" name="%2$s" value="%3$s">',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( $value )
			);
			echo '<button type="button" class="button evelia-image-field__select">' . esc_html__( 'Select image', 'evelia' ) . '</button> ';
			echo '<button type="button" class="button-link evelia-image-field__remove">' . esc_html__( 'Remove', 'evelia' ) . '</button>';
			echo '</div>';
			break;

		case 'gallery':
			$ids = array_filter( array_map( 'absint', explode( ',', (string) $value ) ) );
			echo '<div class="evelia-gallery-field">';
			echo '<div class="evelia-gallery-field__items">';
			foreach ( $ids as $attachment_id ) {
				$thumb = wp_get_attachment_image_url( $attachment_id, 'thumbnail' );
				if ( ! $thumb ) {
					continue;
				}
				printf(
					'<span class="evelia-gallery-field__item" data-id="%1$d"><img src="%2$s" alt=""><button type="button" class="evelia-gallery-field__remove-item" aria-label="%3$s">&times;</button></span>',
					absint( $attachment_id ),
					esc_url( $thumb ),
					esc_attr__( 'Remove image', 'evelia' )
				);
			}
			echo '</div>';
			printf(
				'<input type="hidden" class="evelia-gallery-field__input" id="%1$s" name="%2$s" value="%3$s">',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( $value )
			);
			echo '<button type="button" class="button evelia-gallery-field__select">' . esc_html__( 'Add images', 'evelia' ) . '</button>';
			echo '</div>';
			break;

		default: // text
			printf(
				'<input type="text" id="%1$s" name="%2$s" value="%3$s">',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( $value )
			);
			break;
	}

	if ( ! empty( $field['desc'] ) ) {
		echo '<p class="evelia-field-desc">' . esc_html( $field['desc'] ) . '</p>';
	}

	echo '</div></div>';
}

/**
 * Render an entire tab: fields grouped visually by their `group` key.
 *
 * @param string $tab_key Tab key.
 * @param array  $fields  Field definitions for this tab.
 * @param array  $options Full saved options array.
 */
function evelia_options_render_tab_fields( $tab_key, $fields, $options ) {
	$tab_options = $options[ $tab_key ] ?? array();
	$groups      = array();

	foreach ( $fields as $field ) {
		$group_label              = $field['group'] ?? '';
		$groups[ $group_label ][] = $field;
	}

	foreach ( $groups as $group_label => $group_fields ) {
		echo '<div class="evelia-field-group">';
		if ( $group_label ) {
			echo '<h3 class="evelia-field-group__title">' . esc_html( $group_label ) . '</h3>';
		}
		echo '<div class="evelia-field-group__body">';

		foreach ( $group_fields as $field ) {
			$value = evelia_options_dig( $tab_options, $field['key'], $field['default'] ?? '' );
			evelia_options_render_field( $tab_key, $field, $value );
		}

		echo '</div></div>';
	}
}

/**
 * Normalize a raw submitted value before it reaches a WordPress core
 * sanitize function. Checkboxes are simply absent from $_POST when
 * unchecked (becomes `false`); any other field that is unexpectedly
 * missing (a partial/manual POST, a field temporarily hidden by a
 * `show_if` rule, etc.) falls back to its declared default rather
 * than `null`, since passing `null` into `sanitize_text_field()` and
 * friends is deprecated as of PHP 8.1.
 *
 * @param mixed $raw   Raw value (possibly null).
 * @param array $field Field definition.
 * @return mixed
 */
function evelia_options_normalize_raw( $raw, $field ) {
	if ( null !== $raw ) {
		return $raw;
	}

	if ( 'toggle' === $field['type'] ) {
		return false;
	}

	return $field['default'] ?? '';
}

/**
 * Sanitize one submitted value according to its field definition.
 *
 * @param array $field Field definition.
 * @param mixed $raw   Raw submitted value (already slashed-stripped by WP).
 * @return mixed
 */
function evelia_options_sanitize_value( $field, $raw ) {
	switch ( $field['type'] ) {
		case 'toggle':
			return ! empty( $raw );

		case 'color':
			return evelia_sanitize_hex_color_with_default( $raw, $field['default'] ?? '#000000' );

		case 'select':
			return evelia_sanitize_choice( $raw, array_keys( (array) ( $field['choices'] ?? array() ) ), $field['default'] ?? '' );

		case 'range':
		case 'number':
			return evelia_sanitize_int_range( $raw, $field['min'] ?? 0, $field['max'] ?? 999999, $field['default'] ?? 0 );

		case 'textarea':
			return sanitize_textarea_field( $raw );

		case 'url':
			return evelia_sanitize_url_field( $raw );

		case 'image':
			return absint( $raw );

		case 'gallery':
			$ids = array_filter( array_map( 'absint', explode( ',', (string) $raw ) ) );
			return implode( ',', $ids );

		default:
			return sanitize_text_field( $raw );
	}
}

/**
 * Sanitize and merge a full Theme Options submission against the
 * declared schema. Anything not declared in the schema (or in the
 * homepage sections/blocks structures, handled separately) is dropped,
 * which is the safest default for an admin-only settings form.
 *
 * @param array $input Raw $_POST['evelia_options'] value.
 * @return array
 */
function evelia_options_sanitize_all( $input ) {
	$input  = is_array( $input ) ? $input : array();
	$schema = evelia_theme_options_schema();
	$clean  = array();

	foreach ( $schema as $tab_key => $fields ) {
		$tab_input = $input[ $tab_key ] ?? array();

		foreach ( $fields as $field ) {
			$raw = evelia_options_dig( $tab_input, $field['key'], null );
			$raw = evelia_options_normalize_raw( $raw, $field );

			$sanitized = evelia_options_sanitize_value( $field, $raw );
			evelia_options_set( $clean, $tab_key . '.' . $field['key'], $sanitized );
		}
	}

	$clean['homepage']['sections'] = evelia_sanitize_homepage_sections( $input['homepage']['sections_json'] ?? '' );
	$clean['homepage']['blocks']   = evelia_sanitize_homepage_blocks( $input['homepage']['blocks'] ?? array() );

	return $clean;
}

/**
 * Set a value inside a nested array using a dot-notation key.
 *
 * @param array  $array Array to mutate (by reference).
 * @param string $key   Dot-notation key.
 * @param mixed  $value Value to set.
 */
function evelia_options_set( &$array, $key, $value ) {
	$segments = explode( '.', $key );
	$ref      = &$array;

	foreach ( $segments as $i => $segment ) {
		if ( $i === count( $segments ) - 1 ) {
			$ref[ $segment ] = $value;
		} else {
			if ( ! isset( $ref[ $segment ] ) || ! is_array( $ref[ $segment ] ) ) {
				$ref[ $segment ] = array();
			}
			$ref = &$ref[ $segment ];
		}
	}
}

/**
 * Sanitize the homepage section order/enabled list submitted as a JSON
 * string (built client-side by the drag-and-drop reorder UI).
 *
 * @param string $json_value Raw JSON from the hidden input.
 * @return array
 */
function evelia_sanitize_homepage_sections( $json_value ) {
	$decoded = json_decode( wp_unslash( (string) $json_value ), true );
	$valid_ids = wp_list_pluck( evelia_default_homepage_sections(), 'id' );
	$clean   = array();

	if ( is_array( $decoded ) ) {
		foreach ( $decoded as $item ) {
			if ( empty( $item['id'] ) || ! in_array( $item['id'], $valid_ids, true ) ) {
				continue;
			}

			$clean[] = array(
				'id'      => sanitize_key( $item['id'] ),
				'enabled' => ! empty( $item['enabled'] ),
			);
		}
	}

	// Guarantee every known section is present even if the client failed to send it.
	$present_ids = wp_list_pluck( $clean, 'id' );
	foreach ( $valid_ids as $valid_id ) {
		if ( ! in_array( $valid_id, $present_ids, true ) ) {
			$clean[] = array( 'id' => $valid_id, 'enabled' => true );
		}
	}

	return $clean;
}

/**
 * Sanitize the per-section content blocks.
 *
 * @param array $blocks Raw $_POST['evelia_options']['homepage']['blocks'].
 * @return array
 */
function evelia_sanitize_homepage_blocks( $blocks ) {
	$blocks       = is_array( $blocks ) ? $blocks : array();
	$field_schema = evelia_homepage_block_fields();
	$valid_ids    = wp_list_pluck( evelia_default_homepage_sections(), 'id' );
	$clean        = array();

	foreach ( $valid_ids as $section_id ) {
		$raw_block = $blocks[ $section_id ] ?? array();
		$clean_block = array();

		foreach ( $field_schema as $field ) {
			$raw = $raw_block[ $field['key'] ] ?? null;
			$raw = evelia_options_normalize_raw( $raw, $field );

			$clean_block[ $field['key'] ] = evelia_options_sanitize_value( $field, $raw );
		}

		$clean[ $section_id ] = $clean_block;
	}

	return $clean;
}
