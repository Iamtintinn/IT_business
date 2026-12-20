<?php
/**
 * Contact section content, form processing, and stored submissions.
 *
 * @package Nexora_Technologies
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default Contact section content.
 *
 * @return array
 */
function nexora_contact_defaults() {
	return apply_filters(
		'nexora_contact_defaults',
		array(
			'eyebrow'         => __( "LET'S WORK TOGETHER", 'nexora-technologies' ),
			'title_main'      => __( 'Have an Idea?', 'nexora-technologies' ),
			'title_highlight' => __( "Let's Build Something Together.", 'nexora-technologies' ),
			'description'     => __( "Whether you need a website, a custom system, or a digital solution for your business, we're ready to help turn your ideas into reality.", 'nexora-technologies' ),
			'services'        => array(
				'Website Development',
				'Custom Software Development',
				'System Development',
				'UI/UX Design',
				'Other',
			),
		)
	);
}

/**
 * Verified contact details configured on the site.
 *
 * @return array
 */
function nexora_contact_details() {
	$email    = sanitize_email( (string) get_option( 'admin_email' ) );
	$location = apply_filters( 'nexora_contact_location', get_option( 'nexora_contact_location', '' ) );
	$socials  = apply_filters( 'nexora_contact_socials', get_option( 'nexora_contact_socials', array() ) );

	$details = array(
		'email'    => is_email( $email ) ? $email : '',
		'location' => is_string( $location ) ? sanitize_text_field( $location ) : '',
		'socials'  => array(),
	);

	if ( is_array( $socials ) ) {
		foreach ( $socials as $label => $url ) {
			$label = sanitize_text_field( (string) $label );
			$url   = esc_url_raw( (string) $url );
			$parts = wp_parse_url( $url );

			if ( '' === $label || '' === $url || empty( $parts['scheme'] ) || ! in_array( strtolower( $parts['scheme'] ), array( 'http', 'https' ), true ) ) {
				continue;
			}

			$details['socials'][] = array(
				'label' => $label,
				'url'   => $url,
			);
		}
	}

	return $details;
}

/**
 * Register private storage for contact form submissions.
 */
