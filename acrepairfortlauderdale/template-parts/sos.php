<?php
/**
 * The "AC broken down?" emergency panel shown under the blog and articles.
 *
 * @package acrepairfortlauderdale
 */

defined( 'ABSPATH' ) || exit;
$acrfl_phone = acrfl_opt( 'phone' );
?>
<section class="section rest rest--half" aria-labelledby="cta-title">
  <div class="container">
    <div class="sos">
      <div class="sos__body">
        <span class="eyebrow"><?php esc_html_e( '24x7 emergency repair service', 'acrepairfortlauderdale' ); ?></span>
        <h2 id="cta-title"><?php esc_html_e( 'AC broken down? We are available 24x7.', 'acrepairfortlauderdale' ); ?></h2>
        <p><?php echo esc_html( sprintf( /* translators: %s: phone number */ __( 'For more details you can always call us at %s, all 24x7, and hire our AC services.', 'acrepairfortlauderdale' ), $acrfl_phone ) ); ?></p>
        <div class="sos__actions">
          <a class="sos__call" href="<?php echo esc_url( acrfl_tel(), array( 'tel' ) ); ?>"><span class="sos__ring"><?php acrfl_the_icon( 'phone-ring' ); ?></span><?php echo esc_html( sprintf( /* translators: %s: phone number */ __( 'Call %s', 'acrepairfortlauderdale' ), $acrfl_phone ) ); ?></a>
          <a class="btn btn--on-dark" href="<?php echo esc_url( acrfl_estimate_url() ); ?>"><?php esc_html_e( 'Request a Free Estimate', 'acrepairfortlauderdale' ); ?></a>
        </div>
      </div>
      <div class="sos__media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/home/emergency-ac-technician.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Technician in a yellow helmet repairing an outdoor AC unit', 'acrepairfortlauderdale' ); ?>" width="1200" height="534" loading="lazy"></div>
    </div>
  </div>
</section>
