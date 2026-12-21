<?php
/**
 * Abahiriwe theme functions.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

define( 'AB_VERSION', '0.6.0' );

require_once __DIR__ . '/inc/i18n.php';
require_once __DIR__ . '/inc/icons.php';
require_once __DIR__ . '/inc/brand.php';
require_once __DIR__ . '/inc/setup.php';
require_once __DIR__ . '/inc/contributors.php';
require_once __DIR__ . '/inc/story.php';
require_once __DIR__ . '/inc/country.php';
require_once __DIR__ . '/inc/gallery.php';
require_once __DIR__ . '/inc/map.php';
require_once __DIR__ . '/inc/avatar.php';
require_once __DIR__ . '/inc/speed.php';
require_once __DIR__ . '/inc/submit.php';
require_once __DIR__ . '/inc/accounts.php';
require_once __DIR__ . '/inc/welcome-email.php';
require_once __DIR__ . '/inc/community.php';
require_once __DIR__ . '/inc/ads.php';
require_once __DIR__ . '/inc/seo.php';
require_once __DIR__ . '/inc/pages.php';

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
		add_image_size( 'ab-card', 640, 400, true );
		add_image_size( 'ab-wide', 1600, 900, true );
		register_nav_menus(
			array(
				'primary' => 'Main menu',
				'footer'  => 'Footer menu',
			)
		);
		add_editor_style( 'assets/editor.css' );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'ab-style', get_stylesheet_uri(), array(), AB_VERSION . '.' . filemtime( get_stylesheet_directory() . '/style.css' ) );
		wp_enqueue_script( 'ab-site', get_template_directory_uri() . '/assets/site.js', array(), AB_VERSION . '.' . filemtime( get_template_directory() . '/assets/site.js' ), true );
		wp_localize_script( 'ab-site', 'abSite', array( 'copied' => ab_t( 'copied' ), 'pauseAd' => ab_t( 'pause_ad' ), 'playAd' => ab_t( 'play_ad' ), 'vPlay' => ab_t( 'v_play' ), 'vPause' => ab_t( 'v_pause' ), 'vMute' => ab_t( 'v_mute' ), 'vUnmute' => ab_t( 'v_unmute' ), 'vFull' => ab_t( 'v_full' ), 'vSeek' => ab_t( 'v_seek' ), 'vContinue' => ab_t( 'v_continue' ), 'watchAgain' => ab_t( 'watch_again' ) ) );
		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}
);

/** Ad slots: paste Google AdSense or a sponsor banner as a Custom HTML widget. */
add_action(
	'widgets_init',
	function () {
		$slots = array(
			'ad-header'  => 'Ad: top banner above the header (728 × 90, mobile 320 × 100)',
			'ad-sidebar' => 'Ad: story sidebar (300 × 250)',
			'ad-story'   => 'Ad: inside stories, after The Obstacles (728 × 90, mobile 300 × 250)',
			'ad-home'    => 'Ad: homepage, between sections (970 × 250, mobile 300 × 250)',
		);
		foreach ( $slots as $id => $name ) {
			register_sidebar(
				array(
					'id'            => $id,
					'name'          => $name,
					'description'   => 'Add a Custom HTML widget with your AdSense or sponsor code. While empty, our own house ad (Wamenta) shows here.',
					'before_widget' => '<div class="ab-ad__item">',
					'after_widget'  => '</div><!--/ab-ad__item-->',
				)
			);
		}
	}
);

