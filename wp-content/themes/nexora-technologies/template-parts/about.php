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
			<div class="nx-about__intro" data-nx-reveal="right">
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

			<div class="nx-about__visual" data-nx-reveal="left">
				<figure class="nx-about__frame">
					<img
						class="nx-about__photo"
						src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/about-team.webp?v=' . (string) filemtime( get_template_directory() . '/assets/images/about-team.webp' ) ); ?>"
						alt="<?php esc_attr_e( 'The Nexora team collaborating around a table in the office', 'nexora-technologies' ); ?>"
						width="1200"
						height="800"
						loading="lazy"
						decoding="async"
					>
				</figure>
			</div>
		</div>

		<div class="nx-about__pillars" data-nx-stagger>
			<article class="nx-about__card" data-nx-reveal="scale">
				<div class="nx-about__card-top">
					<span class="nx-about__card-icon" aria-hidden="true">
						<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" focusable="false">
							<circle cx="11" cy="13" r="7.5"></circle>
							<circle cx="11" cy="13" r="3"></circle>
							<path d="M11 13 20 4"></path>
							<path d="M15.5 4H20v4.5"></path>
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
						<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" focusable="false">
							<path d="M2.5 12s3.5-6.5 9.5-6.5S21.5 12 21.5 12s-3.5 6.5-9.5 6.5S2.5 12 2.5 12Z"></path>
							<circle cx="12" cy="12" r="3"></circle>
							<circle cx="13.1" cy="10.9" r="0.8" fill="currentColor" stroke="none"></circle>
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
