<?php
/**
 * Static page template.
 *
 * @package Sports_News_WordPress_Theme
 */

get_header();

while ( have_posts() ) :
	the_post();

	$sports_news_caption = sports_news_attachment_caption( get_the_ID() );
	?>
	<section class="article-wrapper pt-lg-5 pb-lg-5 pt-md-4 pb-md-4 pt-sm-3 pb-sm-3 pt-xs-2 pb-xs-2">
		<div class="container">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'article-cls' ); ?>>
				<?php if ( '' !== $sports_news_caption ) : ?>
					<div class="article-tagline mt-2 text-center">
						<?php echo esc_html( $sports_news_caption ); ?>
					</div>
				<?php endif; ?>
				<div class="article-content mt-3">
					<div class="main-title"><h1><?php the_title(); ?></h1></div>
					<div class="common-text mt-5 mb-3">
						<?php
						the_content();

						wp_link_pages(
							array(
								'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'sports-news-wordpress-theme' ),
								'after'  => '</div>',
							)
						);
						?>
					</div>
				</div>
			</article>
		</div>
	</section>
	<?php
endwhile;

get_footer();
