<?php
/**
 * Business details and theme options (Appearance > Customize > AC Repair theme).
 *
 * @package acrepairfortlauderdale
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default values, taken from the HTML design.
 *
 * @return array
 */
function acrfl_defaults() {
	return array(
		'phone'          => '954-606-5434',
		'phone_link'     => '+19546065434',
		'street'         => '1010 Seminole Dr Unit 409',
		'city'           => 'Fort Lauderdale',
		'region'         => 'FL',
		'postal'         => '33304',
		'hours'          => '24x7 emergency service',
		'topbar_tag'     => '24/7 Emergency Service',
		'topbar_msg'     => 'For a free estimate call now:',
		'facebook'       => 'https://www.facebook.com/AcRepairFortLauderdaleFL',
		'twitter'        => 'https://twitter.com/acrepair_fl',
		'show_rss'       => true,
		'footer_about'   => 'AC repair Fort Lauderdale believes in providing customer-oriented services for which our team of expert provides best industry leading solutions to every type of AC issues and resolve AC and HVAC issues with diligence.',
		'form_email'     => 'support@acrepairfortlauderalefl.com',
		'blog_title'     => 'Latest Articles, News on Ac Repair Blog',
		'blog_lead'      => 'Tips and advice on AC repair, maintenance, duct cleaning and heat pumps from AC Repair Fort Lauderdale.',
		'blog_image'     => 0,
		'blog_first'     => 9,
		'blog_per_page'  => 12,
	);
}

/**
 * One theme option.
 *
 * @param string $key Option name.
 * @return mixed
 */
function acrfl_opt( $key ) {
	$defaults = acrfl_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( 'acrfl_' . $key, $default );
}

/**
 * The phone number as a tel: link.
 *
 * @return string
 */
function acrfl_tel() {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', (string) acrfl_opt( 'phone_link' ) );
}

/**
 * Keeps only digits and a leading plus sign.
 *
 * @param string $value Input.
 * @return string
 */
function acrfl_sanitize_phone_link( $value ) {
	$value = preg_replace( '/[^0-9+]/', '', (string) $value );
	return '+' === substr( $value, 0, 1 ) ? '+' . str_replace( '+', '', substr( $value, 1 ) ) : str_replace( '+', '', $value );
}

/**
 * Checkbox value.
 *
 * @param mixed $value Input.
 * @return bool
 */
function acrfl_sanitize_bool( $value ) {
	return (bool) $value;
}

/**
 * Registers the Customizer panel.
 *
 * @param WP_Customize_Manager $wpc Customizer.
 */
function acrfl_customize_register( $wpc ) {
	$wpc->add_panel(
		'acrfl',
		array(
			'title'    => __( 'AC Repair theme', 'acrepairfortlauderdale' ),
			'priority' => 30,
		)
	);

	$sections = array(
		'acrfl_business' => __( 'Phone, address and hours', 'acrepairfortlauderdale' ),
		'acrfl_header'   => __( 'Top bar and social links', 'acrepairfortlauderdale' ),
		'acrfl_footer'   => __( 'Footer', 'acrepairfortlauderdale' ),
		'acrfl_form'     => __( 'Estimate form', 'acrepairfortlauderdale' ),
		'acrfl_blog'     => __( 'Blog page', 'acrepairfortlauderdale' ),
	);
	foreach ( $sections as $id => $title ) {
		$wpc->add_section(
			$id,
			array(
				'title' => $title,
				'panel' => 'acrfl',
			)
		);
	}

	$fields = array(
		array( 'phone', 'acrfl_business', __( 'Phone number (as shown)', 'acrepairfortlauderdale' ), 'text', 'sanitize_text_field' ),
		array( 'phone_link', 'acrfl_business', __( 'Phone number for call links (digits, with country code)', 'acrepairfortlauderdale' ), 'text', 'acrfl_sanitize_phone_link' ),
		array( 'street', 'acrfl_business', __( 'Street address', 'acrepairfortlauderdale' ), 'text', 'sanitize_text_field' ),
		array( 'city', 'acrfl_business', __( 'City', 'acrepairfortlauderdale' ), 'text', 'sanitize_text_field' ),
		array( 'region', 'acrfl_business', __( 'State', 'acrepairfortlauderdale' ), 'text', 'sanitize_text_field' ),
		array( 'postal', 'acrfl_business', __( 'ZIP code', 'acrepairfortlauderdale' ), 'text', 'sanitize_text_field' ),
		array( 'hours', 'acrfl_business', __( 'Hours (footer)', 'acrepairfortlauderdale' ), 'text', 'sanitize_text_field' ),
		array( 'topbar_tag', 'acrfl_header', __( 'Top bar: left text', 'acrepairfortlauderdale' ), 'text', 'sanitize_text_field' ),
		array( 'topbar_msg', 'acrfl_header', __( 'Top bar: text before the phone number', 'acrepairfortlauderdale' ), 'text', 'sanitize_text_field' ),
		array( 'facebook', 'acrfl_header', __( 'Facebook page address (leave empty to hide)', 'acrepairfortlauderdale' ), 'url', 'esc_url_raw' ),
		array( 'twitter', 'acrfl_header', __( 'X (Twitter) address (leave empty to hide)', 'acrepairfortlauderdale' ), 'url', 'esc_url_raw' ),
		array( 'show_rss', 'acrfl_header', __( 'Show the RSS feed icon', 'acrepairfortlauderdale' ), 'checkbox', 'acrfl_sanitize_bool' ),
		array( 'footer_about', 'acrfl_footer', __( 'About text', 'acrepairfortlauderdale' ), 'textarea', 'sanitize_textarea_field' ),
		array( 'form_email', 'acrfl_form', __( 'Send estimate requests to this email address', 'acrepairfortlauderdale' ), 'email', 'sanitize_email' ),
		array( 'blog_title', 'acrfl_blog', __( 'Heading', 'acrepairfortlauderdale' ), 'text', 'sanitize_text_field' ),
		array( 'blog_lead', 'acrfl_blog', __( 'Intro text', 'acrepairfortlauderdale' ), 'textarea', 'sanitize_textarea_field' ),
		array( 'blog_first', 'acrfl_blog', __( 'Articles on page 1, after the latest article', 'acrepairfortlauderdale' ), 'number', 'absint' ),
		array( 'blog_per_page', 'acrfl_blog', __( 'Articles on the next pages', 'acrepairfortlauderdale' ), 'number', 'absint' ),
	);
	$defaults = acrfl_defaults();
	foreach ( $fields as $f ) {
		list( $key, $section, $label, $type, $sanitize ) = $f;
		$wpc->add_setting(
			'acrfl_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => $sanitize,
			)
		);
		$control = array(
			'label'   => $label,
			'section' => $section,
			'type'    => $type,
		);
		if ( 'number' === $type ) {
			$control['input_attrs'] = array(
				'min' => 1,
				'max' => 48,
			);
		}
		$wpc->add_control( 'acrfl_' . $key, $control );
	}

	$wpc->add_setting(
		'acrfl_blog_image',
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		)
	);
	$wpc->add_control(
		new WP_Customize_Media_Control(
			$wpc,
			'acrfl_blog_image',
			array(
				'label'       => __( 'Photo (leave empty for the theme photo)', 'acrepairfortlauderdale' ),
				'section'     => 'acrfl_blog',
				'mime_type'   => 'image',
			)
		)
	);
}
add_action( 'customize_register', 'acrfl_customize_register' );
