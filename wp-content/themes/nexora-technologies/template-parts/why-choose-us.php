<?php
/**
 * Why Choose Nexora section.
 *
 * @package Nexora_Technologies
 */

defined( 'ABSPATH' ) || exit;

$why = nexora_why_choose_us_defaults();
$features = isset( $why['features'] ) && is_array( $why['features'] ) ? array_values( $why['features'] ) : array();

if ( empty( $features ) ) {
	return;
}
?>
<section class="nx-why" id="why-choose-us" aria-labelledby="nx-why-title">
	<div class="nx-why__inner">
		<header class="nx-why__header">
			<div class="nx-why__heading">
				<p class="nx-why__eyebrow"><?php echo esc_html( $why['eyebrow'] ); ?></p>
				<h2 id="nx-why-title" class="nx-why__title">
					<span class="nx-why__title-main"><?php echo esc_html( $why['title_main'] ); ?></span>
					<span class="nx-why__highlight"><?php echo esc_html( $why['title_highlight'] ); ?></span>
				</h2>
			</div>

			<p class="nx-why__description"><?php echo esc_html( $why['description'] ); ?></p>
		</header>

		<div class="nx-why__grid">
			<?php foreach ( $features as $index => $feature ) : ?>
				<?php
				$feature_title = isset( $feature['title'] ) ? (string) $feature['title'] : '';
				$feature_text  = isset( $feature['text'] ) ? (string) $feature['text'] : '';
				?>
				<article class="nx-why__item">
					<span class="nx-why__item-index" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
					<h3 class="nx-why__item-title"><?php echo esc_html( $feature_title ); ?></h3>
					<p class="nx-why__item-text"><?php echo esc_html( $feature_text ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
