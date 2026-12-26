<?php
/**
 * Theme footer.
 *
 * @package Sports_News_WordPress_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sports_news_social_links = sports_news_social_links();
$sports_news_has_newsletter = shortcode_exists( 'newsletter_form' );
?>
<?php if ( $sports_news_has_newsletter ) : ?>
<section class="subsc-sec pt-5 pb-5">
	<div class="container">
		<div class="col-lg-6 col-md-6 col-12 mx-auto">
			<div class="common-text text-white text-center"><?php esc_html_e( 'Join Our Exclusive Newsletter and Stay in the Loop!', 'sports-news-wordpress-theme' ); ?></div>
			<?php echo do_shortcode( '[newsletter_form form="1"]' ); ?>
		</div>
	</div>
</section>
<?php endif; ?>

<footer class="pt-5 pb-5 footercls">
	<div class="container">
		<div class="col-lg-6 col-md-6 col-12 mx-auto">
			<div class="footer-site-logo text-center">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
						<img src="<?php echo esc_url( sports_news_asset( 'images/Logo.svg' ) ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="132" height="44">
					</a>
				<?php endif; ?>
			</div>
			<?php
			if ( has_nav_menu( 'footer-menu' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'footer-menu',
						'container'      => false,
						'menu_class'     => 'p-0 mt-4 footer-menu text-center mb-0',
						'fallback_cb'    => false,
						'depth'          => 1,
					)
				);
			}
			?>
		</div>
		<p class="text-white text-center font-size-12">
			<?php
			printf(
				/* translators: 1: current year, 2: site name. */
				esc_html__( 'Copyright © %1$s %2$s. All rights reserved.', 'sports-news-wordpress-theme' ),
				esc_html( wp_date( 'Y' ) ),
				esc_html( get_bloginfo( 'name' ) )
			);
			?>
		</p>
	</div>
</footer>

<section class="bottom-footer p-3">
	<div class="container">
		<?php if ( has_nav_menu( 'legal-menu' ) ) : ?>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'legal-menu',
					'container'      => false,
					'menu_class'     => 'd-flex align-items-center justify-content-between mb-0 p-0 w-100',
					'fallback_cb'    => false,
					'depth'          => 1,
				)
			);
			?>
		<?php elseif ( get_privacy_policy_url() ) : ?>
			<ul class="d-flex align-items-center mb-0 p-0">
				<li class="text-center w-100">
					<a href="<?php echo esc_url( get_privacy_policy_url() ); ?>"><?php esc_html_e( 'Privacy Policy', 'sports-news-wordpress-theme' ); ?></a>
				</li>
			</ul>
		<?php endif; ?>

		<?php if ( ! empty( $sports_news_social_links ) ) : ?>
			<ul class="p-0 mb-0 footer-social">
				<?php foreach ( $sports_news_social_links as $sports_news_network ) : ?>
					<li class="<?php echo esc_attr( $sports_news_network['class'] ); ?>">
						<a href="<?php echo esc_url( $sports_news_network['url'] ); ?>" class="text-white" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: social network name. */ __( 'Follow us on %s', 'sports-news-wordpress-theme' ), wp_strip_all_tags( $sports_news_network['label'] ) ) ); ?>">
							<i class="<?php echo esc_attr( $sports_news_network['icon'] ); ?>" aria-hidden="true"></i>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>

<?php wp_footer(); ?>
</body>
</html>
