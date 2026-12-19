<?php
/**
 * About Nexora section.
 *
 * @package Nexora_Technologies
 */

defined( 'ABSPATH' ) || exit;

$about = nexora_about_defaults();
?>
<section class="nx-about" aria-labelledby="nx-about-title">
	<div class="nx-about__inner">
		<div class="nx-about__top">
			<div class="nx-about__intro">
				<p class="nx-about__eyebrow"><?php echo esc_html( $about['eyebrow'] ); ?></p>
				<h2 id="nx-about-title" class="nx-about__title">
					<?php echo nexora_highlight_about_title( $about['title'], $about['highlight'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside the helper. ?>
				</h2>
				<p class="nx-about__lead"><?php echo esc_html( $about['lead'] ); ?></p>
				<p class="nx-about__body"><?php echo esc_html( $about['body'] ); ?></p>
			</div>

			<div class="nx-about__visual">
				<?php get_template_part( 'template-parts/particle-agent', null, array( 'embedded' => true ) ); ?>
			</div>
		</div>

		<div class="nx-about__pillars">
			<article class="nx-about__card">
				<span class="nx-about__card-icon" aria-hidden="true">
					<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" focusable="false">
						<circle cx="12" cy="12" r="9"></circle>
						<circle cx="12" cy="12" r="5"></circle>
						<circle cx="12" cy="12" r="1.2" fill="currentColor" stroke="none"></circle>
					</svg>
				</span>
				<h3 class="nx-about__card-title"><?php echo esc_html( $about['mission_title'] ); ?></h3>
				<p class="nx-about__card-text"><?php echo esc_html( $about['mission_text'] ); ?></p>
			</article>

			<article class="nx-about__card">
				<span class="nx-about__card-icon" aria-hidden="true">
					<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" focusable="false">
						<path d="M2.5 12s3.5-6.5 9.5-6.5S21.5 12 21.5 12s-3.5 6.5-9.5 6.5S2.5 12 2.5 12Z"></path>
						<circle cx="12" cy="12" r="2.6"></circle>
					</svg>
				</span>
				<h3 class="nx-about__card-title"><?php echo esc_html( $about['vision_title'] ); ?></h3>
				<p class="nx-about__card-text"><?php echo esc_html( $about['vision_text'] ); ?></p>
			</article>
		</div>
	</div>
</section>
