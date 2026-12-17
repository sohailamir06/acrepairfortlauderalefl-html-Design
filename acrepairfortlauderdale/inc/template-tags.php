<?php
/**
 * Small template helpers used by the theme files.
 *
 * @package acrepairfortlauderdale
 */

defined( 'ABSPATH' ) || exit;

/**
 * The logo image: the Customizer logo if one is set, else the theme's logo.
 *
 * @param bool $lazy Load it lazily (footer).
 * @return string
 */
function acrfl_logo_img( $lazy = false ) {
	$alt     = get_bloginfo( 'name', 'display' );
	$logo_id = (int) get_theme_mod( 'custom_logo' );
	if ( $logo_id && wp_attachment_is_image( $logo_id ) ) {
		$attr = array( 'alt' => $alt );
		$attr['loading'] = $lazy ? 'lazy' : false;
		return wp_get_attachment_image( $logo_id, 'full', false, $attr );
	}
	return sprintf(
		'<img src="%s" width="359" height="77" alt="%s"%s>',
		esc_url( get_theme_file_uri( 'assets/images/acrepairfortlauderalefl_logo1-1.png' ) ),
		esc_attr( $alt ),
		$lazy ? ' loading="lazy"' : ''
	);
}

/**
 * Address of a page by its slug, with a sensible fallback before the content is imported.
 *
 * @param string $slug Page path.
 * @return string
 */
function acrfl_page_url( $slug ) {
	static $cache = array();
	if ( ! isset( $cache[ $slug ] ) ) {
		$page           = acrfl_find_post( $slug, 'page' );
		$cache[ $slug ] = $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
	}
	return $cache[ $slug ];
}

/**
 * Finds a published page or post by its slug. (get_page_by_path() also matches media files
 * with the same name, which is not wanted here.)
 *
 * @param string $slug      Slug.
 * @param string $post_type Post type.
 * @param array  $statuses  Allowed statuses.
 * @return WP_Post|null
 */
function acrfl_find_post( $slug, $post_type, $statuses = array( 'publish' ) ) {
	$found = get_posts(
		array(
			'name'             => $slug,
			'post_type'        => $post_type,
			'post_status'      => $statuses,
			'numberposts'      => 1,
			'suppress_filters' => false,
		)
	);
	return $found ? $found[0] : null;
}

/**
 * The "Request a free estimate" link target.
 *
 * @return string
 */
function acrfl_estimate_url() {
	return acrfl_page_url( 'contact-us' ) . '#estimate';
}

/**
 * Address of the blog (the posts page).
 *
 * @return string
 */
function acrfl_blog_url() {
	$id = (int) get_option( 'page_for_posts' );
	return $id ? get_permalink( $id ) : home_url( '/' );
}

/**
 * The social icon links of the top bar and footer.
 *
 * @param string $link_class Class for each link (the contact page uses "icon-chip").
 * @return string
 */
function acrfl_social_links( $link_class = '' ) {
	$class = $link_class ? ' class="' . esc_attr( $link_class ) . '"' : '';
	$out   = '';
	if ( acrfl_opt( 'facebook' ) ) {
		$out .= sprintf( '<a%s href="%s" aria-label="%s" rel="noopener">%s</a>', $class, esc_url( acrfl_opt( 'facebook' ) ), esc_attr__( 'Facebook', 'acrepairfortlauderdale' ), acrfl_icon( 'facebook' ) );
	}
	if ( acrfl_opt( 'twitter' ) ) {
		$out .= sprintf( '<a%s href="%s" aria-label="%s" rel="noopener">%s</a>', $class, esc_url( acrfl_opt( 'twitter' ) ), esc_attr__( 'X (Twitter)', 'acrepairfortlauderdale' ), acrfl_icon( 'x' ) );
	}
	if ( acrfl_opt( 'show_rss' ) ) {
		$out .= sprintf( '<a%s href="%s" aria-label="%s" rel="noopener">%s</a>', $class, esc_url( get_feed_link() ), esc_attr__( 'RSS feed', 'acrepairfortlauderdale' ), acrfl_icon( 'rss' ) );
	}
	return $out;
}

