<?php
/**
 * Home page.
 *
 * @package acrepairfortlauderdale
 */

defined( 'ABSPATH' ) || exit;

// When the home page shows the latest articles, use the blog layout.
if ( is_home() ) {
	get_template_part( 'home' );
	return;
}

get_header();
get_template_part( 'template-parts/content', 'sections' );
get_footer();
