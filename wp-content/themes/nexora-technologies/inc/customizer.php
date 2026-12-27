<?php
/**
 * Customizer settings for the homepage hero section.
 *
 * Appearance > Customize > Hero Section.
 *
 * @package Nexora_Technologies
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sanitize the hero headline, restoring the default when left empty.
 *
 * @param string $value Raw value.
 * @return string
 */
function nexora_sanitize_hero_headline( $value ) {
	$value    = sanitize_text_field( $value );
	$defaults = nexora_hero_defaults();

	return '' === trim( $value ) ? $defaults['title'] : $value;
}

/**
 * Sanitize the hero alignment value.
 *
 * @param string $value Raw value.
 * @return string
 */
function nexora_sanitize_hero_align( $value ) {
	return in_array( $value, array( 'left', 'center' ), true ) ? $value : 'left';
}

/**
 * Register hero Customizer section, settings and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function nexora_customize_register( $wp_customize ) {
	$defaults = nexora_hero_defaults();

	$wp_customize->add_section(
		'nexora_hero',
		array(
			'title'       => __( 'Hero Section', 'nexora-technologies' ),
			'description' => __( 'Content for the homepage hero. Leave the subtitle or a button label empty to hide it.', 'nexora-technologies' ),
			'priority'    => 30,
		)
	);

	$fields = array(
		'nexora_hero_eyebrow'         => array(
			'label'    => __( 'Eyebrow label', 'nexora-technologies' ),
			'type'     => 'text',
			'default'  => $defaults['eyebrow'],
			'sanitize' => 'sanitize_text_field',
		),
		'nexora_hero_title'           => array(
			'label'    => __( 'Headline', 'nexora-technologies' ),
			'type'     => 'text',
			'default'  => $defaults['title'],
			'sanitize' => 'nexora_sanitize_hero_headline',
		),
		'nexora_hero_highlight'       => array(
			'label'       => __( 'Highlighted words', 'nexora-technologies' ),
			'description' => __( 'Optional phrase from the headline to emphasize. It must match the headline text exactly. Leave empty for a uniform headline.', 'nexora-technologies' ),
			'type'        => 'text',
			'default'     => $defaults['highlight'],
			'sanitize'    => 'sanitize_text_field',
		),
		'nexora_hero_subtitle'        => array(
			'label'    => __( 'Subtitle', 'nexora-technologies' ),
			'type'     => 'textarea',
			'default'  => $defaults['subtitle'],
			'sanitize' => 'sanitize_textarea_field',
		),
		'nexora_hero_primary_label'   => array(
			'label'    => __( 'Primary button label', 'nexora-technologies' ),
			'type'     => 'text',
			'default'  => $defaults['primary_label'],
			'sanitize' => 'sanitize_text_field',
		),
		'nexora_hero_primary_url'     => array(
			'label'    => __( 'Primary button link', 'nexora-technologies' ),
			'type'     => 'url',
			'default'  => $defaults['primary_url'],
			'sanitize' => 'esc_url_raw',
		),
		'nexora_hero_secondary_label' => array(
			'label'    => __( 'Secondary button label', 'nexora-technologies' ),
			'type'     => 'text',
			'default'  => $defaults['secondary_label'],
			'sanitize' => 'sanitize_text_field',
		),
		'nexora_hero_secondary_url'   => array(
			'label'    => __( 'Secondary button link', 'nexora-technologies' ),
			'type'     => 'url',
			'default'  => $defaults['secondary_url'],
			'sanitize' => 'esc_url_raw',
		),
	);

	foreach ( $fields as $setting_id => $field ) {
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => $field['default'],
				'sanitize_callback' => $field['sanitize'],
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			$setting_id,
			array(
				'label'       => $field['label'],
				'description' => isset( $field['description'] ) ? $field['description'] : '',
				'section'     => 'nexora_hero',
				'type'        => $field['type'],
			)
		);
	}

	$wp_customize->add_setting(
		'nexora_hero_align',
		array(
			'default'           => $defaults['align'],
			'sanitize_callback' => 'nexora_sanitize_hero_align',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		'nexora_hero_align',
		array(
			'label'   => __( 'Content alignment', 'nexora-technologies' ),
			'section' => 'nexora_hero',
			'type'    => 'select',
			'choices' => array(
				'center' => __( 'Center', 'nexora-technologies' ),
				'left'   => __( 'Left', 'nexora-technologies' ),
			),
		)
	);
}
add_action( 'customize_register', 'nexora_customize_register' );
