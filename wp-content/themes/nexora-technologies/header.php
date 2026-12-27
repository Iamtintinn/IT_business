<?php
/**
 * Theme header.
 *
 * @package Nexora_Technologies
 */

$nx_is_front  = is_front_page();
$nx_nav_base = $nx_is_front ? '' : trailingslashit( home_url() );
$nx_nav_items = array(
	'top'      => __( 'Home', 'nexora-technologies' ),
	'about'    => __( 'About', 'nexora-technologies' ),
	'services' => __( 'Services', 'nexora-technologies' ),
	'projects' => __( 'Portfolio', 'nexora-technologies' ),
	'contact'  => __( 'Contact', 'nexora-technologies' ),
);
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<script>document.documentElement.classList.add('nx-js');</script>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="<?php echo $nx_is_front ? '#9AC8EF' : '#030819'; ?>">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'nexora-technologies' ); ?></a>

<header class="nx-header<?php echo $nx_is_front ? ' nx-header--light' : ''; ?>" data-nx-header>
	<div class="nx-header__inner">
		<a class="nx-brand" href="<?php echo esc_url( $nx_nav_base . '#top' ); ?>" aria-label="<?php esc_attr_e( 'Nexora Technologies — back to top', 'nexora-technologies' ); ?>">
			<span class="nx-brand__mark" aria-hidden="true">
				<?php if ( $nx_is_front ) : ?>
					<svg viewBox="0 0 32 32" fill="none" focusable="false">
						<path d="M8.2 26.2V6.2L23.8 25.8V5.8" stroke="#1d4ed8" stroke-width="3.15" stroke-linecap="round" stroke-linejoin="round"></path>
					</svg>
				<?php else : ?>
					<svg viewBox="0 0 40 40" fill="none" focusable="false">
						<rect x="1" y="1" width="38" height="38" rx="11.5" fill="#07173c" stroke="#3b82f6" stroke-width="1.4"></rect>
						<path d="M12 28V12l16 16V12" stroke="#67e8f9" stroke-width="2.7" stroke-linecap="round" stroke-linejoin="round"></path>
						<circle cx="28" cy="12" r="2.1" fill="#22d3ee"></circle>
					</svg>
				<?php endif; ?>
			</span>
			<span class="nx-brand__text">
				<span class="nx-brand__name">Nexora</span>
				<?php if ( ! $nx_is_front ) : ?>
					<span class="nx-brand__sub">Technologies</span>
				<?php endif; ?>
			</span>
		</a>

		<nav class="nx-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'nexora-technologies' ); ?>">
			<ul class="nx-nav__list">
				<?php foreach ( $nx_nav_items as $nx_section => $nx_label ) : ?>
					<li>
						<a class="nx-nav__link" href="<?php echo esc_url( $nx_nav_base . '#' . $nx_section ); ?>" data-nx-nav-link="<?php echo esc_attr( $nx_section ); ?>"><?php echo esc_html( $nx_label ); ?></a>
					</li>
				<?php endforeach; ?>
			</ul>
		</nav>

		<div class="nx-header__actions">
			<a class="nx-header__cta" href="<?php echo esc_url( $nx_nav_base . '#contact' ); ?>">
				<span><?php esc_html_e( 'Get Started', 'nexora-technologies' ); ?></span>
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
					<path d="M5 12h14"></path>
					<path d="m13 6 6 6-6 6"></path>
				</svg>
			</a>
			<button class="nx-nav-toggle" type="button" aria-expanded="false" aria-controls="nx-mobile-nav" data-nx-nav-toggle>
				<span class="screen-reader-text"><?php esc_html_e( 'Toggle navigation menu', 'nexora-technologies' ); ?></span>
				<span class="nx-nav-toggle__box" aria-hidden="true"><span></span><span></span></span>
			</button>
		</div>
	</div>

	<div class="nx-mobile-nav" id="nx-mobile-nav" data-nx-mobile-nav>
		<nav aria-label="<?php esc_attr_e( 'Mobile navigation', 'nexora-technologies' ); ?>">
			<ul class="nx-mobile-nav__list">
				<?php foreach ( $nx_nav_items as $nx_section => $nx_label ) : ?>
					<li>
						<a class="nx-mobile-nav__link" href="<?php echo esc_url( $nx_nav_base . '#' . $nx_section ); ?>" data-nx-nav-link="<?php echo esc_attr( $nx_section ); ?>"><?php echo esc_html( $nx_label ); ?></a>
					</li>
				<?php endforeach; ?>
			</ul>
		</nav>
		<a class="nx-mobile-nav__cta" href="<?php echo esc_url( $nx_nav_base . '#contact' ); ?>">
			<span><?php esc_html_e( 'Get Started', 'nexora-technologies' ); ?></span>
			<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
				<path d="M5 12h14"></path>
				<path d="m13 6 6 6-6 6"></path>
			</svg>
		</a>
		<p class="nx-mobile-nav__meta"><?php esc_html_e( 'Web · Software · UI/UX · Consulting', 'nexora-technologies' ); ?></p>
	</div>
</header>

<main id="primary" class="site-main">
