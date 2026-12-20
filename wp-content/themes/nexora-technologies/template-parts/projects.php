<?php
/**
 * Featured Projects section with Agent Scan Carousel.
 *
 * @package Nexora_Technologies
 */

defined( 'ABSPATH' ) || exit;

$projects_data = nexora_projects_defaults();
$project_items = isset( $projects_data['projects'] ) && is_array( $projects_data['projects'] ) ? array_values( $projects_data['projects'] ) : array();

if ( empty( $project_items ) ) {
	return;
}

$project_total = count( $project_items );
$cta_url       = isset( $projects_data['cta_url'] ) ? $projects_data['cta_url'] : '#contact';
?>
<section class="nx-projects nx-scan" id="projects" data-nx-scan aria-labelledby="nx-projects-title">
	<div class="nx-scan__inner">
		<header class="nx-scan__header">
			<div class="nx-scan__heading">
				<p class="nx-scan__eyebrow"><?php echo esc_html( $projects_data['eyebrow'] ); ?></p>
				<h2 id="nx-projects-title" class="nx-scan__title">
					<span class="nx-scan__title-main"><?php echo esc_html( $projects_data['title_main'] ); ?></span>
					<em class="nx-scan__title-italic"><?php echo esc_html( $projects_data['title_italic'] ); ?></em>
				</h2>
			</div>

			<div class="nx-scan__copy">
				<p class="nx-scan__desc"><?php echo esc_html( $projects_data['description'] ); ?></p>
				<a class="nx-scan__cta" href="<?php echo esc_url( $cta_url ); ?>">
					<span><?php echo esc_html( $projects_data['cta_label'] ); ?></span>
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
						<path d="M5 12h14"></path>
						<path d="m13 6 6 6-6 6"></path>
					</svg>
				</a>
			</div>
		</header>
	</div>

	<div
		class="nx-scan__stage"
		data-nx-scan-stage
		tabindex="0"
		role="region"
		aria-roledescription="<?php esc_attr_e( 'carousel', 'nexora-technologies' ); ?>"
		aria-label="<?php esc_attr_e( 'Featured projects scanner carousel', 'nexora-technologies' ); ?>"
		aria-describedby="nx-scan-instructions"
	>
		<p id="nx-scan-instructions" class="screen-reader-text"><?php esc_html_e( 'Drag horizontally, or use the left and right arrow keys, to scan each project.', 'nexora-technologies' ); ?></p>

		<div class="nx-scan__fade">
			<div class="nx-scan__cards" data-nx-scan-cards>
				<?php foreach ( $project_items as $project_index => $project ) : ?>
					<?php
					$project_slug    = isset( $project['slug'] ) ? (string) $project['slug'] : '';
					$project_name    = isset( $project['name'] ) ? (string) $project['name'] : '';
					$project_category = isset( $project['category'] ) ? (string) $project['category'] : '';
					$project_desc    = isset( $project['description'] ) ? (string) $project['description'] : '';
					$project_images  = isset( $project['images'] ) && is_array( $project['images'] ) ? array_values( $project['images'] ) : array();
					$project_features = isset( $project['features'] ) && is_array( $project['features'] ) ? array_values( $project['features'] ) : array();
					$project_techs   = isset( $project['technologies'] ) && is_array( $project['technologies'] ) ? array_values( $project['technologies'] ) : array();
					$preview_slug    = ! empty( $project_images ) ? $project_images[0] : '';
					$preview_url     = nexora_project_image_url( $preview_slug, 'full' );
					$project_markup  = nexora_projects_semantic_markup( $project );

					ob_start();
					?>
					<div class="nx-scan__face" data-nx-scan-face>
						<?php if ( '' !== $preview_url ) : ?>
							<img
								class="nx-scan__shot"
								data-nx-scan-shot
								src="<?php echo esc_url( $preview_url ); ?>"
								alt=""
								loading="eager"
								decoding="async"
								draggable="false"
							>
						<?php endif; ?>
						<span class="nx-scan__face-scrim" aria-hidden="true"></span>
						<div class="nx-scan__face-bar">
							<span class="nx-scan__face-brand">Nexora</span>
							<span class="nx-scan__face-index"><?php echo esc_html( sprintf( 'Project %02d', $project_index + 1 ) ); ?></span>
						</div>
						<div class="nx-scan__face-copy">
							<p class="nx-scan__face-category"><?php echo esc_html( $project_category ); ?></p>
							<p class="nx-scan__face-title"><?php echo esc_html( $project_name ); ?></p>
						</div>
					</div>
					<?php
					$face_html = ob_get_clean();

					$original_tokens   = nexora_estimate_markup_tokens( $face_html );
					$compressed_tokens = nexora_estimate_markup_tokens( $project_markup );

					$notes_lines = array(
						'<!-- illustrative markup estimate (characters / 4) -->',
						'<!-- visual preview: ' . number_format_i18n( $original_tokens ) . ' tokens -->',
						'<!-- semantic summary: ' . number_format_i18n( $compressed_tokens ) . ' tokens -->',
						'<!-- nexora-technologies / projects / ' . $project_slug . ' -->',
					);
					$notes = implode( "\n", $notes_lines );

					$card_label = sprintf(
						/* translators: 1: project number, 2: total projects, 3: project name, 4: category, 5: description, 6: features, 7: technologies. */
						__( 'Project %1$d of %2$d: %3$s. %4$s. %5$s Features: %6$s. Technologies: %7$s.', 'nexora-technologies' ),
						$project_index + 1,
						$project_total,
						$project_name,
						$project_category,
						$project_desc,
						implode( '; ', $project_features ),
						implode( ', ', $project_techs )
					);
					?>
					<article
						class="nx-scan__card"
						data-nx-scan-card
						data-project="<?php echo esc_attr( $project_slug ); ?>"
						data-project-index="<?php echo esc_attr( (string) $project_index ); ?>"
						data-original-tokens="<?php echo esc_attr( (string) $original_tokens ); ?>"
						data-compressed-tokens="<?php echo esc_attr( (string) $compressed_tokens ); ?>"
						role="img"
						aria-label="<?php echo esc_attr( $card_label ); ?>"
					>
						<div class="nx-scan__code" data-nx-scan-code aria-hidden="true">
							<div class="nx-scan__code-main"><?php echo esc_html( $project_markup ); ?></div>
							<div class="nx-scan__code-notes"><?php echo esc_html( $notes ); ?></div>
						</div>
						<?php echo $face_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped while buffering above. ?>
					</article>
				<?php endforeach; ?>
			</div>
		</div>

		<canvas class="nx-scan__canvas" data-nx-scan-canvas aria-hidden="true"></canvas>

		<div class="nx-scan__meter" data-nx-scan-meter aria-hidden="true">
			<span class="nx-scan__meter-label"><?php esc_html_e( 'Token reduction · illustrative', 'nexora-technologies' ); ?></span>
			<span class="nx-scan__meter-readout">
				<span data-nx-scan-saved>-0</span>
				<span class="nx-scan__meter-sep">|</span>
				<span data-nx-scan-percent>0% less</span>
			</span>
		</div>
	</div>
</section>
