<?php
/**
 * Inline SVG icons and the heart logo.
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

/** Heart logo mark (purple + amber heart with a person). */
function ab_logo_svg() {
	return '<svg viewBox="0 0 40 40" aria-hidden="true"><path d="M20 35C8 27 3 20 3 13a8.5 8.5 0 0117-2 8.5 8.5 0 0117 2c0 7-5 14-17 22z" fill="#5B2BB5"/><path d="M20 35c12-8 17-15 17-22a8.5 8.5 0 00-17-2z" fill="#F5A300"/><circle cx="20" cy="15" r="4" fill="#FFFFFF"/><path d="M13 27c1.5-4 4-6 7-6s5.5 2 7 6" fill="#FFFFFF"/></svg>';
}

/** Stroke icon by name. */
function ab_icon( $name, $size = 24 ) {
	$paths = array(
		'grid'      => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
		'heart'     => '<path d="M12 20s-7-4.4-7-10a4 4 0 017-2.6A4 4 0 0119 10c0 5.6-7 10-7 10z"/><path d="M9 11h2l1-2 1 4 1-2h1"/>',
		'book'      => '<path d="M3 5h6a3 3 0 013 3v12a2 2 0 00-2-2H3z"/><path d="M21 5h-6a3 3 0 00-3 3v12a2 2 0 012-2h7z"/>',
		'leaf'      => '<path d="M12 21V11"/><path d="M12 11c0-4 3-7 8-7 0 5-3 8-8 8"/><path d="M12 14c0-3-2-6-7-6 0 4 2 7 7 7"/>',
		'briefcase' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a2 2 0 012-2h2a2 2 0 012 2v2"/><path d="M3 12h18"/>',
		'bed'       => '<path d="M3 18V6"/><path d="M3 14h18v4"/><path d="M21 14v-3a3 3 0 00-3-3h-7v6"/><circle cx="7" cy="11" r="2"/>',
		'bank'      => '<path d="M3 10l9-6 9 6"/><path d="M5 10v8M9.5 10v8M14.5 10v8M19 10v8"/><path d="M3 20h18"/>',
		'bulb'      => '<path d="M9 18h6M10 21h4"/><path d="M12 3a6 6 0 00-3.5 10.9V16h7v-2.1A6 6 0 0012 3z"/>',
		'people'    => '<circle cx="9" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M15 14.5c3 0 6 2 6 5.5"/>',
		'trophy'    => '<path d="M8 4h8v5a4 4 0 01-8 0z"/><path d="M8 6H5a3 3 0 003 4M16 6h3a3 3 0 01-3 4"/><path d="M12 13v4M8 21h8M9 17h6v4H9z"/>',
		'check'     => '<rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 12l3 3 5-6"/>',
		'pen'       => '<path d="M4 20l4-1 11-11-3-3L5 16z"/><path d="M14 6l3 3"/>',
		'play'      => '<path d="M8 5l11 7-11 7z" fill="currentColor" stroke="none"/>',
		'search'    => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/>',
		'link'      => '<path d="M10 14a5 5 0 007 0l3-3a5 5 0 00-7-7l-1 1"/><path d="M14 10a5 5 0 00-7 0l-3 3a5 5 0 007 7l1-1"/>',
		'download'  => '<path d="M12 4v11M7 10l5 5 5-5"/><path d="M4 20h16"/>',
		'menu'      => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'arrow'     => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'map'       => '<path d="M12 21s-6-5.5-6-11a6 6 0 0112 0c0 5.5-6 11-6 11z"/><circle cx="12" cy="10" r="2.5"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return sprintf(
		'<svg width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">%2$s</svg>',
		(int) $size,
		$paths[ $name ]
	);
}
