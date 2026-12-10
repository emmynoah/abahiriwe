<?php
/**
 * Favicon and site icon from the Abahiriwe logo package.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

/** Icon links, used until a site icon is set in Appearance → Customize → Site Identity. */
function ab_brand_icon_links() {
	if ( has_site_icon() ) {
		return;
	}
	$base = get_template_directory_uri() . '/assets/brand/';
	$v    = '?v=' . AB_VERSION;
	printf( '<link rel="icon" href="%s" sizes="32x32">' . "\n", esc_url( $base . 'favicon-32.png' . $v ) );
	printf( '<link rel="icon" href="%s" sizes="192x192">' . "\n", esc_url( $base . 'icon-192.png' . $v ) );
	printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( $base . 'apple-touch-icon.png' . $v ) );
}
add_action( 'wp_head', 'ab_brand_icon_links', 2 );
add_action( 'login_head', 'ab_brand_icon_links' );
add_action( 'admin_head', 'ab_brand_icon_links' );

/**
 * Once, set the WordPress site icon to the Abahiriwe square icon,
 * unless an icon was already chosen.
 */
function ab_brand_set_site_icon() {
	if ( get_option( 'ab_brand_icon_done' ) ) {
		return;
	}
	update_option( 'ab_brand_icon_done', 1 );
	if ( get_option( 'site_icon' ) ) {
		return;
	}

	$src    = get_template_directory() . '/assets/brand/icon-512.png';
	$upload = wp_upload_bits( 'abahiriwe-icon.png', null, file_get_contents( $src ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! empty( $upload['error'] ) ) {
		delete_option( 'ab_brand_icon_done' );
		return;
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';
	$id = wp_insert_attachment(
		array(
			'post_title'     => 'Abahiriwe icon',
			'post_mime_type' => 'image/png',
			'post_status'    => 'inherit',
		),
		$upload['file']
	);
	if ( is_wp_error( $id ) || ! $id ) {
		delete_option( 'ab_brand_icon_done' );
		return;
	}
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
	update_post_meta( $id, '_wp_attachment_context', 'site-icon' );
	update_option( 'site_icon', $id );
}
add_action( 'init', 'ab_brand_set_site_icon' );
