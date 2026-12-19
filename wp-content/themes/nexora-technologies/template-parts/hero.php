<?php
/**
 * Homepage hero section.
 *
 * Content is managed under Appearance > Customize > Hero Section.
 *
 * @package Nexora_Technologies
 */

defined( 'ABSPATH' ) || exit;

$hero          = nexora_get_hero_content();
$has_primary   = '' !== $hero['primary_label'] && '' !== $hero['primary_url'];
$has_secondary = '' !== $hero['secondary_label'] && '' !== $hero['secondary_url'];
$has_actions   = $has_primary || $has_secondary;
?>
<section class="nx-hero nx-hero--<?php echo esc_attr( $hero['align'] ); ?>" data-nx-hero aria-labelledby="nx-hero-title">
	<div class="nx-hero__bg" aria-hidden="true">
		<div class="nx-hero__fallback" data-nx-hero-fallback></div>
		<canvas class="nx-hero__canvas" data-nx-hero-canvas></canvas>
		<div class="nx-hero__overlay"></div>
	</div>

	<div class="nx-hero__content">
		<div class="nx-hero__inner">
			<h1 id="nx-hero-title" class="nx-hero__title">
				<?php echo nexora_highlight_hero_title( $hero['title'], $hero['highlight'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside the helper. ?>
			</h1>

			<?php if ( '' !== $hero['subtitle'] ) : ?>
				<p class="nx-hero__subtitle">
					<?php echo esc_html( $hero['subtitle'] ); ?>
				</p>
			<?php endif; ?>

			<?php if ( $has_actions ) : ?>
				<div class="nx-hero__actions">
					<?php if ( $has_primary ) : ?>
						<a class="nx-btn nx-btn--primary" href="<?php echo esc_url( $hero['primary_url'] ); ?>">
							<span><?php echo esc_html( $hero['primary_label'] ); ?></span>
							<svg class="nx-btn__icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
								<path d="M5 12h14"></path>
								<path d="m13 6 6 6-6 6"></path>
							</svg>
						</a>
					<?php endif; ?>

					<?php if ( $has_secondary ) : ?>
						<a class="nx-btn nx-btn--secondary" href="<?php echo esc_url( $hero['secondary_url'] ); ?>">
							<span><?php echo esc_html( $hero['secondary_label'] ); ?></span>
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
