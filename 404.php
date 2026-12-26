<?php
/**
 * 404 (not found) template.
 *
 * @package Sports_News_WordPress_Theme
 */

get_header();
?>
<section class="article-wrapper pt-lg-5 pb-lg-5 pt-md-4 pb-md-4 pt-sm-3 pb-sm-3 pt-xs-2 pb-xs-2">
	<div class="container">
		<div class="article-cls text-center text-white">
			<div class="x-large-title mb-2">404</div>
			<h1 class="main-title mb-3"><?php esc_html_e( 'Page Not Found', 'sports-news-wordpress-theme' ); ?></h1>
			<p class="common-text mb-4">
				<?php esc_html_e( 'The story you are looking for has moved, been removed, or never existed. Try searching for it or head back to the homepage.', 'sports-news-wordpress-theme' ); ?>
			</p>
			<div class="mx-auto mb-4" style="max-width: 420px;">
				<?php get_search_form(); ?>
			</div>
			<a class="readmore-btn slide_bottom_alt d-inline-block text-decoration-none text-white px-4 py-2 rounded" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php esc_html_e( 'Back to Home', 'sports-news-wordpress-theme' ); ?>
			</a>
		</div>
	</div>
</section>
<?php
get_footer();
