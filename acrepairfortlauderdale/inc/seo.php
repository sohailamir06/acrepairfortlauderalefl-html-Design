<?php
/**
 * Titles, descriptions, social tags and structured data, as in the HTML design.
 * All of it switches off when an SEO plugin (Yoast, Rank Math, AIOSEO, SEOPress, The SEO Framework) is active.
 *
 * @package acrepairfortlauderdale
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether an SEO plugin handles titles and meta tags.
 *
 * @return bool
 */
function acrfl_seo_plugin_active() {
	$active = defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' );
	return (bool) apply_filters( 'acrfl_seo_plugin_active', $active );
}

/**
 * The post whose SEO fields apply to this page (the blog page counts as a post here).
 *
 * @return WP_Post|null
 */
function acrfl_seo_post() {
	if ( is_singular() ) {
		return get_queried_object();
	}
	if ( is_home() && get_option( 'page_for_posts' ) ) {
		return get_post( (int) get_option( 'page_for_posts' ) );
	}
	return null;
}

/**
 * Page number suffix for the blog list, for example " – Page 2".
 *
 * @return string
 */
function acrfl_paged_suffix() {
	$paged = (int) get_query_var( 'paged' );
	/* translators: %d: page number */
	return $paged > 1 ? sprintf( __( ' – Page %d', 'acrepairfortlauderdale' ), $paged ) : '';
}

/**
 * The browser title: the "SEO title" field when it is filled in.
 *
 * @param string $title Title.
 * @return string
 */
function acrfl_document_title( $title ) {
	if ( acrfl_seo_plugin_active() ) {
		return $title;
	}
	$post = acrfl_seo_post();
	if ( $post ) {
		$seo = trim( (string) get_post_meta( $post->ID, '_acrfl_seo_title', true ) );
		if ( '' !== $seo ) {
			return $seo . ( is_home() ? acrfl_paged_suffix() : '' );
		}
	}
	return $title;
}
add_filter( 'pre_get_document_title', 'acrfl_document_title' );

/**
 * The meta description of this page.
 *
 * @return string
 */
function acrfl_description() {
	$post = acrfl_seo_post();
	$desc = '';
	if ( is_home() ) {
		$desc = acrfl_opt( 'blog_lead' );
		$paged = (int) get_query_var( 'paged' );
		if ( $paged > 1 ) {
			/* translators: 1: page number, 2: number of pages, 3: blog intro */
			$desc = sprintf( __( 'Page %1$d of %2$d. %3$s', 'acrepairfortlauderdale' ), $paged, acrfl_blog_pages( (int) $GLOBALS['wp_query']->found_posts ), $desc );
		} elseif ( $post && get_post_meta( $post->ID, '_acrfl_seo_description', true ) ) {
			$desc = get_post_meta( $post->ID, '_acrfl_seo_description', true );
		}
	} elseif ( $post ) {
		$desc = get_post_meta( $post->ID, '_acrfl_seo_description', true );
		if ( '' === trim( (string) $desc ) && 'post' === $post->post_type ) {
			$desc = acrfl_card_excerpt( $post );
		}
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$desc = term_description();
	}
	$desc = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $desc ) ) );
	if ( mb_strlen( $desc ) > 160 ) {
		$desc = preg_replace( '/\s+\S*$/u', '', mb_substr( $desc, 0, 157 ) ) . '…';
	}
	return $desc;
}

/**
 * Address of this page, for og:url and the blog's canonical link.
 *
 * @return string
 */
function acrfl_current_url() {
	if ( is_singular() ) {
		return (string) wp_get_canonical_url();
	}
	if ( is_home() ) {
		$paged = (int) get_query_var( 'paged' );
		return $paged > 1 ? get_pagenum_link( $paged, false ) : acrfl_blog_url();
	}
	return '';
}

/**
 * Prints the meta description, social tags and the blog's canonical link.
 */
function acrfl_meta_tags() {
	if ( acrfl_seo_plugin_active() || is_404() || is_search() ) {
		return;
	}
	$desc  = acrfl_description();
	$url   = acrfl_current_url();
	$title = wp_get_document_title();

	if ( '' !== $desc ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
	}
	if ( is_home() && $url ) {
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $url ) );
	}
	printf( '<meta property="og:type" content="%s">' . "\n", is_singular( 'post' ) ? 'article' : 'website' );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	if ( '' !== $desc ) {
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $desc ) );
	}
	if ( $url ) {
		printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );
	}
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	if ( is_singular() && has_post_thumbnail() ) {
		$img = wp_get_attachment_image_src( get_post_thumbnail_id(), 'full' );
		if ( $img ) {
			printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $img[0] ) );
		}
	}
}
add_action( 'wp_head', 'acrfl_meta_tags', 1 );

