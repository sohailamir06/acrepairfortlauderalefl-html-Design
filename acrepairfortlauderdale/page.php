<?php
/**
 * A normal page: title banner and the text.
 *
 * @package acrepairfortlauderdale
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main">
<?php
while ( have_posts() ) :
	the_post();
	?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
  <header class="page-hero">
    <div class="container<?php echo has_post_thumbnail() ? ' split split--wide-left' : ''; ?>">
      <div>
        <h1 id="page-title"><?php the_title(); ?></h1>
		<?php if ( has_excerpt() ) : ?>
        <p class="lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php endif; ?>
      </div>
	<?php if ( has_post_thumbnail() ) : ?>
      <div class="page-hero__media"><?php the_post_thumbnail( 'full', array( 'loading' => false, 'fetchpriority' => 'high' ) ); ?></div>
	<?php endif; ?>
    </div>
  </header>
  <div class="section">
    <div class="container">
      <div class="prose">
		<?php
		the_content();
		wp_link_pages();
		?>
      </div>
		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
    </div>
  </div>
</article>
	<?php
endwhile;
?>
</main>
<?php
get_footer();
