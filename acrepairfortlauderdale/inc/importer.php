<?php
/**
 * Appearance > Site setup: imports the pages, articles, photos and menus of the HTML site.
 * It runs in small steps (AJAX) so it also works on hosts with short time limits,
 * and it can be run again safely: what already exists is kept unless "Update" is ticked.
 *
 * @package acrepairfortlauderdale
 */

defined( 'ABSPATH' ) || exit;

const ACRFL_MEDIA_CHUNK = 4;
const ACRFL_POST_CHUNK  = 20;

/**
 * Adds the admin page.
 */
function acrfl_setup_menu() {
	add_theme_page( __( 'Site setup', 'acrepairfortlauderdale' ), __( 'Site setup', 'acrepairfortlauderdale' ), 'manage_options', 'acrfl-setup', 'acrfl_setup_page' );
}
add_action( 'admin_menu', 'acrfl_setup_menu' );

/**
 * Reminder after the theme is activated, until the content is imported.
 */
function acrfl_setup_notice() {
	if ( get_option( 'acrfl_imported' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( $screen && 'appearance_page_acrfl-setup' === $screen->id ) {
		return;
	}
	printf(
		'<div class="notice notice-info"><p>%s <a class="button button-primary" href="%s">%s</a></p></div>',
		esc_html__( 'AC Repair Fort Lauderdale theme: import the pages, articles and menus of the site in one step.', 'acrepairfortlauderdale' ),
		esc_url( admin_url( 'themes.php?page=acrfl-setup' ) ),
		esc_html__( 'Open Site setup', 'acrepairfortlauderdale' )
	);
}
add_action( 'admin_notices', 'acrfl_setup_notice' );

/**
 * Reads one of the theme's content files.
 *
 * @param string $name File name without .json.
 * @return array
 */
function acrfl_import_data( $name ) {
	static $cache = array();
	if ( ! isset( $cache[ $name ] ) ) {
		$data           = wp_json_file_decode( ACRFL_DIR . '/inc/content/' . $name . '.json', array( 'associative' => true ) );
		$cache[ $name ] = is_array( $data ) ? $data : array();
	}
	return $cache[ $name ];
}

/**
 * Prints the admin page.
 */
function acrfl_setup_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$done = get_option( 'acrfl_imported' );
	wp_enqueue_script( 'acrfl-import', get_theme_file_uri( 'assets/js/admin-import.js' ), array(), acrfl_asset_ver( 'assets/js/admin-import.js' ), true );
	wp_localize_script(
		'acrfl-import',
		'acrflImport',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'acrfl_import' ),
			'doneUrl' => home_url( '/' ),
			'text'    => array(
				'working' => __( 'Importing… please keep this page open.', 'acrepairfortlauderdale' ),
				'done'    => __( 'Finished. Your site is ready.', 'acrepairfortlauderdale' ),
				'view'    => __( 'View the site', 'acrepairfortlauderdale' ),
				'failed'  => __( 'The import stopped with an error. You can run it again: finished parts are kept.', 'acrepairfortlauderdale' ),
			),
		)
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Site setup', 'acrepairfortlauderdale' ); ?></h1>
		<?php if ( $done ) : ?>
			<div class="notice notice-success inline"><p><?php esc_html_e( 'The site content has been imported. You can run the import again at any time: what already exists is kept unless you tick "Update".', 'acrepairfortlauderdale' ); ?></p></div>
		<?php endif; ?>
		<p><?php esc_html_e( 'This creates everything the HTML site had, so the WordPress site looks and works the same:', 'acrepairfortlauderdale' ); ?></p>
		<ul style="list-style:disc;padding-left:20px">
			<li><?php echo esc_html( sprintf( /* translators: %d: number of pages */ __( '%d pages (Home, the three service pages, Contact Us, Client Testimonials and Blog). Each section of a page is a Custom HTML block you can edit.', 'acrepairfortlauderdale' ), count( acrfl_import_data( 'pages' ) ) ) ); ?></li>
			<li><?php echo esc_html( sprintf( /* translators: %d: number of articles */ __( '%d blog articles with their dates, tags and photos (the photos go into the Media Library).', 'acrepairfortlauderdale' ), count( acrfl_import_data( 'posts' ) ) ) ); ?></li>
			<li><?php esc_html_e( 'The main menu and the two footer menus, the home page and the blog page settings.', 'acrepairfortlauderdale' ); ?></li>
		</ul>
		<?php if ( ! current_user_can( 'unfiltered_html' ) ) : ?>
			<div class="notice notice-error inline"><p><?php esc_html_e( 'Your account may not save full HTML (unfiltered_html), so the page sections would lose their forms, icons and maps. Please ask a super admin to run the import.', 'acrepairfortlauderdale' ); ?></p></div>
		<?php else : ?>
		<form id="acrfl-import-form">
			<p><label><input type="checkbox" name="permalinks" value="1" checked> <?php esc_html_e( 'Set permalinks to "Post name" (/air-conditioning/, /contact-us/ …), the same addresses as the live site. Recommended.', 'acrepairfortlauderdale' ); ?></label></p>
			<p><label><input type="checkbox" name="cleanup" value="1" checked> <?php esc_html_e( 'Move the WordPress sample post ("Hello world!") and "Sample Page" to the trash.', 'acrepairfortlauderdale' ); ?></label></p>
			<p><label><input type="checkbox" name="sitename" value="1" checked> <?php esc_html_e( 'Set the site title to "AC Repair Fort Lauderdale" (used in the footer and browser tabs).', 'acrepairfortlauderdale' ); ?></label></p>
			<p><label><input type="checkbox" name="overwrite" value="1"> <?php esc_html_e( 'Update pages and articles that already exist with the theme\'s original content (your changes to them are replaced).', 'acrepairfortlauderdale' ); ?></label></p>
			<p><button type="submit" class="button button-primary button-hero"><?php esc_html_e( 'Import site content', 'acrepairfortlauderdale' ); ?></button></p>
		</form>
		<div id="acrfl-import-status" hidden>
			<p><progress max="100" value="0" style="width:100%;max-width:600px"></progress></p>
			<p class="acrfl-import-msg"></p>
			<ol class="acrfl-import-log" style="max-height:320px;overflow:auto;background:#fff;border:1px solid #c3c4c7;padding:8px 8px 8px 32px"></ol>
		</div>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Replaces the {{home}} and {{theme}} placeholders of the content files.
 *
 * @param string $html Content.
 * @return string
 */
function acrfl_import_tokens( $html ) {
	$map  = get_option( 'acrfl_import_media', array() );
	$html = preg_replace_callback(
		'/\{\{img:([^}]+)\}\}/',
		function ( $m ) use ( $map ) {
			$url = ! empty( $map[ $m[1] ] ) ? wp_get_attachment_url( $map[ $m[1] ] ) : false;
			return $url ? $url : get_theme_file_uri( $m[1] );
		},
		$html
	);
	return str_replace( array( '{{home}}', '{{theme}}' ), array( untrailingslashit( home_url() ), get_template_directory_uri() ), $html );
}

/**
 * AJAX: runs one step of the import.
 */
function acrfl_ajax_import() {
	check_ajax_referer( 'acrfl_import', 'nonce' );
	if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'unfiltered_html' ) ) {
		wp_send_json_error( array( 'message' => __( 'You are not allowed to do this.', 'acrepairfortlauderdale' ) ), 403 );
	}
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 300 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged -- not allowed on some hosts; the steps are small anyway.
	}
	wp_raise_memory_limit( 'admin' );

	$step   = isset( $_POST['step'] ) ? sanitize_key( wp_unslash( $_POST['step'] ) ) : 'start';
	$offset = isset( $_POST['offset'] ) ? absint( $_POST['offset'] ) : 0;
	$opts   = array();
	foreach ( array( 'permalinks', 'cleanup', 'sitename', 'overwrite' ) as $opt ) {
		$opts[ $opt ] = ! empty( $_POST[ $opt ] );
	}

	switch ( $step ) {
		case 'start':
			$result = acrfl_import_start( $opts );
			break;
		case 'pages':
			$result = acrfl_import_pages( $opts );
			break;
		case 'media':
			$result = acrfl_import_media( $offset );
			break;
		case 'posts':
			$result = acrfl_import_posts( $offset, $opts );
			break;
		case 'menus':
			$result = acrfl_import_menus();
			break;
		case 'finish':
			$result = acrfl_import_finish();
			break;
		default:
			wp_send_json_error( array( 'message' => 'Unknown step.' ), 400 );
	}
	wp_send_json_success( $result );
}
add_action( 'wp_ajax_acrfl_import', 'acrfl_ajax_import' );

