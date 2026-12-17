<?php
/**
 * Search results.
 *
 * @package acrepairfortlauderdale
 */

defined( 'ABSPATH' ) || exit;

$acrfl_paged = max( 1, (int) get_query_var( 'paged' ) );

get_header();
get_template_part(
	'template-parts/post-list',
	null,
	array(
		/* translators: %s: search words */
		'title'     => sprintf( __( 'Search results for “%s”', 'acrepairfortlauderdale' ), get_search_query( false ) ),
		'lead'      => '',
		'featured'  => false,
		'all_title' => __( 'Articles', 'acrepairfortlauderdale' ),
		'current'   => $acrfl_paged,
		'total'     => (int) $GLOBALS['wp_query']->max_num_pages,
	)
);
get_footer();
