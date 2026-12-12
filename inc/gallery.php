<?php
/**
 * Galleries: "Abahiriwe is an Instagram for Heroes" (Emmanuel, 2026-12-12).
 *
 * - /heroes/                 Explore: every gallery (by country, by topic, by hero).
 * - /heroes/rwanda/          Country gallery: heroes from Rwanda AND heroes serving in Rwanda (two-flag heroes show in both).
 * - /category/business/      Topic gallery (WordPress category pages, same photo grid).
 * - /hero/wode-maya/         Hero gallery: every story and film about one hero (taxonomy ab_hero).
 *
 * Pages are the same for every visitor (page-cache safe). Countries come from ab_story_countries() (inc/country.php).
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

/** Bump when the rewrite rules or the hero backfill below change: runs once on the next request. */
define( 'AB_GALLERY_VERSION', '1' );

/* ---------- Hero taxonomy: one gallery per hero ---------- */

add_action(
	'init',
	function () {
		register_taxonomy(
			'ab_hero',
			'post',
			array(
				'labels'            => array(
					'name'          => 'Heroes',
					'singular_name' => 'Hero',
					'search_items'  => 'Search heroes',
					'all_items'     => 'All heroes',
					'edit_item'     => 'Edit hero',
					'add_new_item'  => 'Add new hero',
					'menu_name'     => 'Heroes',
				),
				'description'       => 'The hero a story is about. All stories with the same hero form that hero\'s gallery.',
				'public'            => true,
				'hierarchical'      => false,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => array( 'slug' => 'hero', 'with_front' => false ),
			)
		);

		add_rewrite_rule( '^heroes/?$', 'index.php?ab_gallery=explore', 'top' );
		add_rewrite_rule( '^heroes/([a-z0-9-]+)/page/([0-9]+)/?$', 'index.php?ab_gallery=$matches[1]&paged=$matches[2]', 'top' );
		add_rewrite_rule( '^heroes/([a-z0-9-]+)/?$', 'index.php?ab_gallery=$matches[1]', 'top' );
	}
);

/** One-time setup after a deploy: new URLs (flush rewrite rules) and hero galleries for the stories already published. */
add_action(
	'init',
	function () {
		if ( get_option( 'ab_gallery_version' ) === AB_GALLERY_VERSION ) {
			return;
		}
		update_option( 'ab_gallery_version', AB_GALLERY_VERSION, true );
		$ids = get_posts(
			array(
				'post_type'        => 'post',
				'post_status'      => array( 'publish', 'pending', 'draft', 'future' ),
				'numberposts'      => -1,
				'fields'           => 'ids',
				'suppress_filters' => true,
			)
		);
		foreach ( $ids as $id ) {
			ab_assign_hero( $id );
		}
		flush_rewrite_rules( false );
	},
	99
);

/** The hero's name for a story: the "Hero" field (ab_hero), else the name before the colon in the title ("Wode Maya: ..."). */
function ab_hero_name( $post ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}
	$name = trim( (string) get_post_meta( $post->ID, 'ab_hero', true ) );
	if ( '' === $name ) {
		$title = trim( wp_strip_all_tags( $post->post_title ) );
		$pos   = strpos( $title, ':' );
		if ( false !== $pos && $pos > 0 && $pos <= 48 ) {
			$name = trim( substr( $title, 0, $pos ) );
		}
	}
	return $name;
}

/** Put a story in its hero's gallery, unless an editor already chose a hero for it. */
function ab_assign_hero( $post_id ) {
	if ( 'post' !== get_post_type( $post_id ) || wp_is_post_revision( $post_id ) ) {
		return;
	}
	$has = wp_get_object_terms( $post_id, 'ab_hero', array( 'fields' => 'ids' ) );
	if ( is_wp_error( $has ) || $has ) {
		return;
	}
	$name = ab_hero_name( $post_id );
	if ( '' !== $name ) {
		wp_set_object_terms( $post_id, $name, 'ab_hero', false );
	}
}
add_action( 'save_post_post', 'ab_assign_hero', 20 );

/** The hero term of a story, or null. */
function ab_post_hero( $post = null ) {
	$post  = get_post( $post );
	$terms = $post ? get_the_terms( $post, 'ab_hero' ) : false;
	return ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
}

/* ---------- Country galleries ---------- */

