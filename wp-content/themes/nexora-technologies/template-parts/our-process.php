<?php
/**
 * Our Process connected timeline section.
 *
 * @package Nexora_Technologies
 */

defined( 'ABSPATH' ) || exit;

$process = nexora_process_defaults();
$steps   = isset( $process['steps'] ) && is_array( $process['steps'] ) ? array_values( $process['steps'] ) : array();

if ( empty( $steps ) ) {
	return;
}
?>
<section class="nx-process" id="our-process" aria-labelledby="nx-process-title">
	<div class="nx-process__panel">
		<header class="nx-process__header" data-nx-reveal>
			<div class="nx-process__heading">
				<p class="nx-process__eyebrow"><span class="nx-process__eyebrow-dot" aria-hidden="true"></span><?php echo esc_html( $process['eyebrow'] ); ?></p>
				<h2 id="nx-process-title" class="nx-process__title">
					<span class="nx-process__title-main"><?php echo esc_html( $process['title_main'] ); ?></span>
					<span class="nx-process__highlight"><?php echo esc_html( $process['title_highlight'] ); ?></span>
				</h2>
			</div>

			<p class="nx-process__description"><?php echo esc_html( $process['description'] ); ?></p>
		</header>

		<ol class="nx-process__grid" role="list" data-nx-stagger>
			<?php foreach ( $steps as $index => $step ) : ?>
				<?php
				$step_number = isset( $step['number'] ) && '' !== (string) $step['number'] ? (string) $step['number'] : sprintf( '%02d', $index + 1 );
				$step_icon   = isset( $step['icon'] ) ? (string) $step['icon'] : 'discover';
				$step_key    = isset( $step['key'] ) ? sanitize_html_class( (string) $step['key'] ) : sanitize_html_class( $step_icon );
				$step_title  = isset( $step['title'] ) ? (string) $step['title'] : '';
				$step_text   = isset( $step['text'] ) ? (string) $step['text'] : '';

				if ( '' === $step_key ) {
					$step_key = sanitize_html_class( $step_icon );
				}
				?>
				<li class="nx-process__card nx-process__card--<?php echo esc_attr( $step_key ); ?>" data-nx-reveal>
					<div class="nx-process__node" aria-hidden="true">
						<span class="nx-process__icon">
							<?php echo nexora_process_icon( $step_icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG markup from the theme helper. ?>
						</span>
						<span class="nx-process__number"><?php echo esc_html( $step_number ); ?></span>
					</div>

					<div class="nx-process__card-copy">
						<h3 class="nx-process__stage"><?php echo esc_html( $step_title ); ?></h3>
						<p class="nx-process__text"><?php echo esc_html( $step_text ); ?></p>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
