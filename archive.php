<?php
/**
 * Archive template (categories, tags, dates, authors and other archives).
 *
 * @package Sports_News_WordPress_Theme
 */

get_header();
?>
<?php if ( is_category() ) : ?>
	<?php $sports_news_carousel_posts = sports_news_get_random_posts( 5 ); ?>
	<?php if ( ! empty( $sports_news_carousel_posts ) ) : ?>
	<section class="blog-two pt-5 pb-5">
		<div class="container">
			<div class="owl-carousel owl-theme owl-carousel-category">
				<?php foreach ( $sports_news_carousel_posts as $sports_news_carousel_post ) : ?>
					<div class="item">
						<div class="blog-wrapper position-relative rounded mb-2">
							<a href="<?php echo esc_url( get_permalink( $sports_news_carousel_post ) ); ?>" class="anchor-link text-decoration-none">
								<div class="blog-img-wrapper article-img">
									<img src="<?php echo esc_url( sports_news_get_featured_image_url( $sports_news_carousel_post->ID, 'large' ) ); ?>" alt="" loading="lazy" class="w-100 h-100 object-cover">
								</div>
								<div class="blog-content-wrapper p-lg-3 p-sm-3 w-100">
									<div class="blog-title text-uppercase text-white text-3-line mb-lg-2">
										<?php echo esc_html( get_the_title( $sports_news_carousel_post ) ); ?>
									</div>
									<div class="common-text text-white text-4-line text-sm-2-line">
										<?php echo esc_html( wp_trim_words( get_the_excerpt( $sports_news_carousel_post ), 24 ) ); ?>
									</div>
									<div class="read-mints mt-3">
										<i class="fa-regular fa-clock light-grey" aria-hidden="true"></i>
										<span class="ms-2 text-white"><?php echo esc_html( sports_news_time_ago( get_post_timestamp( $sports_news_carousel_post ) ) ); ?></span>
										<span class="float-right text-white"><?php echo esc_html( get_the_author_meta( 'display_name', (int) $sports_news_carousel_post->post_author ) ); ?></span>
									</div>
								</div>
							</a>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>
<?php endif; ?>

<section class="category-wrapper pt-2 pb-5">
	<div class="container">
		<h1 class="screen-reader-text"><?php echo wp_kses_post( get_the_archive_title() ); ?></h1>
		<div class="row" id="category-list-item">
			<div class="col-lg-8 col-md-8 col-12" id="myList">
				<?php if ( have_posts() ) : ?>
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<div class="row mb-5">
							<div class="col-lg-5 col-md-6 col-12">
								<div class="category-image mt-sm-2 mt-xs-1 hover-effect">
									<a href="<?php the_permalink(); ?>" class="anchor-link text-decoration-none" tabindex="-1" aria-hidden="true">
										<img src="<?php echo esc_url( sports_news_get_featured_image_url( get_the_ID(), 'large' ) ); ?>" alt="" loading="lazy" class="w-100 h-100">
									</a>
								</div>
							</div>
							<div class="col-lg-7 col-md-6 col-12">
								<div class="main-title text-3-line">
									<a href="<?php the_permalink(); ?>" class="anchor-link text-decoration-none text-white"><?php the_title(); ?></a>
								</div>
								<div class="category-content pt-2">
									<div class="common-text text-4-line">
										<?php the_excerpt(); ?>
									</div>
									<div class="read-mints mt-3">
										<i class="fa-regular fa-clock light-white" aria-hidden="true"></i>
										<span class="ms-2"><?php echo esc_html( sports_news_time_ago( get_post_timestamp() ) ); ?></span>
										<span class="float-right"><?php echo esc_html( get_the_author() ); ?></span>
									</div>
								</div>
							</div>
						</div>
						<?php
					endwhile;
					?>
					<div class="pagination">
						<?php echo wp_kses_post( paginate_links() ); ?>
					</div>
				<?php else : ?>
					<p class="sports-news-empty"><?php esc_html_e( 'Sorry, no posts found.', 'sports-news-wordpress-theme' ); ?></p>
				<?php endif; ?>
			</div>

			<?php sports_news_trending_sidebar( 20 ); ?>
		</div>
	</div>
</section>

<?php
get_footer();