/** Print an ad slot if it has content. */
function ab_ad( $id ) {
	$items = is_active_sidebar( $id ) ? ab_ad_items( $id ) : array();
	if ( ! $items ) {
		// No AdSense or sponsor ad here yet: show our own house ad (e.g. Wamenta), if one is booked for this slot.
		$house = ab_house_ad( $id );
		if ( $house ) {
			$items = array( $house );
		}
	}
	if ( ! $items ) {
		return;
	}
	echo '<div class="ab-ad ab-ad--' . esc_attr( $id ) . '"><div class="ab-ad__label">' . esc_html( ab_t( 'advertisement' ) ) . '</div>' . implode( '', $items ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
}

/** The real ads (widgets) placed in a slot, without WordPress's default non-ad widgets. */
function ab_ad_items( $id ) {
	ob_start();
	dynamic_sidebar( $id );
	$html = (string) ob_get_clean();
	// WordPress drops its default widgets (search, recent posts, recent comments...) into the first
	// widget area. They are not ads, so skip them; show the slot and its label only when a real ad is left.
	$skip  = '/wp-block-search|widget_search|wp-block-latest-posts|widget_recent_entries|wp-block-latest-comments|widget_recent_comments|wp-block-archives|widget_archive|wp-block-categories|widget_categories|widget_meta/';
	$items = array();
	foreach ( explode( '<!--/ab-ad__item-->', $html ) as $item ) {
		if ( '' === trim( wp_strip_all_tags( $item ) ) && ! preg_match( '/<(img|iframe|ins|script|video)\b/i', $item ) ) {
			continue;
		}
		if ( preg_match( $skip, $item ) ) {
			continue;
		}
		$items[] = $item;
	}
	return $items;
}

/** Topic categories with icon and Kinyarwanda name (draft). */
function ab_topics() {
	return array(
		'healthcare'     => array( 'Healthcare', 'Ubuvuzi', 'heart' ),
		'education'      => array( 'Education', 'Uburezi', 'book' ),
		'agriculture'    => array( 'Agriculture', 'Ubuhinzi', 'leaf' ),
		'business'       => array( 'Business', 'Ubucuruzi', 'briefcase' ),
		'hospitality'    => array( 'Hospitality', 'Kwakira abantu', 'bed' ),
		'public-service' => array( 'Public Service', 'Serivisi za Leta', 'bank' ),
		'innovation'     => array( 'Innovation', 'Udushya', 'bulb' ),
		'sport'          => array( 'Sport', 'Imikino', 'ball' ),
		'media'          => array( 'Media', 'Itangazamakuru', 'mic' ),
	);
}

/** Display name of a category in the current language. */
function ab_cat_name( $term ) {
	$topics = ab_topics();
	if ( 'rw' === ab_lang() && isset( $topics[ $term->slug ] ) ) {
		return $topics[ $term->slug ][1];
	}
	return $term->name;
}

/** First topic category of a post. */
function ab_post_topic( $post_id = null ) {
	$cats = get_the_category( $post_id );
	foreach ( $cats as $c ) {
		if ( ! in_array( $c->slug, array( 'uncategorized', 'blog' ), true ) ) {
			return $c;
		}
	}
	return null;
}

/** Estimated reading time in minutes. */
function ab_read_minutes( $post_id = null ) {
	$words = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ) );
	return max( 1, (int) round( $words / 200 ) );
}

/** URL of a page by slug, with a fallback. */
function ab_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/** Where "Write a story" goes: the full editor for editors, the simple story form for everyone else. */
function ab_write_url() {
	if ( is_user_logged_in() && current_user_can( 'edit_others_posts' ) ) {
		return admin_url( 'post-new.php' );
	}
	return ab_page_url( 'write' );
}

/** Primary nav fallback when no menu is assigned. */
function ab_nav_fallback() {
	$posts_page = (int) get_option( 'page_for_posts' );
	$items      = array(
		'home'      => home_url( '/' ),
		'stories'   => $posts_page ? get_permalink( $posts_page ) : home_url( '/stories/' ),
		'galleries' => ab_galleries_url(),
		'learn'     => ab_page_url( 'learn' ),
		'community' => ab_page_url( 'community' ),
		'map'       => ab_page_url( 'map' ),
		'awards'    => ab_page_url( 'awards' ),
	);
	echo '<ul>';
	foreach ( $items as $key => $url ) {
		$current = false;
		if ( 'home' === $key ) {
			$current = is_front_page();
		} elseif ( 'stories' === $key ) {
			$current = ( is_home() || is_singular( 'post' ) ) && ! ab_gallery_type();
		} elseif ( 'galleries' === $key ) {
			$current = (bool) ab_gallery_type();
		} else {
			$current = is_page( $key );
		}
		printf( '<li class="%s"><a href="%s">%s</a></li>', $current ? 'is-current' : '', esc_url( $url ), esc_html( ab_t( $key ) ) );
	}
	echo '</ul>';
}

