<?php
/**
 * Primary navigation bar with search and social links.
 *
 * @package Sports_News_WordPress_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sports_news_social_links = sports_news_social_links();
?>
<nav class="navbar navbar-expand-lg navbar-dark primary-bg custom-navbar" aria-label="<?php esc_attr_e( 'Primary navigation', 'sports-news-wordpress-theme' ); ?>">
	<div class="container">
		<?php if ( has_custom_logo() ) : ?>
			<?php the_custom_logo(); ?>
		<?php else : ?>
			<a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<img src="<?php echo esc_url( sports_news_asset( 'images/Logo.svg' ) ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="132" height="44">
			</a>
		<?php endif; ?>

		<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle navigation', 'sports-news-wordpress-theme' ); ?>">
			<span class="navbar-toggler-icon"></span>
		</button>

		<div class="collapse navbar-collapse" id="navbarSupportedContent">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary-menu',
					'container'      => false,
					'menu_class'     => 'navbar-nav mx-auto mb-2 mb-lg-0 mt-sm-3 mt-lg-0',
					'walker'         => new Sports_News_Bootstrap_Navwalker(),
					'fallback_cb'    => 'sports_news_primary_menu_fallback',
					'depth'          => 2,
				)
			);
			?>

			<ul class="navbar-nav mb-2 mb-lg-0 d-lg-flex justify-content-lg-center align-items-lg-center justify-content-md-start align-items-md-start justify-content-sm-start align-items-sm-start social-nav d-xs-block">
				<li class="nav-item me-2 d-flex align-items-center d-sm-flex mb-xs-1 mb-sm-1 mb-md-1 mb-lg-0">
					<form class="navbar-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
						<label class="screen-reader-text" for="sports-news-nav-search"><?php esc_html_e( 'Search for:', 'sports-news-wordpress-theme' ); ?></label>
						<input type="text" id="sports-news-nav-search" name="s" value="<?php echo esc_attr( get_search_query( false ) ); ?>" placeholder="<?php esc_attr_e( 'Search', 'sports-news-wordpress-theme' ); ?>">
						<button type="submit" class="screen-reader-text"><?php esc_html_e( 'Search', 'sports-news-wordpress-theme' ); ?></button>
					</form>
				</li>

				<?php foreach ( $sports_news_social_links as $sports_news_network ) : ?>
					<li class="nav-item social-bg me-2 rounded-circle mb-xs-1 mb-sm-1 mb-md-1 mb-lg-0">
						<a class="nav-link text-white p-0 text-center" href="<?php echo esc_url( $sports_news_network['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: social network name. */ __( 'Follow us on %s', 'sports-news-wordpress-theme' ), wp_strip_all_tags( $sports_news_network['label'] ) ) ); ?>">
							<i class="<?php echo esc_attr( $sports_news_network['icon'] ); ?>" aria-hidden="true"></i>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</nav>
