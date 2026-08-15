<?php
/**
 * Block editor extras: a couple of block styles and a starter block
 * pattern that follow the theme's own design tokens, so content
 * authored in the block editor (About page, blog posts, landing
 * pages) can match the rest of the site without custom CSS.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register block styles.
 */
function evelia_register_block_styles() {
	register_block_style(
		'core/button',
		array(
			'name'  => 'evelia-outline',
			'label' => __( 'Evelia Outline', 'evelia' ),
		)
	);

	register_block_style(
		'core/group',
		array(
			'name'  => 'evelia-card',
			'label' => __( 'Evelia Card', 'evelia' ),
		)
	);

	register_block_style(
		'core/separator',
		array(
			'name'  => 'evelia-dotted',
			'label' => __( 'Evelia Dotted', 'evelia' ),
		)
	);
}
add_action( 'init', 'evelia_register_block_styles' );

/**
 * Register a starter block pattern (an editorial two-column
 * image + text section, useful for About/Story pages).
 */
function evelia_register_block_patterns() {
	if ( ! function_exists( 'register_block_pattern_category' ) ) {
		return;
	}

	register_block_pattern_category(
		'evelia',
		array( 'label' => __( 'Evelia', 'evelia' ) )
	);

	register_block_pattern(
		'evelia/story-split',
		array(
			'title'       => __( 'Evelia: Story Split Section', 'evelia' ),
			'description' => __( 'A two-column image and text section for brand storytelling pages.', 'evelia' ),
			'categories'  => array( 'evelia' ),
			'content'     => '<!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img src="' . esc_url( EVELIA_URI . '/assets/images/placeholder-story.svg' ) . '" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading -->
<h2 class="wp-block-heading">' . esc_html__( 'A Ritual Rooted in Care', 'evelia' ) . '</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>' . esc_html__( 'Share the story behind your brand here - your ingredients philosophy, your founder story, or what makes your routine different.', 'evelia' ) . '</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-evelia-outline"} -->
<div class="wp-block-button is-style-evelia-outline"><a class="wp-block-button__link wp-element-button">' . esc_html__( 'Read More', 'evelia' ) . '</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->',
		)
	);
}
add_action( 'init', 'evelia_register_block_patterns' );
