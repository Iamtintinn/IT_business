<?php
/**
 * Premium Contact Us section with verified contact details and form.
 *
 * @package Nexora_Technologies
 */

defined( 'ABSPATH' ) || exit;

$contact         = nexora_contact_defaults();
$contact_details = nexora_contact_details();
$services        = isset( $contact['services'] ) && is_array( $contact['services'] ) ? $contact['services'] : array();
$status_type     = isset( $_GET['contact_status'] ) ? sanitize_key( wp_unslash( $_GET['contact_status'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$status_code     = isset( $_GET['contact_code'] ) ? sanitize_key( wp_unslash( $_GET['contact_code'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$status_message  = '';

if ( 'success' === $status_type ) {
	$status_message = __( 'Thank you. Your message has been received.', 'nexora-technologies' );
} elseif ( 'error' === $status_type ) {
	if ( 'duplicate' === $status_code ) {
		$status_message = __( 'This message was already submitted. Please wait a moment before trying again.', 'nexora-technologies' );
	} elseif ( 'security' === $status_code ) {
		$status_message = __( 'Your session has expired. Please refresh the page and try again.', 'nexora-technologies' );
	} elseif ( 'validation' === $status_code ) {
		$status_message = __( 'Please check the required fields and try again.', 'nexora-technologies' );
	} else {
		$status_message = __( 'We could not process your message. Please try again.', 'nexora-technologies' );
	}
}
?>
<section class="nx-contact" id="contact" aria-labelledby="nx-contact-title">
	<div class="nx-contact__inner">
		<header class="nx-contact__header" data-nx-reveal>
			<div class="nx-contact__heading">
				<p class="nx-contact__eyebrow">
					<span class="nx-contact__eyebrow-dot" aria-hidden="true"></span>
					<?php echo esc_html( $contact['eyebrow'] ); ?>
				</p>
				<h2 id="nx-contact-title" class="nx-contact__title">
					<span class="nx-contact__title-main"><?php echo esc_html( $contact['title_main'] ); ?></span>
					<span class="nx-contact__highlight"><?php echo esc_html( $contact['title_highlight'] ); ?></span>
				</h2>
			</div>

			<p class="nx-contact__description"><?php echo esc_html( $contact['description'] ); ?></p>
		</header>

		<div class="nx-contact__layout">
			<aside class="nx-contact__info" aria-labelledby="nx-contact-info-title" data-nx-reveal>
				<h3 id="nx-contact-info-title" class="nx-contact__info-title"><?php esc_html_e( 'Contact Information', 'nexora-technologies' ); ?></h3>

				<ul class="nx-contact__details">
					<?php if ( '' !== $contact_details['email'] ) : ?>
						<li class="nx-contact__detail">
							<span class="nx-contact__detail-icon" aria-hidden="true">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" focusable="false">
									<rect x="3" y="5" width="18" height="14" rx="2"></rect>
									<path d="m3.5 7 8.5 6 8.5-6"></path>
								</svg>
							</span>
							<span class="nx-contact__detail-copy">
								<span class="nx-contact__detail-label"><?php esc_html_e( 'Email', 'nexora-technologies' ); ?></span>
								<a class="nx-contact__detail-value" href="<?php echo esc_url( 'mailto:' . $contact_details['email'] ); ?>"><?php echo esc_html( $contact_details['email'] ); ?></a>
							</span>
						</li>
					<?php endif; ?>

					<?php if ( '' !== $contact_details['location'] ) : ?>
						<li class="nx-contact__detail">
							<span class="nx-contact__detail-icon" aria-hidden="true">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" focusable="false">
									<path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"></path>
									<circle cx="12" cy="10" r="2.5"></circle>
								</svg>
							</span>
							<span class="nx-contact__detail-copy">
								<span class="nx-contact__detail-label"><?php esc_html_e( 'Location', 'nexora-technologies' ); ?></span>
								<span class="nx-contact__detail-value"><?php echo esc_html( $contact_details['location'] ); ?></span>
							</span>
						</li>
					<?php endif; ?>

					<?php if ( ! empty( $contact_details['socials'] ) ) : ?>
						<li class="nx-contact__detail">
							<span class="nx-contact__detail-icon" aria-hidden="true">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" focusable="false">
									<circle cx="12" cy="12" r="9"></circle>
									<path d="M3 12h18"></path>
									<path d="M12 3a14 14 0 0 1 0 18"></path>
									<path d="M12 3a14 14 0 0 0 0 18"></path>
								</svg>
							</span>
							<span class="nx-contact__detail-copy">
								<span class="nx-contact__detail-label"><?php esc_html_e( 'Social Media', 'nexora-technologies' ); ?></span>
								<span class="nx-contact__socials">
									<?php foreach ( $contact_details['socials'] as $social ) : ?>
										<a class="nx-contact__detail-value" href="<?php echo esc_url( $social['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $social['label'] ); ?></a>
									<?php endforeach; ?>
								</span>
							</span>
						</li>
					<?php endif; ?>
				</ul>

				<div class="nx-contact__signal" aria-hidden="true">
					<span class="nx-contact__signal-core"></span>
				</div>

				<?php if ( '' !== $contact_details['email'] ) : ?>
					<div class="nx-contact__info-cta">
						<span class="nx-contact__info-cta-label"><?php esc_html_e( 'Have a project in mind?', 'nexora-technologies' ); ?></span>
						<a class="nx-contact__info-cta-link" href="<?php echo esc_url( 'mailto:' . $contact_details['email'] ); ?>">
							<span><?php esc_html_e( 'Email us', 'nexora-technologies' ); ?></span>
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
								<path d="M5 12h14"></path>
								<path d="m13 6 6 6-6 6"></path>
							</svg>
						</a>
					</div>
				<?php endif; ?>
			</aside>

			<div class="nx-contact__form-panel" data-nx-reveal>
				<div class="nx-contact__form-head">
					<h3 class="nx-contact__form-title"><?php esc_html_e( 'Tell Us About Your Project', 'nexora-technologies' ); ?></h3>
					<p class="nx-contact__form-note"><?php esc_html_e( 'Fields marked * are required.', 'nexora-technologies' ); ?></p>
				</div>

				<form
					id="contact-form"
					class="nx-contact__form"
					action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
					method="post"
					data-nx-contact-form
					data-nx-contact-endpoint="<?php echo esc_url( rest_url( 'nexora/v1/contact' ) ); ?>"
				>
					<div
						class="nx-contact__status<?php echo '' !== $status_type ? ' is-' . esc_attr( $status_type ) : ''; ?>"
						data-nx-contact-status
						role="status"
						aria-live="polite"
						<?php echo '' === $status_message ? 'hidden' : ''; ?>
					><?php echo esc_html( $status_message ); ?></div>

					<div class="nx-contact__fields">
						<div class="nx-contact__field">
							<label class="nx-contact__label" for="nx-contact-name">
								<span><?php esc_html_e( 'Full Name', 'nexora-technologies' ); ?> <span class="nx-contact__required" aria-hidden="true">*</span></span>
							</label>
							<input class="nx-contact__input" type="text" id="nx-contact-name" name="name" required maxlength="120" autocomplete="name" aria-describedby="nx-contact-name-error">
							<p class="nx-contact__field-error" id="nx-contact-name-error" data-nx-contact-error="name" hidden></p>
						</div>

						<div class="nx-contact__field">
							<label class="nx-contact__label" for="nx-contact-email">
								<span><?php esc_html_e( 'Email Address', 'nexora-technologies' ); ?> <span class="nx-contact__required" aria-hidden="true">*</span></span>
							</label>
							<input class="nx-contact__input" type="email" id="nx-contact-email" name="email" required maxlength="190" autocomplete="email" inputmode="email" aria-describedby="nx-contact-email-error">
							<p class="nx-contact__field-error" id="nx-contact-email-error" data-nx-contact-error="email" hidden></p>
						</div>

						<div class="nx-contact__field">
							<label class="nx-contact__label" for="nx-contact-company">
								<span><?php esc_html_e( 'Company / Organization', 'nexora-technologies' ); ?></span>
								<span class="nx-contact__optional"><?php esc_html_e( 'Optional', 'nexora-technologies' ); ?></span>
							</label>
							<input class="nx-contact__input" type="text" id="nx-contact-company" name="company" maxlength="160" autocomplete="organization" aria-describedby="nx-contact-company-error">
							<p class="nx-contact__field-error" id="nx-contact-company-error" data-nx-contact-error="company" hidden></p>
						</div>

						<div class="nx-contact__field">
							<label class="nx-contact__label" for="nx-contact-service">
								<span><?php esc_html_e( 'Service Needed', 'nexora-technologies' ); ?> <span class="nx-contact__required" aria-hidden="true">*</span></span>
							</label>
							<select class="nx-contact__select" id="nx-contact-service" name="service" required aria-describedby="nx-contact-service-error">
								<option value=""><?php esc_html_e( 'Select a service', 'nexora-technologies' ); ?></option>
								<?php foreach ( $services as $service ) : ?>
									<option value="<?php echo esc_attr( $service ); ?>"><?php echo esc_html( $service ); ?></option>
								<?php endforeach; ?>
							</select>
							<p class="nx-contact__field-error" id="nx-contact-service-error" data-nx-contact-error="service" hidden></p>
						</div>

						<div class="nx-contact__field nx-contact__field--full">
							<label class="nx-contact__label" for="nx-contact-message">
								<span><?php esc_html_e( 'Project Details / Message', 'nexora-technologies' ); ?> <span class="nx-contact__required" aria-hidden="true">*</span></span>
							</label>
							<textarea class="nx-contact__textarea" id="nx-contact-message" name="message" rows="5" required maxlength="5000" aria-describedby="nx-contact-message-error"></textarea>
							<p class="nx-contact__field-error" id="nx-contact-message-error" data-nx-contact-error="message" hidden></p>
						</div>
					</div>

					<div class="nx-contact__hp" aria-hidden="true">
						<label for="nx-contact-website">Website</label>
						<input type="text" id="nx-contact-website" name="website" tabindex="-1" autocomplete="off">
					</div>

					<input type="hidden" name="action" value="nexora_contact_submit">
					<?php wp_nonce_field( 'nexora_contact_submit', 'nx_contact_nonce', false ); ?>

					<div class="nx-contact__actions">
						<button class="nx-contact__submit" type="submit" data-nx-contact-submit>
							<span class="nx-contact__spinner" aria-hidden="true"></span>
							<span data-nx-contact-submit-label><?php esc_html_e( 'Send Message', 'nexora-technologies' ); ?></span>
							<svg class="nx-contact__submit-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
								<path d="m22 2-7 20-4-9-9-4Z"></path>
								<path d="M22 2 11 13"></path>
							</svg>
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</section>
