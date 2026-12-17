<?php
/**
 * The "Request a free estimate" form: [acrfl_estimate_form id="home-estimate" title="Request a free estimate" tag="h3"].
 * Requests are emailed (Customizer > AC Repair theme > Estimate form) and kept in the admin
 * under "Estimate requests", so none are lost if the email fails.
 *
 * @package acrepairfortlauderdale
 */

defined( 'ABSPATH' ) || exit;

/**
 * Choices of the "Service needed" list.
 *
 * @return string[]
 */
function acrfl_form_services() {
	return apply_filters(
		'acrfl_estimate_services',
		array(
			__( 'Air conditioning repair', 'acrepairfortlauderdale' ),
			__( 'AC maintenance', 'acrepairfortlauderdale' ),
			__( 'Emergency AC repair', 'acrepairfortlauderdale' ),
			__( 'Air duct cleaning', 'acrepairfortlauderdale' ),
			__( 'Heat pump repair', 'acrepairfortlauderdale' ),
			__( 'Other', 'acrepairfortlauderdale' ),
		)
	);
}

/**
 * Messages shown to visitors, by result code.
 *
 * @param string $code Result code.
 * @return string
 */
function acrfl_form_message( $code ) {
	$phone = acrfl_opt( 'phone' );
	switch ( $code ) {
		case 'sent':
			/* translators: %s: phone number */
			return sprintf( __( 'Thank you. Your request has been sent and we will contact you soon. For emergencies call %s.', 'acrepairfortlauderdale' ), $phone );
		case 'missing':
			return __( 'Please enter your name and phone number.', 'acrepairfortlauderdale' );
		case 'email':
			return __( 'Please check your email address.', 'acrepairfortlauderdale' );
		case 'expired':
			/* translators: %s: phone number */
			return sprintf( __( 'This page was open too long. Please reload it and send the form again, or call %s.', 'acrepairfortlauderdale' ), $phone );
		case 'busy':
			/* translators: %s: phone number */
			return sprintf( __( 'Too many requests were sent. Please wait a few minutes, or call %s.', 'acrepairfortlauderdale' ), $phone );
		default:
			/* translators: %s: phone number */
			return sprintf( __( 'Sorry, your request could not be sent. Please call %s.', 'acrepairfortlauderdale' ), $phone );
	}
}

