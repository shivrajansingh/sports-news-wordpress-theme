<?php
/**
 * Contact page form handler.
 *
 * @package Sports_News_WordPress_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Processes submissions from the Contact Us page template.
 *
 * Sends the message to the site admin email and redirects back to the form
 * with a status query argument (sent, invalid, throttled or error).
 */
function sports_news_handle_contact_form() {
	$redirect_to = isset( $_POST['redirect_to'] ) ? esc_url_raw( wp_unslash( $_POST['redirect_to'] ) ) : '';
	$redirect_to = wp_validate_redirect( $redirect_to, home_url( '/' ) );

	$finish = static function ( $status ) use ( $redirect_to ) {
		$target = add_query_arg( 'contact', $status, $redirect_to ) . '#contact-form';
		wp_safe_redirect( $target );
		exit;
	};

	$nonce = isset( $_POST['sports_news_contact_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['sports_news_contact_nonce'] ) ) : '';

	if ( ! wp_verify_nonce( $nonce, 'sports_news_contact' ) ) {
		$finish( 'invalid' );
	}

	// Honeypot: real visitors never fill this hidden field.
	if ( ! empty( $_POST['website'] ) ) {
		$finish( 'invalid' );
	}

	$name    = isset( $_POST['contact_name'] ) ? sanitize_text_field( wp_unslash( $_POST['contact_name'] ) ) : '';
	$email   = isset( $_POST['contact_email'] ) ? sanitize_email( wp_unslash( $_POST['contact_email'] ) ) : '';
	$phone   = isset( $_POST['contact_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['contact_phone'] ) ) : '';
	$message = isset( $_POST['contact_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['contact_message'] ) ) : '';

	if ( '' === $name || '' === $message || ! is_email( $email ) ) {
		$finish( 'invalid' );
	}

	// Throttle repeat submissions from the same IP address.
	$ip_address = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$throttle   = 'sports_news_contact_' . md5( $ip_address );

	if ( get_transient( $throttle ) ) {
		$finish( 'throttled' );
	}

	set_transient( $throttle, 1, MINUTE_IN_SECONDS );

	$site_name = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	$subject   = sprintf(
		/* translators: 1: site name, 2: sender name. */
		__( '[%1$s] Contact form: %2$s', 'sports-news-wordpress-theme' ),
		$site_name,
		$name
	);

	$lines = array(
		sprintf( '%s: %s', __( 'Name', 'sports-news-wordpress-theme' ), $name ),
		sprintf( '%s: %s', __( 'Email', 'sports-news-wordpress-theme' ), $email ),
	);

	if ( '' !== $phone ) {
		$lines[] = sprintf( '%s: %s', __( 'Phone', 'sports-news-wordpress-theme' ), $phone );
	}

	$lines[] = '';
	$lines[] = $message;

	$headers = array();

	if ( is_email( $email ) ) {
		$headers[] = sprintf( 'Reply-To: %s <%s>', $name, $email );
	}

	$sent = wp_mail( get_option( 'admin_email' ), $subject, implode( "\n", $lines ), $headers );

	$finish( $sent ? 'sent' : 'error' );
}
add_action( 'admin_post_sports_news_contact', 'sports_news_handle_contact_form' );
add_action( 'admin_post_nopriv_sports_news_contact', 'sports_news_handle_contact_form' );
