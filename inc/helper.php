<?php
/**
 * Template helper functions.
 *
 * @package Sports_News_WordPress_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Builds a URL to a file inside the theme's assets directory.
 *
 * @param string $path Path relative to the assets directory.
 * @return string
 */
function sports_news_asset( $path ) {
	return get_template_directory_uri() . '/assets/' . ltrim( $path, '/' );
}

/**
 * Whether the current singular post uses the Player Template.
 *
 * @return bool
 */
function sports_news_is_player_template() {
	if ( ! is_singular( 'post' ) ) {
		return false;
	}

	return 'post-template/single-player.php' === get_page_template_slug( get_queried_object_id() );
}

/**
 * Reads a nested value from an array using a slash-delimited path.
 *
 * @param mixed  $array   Source array.
 * @param string $path    Path such as "card3/sig_str_landed".
 * @param mixed  $default Value returned when the path is missing.
 * @return mixed
 */
function sports_news_array_get( $array, $path, $default = '' ) {
	if ( ! is_array( $array ) ) {
		return $default;
	}

	$value = $array;

	foreach ( explode( '/', $path ) as $key ) {
		if ( ! is_array( $value ) || ! isset( $value[ $key ] ) ) {
			return $default;
		}

		$value = $value[ $key ];
	}

	return $value;
}

/**
 * Estimates reading time in minutes (never less than one minute).
 *
 * @param string $content Post content.
 * @return int
 */
function sports_news_calculate_reading_time( $content ) {
	$stripped   = wp_strip_all_tags( (string) $content );
	$word_count = str_word_count( $stripped );

	return max( 1, (int) ceil( $word_count / 200 ) );
}

/**
 * Returns the featured image URL, or the bundled placeholder when none is set.
 *
 * @param int    $post_id Post ID.
 * @param string $size    Image size name.
 * @return string
 */
function sports_news_get_featured_image_url( $post_id, $size = 'large' ) {
	$url = get_the_post_thumbnail_url( $post_id, $size );

	if ( $url ) {
		return $url;
	}

	return sports_news_asset( 'images/no-image.svg' );
}

/**
 * Returns a smaller featured image URL (thumbnail by default), or the placeholder.
 *
 * @param int    $post_id Post ID.
 * @param string $size    Image size name.
 * @return string
 */
function sports_news_get_thumbnail_image_url( $post_id, $size = 'medium' ) {
	$url = get_the_post_thumbnail_url( $post_id, $size );

	if ( $url ) {
		return $url;
	}

	return sports_news_asset( 'images/no-image.svg' );
}

/**
 * Returns the caption (excerpt) of a post's featured image attachment.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function sports_news_attachment_caption( $post_id ) {
	$thumbnail_id = get_post_thumbnail_id( $post_id );

	if ( ! $thumbnail_id ) {
		return '';
	}

	$attachment = get_post( $thumbnail_id );

	if ( ! $attachment || empty( $attachment->post_excerpt ) ) {
		return '';
	}

	return $attachment->post_excerpt;
}

/**
 * Returns random published posts.
 *
 * @param int $count Number of posts to return.
 * @return WP_Post[]
 */
function sports_news_get_random_posts( $count ) {
	$query = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => absint( $count ),
			'orderby'             => 'rand',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);

	if ( empty( $query->posts ) ) {
		return array();
	}

	return $query->posts;
}

/**
 * Formats a post timestamp as a relative "time ago" label.
 *
 * @param int|string $timestamp Unix timestamp (see get_post_timestamp()).
 * @return string
 */
function sports_news_time_ago( $timestamp ) {
	if ( ! is_numeric( $timestamp ) || (int) $timestamp <= 0 ) {
		return '';
	}

	return sprintf(
		/* translators: %s: human-readable time difference, e.g. "2 hours". */
		esc_html__( '%s ago', 'sports-news-wordpress-theme' ),
		human_time_diff( (int) $timestamp, time() )
	);
}

/**
 * Social networks supported in the header and footer.
 *
 * @return array
 */
