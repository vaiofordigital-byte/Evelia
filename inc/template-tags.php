<?php
/**
 * Reusable template-output helpers.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Read one Theme Options value with a default fallback.
 *
 * Settings are stored as a single serialized array in wp_options
 * (`evelia_theme_options`) so the whole "hundreds of settings" surface
 * costs exactly one autoloaded row. On every request, that saved array
 * is merged over the *complete* schema-declared defaults (see
 * evelia_get_effective_options()) so every field behaves correctly
 * from the very first page load - a store owner should never have to
 * open and re-save Theme Options just to get sensible defaults.
 *
 * @param string $key     Dot-notation key, e.g. 'header.sticky' or 'colors.primary'.
 * @param mixed  $default Fallback value for keys that aren't declared in the schema at all.
 * @return mixed
 */
function evelia_get_option( $key, $default = '' ) {
	$options  = evelia_get_effective_options();
	$segments = explode( '.', $key );
	$value    = $options;

	foreach ( $segments as $segment ) {
		if ( is_array( $value ) && array_key_exists( $segment, $value ) ) {
			$value = $value[ $segment ];
		} else {
			return $default;
		}
	}

	return ( '' === $value || null === $value ) ? $default : $value;
}

/**
 * The full effective options tree: schema defaults deep-merged with
 * whatever has actually been saved, cached for the rest of the request.
 *
 * @return array
 */
function evelia_get_effective_options() {
	if ( ! isset( $GLOBALS['evelia_effective_options'] ) ) {
		$saved = get_option( 'evelia_theme_options', array() );
		$saved = is_array( $saved ) ? $saved : array();

		$GLOBALS['evelia_effective_options'] = evelia_merge_options_over_defaults( evelia_get_default_options(), $saved );
	}

	return $GLOBALS['evelia_effective_options'];
}

/**
 * Build the complete default option tree from the Theme Options schema
 * (fields.php) plus the homepage sections/blocks defaults, so it always
 * matches exactly what a fresh, never-saved install should look like.
 *
 * @return array
 */
function evelia_get_default_options() {
	static $defaults = null;

	if ( null !== $defaults ) {
		return $defaults;
	}

	$defaults = array();

	foreach ( evelia_theme_options_schema() as $tab_key => $fields ) {
		foreach ( $fields as $field ) {
			evelia_options_set( $defaults, $tab_key . '.' . $field['key'], $field['default'] ?? '' );
		}
	}

	$default_sections = evelia_default_homepage_sections();
	$defaults['homepage']['sections'] = $default_sections;

	$block_field_defaults = array();
	foreach ( evelia_homepage_block_fields() as $field ) {
		$block_field_defaults[ $field['key'] ] = $field['default'] ?? '';
	}

	$defaults['homepage']['blocks'] = array();
	foreach ( $default_sections as $section ) {
		$defaults['homepage']['blocks'][ $section['id'] ] = $block_field_defaults;
	}

	return $defaults;
}

/**
 * Merge saved settings over the schema defaults. Associative (string
 * keyed) arrays merge key-by-key so partially-saved tabs still fall
 * back correctly field-by-field; sequential list arrays (e.g. the
 * homepage section order) are replaced wholesale by a non-empty saved
 * value instead of merged index-by-index, since order/identity matter
 * there and defaults would otherwise bleed through positionally.
 *
 * @param array $defaults Schema defaults.
 * @param array $saved    Saved values (already sanitized on write).
 * @return array
 */
function evelia_merge_options_over_defaults( $defaults, $saved ) {
	if ( ! is_array( $defaults ) ) {
		return $saved;
	}

	if ( ! is_array( $saved ) ) {
		return $defaults;
	}

	if ( evelia_is_list_array( $saved ) ) {
		return ! empty( $saved ) ? $saved : $defaults;
	}

	$result = $defaults;

	foreach ( $saved as $key => $value ) {
		if ( isset( $result[ $key ] ) && is_array( $result[ $key ] ) && is_array( $value ) ) {
			$result[ $key ] = evelia_merge_options_over_defaults( $result[ $key ], $value );
		} else {
			$result[ $key ] = $value;
		}
	}

	return $result;
}