/**
 * Second address line, for example "Fort Lauderdale, FL 33304".
 *
 * @return string
 */
function acrfl_city_line() {
	return trim( acrfl_opt( 'city' ) . ', ' . trim( acrfl_opt( 'region' ) . ' ' . acrfl_opt( 'postal' ) ), ', ' );
}

/**
 * Featured image of an article, or the theme's default photo.
 *
 * @param WP_Post $post Post.
 * @param array   $attr Extra image attributes (loading, fetchpriority, sizes).
 * @return string
 */
function acrfl_post_image( $post, $attr = array() ) {
	$thumb = get_post_thumbnail_id( $post );
	if ( $thumb ) {
		$alt = get_post_meta( $post->ID, '_acrfl_image_alt', true );
		if ( '' !== $alt ) {
			$attr['alt'] = $alt;
		} elseif ( '' === trim( (string) get_post_meta( $thumb, '_wp_attachment_image_alt', true ) ) ) {
			$attr['alt'] = get_the_title( $post );
		}
		return wp_get_attachment_image( $thumb, 'full', false, $attr );
	}
	$extra = '';
	if ( isset( $attr['loading'] ) && $attr['loading'] ) {
		$extra .= ' loading="' . esc_attr( $attr['loading'] ) . '"';
	}
	if ( isset( $attr['fetchpriority'] ) ) {
		$extra .= ' fetchpriority="' . esc_attr( $attr['fetchpriority'] ) . '"';
	}
	return sprintf(
		'<img src="%s" alt="%s" width="1030" height="718"%s>',
		esc_url( get_theme_file_uri( 'assets/images/blog/outdoor-unit.jpg' ) ),
		esc_attr( get_the_title( $post ) ),
		$extra
	);
}

/**
 * Reading time in minutes: the imported value, or about 200 words a minute.
 *
 * @param WP_Post $post Post.
 * @return int
 */
function acrfl_read_minutes( $post ) {
	$min = (int) get_post_meta( $post->ID, '_acrfl_read_minutes', true );
	if ( $min > 0 ) {
		return $min;
	}
	$words = str_word_count( wp_strip_all_tags( $post->post_content ) );
	return max( 1, (int) ceil( $words / 200 ) );
}

/**
 * One article card, as on the blog list and the "Related articles" rows.
 *
 * @param WP_Post $post Post.
 */
