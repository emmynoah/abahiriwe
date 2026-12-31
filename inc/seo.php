<?php
/**
 * Search and share previews: meta description, Open Graph and Twitter card tags.
 * Homepage and lists use the site line; a story uses its own summary and photo.
 * Steps aside if an SEO plugin (Yoast, Rank Math, SEOPress, AIOSEO) is active, so tags are never doubled.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

/** The site's one-line description for search results and link previews (EN; no Kinyarwanda version yet). */
function ab_site_line() {
	return 'Stories of people anywhere in the world who have mastered what they do and serve others with it.';
}

/** The homepage title in search results, browser tabs and link previews (worldwide since 2026-12-31). */
function ab_home_title() {
	return "Abahiriwe: The World's Role Models, Heroes of Service";
}

/** Homepage <title>; other pages keep WordPress's own titles. Steps aside for SEO plugins like the tags below. */
add_filter(
	'pre_get_document_title',
	function ( $title ) {
		if ( ! ab_seo_plugin_active() && ( is_front_page() || ( is_home() && ! is_paged() ) ) ) {
			return ab_home_title();
		}
		return $title;
	}
);

/** True when an SEO plugin already prints these tags. */
function ab_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

add_action(
	'wp_head',
	function () {
		if ( ab_seo_plugin_active() ) {
			return;
		}
		$site  = get_bloginfo( 'name' );
		$title = $site . ' · ' . ab_t( 'tagline' );
		$desc  = ab_site_line();
		$url   = home_url( '/' );
		$type  = 'website';
		$image = get_template_directory_uri() . '/assets/brand/icon-512.png';
		$card  = 'summary';

		if ( is_front_page() || is_home() ) {
			$url   = home_url( '/' );
			$title = ab_home_title();
		} elseif ( is_singular() ) {
			$post  = get_queried_object();
			$title = get_the_title( $post );
			$url   = get_permalink( $post );
			if ( is_singular( 'post' ) ) {
				$type = 'article';
				$dek  = ab_feature_dek( $post );
				if ( $dek ) {
					$desc = $dek;
				}
			}
			if ( has_post_thumbnail( $post ) ) {
				$src = wp_get_attachment_image_src( get_post_thumbnail_id( $post ), 'large' );
				if ( $src ) {
					$image = $src[0];
					$card  = 'summary_large_image';
				}
			}
		} elseif ( is_category() ) {
			$term  = get_queried_object();
			$title = ab_cat_name( $term ) . ' · ' . $site;
			$url   = get_category_link( $term );
		}

		$tags = array(
			array( 'name', 'description', $desc ),
			array( 'property', 'og:site_name', $site ),
			array( 'property', 'og:type', $type ),
			array( 'property', 'og:title', $title ),
			array( 'property', 'og:description', $desc ),
			array( 'property', 'og:url', $url ),
			array( 'property', 'og:image', $image ),
			array( 'name', 'twitter:card', $card ),
		);
		foreach ( $tags as $t ) {
			printf( '<meta %s="%s" content="%s">' . "\n", $t[0], esc_attr( $t[1] ), esc_attr( wp_strip_all_tags( (string) $t[2] ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
	},
	5
);