/**
 * Prints the form (same markup as the HTML design). The WordPress action name is in the
 * form address, not in a field: a field named "action" would hide form.action from main.js.
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function acrfl_estimate_form_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'id'    => 'estimate-form',
			'title' => __( 'Request a free estimate', 'acrepairfortlauderdale' ),
			'tag'   => 'h3',
			'class' => '',
		),
		$atts,
		'acrfl_estimate_form'
	);
	$id    = sanitize_html_class( $atts['id'], 'estimate-form' );
	$tag   = in_array( $atts['tag'], array( 'h2', 'h3', 'h4' ), true ) ? $atts['tag'] : 'h3';
	$class = $atts['class'] ? ' class="' . esc_attr( implode( ' ', array_map( 'sanitize_html_class', explode( ' ', $atts['class'] ) ) ) ) . '"' : '';
	$phone = acrfl_opt( 'phone' );
	$tel   = esc_url( acrfl_tel(), array( 'tel' ) );

	// Result after a send without JavaScript (?estimate=sent&form=id).
	$status = '';
	if ( isset( $_GET['estimate'], $_GET['form'] ) && sanitize_key( wp_unslash( $_GET['form'] ) ) === strtolower( $id ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only selects a fixed message to show.
		$status = acrfl_form_message( sanitize_key( wp_unslash( $_GET['estimate'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	}

	$options = '';
	foreach ( acrfl_form_services() as $service ) {
		$options .= '<option>' . esc_html( $service ) . '</option>';
	}

	ob_start();
	?>
<div class="form-card">
  <<?php echo esc_html( $tag ); ?> id="<?php echo esc_attr( $id ); ?>"<?php echo $class; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>><?php echo esc_html( $atts['title'] ); ?></<?php echo esc_html( $tag ); ?>>
  <form class="form" action="<?php echo esc_url( admin_url( 'admin-post.php?action=acrfl_estimate' ) ); ?>" method="post" data-estimate-form novalidate><div hidden><label><?php esc_html_e( 'Leave this empty', 'acrepairfortlauderdale' ); ?> <input name="website" type="text" tabindex="-1" autocomplete="off"></label><input type="hidden" name="form_id" value="<?php echo esc_attr( $id ); ?>"><input type="hidden" name="_acrfl_nonce" value="<?php echo esc_attr( wp_create_nonce( 'acrfl_estimate' ) ); ?>"><?php wp_referer_field(); ?></div>
    <div class="form__row">
      <div class="field"><label for="<?php echo esc_attr( $id ); ?>-name"><?php esc_html_e( 'Name', 'acrepairfortlauderdale' ); ?> <span class="req" aria-hidden="true">*</span></label><input id="<?php echo esc_attr( $id ); ?>-name" name="name" type="text" autocomplete="name" maxlength="100" required></div>
      <div class="field"><label for="<?php echo esc_attr( $id ); ?>-phone"><?php esc_html_e( 'Phone', 'acrepairfortlauderdale' ); ?> <span class="req" aria-hidden="true">*</span></label><input id="<?php echo esc_attr( $id ); ?>-phone" name="phone" type="tel" autocomplete="tel" maxlength="40" required></div>
    </div>
    <div class="form__row">
      <div class="field"><label for="<?php echo esc_attr( $id ); ?>-email"><?php esc_html_e( 'Email', 'acrepairfortlauderdale' ); ?></label><input id="<?php echo esc_attr( $id ); ?>-email" name="email" type="email" autocomplete="email" maxlength="150"></div>
      <div class="field"><label for="<?php echo esc_attr( $id ); ?>-service"><?php esc_html_e( 'Service needed', 'acrepairfortlauderdale' ); ?></label><select id="<?php echo esc_attr( $id ); ?>-service" name="service"><?php echo $options; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?></select></div>
    </div>
    <div class="field"><label for="<?php echo esc_attr( $id ); ?>-msg"><?php esc_html_e( 'How can we help?', 'acrepairfortlauderdale' ); ?></label><textarea id="<?php echo esc_attr( $id ); ?>-msg" name="message" maxlength="5000"></textarea></div>
    <div class="btn-row"><button class="btn btn--primary" type="submit"><?php esc_html_e( 'Send request', 'acrepairfortlauderdale' ); ?></button></div>
    <p class="form__note"><?php esc_html_e( 'Fields marked', 'acrepairfortlauderdale' ); ?> <span class="req">*</span> <?php esc_html_e( 'are required. For emergencies call', 'acrepairfortlauderdale' ); ?> <a href="<?php echo $tel; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>"><?php echo esc_html( $phone ); ?></a>.</p>
    <p class="form__status<?php echo $status ? ' is-visible' : ''; ?>" role="status" aria-live="polite"><?php echo esc_html( $status ); ?></p>
  </form>
</div>
	<?php
	return trim( ob_get_clean() );
}
add_shortcode( 'acrfl_estimate_form', 'acrfl_estimate_form_shortcode' );

/**
 * Sends the answer: JSON for the page script, or back to the page without JavaScript.
 *
 * @param int    $status HTTP status.
 * @param string $code   Result code.
 * @param string $form   Form id.
 */
function acrfl_form_finish( $status, $code, $form ) {
	$accept = isset( $_SERVER['HTTP_ACCEPT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_ACCEPT'] ) ) : '';
	if ( false !== strpos( $accept, 'application/json' ) ) {
		wp_send_json(
			array(
				'ok'      => 'sent' === $code,
				'message' => acrfl_form_message( $code ),
			),
			$status
		);
	}
	$back = wp_get_referer();
	$back = $back ? $back : home_url( '/' );
	$back = add_query_arg(
		array(
			'estimate' => $code,
			'form'     => $form,
		),
		remove_query_arg( array( 'estimate', 'form' ), strtok( $back, '#' ) )
	);
	wp_safe_redirect( $back . '#' . $form, 303 );
	exit;
}

/**
 * Handles a sent form.
 */