/** Card for a story in a grid. */
function ab_card( $post = null ) {
	get_template_part( 'template-parts/card', null, array( 'post' => get_post( $post ) ) );
}


/** Short teaser for the featured story: the manual excerpt, or the first words of the story without its Part headings ("The hero"...). */
function ab_feature_dek( $post ) {
	$post = get_post( $post );
	if ( has_excerpt( $post ) ) {
		return wp_trim_words( get_the_excerpt( $post ), 30 );
	}
	$text = preg_replace( '~<h[1-6][^>]*>.*?</h[1-6]>~is', ' ', (string) $post->post_content );
	return wp_trim_words( wp_strip_all_tags( strip_shortcodes( $text ) ), 30 );
}

/**
 * Stories for the homepage top slider: pinned (sticky) stories first, newest pinned first,
 * then the newest stories until there are $max.
 */
function ab_top_stories( $max = 5 ) {
	$picked = array();
	$sticky = array_filter( array_map( 'intval', (array) get_option( 'sticky_posts' ) ) );
	if ( $sticky ) {
		$picked = get_posts(
			array(
				'post__in'            => $sticky,
				'numberposts'         => $max,
				'ignore_sticky_posts' => true,
			)
		);
	}
	if ( count( $picked ) < $max ) {
		$more   = get_posts(
			array(
				'numberposts' => $max - count( $picked ),
				'exclude'     => wp_list_pluck( $picked, 'ID' ),
			)
		);
		$picked = array_merge( $picked, $more );
	}
	return array_values( $picked );
}

/**
 * Photo framing in the homepage slider (CSS object-position): the custom field "ab_slide_focus" (e.g. "50% 30%"),
 * else a tuned value for the first published heroes, else top-centre so heads are never cut.
 * Rule (Emmanuel): full head with a little headroom, never cut, never lots of empty sky.
 */
function ab_slide_focus( $post ) {
	$post  = get_post( $post );
	$focus = trim( (string) get_post_meta( $post->ID, 'ab_slide_focus', true ) );
	if ( $focus && preg_match( '/^[0-9.]+% [0-9.]+%$/', $focus ) ) {
		return $focus;
	}
	$tuned = array(
		'wode-maya' => '50% 70%',
		'gatete'    => '50% 5%',
		'salima'    => '62% 30%',
		'gael'      => '50% 0%',
		'scovia'    => '50% 85%',
	);
	foreach ( $tuned as $needle => $pos ) {
		if ( false !== strpos( $post->post_name, $needle ) ) {
			return $pos;
		}
	}
	return '50% 12%';
}

/**
 * Zoom for a slide photo, kept centred on its focus point (ab_slide_focus). Wide photos fill the box
 * left to right, so moving the focus alone cannot remove empty space above a head: zooming in does.
 * Custom field ab_slide_zoom (1 to 2, e.g. "1.3") wins; else tuned defaults; else 1.
 */
function ab_slide_zoom( $post ) {
	$post = get_post( $post );
	$zoom = (float) get_post_meta( $post->ID, 'ab_slide_zoom', true );
	if ( $zoom >= 1 && $zoom <= 2 ) {
		return (string) $zoom;
	}
	$tuned = array(
		'scovia' => '1.4',
	);
	foreach ( $tuned as $needle => $z ) {
		if ( false !== strpos( $post->post_name, $needle ) ) {
			return $z;
		}
	}
	return '1';
}

