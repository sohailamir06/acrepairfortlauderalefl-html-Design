<?php
/**
 * Prints a page built from design sections (each section is a Custom HTML block).
 *
 * @package acrepairfortlauderdale
 */

defined( 'ABSPATH' ) || exit;
?>
<main id="main">
<?php
while ( have_posts() ) :
	the_post();
	if ( '' === trim( get_the_content() ) ) {
		acrfl_setup_hint();
	} else {
		the_content();
	}
endwhile;
?>
</main>
