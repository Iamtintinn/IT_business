<?php
/**
 * Our Process section defaults and helpers.
 *
 * @package Nexora_Technologies
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default Our Process content.
 *
 * @return array
 */
function nexora_process_defaults() {
	return apply_filters(
		'nexora_process_defaults',
		array(
			'eyebrow'         => __( 'HOW WE WORK', 'nexora-technologies' ),
			'title_main'      => __( 'From Idea to', 'nexora-technologies' ),
			'title_highlight' => __( 'Implementation.', 'nexora-technologies' ),
			'description'     => __( 'Every successful project starts with a clear process. We turn your ideas into practical digital solutions through thoughtful planning, development, and collaboration.', 'nexora-technologies' ),
			'steps'           => array(
				array(
					'number' => '01',
					'key'    => 'discover',
					'icon'   => 'discover',
					'title'  => __( 'DISCOVER', 'nexora-technologies' ),
					'text'   => __( 'Understand your business, objectives, challenges, and project requirements.', 'nexora-technologies' ),
				),
				array(
					'number' => '02',
					'key'    => 'plan',
					'icon'   => 'plan',
					'title'  => __( 'PLAN', 'nexora-technologies' ),
					'text'   => __( 'Establish the project scope, define the strategy, and identify the right technologies.', 'nexora-technologies' ),
				),
				array(
					'number' => '03',
					'key'    => 'design',
					'icon'   => 'design',
					'title'  => __( 'DESIGN', 'nexora-technologies' ),
					'text'   => __( 'Create intuitive layouts and user-focused experiences that align with your goals.', 'nexora-technologies' ),
				),
				array(
					'number' => '04',
					'key'    => 'develop',
					'icon'   => 'develop',
					'title'  => __( 'DEVELOP', 'nexora-technologies' ),
					'text'   => __( 'Build, integrate, and refine your solution with attention to functionality and quality.', 'nexora-technologies' ),
				),
				array(
					'number' => '05',
					'key'    => 'deliver',
					'icon'   => 'deliver',
					'title'  => __( 'DELIVER', 'nexora-technologies' ),
					'text'   => __( 'Test, finalize, and deploy the completed solution, ensuring everything is ready for use.', 'nexora-technologies' ),
				),
			),
		)
	);
}

/**
 * Return the inline SVG for a process step icon.
 *
 * @param string $icon Icon key.
 * @return string SVG markup.
 */
function nexora_process_icon( $icon ) {
	$icons = array(
		'discover' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="10.5" cy="10.5" r="6.25"></circle><path d="m20 20-4.4-4.4"></path><path d="M8 10.5h5"></path><path d="M10.5 8v5"></path></svg>',
		'plan'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="5" y="4" width="14" height="17" rx="2"></rect><path d="M9 4V2h6v2"></path><path d="M8.5 10h7"></path><path d="M8.5 14h7"></path><path d="M8.5 18h4"></path></svg>',
		'design'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 19 7 21l2-5L19 6a2.8 2.8 0 0 0-4-4L5 12l-2 5 5-2Z"></path><path d="m14 4 6 6"></path><path d="m12 19 2 2 5-5-2-2"></path></svg>',
		'develop'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m8 8-4 4 4 4"></path><path d="m16 8 4 4-4 4"></path><path d="m13.5 5-3 14"></path></svg>',
		'deliver'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 7.5 12 4l8 3.5v9L12 20l-8-3.5Z"></path><path d="m4 7.5 8 3.5 8-3.5"></path><path d="M12 11v9"></path><path d="m9.2 14.4 1.8 1.8 3.4-3.4"></path></svg>',
	);

	return isset( $icons[ $icon ] ) ? $icons[ $icon ] : $icons['discover'];
}
