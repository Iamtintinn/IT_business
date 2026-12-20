<?php
/**
 * Why Choose Nexora section defaults and helpers.
 *
 * @package Nexora_Technologies
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default Why Choose Nexora content.
 *
 * @return array
 */
function nexora_why_choose_us_defaults() {
	return apply_filters(
		'nexora_why_choose_us_defaults',
		array(
			'eyebrow'         => __( 'Why Nexora', 'nexora-technologies' ),
			'title_main'      => __( 'Why Choose', 'nexora-technologies' ),
			'title_highlight' => __( 'Nexora?', 'nexora-technologies' ),
			'description'     => __( 'We combine technical expertise, thoughtful design, and practical solutions to help businesses move forward.', 'nexora-technologies' ),
			'features'        => array(
				array(
					'icon'  => 'tailored',
					'title' => __( 'Tailored Solutions', 'nexora-technologies' ),
					'text'  => __( 'Every solution is shaped around your goals, workflows, and the way your business actually operates.', 'nexora-technologies' ),
				),
				array(
					'icon'  => 'modern',
					'title' => __( 'Modern Technologies', 'nexora-technologies' ),
					'text'  => __( 'We use current, dependable tools to build fast, secure, and future-ready digital experiences.', 'nexora-technologies' ),
				),
				array(
					'icon'  => 'quality',
					'title' => __( 'Quality & Reliability', 'nexora-technologies' ),
					'text'  => __( 'Careful engineering, clean code, and thorough testing keep your systems stable and maintainable.', 'nexora-technologies' ),
				),
				array(
					'icon'  => 'client',
					'title' => __( 'Client-Focused Approach', 'nexora-technologies' ),
					'text'  => __( 'Clear communication and collaborative delivery keep you involved from the first idea to launch.', 'nexora-technologies' ),
				),
			),
		)
	);
}

/**
 * Return the inline SVG for a feature icon.
 *
 * @param string $icon Icon key.
 * @return string SVG markup.
 */
function nexora_why_choose_us_icon( $icon ) {
	$icons = array(
		'tailored' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 7h7"></path><path d="M15 7h5"></path><circle cx="13" cy="7" r="2"></circle><path d="M4 17h5"></path><path d="M13 17h7"></path><circle cx="11" cy="17" r="2"></circle></svg>',
		'modern'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="7" y="7" width="10" height="10" rx="2"></rect><path d="M9 2v3"></path><path d="M15 2v3"></path><path d="M9 19v3"></path><path d="M15 19v3"></path><path d="M2 9h3"></path><path d="M2 15h3"></path><path d="M19 9h3"></path><path d="M19 15h3"></path><path d="M10 10h4v4h-4z"></path></svg>',
		'quality'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 3 5 6v5.2c0 4.4 2.9 7.7 7 9.8 4.1-2.1 7-5.4 7-9.8V6l-7-3Z"></path><path d="m8.8 11.8 2.1 2.1 4.4-4.4"></path></svg>',
		'client'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="9" cy="8" r="3"></circle><path d="M3.5 20a5.5 5.5 0 0 1 11 0"></path><circle cx="17" cy="9" r="2.5"></circle><path d="M15.8 14.6A4.5 4.5 0 0 1 20.5 19"></path></svg>',
	);

	return isset( $icons[ $icon ] ) ? $icons[ $icon ] : $icons['tailored'];
}