/**
 * Step 1: permalinks, sample content, the "Blog" category.
 *
 * @param array $opts Options.
 * @return array
 */
function acrfl_import_start( $opts ) {
	$log = array();
	if ( $opts['permalinks'] ) {
		global $wp_rewrite;
		$wp_rewrite->set_permalink_structure( '/%postname%/' );
		$log[] = __( 'Permalinks set to "Post name".', 'acrepairfortlauderdale' );
	}
	if ( $opts['sitename'] ) {
		update_option( 'blogname', 'AC Repair Fort Lauderdale' );
		$log[] = __( 'Site title set.', 'acrepairfortlauderdale' );
	}
	if ( $opts['cleanup'] ) {
		$hello  = acrfl_find_post( 'hello-world', 'post' );
		$sample = acrfl_find_post( 'sample-page', 'page' );
		foreach ( array( $hello, $sample ) as $p ) {
			if ( $p && 'trash' !== $p->post_status ) {
				wp_trash_post( $p->ID );
				/* translators: %s: title */
				$log[] = sprintf( __( 'Moved "%s" to the trash.', 'acrepairfortlauderdale' ), $p->post_title );
			}
		}
	}
	$term = term_exists( 'blog', 'category' );
	if ( ! $term ) {
		$term = wp_insert_term( 'Blog', 'category', array( 'slug' => 'blog' ) );
	}
	if ( ! is_wp_error( $term ) ) {
		update_option( 'default_category', (int) $term['term_id'] );
		$log[] = __( 'Category "Blog" ready.', 'acrepairfortlauderdale' );
	}
	return array(
		'next'     => 'pages',
		'offset'   => 0,
		'progress' => 3,
		'log'      => $log,
	);
}