function sports_news_social_networks() {
	return array(
		'facebook'  => array(
			'label' => esc_html__( 'Facebook URL', 'sports-news-wordpress-theme' ),
			'icon'  => 'fa-brands fa-facebook-f',
			'class' => 'footer-fb-bg',
		),
		'twitter'   => array(
			'label' => esc_html__( 'Twitter / X URL', 'sports-news-wordpress-theme' ),
			'icon'  => 'fa-brands fa-twitter',
			'class' => 'footer-twitter-bg',
		),
		'instagram' => array(
			'label' => esc_html__( 'Instagram URL', 'sports-news-wordpress-theme' ),
			'icon'  => 'fa-brands fa-instagram',
			'class' => 'footer-instagram-bg',
		),
		'youtube'   => array(
			'label' => esc_html__( 'YouTube URL', 'sports-news-wordpress-theme' ),
			'icon'  => 'fa-brands fa-youtube',
			'class' => 'footer-youtube-bg',
		),
	);
}

/**
 * Returns the social links configured in the Customizer.
 *
 * @return array
 */
function sports_news_social_links() {
	$links = array();

	foreach ( sports_news_social_networks() as $key => $network ) {
		$url = get_theme_mod( 'sports_news_social_' . $key, '' );

		if ( ! empty( $url ) ) {
			$network['url'] = $url;
			$links[ $key ]  = $network;
		}
	}

	return $links;
}

/**
 * Renders the archive/loop pagination for a custom query.
 *
 * @param WP_Query $query Custom query.
 * @param int      $paged Current page number.
 */
function sports_news_pagination( $query, $paged = 0 ) {
	$links = paginate_links(
		array(
			'total'     => (int) $query->max_num_pages,
			'current'   => $paged ? (int) $paged : 1,
			'prev_text' => '&laquo; ' . esc_html__( 'Prev', 'sports-news-wordpress-theme' ),
			'next_text' => esc_html__( 'Next', 'sports-news-wordpress-theme' ) . ' &raquo;',
		)
	);

	if ( $links ) {
		echo '<div class="pagination">' . wp_kses_post( $links ) . '</div>';
	}
}

/**
 * Renders the "Trending News" sidebar column shared by the homepage, archives and single posts.
 *
 * @param int $count Number of random posts to show.
 */
function sports_news_trending_sidebar( $count = 16 ) {
	$sidebar_posts = sports_news_get_random_posts( $count );
	?>
	<div class="col-lg-4 col-md-4 col-12">
		<div class="blog-title text-dark inter-font mb-4 font-600 trending-bg"><?php esc_html_e( 'Trending News', 'sports-news-wordpress-theme' ); ?></div>
		<?php foreach ( $sidebar_posts as $sidebar_post ) : ?>
			<?php $sidebar_title = get_the_title( $sidebar_post ); ?>
			<div class="blog-wrapper-new d-block position-relative text-white">
				<a href="<?php echo esc_url( get_permalink( $sidebar_post ) ); ?>" class="blog-group-img blog-overlay-bg" tabindex="-1" aria-hidden="true">
					<figure>
						<img src="<?php echo esc_url( sports_news_get_thumbnail_image_url( $sidebar_post->ID, 'large' ) ); ?>" alt="" loading="lazy" class="w-100 h-100">
					</figure>
				</a>
				<div class="blog-content-new p-lg-3 p-sm-3">
					<div class="blog-title text-white inter-font text-2-line mb-lg-2">
						<a href="<?php echo esc_url( get_permalink( $sidebar_post ) ); ?>" class="text-white anchor-link text-decoration-none">
							<?php echo esc_html( $sidebar_title ); ?>
						</a>
					</div>
				</div>
			</div>
		<?php endforeach; ?>

		<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
			<div class="sports-news-sidebar-widgets mt-4">
				<?php dynamic_sidebar( 'sidebar-1' ); ?>
			</div>
		<?php endif; ?>
	</div>
	<?php
}
