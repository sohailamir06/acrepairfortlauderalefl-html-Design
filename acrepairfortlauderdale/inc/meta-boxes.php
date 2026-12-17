<?php
/**
 * "Search engine" box on pages and articles: SEO title and meta description.
 *
 * @package acrepairfortlauderdale
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the fields so only people who may edit the post can change them.
 */
function acrfl_register_meta() {
	foreach ( array( 'post', 'page' ) as $type ) {
		foreach ( array( '_acrfl_seo_title', '_acrfl_seo_description' ) as $key ) {
			register_post_meta(
				$type,
				$key,
				array(
					'type'              => 'string',
					'single'            => true,
					'show_in_rest'      => false,
					'sanitize_callback' => 'sanitize_text_field',
					'auth_callback'     => function ( $allowed, $meta_key, $post_id ) {
						return current_user_can( 'edit_post', $post_id );
					},
				)
			);
		}
	}
}
add_action( 'init', 'acrfl_register_meta' );

/**
 * Adds the box (not when an SEO plugin is active).
 */
function acrfl_add_seo_box() {
	if ( acrfl_seo_plugin_active() ) {
		return;
	}
	add_meta_box( 'acrfl_seo', __( 'Search engine', 'acrepairfortlauderdale' ), 'acrfl_seo_box', array( 'post', 'page' ), 'normal', 'low' );
}
add_action( 'add_meta_boxes', 'acrfl_add_seo_box' );

/**
 * Prints the box.
 *
 * @param WP_Post $post Post.
 */
function acrfl_seo_box( $post ) {
	wp_nonce_field( 'acrfl_seo_save', 'acrfl_seo_nonce' );
	$title = get_post_meta( $post->ID, '_acrfl_seo_title', true );
	$desc  = get_post_meta( $post->ID, '_acrfl_seo_description', true );
	?>
	<p>
		<label for="acrfl_seo_title"><strong><?php esc_html_e( 'Title in search results and the browser tab', 'acrepairfortlauderdale' ); ?></strong></label><br>
		<input type="text" class="widefat" id="acrfl_seo_title" name="acrfl_seo_title" value="<?php echo esc_attr( $title ); ?>" maxlength="200">
		<span class="description"><?php esc_html_e( 'Leave empty to use the page title.', 'acrepairfortlauderdale' ); ?></span>
	</p>
	<p>
		<label for="acrfl_seo_description"><strong><?php esc_html_e( 'Description in search results', 'acrepairfortlauderdale' ); ?></strong></label><br>
		<textarea class="widefat" id="acrfl_seo_description" name="acrfl_seo_description" rows="3" maxlength="320"><?php echo esc_textarea( $desc ); ?></textarea>
		<span class="description"><?php esc_html_e( 'About 150 characters. Leave empty to use the excerpt.', 'acrepairfortlauderdale' ); ?></span>
	</p>
	<?php
}

/**
 * Saves the box.
 *
 * @param int $post_id Post.
 */
function acrfl_save_seo_box( $post_id ) {
	if ( ! isset( $_POST['acrfl_seo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['acrfl_seo_nonce'] ) ), 'acrfl_seo_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$fields = array(
		'acrfl_seo_title'       => '_acrfl_seo_title',
		'acrfl_seo_description' => '_acrfl_seo_description',
	);
	foreach ( $fields as $field => $key ) {
		$value = isset( $_POST[ $field ] ) ? sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) : '';
		if ( '' === $value ) {
			delete_post_meta( $post_id, $key );
		} else {
			update_post_meta( $post_id, $key, $value );
		}
	}
}
add_action( 'save_post', 'acrfl_save_seo_box' );
