<?php
/**
 * Page speed: self-hosted fonts, no emoji script, cache-safe language switch.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

/**
 * Fonts are served from the theme instead of Google Fonts. That removes two
 * extra connections (fonts.googleapis.com and fonts.gstatic.com) and a
 * render-blocking stylesheet. Inter is one variable file for 400 to 700.
 */
add_action(
	'wp_head',
	function () {
		$base = get_template_directory_uri() . '/assets/fonts/';
		$ver  = AB_VERSION;
		$fonts = array(
			array( 'Inter', '400 700', 'inter-latin.woff2' ),
			array( 'Poppins', '500', 'poppins-500.woff2' ),
			array( 'Poppins', '600', 'poppins-600.woff2' ),
			array( 'Poppins', '700', 'poppins-700.woff2' ),
		);
		// Preload the two files every page needs first: body text and headings.
		foreach ( array( 'inter-latin.woff2', 'poppins-700.woff2' ) as $file ) {
			printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( $base . $file . '?v=' . $ver ) );
		}
		echo "<style id=\"ab-fonts\">\n";
		foreach ( $fonts as $f ) {
			printf(
				"@font-face{font-family:'%s';font-style:normal;font-weight:%s;font-display:swap;src:url(%s) format('woff2');unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}\n",
				esc_html( $f[0] ),
				esc_html( $f[1] ),
				esc_url( $base . $f[2] . '?v=' . $ver )
			);
		}
		echo "</style>\n";
	},
	1
);

/** WordPress emoji script and styles: not needed, every browser draws emoji itself. */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );
remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
add_filter( 'emoji_svg_url', '__return_false' );

/**
 * Page cache and the EN/RW switch. The language comes from ?lang= or the
 * ab_lang cookie, so a cached page must be stored once per language.
 * LiteSpeed (server cache and the LiteSpeed Cache plugin) reads the first header.
 * Hostinger's CDN ignores cookies: it kept one copy per address and served English
 * pages to Kinyarwanda readers and the reverse. "private" keeps page HTML out of the
 * CDN; LiteSpeed still caches it (it follows X-LiteSpeed-Cache-Control), and images,
 * styles and scripts stay on the CDN.
 */
add_action(
	'send_headers',
	function () {
		if ( ! headers_sent() ) {
			header( 'X-LiteSpeed-Vary: cookie=ab_lang', false );
			header( 'Cache-Control: private, no-cache' );
		}
	}
);
add_filter(
	'litespeed_vary_cookies',
	function ( $cookies ) {
		$cookies   = (array) $cookies;
		$cookies[] = 'ab_lang';
		return array_unique( $cookies );
	}
);
