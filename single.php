<?php
/**
 * Single post template.
 *
 * @package Sports_News_WordPress_Theme
 */

get_header();

while ( have_posts() ) :
	the_post();

	$sports_news_caption      = sports_news_attachment_caption( get_the_ID() );
	$sports_news_current_id   = get_the_ID();
	?>
	<section class="article-wrapper pt-lg-5 pt-md-4 pt-sm-3 pt-xs-2">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 col-md-8 col-12">
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'article-cls' ); ?>>
						<div class="col-lg-8 col-md-8 col-12 mx-auto">
							<div class="article-img w-100 hover-effect">
								<img src="<?php echo esc_url( sports_news_get_featured_image_url( get_the_ID(), 'large' ) ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" class="w-100 h-100 object-cover">
							</div>
						</div>
						<?php if ( '' !== $sports_news_caption ) : ?>
							<div class="article-tagline mt-2 text-center">
								<?php echo esc_html( $sports_news_caption ); ?>
							</div>
						<?php endif; ?>
						<div class="article-content mt-3">
							<div class="main-title"><h1><?php the_title(); ?></h1></div>
							<div class="extra-info">
								<div class="read-mints mt-3">
									<i class="fa-regular fa-clock light-grey" aria-hidden="true"></i>
									<span class="ms-2 text-white"><?php echo esc_html( sports_news_time_ago( get_post_timestamp() ) ); ?></span>
									<span class="float-right text-white">
										<?php
										printf(
											/* translators: %s: post author display name. */
											esc_html__( 'By %s', 'sports-news-wordpress-theme' ),
											esc_html( get_the_author() )
										);
										?>
									</span>
								</div>
							</div>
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
						<?php
						if ( comments_open() || get_comments_number() ) {
							comments_template();
						}
						?>
					</article>
				</div>

				<?php sports_news_trending_sidebar( 7 ); ?>
			</div>
		</div>
	</section>

	<section class="recommendations-wrapper">
		<div class="container">
			<div class="headings-wrapper mb-5 text-center">
				<div class="x-large-title mb-2"><?php esc_html_e( 'More Recommendations', 'sports-news-wordpress-theme' ); ?></div>
				<div class="title-tag-para"><?php esc_html_e( 'Unlock a World of Endless Discoveries: Your Personalized Recommendation Engine', 'sports-news-wordpress-theme' ); ?></div>
			</div>
			<div class="row">
				<?php
				$sports_news_recommended = new WP_Query(
					array(
						'post_type'           => 'post',
						'post_status'         => 'publish',
						'posts_per_page'      => 6,
						'post__not_in'        => array( $sports_news_current_id ),
						'orderby'             => 'rand',
						'ignore_sticky_posts' => true,
						'no_found_rows'       => true,
					)
				);

				if ( $sports_news_recommended->have_posts() ) :
					while ( $sports_news_recommended->have_posts() ) :
						$sports_news_recommended->the_post();
						?>
						<div class="col-lg-6 col-md-6 col-12">
							<div class="article-wrapper recom-sec position-relative rounded mb-5">
								<div class="article-img-wrapper article-img hover-effect">
									<img src="<?php echo esc_url( sports_news_get_featured_image_url( get_the_ID(), 'large' ) ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" class="w-100 h-100 object-cover">
								</div>
								<div class="article-content-wrapper mt-3">
									<div class="main-title text-3-line mb-lg-2">
										<a class="anchor-link text-decoration-none text-white" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
									</div>
									<div class="common-text text-4-line text-sm-2-line mt-2"><?php the_excerpt(); ?></div>
									<div class="read-mints mt-3">
										<i class="fa-regular fa-clock light-black" aria-hidden="true"></i>
										<span class="ms-2"><?php echo esc_html( sports_news_time_ago( get_post_timestamp() ) ); ?></span>
										<span class="float-right"><?php echo esc_html( get_the_author() ); ?></span>
									</div>
									<div class="readmore-btn slide_bottom_alt text-center mt-4 rounded">
										<a href="<?php the_permalink(); ?>" class="text-decoration-none text-white d-block"><?php esc_html_e( 'READ MORE', 'sports-news-wordpress-theme' ); ?></a>
									</div>
								</div>
							</div>
						</div>
						<?php
					endwhile;
					wp_reset_postdata();
				endif;
				?>
			</div>
		</div>
	</section>

	<section class="recommendations-wrapper">
		<div class="container">
			<div class="headings-wrapper mb-5 text-center">
				<div class="x-large-title mb-2"><?php esc_html_e( 'Stories Going Viral', 'sports-news-wordpress-theme' ); ?></div>
				<div class="title-tag-para"><?php esc_html_e( 'Unleashing the Power of Stories', 'sports-news-wordpress-theme' ); ?></div>
			</div>
			<div class="row">
				<?php
				$sports_news_viral = new WP_Query(
					array(
						'post_type'           => 'post',
						'post_status'         => 'publish',
						'posts_per_page'      => 6,
						'post__not_in'        => array( $sports_news_current_id ),
						'orderby'             => 'rand',
						'ignore_sticky_posts' => true,
						'no_found_rows'       => true,
					)
				);

				if ( $sports_news_viral->have_posts() ) :
					while ( $sports_news_viral->have_posts() ) :
						$sports_news_viral->the_post();
						?>
						<div class="col-lg-6 col-md-6 col-12">
							<div class="article-wrapper recom-sec position-relative rounded mb-5">
								<div class="article-img-wrapper article-img hover-effect">
									<img src="<?php echo esc_url( sports_news_get_featured_image_url( get_the_ID(), 'large' ) ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" class="w-100 h-100 object-cover">
								</div>
								<div class="article-content-wrapper mt-3">
									<div class="main-title text-3-line mb-lg-2">
										<a class="anchor-link text-decoration-none text-white" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
									</div>
									<div class="common-text text-4-line text-sm-2-line mt-2"><?php the_excerpt(); ?></div>
									<div class="read-mints mt-3">
										<i class="fa-regular fa-clock light-black" aria-hidden="true"></i>
										<span class="ms-2"><?php echo esc_html( sports_news_time_ago( get_post_timestamp() ) ); ?></span>
										<span class="float-right"><?php echo esc_html( get_the_author() ); ?></span>
									</div>
									<div class="readmore-btn slide_bottom_alt text-center mt-4 rounded">
										<a href="<?php the_permalink(); ?>" class="text-decoration-none text-white d-block"><?php esc_html_e( 'READ MORE', 'sports-news-wordpress-theme' ); ?></a>
									</div>
								</div>
							</div>
						</div>
						<?php
					endwhile;
					wp_reset_postdata();
				endif;
				?>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_footer();
