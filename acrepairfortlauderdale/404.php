<?php
/**
 * Page not found.
 *
 * @package acrepairfortlauderdale
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main">
<section class="page-hero" aria-labelledby="page-title">
  <div class="container split split--wide-left">
    <div>
      <span class="eyebrow"><?php esc_html_e( 'Error 404', 'acrepairfortlauderdale' ); ?></span>
      <h1 id="page-title"><?php esc_html_e( 'Page not found', 'acrepairfortlauderdale' ); ?></h1>
      <p class="lead"><?php esc_html_e( 'The page you are looking for has moved or no longer exists. Go back to the home page, read the blog, or call us 24x7.', 'acrepairfortlauderdale' ); ?></p>
      <div class="btn-row">
        <a class="btn btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to the home page', 'acrepairfortlauderdale' ); ?></a>
        <a class="btn btn--phone" href="<?php echo esc_url( acrfl_tel(), array( 'tel' ) ); ?>"><?php acrfl_the_icon( 'phone' ); ?><?php echo esc_html( sprintf( /* translators: %s: phone number */ __( 'Call %s', 'acrepairfortlauderdale' ), acrfl_opt( 'phone' ) ) ); ?></a>
      </div>
    </div>
    <div class="page-hero__media"><?php echo acrfl_blog_hero_img(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the function. ?></div>
  </div>
</section>
<?php get_template_part( 'template-parts/sos' ); ?>
</main>
<?php
get_footer();