/**
 * Whether an array is a plain sequential list (keys 0..n-1).
 *
 * @param array $array Array to test.
 * @return bool
 */
function evelia_is_list_array( $array ) {
	if ( ! is_array( $array ) || empty( $array ) ) {
		return false;
	}

	return array_keys( $array ) === range( 0, count( $array ) - 1 );
}

/**
 * Force a re-read of Theme Options on the next evelia_get_option() call.
 * Used right after saving settings in the same request.
 */
function evelia_flush_options_cache() {
	wp_cache_delete( 'alloptions', 'options' );
	$GLOBALS['evelia_effective_options'] = null;
}

/**
 * Print a set of attributes safely from an associative array.
 *
 * @param array $attrs Attribute => value pairs. Boolean true prints the bare attribute.
 */
function evelia_print_attrs( $attrs ) {
	foreach ( (array) $attrs as $name => $value ) {
		if ( false === $value || null === $value ) {
			continue;
		}

		if ( true === $value ) {
			echo ' ' . esc_attr( $name );
			continue;
		}

		echo ' ' . esc_attr( $name ) . '="' . esc_attr( $value ) . '"';
	}
}

/**
 * Whether a given homepage section is enabled. Defaults to true so a
 * fresh install shows a complete homepage out of the box.
 *
 * @param string $section_id Section identifier, e.g. 'hero'.
 */
function evelia_is_section_enabled( $section_id ) {
	$sections = evelia_get_option( 'homepage.sections', evelia_default_homepage_sections() );

	foreach ( $sections as $section ) {
		if ( isset( $section['id'] ) && $section['id'] === $section_id ) {
			return ! isset( $section['enabled'] ) || (bool) $section['enabled'];
		}
	}

	return true;
}

/**
 * Ordered list of homepage sections respecting Theme Options overrides.
 * Falls back to the default order/enabled state for anything unset.
 *
 * @return array[]
 */
function evelia_get_homepage_sections() {
	$sections = evelia_get_option( 'homepage.sections', evelia_default_homepage_sections() );

	if ( ! is_array( $sections ) || empty( $sections ) ) {
		$sections = evelia_default_homepage_sections();
	}

	return array_values(
		array_filter(
			$sections,
			static function ( $section ) {
				return ! isset( $section['enabled'] ) || (bool) $section['enabled'];
			}
		)
	);
}

/**
 * Print the opening <section> tag for a homepage section, wired up to
 * that section's spacing/animation/background/device-visibility
 * settings from Theme Options. Every homepage section partial should
 * call this immediately after checking `evelia_is_section_enabled()`.
 *
 * @param string $section_id    Section id (matches evelia_default_homepage_sections()).
 * @param array  $extra_classes Additional CSS classes.
 */
function evelia_homepage_section_open( $section_id, $extra_classes = array() ) {
	$block = evelia_get_option( 'homepage.blocks.' . $section_id, array() );

	$classes = array( 'evelia-section', 'evelia-homepage-section', 'evelia-section--' . sanitize_html_class( $section_id ) );
	$classes = array_merge( $classes, (array) $extra_classes );

	if ( ! empty( $block['hide_on_mobile'] ) ) {
		$classes[] = 'evelia-hide-mobile';
	}

	if ( ! empty( $block['hide_on_desktop'] ) ) {
		$classes[] = 'evelia-hide-desktop';
	}

	$animate = ! isset( $block['animate'] ) || $block['animate'];
	$animate = $animate && evelia_get_option( 'design.effects.animations_enabled', true );

	$style_vars = array();
	foreach ( array(
		'spacing_top'           => '--evelia-section-spacing-top',
		'spacing_bottom'        => '--evelia-section-spacing-bottom',
		'spacing_top_mobile'    => '--evelia-section-spacing-top-mobile',
		'spacing_bottom_mobile' => '--evelia-section-spacing-bottom-mobile',
	) as $key => $css_var ) {
		if ( isset( $block[ $key ] ) && '' !== $block[ $key ] ) {
			$style_vars[] = $css_var . ':' . absint( $block[ $key ] ) . 'px';
		}
	}

	if ( ! empty( $block['background_color'] ) ) {
		$style_vars[] = 'background-color:' . sanitize_hex_color( $block['background_color'] );
	}

	printf(
		'<section id="section-%1$s" class="%2$s"%3$s%4$s>',
		esc_attr( $section_id ),
		esc_attr( implode( ' ', $classes ) ),
		$style_vars ? ' style="' . esc_attr( implode( ';', $style_vars ) ) . '"' : '',
		$animate ? ' data-evelia-animate' : ''
	);
}

