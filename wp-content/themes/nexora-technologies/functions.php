<?php
/**
 * Theme bootstrap for Nexora Technologies.
 *
 * @package Nexora_Technologies
 */

defined( 'ABSPATH' ) || exit;

require_once get_template_directory() . '/inc/hero.php';
require_once get_template_directory() . '/inc/particle-agent.php';
require_once get_template_directory() . '/inc/about.php';
require_once get_template_directory() . '/inc/services.php';
require_once get_template_directory() . '/inc/projects.php';
require_once get_template_directory() . '/inc/why-choose-us.php';
require_once get_template_directory() . '/inc/our-process.php';
require_once get_template_directory() . '/inc/contact.php';
require_once get_template_directory() . '/inc/customizer.php';

/**
 * Register theme supports.
 */
function nexora_theme_setup() {
	load_theme_textdomain( 'nexora-technologies', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'html5',
		array( 'search-form', 'gallery', 'caption', 'style', 'script' )
	);
}
add_action( 'after_setup_theme', 'nexora_theme_setup' );

/**
 * Cache-busting version for a theme asset.
 *
 * @param string $relative_path Path relative to the theme root, e.g. '/assets/css/hero.css'.
 * @return string
 */
function nexora_asset_version( $relative_path ) {
	$file = get_template_directory() . $relative_path;

	if ( file_exists( $file ) ) {
		return (string) filemtime( $file );
	}

	return (string) wp_get_theme()->get( 'Version' );
}

/**
 * Enqueue front-end styles and scripts.
 */
function nexora_enqueue_assets() {
	$theme_uri = get_template_directory_uri();

	wp_enqueue_style(
		'nexora-style',
		get_stylesheet_uri(),
		array(),
		nexora_asset_version( '/style.css' )
	);

	wp_enqueue_style(
		'nexora-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,400;0,500;0,600;0,700;1,500;1,600;1,700&family=Instrument+Serif:ital@0;1&family=Space+Grotesk:wght@500;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'nexora-site',
		$theme_uri . '/assets/css/site.css',
		array( 'nexora-style', 'nexora-fonts' ),
		nexora_asset_version( '/assets/css/site.css' )
	);

	wp_enqueue_script(
		'nexora-site',
		$theme_uri . '/assets/js/site.js',
		array(),
		nexora_asset_version( '/assets/js/site.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	if ( is_front_page() ) {
		wp_enqueue_style(
			'nexora-hero',
			$theme_uri . '/assets/css/hero.css',
			array( 'nexora-style', 'nexora-fonts' ),
			nexora_asset_version( '/assets/css/hero.css' )
		);

		wp_enqueue_script(
			'nexora-aether-hero',
			$theme_uri . '/assets/js/aether-hero.js',
			array(),
			nexora_asset_version( '/assets/js/aether-hero.js' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}

	wp_enqueue_style(
		'nexora-particle-agent',
		$theme_uri . '/assets/css/particle-agent.css',
		array( 'nexora-style', 'nexora-fonts' ),
		nexora_asset_version( '/assets/css/particle-agent.css' )
	);

	wp_enqueue_script(
		'nexora-particle-agent',
		$theme_uri . '/assets/js/particle-agent.js',
		array(),
		nexora_asset_version( '/assets/js/particle-agent.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	wp_enqueue_style(
		'nexora-about',
		$theme_uri . '/assets/css/about.css',
		array( 'nexora-style', 'nexora-fonts' ),
		nexora_asset_version( '/assets/css/about.css' )
	);

	wp_enqueue_style(
		'nexora-services',
		$theme_uri . '/assets/css/services.css',
		array( 'nexora-style', 'nexora-fonts' ),
		nexora_asset_version( '/assets/css/services.css' )
	);

	wp_enqueue_script(
		'nexora-services',
		$theme_uri . '/assets/js/services-carousel.js',
		array(),
		nexora_asset_version( '/assets/js/services-carousel.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	wp_enqueue_style(
		'nexora-projects',
		$theme_uri . '/assets/css/projects.css',
		array( 'nexora-style', 'nexora-fonts' ),
		nexora_asset_version( '/assets/css/projects.css' )
	);

	wp_enqueue_script(
		'nexora-projects',
		$theme_uri . '/assets/js/projects.js',
		array(),
		nexora_asset_version( '/assets/js/projects.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	wp_enqueue_script(
		'nexora-project-gallery',
		$theme_uri . '/assets/js/project-gallery.js',
		array(),
		nexora_asset_version( '/assets/js/project-gallery.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	wp_enqueue_style(
		'nexora-why-choose-us',
		$theme_uri . '/assets/css/why-choose-us.css',
		array( 'nexora-style', 'nexora-fonts' ),
		nexora_asset_version( '/assets/css/why-choose-us.css' )
	);

	wp_enqueue_style(
		'nexora-our-process',
		$theme_uri . '/assets/css/our-process.css',
		array( 'nexora-style', 'nexora-fonts' ),
		nexora_asset_version( '/assets/css/our-process.css' )
	);

	wp_enqueue_style(
		'nexora-contact',
		$theme_uri . '/assets/css/contact.css',
		array( 'nexora-style', 'nexora-fonts' ),
		nexora_asset_version( '/assets/css/contact.css' )
	);

	if ( is_front_page() ) {
		wp_enqueue_style(
			'nexora-home-below',
			$theme_uri . '/assets/css/home-below.css',
			array( 'nexora-contact', 'nexora-site' ),
			nexora_asset_version( '/assets/css/home-below.css' )
		);
	}

	wp_enqueue_script(
		'nexora-contact',
		$theme_uri . '/assets/js/contact.js',
		array(),
		nexora_asset_version( '/assets/js/contact.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'nexora_enqueue_assets' );

/**
 * Add preconnect hints for Google Fonts.
 *
 * @param array  $urls          Resource hint URLs.
 * @param string $relation_type Hint type.
 * @return array
 */
function nexora_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href' => 'https://fonts.googleapis.com',
		);
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}

	return $urls;
}
add_filter( 'wp_resource_hints', 'nexora_resource_hints', 10, 2 );
