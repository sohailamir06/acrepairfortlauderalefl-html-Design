<?php
/**
 * Fallback template.
 *
 * @package acrepairfortlauderdale
 */

defined( 'ABSPATH' ) || exit;

if ( is_singular() ) {
	get_template_part( is_page() ? 'page' : 'single' );
	return;
}

$acrfl_paged = max( 1, (int) get_query_var( 'paged' ) );

get_header();
get_template_part(
	'template-parts/post-list',
	null,
	array(
		'title'     => wp_strip_all_tags( get_the_archive_title() ),
		'lead'      => '',
		'featured'  => false,
		'all_title' => __( 'Articles', 'acrepairfortlauderdale' ),
		'current'   => $acrfl_paged,
		'total'     => (int) $GLOBALS['wp_query']->max_num_pages,
	)
);
get_footer();
