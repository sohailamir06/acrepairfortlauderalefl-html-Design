<?php
/**
 * Blog list rules: page 1 shows the latest article plus a set number of cards,
 * the next pages show a fixed number of cards each (as in the HTML design: 1 + 9, then 12).
 *
 * @package acrepairfortlauderdale
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sets the number of articles and the offset for the blog list.
 *
 * @param WP_Query $query Query.
 */
function acrfl_blog_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_home() ) {
		return;
	}
	$first = 1 + max( 1, (int) acrfl_opt( 'blog_first' ) );
	$per   = max( 1, (int) acrfl_opt( 'blog_per_page' ) );
	$paged = max( 1, (int) $query->get( 'paged' ) );
	$query->set( 'ignore_sticky_posts', true );
	if ( 1 === $paged ) {
		$query->set( 'posts_per_page', $first );
	} else {
		$query->set( 'posts_per_page', $per );
		$query->set( 'offset', $first + ( $paged - 2 ) * $per );
	}
}
add_action( 'pre_get_posts', 'acrfl_blog_query' );

/**
 * A blog page number past the last page is "not found".
 *
 * @param bool     $preempt Whether to short-circuit.
 * @param WP_Query $query   Main query.
 * @return bool
 */
function acrfl_blog_404( $preempt, $query ) {
	if ( $query->is_home() && $query->is_paged() ) {
		$paged = (int) $query->get( 'paged' );
		if ( $paged > acrfl_blog_pages( (int) $query->found_posts ) ) {
			$query->set_404();
			status_header( 404 );
			nocache_headers();
			return true;
		}
	}
	return $preempt;
}
add_filter( 'pre_handle_404', 'acrfl_blog_404', 10, 2 );

/**
 * Photo of the blog banner.
 *
 * @return string
 */
function acrfl_blog_hero_img() {
	$id = (int) acrfl_opt( 'blog_image' );
	if ( $id && wp_attachment_is_image( $id ) ) {
		return wp_get_attachment_image(
			$id,
			'full',
			false,
			array(
				'loading'       => false,
				'fetchpriority' => 'high',
			)
		);
	}
	return sprintf(
		'<img src="%s" alt="%s" width="1030" height="718" fetchpriority="high">',
		esc_url( get_theme_file_uri( 'assets/images/blog/outdoor-unit.jpg' ) ),
		esc_attr__( 'Outdoor AC unit beside a brick wall', 'acrepairfortlauderdale' )
	);
}