add_filter(
	'query_vars',
	function ( $vars ) {
		$vars[] = 'ab_gallery';
		return $vars;
	}
);

/** URL slug of a country: "rwanda", "dr-congo". */
function ab_country_slug( $code ) {
	$names = ab_country_names();
	$code  = strtoupper( $code );
	return isset( $names[ $code ] ) ? sanitize_title( $names[ $code ] ) : '';
}

/** ISO code for a country slug, or ''. */
function ab_country_from_slug( $slug ) {
	foreach ( ab_country_names() as $code => $name ) {
		if ( sanitize_title( $name ) === $slug ) {
			return $code;
		}
	}
	return '';
}

/** Country gallery URL. */
function ab_country_url( $code ) {
	$slug = ab_country_slug( $code );
	return $slug ? home_url( '/heroes/' . $slug . '/' ) : '';
}

/** Explore page URL (all galleries). */
function ab_galleries_url() {
	return home_url( '/heroes/' );
}

/**
 * Published stories per country: array( 'RW' => array( ids... ) ), newest first.
 * A story counts for the hero's nationality and for the country they serve in.
 */
function ab_country_index() {
	static $index = null;
	if ( null !== $index ) {
		return $index;
	}
	$index = array();
	$ids   = get_posts(
		array(
			'numberposts'      => -1,
			'fields'           => 'ids',
			'no_found_rows'    => true,
			'suppress_filters' => false,
		)
	);
	foreach ( $ids as $id ) {
		foreach ( ab_story_countries( $id ) as $code ) {
			$index[ $code ][] = $id;
		}
	}
	uasort(
		$index,
		function ( $a, $b ) {
			return count( $b ) - count( $a );
		}
	);
	return $index;
}

/** Current gallery type: 'explore', 'country', 'topic', 'hero' or ''. */
function ab_gallery_type() {
	$g = get_query_var( 'ab_gallery' );
	if ( 'explore' === $g ) {
		return 'explore';
	}
	if ( $g ) {
		return 'country';
	}
	if ( is_category() ) {
		return 'topic';
	}
	if ( is_tax( 'ab_hero' ) ) {
		return 'hero';
	}
	return '';
}

/** Country code of the current country gallery. */
function ab_gallery_country() {
	return ab_country_from_slug( (string) get_query_var( 'ab_gallery' ) );
}

add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( is_admin() || ! $q->is_main_query() ) {
			return;
		}
		$g = $q->get( 'ab_gallery' );
		if ( $g ) {
			if ( 'explore' === $g ) {
				$q->set( 'posts_per_page', 1 );
				$q->set( 'no_found_rows', true );
			} else {
				$code = ab_country_from_slug( $g );
				$ids  = $code ? ( ab_country_index()[ $code ] ?? array() ) : array();
				$q->set( 'post__in', $ids ? $ids : array( 0 ) );
				$q->set( 'ignore_sticky_posts', true );
				$q->set( 'posts_per_page', 24 );
			}
			$q->is_home = false;
			return;
		}
		if ( $q->is_category() || $q->is_tax( 'ab_hero' ) ) {
			$q->set( 'posts_per_page', 24 );
		}
	}
);

/** A known country with no heroes yet, and the Explore page, are real pages (not 404). */
add_filter(
	'pre_handle_404',
	function ( $handled, $q ) {
		$g = $q->get( 'ab_gallery' );
		if ( 'explore' === $g || ( $g && ab_country_from_slug( $g ) && ! $q->get( 'paged' ) ) ) {
			status_header( 200 );
			return true;
		}
		return $handled;
	},
	10,
	2
);

add_filter(
	'template_include',
	function ( $template ) {
		$type = ab_gallery_type();
		if ( 'explore' === $type ) {
			return get_template_directory() . '/page-galleries.php';
		}
		if ( 'country' === $type ) {
			if ( ! ab_gallery_country() ) {
				global $wp_query;
				$wp_query->set_404();
				status_header( 404 );
				return get_404_template();
			}
			return get_template_directory() . '/gallery.php';
		}
		if ( 'topic' === $type || 'hero' === $type ) {
			return get_template_directory() . '/gallery.php';
		}
		return $template;
	},
	20
);

