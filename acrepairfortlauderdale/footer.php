<?php
/**
 * Site footer.
 *
 * @package acrepairfortlauderdale
 */

defined( 'ABSPATH' ) || exit;
$acrfl_phone  = acrfl_opt( 'phone' );
$acrfl_latest = get_posts(
	array(
		'numberposts'      => 2,
		'post_type'        => 'post',
		'post_status'      => 'publish',
		'suppress_filters' => false,
	)
);
?>
<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <a class="footer-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo acrfl_logo_img( true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in acrfl_logo_img(). ?></a>
        <h2 class="visually-hidden"><?php esc_html_e( 'About us', 'acrepairfortlauderdale' ); ?></h2>
        <p><?php echo esc_html( acrfl_opt( 'footer_about' ) ); ?></p>
        <div class="footer-social"><?php echo acrfl_social_links(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in acrfl_social_links(). ?></div>
      </div>
      <div>
        <h2><?php esc_html_e( 'Services', 'acrepairfortlauderdale' ); ?></h2>
        <?php acrfl_menu( 'footer' ); ?>
      </div>
      <div>
        <h2><?php esc_html_e( 'Latest posts', 'acrepairfortlauderdale' ); ?></h2>
        <ul><?php foreach ( $acrfl_latest as $acrfl_post ) : ?><li><a href="<?php echo esc_url( get_permalink( $acrfl_post ) ); ?>"><?php echo esc_html( get_the_title( $acrfl_post ) ); ?></a></li><?php endforeach; ?></ul>
      </div>
      <div>
        <h2><?php esc_html_e( 'Contact info', 'acrepairfortlauderdale' ); ?></h2>
        <ul class="footer-contact">
          <li><?php acrfl_the_icon( 'pin' ); ?><span><?php echo esc_html( acrfl_opt( 'street' ) ); ?><br><?php echo esc_html( acrfl_city_line() ); ?></span></li>
          <li><?php acrfl_the_icon( 'phone' ); ?><a href="<?php echo esc_url( acrfl_tel(), array( 'tel' ) ); ?>"><?php echo esc_html( $acrfl_phone ); ?></a></li>
          <li><?php acrfl_the_icon( 'clock' ); ?><span><?php echo esc_html( acrfl_opt( 'hours' ) ); ?></span></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span><?php
		printf(
			/* translators: 1: year, 2: site name */
			esc_html__( 'Copyright © %1$s %2$s. All Rights Reserved.', 'acrepairfortlauderdale' ),
			'<span data-year>' . esc_html( wp_date( 'Y' ) ) . '</span>',
			esc_html( get_bloginfo( 'name' ) )
		);
		?></span>
      <span><?php acrfl_footer_bottom_links(); ?></span>
    </div>
  </div>
</footer>
<a class="fab-call" href="<?php echo esc_url( acrfl_tel(), array( 'tel' ) ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: phone number */ __( 'Call %s', 'acrepairfortlauderdale' ), $acrfl_phone ) ); ?>"><?php acrfl_the_icon( 'phone-fab' ); ?></a>
<button class="to-top" type="button" aria-label="<?php esc_attr_e( 'Back to top', 'acrepairfortlauderdale' ); ?>"><?php acrfl_the_icon( 'chevron-up' ); ?></button>
<?php wp_footer(); ?>
</body>
</html>
