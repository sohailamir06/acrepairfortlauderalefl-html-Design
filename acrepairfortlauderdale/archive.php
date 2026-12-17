<?php
/**
 * Category, tag, date and author archives.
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
		'title'     => wp_strip_all_tags( get_the_archive_title() ),
		'lead'      => wp_strip_all_tags( get_the_archive_description() ),
		'featured'  => false,
		'all_title' => __( 'Articles', 'acrepairfortlauderdale' ),
		'current'   => $acrfl_paged,
		'total'     => (int) $GLOBALS['wp_query']->max_num_pages,
	)
);
get_footer();