function acrfl_story_card( $post ) {
	?>
      <article class="story">
        <div class="story__media"><?php echo acrfl_post_image( $post, array( 'loading' => 'lazy', 'sizes' => '(max-width: 700px) 100vw, 400px' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built by wp_get_attachment_image or escaped above. ?><time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d', $post ) ); ?>"><?php echo esc_html( get_the_date( 'M d, Y', $post ) ); ?></time></div>
        <div class="story__body">
          <h3><a href="<?php echo esc_url( get_permalink( $post ) ); ?>"><?php echo esc_html( get_the_title( $post ) ); ?></a></h3>
          <p><?php echo esc_html( acrfl_card_excerpt( $post ) ); ?></p>
          <div class="story__more"><span><?php esc_html_e( 'Read more', 'acrepairfortlauderdale' ); ?></span><span class="story__arrow"><?php acrfl_the_icon( 'arrow' ); ?></span></div>
        </div>
      </article>
	<?php
}

/**
 * Turns a heading into an id, the same way the HTML site did.
 *
 * @param string $text Heading HTML.
 * @return string
 */
function acrfl_heading_id( $text ) {
	$text = preg_replace( '/^\s*\d+[.)]\s*/', '', html_entity_decode( wp_strip_all_tags( $text ), ENT_QUOTES, 'UTF-8' ) );
	$id   = trim( preg_replace( '/[^a-z0-9]+/', '-', strtolower( $text ) ), '-' );
	$id   = substr( $id, 0, 60 );
	return '' !== $id ? $id : 'section';
}

/**
 * Gives every main heading an id and returns the "In this article" list.
 *
 * @param string $content Rendered article HTML (changed in place).
 * @return array List of array( id, text ).
 */
function acrfl_build_toc( &$content ) {
	$toc  = array();
	$used = array();
	$content = preg_replace_callback(
		'#<h2(\s[^>]*)?>(.*?)</h2>#s',
		function ( $m ) use ( &$toc, &$used ) {
			$attrs = isset( $m[1] ) ? $m[1] : '';
			if ( preg_match( '/\sid="([^"]+)"/', $attrs, $idm ) ) {
				$id = $idm[1];
			} else {
				$base = acrfl_heading_id( $m[2] );
				$id   = $base;
				$k    = 2;
				while ( isset( $used[ $id ] ) ) {
					$id = $base . '-' . $k++;
				}
				$attrs .= ' id="' . esc_attr( $id ) . '"';
			}
			$used[ $id ] = true;
			$toc[]       = array( $id, trim( preg_replace( '/^\s*\d+[.)]\s*/', '', html_entity_decode( wp_strip_all_tags( $m[2] ), ENT_QUOTES, 'UTF-8' ) ) ) );
			return '<h2' . $attrs . '>' . $m[2] . '</h2>';
		},
		$content
	);
	return $toc;
}

/**
 * Number of blog list pages: the first page holds the latest article plus a few,
 * the next pages hold a fixed number each.
 *
 * @param int $found Number of articles.
 * @return int
 */
function acrfl_blog_pages( $found ) {
	$first = 1 + max( 1, (int) acrfl_opt( 'blog_first' ) );
	$per   = max( 1, (int) acrfl_opt( 'blog_per_page' ) );
	return $found <= $first ? 1 : 1 + (int) ceil( ( $found - $first ) / $per );
}

/**
 * The page links under the blog list, the same markup as the HTML site.
 *
 * @param int $current Current page.
 * @param int $total   Number of pages.
 */
function acrfl_pagination( $current, $total ) {
	if ( $total < 2 ) {
		return;
	}
	$show = array_unique( array( 1, $total, $current - 1, $current, $current + 1 ) );
	$show = array_filter(
		$show,
		function ( $k ) use ( $total ) {
			return $k >= 1 && $k <= $total;
		}
	);
	sort( $show );
	$out  = '';
	$prev = 0;
	if ( $current > 1 ) {
		$out .= sprintf( '<a href="%s" rel="prev">%s</a>', esc_url( get_pagenum_link( $current - 1 ) ), esc_html__( '« Prev', 'acrepairfortlauderdale' ) );
	}
	foreach ( $show as $k ) {
		if ( $k - $prev > 1 ) {
			$out .= '<span aria-hidden="true">…</span>';
		}
		$out .= $k === $current ? '<span aria-current="page">' . (int) $k . '</span>' : sprintf( '<a href="%s">%d</a>', esc_url( get_pagenum_link( $k ) ), (int) $k );
		$prev = $k;
	}
	if ( $current < $total ) {
		$out .= sprintf( '<a href="%s" rel="next">%s</a>', esc_url( get_pagenum_link( $current + 1 ) ), esc_html__( 'Next »', 'acrepairfortlauderdale' ) );
	}
	echo "    <nav class=\"pagination\" aria-label=\"" . esc_attr__( 'Blog pages', 'acrepairfortlauderdale' ) . "\">\n      " . $out . "\n    </nav>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- every part is escaped above.
}

/**
 * Message for admins when a page has no content yet.
 */
function acrfl_setup_hint() {
	if ( current_user_can( 'manage_options' ) ) {
		printf(
			'<div class="container" style="padding:48px 0"><p>%s <a href="%s">%s</a></p></div>',
			esc_html__( 'This page has no content yet.', 'acrepairfortlauderdale' ),
			esc_url( admin_url( 'themes.php?page=acrfl-setup' ) ),
			esc_html__( 'Import the site content in Appearance > Site setup.', 'acrepairfortlauderdale' )
		);
	}
}