function nexora_register_contact_messages() {
	register_post_type(
		'nx_contact_message',
		array(
			'labels'              => array(
				'name'          => __( 'Contact Messages', 'nexora-technologies' ),
				'singular_name' => __( 'Contact Message', 'nexora-technologies' ),
				'menu_name'     => __( 'Contact Messages', 'nexora-technologies' ),
				'edit_item'     => __( 'View Contact Message', 'nexora-technologies' ),
				'view_item'     => __( 'View Contact Message', 'nexora-technologies' ),
				'search_items'  => __( 'Search Contact Messages', 'nexora-technologies' ),
				'not_found'     => __( 'No contact messages found.', 'nexora-technologies' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => false,
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
			'rewrite'             => false,
			'query_var'           => false,
			'menu_icon'           => 'dashicons-email-alt',
			'supports'            => array( 'title', 'editor' ),
			'capabilities'        => array(
				'create_posts' => 'do_not_allow',
			),
			'map_meta_cap'        => true,
		)
	);
}
add_action( 'init', 'nexora_register_contact_messages' );

/**
 * Safely read a string field from request data.
 *
 * @param array  $data Request data.
 * @param string $key  Field key.
 * @return string
 */
function nexora_contact_field( $data, $key ) {
	return isset( $data[ $key ] ) && is_string( $data[ $key ] ) ? wp_unslash( $data[ $key ] ) : '';
}

/**
 * Measure text length without requiring mbstring.
 *
 * @param string $value Text value.
 * @return int
 */
function nexora_contact_strlen( $value ) {
	return function_exists( 'mb_strlen' ) ? mb_strlen( $value, 'UTF-8' ) : strlen( $value );
}

/**
 * Validate, store, and process a contact form submission.
 *
 * @param array  $data  Request data.
 * @param string $nonce Form nonce.
 * @return array
 */
function nexora_contact_process( $data, $nonce ) {
	if ( ! wp_verify_nonce( $nonce, 'nexora_contact_submit' ) ) {
		return array(
			'success' => false,
			'code'    => 'security',
			'status'  => 403,
			'message' => __( 'Your session has expired. Please refresh the page and try again.', 'nexora-technologies' ),
			'errors'  => array(),
		);
	}

	if ( '' !== trim( nexora_contact_field( $data, 'website' ) ) ) {
		return array(
			'success' => false,
			'code'    => 'spam',
			'status'  => 400,
			'message' => __( 'We could not process your message. Please try again.', 'nexora-technologies' ),
			'errors'  => array(),
		);
	}

	$name    = sanitize_text_field( nexora_contact_field( $data, 'name' ) );
	$email   = sanitize_email( nexora_contact_field( $data, 'email' ) );
	$company = sanitize_text_field( nexora_contact_field( $data, 'company' ) );
	$service = sanitize_text_field( nexora_contact_field( $data, 'service' ) );
	$message = sanitize_textarea_field( nexora_contact_field( $data, 'message' ) );

	$defaults = nexora_contact_defaults();
	$services = isset( $defaults['services'] ) && is_array( $defaults['services'] ) ? $defaults['services'] : array();
	$errors   = array();

	if ( '' === $name ) {
		$errors['name'] = __( 'Please enter your full name.', 'nexora-technologies' );
	} elseif ( nexora_contact_strlen( $name ) > 120 ) {
		$errors['name'] = __( 'Please enter a shorter name.', 'nexora-technologies' );
	}

	if ( '' === $email ) {
		$errors['email'] = __( 'Please enter your email address.', 'nexora-technologies' );
	} elseif ( ! is_email( $email ) ) {
		$errors['email'] = __( 'Please enter a valid email address.', 'nexora-technologies' );
	}

	if ( nexora_contact_strlen( $company ) > 160 ) {
		$errors['company'] = __( 'Please enter a shorter company name.', 'nexora-technologies' );
	}

	if ( '' === $service ) {
		$errors['service'] = __( 'Please select the service you need.', 'nexora-technologies' );
	} elseif ( ! in_array( $service, $services, true ) ) {
		$errors['service'] = __( 'Please choose one of the available services.', 'nexora-technologies' );
	}

	if ( '' === $message ) {
		$errors['message'] = __( 'Please share a few details about your project.', 'nexora-technologies' );
	} elseif ( nexora_contact_strlen( $message ) > 5000 ) {
		$errors['message'] = __( 'Please keep your message under 5,000 characters.', 'nexora-technologies' );
	}

	if ( ! empty( $errors ) ) {
		return array(
			'success' => false,
			'code'    => 'validation',
			'status'  => 422,
			'message' => __( 'Please check the highlighted fields and try again.', 'nexora-technologies' ),
			'errors'  => $errors,
		);
	}

	$transient_key = 'nx_contact_' . md5( strtolower( $email ) . '|' . $service . '|' . $message );

	if ( get_transient( $transient_key ) ) {
		return array(
			'success' => false,
			'code'    => 'duplicate',
			'status'  => 409,
			'message' => __( 'This message was already submitted. Please wait a moment before trying again.', 'nexora-technologies' ),
			'errors'  => array(),
		);
	}

	set_transient( $transient_key, 1, 2 * MINUTE_IN_SECONDS );

	$company_display = '' !== $company ? $company : __( 'Not provided', 'nexora-technologies' );
	$post_content    = sprintf(
		"Name: %s\nEmail: %s\nCompany: %s\nService: %s\n\nMessage:\n%s",
		$name,
		$email,
		$company_display,
		$service,
		$message
	);

	$post_id = wp_insert_post(
		wp_slash(
			array(
				'post_type'    => 'nx_contact_message',
				'post_status'  => 'private',
				'post_title'   => sprintf( '%s - %s', $name, $service ),
				'post_content' => $post_content,
			)
		),
		true
	);

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		delete_transient( $transient_key );

		return array(
			'success' => false,
			'code'    => 'server',
			'status'  => 500,
			'message' => __( 'We could not process your message right now. Please try again.', 'nexora-technologies' ),
			'errors'  => array(),
		);
	}

	update_post_meta( $post_id, '_nx_contact_name', wp_slash( $name ) );
	update_post_meta( $post_id, '_nx_contact_email', wp_slash( $email ) );
	update_post_meta( $post_id, '_nx_contact_company', wp_slash( $company ) );
	update_post_meta( $post_id, '_nx_contact_service', wp_slash( $service ) );

	$recipient = sanitize_email( (string) get_option( 'admin_email' ) );

	if ( is_email( $recipient ) ) {
		$subject = sprintf(
			/* translators: 1: site name, 2: requested service. */
			__( '[%1$s] New project inquiry: %2$s', 'nexora-technologies' ),
			wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ),
			$service
		);
		$body    = sprintf(
			"New contact form submission\n\nName: %s\nEmail: %s\nCompany: %s\nService: %s\n\nMessage:\n%s",
			$name,
			$email,
			$company_display,
			$service,
			$message
		);
		$headers = array(
			'Content-Type: text/plain; charset=UTF-8',
			sprintf( 'Reply-To: %s <%s>', $name, $email ),
		);

		try {
			wp_mail( $recipient, $subject, $body, $headers );
		} catch ( Throwable $exception ) {
			// The submission is already stored, so notification failure is non-fatal.
			unset( $exception );
		}
	}

	return array(
		'success' => true,
		'code'    => 'success',
		'status'  => 200,
		'message' => sprintf(
			/* translators: %s: sender name. */
			__( 'Thank you, %s. Your message has been received.', 'nexora-technologies' ),
			$name
		),
		'errors'  => array(),
	);
}