function acrfl_handle_estimate() {
	$form = isset( $_POST['form_id'] ) ? sanitize_html_class( wp_unslash( $_POST['form_id'] ), 'estimate-form' ) : 'estimate-form'; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- the nonce is checked just below; this only names the form for the reply.

	if ( ! isset( $_POST['_acrfl_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_acrfl_nonce'] ) ), 'acrfl_estimate' ) ) {
		acrfl_form_finish( 403, 'expired', $form );
	}

	// Hidden field that people never see; only spam bots fill it in. They are told it worked.
	if ( ! empty( $_POST['website'] ) ) {
		acrfl_form_finish( 200, 'sent', $form );
	}

	// At most 5 requests in 10 minutes from one connection.
	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key   = 'acrfl_rl_' . md5( $ip . wp_salt( 'nonce' ) );
	$count = (int) get_transient( $key );
	if ( $count >= 5 ) {
		acrfl_form_finish( 429, 'busy', $form );
	}

	$field = function ( $name, $max, $multiline = false ) {
		$value = isset( $_POST[ $name ] ) && is_string( $_POST[ $name ] ) ? wp_unslash( $_POST[ $name ] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- nonce checked above; cleaned on the next line.
		$value = $multiline ? sanitize_textarea_field( $value ) : sanitize_text_field( $value );
		return mb_substr( $value, 0, $max );
	};
	$name    = $field( 'name', 100 );
	$phone   = $field( 'phone', 40 );
	$email   = $field( 'email', 150 );
	$service = $field( 'service', 80 );
	$message = $field( 'message', 5000, true );

	if ( '' === $name || '' === $phone ) {
		acrfl_form_finish( 422, 'missing', $form );
	}
	if ( '' !== $email && ! is_email( $email ) ) {
		acrfl_form_finish( 422, 'email', $form );
	}
	if ( ! in_array( $service, acrfl_form_services(), true ) ) {
		$service = __( 'Other', 'acrepairfortlauderdale' );
	}
	set_transient( $key, $count + 1, 10 * MINUTE_IN_SECONDS );

	$page = wp_get_referer();
	$body = __( 'New request from the website', 'acrepairfortlauderdale' ) . "\n\n"
		. __( 'Name:', 'acrepairfortlauderdale' ) . ' ' . $name . "\n"
		. __( 'Phone:', 'acrepairfortlauderdale' ) . ' ' . $phone . "\n"
		. __( 'Email:', 'acrepairfortlauderdale' ) . ' ' . ( '' !== $email ? $email : __( 'not given', 'acrepairfortlauderdale' ) ) . "\n"
		. __( 'Service needed:', 'acrepairfortlauderdale' ) . ' ' . $service . "\n"
		. __( 'Sent from:', 'acrepairfortlauderdale' ) . ' ' . ( $page ? $page : home_url( '/' ) ) . "\n\n"
		. __( 'Message:', 'acrepairfortlauderdale' ) . "\n" . ( '' !== $message ? $message : __( 'none', 'acrepairfortlauderdale' ) ) . "\n";

	// Keep a copy in the admin.
	$entry = wp_insert_post(
		array(
			'post_type'    => 'acrfl_request',
			'post_status'  => 'private',
			'post_title'   => $name . ' – ' . $service,
			'post_content' => $message,
			'meta_input'   => array(
				'_acrfl_phone'   => $phone,
				'_acrfl_email'   => $email,
				'_acrfl_service' => $service,
				'_acrfl_page'    => $page ? esc_url_raw( $page ) : '',
			),
		),
		true
	);

	$to      = acrfl_opt( 'form_email' );
	$to      = is_email( $to ) ? $to : get_option( 'admin_email' );
	$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
	if ( '' !== $email ) {
		$headers[] = 'Reply-To: ' . $email;
	}
	$sent = wp_mail( $to, __( 'Website estimate request', 'acrepairfortlauderdale' ), $body, $headers );

	if ( ! is_wp_error( $entry ) ) {
		update_post_meta( $entry, '_acrfl_mail_sent', $sent ? 'yes' : 'no' );
	}
	if ( ! $sent && is_wp_error( $entry ) ) {
		acrfl_form_finish( 500, 'error', $form );
	}
	acrfl_form_finish( 200, 'sent', $form );
}
add_action( 'admin_post_nopriv_acrfl_estimate', 'acrfl_handle_estimate' );
add_action( 'admin_post_acrfl_estimate', 'acrfl_handle_estimate' );

/**
 * "Estimate requests" in the admin (private, read only).
 */
