<?php
/**
 * Hero section defaults and data helpers.
 *
 * @package Nexora_Technologies
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default hero content.
 *
 * @return array
 */
function nexora_hero_defaults() {
	return apply_filters(
		'nexora_hero_defaults',
		array(
			'eyebrow'         => '',
			'title'           => __( 'Innovative Solutions for a Smarter Tomorrow', 'nexora-technologies' ),
			'highlight'       => '',
			'subtitle'        => __( 'Transform your ideas into powerful digital experiences with Nexora Technologies.', 'nexora-technologies' ),
			'primary_label'   => __( 'Explore Our Services', 'nexora-technologies' ),
			'primary_url'     => '#services',
			'secondary_label' => '',
			'secondary_url'   => '#projects',
			'align'           => 'left',
		)
	);
}

/**
 * Resolve the hero content from the Customizer, falling back to defaults.
 *
 * @return array
 */
function nexora_get_hero_content() {
	$defaults = nexora_hero_defaults();

	$align = get_theme_mod( 'nexora_hero_align', $defaults['align'] );
	if ( ! in_array( $align, array( 'left', 'center' ), true ) ) {
		$align = $defaults['align'];
	}

	return array(
		'eyebrow'         => get_theme_mod( 'nexora_hero_eyebrow', $defaults['eyebrow'] ),
		'title'           => get_theme_mod( 'nexora_hero_title', $defaults['title'] ),
		'highlight'       => get_theme_mod( 'nexora_hero_highlight', $defaults['highlight'] ),
		'subtitle'        => get_theme_mod( 'nexora_hero_subtitle', $defaults['subtitle'] ),
		'primary_label'   => get_theme_mod( 'nexora_hero_primary_label', $defaults['primary_label'] ),
		'primary_url'     => get_theme_mod( 'nexora_hero_primary_url', $defaults['primary_url'] ),
		'secondary_label' => get_theme_mod( 'nexora_hero_secondary_label', $defaults['secondary_label'] ),
		'secondary_url'   => get_theme_mod( 'nexora_hero_secondary_url', $defaults['secondary_url'] ),
		'align'           => $align,
	);
}

/**
 * Build the headline markup, wrapping an optional matching phrase in a highlight span.
 *
 * @param string $title     Full headline.
 * @param string $highlight Phrase inside the headline to emphasize.
 * @return string Escaped HTML.
 */
function nexora_highlight_hero_title( $title, $highlight ) {
	$title     = (string) $title;
	$highlight = trim( (string) $highlight );

	if ( '' === $highlight ) {
		return esc_html( $title );
	}

	$position = mb_strpos( $title, $highlight );

	if ( false === $position ) {
		return esc_html( $title );
	}

	$before = mb_substr( $title, 0, $position );
	$after  = mb_substr( $title, $position + mb_strlen( $highlight ) );

	return esc_html( $before )
		. '<span class="nx-hero__highlight">' . esc_html( $highlight ) . '</span>'
		. esc_html( $after );
}

/**
 * Render the hero headline, using the reference two-line layout for the default title.
 *
 * @param string $title     Full headline.
 * @param string $highlight Phrase inside the headline to emphasize.
 * @return string Escaped HTML.
 */
function nexora_render_hero_title( $title, $highlight ) {
	$defaults = nexora_hero_defaults();
	$title    = (string) $title;

	if ( $title === $defaults['title'] && '' === trim( (string) $highlight ) ) {
		return '<span class="nx-hero__title-line">' . esc_html__( 'Innovative Solutions', 'nexora-technologies' ) . '</span>'
			. '<span class="nx-hero__title-line">' . esc_html__( 'for a Smarter Tomorrow', 'nexora-technologies' ) . '</span>';
	}

	return nexora_highlight_hero_title( $title, $highlight );
}
