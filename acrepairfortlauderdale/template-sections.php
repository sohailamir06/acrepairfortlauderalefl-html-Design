<?php
/**
 * Template Name: Design sections (full width)
 * Template Post Type: page
 *
 * The page content is printed as it is, full width: each section of the design is a
 * Custom HTML block that can be edited in the block editor.
 *
 * @package acrepairfortlauderdale
 */

defined( 'ABSPATH' ) || exit;

get_header();
get_template_part( 'template-parts/content', 'sections' );
get_footer();
