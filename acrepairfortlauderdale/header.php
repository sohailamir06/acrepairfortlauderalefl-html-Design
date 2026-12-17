<?php
/**
 * Site header: top bar, logo, menu and mobile menu.
 *
 * @package acrepairfortlauderdale
 */

defined( 'ABSPATH' ) || exit;
$acrfl_phone = acrfl_opt( 'phone' );
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head><body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'acrepairfortlauderdale' ); ?></a>
<div class="topbar">
  <div class="container topbar__inner">
    <span class="topbar__tag"><?php acrfl_the_icon( 'clock-bold' ); ?><?php echo esc_html( acrfl_opt( 'topbar_tag' ) ); ?></span>
    <div class="topbar__side"><span class="topbar__call"><span class="topbar__msg"><?php echo esc_html( acrfl_opt( 'topbar_msg' ) ); ?> </span><a href="<?php echo esc_url( acrfl_tel(), array( 'tel' ) ); ?>"><?php acrfl_the_icon( 'phone-bold' ); ?><?php echo esc_html( $acrfl_phone ); ?></a></span>
    <div class="topbar__social"><?php echo acrfl_social_links(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in acrfl_social_links(). ?></div></div>
  </div>
</div>
<header class="site-header">
  <div class="container site-header__inner">
    <a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: site name */ __( '%s — home', 'acrepairfortlauderdale' ), get_bloginfo( 'name' ) ) ); ?>">
      <?php echo acrfl_logo_img(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in acrfl_logo_img(). ?>
    </a>
    <nav class="main-nav" aria-label="<?php esc_attr_e( 'Main', 'acrepairfortlauderdale' ); ?>">
      <?php acrfl_menu( 'primary' ); ?>
    </nav>
    <div class="header-actions">
      <a class="btn btn--phone btn--sm" href="<?php echo esc_url( acrfl_tel(), array( 'tel' ) ); ?>"><?php acrfl_the_icon( 'phone' ); ?><?php echo esc_html( $acrfl_phone ); ?></a>
      <a class="btn btn--primary btn--sm" href="<?php echo esc_url( acrfl_estimate_url() ); ?>"><?php esc_html_e( 'Free Estimate', 'acrepairfortlauderdale' ); ?></a>
    </div>
    <a class="header-call" href="<?php echo esc_url( acrfl_tel(), array( 'tel' ) ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: phone number */ __( 'Call %s', 'acrepairfortlauderdale' ), $acrfl_phone ) ); ?>"><?php acrfl_the_icon( 'phone' ); ?></a>
    <button class="nav-toggle" type="button" aria-controls="mobile-menu" aria-expanded="false" aria-label="<?php esc_attr_e( 'Open menu', 'acrepairfortlauderdale' ); ?>"><?php acrfl_the_icon( 'menu' ); ?></button>
  </div>
</header>
<div class="drawer" id="mobile-menu" hidden>
  <div class="drawer__scrim"></div>
  <div class="drawer__panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu', 'acrepairfortlauderdale' ); ?>">
    <div class="drawer__head">
      <?php echo acrfl_logo_img(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in acrfl_logo_img(). ?>
      <button class="nav-toggle drawer__close" type="button" aria-label="<?php esc_attr_e( 'Close menu', 'acrepairfortlauderdale' ); ?>"><?php acrfl_the_icon( 'close' ); ?></button>
    </div>
    <nav aria-label="<?php esc_attr_e( 'Mobile', 'acrepairfortlauderdale' ); ?>"><?php acrfl_menu( 'primary' ); ?></nav>
    <a class="btn btn--primary" href="<?php echo esc_url( acrfl_estimate_url() ); ?>"><?php esc_html_e( 'Request a Free Estimate', 'acrepairfortlauderdale' ); ?></a>
    <a class="btn btn--phone" href="<?php echo esc_url( acrfl_tel(), array( 'tel' ) ); ?>"><?php acrfl_the_icon( 'phone' ); ?><?php echo esc_html( sprintf( /* translators: %s: phone number */ __( 'Call %s', 'acrepairfortlauderdale' ), $acrfl_phone ) ); ?></a>
  </div>
</div>