/**
 * Step 2: pages, home page and blog page.
 *
 * @param array $opts Options.
 * @return array
 */
function acrfl_import_pages( $opts ) {
	$log = array();
	$ids = array();
	foreach ( acrfl_import_data( 'pages' ) as $i => $p ) {
		$existing = acrfl_find_post( $p['slug'], 'page', array( 'publish', 'draft', 'pending', 'private', 'future', 'trash' ) );
		if ( $existing && 'trash' !== $existing->post_status && ! $opts['overwrite'] ) {
			$ids[ $p['slug'] ] = $existing->ID;
			/* translators: %s: page title */
			$log[] = sprintf( __( 'Page "%s" already exists, kept.', 'acrepairfortlauderdale' ), $p['title'] );
			continue;
		}
		$args = array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'post_title'     => $p['title'],
			'post_name'      => $p['slug'],
			'post_content'   => acrfl_import_tokens( $p['content'] ),
			'menu_order'     => $i,
			'comment_status' => 'closed',
			'ping_status'    => 'closed',
		);
		if ( $existing ) {
			$args['ID'] = $existing->ID;
		}
		$id = wp_insert_post( wp_slash( $args ), true );
		if ( is_wp_error( $id ) ) {
			$log[] = $p['title'] . ': ' . $id->get_error_message();
			continue;
		}
		if ( $existing && 'trash' === $existing->post_status ) {
			wp_untrash_post( $id );
			wp_update_post( array( 'ID' => $id, 'post_status' => 'publish', 'post_name' => $p['slug'] ) );
		}
		update_post_meta( $id, '_acrfl_seo_title', $p['seo_title'] );
		update_post_meta( $id, '_acrfl_seo_description', $p['description'] );
		update_post_meta( $id, '_wp_page_template', $p['template'] ? $p['template'] : 'default' );
		$ids[ $p['slug'] ] = $id;
		/* translators: %s: page title */
		$log[] = sprintf( $existing ? __( 'Page "%s" updated.', 'acrepairfortlauderdale' ) : __( 'Page "%s" created.', 'acrepairfortlauderdale' ), $p['title'] );
	}
	if ( ! empty( $ids['home'] ) && ! empty( $ids['blog'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['home'] );
		update_option( 'page_for_posts', $ids['blog'] );
		$log[] = __( 'Home page and blog page set (Settings > Reading).', 'acrepairfortlauderdale' );
	}
	return array(
		'next'     => 'media',
		'offset'   => 0,
		'progress' => 8,
		'log'      => $log,
	);
}

/**
 * Step 3: article photos into the Media Library, a few at a time.
 *
 * @param int $offset First photo of this step.
 * @return array
 */