/**
 * Prints one JSON-LD block.
 *
 * @param array $data Data.
 */
function acrfl_print_jsonld( $data ) {
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . "</script>\n";
}

/**
 * Address of the theme logo, for structured data.
 *
 * @return string
 */
function acrfl_logo_url() {
	$logo_id = (int) get_theme_mod( 'custom_logo' );
	if ( $logo_id ) {
		$src = wp_get_attachment_image_src( $logo_id, 'full' );
		if ( $src ) {
			return $src[0];
		}
	}
	return get_theme_file_uri( 'assets/images/acrepairfortlauderalefl_logo1-1.png' );
}

/**
 * Structured data: the business and its FAQ on the home page, BlogPosting on articles.
 */
function acrfl_structured_data() {
	if ( acrfl_seo_plugin_active() ) {
		return;
	}
	if ( is_front_page() ) {
		$same_as = array_values( array_filter( array( acrfl_opt( 'facebook' ), acrfl_opt( 'twitter' ) ) ) );
		acrfl_print_jsonld(
			array(
				'@context'                  => 'https://schema.org',
				'@type'                     => 'HVACBusiness',
				'name'                      => get_bloginfo( 'name' ),
				'url'                       => home_url( '/' ),
				'logo'                      => acrfl_logo_url(),
				'image'                     => get_theme_file_uri( 'assets/images/banner-b.jpg' ),
				'telephone'                 => preg_replace( '/^\+1(\d{3})(\d{3})(\d{4})$/', '+1-$1-$2-$3', preg_replace( '/[^0-9+]/', '', acrfl_opt( 'phone_link' ) ) ),
				'address'                   => array(
					'@type'           => 'PostalAddress',
					'streetAddress'   => acrfl_opt( 'street' ),
					'addressLocality' => acrfl_opt( 'city' ),
					'addressRegion'   => acrfl_opt( 'region' ),
					'postalCode'      => acrfl_opt( 'postal' ),
					'addressCountry'  => 'US',
				),
				'openingHoursSpecification' => array(
					'@type'     => 'OpeningHoursSpecification',
					'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ),
					'opens'     => '00:00',
					'closes'    => '23:59',
				),
				'areaServed'                => acrfl_opt( 'city' ) . ', ' . acrfl_opt( 'region' ),
				'sameAs'                    => $same_as,
			)
		);

		// The FAQ list is read from the home page itself, so it always matches what visitors see.
		$page = get_queried_object();
		if ( $page instanceof WP_Post && preg_match_all( '#<details><summary>(.*?)</summary><div class="faq__a">(.*?)</div></details>#s', $page->post_content, $m, PREG_SET_ORDER ) ) {
			$items = array();
			foreach ( $m as $qa ) {
				$items[] = array(
					'@type'          => 'Question',
					'name'           => trim( html_entity_decode( wp_strip_all_tags( $qa[1] ), ENT_QUOTES, 'UTF-8' ) ),
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => trim( preg_replace( '/\s+/', ' ', html_entity_decode( wp_strip_all_tags( $qa[2] ), ENT_QUOTES, 'UTF-8' ) ) ),
					),
				);
			}
			acrfl_print_jsonld(
				array(
					'@context'   => 'https://schema.org',
					'@type'      => 'FAQPage',
					'mainEntity' => $items,
				)
			);
		}
	} elseif ( is_singular( 'post' ) ) {
		$post = get_queried_object();
		$data = array(
			'@context'         => 'https://schema.org',
			'@type'            => 'BlogPosting',
			'headline'         => get_the_title( $post ),
			'datePublished'    => get_the_date( 'Y-m-d', $post ),
			'dateModified'     => get_the_modified_date( 'Y-m-d', $post ),
			'mainEntityOfPage' => get_permalink( $post ),
			'publisher'        => array(
				'@type' => 'Organization',
				'name'  => get_bloginfo( 'name' ),
				'logo'  => array(
					'@type' => 'ImageObject',
					'url'   => acrfl_logo_url(),
				),
			),
		);
		if ( has_post_thumbnail( $post ) ) {
			$img = wp_get_attachment_image_src( get_post_thumbnail_id( $post ), 'full' );
			if ( $img ) {
				$data['image'] = $img[0];
			}
		}
		acrfl_print_jsonld( $data );
	}
}
add_action( 'wp_head', 'acrfl_structured_data', 20 );
