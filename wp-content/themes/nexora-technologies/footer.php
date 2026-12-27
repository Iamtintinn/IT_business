<?php
/**
 * Theme footer.
 *
 * @package Nexora_Technologies
 */

$nx_footer_base     = is_front_page() ? '' : trailingslashit( home_url() );
$nx_footer_services = nexora_services_defaults();
$nx_footer_items    = isset( $nx_footer_services['services'] ) && is_array( $nx_footer_services['services'] ) ? $nx_footer_services['services'] : array();
$nx_footer_contact  = nexora_contact_details();
$nx_footer_links    = array(
	'about'         => __( 'About', 'nexora-technologies' ),
	'services'      => __( 'Services', 'nexora-technologies' ),
	'projects'      => __( 'Projects', 'nexora-technologies' ),
	'why-choose-us' => __( 'Why Nexora', 'nexora-technologies' ),
	'our-process'   => __( 'Our Process', 'nexora-technologies' ),
	'contact'       => __( 'Contact', 'nexora-technologies' ),
);
?>
</main>

<footer class="nx-footer">
	<div class="nx-footer__inner">
		<div class="nx-footer__top">
			<div class="nx-footer__brand">
				<a class="nx-brand" href="<?php echo esc_url( $nx_footer_base . '#top' ); ?>" aria-label="<?php esc_attr_e( 'Nexora Technologies — back to top', 'nexora-technologies' ); ?>">
					<span class="nx-brand__mark" aria-hidden="true">
						<svg viewBox="0 0 40 40" fill="none" focusable="false">
							<rect x="1" y="1" width="38" height="38" rx="11.5" fill="#07173c" stroke="#3b82f6" stroke-width="1.4"></rect>
							<path d="M12 28V12l16 16V12" stroke="#67e8f9" stroke-width="2.7" stroke-linecap="round" stroke-linejoin="round"></path>
							<circle cx="28" cy="12" r="2.1" fill="#22d3ee"></circle>
						</svg>
					</span>
					<span class="nx-brand__text">
						<span class="nx-brand__name">Nexora</span>
						<span class="nx-brand__sub">Technologies</span>
					</span>
				</a>
				<p class="nx-footer__tagline"><?php esc_html_e( 'We design and build modern websites, software, and digital experiences that help businesses move forward with confidence.', 'nexora-technologies' ); ?></p>
				<span class="nx-footer__badge"><?php esc_html_e( 'Digital Product Studio', 'nexora-technologies' ); ?></span>
			</div>

			<div class="nx-footer__col">
				<h2 class="nx-footer__heading"><?php esc_html_e( 'Explore', 'nexora-technologies' ); ?></h2>
				<ul class="nx-footer__list">
					<?php foreach ( $nx_footer_links as $nx_section => $nx_label ) : ?>
						<li><a class="nx-footer__link" href="<?php echo esc_url( $nx_footer_base . '#' . $nx_section ); ?>"><?php echo esc_html( $nx_label ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="nx-footer__col">
				<h2 class="nx-footer__heading"><?php esc_html_e( 'Services', 'nexora-technologies' ); ?></h2>
				<ul class="nx-footer__list">
					<?php foreach ( $nx_footer_items as $nx_service ) : ?>
						<?php if ( empty( $nx_service['title'] ) ) : ?>
							<?php continue; ?>
						<?php endif; ?>
						<li><a class="nx-footer__link" href="<?php echo esc_url( $nx_footer_base . '#services' ); ?>"><?php echo esc_html( $nx_service['title'] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="nx-footer__col">
				<h2 class="nx-footer__heading"><?php esc_html_e( 'Get in Touch', 'nexora-technologies' ); ?></h2>
				<ul class="nx-footer__list">
					<?php if ( '' !== $nx_footer_contact['email'] ) : ?>
						<li><a class="nx-footer__link" href="<?php echo esc_url( 'mailto:' . $nx_footer_contact['email'] ); ?>"><?php echo esc_html( $nx_footer_contact['email'] ); ?></a></li>
					<?php endif; ?>
					<?php if ( '' !== $nx_footer_contact['location'] ) : ?>
						<li><span class="nx-footer__link"><?php echo esc_html( $nx_footer_contact['location'] ); ?></span></li>
					<?php endif; ?>
					<?php foreach ( $nx_footer_contact['socials'] as $nx_social ) : ?>
						<li><a class="nx-footer__link" href="<?php echo esc_url( $nx_social['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $nx_social['label'] ); ?></a></li>
					<?php endforeach; ?>
					<li><a class="nx-footer__link" href="<?php echo esc_url( $nx_footer_base . '#contact' ); ?>"><?php esc_html_e( 'Start a Project', 'nexora-technologies' ); ?></a></li>
				</ul>
			</div>
		</div>

		<div class="nx-footer__bottom">
			<p>&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> Nexora Technologies. <?php esc_html_e( 'All rights reserved.', 'nexora-technologies' ); ?></p>
			<a class="nx-footer__top-link" href="<?php echo esc_url( $nx_footer_base . '#top' ); ?>">
				<span aria-hidden="true">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" focusable="false"><path d="M12 19V5"></path><path d="m6 11 6-6 6 6"></path></svg>
				</span>
				<?php esc_html_e( 'Back to top', 'nexora-technologies' ); ?>
			</a>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
