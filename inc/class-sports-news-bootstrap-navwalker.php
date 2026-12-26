<?php
/**
 * Bootstrap 5 navigation walker for the primary menu.
 *
 * @package Sports_News_WordPress_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Sports_News_Bootstrap_Navwalker' ) ) :

	/**
	 * Renders nav menu items with Bootstrap 5 navbar and dropdown classes.
	 */
	class Sports_News_Bootstrap_Navwalker extends Walker_Nav_Menu {

		/**
		 * Starts a sub-menu (dropdown) list.
		 *
		 * @param string   $output Used to append additional content.
		 * @param int      $depth  Depth of menu item.
		 * @param stdClass $args   An object of wp_nav_menu() arguments.
		 */
		public function start_lvl( &$output, $depth = 0, $args = null ) {
			$indent  = str_repeat( "\t", $depth );
			$output .= "\n{$indent}<ul class=\"dropdown-menu primary-bg\">\n";
		}

		/**
		 * Ends a sub-menu list.
		 *
		 * @param string   $output Used to append additional content.
		 * @param int      $depth  Depth of menu item.
		 * @param stdClass $args   An object of wp_nav_menu() arguments.
		 */
		public function end_lvl( &$output, $depth = 0, $args = null ) {
			$indent  = str_repeat( "\t", $depth );
			$output .= "{$indent}</ul>\n";
		}

		/**
		 * Starts the element output.
		 *
		 * @param string   $output            Used to append additional content.
		 * @param WP_Post  $data_object       Menu item data object.
		 * @param int      $depth             Depth of menu item.
		 * @param stdClass $args              An object of wp_nav_menu() arguments.
		 * @param int      $current_object_id Current item ID.
		 */
		public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
			$item  = $data_object;
			$depth = (int) $depth;

			$classes = empty( $item->classes ) ? array() : (array) $item->classes;

			$is_current = (bool) array_intersect(
				$classes,
				array(
					'current-menu-item',
					'current-menu-ancestor',
					'current-menu-parent',
					'current_page_item',
					'current_page_parent',
				)
			);

			$has_children = in_array( 'menu-item-has-children', $classes, true );
			$url          = ! empty( $item->url ) ? $item->url : '#';

			$title = apply_filters( 'the_title', $item->title, $item->ID );
			$title = apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth );

			$attributes = array(
				'href' => $url,
			);

			if ( 0 === $depth ) {
				$li_class   = 'nav-item';
				$link_class = 'nav-link text-white';

				if ( $has_children ) {
					$li_class                    .= ' dropdown';
					$link_class                  .= ' dropdown-toggle';
					$attributes['role']           = 'button';
					$attributes['data-bs-toggle'] = 'dropdown';
					$attributes['aria-expanded']  = 'false';
				}
			} else {
				$li_class   = '';
				$link_class = 'dropdown-item submenu-dropdown-item';
			}

			if ( $is_current ) {
				$li_class                   .= ' current-menu-item';
				$link_class                 .= ' active';
				$attributes['aria-current']  = 'page';
			}

			$attributes['class'] = trim( $link_class );

			$attribute_html = '';
			foreach ( $attributes as $name => $value ) {
				$attribute_html .= ' ' . $name . '="' . esc_attr( $value ) . '"';
			}

			$output .= '<li' . ( $li_class ? ' class="' . esc_attr( trim( $li_class ) ) . '"' : '' ) . '>';
			$output .= '<a' . $attribute_html . '>' . wp_kses_post( $title );

			if ( 0 === $depth && $has_children ) {
				$output .= '<i class="bi bi-chevron-down" aria-hidden="true"></i>';
			}

			$output .= '</a>';
		}

		/**
		 * Ends the element output.
		 *
		 * @param string   $output      Used to append additional content.
		 * @param WP_Post  $data_object Menu item data object.
		 * @param int      $depth       Depth of menu item.
		 * @param stdClass $args        An object of wp_nav_menu() arguments.
		 */
		public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
			$output .= "</li>\n";
		}
	}

endif;

/**
 * Fallback for the primary menu before a menu is assigned to the location.
 */
function sports_news_primary_menu_fallback() {
	echo '<ul class="navbar-nav mx-auto mb-2 mb-lg-0 mt-sm-3 mt-lg-0">';
	echo '<li class="nav-item"><a class="nav-link text-white" href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'sports-news-wordpress-theme' ) . '</a></li>';

	$pages = get_pages(
		array(
			'number'      => 5,
			'sort_column' => 'menu_order,post_title',
		)
	);

	foreach ( $pages as $page ) {
		echo '<li class="nav-item"><a class="nav-link text-white" href="' . esc_url( get_permalink( $page ) ) . '">' . esc_html( get_the_title( $page ) ) . '</a></li>';
	}

	echo '</ul>';
}
