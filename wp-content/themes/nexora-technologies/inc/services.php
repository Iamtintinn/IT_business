<?php
/**
 * Services carousel defaults and helpers.
 *
 * @package Nexora_Technologies
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default What We Offer content.
 *
 * @return array
 */
function nexora_services_defaults() {
	return apply_filters(
		'nexora_services_defaults',
		array(
			'eyebrow'     => __( 'What We Offer', 'nexora-technologies' ),
			'title'       => __( 'Solutions Designed for What’s Next.', 'nexora-technologies' ),
			'highlight'   => __( 'What’s Next.', 'nexora-technologies' ),
			'description' => __( 'Nexora Technologies delivers innovative IT and digital solutions that help businesses grow, adapt, and move forward with confidence. From modern web experiences to tailored software and strategic guidance, we build technology around your goals.', 'nexora-technologies' ),
			'services'    => array(
				array(
					'number'    => '01',
					'title'     => __( 'Web Development', 'nexora-technologies' ),
					'text'      => __( 'Building responsive, modern, and user-friendly websites tailored to business needs.', 'nexora-technologies' ),
					'image'          => 'web-development',
					'image_fallback' => 'https://images.unsplash.com/photo-1547658719-da2b51169166',
					'image_alt'      => __( 'Modern desktop workspace displaying a website under development', 'nexora-technologies' ),
					'tags'           => array( __( 'Responsive UI', 'nexora-technologies' ), __( 'CMS Ready', 'nexora-technologies' ), __( 'Performance', 'nexora-technologies' ) ),
				),
				array(
					'number'    => '02',
					'title'     => __( 'Software Development', 'nexora-technologies' ),
					'text'      => __( 'Developing customized software solutions that streamline operations and improve business efficiency.', 'nexora-technologies' ),
					'image'          => 'software-development',
					'image_fallback' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c',
					'image_alt'      => __( 'Software developer working with code on a computer', 'nexora-technologies' ),
					'tags'           => array( __( 'Custom Apps', 'nexora-technologies' ), __( 'API Integration', 'nexora-technologies' ), __( 'Automation', 'nexora-technologies' ) ),
				),
				array(
					'number'    => '03',
					'title'     => __( 'UI/UX Design', 'nexora-technologies' ),
					'text'      => __( 'Creating intuitive, visually appealing, and user-centered digital experiences.', 'nexora-technologies' ),
					'image'          => 'ui-ux-design',
					'image_fallback' => 'https://images.unsplash.com/photo-1559028012-481c04fa702d',
					'image_alt'      => __( 'UI/UX designer reviewing interface prototypes and wireframes', 'nexora-technologies' ),
					'tags'           => array( __( 'User Research', 'nexora-technologies' ), __( 'Prototyping', 'nexora-technologies' ), __( 'Design Systems', 'nexora-technologies' ) ),
				),
				array(
					'number'    => '04',
					'title'     => __( 'IT Consulting', 'nexora-technologies' ),
					'text'      => __( 'Providing technology guidance and strategic solutions to help businesses achieve their digital goals.', 'nexora-technologies' ),
					'image'          => 'it-consulting',
					'image_fallback' => 'https://images.unsplash.com/photo-1552664730-d307ca884978',
					'image_alt'      => __( 'IT consultants discussing digital strategy in a modern office', 'nexora-technologies' ),
					'tags'           => array( __( 'Digital Strategy', 'nexora-technologies' ), __( 'Architecture', 'nexora-technologies' ), __( 'Roadmaps', 'nexora-technologies' ) ),
				),
			),
		)
	);
}

/**
 * Wrap the matching phrase in the Services headline with a highlight span.
 *
 * @param string $title     Full headline.
 * @param string $highlight Phrase inside the headline to emphasize.
 * @return string Escaped HTML.
 */
function nexora_highlight_services_title( $title, $highlight ) {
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
		. '<span class="nx-services__highlight">' . esc_html( $highlight ) . '</span>'
		. esc_html( $after );
}


/**
 * Find an uploaded service image in the theme images directory.
 *
 * Looks for assets/images/services/{slug}.{ext} using webp, avif, jpg, jpeg,
 * or png and returns its public URL, or an empty string if not found.
 *
 * @param string $slug Image filename without extension.
 * @return string
 */
function nexora_service_local_image( $slug ) {
	$slug = sanitize_file_name( (string) $slug );
	$slug = preg_replace( '/\.[a-z0-9]+$/i', '', $slug );

	if ( '' === $slug ) {
		return '';
	}

	$relative_dir = '/assets/images/services/';

	foreach ( array( 'webp', 'avif', 'jpg', 'jpeg', 'png' ) as $extension ) {
		$relative_file = $relative_dir . $slug . '.' . $extension;

		if ( is_file( get_template_directory() . $relative_file ) ) {
			return get_template_directory_uri() . $relative_file;
		}
	}

	return '';
}

/**
 * Build an optimized Unsplash image URL for a service.
 *
 * @param string $base  Unsplash photo URL without query arguments.
 * @param int    $width Desired image width in pixels.
 * @return string
 */
function nexora_service_image_url( $base, $width = 1200 ) {
	$base  = (string) $base;
	$width = max( 320, (int) $width );

	if ( '' === $base ) {
		return '';
	}

	return add_query_arg(
		array(
			'auto' => 'format',
			'fit'  => 'crop',
			'w'    => $width,
			'q'    => 80,
		),
		$base
	);
}
