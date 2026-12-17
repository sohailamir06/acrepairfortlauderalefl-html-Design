<?php
/**
 * One article.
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
	$acrfl_post    = get_post();
	$acrfl_content = str_replace( ']]>', ']]&gt;', apply_filters( 'the_content', get_the_content() ) );
	$acrfl_toc     = acrfl_build_toc( $acrfl_content );
	$acrfl_cats    = get_the_category();
	$acrfl_cat     = $acrfl_cats ? $acrfl_cats[0] : null;
	$acrfl_tags    = get_the_tags();
	$acrfl_older   = get_previous_post();
	$acrfl_newer   = get_next_post();
	$acrfl_phone   = acrfl_opt( 'phone' );

	// Related articles: the three nearest older ones, then newer ones if needed.
	$acrfl_related = get_posts(
		array(
			'numberposts'      => 3,
			'post__not_in'     => array( $acrfl_post->ID ),
			'date_query'       => array( array( 'before' => $acrfl_post->post_date ) ),
			'orderby'          => 'date',
			'order'            => 'DESC',
			'suppress_filters' => false,
		)
	);
	if ( count( $acrfl_related ) < 3 ) {
		$acrfl_related = array_merge(
			$acrfl_related,
			get_posts(
				array(
					'numberposts'      => 3 - count( $acrfl_related ),
					'post__not_in'     => array( $acrfl_post->ID ),
					'date_query'       => array( array( 'after' => $acrfl_post->post_date ) ),
					'orderby'          => 'date',
					'order'            => 'ASC',
					'suppress_filters' => false,
				)
			)
		);
	}
	?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
  <header class="page-hero">
    <div class="container split split--wide-left">
      <div>
        <span class="eyebrow"><?php esc_html_e( 'AC repair blog', 'acrepairfortlauderdale' ); ?></span>
        <h1><?php echo esc_html( get_the_title() ); ?></h1>
        <p class="meta"><time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date( 'M d, Y' ) ); ?></time><span><?php echo esc_html( sprintf( /* translators: %d: minutes */ _n( '%d min read', '%d min read', acrfl_read_minutes( $acrfl_post ), 'acrepairfortlauderdale' ), acrfl_read_minutes( $acrfl_post ) ) ); ?></span><?php if ( $acrfl_cat ) : ?><span><?php esc_html_e( 'Category:', 'acrepairfortlauderdale' ); ?> <a href="<?php echo esc_url( 'blog' === $acrfl_cat->slug ? acrfl_blog_url() : get_category_link( $acrfl_cat ) ); ?>"><?php echo esc_html( $acrfl_cat->name ); ?></a></span><?php endif; ?></p>
      </div>
      <div class="page-hero__media"><?php echo acrfl_post_image( $acrfl_post, array( 'loading' => false, 'fetchpriority' => 'high', 'sizes' => '(max-width: 700px) 100vw, 560px' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the function. ?></div>
    </div>
  </header>
  <div class="section">
    <div class="container split split--content split--top">
      <div class="post-body">
        <div class="prose">
<?php echo $acrfl_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- post content after the_content filters, as the_content() prints it. ?>
<?php wp_link_pages(); ?>
        </div>
<?php if ( $acrfl_tags ) : ?>
        <div class="tags"><?php foreach ( $acrfl_tags as $acrfl_tag ) : ?><span><?php acrfl_the_icon( 'tag' ); ?> <?php echo esc_html( $acrfl_tag->name ); ?></span><?php endforeach; ?></div>
<?php endif; ?>
        <nav class="post-nav" aria-label="<?php esc_attr_e( 'More articles', 'acrepairfortlauderdale' ); ?>"><?php
		if ( $acrfl_older ) {
			printf( '<a href="%s"><small>%s</small><span>%s</span></a>', esc_url( get_permalink( $acrfl_older ) ), esc_html__( '‹ Previous article', 'acrepairfortlauderdale' ), esc_html( get_the_title( $acrfl_older ) ) );
		}
		if ( $acrfl_newer ) {
			printf( '<a href="%s"><small>%s</small><span>%s</span></a>', esc_url( get_permalink( $acrfl_newer ) ), esc_html__( 'Next article ›', 'acrepairfortlauderdale' ), esc_html( get_the_title( $acrfl_newer ) ) );
		}
		?></nav>
<?php
if ( comments_open() || get_comments_number() ) {
	comments_template();
}
?>
      </div>
      <aside class="sidebar" aria-label="<?php esc_attr_e( 'Article tools', 'acrepairfortlauderdale' ); ?>">
<?php if ( count( $acrfl_toc ) >= 2 ) : ?>
        <nav class="side-card toc" aria-label="<?php esc_attr_e( 'In this article', 'acrepairfortlauderdale' ); ?>">
          <h2><?php esc_html_e( 'In this article', 'acrepairfortlauderdale' ); ?></h2>
          <ol><?php foreach ( $acrfl_toc as $acrfl_item ) : ?><li><a href="#<?php echo esc_attr( $acrfl_item[0] ); ?>"><?php echo esc_html( $acrfl_item[1] ); ?></a></li><?php endforeach; ?></ol>
        </nav>
<?php endif; ?>
        <div class="side-card side-card--dark">
          <h2><?php esc_html_e( 'Get a free estimate', 'acrepairfortlauderdale' ); ?></h2>
          <p><?php esc_html_e( 'Our team is available 24x7. Call now or send us your details.', 'acrepairfortlauderdale' ); ?></p>
          <a class="btn btn--phone" href="<?php echo esc_url( acrfl_tel(), array( 'tel' ) ); ?>"><?php acrfl_the_icon( 'phone' ); ?><?php echo esc_html( sprintf( /* translators: %s: phone number */ __( 'Call %s', 'acrepairfortlauderdale' ), $acrfl_phone ) ); ?></a>
          <a class="btn btn--on-dark" href="<?php echo esc_url( acrfl_estimate_url() ); ?>"><?php esc_html_e( 'Request a Free Estimate', 'acrepairfortlauderdale' ); ?></a>
        </div>
      </aside>
    </div>
  </div>
</article>
<?php if ( $acrfl_related ) : ?>
<section class="section section--alt rest" aria-labelledby="related-title">
  <div class="container">
    <div class="rest__head rest__head--link">
      <div><span class="eyebrow"><?php esc_html_e( 'From the blog', 'acrepairfortlauderdale' ); ?></span><h2 id="related-title"><?php esc_html_e( 'Related articles', 'acrepairfortlauderdale' ); ?></h2></div>
      <a class="btn btn--secondary" href="<?php echo esc_url( acrfl_blog_url() ); ?>"><?php esc_html_e( 'View all articles', 'acrepairfortlauderdale' ); ?></a>
    </div>
    <div class="stories">
<?php
foreach ( $acrfl_related as $acrfl_rel ) {
	acrfl_story_card( $acrfl_rel );
}
?>
    </div>
  </div>
</section>
<?php endif; ?>
	<?php
endwhile;
get_template_part( 'template-parts/sos' );
?>
</main>
<?php
get_footer();
