<?php
/**
 * Article list: banner, optional "Latest article" feature, cards and page links.
 * Used by the blog, archives and search results.
 *
 * @package acrepairfortlauderdale
 *
 * @var array $args {
 *     @type string $title     Banner heading.
 *     @type string $lead      Banner text.
 *     @type bool   $featured  Show the first article as "Latest article".
 *     @type string $all_title Heading above the cards.
 *     @type int    $current   Current page.
 *     @type int    $total     Number of pages.
 * }
 */

defined( 'ABSPATH' ) || exit;

$acrfl_posts = $GLOBALS['wp_query']->posts;
$acrfl_feat  = ( ! empty( $args['featured'] ) && $acrfl_posts ) ? array_shift( $acrfl_posts ) : null;
?>
<main id="main">
<section class="page-hero" aria-labelledby="page-title">
  <div class="container split split--wide-left">
    <div>
      <span class="eyebrow"><?php esc_html_e( 'AC repair blog', 'acrepairfortlauderdale' ); ?></span>
      <h1 id="page-title"><?php echo esc_html( $args['title'] ); ?></h1>
      <?php if ( '' !== $args['lead'] ) : ?><p class="lead"><?php echo esc_html( $args['lead'] ); ?></p><?php endif; ?>

    </div>
    <div class="page-hero__media"><?php echo acrfl_blog_hero_img(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the function. ?></div>
  </div>
</section>
<?php if ( $acrfl_feat ) : ?>
<section class="section" aria-label="<?php esc_attr_e( 'Latest article', 'acrepairfortlauderdale' ); ?>">
  <div class="container">
    <article class="featured-post">
      <div class="featured-post__media"><?php echo acrfl_post_image( $acrfl_feat, array( 'loading' => false, 'sizes' => '(max-width: 900px) 100vw, 640px' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the function. ?></div>
      <div class="featured-post__body">
        <span class="eyebrow"><?php esc_html_e( 'Latest article', 'acrepairfortlauderdale' ); ?></span>
        <h2><a href="<?php echo esc_url( get_permalink( $acrfl_feat ) ); ?>"><?php echo esc_html( get_the_title( $acrfl_feat ) ); ?></a></h2>
        <p class="meta"><time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d', $acrfl_feat ) ); ?>"><?php echo esc_html( get_the_date( 'M d, Y', $acrfl_feat ) ); ?></time> · <?php echo esc_html( sprintf( /* translators: %d: minutes */ _n( '%d min read', '%d min read', acrfl_read_minutes( $acrfl_feat ), 'acrepairfortlauderdale' ), acrfl_read_minutes( $acrfl_feat ) ) ); ?></p>
        <p><?php echo esc_html( acrfl_card_excerpt( $acrfl_feat ) ); ?></p>
        <div class="story__more"><span><?php esc_html_e( 'Read article', 'acrepairfortlauderdale' ); ?></span><span class="story__arrow"><?php acrfl_the_icon( 'arrow' ); ?></span></div>
      </div>
    </article>
  </div>
</section>
<?php endif; ?>
<section class="section section--alt rest" aria-labelledby="all-title">
  <div class="container">
    <div class="rest__head rest__head--link"><div><span class="eyebrow"><?php esc_html_e( 'From the blog', 'acrepairfortlauderdale' ); ?></span><h2 id="all-title"><?php echo esc_html( $args['all_title'] ); ?></h2></div></div>
<?php if ( $acrfl_posts || $acrfl_feat ) : ?>
    <div class="stories">
<?php
foreach ( $acrfl_posts as $acrfl_post ) {
	acrfl_story_card( $acrfl_post );
}
?>
    </div>
<?php else : ?>
    <p><?php esc_html_e( 'No articles found.', 'acrepairfortlauderdale' ); ?></p>
<?php endif; ?>
<?php acrfl_pagination( (int) $args['current'], (int) $args['total'] ); ?>
  </div>
</section>
<?php get_template_part( 'template-parts/sos' ); ?>
</main>