/**
 * Handle REST API contact submissions.
 *
 * @param WP_REST_Request $request Request object.
 * @return WP_REST_Response
 */
function nexora_contact_rest_submit( $request ) {
	$data = wp_slash( $request->get_params() );
	$nonce = isset( $data['nx_contact_nonce'] ) && is_string( $data['nx_contact_nonce'] ) ? $data['nx_contact_nonce'] : '';
	$result = nexora_contact_process( $data, $nonce );

	return new WP_REST_Response(
		array(
			'success' => (bool) $result['success'],
			'message' => (string) $result['message'],
			'errors'  => is_array( $result['errors'] ) ? $result['errors'] : array(),
		),
		(int) $result['status']
	);
}

/**
 * Register the contact form REST route.
 */
function nexora_register_contact_route() {
	register_rest_route(
		'nexora/v1',
		'/contact',
		array(
			'methods'             => 'POST',
			'callback'            => 'nexora_contact_rest_submit',
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', 'nexora_register_contact_route' );

/**
 * Redirect after a non-JavaScript contact form submission.
 *
 * @param array $result Processing result.
 */
function nexora_contact_redirect( $result ) {
	$redirect = wp_get_referer();

	if ( ! $redirect ) {
		$redirect = home_url( '/' );
	}

	$redirect = remove_query_arg( array( 'contact_status', 'contact_code' ), $redirect );
	$args     = array(
		'contact_status' => ! empty( $result['success'] ) ? 'success' : 'error',
	);

	if ( empty( $result['success'] ) && ! empty( $result['code'] ) ) {
		$args['contact_code'] = sanitize_key( $result['code'] );
	}

	$redirect = add_query_arg( $args, $redirect );

	wp_safe_redirect( $redirect . '#contact', 303 );
	exit;
}

/**
 * Handle standard WordPress admin-post submissions.
 */
function nexora_contact_handle_post() {
	$nonce = isset( $_POST['nx_contact_nonce'] ) && is_string( $_POST['nx_contact_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nx_contact_nonce'] ) ) : '';
	$result = nexora_contact_process( $_POST, $nonce );

	nexora_contact_redirect( $result );
}
add_action( 'admin_post_nopriv_nexora_contact_submit', 'nexora_contact_handle_post' );
add_action( 'admin_post_nexora_contact_submit', 'nexora_contact_handle_post' );