/**
 * Print the closing </section> tag for a homepage section.
 */
function evelia_homepage_section_close() {
	echo '</section>';
}

/**
 * Output an inline SVG icon from the theme's icon set.
 *
 * @param string $name  Icon name (file name without extension in assets/images/icons).
 * @param array  $args  Optional width/height/class overrides.
 */
function evelia_icon( $name, $args = array() ) {
	$defaults = array(
		'class'  => '',
		'width'  => 20,
		'height' => 20,
	);
	$args     = wp_parse_args( $args, $defaults );
	$icons    = evelia_icon_library();

	if ( ! isset( $icons[ $name ] ) ) {
		return;
	}

	printf(
		'<svg class="%1$s" width="%2$d" height="%3$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%4$s</svg>',
		esc_attr( $args['class'] ),
		absint( $args['width'] ),
		absint( $args['height'] ),
		$icons[ $name ] // phpcs:ignore WordPress.Security.EscapeOutput -- trusted, hardcoded inline SVG path data below.
	);
}

/**
 * Central inline-SVG icon set (kept dependency-free: no icon-font, no
 * external requests, minimal markup weight, fully recolourable via
 * `currentColor` so it follows Theme Options colors automatically).
 *
 * @return array<string,string>
 */
function evelia_icon_library() {
	return array(
		'search'    => '<circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line>',
		'bag'       => '<path d="M6 8h12l-1 12H7L6 8Z"></path><path d="M9 8V6a3 3 0 0 1 6 0v2"></path>',
		'user'      => '<circle cx="12" cy="8" r="4"></circle><path d="M4 20c0-4 3.5-6 8-6s8 2 8 6"></path>',
		'heart'     => '<path d="M12 20s-7-4.35-9.5-8.5C.5 8 2 4.5 5.5 4a5 5 0 0 1 6.5 2 5 5 0 0 1 6.5-2C22 4.5 23.5 8 21.5 11.5 19 15.65 12 20 12 20Z"></path>',
		'menu'      => '<line x1="4" y1="7" x2="20" y2="7"></line><line x1="4" y1="12" x2="20" y2="12"></line><line x1="4" y1="17" x2="20" y2="17"></line>',
		'close'     => '<line x1="6" y1="6" x2="18" y2="18"></line><line x1="6" y1="18" x2="18" y2="6"></line>',
		'chevron'   => '<polyline points="9 6 15 12 9 18"></polyline>',
		'truck'     => '<rect x="1" y="6" width="14" height="10" rx="1"></rect><path d="M15 10h4l3 3v3h-7z"></path><circle cx="6" cy="18" r="1.6"></circle><circle cx="17" cy="18" r="1.6"></circle>',
		'shield'    => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3Z"></path>',
		'leaf'      => '<path d="M4 20c8 0 16-8 16-16-8 0-16 8-16 16Z"></path><path d="M4 20c0-4 2-8 6-10"></path>',
		'sparkle'   => '<path d="M12 3v4M12 17v4M4 12h4M16 12h4M6 6l2.5 2.5M17.5 15.5 20 18M6 18l2.5-2.5M17.5 8.5 20 6"></path>',
		'refresh'   => '<path d="M4 4v6h6"></path><path d="M20 20v-6h-6"></path><path d="M20 10a8 8 0 0 0-14.6-4.4M4 14a8 8 0 0 0 14.6 4.4"></path>',
	);
}
