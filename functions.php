<?php
/**
 * Sports News WordPress Theme functions and definitions.
 *
 * @package Sports_News_WordPress_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'SPORTS_NEWS_VERSION' ) ) {
	define( 'SPORTS_NEWS_VERSION', '2.0.0' );
}

require_once get_template_directory() . '/inc/helper.php';
require_once get_template_directory() . '/inc/class-sports-news-bootstrap-navwalker.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/contact-form.php';

/**
 * Returns a cache-busting version string for a theme asset.
 *
 * @param string $relative_path Asset path relative to the theme root.
 * @return string
 */
function sports_news_asset_version( $relative_path ) {
	$file = get_template_directory() . '/' . ltrim( $relative_path, '/' );

	if ( file_exists( $file ) ) {
		return (string) filemtime( $file );
	}

	return SPORTS_NEWS_VERSION;
}

/**
 * Enqueue front-end stylesheets.
 */
function sports_news_enqueue_styles() {
	$theme_uri = get_template_directory_uri();

	wp_enqueue_style( 'sports-news-bootstrap', $theme_uri . '/assets/css/bootstrap.min.css', array(), '5.0.2' );
	wp_enqueue_style( 'sports-news-font-awesome', $theme_uri . '/assets/css/all.min.css', array(), '6.4.0' );
	wp_enqueue_style( 'sports-news-owl-carousel', $theme_uri . '/assets/css/owl.carousel.min.css', array(), '2.3.4' );
	wp_enqueue_style( 'sports-news-owl-theme', $theme_uri . '/assets/css/owl.theme.default.min.css', array( 'sports-news-owl-carousel' ), '2.3.4' );
	wp_enqueue_style( 'sports-news-main', $theme_uri . '/assets/css/style.css', array( 'sports-news-bootstrap', 'sports-news-font-awesome' ), sports_news_asset_version( 'assets/css/style.css' ) );
	wp_enqueue_style( 'sports-news-responsive', $theme_uri . '/assets/css/responsive.css', array( 'sports-news-main' ), sports_news_asset_version( 'assets/css/responsive.css' ) );
	wp_enqueue_style( 'sports-news-style', get_stylesheet_uri(), array( 'sports-news-main' ), sports_news_asset_version( 'style.css' ) );

	if ( sports_news_is_player_template() ) {
		wp_enqueue_style( 'sports-news-player', $theme_uri . '/assets/css/player.css', array( 'sports-news-main' ), sports_news_asset_version( 'assets/css/player.css' ) );
	}
}
add_action( 'wp_enqueue_scripts', 'sports_news_enqueue_styles' );

/**
 * Enqueue front-end scripts.
 */
function sports_news_enqueue_scripts() {
	$theme_uri = get_template_directory_uri();

	wp_enqueue_script( 'sports-news-bootstrap', $theme_uri . '/assets/js/bootstrap.min.js', array(), '5.0.2', true );
	wp_enqueue_script( 'sports-news-owl-carousel', $theme_uri . '/assets/js/owl.carousel.js', array( 'jquery' ), '2.3.4', true );
	wp_enqueue_script( 'sports-news-custom', $theme_uri . '/assets/js/custom.js', array( 'jquery', 'sports-news-owl-carousel' ), sports_news_asset_version( 'assets/js/custom.js' ), true );

	if ( sports_news_is_player_template() ) {
		// Loaded in the head so the profile template can draw its charts inline.
		wp_enqueue_script( 'sports-news-chartjs', $theme_uri . '/assets/js/chart.umd.min.js', array(), '4.4.7', false );
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'sports_news_enqueue_scripts' );

/**
 * Theme setup.
 */
function sports_news_setup() {
	load_theme_textdomain( 'sports-news-wordpress-theme', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 100,
			'width'       => 300,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_image_size( 'sports-news-card', 600, 400, true );

	register_nav_menus(
		array(
			'primary-menu' => esc_html__( 'Primary Menu', 'sports-news-wordpress-theme' ),
			'footer-menu'  => esc_html__( 'Footer Menu', 'sports-news-wordpress-theme' ),
			'legal-menu'   => esc_html__( 'Legal / Bottom Footer Menu', 'sports-news-wordpress-theme' ),
		)
	);

	if ( ! isset( $GLOBALS['content_width'] ) ) {
		$GLOBALS['content_width'] = 1200;
	}
}
add_action( 'after_setup_theme', 'sports_news_setup' );

/**
 * Customize the excerpt length.
 *
 * @param int $length The number of words in the excerpt.
 * @return int
 */
function sports_news_excerpt_length( $length ) {
	return 20;
}
add_filter( 'excerpt_length', 'sports_news_excerpt_length' );

/**
 * Customize the excerpt "read more" link.
 *
 * @return string
 */
function sports_news_excerpt_more() {
	return '&hellip; <a class="read-more" href="' . esc_url( get_permalink() ) . '">' . esc_html__( 'Read More', 'sports-news-wordpress-theme' ) . '</a>';
}
add_filter( 'excerpt_more', 'sports_news_excerpt_more' );

/**
 * Use the site tagline as the front-page title when Yoast SEO is active.
 *
 * @param string $title SEO title.
 * @return string
 */
function sports_news_yoast_title( $title ) {
	if ( is_front_page() ) {
		$title = get_bloginfo( 'name' ) . ' - ' . get_bloginfo( 'description' );
	}

	return $title;
}
add_filter( 'wpseo_title', 'sports_news_yoast_title' );

/**
 * Use the site tagline as the front-page meta description when Yoast SEO is active.
 *
 * @param string $description SEO description.
 * @return string
 */
function sports_news_yoast_metadesc( $description ) {
	if ( is_front_page() ) {
		$description = get_bloginfo( 'description' );
	}

	return $description;
}
add_filter( 'wpseo_metadesc', 'sports_news_yoast_metadesc' );

/**
 * Register widget areas.
 */
function sports_news_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Main Sidebar', 'sports-news-wordpress-theme' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Widgets shown in the right-hand column below Trending News on the homepage, archives and single posts.', 'sports-news-wordpress-theme' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'sports_news_widgets_init' );
