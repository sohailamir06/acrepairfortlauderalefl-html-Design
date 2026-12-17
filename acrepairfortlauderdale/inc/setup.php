<?php
/**
 * Theme supports, menus, scripts and styles, and content filters.
 *
 * @package acrepairfortlauderdale
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers theme features.
 */
function acrfl_setup() {
	load_theme_textdomain( 'acrepairfortlauderdale', ACRFL_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 77,
			'width'       => 359,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );

	// The editor previews the Custom HTML sections with the site's own styles.
	add_theme_support( 'editor-styles' );
	add_editor_style( array( 'assets/css/fonts.css', 'assets/css/style.css' ) );

	register_nav_menus(
		array(
			'primary'       => __( 'Main menu (header and mobile menu)', 'acrepairfortlauderdale' ),
			'footer'        => __( 'Footer: Services', 'acrepairfortlauderdale' ),
			'footer-bottom' => __( 'Footer: bottom line', 'acrepairfortlauderdale' ),
		)
	);
}
add_action( 'after_setup_theme', 'acrfl_setup' );

/**
 * Width of the article text column, for embeds.
 */
function acrfl_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'acrfl_content_width', 820 );
}
add_action( 'after_setup_theme', 'acrfl_content_width', 0 );

/**
 * Version string for a theme file, so browsers reload it after a change.
 *
 * @param string $rel Path inside the theme.
 * @return string
 */
function acrfl_asset_ver( $rel ) {
	$file = ACRFL_DIR . '/' . $rel;
	return file_exists( $file ) ? ACRFL_VERSION . '.' . filemtime( $file ) : ACRFL_VERSION;
}

/**
 * Loads the design's CSS and JavaScript.
 */
function acrfl_assets() {
	wp_enqueue_style( 'acrfl-fonts', get_theme_file_uri( 'assets/css/fonts.css' ), array(), acrfl_asset_ver( 'assets/css/fonts.css' ) );
	wp_enqueue_style( 'acrfl-style', get_theme_file_uri( 'assets/css/style.css' ), array( 'acrfl-fonts' ), acrfl_asset_ver( 'assets/css/style.css' ) );
	wp_enqueue_style( 'acrfl-wp', get_stylesheet_uri(), array( 'acrfl-style' ), acrfl_asset_ver( 'style.css' ) );

	wp_enqueue_script(
		'acrfl-main',
		get_theme_file_uri( 'assets/js/main.js' ),
		array(),
		acrfl_asset_ver( 'assets/js/main.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'acrfl_assets' );

/**
 * Speed: the main font files are fetched early, and the first banner photo too.
 */
function acrfl_preload() {
	foreach ( array( 'lato-400-latin', 'ubuntu-700-latin' ) as $font ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( get_theme_file_uri( 'assets/fonts/' . $font . '.woff2' ) ) );
	}
	if ( is_front_page() && ! is_home() ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post && preg_match( '#<img class="hero__img[^"]*is-active" src="([^"]+)"#', $post->post_content, $m ) ) {
			printf( '<link rel="preload" as="image" href="%s">' . "\n", esc_url( str_replace( '{{theme}}', get_template_directory_uri(), $m[1] ) ) );
		}
	}
}
add_action( 'wp_head', 'acrfl_preload', 2 );

/**
 * The theme's own icon is used until a Site Icon is chosen in the Customizer.
 */
function acrfl_default_favicon() {
	if ( ! has_site_icon() ) {
		printf( '<link rel="icon" href="%s" type="image/png">' . "\n", esc_url( get_theme_file_uri( 'assets/images/acrepairfortlauderalefl.png' ) ) );
	}
}
add_action( 'wp_head', 'acrfl_default_favicon', 3 );

/**
 * Speed: only the CSS of blocks a page really uses is loaded, and the emoji script is left out.
 */
add_filter( 'should_load_separate_core_block_assets', '__return_true' );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );
remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );

/**
 * The text must stay exactly as written: WordPress would otherwise turn straight quotes
 * into curly ones and ":)" into emoji pictures.
 */
add_filter( 'run_wptexturize', '__return_false' );
add_filter( 'option_use_smilies', '__return_false' );

/**
 * Imported articles are finished HTML, so WordPress must not add its own <p> and <br> tags to them.
 * Other posts (and posts made with blocks) are handled as WordPress normally does.
 */
remove_filter( 'the_content', 'wpautop' );
add_filter( 'the_content', 'acrfl_autop', 10 );

/**
 * Adds paragraphs unless the post is finished HTML or made with blocks.
 *
 * @param string $content Post content.
 * @return string
 */
function acrfl_autop( $content ) {
	if ( has_blocks( $content ) ) {
		return $content;
	}
	// do_blocks() has already turned block content into plain HTML here, so look at the stored post.
	$post = get_post();
	if ( $post && ( has_blocks( $post->post_content ) || get_post_meta( $post->ID, '_acrfl_raw_html', true ) ) ) {
		return $content;
	}
	return wpautop( $content );
}

/**
 * Pages and articles made by the importer refer to theme files with {{theme}} and to the site with {{home}}.
 * The importer replaces them; this catches any left in content edited by hand.
 *
 * @param string $content Post content.
 * @return string
 */
function acrfl_tokens( $content ) {
	if ( false === strpos( $content, '{{' ) ) {
		return $content;
	}
	return str_replace(
		array( '{{theme}}', '{{home}}' ),
		array( get_template_directory_uri(), untrailingslashit( home_url() ) ),
		$content
	);
}
add_filter( 'the_content', 'acrfl_tokens', 8 );

/**
 * The excerpt shown on article cards: the hand-written excerpt, or the start of the article.
 *
 * @param int|WP_Post|null $post Post.
 * @return string Plain text.
 */
function acrfl_card_excerpt( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}
	if ( has_excerpt( $post ) ) {
		return wp_strip_all_tags( $post->post_excerpt );
	}
	$text = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( strip_shortcodes( excerpt_remove_blocks( $post->post_content ) ) ) ) );
	if ( mb_strlen( $text ) > 220 ) {
		$text = mb_substr( $text, 0, 217 );
		$text = preg_replace( '/\s+\S*$/u', '', $text ) . '…';
	}
	return $text;
}
