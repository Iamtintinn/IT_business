<?php
/**
 * Contact Us section used as the Start a Project CTA destination.
 *
 * @package Nexora_Technologies
 */

defined( 'ABSPATH' ) || exit;

$contact_email = sanitize_email( (string) get_option( 'admin_email' ) );
$has_email     = '' !== $contact_email && is_email( $contact_email );
?>
<section class="nx-contact" id="contact" aria-labelledby="nx-contact-title">
	<div class="nx-contact__inner">
		<p class="nx-contact__eyebrow"><?php esc_html_e( 'Contact Us', 'nexora-technologies' ); ?></p>
		<h2 id="nx-contact-title" class="nx-contact__title"><?php esc_html_e( "Let's Build Something Together.", 'nexora-technologies' ); ?></h2>
		<p class="nx-contact__desc"><?php esc_html_e( 'Have a project in mind? Reach out to the Nexora Technologies team and let us talk about your next digital solution.', 'nexora-technologies' ); ?></p>

		<?php if ( $has_email ) : ?>
			<a class="nx-contact__cta" href="<?php echo esc_url( 'mailto:' . $contact_email ); ?>">
				<span><?php esc_html_e( 'Email Nexora Technologies', 'nexora-technologies' ); ?></span>
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
					<path d="M4 6h16v12H4z"></path>
					<path d="m4 7 8 6 8-6"></path>
				</svg>
			</a>
		<?php endif; ?>
	</div>
</section>