/**
 * A slider-only photo, when the story photo has no room above the head.
 * Custom field ab_slide_image (an image URL) wins; else a tuned copy shipped in assets/slides/; else ''.
 * Gatete: his photo is cut at the top of his head, so the slider copy extends the blurred stadium background upwards.
 */
function ab_slide_image( $post ) {
	$post = get_post( $post );
	$url  = trim( (string) get_post_meta( $post->ID, 'ab_slide_image', true ) );
	if ( $url && preg_match( '#^https?://#', $url ) ) {
		return $url;
	}
	$tuned = array(
		'gatete' => 'gatete.jpg',
	);
	foreach ( $tuned as $needle => $file ) {
		if ( false !== strpos( $post->post_name, $needle ) ) {
			return get_template_directory_uri() . '/assets/slides/' . $file . '?v=' . filemtime( get_template_directory() . '/assets/slides/' . $file );
		}
	}
	return '';
}

/** Short label for a slider tab: the hero's name before the colon in the title ("Wode Maya"), else the first words. */
function ab_short_title( $post ) {
	$title = get_the_title( $post );
	$pos   = strpos( $title, ':' );
	if ( false !== $pos && $pos > 0 && $pos <= 48 ) {
		return trim( substr( $title, 0, $pos ) );
	}
	return wp_trim_words( $title, 6 );
}

/** YouTube video id from a story's film link (ab_film), or '' when it is not a YouTube link. */
function ab_youtube_id( $post_id ) {
	$url = trim( (string) get_post_meta( $post_id, 'ab_film', true ) );
	if ( $url && preg_match( '~(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/|v/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $m ) ) {
		return $m[1];
	}
	return '';
}

/**
 * Start time in seconds from a story's film link: t= or start= in the YouTube URL
 * (e.g. ?t=11s, &t=90, ?t=1m30s, ?start=45, #t=2m). 0 when there is none.
 */
function ab_youtube_start( $post_id ) {
	$url = trim( (string) get_post_meta( $post_id, 'ab_film', true ) );
	$url = str_replace( '&amp;', '&', $url );
	if ( ! $url || ! preg_match( '~[?&#](?:t|start)=([0-9hms]+)~i', $url, $m ) ) {
		return 0;
	}
	$v = strtolower( $m[1] );
	if ( ctype_digit( $v ) ) {
		return (int) $v;
	}
	$secs = 0;
	if ( preg_match_all( '~(\d+)([hms])~', $v, $parts, PREG_SET_ORDER ) ) {
		foreach ( $parts as $p ) {
			$secs += (int) $p[1] * ( 'h' === $p[2] ? 3600 : ( 'm' === $p[2] ? 60 : 1 ) );
		}
	}
	return $secs;
}

/** True when a story's featured photo is a portrait or near-square (shown whole on a blurred copy, never hard-cropped). */
function ab_is_portrait( $post_id ) {
	$meta = wp_get_attachment_metadata( get_post_thumbnail_id( $post_id ) );
	// Tall AND square-ish photos (height at least 90% of width) count: a hard 16:9 crop of a square headshot cuts the head off.
	return is_array( $meta ) && ! empty( $meta['width'] ) && ! empty( $meta['height'] ) && $meta['height'] * 10 >= $meta['width'] * 9;
}

/** Inline style with per-story photo crop: custom fields ab_focus (object-position) and ab_zoom (e.g. 1.3). */
function ab_crop_style( $post_id ) {
	$vars  = array();
	$focus = trim( (string) get_post_meta( $post_id, 'ab_focus', true ) );
	if ( $focus && preg_match( '/^[0-9.]+%? [0-9.]+%?$/', $focus ) ) {
		$vars[] = '--ab-pos:' . $focus;
	}
	$zoom = (float) get_post_meta( $post_id, 'ab_zoom', true );
	if ( $zoom >= 1 && $zoom <= 2 ) {
		$vars[] = '--ab-zoom:' . $zoom;
	}
	return $vars ? ' style="' . esc_attr( implode( ';', $vars ) ) . '"' : '';
}
