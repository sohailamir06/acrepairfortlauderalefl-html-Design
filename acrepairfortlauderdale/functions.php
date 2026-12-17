<?php
/**
 * AC Repair Fort Lauderdale theme functions.
 *
 * @package acrepairfortlauderdale
 */

defined( 'ABSPATH' ) || exit;

define( 'ACRFL_VERSION', '1.0.0' );
define( 'ACRFL_DIR', get_template_directory() );

require ACRFL_DIR . '/inc/icons.php';
require ACRFL_DIR . '/inc/customizer.php';
require ACRFL_DIR . '/inc/setup.php';
require ACRFL_DIR . '/inc/template-tags.php';
require ACRFL_DIR . '/inc/nav.php';
require ACRFL_DIR . '/inc/blog.php';
require ACRFL_DIR . '/inc/seo.php';
require ACRFL_DIR . '/inc/meta-boxes.php';
require ACRFL_DIR . '/inc/form.php';

if ( is_admin() ) {
	require ACRFL_DIR . '/inc/importer.php';
}
