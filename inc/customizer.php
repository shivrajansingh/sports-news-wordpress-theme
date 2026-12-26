<?php
/**
 * Customizer settings.
 *
 * @package Sports_News_WordPress_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the Social Links section in the Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
 */
function sports_news_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'sports_news_social',
		array(
			'title'       => esc_html__( 'Social Links', 'sports-news-wordpress-theme' ),
			'description' => esc_html__( 'Enter full URLs for the social profiles you want to show in the header and footer. Empty fields are hidden.', 'sports-news-wordpress-theme' ),
			'priority'    => 90,
		)
	);

	foreach ( sports_news_social_networks() as $key => $network ) {
		$setting_id = 'sports_news_social_' . $key;

		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			$setting_id,
			array(
				'label'   => $network['label'],
				'section' => 'sports_news_social',
				'type'    => 'url',
			)
		);
	}
}
add_action( 'customize_register', 'sports_news_customize_register' );
