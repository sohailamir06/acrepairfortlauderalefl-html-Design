<?php
/**
 * The blog (posts page).
 *
 * @package acrepairfortlauderdale
 */

defined( 'ABSPATH' ) || exit;

$acrfl_paged = max( 1, (int) get_query_var( 'paged' ) );
$acrfl_total = acrfl_blog_pages( (int) $GLOBALS['wp_query']->found_posts );
$acrfl_title = acrfl_opt( 'blog_title' );
$acrfl_lead  = acrfl_opt( 'blog_lead' );

get_header();
get_template_part(
	'template-parts/post-list',
	null,
	array(
		/* translators: 1: blog heading, 2: page number */
		'title'     => 1 === $acrfl_paged ? $acrfl_title : sprintf( __( '%1$s – Page %2$d', 'acrepairfortlauderdale' ), $acrfl_title, $acrfl_paged ),
		/* translators: 1: page number, 2: number of pages, 3: blog intro */
		'lead'      => 1 === $acrfl_paged ? $acrfl_lead : sprintf( __( 'Page %1$d of %2$d. %3$s', 'acrepairfortlauderdale' ), $acrfl_paged, $acrfl_total, $acrfl_lead ),
		'featured'  => 1 === $acrfl_paged,
		/* translators: %d: page number */
		'all_title' => 1 === $acrfl_paged ? __( 'All articles', 'acrepairfortlauderdale' ) : sprintf( __( 'All articles – page %d', 'acrepairfortlauderdale' ), $acrfl_paged ),
		'current'   => $acrfl_paged,
		'total'     => $acrfl_total,
	)
);
get_footer();
