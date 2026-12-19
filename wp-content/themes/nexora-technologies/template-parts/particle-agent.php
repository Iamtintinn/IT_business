<?php
/**
 * Reusable Particle Agent section.
 *
 * Can be included below any page title, for example:
 * get_template_part( 'template-parts/particle-agent', null, array( 'title' => '...' ) );
 *
 * @package Nexora_Technologies
 */

defined( 'ABSPATH' ) || exit;

$defaults = nexora_particle_agent_defaults();
$args     = isset( $args ) && is_array( $args ) ? wp_parse_args( $args, $defaults ) : $defaults;
$states   = nexora_particle_agent_states();
$ids      = wp_list_pluck( $states, 'id' );

if ( ! in_array( $args['default_state'], $ids, true ) ) {
	$args['default_state'] = $defaults['default_state'];
}

$title_id      = wp_unique_id( 'nx-agent-title-' );
$embedded      = ! empty( $args['embedded'] );
$has_heading   = ! $embedded && ( '' !== $args['eyebrow'] || '' !== $args['title'] || '' !== $args['subtitle'] );
$section_label = '' !== $args['title'] ? ' aria-labelledby="' . esc_attr( $title_id ) . '"' : '';
?>
<?php if ( ! $embedded ) : ?>
<section class="nx-agent"<?php echo $section_label; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?>>
	<div class="nx-agent__inner">
<?php endif; ?>
		<?php if ( $has_heading ) : ?>
			<header class="nx-agent__header">
				<?php if ( '' !== $args['eyebrow'] ) : ?>
					<p class="nx-agent__eyebrow"><?php echo esc_html( $args['eyebrow'] ); ?></p>
				<?php endif; ?>

				<?php if ( '' !== $args['title'] ) : ?>
					<h2 id="<?php echo esc_attr( $title_id ); ?>" class="nx-agent__title">
						<?php echo esc_html( $args['title'] ); ?>
					</h2>
				<?php endif; ?>

				<?php if ( '' !== $args['subtitle'] ) : ?>
					<p class="nx-agent__subtitle"><?php echo esc_html( $args['subtitle'] ); ?></p>
				<?php endif; ?>
			</header>
		<?php endif; ?>

		<div
			class="nx-agent__stage<?php echo $embedded ? ' nx-agent__stage--embedded' : ''; ?>"
			data-nx-agent
			data-nx-agent-state="<?php echo esc_attr( $args['default_state'] ); ?>"
			data-nx-agent-follow="<?php echo $args['follow_cursor'] ? 'true' : 'false'; ?>"
		>
			<canvas class="nx-agent__canvas" data-nx-agent-canvas aria-hidden="true"></canvas>
			<div class="nx-agent__slot-wrap" aria-hidden="true">
				<div class="nx-agent__slot" data-nx-agent-slot></div>
			</div>

			<div class="nx-agent__controls" role="radiogroup" aria-label="<?php esc_attr_e( 'Agent state', 'nexora-technologies' ); ?>">
				<?php foreach ( $states as $state ) : ?>
					<button
						type="button"
						class="nx-agent__state"
						role="radio"
						aria-checked="<?php echo $state['id'] === $args['default_state'] ? 'true' : 'false'; ?>"
						tabindex="<?php echo $state['id'] === $args['default_state'] ? '0' : '-1'; ?>"
						data-nx-agent-state="<?php echo esc_attr( $state['id'] ); ?>"
						title="<?php echo esc_attr( $state['note'] ); ?>"
					>
						<?php echo esc_html( $state['label'] ); ?>
					</button>
				<?php endforeach; ?>
			</div>
		</div>
<?php if ( ! $embedded ) : ?>
	</div>
</section>
<?php endif; ?>
