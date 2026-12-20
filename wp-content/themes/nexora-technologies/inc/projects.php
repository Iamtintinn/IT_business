<?php
/**
 * Featured Projects scanner section defaults and helpers.
 *
 * @package Nexora_Technologies
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default Featured Projects content.
 *
 * @return array
 */
function nexora_projects_defaults() {
	return apply_filters(
		'nexora_projects_defaults',
		array(
			'eyebrow'      => __( 'OUR PORTFOLIO', 'nexora-technologies' ),
			'title_main'   => __( 'Projects Built with Purpose.', 'nexora-technologies' ),
			'title_italic' => __( 'Solutions That Make an Impact.', 'nexora-technologies' ),
			'description'  => __( 'Explore our selected projects showcasing our experience in developing business management systems, interactive web applications, and innovative digital solutions.', 'nexora-technologies' ),
			'cta_label'    => __( 'Start a Project', 'nexora-technologies' ),
			'cta_url'      => '#contact',
			'projects'     => array(
				array(
					'slug'         => 'lgu-road-transportation',
					'name'         => __( 'LGU Road & Transportation Monitoring System', 'nexora-technologies' ),
					'category'     => __( 'Web Application | GIS | AI Integration', 'nexora-technologies' ),
					'description'  => __( 'A web-based monitoring platform designed to provide accessible road and transportation information across Quezon City.', 'nexora-technologies' ),
					'features'     => array(
						__( 'Interactive road and transportation maps', 'nexora-technologies' ),
						__( 'Flood information and monitoring', 'nexora-technologies' ),
						__( 'Public transportation vehicle mapping', 'nexora-technologies' ),
						__( 'AI-powered information assistance', 'nexora-technologies' ),
					),
					'technologies' => array( 'PHP', 'MySQL', 'JavaScript', 'Leaflet', 'TomTom', 'ArcGIS', 'Gemini AI' ),
					'images'       => array( 'road-and-transpo' ),
					'screenshots'  => array(
						'road-and-transpo',
						'road-and-transpo-2',
						'road-and-transpo-3',
						'road-and-transpo-4',
						'road-and-transpo-5',
					),
				),
				array(
					'slug'         => 'brew-bean-coffee-shop',
					'name'         => __( 'Brew & Bean Coffee Shop Management System', 'nexora-technologies' ),
					'category'     => __( 'Business Management System | POS', 'nexora-technologies' ),
					'description'  => __( 'An integrated coffee shop management system designed to streamline daily business operations, sales transactions, inventory, and customer ordering.', 'nexora-technologies' ),
					'features'     => array(
						__( 'Point-of-Sale (POS) system', 'nexora-technologies' ),
						__( 'QR code-based customer ordering', 'nexora-technologies' ),
						__( 'Kitchen queue management', 'nexora-technologies' ),
						__( 'Inventory and sales monitoring', 'nexora-technologies' ),
						__( 'Customer and product management', 'nexora-technologies' ),
					),
					'technologies' => array( 'PHP', 'MySQL', 'JavaScript', 'HTML', 'CSS' ),
					'images'       => array( 'coffee-shop' ),
					'screenshots'  => array(
						'coffee-shop',
						'coffee-shop-2',
						'coffee-shop-3',
						'coffee-shop-4',
						'coffee-shop-5',
					),
				),
				array(
					'slug'         => 'onegov-ph',
					'name'         => __( 'OneGov PH', 'nexora-technologies' ),
					'category'     => __( 'Web Application | Delivery Platform', 'nexora-technologies' ),
					'description'  => __( 'A web-based delivery platform featuring location-based services and order tracking to help users manage and monitor their deliveries.', 'nexora-technologies' ),
					'features'     => array(
						__( 'Interactive maps and location pinning', 'nexora-technologies' ),
						__( 'Order management', 'nexora-technologies' ),
						__( 'Delivery tracking', 'nexora-technologies' ),
						__( 'AI-powered assistance', 'nexora-technologies' ),
					),
					'technologies' => array( 'Python', 'Flask', 'TiDB', 'MySQL', 'Leaflet', 'Gemini AI' ),
					'images'       => array( 'one-gov' ),
					'screenshots'  => array(
						'one-gov',
						'one-gov-2',
						'one-gov-3',
						'one-gov-4',
					),
				),
			),
		)
	);
}

/**
 * Build the simplified semantic markup shown to the left of the scanner.
 *
 * @param array $project Project data.
 * @return string Raw semantic markup text.
 */
function nexora_projects_semantic_markup( $project ) {
	$slug         = isset( $project['slug'] ) ? (string) $project['slug'] : '';
	$name         = isset( $project['name'] ) ? (string) $project['name'] : '';
	$category     = isset( $project['category'] ) ? (string) $project['category'] : '';
	$description  = isset( $project['description'] ) ? (string) $project['description'] : '';
	$features     = isset( $project['features'] ) && is_array( $project['features'] ) ? $project['features'] : array();
	$technologies = isset( $project['technologies'] ) && is_array( $project['technologies'] ) ? $project['technologies'] : array();
	$lines        = array();

	$lines[] = '<article data-project="' . $slug . '">';
	$lines[] = '  <h2>' . $name . '</h2>';
	$lines[] = '  <p>' . $category . '</p>';
	$lines[] = '  <p>' . $description . '</p>';

	if ( ! empty( $features ) ) {
		$lines[] = '  <ul>';

		foreach ( $features as $feature ) {
			$lines[] = '    <li>' . $feature . '</li>';
		}

		$lines[] = '  </ul>';
	}

	if ( ! empty( $technologies ) ) {
		$lines[] = '  <ul aria-label="Technologies">';

		foreach ( $technologies as $technology ) {
			$lines[] = '    <li>' . $technology . '</li>';
		}

		$lines[] = '  </ul>';
	}

	$lines[] = '</article>';

	return implode( "\n", $lines );
}

/**
 * Estimate markup tokens from character length (illustrative: characters / 4).
 *
 * @param string $markup Markup string.
 * @return int
 */
function nexora_estimate_markup_tokens( $markup ) {
	$markup = (string) $markup;

	if ( '' === trim( $markup ) ) {
		return 0;
	}

	$length = function_exists( 'mb_strlen' ) ? mb_strlen( $markup, 'UTF-8' ) : strlen( $markup );

	return max( 1, (int) round( $length / 4 ) );
}

/**
 * Build the URL for an optimized project screenshot.
 *
 * @param string $slug Image filename without extension.
 * @param string $size Either 'full' or 'thumb'.
 * @return string
 */
function nexora_project_image_url( $slug, $size = 'full' ) {
	$slug = sanitize_file_name( (string) $slug );
	$slug = preg_replace( '/\.[a-z0-9]+$/i', '', $slug );

	if ( '' === $slug ) {
		return '';
	}

	$suffix       = 'thumb' === $size ? '-thumb' : '';
	$relativeFile = '/assets/images/projects/' . $slug . $suffix . '.webp';

	if ( ! is_file( get_template_directory() . $relativeFile ) ) {
		return '';
	}

	return get_template_directory_uri() . $relativeFile;
}