function acrfl_import_media( $offset ) {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$all = acrfl_import_data( 'media' );
	$map = get_option( 'acrfl_import_media', array() );
	$log = array();
	foreach ( array_slice( $all, $offset, ACRFL_MEDIA_CHUNK ) as $m ) {
		$file = $m['file'];
		if ( ! empty( $map[ $file ] ) && get_post( $map[ $file ] ) ) {
			continue;
		}
		$found = get_posts(
			array(
				'post_type'   => 'attachment',
				'post_status' => 'inherit',
				'numberposts' => 1,
				'fields'      => 'ids',
				'meta_key'    => '_acrfl_source', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- one-time import.
				'meta_value'  => $file, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- one-time import.
			)
		);
		if ( $found ) {
			$map[ $file ] = $found[0];
			continue;
		}
		$path = ACRFL_DIR . '/' . $file;
		if ( ! file_exists( $path ) ) {
			$log[] = 'Missing: ' . $file;
			continue;
		}
		$tmp = wp_tempnam( basename( $path ) );
		copy( $path, $tmp );
		// A photo's own address must not take the address of an article with the same name.
		$id = media_handle_sideload(
			array(
				'name'     => basename( $path ),
				'tmp_name' => $tmp,
			),
			0,
			null,
			array( 'post_name' => sanitize_title( pathinfo( $path, PATHINFO_FILENAME ) ) . '-photo' )
		);
		if ( is_wp_error( $id ) ) {
			wp_delete_file( $tmp );
			$log[] = basename( $path ) . ': ' . $id->get_error_message();
			continue;
		}
		update_post_meta( $id, '_acrfl_source', $file );
		if ( '' !== $m['alt'] ) {
			update_post_meta( $id, '_wp_attachment_image_alt', $m['alt'] );
		}
		$map[ $file ] = $id;
	}
	update_option( 'acrfl_import_media', $map, false );

	$next = $offset + ACRFL_MEDIA_CHUNK;
	/* translators: 1: photos done, 2: all photos */
	$log[] = sprintf( __( 'Photos: %1$d of %2$d.', 'acrepairfortlauderdale' ), min( $next, count( $all ) ), count( $all ) );
	return array(
		'next'     => $next < count( $all ) ? 'media' : 'posts',
		'offset'   => $next < count( $all ) ? $next : 0,
		'progress' => 8 + (int) round( 52 * min( $next, count( $all ) ) / max( 1, count( $all ) ) ),
		'log'      => $log,
	);
}

/**
 * Step 4: articles, a few at a time.
 *
 * @param int   $offset First article of this step.
 * @param array $opts   Options.
 * @return array
 */
function acrfl_import_posts( $offset, $opts ) {
	global $wpdb;
	$all  = acrfl_import_data( 'posts' );
	$map  = get_option( 'acrfl_import_media', array() );
	$cat  = (int) get_option( 'default_category' );
	$log  = array();
	$made = 0;
	wp_defer_term_counting( true );
	foreach ( array_slice( $all, $offset, ACRFL_POST_CHUNK ) as $p ) {
		$existing = acrfl_find_post( $p['slug'], 'post', array( 'publish', 'draft', 'pending', 'private', 'future', 'trash' ) );
		if ( $existing && 'trash' !== $existing->post_status && ! $opts['overwrite'] ) {
			continue;
		}
		$args = array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'post_title'     => $p['title'],
			'post_name'      => $p['slug'],
			'post_content'   => acrfl_import_tokens( $p['content'] ),
			'post_excerpt'   => $p['excerpt'],
			'post_date'      => $p['date'],
			'post_date_gmt'  => $p['date_gmt'],
			'comment_status' => 'closed',
			'ping_status'    => 'closed',
			'post_category'  => $cat ? array( $cat ) : array(),
			'tags_input'     => $p['tags'],
			'meta_input'     => array(
				'_acrfl_seo_title'       => $p['seo_title'],
				'_acrfl_seo_description' => $p['description'],
				'_acrfl_read_minutes'    => (int) $p['minutes'],
				'_acrfl_raw_html'        => 1,
			),
		);
		if ( '' !== $p['image_alt'] ) {
			$args['meta_input']['_acrfl_image_alt'] = $p['image_alt'];
		}
		if ( $existing ) {
			$args['ID'] = $existing->ID;
		}
		$id = wp_insert_post( wp_slash( $args ), true );
		if ( is_wp_error( $id ) ) {
			$log[] = $p['title'] . ': ' . $id->get_error_message();
			continue;
		}
		if ( $existing && 'trash' === $existing->post_status ) {
			wp_untrash_post( $id );
			wp_update_post( array( 'ID' => $id, 'post_status' => 'publish', 'post_name' => $p['slug'] ) );
		}
		if ( ! empty( $map[ $p['image'] ] ) ) {
			set_post_thumbnail( $id, $map[ $p['image'] ] );
		}
		// Keep the live site's "last updated" date.
		$wpdb->update( // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- WordPress has no API to set the modified date.
			$wpdb->posts,
			array(
				'post_modified'     => $p['modified'],
				'post_modified_gmt' => $p['modified_gmt'],
			),
			array( 'ID' => $id )
		);
		clean_post_cache( $id );
		++$made;
	}
	wp_defer_term_counting( false );

	$next = $offset + ACRFL_POST_CHUNK;
	/* translators: 1: articles done, 2: all articles */
	$log[] = sprintf( __( 'Articles: %1$d of %2$d.', 'acrepairfortlauderdale' ), min( $next, count( $all ) ), count( $all ) );
	return array(
		'next'     => $next < count( $all ) ? 'posts' : 'menus',
		'offset'   => $next < count( $all ) ? $next : 0,
		'progress' => 60 + (int) round( 35 * min( $next, count( $all ) ) / max( 1, count( $all ) ) ),
		'log'      => $log,
	);
}

