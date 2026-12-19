<?php
/**
 * About section defaults and helpers.
 *
 * @package Nexora_Technologies
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default About Nexora content.
 *
 * @return array
 */
function nexora_about_defaults() {
	return apply_filters(
		'nexora_about_defaults',
		array(
			'eyebrow'      => __( 'About Nexora', 'nexora-technologies' ),
			'title'        => __( 'Innovating Today. Building Tomorrow.', 'nexora-technologies' ),
			'highlight'    => __( 'Building Tomorrow.', 'nexora-technologies' ),
			'lead'         => __( 'Nexora Technologies is an IT solutions company focused on developing modern digital experiences and technology-driven solutions. We bring ideas to life through thoughtful design, reliable development, and innovative approaches to technology.', 'nexora-technologies' ),
			'body'         => __( 'We believe that technology should make things simpler, smarter, and more efficient. Our goal is to help businesses navigate the digital world through solutions designed around their needs.', 'nexora-technologies' ),
			'mission_title' => __( 'Our Mission', 'nexora-technologies' ),
			'mission_text' => __( 'To deliver practical, innovative, and reliable technology solutions that empower businesses and create meaningful digital experiences.', 'nexora-technologies' ),
			'vision_title' => __( 'Our Vision', 'nexora-technologies' ),
			'vision_text'  => __( 'To become a trusted technology partner recognized for innovation, quality, and excellence in digital development.', 'nexora-technologies' ),
		)
	);
}

/**
 * Wrap the matching phrase in the About headline with a highlight span.
 *
 * @param string $title     Full headline.
 * @param string $highlight Phrase inside the headline to emphasize.
 * @return string Escaped HTML.
 */
function nexora_highlight_about_title( $title, $highlight ) {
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
		. '<span class="nx-about__highlight">' . esc_html( $highlight ) . '</span>'
		. esc_html( $after );
}
