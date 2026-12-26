<?php
/**
 * Main index template (homepage and default fallback).
 *
 * @package Sports_News_WordPress_Theme
 */

get_header();

$sports_news_hero_count = 0;
?>
<section class="home-group-sec pb-lg-4 pb-md-4 pb-sm-3 pb-xs-3">
	<div class="container">
		<div class="home-page__top d-lg-flex" id="myList">
			<?php
			$sports_news_hero_query = new WP_Query(
				array(
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'posts_per_page'      => 5,
					'ignore_sticky_posts' => true,
					'no_found_rows'       => true,
				)
			);

			$sports_news_hero_count = (int) $sports_news_hero_query->post_count;

			if ( $sports_news_hero_query->have_posts() ) :
				while ( $sports_news_hero_query->have_posts() ) :
					$sports_news_hero_query->the_post();
					?>
					<div class="blog-wrapper-new d-block position-relative text-white">
						<a href="<?php the_permalink(); ?>" class="blog-group-img" tabindex="-1" aria-hidden="true">
							<figure>
								<img src="<?php echo esc_url( sports_news_get_thumbnail_image_url( get_the_ID(), 'medium_large' ) ); ?>" alt="" loading="lazy" class="w-100">
							</figure>
						</a>
						<div class="blog-content-new p-lg-3 p-sm-3">
							<div class="blog-title text-white inter-font font-24 line-height-28 text-2-line mb-lg-2">
								<a href="<?php the_permalink(); ?>" class="text-white anchor-link text-decoration-none"><?php the_title(); ?></a>
							</div>
							<div class="read-mints mt-3">
								<span class="text-white"><?php echo esc_html( get_the_author() ); ?></span>
								<span class="ms-2 text-white float-right">
									<i class="fa-regular fa-clock light-grey me-1" aria-hidden="true"></i> <?php echo esc_html( sports_news_time_ago( get_post_timestamp() ) ); ?>
								</span>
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

<section class="category-wrapper pt-2 pb-5 trending-news">
	<div class="container">
		<div class="row" id="category-list-item">
			<div class="col-lg-8 col-md-8 col-12" id="postList">
				<?php
				$sports_news_paged   = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
				$sports_news_per_page = 20;
				$sports_news_offset   = ( $sports_news_paged - 1 ) * $sports_news_per_page + 5;

				$sports_news_main_query = new WP_Query(
					array(
						'post_type'           => 'post',
						'post_status'         => 'publish',
						'posts_per_page'      => $sports_news_per_page,
						'offset'              => $sports_news_offset,
						'ignore_sticky_posts' => true,
					)
				);

				if ( $sports_news_main_query->have_posts() ) :
					while ( $sports_news_main_query->have_posts() ) :
						$sports_news_main_query->the_post();
						?>
						<div class="row mb-2">
							<div class="col-lg-5 col-md-5 col-4">
								<div class="category-image mt-sm-2 mt-xs-1 hover-effect">
									<a href="<?php the_permalink(); ?>" class="anchor-link text-decoration-none" tabindex="-1" aria-hidden="true">
										<img src="<?php echo esc_url( sports_news_get_thumbnail_image_url( get_the_ID(), 'medium' ) ); ?>" alt="" loading="lazy" class="w-100 h-100">
									</a>
								</div>
							</div>
							<div class="col-lg-7 col-md-7 col-8 mt-2 trending-new-content">
								<div class="main-title text-3-line font-20 line-height-22">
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

					sports_news_pagination( $sports_news_main_query, $sports_news_paged );
					wp_reset_postdata();
				elseif ( 0 === $sports_news_hero_count ) :
					?>
					<p class="sports-news-empty"><?php esc_html_e( 'No posts found.', 'sports-news-wordpress-theme' ); ?></p>
					<?php
				endif;
				?>
			</div>

			<?php sports_news_trending_sidebar( 16 ); ?>
		</div>
	</div>
</section>

<?php
get_footer();