/**
 * Step 5: menus.
 *
 * @return array
 */
function acrfl_import_menus() {
	$log  = array();
	$menu = array(
		'primary'       => array(
			__( 'Main menu', 'acrepairfortlauderdale' ),
			array(
				'home'              => __( 'Home', 'acrepairfortlauderdale' ),
				'air-conditioning'  => __( 'Air Conditioning', 'acrepairfortlauderdale' ),
				'air-duct-cleaning' => __( 'Air Duct Cleaning', 'acrepairfortlauderdale' ),
				'heat-pump-repair'  => __( 'Heat Pump Repair', 'acrepairfortlauderdale' ),
				'blog'              => __( 'Blog', 'acrepairfortlauderdale' ),
				'contact-us'        => __( 'Contact Us', 'acrepairfortlauderdale' ),
			),
		),
		'footer'        => array(
			__( 'Footer services', 'acrepairfortlauderdale' ),
			array(
				'air-conditioning'  => __( 'Air Conditioning', 'acrepairfortlauderdale' ),
				'air-duct-cleaning' => __( 'Air Duct Cleaning', 'acrepairfortlauderdale' ),
				'heat-pump-repair'  => __( 'Heat Pump Repair', 'acrepairfortlauderdale' ),
				'testimonials'      => __( 'Client Testimonials', 'acrepairfortlauderdale' ),
				'blog'              => __( 'Blog', 'acrepairfortlauderdale' ),
			),
		),
		'footer-bottom' => array(
			__( 'Footer bottom line', 'acrepairfortlauderdale' ),
			array( 'contact-us' => __( 'Contact us', 'acrepairfortlauderdale' ) ),
		),
	);
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	foreach ( $menu as $location => $def ) {
		list( $name, $items ) = $def;
		$obj = wp_get_nav_menu_object( $name );
		if ( $obj ) {
			$menu_id = $obj->term_id;
			/* translators: %s: menu name */
			$log[] = sprintf( __( 'Menu "%s" already exists, kept.', 'acrepairfortlauderdale' ), $name );
		} else {
			$menu_id = wp_create_nav_menu( $name );
			if ( is_wp_error( $menu_id ) ) {
				$log[] = $name . ': ' . $menu_id->get_error_message();
				continue;
			}
			$order = 1;
			foreach ( $items as $slug => $title ) {
				$page = acrfl_find_post( $slug, 'page' );
				if ( ! $page ) {
					continue;
				}
				wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'     => $title,
						'menu-item-object'    => 'page',
						'menu-item-object-id' => $page->ID,
						'menu-item-type'      => 'post_type',
						'menu-item-status'    => 'publish',
						'menu-item-position'  => $order++,
					)
				);
			}
			/* translators: %s: menu name */
			$log[] = sprintf( __( 'Menu "%s" created.', 'acrepairfortlauderdale' ), $name );
		}
		$locations[ $location ] = $menu_id;
	}
	set_theme_mod( 'nav_menu_locations', $locations );
	return array(
		'next'     => 'finish',
		'offset'   => 0,
		'progress' => 98,
		'log'      => $log,
	);
}

/**
 * Step 6: done.
 *
 * @return array
 */
function acrfl_import_finish() {
	flush_rewrite_rules( false );
	update_option( 'acrfl_imported', ACRFL_VERSION );
	return array(
		'next'     => '',
		'offset'   => 0,
		'progress' => 100,
		'log'      => array( __( 'All done.', 'acrepairfortlauderdale' ) ),
	);
}
