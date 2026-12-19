<?php
/**
 * Particle Agent data helpers.
 *
 * @package Nexora_Technologies
 */

defined( 'ABSPATH' ) || exit;

/**
 * Every state the particle agent can show, with a short label and note.
 *
 * @return array
 */
function nexora_particle_agent_states() {
	return array(
		array(
			'id'    => 'idle',
			'label' => __( 'Idle', 'nexora-technologies' ),
			'note'  => __( 'At rest. Looks at the cursor; particles part around it.', 'nexora-technologies' ),
		),
		array(
			'id'    => 'listening',
			'label' => __( 'Listening', 'nexora-technologies' ),
			'note'  => __( 'Head dips forward and the face brightens, as if leaning in.', 'nexora-technologies' ),
		),
		array(
			'id'    => 'thinking',
			'label' => __( 'Thinking', 'nexora-technologies' ),
			'note'  => __( 'Looks up and away. Bands of light circle the head; waves climb the body.', 'nexora-technologies' ),
		),
		array(
			'id'    => 'voice',
			'label' => __( 'Voice', 'nexora-technologies' ),
			'note'  => __( 'Rings spread from both ears, pulsing with a voice.', 'nexora-technologies' ),
		),
		array(
			'id'    => 'research',
			'label' => __( 'Research', 'nexora-technologies' ),
			'note'  => __( 'A turning grid of latitude and longitude.', 'nexora-technologies' ),
		),
		array(
			'id'    => 'review',
			'label' => __( 'Review', 'nexora-technologies' ),
			'note'  => __( 'A beam sweeps down the face, leaving lines of text behind it.', 'nexora-technologies' ),
		),
		array(
			'id'    => 'analyse',
			'label' => __( 'Analyse', 'nexora-technologies' ),
			'note'  => __( 'Columns rise and fall through the chest.', 'nexora-technologies' ),
		),
		array(
			'id'    => 'reading',
			'label' => __( 'Reading', 'nexora-technologies' ),
			'note'  => __( 'Two eyes open, blink, and flick along a line of text.', 'nexora-technologies' ),
		),
		array(
			'id'    => 'speaking',
			'label' => __( 'Speaking', 'nexora-technologies' ),
			'note'  => __( 'A voice line where a mouth would be, opening into a waveform as it talks.', 'nexora-technologies' ),
		),
		array(
			'id'    => 'streaming',
			'label' => __( 'Streaming', 'nexora-technologies' ),
			'note'  => __( 'Particles keep leaving both sides of the head and fading out.', 'nexora-technologies' ),
		),
		array(
			'id'    => 'error',
			'label' => __( 'Error', 'nexora-technologies' ),
			'note'  => __( 'Slices of the figure slip sideways and flare.', 'nexora-technologies' ),
		),
		array(
			'id'    => 'asleep',
			'label' => __( 'Asleep', 'nexora-technologies' ),
			'note'  => __( 'Head dropped, light almost out, breathing slowly.', 'nexora-technologies' ),
		),
	);
}

/**
 * Default content for the particle agent section.
 *
 * @return array
 */
function nexora_particle_agent_defaults() {
	return apply_filters(
		'nexora_particle_agent_defaults',
		array(
			'eyebrow'       => __( 'Particle Agent', 'nexora-technologies' ),
			'title'         => __( 'A living interface for every state of the work.', 'nexora-technologies' ),
			'subtitle'      => __( 'One continuous particle form that listens, thinks, researches and speaks — a glimpse of how Nexora builds intelligent experiences.', 'nexora-technologies' ),
			'default_state' => 'idle',
			'follow_cursor' => true,
			'embedded'      => false,
		)
	);
}