/** Browser-tab titles for the gallery pages. */
add_filter(
	'pre_get_document_title',
	function ( $title ) {
		$type = ab_gallery_type();
		$site = get_bloginfo( 'name' );
		if ( 'explore' === $type ) {
			return ab_t( 'galleries' ) . ' · ' . $site;
		}
		if ( 'country' === $type && ab_gallery_country() ) {
			return ab_heroes_in( ab_gallery_country() ) . ' · ' . $site;
		}
		if ( 'hero' === $type ) {
			return single_term_title( '', false ) . ' · ' . ab_t( 'hero_gallery' ) . ' · ' . $site;
		}
		return $title;
	},
	20
);

/** Body class: the soft grey page background, like story pages. */
add_filter(
	'body_class',
	function ( $classes ) {
		if ( ab_gallery_type() ) {
			$classes[] = 'ab-soft';
			$classes[] = 'ab-gallery-page';
		}
		return $classes;
	}
);

/* ---------- Pieces used by the templates ---------- */

/** Gallery tile (Instagram-style photo with the title on it). */
function ab_tile( $post ) {
	get_template_part( 'template-parts/tile', null, array( 'post' => get_post( $post ) ) );
}

/** Photo URL for a cover: a story's featured image. */
function ab_cover_url( $post, $size = 'medium_large' ) {
	$post = get_post( $post );
	return ( $post && has_post_thumbnail( $post ) ) ? (string) get_the_post_thumbnail_url( $post, $size ) : '';
}

/** Every hero gallery: array of array( term, newest post ), newest first. */
function ab_hero_galleries( $limit = 0, $exclude = 0 ) {
	$terms = get_terms(
		array(
			'taxonomy'   => 'ab_hero',
			'hide_empty' => true,
			'exclude'    => $exclude ? array( (int) $exclude ) : array(),
		)
	);
	$out = array();
	if ( is_wp_error( $terms ) ) {
		return $out;
	}
	foreach ( $terms as $t ) {
		$p = get_posts(
			array(
				'numberposts' => 1,
				'tax_query'   => array( array( 'taxonomy' => 'ab_hero', 'terms' => $t->term_id ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
		if ( $p ) {
			$out[] = array( 'term' => $t, 'post' => $p[0] );
		}
	}
	usort(
		$out,
		function ( $a, $b ) {
			return strcmp( $b['post']->post_date_gmt, $a['post']->post_date_gmt );
		}
	);
	return $limit ? array_slice( $out, 0, $limit ) : $out;
}

/** Topic galleries that have stories, in the site's topic order: array of array( term, newest post ). */
function ab_topic_galleries( $exclude = 0 ) {
	$out = array();
	foreach ( array_keys( ab_topics() ) as $slug ) {
		$term = get_category_by_slug( $slug );
		if ( ! $term || ! $term->count || (int) $term->term_id === (int) $exclude ) {
			continue;
		}
		$p = get_posts( array( 'numberposts' => 1, 'category' => $term->term_id ) );
		if ( $p ) {
			$out[] = array( 'term' => $term, 'post' => $p[0] );
		}
	}
	return $out;
}

/** "1 story" / "3 stories". */
function ab_count_label( $n ) {
	return sprintf( ab_t( 1 === (int) $n ? 'n_story' : 'n_stories' ), (int) $n );
}

/** Galleries link in the main menu, when the site uses a WordPress menu (the theme's fallback menu has it already). */
add_filter(
	'wp_nav_menu_items',
	function ( $items, $args ) {
		if ( isset( $args->theme_location ) && 'primary' === $args->theme_location && false === strpos( $items, '/heroes/' ) ) {
			$current = ab_gallery_type() ? ' current-menu-item' : '';
			$items  .= '<li class="menu-item menu-item-galleries' . $current . '"><a href="' . esc_url( ab_galleries_url() ) . '">' . esc_html( ab_t( 'galleries' ) ) . '</a></li>';
		}
		return $items;
	},
	10,
	2
);

/** "Heroes in Rwanda" (RW draft: "Intwari zo mu Rwanda", "Intwari zo muri Uganda"). */
function ab_heroes_in( $code ) {
	if ( 'rw' === ab_lang() && 'RW' === strtoupper( $code ) ) {
		return 'Intwari zo mu Rwanda';
	}
	return sprintf( ab_t( 'heroes_in' ), ab_country_name( $code ) );
}