function acrfl_register_request_type() {
	register_post_type(
		'acrfl_request',
		array(
			'labels'          => array(
				'name'          => __( 'Estimate requests', 'acrepairfortlauderdale' ),
				'singular_name' => __( 'Estimate request', 'acrepairfortlauderdale' ),
				'edit_item'     => __( 'Estimate request', 'acrepairfortlauderdale' ),
				'search_items'  => __( 'Search requests', 'acrepairfortlauderdale' ),
				'not_found'     => __( 'No requests yet.', 'acrepairfortlauderdale' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'show_in_rest'    => false,
			'menu_icon'       => 'dashicons-email-alt',
			'menu_position'   => 26,
			'supports'        => array( 'title', 'editor' ),
			'capability_type' => 'page',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
			'rewrite'         => false,
			'query_var'       => false,
		)
	);
}
add_action( 'init', 'acrfl_register_request_type' );

/**
 * List columns for requests.
 *
 * @param array $cols Columns.
 * @return array
 */
function acrfl_request_columns( $cols ) {
	return array(
		'cb'            => $cols['cb'],
		'title'         => __( 'Name and service', 'acrepairfortlauderdale' ),
		'acrfl_phone'   => __( 'Phone', 'acrepairfortlauderdale' ),
		'acrfl_email'   => __( 'Email', 'acrepairfortlauderdale' ),
		'acrfl_mail'    => __( 'Emailed', 'acrepairfortlauderdale' ),
		'date'          => $cols['date'],
	);
}
add_filter( 'manage_acrfl_request_posts_columns', 'acrfl_request_columns' );

/**
 * Prints a request column.
 *
 * @param string $col     Column.
 * @param int    $post_id Request.
 */
function acrfl_request_column( $col, $post_id ) {
	if ( 'acrfl_phone' === $col ) {
		echo esc_html( get_post_meta( $post_id, '_acrfl_phone', true ) );
	} elseif ( 'acrfl_email' === $col ) {
		echo esc_html( get_post_meta( $post_id, '_acrfl_email', true ) );
	} elseif ( 'acrfl_mail' === $col ) {
		echo 'no' === get_post_meta( $post_id, '_acrfl_mail_sent', true ) ? esc_html__( 'No (check mail settings)', 'acrepairfortlauderdale' ) : esc_html__( 'Yes', 'acrepairfortlauderdale' );
	}
}
add_action( 'manage_acrfl_request_posts_custom_column', 'acrfl_request_column', 10, 2 );

/**
 * Shows the contact details on a request's screen.
 */
function acrfl_request_meta_box() {
	add_meta_box(
		'acrfl_request_details',
		__( 'Contact details', 'acrepairfortlauderdale' ),
		function ( $post ) {
			$rows = array(
				__( 'Phone', 'acrepairfortlauderdale' )          => get_post_meta( $post->ID, '_acrfl_phone', true ),
				__( 'Email', 'acrepairfortlauderdale' )          => get_post_meta( $post->ID, '_acrfl_email', true ),
				__( 'Service needed', 'acrepairfortlauderdale' ) => get_post_meta( $post->ID, '_acrfl_service', true ),
				__( 'Sent from', 'acrepairfortlauderdale' )      => get_post_meta( $post->ID, '_acrfl_page', true ),
			);
			echo '<table class="form-table" role="presentation">';
			foreach ( $rows as $label => $value ) {
				printf( '<tr><th>%s</th><td>%s</td></tr>', esc_html( $label ), esc_html( $value ) );
			}
			echo '</table>';
		},
		'acrfl_request',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes_acrfl_request', 'acrfl_request_meta_box' );

/**
 * Warns admins when a recent request could not be emailed (the site's mail is not set up).
 */
function acrfl_mail_failed_notice() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'edit-acrfl_request' ), true ) ) {
		return;
	}
	$failed = get_posts(
		array(
			'post_type'   => 'acrfl_request',
			'post_status' => 'private',
			'numberposts' => 1,
			'fields'      => 'ids',
			'date_query'  => array( array( 'after' => '14 days ago' ) ),
			'meta_key'    => '_acrfl_mail_sent', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- small admin-only query.
			'meta_value'  => 'no', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- small admin-only query.
		)
	);
	if ( $failed ) {
		printf(
			'<div class="notice notice-warning"><p>%s <a href="%s">%s</a></p></div>',
			esc_html__( 'Some estimate requests could not be emailed, so this site\'s email sending is not working. The requests are kept here:', 'acrepairfortlauderdale' ),
			esc_url( admin_url( 'edit.php?post_type=acrfl_request' ) ),
			esc_html__( 'Estimate requests', 'acrepairfortlauderdale' )
		);
	}
}
add_action( 'admin_notices', 'acrfl_mail_failed_notice' );
