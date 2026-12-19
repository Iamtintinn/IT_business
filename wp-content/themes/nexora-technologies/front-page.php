<?php
/**
 * Front page template: homepage hero section only.
 *
 * @package Nexora_Technologies
 */

get_header();
get_template_part( 'template-parts/hero' );
get_template_part(
	'template-parts/particle-agent',
	null,
	array(
		'eyebrow'  => '',
		'title'    => '',
		'subtitle' => '',
	)
);
get_footer();
