<?php
/**
 * About Nexora section.
 *
 * @package Nexora_Technologies
 */

defined( 'ABSPATH' ) || exit;

$about = nexora_about_defaults();
?>
<section class="nx-about" id="about" aria-labelledby="nx-about-title">
	<div class="nx-about__inner">
		<div class="nx-about__top">
			<div class="nx-about__intro" data-nx-reveal="left">
				<p class="nx-about__eyebrow"><?php echo esc_html( $about['eyebrow'] ); ?></p>
				<h2 id="nx-about-title" class="nx-about__title">
					<?php echo nexora_highlight_about_title( $about['title'], $about['highlight'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside the helper. ?>
				</h2>
				<p class="nx-about__lead"><?php echo esc_html( $about['lead'] ); ?></p>
				<p class="nx-about__body"><?php echo esc_html( $about['body'] ); ?></p>
				<a class="nx-about__cta" href="#services">
					<span><?php esc_html_e( 'Explore what we do', 'nexora-technologies' ); ?></span>
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
						<path d="M5 12h14"></path>
						<path d="m13 6 6 6-6 6"></path>
					</svg>
				</a>
			</div>

			<div class="nx-about__visual" data-nx-reveal="right">
				<div class="nx-about__frame">
					<div class="nx-about__frame-top" aria-hidden="true">
						<span class="nx-about__frame-dots"><i></i><i></i><i></i></span>
						<span class="nx-about__frame-label"><?php esc_html_e( 'Nexora — Intelligent Systems', 'nexora-technologies' ); ?></span>
					</div>

					<div class="nx-about__stage">
						<?php get_template_part( 'template-parts/particle-agent', null, array( 'embedded' => true ) ); ?>
					</div>

					<div class="nx-about__frame-foot" aria-hidden="true">
						<span><?php esc_html_e( 'Design', 'nexora-technologies' ); ?></span>
						<i></i>
						<span><?php esc_html_e( 'Intelligence', 'nexora-technologies' ); ?></span>
						<i></i>
						<span><?php esc_html_e( 'Scale', 'nexora-technologies' ); ?></span>
					</div>

					<span class="nx-about__badge nx-about__badge--one" aria-hidden="true">
						<span class="nx-about__badge-dot"></span>
						<?php esc_html_e( 'AI Integration', 'nexora-technologies' ); ?>
					</span>
					<span class="nx-about__badge nx-about__badge--two" aria-hidden="true">
						<span class="nx-about__badge-dot"></span>
						<?php esc_html_e( 'Modern Stack', 'nexora-technologies' ); ?>
					</span>
				</div>
			</div>
		</div>

		<div class="nx-about__pillars" data-nx-stagger>
			<article class="nx-about__card" data-nx-reveal="scale">
				<div class="nx-about__card-top">
					<span class="nx-about__card-icon" aria-hidden="true">
						<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" focusable="false">
							<circle cx="12" cy="12" r="9"></circle>
							<circle cx="12" cy="12" r="5"></circle>
							<circle cx="12" cy="12" r="1.2" fill="currentColor" stroke="none"></circle>
						</svg>
					</span>
					<span class="nx-about__card-index" aria-hidden="true">01</span>
				</div>
				<h3 class="nx-about__card-title"><?php echo esc_html( $about['mission_title'] ); ?></h3>
				<p class="nx-about__card-text"><?php echo esc_html( $about['mission_text'] ); ?></p>
			</article>

			<article class="nx-about__card" data-nx-reveal="scale">
				<div class="nx-about__card-top">
					<span class="nx-about__card-icon" aria-hidden="true">
						<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" focusable="false">
							<path d="M2.5 12s3.5-6.5 9.5-6.5S21.5 12 21.5 12s-3.5 6.5-9.5 6.5S2.5 12 2.5 12Z"></path>
							<circle cx="12" cy="12" r="2.6"></circle>
						</svg>
					</span>
					<span class="nx-about__card-index" aria-hidden="true">02</span>
				</div>
				<h3 class="nx-about__card-title"><?php echo esc_html( $about['vision_title'] ); ?></h3>
				<p class="nx-about__card-text"><?php echo esc_html( $about['vision_text'] ); ?></p>
			</article>
		</div>
	</div>
</section>
