<?php
/**
 * Template Name: Contact Us
 *
 * @package Sports_News_WordPress_Theme
 */

get_header();

$sports_news_status = isset( $_GET['contact'] ) ? sanitize_key( wp_unslash( $_GET['contact'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$sports_news_notice = '';

if ( 'sent' === $sports_news_status ) {
	$sports_news_notice = array(
		'type'    => 'success',
		'message' => esc_html__( 'Thank you! Your message has been sent and we will get back to you soon.', 'sports-news-wordpress-theme' ),
	);
} elseif ( 'invalid' === $sports_news_status ) {
	$sports_news_notice = array(
		'type'    => 'error',
		'message' => esc_html__( 'Please fill in your name, a valid email address and a message, then try again.', 'sports-news-wordpress-theme' ),
	);
} elseif ( 'throttled' === $sports_news_status ) {
	$sports_news_notice = array(
		'type'    => 'error',
		'message' => esc_html__( 'You have just sent a message. Please wait a minute before sending another one.', 'sports-news-wordpress-theme' ),
	);
} elseif ( 'error' === $sports_news_status ) {
	$sports_news_notice = array(
		'type'    => 'error',
		'message' => esc_html__( 'Your message could not be sent right now. Please try again later.', 'sports-news-wordpress-theme' ),
	);
}
?>
<div class="login-wrapper pt-5 pb-5">
	<div class="container">
		<div class="row shadow rounded bg-white login-center mx-auto w-75">
			<div class="col-lg-4 col-md-4 col-12 p-0">
				<div class="login-left w-100 h-100 rounded-start"></div>
			</div>
			<div class="col-lg-8 col-md-8 col-12 p-0">
				<form id="contact-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" class="bg-white p-lg-5 p-md-3 p-sm-3 loginbox h-100 rounded">
					<h3 class="font-14"><?php esc_html_e( 'Get in touch', 'sports-news-wordpress-theme' ); ?></h3>
					<p class="common-text text-dark"><?php esc_html_e( 'Let us know what you think, tips and story ideas are welcome.', 'sports-news-wordpress-theme' ); ?></p>

					<?php if ( ! empty( $sports_news_notice ) ) : ?>
						<div class="contact-status contact-status--<?php echo esc_attr( $sports_news_notice['type'] ); ?>" role="status">
							<?php echo esc_html( $sports_news_notice['message'] ); ?>
						</div>
					<?php endif; ?>

					<input type="hidden" name="action" value="sports_news_contact">
					<input type="hidden" name="redirect_to" value="<?php echo esc_url( get_permalink() ); ?>">
					<?php wp_nonce_field( 'sports_news_contact', 'sports_news_contact_nonce' ); ?>

					<p class="sports-news-hp" aria-hidden="true">
						<label for="contact-website"><?php esc_html_e( 'Leave this field empty', 'sports-news-wordpress-theme' ); ?></label>
						<input type="text" id="contact-website" name="website" value="" tabindex="-1" autocomplete="off">
					</p>

					<div class="input-field rounded mt-4">
						<input type="text" id="contact-name" name="contact_name" class="form-control w-100 p-3" placeholder=" " required maxlength="120" autocomplete="name">
						<label for="contact-name"><?php esc_html_e( 'Full Name', 'sports-news-wordpress-theme' ); ?></label>
					</div>
					<div class="input-field rounded mt-4">
						<input type="tel" id="contact-phone" name="contact_phone" class="form-control w-100 p-3" placeholder=" " maxlength="40" autocomplete="tel">
						<label for="contact-phone"><?php esc_html_e( 'Phone', 'sports-news-wordpress-theme' ); ?></label>
					</div>
					<div class="input-field rounded mt-4">
						<input type="email" id="contact-email" name="contact_email" class="form-control w-100 p-3" placeholder=" " required maxlength="190" autocomplete="email">
						<label for="contact-email"><?php esc_html_e( 'Email', 'sports-news-wordpress-theme' ); ?></label>
					</div>
					<div class="input-field rounded mt-4">
						<textarea id="contact-message" name="contact_message" class="form-control w-100 p-3" placeholder=" " rows="5" required maxlength="5000"></textarea>
						<label for="contact-message"><?php esc_html_e( 'Your Message', 'sports-news-wordpress-theme' ); ?></label>
					</div>
					<button type="submit" class="form-control w-100 p-3 mt-4 primary-bg text-white text-uppercase"><?php esc_html_e( 'Send', 'sports-news-wordpress-theme' ); ?></button>
				</form>
			</div>
		</div>
	</div>
</div>
<?php
get_footer();
