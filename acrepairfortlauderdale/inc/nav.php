<?php
/**
 * Menus with the same plain markup as the HTML design: <ul><li><a>.
 *
 * @package acrepairfortlauderdale
 */

defined( 'ABSPATH' ) || exit;

/**
 * Menu walker that prints only what the design uses.
 */
class ACRFL_Walker extends Walker_Nav_Menu {

	/**
	 * Sub-menus are not used by the design; keep them as plain nested lists.
	 *
	 * @param string   $output Output.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Arguments.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '<ul>';
	}

	/**
	 * Closes a sub-menu.
	 *
	 * @param string   $output Output.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Arguments.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '</ul>';
	}

	/**
	 * One menu item.
	 *
	 * @param string   $output            Output.
	 * @param WP_Post  $item              Menu item.
	 * @param int      $depth             Depth.
	 * @param stdClass $args              Arguments.
	 * @param int      $current_object_id Current object.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $current_object_id = 0 ) {
		$classes = array_filter(
			(array) $item->classes,
			function ( $c ) {
				return $c && ! preg_match( '/^(menu-item|current[-_]|page[-_]item|page_item)/', $c );
			}
		);
		$output .= $classes ? '<li class="' . esc_attr( implode( ' ', $classes ) ) . '">' : '<li>';

		$atts = array( 'href' => ! empty( $item->url ) ? $item->url : '' );
		if ( ! empty( $item->target ) ) {
			$atts['target'] = $item->target;
		}
		if ( ! empty( $item->xfn ) ) {
			$atts['rel'] = $item->xfn;
		} elseif ( '_blank' === $item->target ) {
			$atts['rel'] = 'noopener';
		}
		if ( ! empty( $item->attr_title ) ) {
			$atts['title'] = $item->attr_title;
		}
		if ( ! empty( $args->acrfl_mark_current ) && acrfl_menu_item_is_current( $item ) ) {
			$atts['aria-current'] = 'page';
		}

		$html = '';
		foreach ( $atts as $name => $value ) {
			$html .= ' ' . $name . '="' . ( 'href' === $name ? esc_url( $value ) : esc_attr( $value ) ) . '"';
		}
		$title   = apply_filters( 'nav_menu_item_title', $item->title, $item, $args, $depth );
		$output .= '<a' . $html . '>' . esc_html( wp_strip_all_tags( $title ) ) . '</a>';
	}

	/**
	 * Closes a menu item.
	 *
	 * @param string   $output Output.
	 * @param WP_Post  $item   Menu item.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Arguments.
	 */
	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		$output .= '</li>';
	}
}

/**
 * The current page's menu item. On an article, the blog's item counts as current,
 * as in the HTML design.
 *
 * @param WP_Post $item Menu item.
 * @return bool
 */
function acrfl_menu_item_is_current( $item ) {
	if ( ! empty( $item->current ) ) {
		return true;
	}
	$blog = (int) get_option( 'page_for_posts' );
	return $blog && is_singular( 'post' ) && 'post_type' === $item->type && (int) $item->object_id === $blog;
}

/**
 * Prints a menu location.
 *
 * @param string $location Menu location.
 */
function acrfl_menu( $location ) {
	wp_nav_menu(
		array(
			'theme_location'     => $location,
			'acrfl_mark_current' => 'primary' === $location, // The footer lists never mark the current page.
			'container'          => false,
			'items_wrap'         => '<ul>%3$s</ul>',
			'walker'             => new ACRFL_Walker(),
			'depth'              => 2,
			'fallback_cb'        => 'acrfl_menu_fallback',
		)
	);
}

/**
 * Menu used until a menu is set in Appearance > Menus: the design's own links.
 *
 * @param array $args Menu arguments.
 */
function acrfl_menu_fallback( $args ) {
	$location = isset( $args['theme_location'] ) ? $args['theme_location'] : 'primary';
	$items    = 'footer' === $location
		? array(
			array( acrfl_page_url( 'air-conditioning' ), __( 'Air Conditioning', 'acrepairfortlauderdale' ) ),
			array( acrfl_page_url( 'air-duct-cleaning' ), __( 'Air Duct Cleaning', 'acrepairfortlauderdale' ) ),
			array( acrfl_page_url( 'heat-pump-repair' ), __( 'Heat Pump Repair', 'acrepairfortlauderdale' ) ),
			array( acrfl_page_url( 'testimonials' ), __( 'Client Testimonials', 'acrepairfortlauderdale' ) ),
			array( acrfl_blog_url(), __( 'Blog', 'acrepairfortlauderdale' ) ),
		)
		: array(
			array( home_url( '/' ), __( 'Home', 'acrepairfortlauderdale' ) ),
			array( acrfl_page_url( 'air-conditioning' ), __( 'Air Conditioning', 'acrepairfortlauderdale' ) ),
			array( acrfl_page_url( 'air-duct-cleaning' ), __( 'Air Duct Cleaning', 'acrepairfortlauderdale' ) ),
			array( acrfl_page_url( 'heat-pump-repair' ), __( 'Heat Pump Repair', 'acrepairfortlauderdale' ) ),
			array( acrfl_blog_url(), __( 'Blog', 'acrepairfortlauderdale' ) ),
			array( acrfl_page_url( 'contact-us' ), __( 'Contact Us', 'acrepairfortlauderdale' ) ),
		);
	echo '<ul>';
	foreach ( $items as $item ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $item[0] ), esc_html( $item[1] ) );
	}
	echo '</ul>';
}

/**
 * Links of the footer's bottom line (default: "Contact us").
 */
function acrfl_footer_bottom_links() {
	$locations = get_nav_menu_locations();
	$items     = ! empty( $locations['footer-bottom'] ) ? wp_get_nav_menu_items( $locations['footer-bottom'] ) : false;
	if ( ! $items ) {
		printf( '<a href="%s">%s</a>', esc_url( acrfl_page_url( 'contact-us' ) ), esc_html__( 'Contact us', 'acrepairfortlauderdale' ) );
		return;
	}
	$links = array();
	foreach ( $items as $item ) {
		$links[] = sprintf( '<a href="%s">%s</a>', esc_url( $item->url ), esc_html( $item->title ) );
	}
	echo implode( ' · ', $links ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
}
