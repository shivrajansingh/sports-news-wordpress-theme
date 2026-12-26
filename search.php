<?php
/**
 * Search results template.
 *
 * @package Sports_News_WordPress_Theme
 */

get_header();
?>
<section class="category-wrapper pt-2 pb-5">
	<div class="container">
		<div id="post-container" class="text-white">
			<h1 class="text-white">
				<?php
				printf(
					/* translators: %s: search query. */
					esc_html__( 'Search Results for: "%s"', 'sports-news-wordpress-theme' ),
					esc_html( get_search_query( false ) )
				);
				?>
			</h1>

			<?php get_search_form(); ?>

			<?php if ( have_posts() ) : ?>
				<ul id="myList" class="p-0">
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<li class="mb-lg-5 mb-sm-2 mb-xs-1">
							<div class="row">
								<div class="col-lg-4 col-md-4 col-12">
									<div class="category-title pt-lg-5 pt-md-3 pt-sm-3 pt-xs-1">
										<div class="main-title text-3-line">
											<a href="<?php the_permalink(); ?>" class="anchor-link text-decoration-none text-white"><?php the_title(); ?></a>
										</div>
										<div class="read-mints mt-3">
											<i class="fa-regular fa-clock light-black" aria-hidden="true"></i>
											<span class="ms-2"><?php echo esc_html( sports_news_time_ago( get_post_timestamp() ) ); ?></span>
										</div>
									</div>
								</div>
								<div class="col-lg-4 col-md-4 col-12">
									<div class="category-content pt-lg-5 pt-md-3 pt-sm-3 pt-xs-1">
										<div class="common-text text-4-line">
											<?php the_excerpt(); ?>
										</div>
										<div class="authorname d-flex justify-content-end mt-4 text-white"><?php echo esc_html( get_the_author() ); ?></div>
									</div>
								</div>
								<div class="col-lg-4 col-md-4 col-12">
									<div class="category-image mt-sm-2 mt-xs-1 hover-effect">
										<a href="<?php the_permalink(); ?>" class="anchor-link text-decoration-none" tabindex="-1" aria-hidden="true">
											<img src="<?php echo esc_url( sports_news_get_featured_image_url( get_the_ID(), 'large' ) ); ?>" alt="" loading="lazy" class="w-100 h-100 object-cover">
										</a>
									</div>
								</div>
							</div>
						</li>
						<?php
					endwhile;
					?>
				</ul>
				<div class="pagination">
					<?php echo wp_kses_post( paginate_links() ); ?>
				</div>
			<?php else : ?>
				<p class="sports-news-empty"><?php esc_html_e( 'Sorry, no posts matched your search. Try a different keyword.', 'sports-news-wordpress-theme' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php
get_footer();
